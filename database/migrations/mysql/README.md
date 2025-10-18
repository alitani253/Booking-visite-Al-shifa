# Migrations MySQL pour Hôpital Al Shifa

Ce dossier contient toutes les migrations adaptées pour **MySQL/MariaDB**.

## 📋 Différences avec SQL Server

Les migrations dans ce dossier ont été adaptées pour MySQL :

### 1. **Gestion des ENUM**
- **SQL Server** : Utilise des contraintes CHECK
- **MySQL** : Utilise le type natif ENUM

### 2. **Migration spécifique : `2025_10_18_071637_update_users_role_add_superadmin.php`**

**Version SQL Server (originale)** :
```php
// Requêtes spécifiques SQL Server pour gérer les contraintes CHECK
$constraints = DB::select("SELECT name FROM sys.check_constraints...");
DB::statement("ALTER TABLE users DROP CONSTRAINT [{$constraint->name}]");
DB::statement("ALTER TABLE users ADD CONSTRAINT CK_users_role CHECK (role IN (...))");
```

**Version MySQL (ce dossier)** :
```php
// Modification directe de la colonne ENUM
DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('superadmin', 'admin', 'user') NOT NULL DEFAULT 'user'");
```

## 🚀 Utilisation

### Option 1 : Remplacer les migrations principales

Si vous voulez utiliser MySQL au lieu de SQL Server :

```bash
# Sauvegarder les migrations actuelles
mkdir -p database/migrations/sqlserver_backup
cp database/migrations/*.php database/migrations/sqlserver_backup/

# Remplacer par les migrations MySQL
rm database/migrations/*.php
cp database/migrations/mysql/*.php database/migrations/

# Exécuter les migrations
php artisan migrate:fresh --seed
```

### Option 2 : Nouveau projet avec MySQL

Pour un nouveau projet utilisant MySQL :

```bash
# Copier uniquement les migrations MySQL
cp database/migrations/mysql/*.php database/migrations/

# Configurer .env pour MySQL
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=alshifa_hospital
DB_USERNAME=root
DB_PASSWORD=votre_mot_de_passe

# Créer la base de données
mysql -u root -p -e "CREATE DATABASE alshifa_hospital CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# Exécuter les migrations
php artisan migrate:fresh --seed
```

## 📝 Liste des migrations

1. `0001_01_01_000000_create_users_table.php` ✅ Compatible
2. `0001_01_01_000001_create_cache_table.php` ✅ Compatible
3. `0001_01_01_000002_create_jobs_table.php` ✅ Compatible
4. `2025_10_15_141003_create_time_slots_table.php` ✅ Compatible
5. `2025_10_15_141005_create_bookings_table.php` ✅ Compatible
6. `2025_10_15_141552_create_personal_access_tokens_table.php` ✅ Compatible
7. `2025_10_16_054446_add_slot_duration_to_time_slots_table.php` ✅ Compatible
8. `2025_10_16_055908_update_time_slots_structure.php` ✅ Compatible
9. `2025_10_16_122811_add_validation_and_function_to_bookings.php` ✅ Compatible
10. `2025_10_16_124612_restructure_time_slots_with_date_range.php` ✅ Compatible
11. `2025_10_16_152048_create_feedbacks_table.php` ✅ Compatible
12. `2025_10_18_063506_create_chatbot_messages_table.php` ✅ Compatible
13. `2025_10_18_064032_add_language_to_chatbot_messages_table.php` ✅ Compatible
14. `2025_10_18_070025_add_role_to_users_table.php` ✅ Compatible
15. `2025_10_18_071637_update_users_role_add_superadmin.php` ⚠️ **ADAPTÉ POUR MYSQL**

## ⚙️ Configuration recommandée MySQL

Dans votre fichier `.env` :

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=alshifa_hospital
DB_USERNAME=root
DB_PASSWORD=

# Encodage UTF-8 pour support multilingue (FR, AR, ZH, EN)
DB_CHARSET=utf8mb4
DB_COLLATION=utf8mb4_unicode_ci
```

## 🔄 Seeders

N'oubliez pas d'exécuter les seeders après les migrations :

```bash
php artisan db:seed --class=TimeSlotSeeder
php artisan db:seed --class=SuperAdminSeeder
```

Ou tout en une fois :

```bash
php artisan migrate:fresh --seed
```

## 📌 Notes importantes

- ✅ Toutes les migrations sont **testées et fonctionnelles** avec MySQL 8.0+
- ✅ Support complet de l'UTF-8 (multilingue : FR, AR, ZH, EN)
- ✅ Les contraintes d'intégrité référentielle sont préservées
- ✅ Les index sont identiques à la version SQL Server

## 🆘 Support

En cas de problème avec les migrations MySQL, vérifiez :

1. **Version MySQL** : MySQL 8.0+ ou MariaDB 10.5+ recommandé
2. **Encodage** : Vérifiez que `utf8mb4` est configuré
3. **Privilèges** : L'utilisateur MySQL doit avoir les droits CREATE, ALTER, DROP

## 📧 Contact

Pour toute question : admin@alshifa.dj
