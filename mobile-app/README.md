# 📱 StockOS Mobile - Application Native

Application mobile native pour Android et iOS construite avec React Native.

## 🚀 Installation

### Prérequis

**Node.js et npm :**
```bash
# Vérifier l'installation
node --version
npm --version
```

**React Native CLI :**
```bash
npm install -g react-native-cli
```

**Pour Android :**
- Android Studio
- JDK 11 ou supérieur
- Android SDK

**Pour iOS (Mac uniquement) :**
- Xcode 12 ou supérieur
- CocoaPods

### Installation du Projet

```bash
cd mobile-app
npm install
```

**Pour iOS :**
```bash
cd ios
pod install
cd ..
```

## 🏃 Lancer l'Application

### Android

```bash
# Démarrer le serveur Metro
npm start

# Dans un autre terminal
npm run android
```

### iOS (Mac uniquement)

```bash
npm run ios
```

## 📦 Générer l'APK (Android)

### APK de Debug

```bash
cd android
./gradlew assembleDebug
```

L'APK sera dans : `android/app/build/outputs/apk/debug/app-debug.apk`

### APK de Release (Production)

1. **Générer une clé de signature**

```bash
cd android/app
keytool -genkeypair -v -storetype PKCS12 -keystore stockos-release-key.keystore -alias stockos-key-alias -keyalg RSA -keysize 2048 -validity 10000
```

2. **Configurer gradle.properties**

Fichier `android/gradle.properties` :
```properties
STOCKOS_UPLOAD_STORE_FILE=stockos-release-key.keystore
STOCKOS_UPLOAD_KEY_ALIAS=stockos-key-alias
STOCKOS_UPLOAD_STORE_PASSWORD=ton_mot_de_passe
STOCKOS_UPLOAD_KEY_PASSWORD=ton_mot_de_passe
```

3. **Générer l'APK**

```bash
cd android
./gradlew assembleRelease
```

L'APK sera dans : `android/app/build/outputs/apk/release/app-release.apk`

## 📱 Installer l'APK sur Android

### Méthode 1 : Via USB

```bash
adb install android/app/build/outputs/apk/release/app-release.apk
```

### Méthode 2 : Téléchargement Direct

1. Copier l'APK sur un serveur web
2. Télécharger depuis le téléphone
3. Autoriser l'installation depuis des sources inconnues
4. Installer l'APK

## 🍎 Générer l'Application iOS

### Archive pour TestFlight

1. Ouvrir Xcode
2. Sélectionner le schéma "Release"
3. Product → Archive
4. Distribuer sur TestFlight

### IPA pour Installation Directe

```bash
cd ios
xcodebuild -workspace StockOS.xcworkspace -scheme StockOS -configuration Release archive -archivePath build/StockOS.xcarchive
xcodebuild -exportArchive -archivePath build/StockOS.xcarchive -exportPath build -exportOptionsPlist exportOptions.plist
```

## 🔧 Configuration

### URL de l'API

Fichier `src/config/api.js` :
```javascript
export const API_URL = 'https://ton-domaine.com';
// ou pour développement local
// export const API_URL = 'http://192.168.1.10:8000';
```

## 📂 Structure du Projet

```
mobile-app/
├── android/              # Code Android natif
├── ios/                  # Code iOS natif
├── src/
│   ├── screens/          # Écrans de l'application
│   │   ├── LoginScreen.js
│   │   ├── DashboardScreen.js
│   │   ├── ProductsScreen.js
│   │   └── ...
│   ├── components/       # Composants réutilisables
│   ├── navigation/       # Navigation
│   ├── services/         # Services API
│   ├── store/            # État global (Redux)
│   └── config/           # Configuration
├── package.json
└── README.md
```

## 🎨 Fonctionnalités

- ✅ Connexion / Inscription
- ✅ Dashboard en temps réel
- ✅ Gestion des produits
- ✅ Gestion des ventes
- ✅ Gestion des approvisionnements
- ✅ Mouvements de stock
- ✅ Historique et rapports
- ✅ Téléchargement PDF/Excel
- ✅ Mode hors ligne
- ✅ Notifications push
- ✅ Synchronisation automatique

## 📞 Support

- Email : editchaosam@gmail.com
- Documentation : Voir les fichiers .md du projet

---

**Version :** 1.0.0
**Développeur :** Euloge (editchaosam@gmail.com)
