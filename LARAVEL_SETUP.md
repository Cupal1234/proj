# Laravel Setup Guide

## 🚀 Installation Steps

### 1. Install Dependencies
```bash
composer install
```

### 2. Environment Configuration
```bash
# Copy .env.example to .env
cp .env.example .env

# Generate application key
php artisan key:generate
```

### 3. Database Setup
Edit `.env` file and configure your database:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=petadopt
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 4. Run Migrations
```bash
php artisan migrate
```

### 5. Seed Admin User
```bash
php artisan db:seed
```

This will create the default admin account:
- **Email**: `admin@petadopt.com`
- **Password**: `admin123`

### 6. Create Storage Link
```bash
php artisan storage:link
```

This creates a symbolic link from `public/storage` to `storage/app/public` for file uploads.

### 7. Start Development Server
```bash
php artisan serve
```

The application will be available at `http://localhost:8000`

## 📁 Project Structure

```
├── app/
│   ├── Http/
│   │   ├── Controllers/     # All controllers
│   │   └── Middleware/      # Admin middleware
│   └── Models/              # Eloquent models
├── database/
│   ├── migrations/          # Database migrations
│   └── seeders/             # Database seeders
├── public/
│   ├── css/                 # CSS files
│   ├── js/                  # JavaScript files
│   └── index.php            # Entry point
├── resources/
│   └── views/               # Blade templates
│       ├── layouts/         # Layout templates
│       ├── partials/        # Reusable components
│       └── admin/           # Admin views
├── routes/
│   ├── web.php              # Web routes
│   └── api.php              # API routes
└── storage/
    └── app/
        └── public/          # Uploaded files
```

## 🔑 Key Features

### Authentication
- User registration and login
- Admin login (separate route)
- Session-based authentication
- Password hashing with bcrypt

### File Uploads
- Pet photos stored in `storage/app/public/pet-photos`
- Accessible via `/storage/pet-photos/filename.jpg`
- Multiple image support

### Database Models
- **User**: Users and admins
- **Post**: Pet posts
- **Comment**: Post comments
- **Message**: Private messages
- **Report**: Reports and flags
- **Watchlist**: Saved posts
- **Notification**: User notifications
- **AdoptionForm**: Adoption applications

## 🛠️ Additional Commands

### Clear Cache
```bash
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

### Run Tests
```bash
php artisan test
```

### Create New Migration
```bash
php artisan make:migration create_table_name
```

### Create New Controller
```bash
php artisan make:controller ControllerName
```

## 📝 Notes

- All routes are defined in `routes/web.php`
- Admin routes are protected by `AdminMiddleware`
- User routes require authentication via `auth` middleware
- File uploads use Laravel's Storage facade
- CSRF protection is enabled for all forms

## 🔒 Security Features

- CSRF token protection
- Password hashing
- SQL injection prevention (Eloquent ORM)
- XSS protection (Blade escaping)
- File upload validation
- Role-based access control

## 🌐 Production Deployment

1. Set `APP_ENV=production` in `.env`
2. Set `APP_DEBUG=false` in `.env`
3. Run `php artisan config:cache`
4. Run `php artisan route:cache`
5. Run `php artisan view:cache`
6. Ensure proper file permissions on `storage/` and `bootstrap/cache/`



