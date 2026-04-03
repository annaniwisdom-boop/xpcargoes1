# XP Cargoes - Laravel Logistics Tracking System

A production-ready Laravel logistics tracking system with admin dashboard, package management, and real-time tracking capabilities.

## Features

- **Professional Landing Page** with logo loader animation
- **Tracking System** with modal popup and tracking code validation (XPCARGOES_*)
- **Admin Dashboard** with statistics (Total Packages, In Transit, Delivered, Pending)
- **Package Management** - Create, View, Update, Delete packages
- **PDF Receipt Generation** using barryvdh/laravel-dompdf
- **Tracking Timeline** showing shipment progress history
- **Status Badges** with color coding (Registered, Approved by Courier, In Transit, Held, Ready for Pickup, Delivered)
- **Role-based Authentication** using Laravel Breeze

## Branding

- **Primary Blue**: #1E3A8A
- **Secondary Blue**: #2563EB
- **Cargo Orange**: #F97316
- **Dark Grey**: #374151
- **Light Background**: #F9FAFB

## Default Admin Account

- **Email**: admin@xpcargoes.com
- **Password**: d3m1g0ds

## Technology Stack

- PHP 8+
- Laravel 13.x
- Blade Templates
- TailwindCSS
- Alpine.js
- SQLite (default for development) / MySQL (for production)

## Installation (Windows)

### Prerequisites

1. **PHP** - Download from https://windows.php.net/download/
   - Add PHP to your system PATH
   - Enable extensions: pdo_sqlite, openssl, mbstring, xml, curl

2. **Composer** - Download from https://getcomposer.org/download/
   - Run the installer
   - Add Composer to your system PATH

3. **Node.js** - Download from https://nodejs.org/
   - LTS version recommended

4. **MySQL** (Optional for production)
   - Download from https://dev.mysql.com/downloads/mysql/
   - Or use XAMPP/WAMP

### Installation Steps

1. **Clone or Extract the Project**
   ```
   cd your-project-folder
   ```

2. **Install Dependencies**
   ```bash
   composer install
   ```

3. **Install NPM Packages**
   ```bash
   npm install
   ```

4. **Configure Environment**
   ```bash
   copy .env.example .env
   php artisan key:generate
   ```

5. **Configure Database**

   For SQLite (Development):
   ```
   DB_CONNECTION=sqlite
   ```

   For MySQL (Production):
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=xpcargoes
   DB_USERNAME=root
   DB_PASSWORD=your_password
   ```

6. **Run Migrations**
   ```bash
   php artisan migrate
   ```

7. **Seed Database**
   ```bash
   php artisan db:seed
   ```

8. **Build Assets**
   ```bash
   npm run build
   ```

9. **Start Development Server**
   ```bash
   php artisan serve
   ```

10. **Access the Application**
    - Homepage: http://localhost:8000
    - Admin Dashboard: http://localhost:8000/admin/dashboard
    - Login: http://localhost:8000/login

## Deployment to Shared Hosting (cPanel)

### Option 1: Upload via FTP/cPanel File Manager

1. **Prepare for Production**
   ```bash
   composer install --optimize-autoloader --no-dev
   npm run build
   ```

2. **Configure Environment**
   - Edit `.env` file:
     ```
     APP_ENV=production
     APP_DEBUG=false
     ```

3. **Upload Files**
   - Upload entire project to `public_html/` or your domain's root
   - Move contents of `public/` to the web root
   - Adjust paths in `index.php` if needed

4. **Database Setup**
   - Create MySQL database in cPanel
   - Import database:
     ```bash
     php artisan migrate
     php artisan db:seed
     ```

5. **Configure Storage**
   ```bash
   php artisan storage:link
   ```

### Option 2: Using Composer via SSH

1. Connect to hosting via SSH
2. Upload project files
3. Run installation steps above

## Project Structure

```
xpcargoes/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/
│   │   │   │   ├── DashboardController.php
│   │   │   │   └── PackageController.php
│   │   │   └── FrontendController.php
│   │   └── Middleware/
│   ├── Models/
│   │   ├── Package.php
│   │   └── TrackingLog.php
│   └── Providers/
├── database/
│   ├── migrations/
│   └── seeders/
├── resources/
│   └── views/
│       ├── admin/
│       │   ├── dashboard.blade.php
│       │   └── packages/
│       ├── frontend/
│       │   ├── index.blade.php
│       │   ├── tracking.blade.php
│       │   └── tracking-result.blade.php
│       └── layouts/
│           ├── admin.blade.php
│           └── frontend.blade.php
├── routes/
│   └── web.php
└── composer.json
```

## Routes

### Public Routes
- `/` - Homepage
- `/tracking` - Track shipment page
- `/tracking/{code}` - Track by code

### Admin Routes (Authentication Required)
- `/admin/dashboard` - Dashboard
- `/admin/packages` - Package list
- `/admin/packages/create` - Create package
- `/admin/packages/{id}` - View package
- `/admin/packages/{id}/edit` - Edit package
- `/admin/packages/{id}/receipt` - Download PDF receipt

## Tracking Code Format

All tracking codes follow the pattern: `XPCARGOES_XXXXXX`

Example: `XPCARGOES_A83KF2`

## Status Options

- Registered
- Approved by Courier
- In Transit
- Held
- Ready for Pickup
- Delivered

## License

This project is licensed under the MIT License.