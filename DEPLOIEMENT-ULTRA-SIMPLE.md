# 🚀 DÉPLOIEMENT ULTRA-SIMPLE - StockOS

## 🎯 Ce que tu vas faire (10 minutes)

1. ✅ Mettre ton code sur GitHub (gratuit)
2. ✅ Déployer sur Railway (gratuit)
3. ✅ Ton site sera en ligne !

---

## 📋 ÉTAPE 1 : Créer un Compte GitHub (2 minutes)

### Si tu n'as pas de compte GitHub :

1. Va sur **https://github.com**
2. Clique sur **"Sign up"**
3. Entre ton email : `editchaosam@gmail.com`
4. Crée un mot de passe
5. Choisis un nom d'utilisateur (exemple : `editchaosam`)
6. Vérifie ton email
7. ✅ C'est fait !

---

## 📋 ÉTAPE 2 : Créer un Repository (1 minute)

1. Sur GitHub, clique sur le **"+"** en haut à droite
2. Clique sur **"New repository"**
3. Nom du repository : **`stockos`**
4. Description : **"Application de gestion de stock"**
5. Choisis **"Private"** (pour que personne ne voie ton code)
6. **NE COCHE PAS** "Add a README file"
7. Clique sur **"Create repository"**
8. ✅ Ton repository est créé !

---

## 📋 ÉTAPE 3 : Pousser ton Code sur GitHub (2 minutes)

### Ouvre le terminal dans le dossier de ton projet

**Sur Windows :**
- Ouvre le dossier du projet
- Clique dans la barre d'adresse
- Tape `cmd` et appuie sur Entrée

**Sur Mac :**
- Ouvre Terminal
- Tape `cd ` puis glisse le dossier du projet

### Copie-colle ces commandes UNE PAR UNE :

```bash
# 1. Initialiser Git
git init
```

```bash
# 2. Ajouter tous les fichiers
git add .
```

```bash
# 3. Créer le premier commit
git commit -m "Premier déploiement de StockOS"
```

```bash
# 4. Ajouter le repository GitHub (REMPLACE "TON_USERNAME" par ton nom d'utilisateur GitHub)
git remote add origin https://github.com/TON_USERNAME/stockos.git
```

```bash
# 5. Renommer la branche en "main"
git branch -M main
```

```bash
# 6. Pousser le code sur GitHub
git push -u origin main
```

**Si on te demande de te connecter :**
- Entre ton nom d'utilisateur GitHub
- Entre ton mot de passe GitHub (ou un token)

✅ Ton code est maintenant sur GitHub !

---

## 📋 ÉTAPE 4 : Déployer sur Railway (5 minutes)

### 1. Créer un Compte Railway

1. Va sur **https://railway.app**
2. Clique sur **"Login"**
3. Clique sur **"Login with GitHub"**
4. Autorise Railway à accéder à ton GitHub
5. ✅ Tu es connecté !

### 2. Créer un Nouveau Projet

1. Clique sur **"New Project"**
2. Clique sur **"Deploy from GitHub repo"**
3. Sélectionne **"stockos"** dans la liste
4. Attends 2-3 minutes (Railway installe tout automatiquement)
5. ✅ Ton projet est créé !

### 3. Ajouter une Base de Données MySQL

1. Dans ton projet Railway, clique sur **"+ New"**
2. Clique sur **"Database"**
3. Sélectionne **"Add MySQL"**
4. Attends 1 minute (Railway crée la base de données)
5. ✅ Ta base de données est créée !

### 4. Configurer les Variables d'Environnement

1. Clique sur ton service Laravel (celui avec le nom "stockos")
2. Va dans l'onglet **"Variables"**
3. Clique sur **"+ New Variable"**
4. Ajoute ces variables **UNE PAR UNE** :

```env
APP_NAME=StockOS
```

```env
APP_ENV=production
```

```env
APP_DEBUG=false
```

```env
DB_CONNECTION=mysql
```

```env
SESSION_DRIVER=database
```

```env
CACHE_DRIVER=database
```

```env
MAX_STORAGE_BYTES=3221225472
```

```env
MAX_STORAGE_PER_USER=104857600
```

```env
MAX_FILE_SIZE=10485760
```

**Pour les variables de base de données :**

Railway les crée automatiquement ! Tu dois juste les référencer :

```env
DB_HOST=${{MYSQL_HOST}}
```

```env
DB_PORT=${{MYSQL_PORT}}
```

```env
DB_DATABASE=${{MYSQL_DATABASE}}
```

```env
DB_USERNAME=${{MYSQL_USER}}
```

