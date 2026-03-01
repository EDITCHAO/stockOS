@echo off
echo ========================================
echo Correction de MySQL XAMPP
echo ========================================
echo.

echo Etape 1: Arret de MySQL...
net stop mysql
timeout /t 2

echo.
echo Etape 2: Sauvegarde des fichiers corrompus...
cd C:\xampp\mysql\data

if exist ib_logfile0 (
    echo Renommage de ib_logfile0...
    ren ib_logfile0 ib_logfile0.bak
)

if exist ib_logfile1 (
    echo Renommage de ib_logfile1...
    ren ib_logfile1 ib_logfile1.bak
)

if exist ibdata1 (
    echo Sauvegarde de ibdata1...
    copy ibdata1 ibdata1.bak
)

echo.
echo Etape 3: Copie des fichiers de backup...
if exist C:\xampp\mysql\backup (
    echo Restauration depuis backup...
    xcopy C:\xampp\mysql\backup\*.* C:\xampp\mysql\data\ /Y
)

echo.
echo ========================================
echo Correction terminee!
echo ========================================
echo.
echo Maintenant:
echo 1. Ouvre XAMPP Control Panel
echo 2. Clique sur "Start" pour MySQL
echo.
pause
