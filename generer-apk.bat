@echo off
echo ========================================
echo   GENERATION APK STOCKOS
echo ========================================
echo.

echo [1/5] Verification de Node.js...
node --version >nul 2>&1
if errorlevel 1 (
    echo ERREUR: Node.js n'est pas installe!
    echo Telecharger depuis: https://nodejs.org/
    pause
    exit /b 1
)
echo OK - Node.js est installe

echo.
echo [2/5] Verification de React Native...
call npx react-native --version >nul 2>&1
if errorlevel 1 (
    echo ERREUR: React Native n'est pas installe!
    echo Installation en cours...
    call npm install -g react-native-cli
)
echo OK - React Native est installe

echo.
echo [3/5] Installation des dependances...
cd mobile-app
if not exist "node_modules" (
    echo Installation des packages npm...
    call npm install
) else (
    echo Les dependances sont deja installees
)

echo.
echo [4/5] Generation de l'APK...
cd android
echo Nettoyage...
call gradlew clean

echo Generation de l'APK de release...
call gradlew assembleRelease

if errorlevel 1 (
    echo.
    echo ERREUR: La generation de l'APK a echoue!
    echo Verifiez les logs ci-dessus pour plus de details.
    pause
    exit /b 1
)

echo.
echo [5/5] APK genere avec succes!
echo.
echo ========================================
echo   APK GENERE AVEC SUCCES!
echo ========================================
echo.
echo Emplacement: android\app\build\outputs\apk\release\app-release.apk
echo.
echo Vous pouvez maintenant:
echo 1. Copier l'APK sur votre serveur web
echo 2. Le partager via Google Drive
echo 3. Le publier sur Google Play Store
echo.
pause
