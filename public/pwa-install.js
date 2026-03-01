// Enregistrement du Service Worker
if ('serviceWorker' in navigator) {
  window.addEventListener('load', () => {
    navigator.serviceWorker.register('/sw.js')
      .then((registration) => {
        console.log('[PWA] Service Worker enregistré avec succès:', registration.scope);

        // Vérifier les mises à jour toutes les heures
        setInterval(() => {
          registration.update();
        }, 3600000); // 1 heure

        // Écouter les mises à jour
        registration.addEventListener('updatefound', () => {
          const newWorker = registration.installing;
          console.log('[PWA] Nouvelle version détectée');

          newWorker.addEventListener('statechange', () => {
            if (newWorker.state === 'installed' && navigator.serviceWorker.controller) {
              // Nouvelle version disponible
              showUpdateNotification();
            }
          });
        });
      })
      .catch((error) => {
        console.error('[PWA] Erreur lors de l\'enregistrement du Service Worker:', error);
      });

    // Détecter les changements de contrôleur (nouvelle version activée)
    navigator.serviceWorker.addEventListener('controllerchange', () => {
      console.log('[PWA] Nouvelle version activée');
      window.location.reload();
    });
  });
}

// Afficher une notification de mise à jour
function showUpdateNotification() {
  const updateBanner = document.createElement('div');
  updateBanner.id = 'update-banner';
  updateBanner.innerHTML = `
    <div style="position: fixed; top: 0; left: 0; right: 0; background: #2563eb; color: white; padding: 16px; text-align: center; z-index: 9999; box-shadow: 0 2px 8px rgba(0,0,0,0.2);">
      <p style="margin: 0 0 12px 0; font-weight: 600;">🎉 Nouvelle version disponible !</p>
      <button onclick="updateApp()" style="background: white; color: #2563eb; border: none; padding: 8px 24px; border-radius: 8px; font-weight: 600; cursor: pointer; margin-right: 8px;">
        Mettre à jour
      </button>
      <button onclick="dismissUpdate()" style="background: transparent; color: white; border: 1px solid white; padding: 8px 24px; border-radius: 8px; font-weight: 600; cursor: pointer;">
        Plus tard
      </button>
    </div>
  `;
  document.body.appendChild(updateBanner);
}

// Mettre à jour l'application
function updateApp() {
  if (navigator.serviceWorker.controller) {
    navigator.serviceWorker.controller.postMessage({ type: 'SKIP_WAITING' });
  }
}

// Fermer la notification
function dismissUpdate() {
  const banner = document.getElementById('update-banner');
  if (banner) {
    banner.remove();
  }
}

// Gestion de l'installation PWA
let deferredPrompt;

window.addEventListener('beforeinstallprompt', (e) => {
  // Empêcher l'affichage automatique
  e.preventDefault();
  deferredPrompt = e;
  
  // Afficher le bouton d'installation personnalisé
  showInstallButton();
});

function showInstallButton() {
  const installButton = document.createElement('button');
  installButton.id = 'pwa-install-btn';
  installButton.innerHTML = `
    <div style="position: fixed; bottom: 80px; right: 20px; background: #2563eb; color: white; padding: 12px 20px; border-radius: 50px; box-shadow: 0 4px 12px rgba(37, 99, 235, 0.4); cursor: pointer; z-index: 9998; display: flex; align-items: center; gap: 8px; font-weight: 600; border: none;">
      <i class="fas fa-download"></i>
      <span>Installer l'app</span>
    </div>
  `;
  
  installButton.addEventListener('click', async () => {
    if (deferredPrompt) {
      deferredPrompt.prompt();
      const { outcome } = await deferredPrompt.userChoice;
      console.log(`[PWA] Installation: ${outcome}`);
      deferredPrompt = null;
      installButton.remove();
    }
  });
  
  document.body.appendChild(installButton);
}

// Détecter si l'app est installée
window.addEventListener('appinstalled', () => {
  console.log('[PWA] Application installée avec succès');
  const installBtn = document.getElementById('pwa-install-btn');
  if (installBtn) {
    installBtn.remove();
  }
  deferredPrompt = null;
});

// Détecter le mode standalone (app installée)
if (window.matchMedia('(display-mode: standalone)').matches) {
  console.log('[PWA] Application lancée en mode standalone');
}
