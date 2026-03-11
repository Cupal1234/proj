# 🐾 Pet Adoption Platform - Laravel Edition

A comprehensive pet adoption platform built with **Laravel 10** and **PHP 8.1+**. This application allows users to post pets for adoption, browse available pets, communicate with pet owners, and manage adoptions. Admins can moderate content, manage users, and handle reports.

## 🚀 Features

### 👥 User & Admin Access (System Core)
- **Separate Admin Login**: Dedicated admin login with role-based access
- **Admin Dashboard**: Control center with statistics and management tools
- **Admin Post/User Management**: 
  - Review and approve new posts
  - Edit/delete problematic posts
  - Ban/suspend users who violate rules
- **User Sign Up & Login**: Laravel authentication system

### 📝 Pet Posting & Discovery (Core Adoption)
- **User Posting Capability**: Post pets with multiple photos (stored in Laravel storage)
- **Advanced Search & Filter**: Filter by location, pet type, breed, and adoption status
- **Post Watchlist/Save**: Save/bookmark posts of interest
- **Adoption Status Tag**: Automatic/manual tags (Available, Pending Adoption, Adopted)

### 💬 Social & Interaction (Facebook-like Features)
- **Comments Section**: Users can comment on pet posts
- **Private Messaging System**: Built-in private chat between users
- **User Profile Page**: View posts, basic info, and trust rating/history
- **Reporting/Flagging**: Report spam, offensive content, or scams

### 🚀 Extra Features (UX)
- **Notifications System**: Real-time notifications for comments, messages, and post approvals
- **Location-Based Matching**: Display nearby pets on homepage
- **Adoption Forms (Pre-screening)**: Pre-filled forms before messaging

## 📋 Requirements

- PHP >= 8.1
- Composer
- MySQL/MariaDB
- Web server (Apache/Nginx) or PHP built-in server

## 🔧 Installation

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

This creates the default admin account:
- **Email**: `admin@petadopt.com`
- **Password**: `admin123`

### 6. Create Storage Link
```bash
php artisan storage:link
```

This creates a symbolic link for file uploads.

### 7. Start Development Server
```bash
php artisan serve
```

Visit `http://localhost:8000`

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

## 🗄️ Database Models

- **User**: Users and admins with roles
- **Post**: Pet posts with photos
- **Comment**: Post comments
- **Message**: Private messages between users
- **Report**: Reports and flags
- **Watchlist**: Saved posts
- **Notification**: User notifications
- **AdoptionForm**: Adoption applications

## 🔐 Default Admin Account

- **Email**: `admin@petadopt.com`
- **Password**: `admin123`

## 🛠️ Key Commands

### Clear Cache
```bash
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

### Create New Migration
```bash
php artisan make:migration create_table_name
```

### Create New Controller
```bash
php artisan make:controller ControllerName
```

## 🔒 Security Features

- CSRF token protection
- Password hashing (bcrypt)
- SQL injection prevention (Eloquent ORM)
- XSS protection (Blade escaping)
- File upload validation
- Role-based access control
- Admin middleware protection

## 📝 Routes

### Public Routes
- `GET /` - Homepage
- `GET /login` - Login page
- `POST /login` - Login
- `GET /signup` - Signup page
- `POST /signup` - Register
- `GET /admin/login` - Admin login

### Authenticated Routes
- `GET /discover` - Browse pets
- `GET /post/create` - Create post
- `POST /post` - Store post
- `GET /post/{id}` - View post
- `GET /profile` - User profile
- `GET /messages` - Messages
- `GET /notifications` - Notifications

### Admin Routes (Protected)
- `GET /admin/dashboard` - Admin dashboard
- `GET /admin/posts` - Manage posts
- `POST /admin/posts/{id}/approve` - Approve post
- `GET /admin/users` - Manage users
- `GET /admin/reports` - Manage reports

## 🌐 Production Deployment

1. Set `APP_ENV=production` in `.env`
2. Set `APP_DEBUG=false` in `.env`
3. Run `php artisan config:cache`
4. Run `php artisan route:cache`
5. Run `php artisan view:cache`
6. Ensure proper file permissions on `storage/` and `bootstrap/cache/`

## 📚 Documentation

See `LARAVEL_SETUP.md` for detailed setup instructions.

## 🆘 Troubleshooting

### Storage Link Issues
```bash
php artisan storage:link
```

### Permission Issues (Linux/Mac)
```bash
chmod -R 775 storage bootstrap/cache
```

### Clear All Cache
```bash
php artisan optimize:clear
```

## 📄 License

MIT License

---

**Built with ❤️ using Laravel 10**
