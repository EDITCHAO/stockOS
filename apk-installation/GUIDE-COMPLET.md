# 📚 Guide Complet d'Installation - StockOS

## 🎯 Vue d'ensemble

Ce dossier contient tout ce dont vous avez besoin pour installer StockOS sur n'importe quel appareil avec mises à jour automatiques.

---

## 📦 Contenu du package

```
apk-installation/
├── android/              → Installation Android
│   ├── StockOS.apk      → Application Android
│   ├── README.md        → Guide d'installation
│   ├── build-apk.md     → Comment générer l'APK
│   └── config.json      → Configuration
│
├── windows/              → Installation Windows
│   ├── installer-stockos.exe  → Installateur
│   ├── StockOS.exe            → Version portable
│   ├── README.md              → Guide d'installation
│   └── build-windows.md       → Comment générer l'EXE
│
├── ios/                  → Installation iOS
│   └── README.md        → Guide d'installation PWA
│
├── web/                  → Accès web universel
│   ├── qr-code.png      → QR code à scanner
│   ├── qr-code.pdf      → Version imprimable
│   └── README.md        → Guide d'accès web
│
├── README.md            → Vue d'ensemble
└── GUIDE-COMPLET.md     → Ce fichier
```

---

## 🚀 Installation rapide par plateforme

### 📱 Android
```
1. Transférez StockOS.apk sur votre téléphone
2. Autorisez les sources inconnues
3. Installez l'APK
4. Ouvrez l'application
✅ Mises à jour automatiques activées
```

### 💻 Windows
```
1. Double-cliquez sur installer-stockos.exe
2. Suivez l'assistant
3. Lancez StockOS
✅ Mises à jour automatiques activées
```

### 🍎 iOS
```
1. Ouvrez Safari
2. Allez sur https://votre-domaine.com
3. Partager → Sur l'écran d'accueil
✅ Mises à jour automatiques activées
```

### 🌐 Web (Tous appareils)
```
1. Ouvrez https://votre-domaine.com
2. Installez sur l'écran d'accueil (optionnel)
✅ Mises à jour automatiques activées
```

---

## 🔄 Système de mises à jour automatiques

### Comment ça fonctionne ?

#### 1. Vérification automatique
- Au démarrage de l'application
- Toutes les heures en arrière-plan
- Lors du rafraîchissement manuel

#### 2. Détection de nouvelle version
```
Service Worker vérifie:
- Version du cache: stockos-v1.0.0
- Version serveur: stockos-v1.0.1
→ Nouvelle version détectée !
```

#### 3. Notification utilisateur
```
┌─────────────────────────────────────┐
│ 🎉 Nouvelle version disponible !   │
│                                     │
│ [Mettre à jour]  [Plus tard]       │
└─────────────────────────────────────┘
```

#### 4. Mise à jour instantanée
```
1. Téléchargement du nouveau cache
2. Activation du nouveau Service Worker
3. Rechargement de l'application
4. ✅ Mise à jour terminée !
```

### Avantages:
- ✅ Aucune réinstallation nécessaire
- ✅ Mise à jour en quelques secondes
- ✅ Aucune perte de données
- ✅ Fonctionne sur toutes les plateformes
- ✅ Notification discrète
- ✅ Choix de l'utilisateur (maintenant ou plus tard)

---

## 📊 Tableau de compatibilité

| Plateforme | Méthode | Taille | Mises à jour | Hors ligne |
|------------|---------|--------|--------------|------------|
| Android 5.0+ | APK | ~5 MB | ✅ Auto | ✅ Oui |
| iOS 11.3+ | PWA | ~0 MB | ✅ Auto | ✅ Oui |
| Windows 10+ | EXE | ~15 MB | ✅ Auto | ✅ Oui |
| macOS 10.13+ | PWA | ~0 MB | ✅ Auto | ✅ Oui |
| Linux | PWA | ~0 MB | ✅ Auto | ✅ Oui |
| Chromebook | PWA | ~0 MB | ✅ Auto | ✅ Oui |

---

## 🔧 Configuration initiale

### 1. Préparer les fichiers

#### Pour Android:
```bash
# Générer l'APK (voir android/build-apk.md)
cd android/
# Suivez les instructions dans build-apk.md
```

#### Pour Windows:
```bash
# Générer l'EXE (voir windows/build-windows.md)
cd windows/
# Suivez les instructions dans build-windows.md
```

#### Pour Web:
```bash
# Déjà prêt ! Utilisez les fichiers dans web/
cd web/
# Partagez le QR code ou l'URL
```

### 2. Configurer l'URL

Modifiez l'URL dans tous les fichiers de configuration:

**Android** (`android/config.json`):
```json
{
  "app_url": "https://votre-domaine.com"
}
```

**Windows** (`windows/config.ini`):
```ini
[Application]
URL=https://votre-domaine.com
```

**Web** (`web/qr-code.html`):
```javascript
const url = 'https://votre-domaine.com';
```

### 3. Tester

1. Installez sur un appareil de test
2. Vérifiez que l'application s'ouvre
3. Vérifiez la connexion
4. Testez le mode hors ligne
5. Testez les mises à jour

---

## 🎨 Personnalisation

### Changer l'icône

#### Android:
1. Remplacez les icônes dans `public/icons/`
2. Régénérez l'APK

#### Windows:
1. Remplacez `icon.ico`
2. Régénérez l'EXE

#### Web/iOS:
1. Remplacez les icônes dans `public/icons/`
2. Mettez à jour `manifest.json`

### Changer le nom

