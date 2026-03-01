const CACHE_NAME = 'stockos-v1.0.1';
const STATIC_CACHE = 'stockos-static-v1.0.1';
const DYNAMIC_CACHE = 'stockos-dynamic-v1.0.1';

const urlsToCache = [
  '/',
  '/dashboard',
  '/products',
  '/movements',
  '/sales',
  '/supplies',
  '/connect',
  '/manifest.json'
];

// Ressources statiques à mettre en cache
const staticAssets = [
  'https://cdn.tailwindcss.com',
  'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css'
];

// Installation du Service Worker
self.addEventListener('install', (event) => {
  console.log('[Service Worker] Installation v1.0.1...');
  event.waitUntil(
    Promise.all([
      caches.open(CACHE_NAME).then((cache) => {
        console.log('[Service Worker] Mise en cache des pages principales');
        return cache.addAll(urlsToCache);
      }),
      caches.open(STATIC_CACHE).then((cache) => {
        console.log('[Service Worker] Mise en cache des ressources statiques');
        return cache.addAll(staticAssets).catch(err => {
          console.warn('[Service Worker] Certaines ressources statiques n\'ont pas pu être mises en cache');
        });
      })
    ]).then(() => self.skipWaiting())
  );
});

// Activation du Service Worker
self.addEventListener('activate', (event) => {
  console.log('[Service Worker] Activation v1.0.1...');
  event.waitUntil(
    caches.keys().then((cacheNames) => {
      return Promise.all(
        cacheNames.map((cacheName) => {
          // Supprimer les anciens caches
          if (cacheName !== CACHE_NAME && cacheName !== STATIC_CACHE && cacheName !== DYNAMIC_CACHE) {
            console.log('[Service Worker] Suppression ancien cache:', cacheName);
            return caches.delete(cacheName);
          }
        })
      );
    }).then(() => {
      console.log('[Service Worker] Prise de contrôle des clients');
      return self.clients.claim();
    })
  );
});

// Stratégie de cache intelligente: Network First avec timeout
self.addEventListener('fetch', (event) => {
  // Ignorer les requêtes non-GET
  if (event.request.method !== 'GET') {
    return;
  }

  // Ignorer les requêtes vers des domaines externes (sauf CDN)
  const url = new URL(event.request.url);
  const isExternal = !url.origin.includes(self.location.origin);
  const isCDN = url.hostname.includes('cdn.') || url.hostname.includes('cdnjs.');
  
  if (isExternal && !isCDN) {
    return;
  }

  event.respondWith(
    // Stratégie: Network First avec timeout de 3 secondes
    Promise.race([
      fetch(event.request).then((response) => {
        // Vérifier si la réponse est valide
        if (!response || response.status !== 200 || response.type === 'error') {
          return response;
        }

        // Cloner la réponse
        const responseToCache = response.clone();

        // Déterminer le cache approprié
        const cacheName = isCDN ? STATIC_CACHE : DYNAMIC_CACHE;

        caches.open(cacheName).then((cache) => {
          cache.put(event.request, responseToCache);
        });

        return response;
      }),
      // Timeout de 3 secondes
      new Promise((_, reject) => 
        setTimeout(() => reject(new Error('timeout')), 3000)
      )
    ]).catch(() => {
      // Si le réseau échoue ou timeout, essayer le cache
      return caches.match(event.request).then((response) => {
        if (response) {
          console.log('[Service Worker] Réponse depuis le cache:', event.request.url);
          return response;
        }
        
        // Fallback pour les pages HTML
        if (event.request.headers.get('accept').includes('text/html')) {
          return caches.match('/');
        }
        
        // Pour les autres ressources, retourner une erreur
        return new Response('Offline - Ressource non disponible', {
          status: 503,
          statusText: 'Service Unavailable',
          headers: new Headers({
            'Content-Type': 'text/plain'
          })
        });
      });
    })
  );
});

// Gestion des messages pour forcer la mise à jour
self.addEventListener('message', (event) => {
  if (event.data && event.data.type === 'SKIP_WAITING') {
    self.skipWaiting();
  }
});

// Notification de mise à jour disponible
self.addEventListener('controllerchange', () => {
  console.log('[Service Worker] Nouvelle version disponible');
});
