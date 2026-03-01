# 🚀 Installation Rapide - StockOS

## ⚡ Installation en 5 Minutes

### 1. Cloner le Projet

```bash
git clone https://github.com/TON_USERNAME/stockos.git
cd stockos
```

### 2. Installer les Dépendances

```bash
composer install
npm install
```

### 3. Configuration

```bash
# Copier le fichier .env
cp .env.example .env

# Générer la clé d'application
php artisan key:generate
```

### 4. Configurer la Base de Données

Édite le fichier `.env` :

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=stockos
DB_USERNAME=root
DB_PASSWORD=ton_mot_de_passe
```

### 5. Créer la Base de Données

**Option 1 : Ligne de commande**
```bash
mysql -u root -p
CREATE DATABASE stockos;
exit;
```

**Option 2 : phpMyAdmin**
1. Ouvre http://localhost/phpmyadmin
2. Clique sur "Nouvelle base de données"
3. Nom : `stockos`
4. Clique sur "Créer"

### 6. Exécuter les Migrations

```bash
php artisan migrate
```

### 7. Créer les Données de Test

```bash
php artisan db:seed --class=BetaTestingSeeder
```

### 8. Lancer le Serveur

```bash
php artisan serve
```

Ouvre http://localhost:8000

---

## ✅ Vérification

### Comptes de Test

**Développeur :**
- Code : `20-86`

**Beta Tester :**
- Username : `bawi-studio`
- Password : `bawi2026`

### Pages à Tester

1. **Accueil** : http://localhost:8000
2. **Téléchargement** : http://localhost:8000/download
3. **Dashboard** : Connecte-toi avec le code `20-86`
4. **Versions** : http://localhost:8000/admin/versions

---

## 🐛 Problèmes Courants

### Erreur : Table 'app_versions' doesn't exist

**Solution :**
```bash
php artisan migrate
php artisan db:seed --class=BetaTestingSeeder
```

### Erreur : SQLSTATE[HY000] [1045] Access denied

**Solution :**
- Vérifie le mot de passe MySQL dans `.env`
- Vérifie que MySQL est démarré

### Erreur : No application encryption key

**Solution :**
```bash
php artisan key:generate
```

### Le serveur ne démarre pas

**Solution :**
- Vérifie que le port 8000 n'est pas utilisé
- Utilise un autre port : `php artisan serve --port=8001`

---

## 🔄 Réinitialiser l'Application

Si tu veux repartir de zéro :

```bash
# Supprimer toutes les données
php artisan migrate:fresh

# Recréer les données de test
php artisan db:seed --class=BetaTestingSeeder
```

---

## 📚 Documentation

- **LISEZMOI.md** : Guide rapide
- **DEPLOIEMENT-ULTRA-SIMPLE.md** : Déployer sur Railway
- **CONFIGURATION-EMAIL.md** : Configurer Gmail

---

**Dernière mise à jour** : 1er mars 2026  
**Développeur** : Euloge (editchaosam@gmail.com)
