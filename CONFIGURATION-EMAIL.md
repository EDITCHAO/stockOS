# 📧 Configuration de l'Email pour les Rapports de Bugs

## Système de Rapport de Bugs Automatique

L'application StockOS envoie automatiquement les rapports de bugs à **editchaosam@gmail.com** lorsqu'une erreur se produit.

## Configuration Gmail

### Étape 1 : Créer un Mot de Passe d'Application Gmail

1. Va sur ton compte Google : https://myaccount.google.com/
2. Clique sur **Sécurité** dans le menu de gauche
3. Active la **Validation en deux étapes** (si ce n'est pas déjà fait)
4. Cherche **Mots de passe des applications**
5. Clique sur **Créer** et sélectionne :
   - Application : **Autre (nom personnalisé)**
   - Nom : **StockOS**
6. Google va générer un mot de passe de 16 caractères
7. **COPIE CE MOT DE PASSE** (tu ne pourras plus le voir après)

### Étape 2 : Configurer le fichier .env

Ouvre ton fichier `.env` et modifie ces lignes :

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=editchaosam@gmail.com
MAIL_PASSWORD=ton_mot_de_passe_application_ici
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="editchaosam@gmail.com"
MAIL_FROM_NAME="StockOS"
```

**Important :** Remplace `ton_mot_de_passe_application_ici` par le mot de passe de 16 caractères généré par Google.

### Étape 3 : Tester l'envoi d'email

Pour tester si l'email fonctionne, tu peux :

1. Provoquer une erreur volontaire dans l'application
2. Ou utiliser la console du navigateur :
```javascript
reportBug("Test d'envoi d'email", {test: true});
```

## Comment ça Marche ?

### Détection Automatique des Bugs

Le système détecte automatiquement :
- ❌ **Erreurs JavaScript** : Toutes les erreurs non gérées
- 🔄 **Promesses rejetées** : Erreurs asynchrones
- 📦 **Ressources manquantes** : Images, scripts, CSS qui ne chargent pas

### Informations Envoyées

Chaque rapport contient :
- 📅 Date et heure de l'erreur
- 👤 Informations utilisateur (nom, email, ID)
- 🌐 URL de la page
- 💻 Navigateur et système d'exploitation
- ❌ Message d'erreur détaillé
- 📋 Stack trace complet

### Rapport Manuel

Tu peux aussi rapporter manuellement un bug depuis la console :
```javascript
reportBug("Description du problème", {
    action: "Ce que je faisais",
    expected: "Ce qui devrait se passer",
    actual: "Ce qui s'est passé"
});
```

## Stockage Local

### Base de Données SQLite

L'application utilise **SQLite** qui stocke toutes les données directement sur l'appareil :
- 📁 Fichier : `database/database.sqlite`
- 💾 Taille : Jusqu'à 3 Go
- 🔒 Données privées par utilisateur
- 📱 Fonctionne hors ligne

### Avantages du Stockage Local

- ✅ Pas besoin de serveur MySQL
- ✅ Données stockées sur l'appareil
- ✅ Fonctionne sans connexion internet
- ✅ Rapide et léger
- ✅ Chaque client a ses propres données

## Alternatives d'Email (si Gmail ne fonctionne pas)

### Option 1 : Mailtrap (Développement)
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=ton_username_mailtrap
MAIL_PASSWORD=ton_password_mailtrap
```

### Option 2 : SendGrid (Production)
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.sendgrid.net
MAIL_PORT=587
MAIL_USERNAME=apikey
MAIL_PASSWORD=ta_clé_api_sendgrid
```

### Option 3 : Mailgun
```env
MAIL_MAILER=mailgun
MAILGUN_DOMAIN=ton_domaine.mailgun.org
MAILGUN_SECRET=ta_clé_api_mailgun
```

## Dépannage

### L'email ne s'envoie pas ?

1. **Vérifie le fichier .env** : Les informations sont-elles correctes ?
2. **Vérifie les logs** : `storage/logs/laravel.log`
3. **Test de connexion SMTP** :
```bash
php artisan tinker
Mail::raw('Test', function($msg) { $msg->to('editchaosam@gmail.com')->subject('Test'); });
```

### Erreur "Authentication failed" ?

- Le mot de passe d'application est incorrect
- La validation en deux étapes n'est pas activée
- Le compte Gmail bloque les applications moins sécurisées

### Les emails vont dans les spams ?

- Ajoute `editchaosam@gmail.com` à tes contacts
- Marque les emails comme "Non spam"
- Configure SPF/DKIM si tu utilises un domaine personnalisé

## Support

Si tu as des problèmes, vérifie :
1. Les logs Laravel : `storage/logs/laravel.log`
2. La console du navigateur (F12)
3. Les emails dans les spams

---

**Note :** Le système de rapport de bugs est maintenant actif sur toutes les pages de l'application ! 🛡️
