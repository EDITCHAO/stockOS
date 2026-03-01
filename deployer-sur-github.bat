@echo off
chcp 65001 >nul
echo.
echo ========================================
echo   DÉPLOIEMENT STOCKOS SUR GITHUB
echo ========================================
echo.

REM Vérifier si Git est installé
where git >nul 2>nul
if %ERRORLEVEL% NEQ 0 (
    echo ❌ Git n'est pas installé !
    echo.
    echo Télécharge Git ici : https://git-scm.com/download/win
    echo.
    pause
    exit /b 1
)

echo ✅ Git est installé
echo.

REM Demander le nom d'utilisateur GitHub
set /p GITHUB_USERNAME="Entre ton nom d'utilisateur GitHub : "

if "%GITHUB_USERNAME%"=="" (
    echo ❌ Le nom d'utilisateur ne peut pas être vide !
    pause
    exit /b 1
)

echo.
echo 📦 Initialisation de Git...
git init

echo.
echo 📦 Ajout de tous les fichiers...
git add .

echo.
echo 📦 Création du commit...
git commit -m "Premier déploiement de StockOS"

echo.
echo 📦 Ajout du repository GitHub...
git remote remove origin 2>nul
git remote add origin https://github.com/%GITHUB_USERNAME%/stockos.git

echo.
echo 📦 Renommage de la branche en main...
git branch -M main

echo.
echo 📦 Envoi du code sur GitHub...
git push -u origin main

if %ERRORLEVEL% EQU 0 (
    echo.
    echo ========================================
    echo   ✅ DÉPLOIEMENT RÉUSSI !
    echo ========================================
    echo.
    echo Ton code est maintenant sur GitHub !
    echo.
    echo URL : https://github.com/%GITHUB_USERNAME%/stockos
    echo.
    echo 🚀 PROCHAINE ÉTAPE :
    echo 1. Va sur https://railway.app
    echo 2. Connecte-toi avec GitHub
    echo 3. Clique sur "New Project"
    echo 4. Sélectionne "Deploy from GitHub repo"
    echo 5. Choisis "stockos"
    echo.
    echo Consulte DEPLOIEMENT-ULTRA-SIMPLE.md pour plus de détails
    echo.
) else (
    echo.
    echo ========================================
    echo   ❌ ERREUR DE DÉPLOIEMENT
    echo ========================================
    echo.
    echo Vérifie :
    echo 1. Que tu as bien créé le repository "stockos" sur GitHub
    echo 2. Que tu as entré le bon nom d'utilisateur
    echo 3. Que tu es bien connecté à GitHub
    echo.
)

pause
