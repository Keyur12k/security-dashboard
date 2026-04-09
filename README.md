# CyberTrack RBAC - Incident Reporting System

A secure incident reporting system built with Laravel 12, featuring Role-Based Access Control (RBAC), JWT authentication, and real-time dashboard analytics.

## Features

- **Role-Based Access Control**: Super Admin, Admin, and User roles with specific permissions
- **JWT Authentication**: Secure login with API token generation
- **Dark Theme UI**: Modern dark theme with gradient accents
- **Real-time Charts**: ApexCharts with auto-refresh every 2 minutes
- **Incident Management**: Create, view, filter, and manage incidents
- **User Management**: Create and manage users with roles and status
- **Audit Logs**: Track all system activities
- **Notifications**: Real-time notification system

## Tech Stack

- **Framework**: Laravel 12
- **Database**: MySQL
- **Authentication**: JWT (laravel/tymon-jwt-auth)
- **Authorization**: Spatie Laravel Permission
- **Charts**: ApexCharts
- **Frontend**: Blade Templates, Bootstrap 5, Bootstrap Icons

## Prerequisites

- PHP 8.2+
- Composer
- MySQL 8.0+
- XAMPP/WAMP/MAMP (for local development)

## Installation

### 1. Clone the Repository

```bash
git clone <repository-url>
cd "CyberTrack RBAC"
```

### 2. Install Dependencies

```bash
composer install
```

### 3. Environment Configuration

Copy the `.env.example` file to `.env`:

```bash
cp .env.example .env
```

Or create `.env` manually with the following configuration:

```env
APP_NAME="CyberTrack RBAC"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=cybertrack_rbac
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=database
SESSION_LIFETIME=120

JWT_SECRET=
JWT_TTL=60
```

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Generate JWT Secret

```bash
php artisan jwt:secret
```

### 6. Create Database

Log in to MySQL and create the database:

```sql
CREATE DATABASE cybertrack_rbac CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Or via command line:

```bash
mysql -u root -p -e "CREATE DATABASE cybertrack_rbac CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

### 7. Run Migrations

```bash
php artisan migrate
```

### 8. Seed the Database

Run the seeders to create default roles and test users:

```bash
php artisan db:seed
```

### 9. Create Storage Link (Optional)

```bash
php artisan storage:link
```

## Default Login Credentials

| Role       | Email                  | Password    |
|------------|------------------------|-------------|
| Super Admin| admin@system.com       | password123 |
| Admin      | admin@default.com      | password123 |
| User       | user@default.com       | password123 |

## Running the Application

### Start the Development Server

```bash
php artisan serve
```

The application will be available at `http://localhost:8000`

### Using XAMPP

1. Place the project in your XAMPP htdocs folder: `C:\xampp\htdocs\CyberTrack RBAC`
2. Access via: `http://localhost/CyberTrack%20RBAC/public`

## Useful Commands

### Clear Cache & Config

```bash
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear
```

### Re-cache Configuration

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### Run Migrations Fresh

```bash
php artisan migrate:fresh
php artisan migrate:fresh --seed
```

### Create New Seeder

```bash
php artisan make:seeder SeederName
```

### Run Specific Seeder

```bash
php artisan db:seed --class=SeederName
```

### List Routes

```bash
php artisan route:list
```

### Check Application Health

```bash
php artisan about
```

## Project Structure

```
CyberTrack RBAC/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/
│   │   │   │   ├── LoginController.php
│   │   │   │   └── RegisterController.php
│   │   │   ├── Api/
│   │   │   │   └── ChartController.php
│   │   │   ├── AuditLogController.php
│   │   │   ├── DashboardController.php
│   │   │   ├── IncidentController.php
│   │   │   ├── NotificationController.php
│   │   │   └── UserController.php
│   │   └── Middleware/
│   │       └── ApiTokenAuth.php
│   ├── Models/
│   │   ├── User.php
│   │   ├── Incident.php
│   │   ├── AuditLog.php
│   │   └── Notification.php
│   └── Helpers/
│       └── NotificationHelper.php
├── config/
│   ├── auth.php
│   ├── jwt.php
│   └── permission.php
├── database/
│   ├── migrations/
│   └── seeders/
├── resources/
│   └── views/
│       ├── layouts/
│       ├── auth/
│       ├── dashboard/
│       ├── incidents/
│       ├── users/
│       ├── audit-logs/
│       └── notifications/
├── routes/
│   ├── web.php
│   └── api.php
└── .env
```

## API Endpoints

| Method | Endpoint                      | Description                |
|--------|-------------------------------|----------------------------|
| GET    | /api/charts/status            | Status distribution data   |
| GET    | /api/charts/category          | Category distribution data |
| GET    | /api/charts/stats             | Dashboard statistics       |

## Troubleshooting

### JWT Token Issues

If you encounter JWT authentication issues:

```bash
php artisan jwt:secret --force
```

### Database Connection Issues

Ensure your MySQL service is running and credentials in `.env` are correct.

### Permission Errors

For Linux/Mac:

```bash
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

## License

This project is proprietary software. All rights reserved.
