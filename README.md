# 🏥 Application de Réservation - Hôpital Al Shifa

Application web de réservation pour la visite du nouvel hôpital  Al Shifa à Djibouti.

## 🚀 Technologies Utilisées

- **Backend**: Laravel 12 (PHP 8.2+)
- **Frontend**: React 19 + Vite
- **Styling**: Tailwind CSS 4
- **Base de données**: SQL Server
- **Internationalisation**: i18next (Français, Arabe, Anglais)
- **Email**: Laravel Mail avec Mailable

## ✨ Fonctionnalités

- ✅ Interface multilingue (Français, Arabe, Anglais) avec support RTL
- ✅ Sélection de date et créneau horaire interactif
- ✅ Gestion de la disponibilité en temps réel
- ✅ Email de confirmation automatique multilingue
- ✅ Design responsive et moderne
- ✅ Code de confirmation unique pour chaque réservation
- ✅ Architecture respectant les bonnes pratiques

## 📋 Prérequis

- PHP 8.2 ou supérieur
- Composer
- Node.js 18+ et NPM
- SQL Server
- Extension PHP: `pdo_sqlsrv` et `sqlsrv`

## 🔧 Installation

### Méthode 1: Installation Automatique (Recommandée)

Exécutez simplement le script d'installation :

```bash
claude.cmd
```

Ce script va automatiquement :
1. Installer les dépendances PHP (Composer)
2. Installer les dépendances Node.js (NPM)
3. Créer le fichier .env
4. Générer la clé d'application
5. Exécuter les migrations
6. Créer les liens symboliques
7. Compiler les assets

### Méthode 2: Installation Manuelle

1. **Cloner le projet**
```bash
git clone <repository-url>
cd booking-visit-alshifa
```

2. **Installer les dépendances PHP**
```bash
composer install
```

3. **Installer les dépendances JavaScript**
```bash
npm install
```

4. **Configurer l'environnement**
```bash
cp .env.example .env
php artisan key:generate
```

5. **Configurer la base de données**

Éditez le fichier `.env` :

```env
DB_CONNECTION=sqlsrv
DB_HOST=127.0.0.1
DB_PORT=1433
DB_DATABASE=alshifa_booking
DB_USERNAME=sa
DB_PASSWORD=votre_mot_de_passe
```

6. **Créer la base de données**

Créez une base de données SQL Server nommée `alshifa_booking`

7. **Exécuter les migrations**
```bash
php artisan migrate
```

8. **Générer les créneaux horaires**
```bash
php artisan db:seed --class=TimeSlotSeeder
```

9. **Configurer l'email (optionnel)**

Éditez le fichier `.env` pour la configuration SMTP :

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=votre-email@gmail.com
MAIL_PASSWORD=votre-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="noreply@alshifa.dj"
MAIL_FROM_NAME="${APP_NAME}"
```

## 🏃 Démarrage de l'Application

### Option 1: Démarrage avec Composer (Recommandé)

Lance automatiquement tous les services nécessaires :

```bash
composer dev
```

Cela démarre en parallèle :
- Serveur Laravel (http://localhost:8000)
- Queue worker pour les emails
- Laravel Pail pour les logs
- Vite pour le hot reload

### Option 2: Démarrage Manuel

Dans des terminaux séparés :

```bash
# Terminal 1 - Backend Laravel
php artisan serve

# Terminal 2 - Frontend Vite
npm run dev

