# 📦 Dossier de Téléchargements - StockOS

## 📱 Fichiers d'Installation

Ce dossier contient les fichiers d'installation pour différentes plateformes.

### Android (APK)

**Fichier** : `stockos.apk`  
**Taille** : ~5 MB  
**Version** : 1.0.0  
**Compatibilité** : Android 5.0+

**Comment générer l'APK :**

1. Utilise le script automatique :
   ```bash
   # Windows
   generer-apk.bat
   
   # Mac/Linux
   ./generer-apk.sh
   ```

2. Ou suis le guide complet : `GENERER-APK-SIMPLE.md`

3. Une fois généré, copie le fichier APK ici :
   ```bash
   cp mobile-app/android/app/build/outputs/apk/release/app-release.apk public/downloads/stockos.apk
   ```

### iOS (PWA)

iOS utilise la Progressive Web App (PWA) qui s'installe directement depuis Safari.

**Installation :**
1. Ouvre le site dans Safari
2. Appuie sur le bouton Partager (□↑)
3. Sélectionne "Sur l'écran d'accueil"
4. Appuie sur "Ajouter"

### Windows, Mac, Linux (PWA)

Ces plateformes utilisent également la PWA qui s'installe depuis le navigateur.

**Installation :**
1. Ouvre le site dans Chrome, Edge, Safari ou Firefox
2. Clique sur l'icône d'installation dans la barre d'adresse
3. Clique sur "Installer"

---

## 🔄 Mise à Jour des Fichiers

Quand tu génères une nouvelle version :

1. Génère le nouveau fichier APK
2. Copie-le dans ce dossier
3. Renomme-le en `stockos.apk`
4. Commit et push sur GitHub
5. Railway redéploie automatiquement

---

## 📊 Statistiques de Téléchargement

Pour suivre les téléchargements, tu peux ajouter un système de tracking dans le contrôleur.

---

**Dernière mise à jour** : 1er mars 2026  
**Développeur** : Euloge (editchaosam@gmail.com)
