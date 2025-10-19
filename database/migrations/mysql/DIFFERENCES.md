# Différences entre SQL Server et MySQL

## 📊 Comparaison des migrations

### Migration modifiée : `2025_10_18_071637_update_users_role_add_superadmin.php`

Cette migration est la **SEULE** migration qui diffère entre SQL Server et MySQL.

---

## 🔴 Version SQL Server (Originale)

**Fichier**: `database/migrations/2025_10_18_071637_update_users_role_add_superadmin.php`

### Code SQL Server:
```php
public function up(): void
{
    Schema::table('users', function (Blueprint $table) {
        $table->boolean('is_active')->default(true)->after('role');
    });

    // Supprimer toutes les contraintes CHECK existantes sur la colonne role
    $constraints = DB::select("
        SELECT name
        FROM sys.check_constraints
        WHERE parent_object_id = OBJECT_ID('users')
        AND COL_NAME(parent_object_id, parent_column_id) = 'role'
    ");

    foreach ($constraints as $constraint) {
        DB::statement("ALTER TABLE users DROP CONSTRAINT [{$constraint->name}]");
    }

    // Créer la nouvelle contrainte avec superadmin
    DB::statement("ALTER TABLE users ADD CONSTRAINT CK_users_role CHECK (role IN ('superadmin', 'admin', 'user'))");
}

public function down(): void
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropColumn('is_active');
    });

    DB::statement("ALTER TABLE users DROP CONSTRAINT IF EXISTS CK_users_role");
    DB::statement("ALTER TABLE users ADD CONSTRAINT CK_users_role CHECK (role IN ('admin', 'user'))");
}
```

### Pourquoi cette approche ?

SQL Server utilise des **contraintes CHECK** pour valider les valeurs d'une colonne. Pour modifier les valeurs autorisées, il faut:
1. Récupérer le nom de la contrainte existante via `sys.check_constraints`
2. Supprimer l'ancienne contrainte
3. Créer une nouvelle contrainte avec les nouvelles valeurs

---

## 🟢 Version MySQL (Adaptée)

**Fichier**: `database/migrations/mysql/2025_10_18_071637_update_users_role_add_superadmin.php`

### Code MySQL:
```php
public function up(): void
{
    // Pour MySQL, on modifie directement la colonne ENUM
    DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('superadmin', 'admin', 'user') NOT NULL DEFAULT 'user'");

    Schema::table('users', function (Blueprint $table) {
        $table->boolean('is_active')->default(true)->after('role');
    });
}

public function down(): void
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropColumn('is_active');
    });

    // Revenir à l'ancienne ENUM
    DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'user') NOT NULL DEFAULT 'user'");
}
```

### Pourquoi cette approche ?

MySQL possède un type de données natif **ENUM** qui permet de définir directement les valeurs autorisées. Pour modifier un ENUM:
1. Un simple `ALTER TABLE ... MODIFY COLUMN` suffit
2. Pas besoin de gérer les contraintes manuellement
3. Plus simple et plus performant

---

## 🔍 Autres migrations

Toutes les autres migrations (15 au total) sont **100% identiques** entre SQL Server et MySQL car elles utilisent:
- Les fonctions Eloquent/Laravel standard
- Des types de données compatibles
- Pas de requêtes SQL brutes spécifiques à une base de données

### Liste des migrations compatibles:

✅ `0001_01_01_000000_create_users_table.php`
✅ `0001_01_01_000001_create_cache_table.php`
✅ `0001_01_01_000002_create_jobs_table.php`
✅ `2025_10_15_141003_create_time_slots_table.php`
✅ `2025_10_15_141005_create_bookings_table.php`
✅ `2025_10_15_141552_create_personal_access_tokens_table.php`
✅ `2025_10_16_054446_add_slot_duration_to_time_slots_table.php`
✅ `2025_10_16_055908_update_time_slots_structure.php`
✅ `2025_10_16_122811_add_validation_and_function_to_bookings.php`
✅ `2025_10_16_124612_restructure_time_slots_with_date_range.php`
✅ `2025_10_16_152048_create_feedbacks_table.php`
✅ `2025_10_18_063506_create_chatbot_messages_table.php`
✅ `2025_10_18_064032_add_language_to_chatbot_messages_table.php`
✅ `2025_10_18_070025_add_role_to_users_table.php`
⚠️ `2025_10_18_071637_update_users_role_add_superadmin.php` ← **ADAPTÉ**

---

## 📚 Résumé

| Aspect | SQL Server | MySQL |
|--------|-----------|-------|
| **Type pour ENUM** | Contrainte CHECK | Type ENUM natif |
| **Modification ENUM** | DROP + CREATE contrainte | ALTER MODIFY COLUMN |
| **Complexité** | Moyenne (requêtes système) | Faible (commande simple) |
| **Performance** | Légèrement plus lent | Plus rapide |
| **Migrations modifiées** | 1 sur 15 | 1 sur 15 |
| **Compatibilité Laravel** | ✅ 100% | ✅ 100% |

---

## 🎯 Recommandation

- **SQL Server** : Utilisez les migrations dans `database/migrations/`
- **MySQL** : Utilisez les migrations dans `database/migrations/mysql/`

Les deux versions sont **totalement fonctionnelles** et produisent exactement le **même schéma de base de données**.
