# 🔨 Générer l'application Windows - StockOS

## 📋 Méthodes de génération

---

## 🚀 Méthode 1: Electron (Recommandée)

### Installation:

```bash
npm install -g electron-packager
```

### Créer le projet Electron:

1. **Créez un dossier `electron-app`**

2. **Créez `package.json`:**
```json
{
  "name": "stockos",
  "version": "1.0.0",
  "main": "main.js",
  "scripts": {
    "start": "electron .",
    "build": "electron-packager . StockOS --platform=win32 --arch=x64 --icon=icon.ico --out=dist"
  },
  "dependencies": {
    "electron": "^latest",
    "electron-updater": "^latest"
  }
}
```

3. **Créez `main.js`:**
```javascript
const { app, BrowserWindow } = require('electron');
const { autoUpdater } = require('electron-updater');

let mainWindow;

function createWindow() {
  mainWindow = new BrowserWindow({
    width: 1200,
    height: 800,
    icon: 'icon.ico',
    webPreferences: {
      nodeIntegration: false,
      contextIsolation: true
    }
  });

  // Charger votre application web
  mainWindow.loadURL('https://votre-domaine.com');
  // OU pour développement local:
  // mainWindow.loadURL('http://192.168.1.66:8000');

  // Vérifier les mises à jour
  autoUpdater.checkForUpdatesAndNotify();
}

app.whenReady().then(createWindow);

// Mises à jour automatiques
autoUpdater.on('update-available', () => {
  mainWindow.webContents.send('update_available');
});

autoUpdater.on('update-downloaded', () => {
  mainWindow.webContents.send('update_downloaded');
});
```

4. **Construire:**
```bash
npm install
npm run build
```

5. **Résultat:**
   - Fichier: `dist/StockOS-win32-x64/StockOS.exe`

---

## 🛠️ Méthode 2: PWA to EXE (Plus simple)

### Avec PWA2Desktop:

1. **Installez:**
```bash
npm install -g pwa-to-desktop
```

2. **Générez:**
```bash
pwa-to-desktop --url https://votre-domaine.com --name StockOS --icon icon.ico
```

3. **Résultat:**
   - Fichier EXE généré automatiquement

---

## 📦 Méthode 3: Nativefier

### Installation:

```bash
npm install -g nativefier
```

### Génération:

```bash
nativefier "https://votre-domaine.com" \
  --name "StockOS" \
  --icon "icon.ico" \
  --width 1200 \
  --height 800 \
  --single-instance \
  --internal-urls ".*" \
  --auto-hide-menu-bar
```

### Résultat:
- Dossier avec l'application complète
- Fichier `StockOS.exe` à l'intérieur

---

## 🎁 Méthode 4: Créer un installateur (NSIS)

### Installation NSIS:
1. Téléchargez: https://nsis.sourceforge.io/Download
2. Installez NSIS

### Créez `installer.nsi`:

```nsis
!define APP_NAME "StockOS"
!define APP_VERSION "1.0.0"
!define APP_PUBLISHER "StockOS Team"
!define APP_URL "https://stockos.com"
!define APP_EXE "StockOS.exe"

Name "${APP_NAME}"
OutFile "installer-stockos.exe"
InstallDir "$PROGRAMFILES\${APP_NAME}"

Page directory
Page instfiles

Section "Install"
  SetOutPath "$INSTDIR"
  File "StockOS.exe"
  File "icon.ico"
  
  CreateDirectory "$SMPROGRAMS\${APP_NAME}"
  CreateShortCut "$SMPROGRAMS\${APP_NAME}\${APP_NAME}.lnk" "$INSTDIR\${APP_EXE}"
  CreateShortCut "$DESKTOP\${APP_NAME}.lnk" "$INSTDIR\${APP_EXE}"
  
  WriteUninstaller "$INSTDIR\Uninstall.exe"
SectionEnd

Section "Uninstall"
  Delete "$INSTDIR\${APP_EXE}"
  Delete "$INSTDIR\icon.ico"
  Delete "$INSTDIR\Uninstall.exe"
  Delete "$SMPROGRAMS\${APP_NAME}\${APP_NAME}.lnk"
  Delete "$DESKTOP\${APP_NAME}.lnk"
  RMDir "$SMPROGRAMS\${APP_NAME}"
  RMDir "$INSTDIR"
SectionEnd
```

