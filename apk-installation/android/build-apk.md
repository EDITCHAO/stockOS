# 🔨 Générer l'APK Android - StockOS

## 📋 Prérequis

Pour générer un APK de votre PWA, vous avez plusieurs options:

---

## 🚀 Méthode 1: PWABuilder (Recommandée - Gratuit)

### Étapes:

1. **Allez sur PWABuilder**
   ```
   https://www.pwabuilder.com/
   ```

2. **Entrez l'URL de votre application**
   ```
   https://votre-domaine.com
   ```
   ⚠️ Note: Doit être en HTTPS pour fonctionner

3. **Cliquez sur "Start"**
   - PWABuilder analyse votre application
   - Vérifie le manifest et le service worker

4. **Allez dans l'onglet "Package"**
   - Sélectionnez "Android"
   - Configurez les options:
     - Package ID: `com.stockos.app`
     - App name: `StockOS`
     - Version: `1.0.0`

5. **Téléchargez le package**
   - Cliquez sur "Generate"
   - Téléchargez le fichier ZIP
   - Extrayez et trouvez `app-release-signed.apk`

6. **Renommez et placez**
   ```
   Renommez: app-release-signed.apk → StockOS.apk
   Placez dans: apk-installation/android/
   ```

---

## 🛠️ Méthode 2: Bubblewrap (Ligne de commande)

### Installation:

```bash
npm install -g @bubblewrap/cli
```

### Génération:

```bash
# Initialiser le projet
bubblewrap init --manifest https://votre-domaine.com/manifest.json

# Construire l'APK
bubblewrap build

# L'APK sera dans: app-release-signed.apk
```

---

## 📦 Méthode 3: Android Studio (Avancé)

### Prérequis:
- Android Studio installé
- JDK 8 ou supérieur
- Android SDK

### Étapes:

1. **Créer un nouveau projet**
   - File → New → New Project
   - Sélectionnez "Empty Activity"

2. **Configurer le WebView**
   - Modifiez `MainActivity.java` pour charger votre URL
   - Activez JavaScript

3. **Configurer le Manifest**
   - Ajoutez les permissions internet
   - Configurez l'icône et le nom

4. **Build l'APK**
   - Build → Build Bundle(s) / APK(s) → Build APK(s)
   - Trouvez l'APK dans `app/build/outputs/apk/`

---

## 🌐 Méthode 4: TWA (Trusted Web Activity)

### Avec TWA Builder:

1. **Allez sur**
   ```
   https://appmaker.xyz/pwa-to-apk
   ```

2. **Entrez les informations**
   - URL de l'application
   - Nom de l'application
   - Icône

3. **Générez l'APK**
   - Téléchargez le fichier généré
   - Placez dans le dossier android/

---

## 📝 Configuration requise

### Fichier manifest.json (Déjà créé)
```json
{
  "name": "StockOS",
  "short_name": "StockOS",
  "start_url": "/",
  "display": "standalone",
  "theme_color": "#2563eb",
  "background_color": "#ffffff",
  "icons": [...]
}
```

### Service Worker (Déjà créé)
- Fichier: `public/sw.js`
- Cache intelligent
- Mode hors ligne

---

## 🔑 Signature de l'APK

### Générer une clé de signature:

```bash
keytool -genkey -v -keystore stockos.keystore -alias stockos -keyalg RSA -keysize 2048 -validity 10000
```

### Signer l'APK:

```bash
jarsigner -verbose -sigalg SHA1withRSA -digestalg SHA1 -keystore stockos.keystore StockOS-unsigned.apk stockos
```

### Optimiser avec zipalign:

```bash
zipalign -v 4 StockOS-unsigned.apk StockOS.apk
```

---

## ✅ Vérification de l'APK

### Tester l'APK:

```bash
# Installer sur un appareil connecté
adb install StockOS.apk

# Vérifier la signature
jarsigner -verify -verbose -certs StockOS.apk
```

---

## 📊 Taille de l'APK

### Optimisation:
- APK de base: ~2-5 MB
- Avec icônes: ~5-8 MB
- Optimisé: ~3-6 MB

### Réduire la taille:
- Compresser les images
- Utiliser WebP pour les icônes
- Minifier le code

---

## 🔄 Mises à jour

### L'APK inclut:
- ✅ Vérification automatique des mises à jour
- ✅ Notification de nouvelle version
- ✅ Mise à jour du contenu web automatique
- ✅ Pas besoin de republier l'APK pour les mises à jour de contenu

### Quand republier l'APK:
- Changement de l'URL de base
- Changement des permissions
- Changement de l'icône
- Mise à jour majeure de la structure

---

## 🚀 Publication

### Google Play Store:
1. Créez un compte développeur ($25 unique)
2. Préparez les assets (icônes, screenshots)
3. Uploadez l'APK
4. Remplissez les informations
5. Soumettez pour révision

### Distribution directe:
1. Hébergez l'APK sur votre serveur
2. Partagez le lien de téléchargement
3. Les utilisateurs installent manuellement

---

## 📱 Test avant distribution

### Checklist:
- [ ] L'APK s'installe correctement
- [ ] L'application s'ouvre sans erreur
- [ ] La connexion internet fonctionne
- [ ] Le mode hors ligne fonctionne
- [ ] Les mises à jour automatiques fonctionnent
- [ ] L'icône s'affiche correctement
- [ ] Le splash screen s'affiche
- [ ] Toutes les fonctionnalités marchent

---

## 🆘 Problèmes courants

### "Build failed"
- Vérifiez que le manifest.json est valide
- Vérifiez que toutes les icônes existent
- Vérifiez la connexion internet

### "APK non signé"
- Générez une clé de signature
- Signez l'APK avec jarsigner

### "Installation échoue"
- Vérifiez la compatibilité Android
- Vérifiez que l'APK n'est pas corrompu
- Essayez sur un autre appareil

---

**🎉 Votre APK est prêt à être distribué !**
