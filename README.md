# 📦 StockOS - Gestion de Stock Professionnelle

Application web de gestion de stock développée avec Laravel 12.

![Laravel](https://img.shields.io/badge/Laravel-12-red)
![PHP](https://img.shields.io/badge/PHP-8.2-blue)

---

## 🚀 Fonctionnalités

- ✅ Gestion des produits, ventes et approvisionnements
- ✅ Dashboard avec statistiques en temps réel
- ✅ Système multi-utilisateurs avec isolation des données
- ✅ PWA installable sur tous les appareils
- ✅ Système de beta testing
- ✅ Rapport de bugs automatique

---

## 📱 Installation

### Pour les Utilisateurs

Visitez `/download` pour installer l'application sur votre appareil :
- Android, iOS, Windows, Mac, Linux

### Pour les Développeurs

**Installation Rapide (Windows) :**
```bash
# Double-clique sur ce fichier
installer.bat
```

**Installation Manuelle :**
```bash
# Installation
composer install
npm install

# Configuration
cp .env.example .env
php artisan key:generate

# Base de données
php artisan migrate
php artisan db:seed --class=BetaTestingSeeder

# Lancer le serveur
php artisan serve
```

**Guide complet :** Consulte `INSTALLATION-RAPIDE.md`

---

## 🔑 Comptes par Défaut

**Développeur** : Code `20-86`  
**Beta Tester** : `bawi-studio` / `bawi2026`

---

## 🚀 Déploiement

Consultez `DEPLOIEMENT-ULTRA-SIMPLE.md` pour déployer sur Railway.

---

## 📞 Support

**Email** : editchaosam@gmail.com

---

**© 2026 StockOS - Tous droits réservés**
