@echo off
title StockOS - Serveur Laravel
color 0A

echo.
echo ========================================
echo    DEMARRAGE DU SERVEUR STOCKOS
echo ========================================
echo.
echo Serveur en cours de demarrage...
echo.
echo Adresse locale (PC): http://127.0.0.1:8000
echo Adresse reseau (Telephone): http://192.168.1.66:8000
echo.
echo Pour arreter le serveur, fermez cette fenetre
echo ou appuyez sur Ctrl+C
echo.
echo ========================================
echo.

php artisan serve --host=0.0.0.0 --port=8000

pause
