@echo off
REM ====================================================
REM Application de Réservation - Hôpital Al Shifa
REM  Djibouti
REM ====================================================

echo.
echo ====================================================
echo   Application de Reservation - Hopital Al Shifa
echo    Djibouti
echo ====================================================
echo.

REM Vérifier si les dépendances sont installées
if not exist "vendor\" (
    echo [ETAPE 1/6] Installation des dependances PHP...
    call composer install
) else (
    echo [ETAPE 1/6] Dependances PHP deja installees
)

if not exist "node_modules\" (
    echo [ETAPE 2/6] Installation des dependances NPM...
    call npm install
) else (
    echo [ETAPE 2/6] Dependances NPM deja installees
)

REM Vérifier et créer le fichier .env
if not exist ".env" (
    echo [ETAPE 3/6] Creation du fichier .env...
    copy .env.example .env
    php artisan key:generate
) else (
    echo [ETAPE 3/6] Fichier .env deja present
)

REM Exécuter les migrations
echo [ETAPE 4/6] Execution des migrations de la base de donnees...
php artisan migrate --force

REM Créer les liens symboliques pour le storage
echo [ETAPE 5/6] Creation des liens symboliques...
php artisan storage:link

REM Compiler les assets
echo [ETAPE 6/6] Compilation des assets...
call npm run build

echo.
echo ====================================================
echo   Configuration terminee avec succes!
echo ====================================================
echo.
echo Pour demarrer l'application en mode developpement:
echo   composer dev
echo.
echo Ou separement:
echo   php artisan serve    (Backend Laravel)
echo   npm run dev          (Frontend React + Vite)
echo.
echo ====================================================
