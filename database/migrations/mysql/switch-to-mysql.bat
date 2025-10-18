@echo off
REM Script pour basculer vers MySQL (Windows)
REM Usage: database\migrations\mysql\switch-to-mysql.bat

echo.
echo ========================================
echo   Basculement vers MySQL
echo ========================================
echo.

REM 1. Sauvegarder les migrations SQL Server
echo [1/3] Sauvegarde des migrations SQL Server...
if not exist "database\migrations\sqlserver_backup" mkdir "database\migrations\sqlserver_backup"
copy "database\migrations\*.php" "database\migrations\sqlserver_backup\" >nul 2>&1
echo [OK] Migrations SQL Server sauvegardees
echo.

REM 2. Nettoyer les migrations actuelles
echo [2/3] Nettoyage des migrations actuelles...
del "database\migrations\*.php" >nul 2>&1
echo [OK] Migrations nettoyees
echo.

REM 3. Copier les migrations MySQL
echo [3/3] Copie des migrations MySQL...
copy "database\migrations\mysql\*.php" "database\migrations\" >nul
echo [OK] Migrations MySQL copiees
echo.

echo ========================================
echo   Configuration requise
echo ========================================
echo.
echo Mettez a jour votre fichier .env avec:
echo ----------------------------------------
echo DB_CONNECTION=mysql
echo DB_HOST=127.0.0.1
echo DB_PORT=3306
echo DB_DATABASE=alshifa_hospital
echo DB_USERNAME=root
echo DB_PASSWORD=votre_mot_de_passe
echo DB_CHARSET=utf8mb4
echo DB_COLLATION=utf8mb4_unicode_ci
echo ----------------------------------------
echo.
echo Exemple disponible: database\migrations\mysql\.env.mysql.example
echo.
echo ========================================
echo   Prochaines etapes
echo ========================================
echo.
echo 1. Creer la base de donnees MySQL
echo 2. Executer: php artisan migrate:fresh --seed
echo.
echo [OK] Basculement termine!
echo.
pause
