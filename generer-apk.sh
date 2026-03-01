#!/bin/bash

echo "========================================"
echo "  GENERATION APK STOCKOS"
echo "========================================"
echo ""

echo "[1/5] Verification de Node.js..."
if ! command -v node &> /dev/null; then
    echo "ERREUR: Node.js n'est pas installe!"
    echo "Installer avec: brew install node (Mac) ou apt install nodejs (Linux)"
    exit 1
fi
echo "OK - Node.js est installe"

echo ""
echo "[2/5] Verification de React Native..."
if ! command -v react-native &> /dev/null; then
    echo "Installation de React Native CLI..."
    npm install -g react-native-cli
fi
echo "OK - React Native est installe"

echo ""
echo "[3/5] Installation des dependances..."
cd mobile-app
if [ ! -d "node_modules" ]; then
    echo "Installation des packages npm..."
    npm install
else
    echo "Les dependances sont deja installees"
fi

echo ""
echo "[4/5] Generation de l'APK..."
cd android
echo "Nettoyage..."
./gradlew clean

echo "Generation de l'APK de release..."
./gradlew assembleRelease

if [ $? -ne 0 ]; then
    echo ""
    echo "ERREUR: La generation de l'APK a echoue!"
    echo "Verifiez les logs ci-dessus pour plus de details."
    exit 1
fi

echo ""
echo "[5/5] APK genere avec succes!"
echo ""
echo "========================================"
echo "  APK GENERE AVEC SUCCES!"
echo "========================================"
echo ""
echo "Emplacement: android/app/build/outputs/apk/release/app-release.apk"
echo ""
echo "Vous pouvez maintenant:"
echo "1. Copier l'APK sur votre serveur web"
echo "2. Le partager via Google Drive"
echo "3. Le publier sur Google Play Store"
echo ""
