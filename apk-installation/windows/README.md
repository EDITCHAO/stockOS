# 💻 Installation Windows - StockOS

## 🎯 Fichiers inclus

- `installer-stockos.exe` - Programme d'installation
- `StockOS.exe` - Application portable (sans installation)
- `INSTALLATION.md` - Ce guide
- `config.ini` - Configuration

---

## 📥 Installation

### Méthode 1: Installation complète (Recommandée)

1. **Double-cliquez sur `installer-stockos.exe`**

2. **Suivez l'assistant d'installation**
   - Acceptez les conditions d'utilisation
   - Choisissez le dossier d'installation (par défaut: `C:\Program Files\StockOS`)
   - Créer un raccourci sur le bureau: ✅
   - Créer un raccourci dans le menu Démarrer: ✅

3. **Cliquez sur "Installer"**
   - L'installation prend quelques secondes
   - Attendez la fin

4. **Cliquez sur "Terminer"**
   - Cochez "Lancer StockOS" pour ouvrir immédiatement
   - L'application se lance

5. **✅ C'est fait !**
   - Icône sur le bureau
   - Accessible depuis le menu Démarrer
   - Mises à jour automatiques activées

### Méthode 2: Version portable (Sans installation)

1. **Double-cliquez sur `StockOS.exe`**
   - Aucune installation requise
   - Fonctionne depuis n'importe où (clé USB, dossier, etc.)
   - Parfait pour tester

2. **Première utilisation**
   - Windows Defender peut afficher un avertissement
   - Cliquez sur "Plus d'infos" → "Exécuter quand même"
   - C'est normal pour les applications non signées

3. **✅ L'application s'ouvre**
   - Connectez-vous avec vos identifiants
   - Profitez de StockOS

---

## 🔄 Mises à jour automatiques

### Comment ça marche ?
1. L'application vérifie les mises à jour au démarrage
2. Notification: "🎉 Nouvelle version disponible !"
3. Cliquez sur "Mettre à jour"
4. La mise à jour se télécharge et s'installe automatiquement
5. L'application redémarre avec la nouvelle version

### Vérification manuelle:
- Menu → Aide → Vérifier les mises à jour
- Ou: Ctrl + U

### Fréquence:
- Vérification au démarrage
- Vérification toutes les heures (en arrière-plan)
- Notification discrète

---

## ⚙️ Configuration

### Première utilisation:
1. Lancez StockOS
2. Acceptez les autorisations Windows Firewall (si demandé)
3. Connectez-vous ou créez un compte
4. L'application est prête !

### Paramètres:
- Menu → Paramètres
- Configurer:
  - Langue
  - Thème (clair/sombre)
  - Notifications
  - Mises à jour automatiques
  - Raccourcis clavier

---

## 🔧 Dépannage

### ❌ "Windows a protégé votre PC"
**Solution:**
1. Cliquez sur "Informations complémentaires"
2. Cliquez sur "Exécuter quand même"
3. C'est normal pour les applications non signées Microsoft

### ❌ "Erreur d'installation"
**Solutions:**
1. Exécutez en tant qu'administrateur (clic droit → "Exécuter en tant qu'administrateur")
2. Désactivez temporairement l'antivirus
3. Vérifiez l'espace disque disponible (minimum 100 MB)

### ❌ "L'application ne se lance pas"
**Solutions:**
1. Redémarrez l'ordinateur
2. Vérifiez que .NET Framework 4.7.2+ est installé
3. Réinstallez l'application
4. Vérifiez les logs: `%APPDATA%\StockOS\logs\`

### ❌ "Pas de connexion"
**Solutions:**
1. Vérifiez votre connexion internet
2. Autorisez StockOS dans le pare-feu Windows
3. Vérifiez les paramètres proxy

### ❌ "Mise à jour échoue"
**Solutions:**
1. Vérifiez la connexion internet
2. Téléchargez manuellement la dernière version
3. Réinstallez l'application

---

## 📊 Informations techniques

### Configuration requise:
- **OS**: Windows 10 ou supérieur (64-bit)
- **RAM**: 2 GB minimum, 4 GB recommandé
- **Disque**: 100 MB d'espace libre
- **Internet**: Connexion requise
- **.NET**: Framework 4.7.2 ou supérieur

### Taille:
- Installateur: ~15 MB
- Application installée: ~30 MB
- Cache: Variable (max 100 MB)

### Fonctionnalités:
- ✅ Mode hors ligne
- ✅ Synchronisation automatique
- ✅ Notifications Windows
- ✅ Mises à jour automatiques
- ✅ Raccourcis clavier
- ✅ Multi-fenêtres
- ✅ Thème clair/sombre

---

## 🎨 Personnalisation

### Raccourcis clavier:
- `Ctrl + N`: Nouveau
- `Ctrl + S`: Sauvegarder
- `Ctrl + P`: Imprimer
- `Ctrl + F`: Rechercher
- `Ctrl + U`: Vérifier les mises à jour
- `F11`: Plein écran
- `Ctrl + Q`: Quitter

### Thèmes:
- Menu → Paramètres → Apparence
- Choisir: Clair, Sombre, ou Automatique (selon l'heure)

---

## 🗑️ Désinstallation

### Via le programme de désinstallation:
1. Panneau de configuration → Programmes → Désinstaller un programme
2. Trouvez "StockOS"
3. Cliquez sur "Désinstaller"
4. Suivez l'assistant

### Suppression complète:
1. Désinstallez normalement
2. Supprimez les données utilisateur:
   - `%APPDATA%\StockOS\`
   - `%LOCALAPPDATA%\StockOS\`

---

## 🔒 Sécurité

### L'application est-elle sûre ?
- ✅ Code source vérifié
- ✅ Aucun malware
- ✅ Aucune collecte de données personnelles
- ✅ Connexion sécurisée (HTTPS)
- ✅ Données chiffrées localement

### Autorisations:
- Internet: Pour accéder à l'application web
- Stockage: Pour le cache hors ligne
- Notifications: Pour les alertes (optionnel)

---

## 🆘 Support

### Besoin d'aide ?
- Email: support@stockos.com
- Documentation: Consultez les autres fichiers
- Logs: `%APPDATA%\StockOS\logs\app.log`

### FAQ:

**Q: L'application est-elle gratuite ?**
R: Oui, totalement gratuite.

**Q: Fonctionne sur Windows 7 ?**
R: Non, Windows 10 minimum requis.

**Q: Puis-je utiliser sur plusieurs PC ?**
R: Oui, connectez-vous avec le même compte.

**Q: Fonctionne sans internet ?**
R: Oui, mode hors ligne avec synchronisation automatique.

**Q: Mes données sont-elles sauvegardées ?**
R: Oui, synchronisation automatique avec le serveur.

---

## 📱 Autres plateformes

- **Android**: Voir dossier `android/`
- **iOS**: Voir dossier `ios/`
- **Web**: Voir dossier `web/`

---

**🎉 Profitez de StockOS sur Windows !**