```env
DB_PASSWORD=${{MYSQL_PASSWORD}}
```

**Pour APP_URL :**

Railway génère une URL automatiquement. Tu la trouveras dans l'onglet "Settings" → "Domains".

Copie cette URL et ajoute :

```env
APP_URL=https://ton-app.up.railway.app
```

### 5. Générer la Clé d'Application

**Sur ton ordinateur**, dans le terminal du projet :

```bash
php artisan key:generate --show
```

Tu vas voir quelque chose comme :
```
base64:abcd1234efgh5678ijkl9012mnop3456qrst7890uvwx1234yzab5678
```

**Copie cette clé** et ajoute-la dans Railway :

```env
APP_KEY=base64:LA_CLE_QUE_TU_AS_COPIEE
```

### 6. Configurer le Démarrage

1. Dans Railway, va dans **"Settings"**
2. Trouve **"Custom Start Command"**
3. Colle cette commande :

```bash
php artisan migrate --force && php artisan db:seed --class=BetaTestingSeeder --force && php artisan serve --host=0.0.0.0 --port=$PORT
```

4. Clique sur **"Save"**

### 7. Redéployer

1. Va dans l'onglet **"Deployments"**
2. Clique sur **"Redeploy"**
3. Attends 2-3 minutes
4. ✅ Ton application est en ligne !

---

## 📋 ÉTAPE 5 : Obtenir l'URL de ton Site

1. Dans Railway, va dans **"Settings"**
2. Trouve **"Domains"**
3. Clique sur **"Generate Domain"**
4. Railway génère une URL comme : `https://stockos-production.up.railway.app`
5. ✅ C'est l'URL de ton site !

---

## 🎉 FÉLICITATIONS !

Ton site est maintenant en ligne !

**URL de ton site :** `https://ton-app.up.railway.app`

### Teste ton site :

1. Ouvre l'URL dans ton navigateur
2. Connecte-toi avec le compte développeur :
   - Code : `20-86`
3. Teste la création d'un produit
4. Teste une vente
5. ✅ Tout fonctionne !

---

## 🔄 Comment Mettre à Jour ton Site

Quand tu fais des modifications :

```bash
# 1. Ajouter les modifications
git add .

# 2. Créer un commit
git commit -m "Description de tes modifications"

# 3. Pousser sur GitHub
git push
```

**Railway redéploie automatiquement !** (2-3 minutes)

---

## 📱 Installer sur ton Téléphone

### Sur Android :

1. Ouvre l'URL dans Chrome
2. Clique sur les 3 points en haut à droite
3. Clique sur **"Ajouter à l'écran d'accueil"**
4. ✅ L'application est installée !

### Sur iPhone :

1. Ouvre l'URL dans Safari
2. Clique sur le bouton **"Partager"** (carré avec flèche)
3. Clique sur **"Sur l'écran d'accueil"**
4. ✅ L'application est installée !

---

## 💰 C'est Gratuit ?

**OUI !** Railway offre :
- ✅ 500 heures par mois (gratuit)
- ✅ Base de données MySQL incluse
- ✅ Parfait pour commencer

**Si tu dépasses 500h :**
- Plan Hobby : 5$/mois
- Tout illimité

---

## 🆘 Problèmes ?

### Le site ne s'ouvre pas

1. Vérifie que le déploiement est terminé (onglet "Deployments")
2. Vérifie les logs (onglet "Logs")
3. Vérifie que toutes les variables sont bien configurées

### Erreur 500

1. Va dans Railway → "Variables"
2. Vérifie que `APP_KEY` est bien configuré
3. Vérifie que les variables de base de données sont bien référencées

### La connexion ne fonctionne pas

1. Vérifie que les migrations ont bien été exécutées
2. Va dans Railway → "Logs"
3. Cherche les erreurs

---

## 📞 Besoin d'Aide ?

**Email :** editchaosam@gmail.com

**Documentation :**
- Railway : https://docs.railway.app/
- Laravel : https://laravel.com/docs

---

## ✅ Résumé des Commandes

### Pousser le code sur GitHub :
```bash
git init
git add .
git commit -m "Premier déploiement"
git remote add origin https://github.com/TON_USERNAME/stockos.git
git branch -M main
git push -u origin main
```

### Générer la clé d'application :
```bash
php artisan key:generate --show
```

### Mettre à jour le site :
```bash
git add .
git commit -m "Mise à jour"
git push
```

---

**🎉 Ton site est en ligne ! Profite bien de StockOS ! 🚀**

---

**Dernière mise à jour :** 1er mars 2026  
**Développeur :** Euloge (editchaosam@gmail.com)
