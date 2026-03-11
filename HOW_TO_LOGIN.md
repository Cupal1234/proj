# 🔐 How to Login - Pet Adoption Platform

This guide explains how to login to the Pet Adoption Platform as both a regular user and an administrator.

## 📋 Table of Contents
- [Regular User Login](#regular-user-login)
- [Admin Login](#admin-login)
- [First Time Setup](#first-time-setup)
- [Troubleshooting](#troubleshooting)

---

## 👤 Regular User Login

### Step 1: Access the Login Page
1. Open your web browser
2. Navigate to the application URL:
   - **Local Development**: `http://localhost:8000/login`
   - **Production**: `https://yourdomain.com/login`

### Step 2: Enter Your Credentials
1. Enter your **Email address** in the email field
2. Enter your **Password** in the password field
3. Click the **"Login"** button

### Step 3: Access Granted
- Upon successful login, you'll be redirected to the **Homepage**
- You'll see your name in the navigation bar
- You can now browse pets, post pets, send messages, and more

### Don't Have an Account?
If you don't have an account yet:
1. Click **"Sign up"** link on the login page
2. Or navigate directly to: `http://localhost:8000/signup`
3. Fill in the registration form:
   - Full Name
   - Email Address
   - Password (minimum 6 characters)
   - Location (City)
4. Click **"Sign Up"**
5. You'll be automatically logged in after registration

---

## 🔐 Admin Login

### Step 1: Access Admin Login Page
1. Open your web browser
2. Navigate to the admin login URL:
   - **Local Development**: `http://localhost:8000/admin/login`
   - **Production**: `https://yourdomain.com/admin/login`
3. Or click **"Admin Login"** link from the regular login page

### Step 2: Enter Admin Credentials
1. Enter the **Admin Email** in the admin email field
2. Enter the **Admin Password** in the admin password field
3. Click **"Login as Admin"** button

### Step 3: Access Admin Dashboard
- Upon successful login, you'll be redirected to the **Admin Dashboard**
- You'll see statistics, pending posts, and management options
- You can manage posts, users, and reports

### Default Admin Credentials
**⚠️ IMPORTANT: Change these credentials in production!**

- **Email**: `admin@petadopt.com`
- **Password**: `admin123`

---

## 🚀 First Time Setup

If this is your first time setting up the application:

### 1. Install Dependencies
```bash
composer install
```

### 2. Configure Environment
```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

### 3. Set Up Database
Edit `.env` file with your database credentials:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=petadopt
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 4. Run Migrations and Seeders
```bash
# Create database tables
php artisan migrate

# Create default admin user
php artisan db:seed
```

### 5. Create Storage Link
```bash
# For file uploads
php artisan storage:link
```

### 6. Start the Server
```bash
php artisan serve
```

Now you can access the application at `http://localhost:8000`

---

## 🔑 Login Credentials Reference

### Default Admin Account
- **Email**: `admin@petadopt.com`
- **Password**: `admin123`
- **Role**: Administrator
- **Access**: Full admin dashboard and management features

### Regular User Account
- **No default account** - Users must register first
- **Registration**: Available at `/signup`
- **Role**: Regular User
- **Access**: Post pets, browse, message, comment

---

## 🛠️ Troubleshooting

### Problem: "Invalid credentials" Error

**Solutions:**
1. **Check your email and password** - Make sure they're correct
2. **Verify account exists** - Try registering a new account
3. **Check database connection** - Ensure database is running and configured correctly
4. **Clear cache** - Run `php artisan cache:clear`

### Problem: "Admin access required" Error

**Solutions:**
1. **Verify you're using admin credentials** - Use `admin@petadopt.com` / `admin123`
2. **Check user role in database** - Ensure user has `role = 'admin'` in users table
3. **Re-seed admin user** - Run `php artisan db:seed` again

### Problem: Can't Access Login Page

**Solutions:**
1. **Check server is running** - Run `php artisan serve`
2. **Verify URL** - Use correct URL: `http://localhost:8000/login`
3. **Check routes** - Verify routes are registered: `php artisan route:list`

### Problem: Session Expired / Auto Logout

**Solutions:**
1. **Login again** - Simply re-enter your credentials
2. **Check session configuration** - Verify `SESSION_LIFETIME` in `.env`
3. **Clear browser cache** - Clear cookies and cache

### Problem: Forgot Password

**Current Status:** Password reset feature not yet implemented.

**Workaround:**
1. **Contact Admin** - Ask admin to reset your password
2. **Create New Account** - Register with a different email
3. **Database Reset** - Admin can manually update password in database

---

## 📱 Login URLs Quick Reference

| User Type | URL | Route Name |
|-----------|-----|------------|
| User Login | `/login` | `login` |
| User Signup | `/signup` | `signup` |
| Admin Login | `/admin/login` | `admin.login` |
| Homepage (after login) | `/` | `home` |
| Admin Dashboard | `/admin/dashboard` | `admin.dashboard` |

---

## 🔒 Security Best Practices

### For Administrators:
1. **Change Default Password** - Immediately change `admin123` after first login
2. **Use Strong Passwords** - Minimum 12 characters with mix of letters, numbers, symbols
3. **Don't Share Credentials** - Keep admin credentials secure
4. **Regular Updates** - Keep Laravel and dependencies updated
5. **Monitor Activity** - Regularly check user activity and reports

### For Regular Users:
1. **Use Strong Passwords** - Don't use simple passwords
2. **Don't Share Account** - Keep your credentials private
3. **Logout When Done** - Always logout when finished
4. **Report Suspicious Activity** - Report any suspicious posts or users

---

## 📞 Need Help?

### Common Issues:
- **Can't login?** - Verify credentials and database connection
- **Admin access denied?** - Check user role in database
- **Page not found?** - Ensure server is running and routes are registered

### Database Commands:
```bash
# Check if admin user exists
php artisan tinker
>>> User::where('email', 'admin@petadopt.com')->first();

# Create new admin user manually
php artisan tinker
>>> User::create(['name' => 'Admin', 'email' => 'admin@petadopt.com', 'password' => Hash::make('admin123'), 'role' => 'admin', 'status' => 'active']);

# Reset admin password
php artisan tinker
>>> $user = User::where('email', 'admin@petadopt.com')->first();
>>> $user->password = Hash::make('newpassword');
>>> $user->save();
```

---

## ✅ Quick Login Checklist

Before logging in, ensure:
- [ ] Server is running (`php artisan serve`)
- [ ] Database is configured and connected
- [ ] Migrations have been run (`php artisan migrate`)
- [ ] Admin user has been seeded (`php artisan db:seed`)
- [ ] Storage link created (`php artisan storage:link`)
- [ ] Browser is up to date
- [ ] JavaScript is enabled in browser

---

**Happy Logging In! 🐾**

For more information, see:
- `README.md` - Full project documentation
- `LARAVEL_SETUP.md` - Detailed setup instructions
- `QUICK_START.md` - Quick start guide



