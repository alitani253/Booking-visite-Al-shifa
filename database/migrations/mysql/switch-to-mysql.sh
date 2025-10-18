#!/bin/bash

# Script pour basculer vers MySQL
# Usage: bash database/migrations/mysql/switch-to-mysql.sh

echo "🔄 Basculement vers MySQL..."
echo ""

# 1. Sauvegarder les migrations SQL Server
echo "📦 Sauvegarde des migrations SQL Server..."
mkdir -p database/migrations/sqlserver_backup
cp database/migrations/*.php database/migrations/sqlserver_backup/ 2>/dev/null
echo "✅ Migrations SQL Server sauvegardées dans: database/migrations/sqlserver_backup/"
echo ""

# 2. Nettoyer les migrations actuelles
echo "🧹 Nettoyage des migrations actuelles..."
rm database/migrations/*.php 2>/dev/null
echo "✅ Migrations nettoyées"
echo ""

# 3. Copier les migrations MySQL
echo "📋 Copie des migrations MySQL..."
cp database/migrations/mysql/*.php database/migrations/
echo "✅ Migrations MySQL copiées"
echo ""

# 4. Afficher un message pour le .env
echo "⚙️  Configuration requise:"
echo ""
echo "Mettez à jour votre fichier .env avec:"
echo "----------------------------------------"
echo "DB_CONNECTION=mysql"
echo "DB_HOST=127.0.0.1"
echo "DB_PORT=3306"
echo "DB_DATABASE=alshifa_hospital"
echo "DB_USERNAME=root"
echo "DB_PASSWORD=votre_mot_de_passe"
echo "DB_CHARSET=utf8mb4"
echo "DB_COLLATION=utf8mb4_unicode_ci"
echo "----------------------------------------"
echo ""

echo "📚 Exemple de fichier .env disponible dans:"
echo "   database/migrations/mysql/.env.mysql.example"
echo ""

echo "🎯 Prochaines étapes:"
echo "1. Créer la base de données MySQL:"
echo "   mysql -u root -p -e \"CREATE DATABASE alshifa_hospital CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;\""
echo ""
echo "2. Exécuter les migrations:"
echo "   php artisan migrate:fresh --seed"
echo ""

echo "✅ Basculement terminé!"
