@echo off
chcp 65001 >nul
echo.
echo ========================================
echo   INSTALLATION STOCKOS
echo ========================================
echo.

REM Vérifier si Composer est installé
where composer >nul 2>nul
if %ERRORLEVEL% NEQ 0 (
    echo ❌ Composer n'est pas installé !
    echo.
    echo Télécharge Composer ici : https://getcomposer.org/download/
    echo.
    pause
    exit /b 1
)

echo ✅ Composer est installé
echo.

REM Installer les dépendances
echo 📦 Installation des dépendances PHP...
call composer install

echo.
echo 📦 Installation des dépendances JavaScript...
call npm install

echo.
echo 🔑 Génération de la clé d'application...
php artisan key:generate

echo.
echo 📊 Exécution des migrations...
php artisan migrate

echo.
echo 🧪 Création des données de test...
php artisan db:seed --class=BetaTestingSeeder

echo.
echo ========================================
echo   ✅ INSTALLATION TERMINÉE !
echo ========================================
echo.
echo Pour démarrer le serveur :
echo   php artisan serve
echo.
echo Puis ouvre : http://localhost:8000
echo.
echo Comptes de test :
echo   - Développeur : Code 20-86
echo   - Beta Tester : bawi-studio / bawi2026
echo.
pause