### Compiler:
```bash
makensis installer.nsi
```

### Résultat:
- `installer-stockos.exe` - Installateur Windows

---

## 🔄 Ajouter les mises à jour automatiques

### Avec Electron Updater:

1. **Installez:**
```bash
npm install electron-updater
```

2. **Dans `main.js`:**
```javascript
const { autoUpdater } = require('electron-updater');

// Vérifier au démarrage
app.on('ready', () => {
  autoUpdater.checkForUpdatesAndNotify();
});

// Vérifier toutes les heures
setInterval(() => {
  autoUpdater.checkForUpdatesAndNotify();
}, 3600000);

// Événements
autoUpdater.on('update-available', () => {
  dialog.showMessageBox({
    type: 'info',
    title: 'Mise à jour disponible',
    message: 'Une nouvelle version est disponible. Téléchargement en cours...'
  });
});

autoUpdater.on('update-downloaded', () => {
  dialog.showMessageBox({
    type: 'info',
    title: 'Mise à jour prête',
    message: 'La mise à jour va être installée au redémarrage.',
    buttons: ['Redémarrer', 'Plus tard']
  }).then((result) => {
    if (result.response === 0) {
      autoUpdater.quitAndInstall();
    }
  });
});
```

3. **Créez `dev-app-update.yml`:**
```yaml
provider: github
owner: votre-username
repo: stockos
```

---

## 🎨 Créer l'icône

### Convertir SVG en ICO:

1. **En ligne:**
   - https://convertio.co/svg-ico/
   - Uploadez votre logo
   - Téléchargez le .ico

2. **Avec ImageMagick:**
```bash
convert icon.svg -define icon:auto-resize=256,128,64,48,32,16 icon.ico
```

---

## 📊 Configuration de l'application

### Fichier `config.ini`:

```ini
[Application]
Name=StockOS
Version=1.0.0
URL=https://votre-domaine.com
FallbackURL=http://192.168.1.66:8000

[Window]
Width=1200
Height=800
Resizable=true
Fullscreen=false

[Updates]
Enabled=true
CheckInterval=3600
AutoDownload=true
AutoInstall=false

[Cache]
Enabled=true
MaxSize=100
ClearOnUpdate=false

[Features]
DevTools=false
ContextMenu=true
ExternalLinks=true
```

---

## ✅ Checklist avant distribution

- [ ] L'application se lance correctement
- [ ] L'URL est correcte
- [ ] L'icône s'affiche
- [ ] Les mises à jour fonctionnent
- [ ] Le mode hors ligne fonctionne
- [ ] L'installateur fonctionne
- [ ] La désinstallation fonctionne
- [ ] Testé sur Windows 10 et 11
- [ ] Aucune erreur dans les logs

---

## 📦 Structure finale

```
apk-installation/windows/
├── installer-stockos.exe    (Installateur)
├── StockOS.exe              (Application portable)
├── config.ini               (Configuration)
├── README.md                (Guide utilisateur)
└── build-windows.md         (Ce fichier)
```

---

## 🚀 Distribution

### Option 1: Téléchargement direct
- Hébergez sur votre serveur
- Partagez le lien

### Option 2: Microsoft Store
- Créez un compte développeur
- Soumettez l'application
- Processus de révision

### Option 3: GitHub Releases
- Créez une release
- Uploadez les fichiers
- Utilisateurs téléchargent depuis GitHub

---

## 🆘 Problèmes courants

### "Electron not found"
```bash
npm install -g electron
```

### "Build failed"
- Vérifiez Node.js version (14+)
- Vérifiez npm version
- Supprimez `node_modules` et réinstallez

### "Icon not found"
- Vérifiez le chemin de l'icône
- Utilisez un chemin absolu
- Format: .ico pour Windows

---

**🎉 Votre application Windows est prête !**