#### Android (`config.json`):
```json
{
  "app_name": "Votre Nom"
}
```

#### Windows (`config.ini`):
```ini
[Application]
Name=Votre Nom
```

#### Web (`manifest.json`):
```json
{
  "name": "Votre Nom",
  "short_name": "Nom Court"
}
```

### Changer les couleurs

#### Manifest (`public/manifest.json`):
```json
{
  "theme_color": "#votre-couleur",
  "background_color": "#votre-couleur"
}
```

#### Service Worker (`public/sw.js`):
```javascript
const CACHE_NAME = 'votre-app-v1.0.0';
```

---

## 📤 Distribution

### Méthode 1: Téléchargement direct

1. **Hébergez les fichiers** sur votre serveur:
```
https://votre-domaine.com/downloads/
├── StockOS.apk
├── installer-stockos.exe
└── StockOS-portable.exe
```

2. **Créez une page de téléchargement**:
```html
<a href="/downloads/StockOS.apk">Télécharger pour Android</a>
<a href="/downloads/installer-stockos.exe">Télécharger pour Windows</a>
```

### Méthode 2: QR Code

1. **Imprimez le QR code** (`web/qr-code.pdf`)
2. **Affichez** dans votre bureau/magasin
3. **Les utilisateurs scannent** et installent

### Méthode 3: Email/WhatsApp

1. **Envoyez le lien**:
```
Installez StockOS:
https://votre-domaine.com

Android: https://votre-domaine.com/downloads/StockOS.apk
Windows: https://votre-domaine.com/downloads/installer-stockos.exe
```

### Méthode 4: Google Drive/Dropbox

1. **Uploadez les fichiers**
2. **Partagez le lien**
3. **Les utilisateurs téléchargent**

### Méthode 5: Stores (Optionnel)

#### Google Play Store:
- Compte développeur: $25 (unique)
- Processus de révision: 1-7 jours
- Mises à jour: Automatiques

#### Microsoft Store:
- Compte développeur: $19/an
- Processus de révision: 1-3 jours
- Mises à jour: Automatiques

---

## 🔄 Gestion des versions

### Numérotation

Format: `MAJEUR.MINEUR.CORRECTIF`

Exemples:
- `1.0.0` - Version initiale
- `1.0.1` - Correction de bugs
- `1.1.0` - Nouvelles fonctionnalités
- `2.0.0` - Changements majeurs

### Mettre à jour

#### 1. Modifiez le code

#### 2. Changez la version dans `public/sw.js`:
```javascript
const CACHE_NAME = 'stockos-v1.0.1'; // Nouvelle version
```

#### 3. Déployez sur le serveur

#### 4. Les utilisateurs reçoivent la notification:
```
🎉 Nouvelle version disponible !
Version 1.0.1 est prête à être installée.
[Mettre à jour] [Plus tard]
```

#### 5. Mise à jour instantanée !

### Changelog

Maintenez un fichier `CHANGELOG.md`:
```markdown
# Changelog

## [1.0.1] - 2026-02-28
### Ajouté
- Nouvelle fonctionnalité X
### Corrigé
- Bug Y

## [1.0.0] - 2026-02-27
- Version initiale
```

---

## 🆘 Support et dépannage

### Problèmes courants

#### "Installation bloquée" (Android)
```
Solution:
1. Paramètres → Sécurité
2. Activez "Sources inconnues"
3. Réessayez
```

#### "Windows a protégé votre PC"
```
Solution:
1. Cliquez sur "Informations complémentaires"
2. Cliquez sur "Exécuter quand même"
```

#### "Ajouter à l'écran d'accueil" n'apparaît pas (iOS)
```
Solution:
1. Utilisez Safari (pas Chrome)
2. Vérifiez iOS 11.3+
3. Redémarrez Safari
```

#### "Mise à jour échoue"
```
Solution:
1. Vérifiez la connexion internet
2. Fermez et rouvrez l'application
3. Videz le cache
4. Réinstallez si nécessaire
```

### Logs et diagnostics

#### Android:
```bash
adb logcat | grep StockOS
```

#### Windows:
```
%APPDATA%\StockOS\logs\app.log
```

#### Web:
```
F12 → Console → Recherchez "Service Worker"
```

---

## 📞 Contact et support

### Documentation:
- Chaque dossier contient un README détaillé
- Guides de construction inclus
- FAQ dans chaque section

### Support technique:
- Email: support@stockos.com
- Documentation: Ce dossier
- Logs: Voir section ci-dessus

---

## ✅ Checklist de déploiement

### Avant distribution:

- [ ] APK Android généré et testé
- [ ] EXE Windows généré et testé
- [ ] PWA iOS testée sur Safari
- [ ] Accès web testé sur tous navigateurs
- [ ] Mises à jour automatiques testées
- [ ] Mode hors ligne testé
- [ ] QR codes générés
- [ ] Documentation complète
- [ ] URL de production configurée
- [ ] HTTPS activé
- [ ] Certificat SSL valide
- [ ] Icônes correctes
- [ ] Nom d'application correct
- [ ] Version correcte partout
- [ ] Tests sur appareils réels
- [ ] Changelog à jour

---

## 🎉 Félicitations !

Vous avez maintenant un package complet pour distribuer StockOS sur tous les appareils avec mises à jour automatiques !

### Prochaines étapes:

1. ✅ Générez les fichiers manquants (APK, EXE)
2. ✅ Testez sur différents appareils
3. ✅ Distribuez aux utilisateurs
4. ✅ Profitez des mises à jour automatiques !

---

**🚀 StockOS - Disponible partout, mis à jour automatiquement !**