# Terminal 3 - Queue (pour les emails)
php artisan queue:work
```

## 🌐 Accès à l'Application

Ouvrez votre navigateur et accédez à :
```
http://localhost:8000
```

## 📁 Structure du Projet

```
booking-visit-alshifa/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       └── Api/
│   │           ├── BookingController.php
│   │           └── TimeSlotController.php
│   ├── Mail/
│   │   └── BookingConfirmation.php
│   └── Models/
│       ├── Booking.php
│       └── TimeSlot.php
├── database/
│   ├── migrations/
│   │   ├── 2025_10_15_141003_create_time_slots_table.php
│   │   └── 2025_10_15_141005_create_bookings_table.php
│   └── seeders/
│       └── TimeSlotSeeder.php
├── resources/
│   ├── css/
│   │   └── app.css
│   ├── js/
│   │   ├── components/
│   │   │   ├── App.jsx
│   │   │   ├── BookingForm.jsx
│   │   │   ├── DateSelector.jsx
│   │   │   ├── TimeSlotSelector.jsx
│   │   │   ├── SuccessMessage.jsx
│   │   │   └── LanguageSwitcher.jsx
│   │   ├── i18n.js
│   │   └── app.jsx
│   └── views/
│       ├── emails/
│       │   └── booking-confirmation.blade.php
│       └── welcome.blade.php
├── routes/
│   ├── api.php
│   └── web.php
├── claude.cmd
└── README.md
```

## 🎨 Fonctionnalités Détaillées

### 1. Réservation de Visite

- Formulaire intuitif avec validation
- Sélection de date parmi les jours disponibles (excluant les vendredis)
- Sélection de créneau horaire avec affichage de la disponibilité
- Confirmation instantanée avec code unique

### 2. Système Multilingue

- **Français** : Langue par défaut
- **Arabe** : Avec support RTL complet
- **Anglais** : Pour les visiteurs internationaux
- Changement de langue dynamique sans rechargement

### 3. Email de Confirmation

- Design professionnel et responsive
- Multilingue selon le choix de l'utilisateur
- Contient toutes les informations de la réservation
- Code de confirmation unique

### 4. Gestion des Créneaux

- 5 créneaux de 2h par jour (8h-18h)
- Capacité de 30 visiteurs par créneau
- Mise à jour automatique de la disponibilité
- Exclusion automatique des vendredis

## 🔌 API Endpoints

### Créneaux Horaires

```http
GET /api/time-slots/available-dates
```
Récupère les dates disponibles

```http
GET /api/time-slots/available-slots?date=2025-10-15
```
Récupère les créneaux disponibles pour une date

### Réservations

```http
POST /api/bookings
```
Crée une nouvelle réservation

Body:
```json
{
    "visitor_name": "John Doe",
    "visitor_email": "john@example.com",
    "time_slot_id": 1,
    "language": "fr"
}
```

```http
GET /api/bookings/{confirmationCode}
```
Récupère les détails d'une réservation

```http
DELETE /api/bookings/{confirmationCode}
```
Annule une réservation

## 🛠️ Commandes Artisan Utiles

```bash
# Réinitialiser la base de données
php artisan migrate:fresh --seed

# Vider le cache
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Générer de nouveaux créneaux
php artisan db:seed --class=TimeSlotSeeder

# Compiler les assets pour la production
npm run build
```

## 🎯 Bonnes Pratiques Implémentées

- ✅ **Architecture MVC** : Séparation claire des responsabilités
- ✅ **API RESTful** : Routes et controllers organisés
- ✅ **Validation** : Côté backend et frontend
- ✅ **Transactions** : Pour garantir l'intégrité des données
- ✅ **Relations Eloquent** : BelongsTo et HasMany
- ✅ **Queue Jobs** : Emails envoyés en arrière-plan
- ✅ **Code réutilisable** : Composants React modulaires
- ✅ **Internationalisation** : i18next avec détection automatique
- ✅ **Responsive Design** : Mobile-first avec Tailwind CSS
- ✅ **Sécurité** : CSRF protection, validation, sanitization

## 🚀 Déploiement en Production

1. **Build des assets**
```bash
npm run build
```

2. **Optimisation Laravel**
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

3. **Variables d'environnement**
```env
APP_ENV=production
APP_DEBUG=false
```

4. **Configuration Queue**
Utilisez Redis ou database pour la queue en production

## 🐛 Dépannage

### Problème de connexion SQL Server

Vérifiez que les extensions PHP sont activées dans `php.ini` :
```ini
extension=pdo_sqlsrv
extension=sqlsrv
```

### Erreur de migration

Si l'ordre des migrations pose problème, réinitialisez :
```bash
php artisan migrate:fresh
```

### Problème de build Vite

Nettoyez le cache et réinstallez :
```bash
rm -rf node_modules package-lock.json
npm install
```

## 📝 Licence

Ce projet est développé pour la  Djibouti.

## 👥 Support

Pour toute question ou problème, contactez l'équipe de développement.

---

**Développé par DSI-DevDba  pour l'Hôpital Al Shifa -  Djibouti**
