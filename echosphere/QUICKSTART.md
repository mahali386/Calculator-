# 🚀 EchoSphere Quick Start Guide

## Installation in 3 Steps

### Step 1: Setup
1. Copy the `echosphere` folder to your web server directory:
   - **XAMPP**: `C:/xampp/htdocs/echosphere`
   - **WAMP**: `C:/wamp64/www/echosphere`
   - **Linux**: `/var/www/html/echosphere`

2. Make sure MySQL is running

### Step 2: Install
1. Open your browser and go to:
   ```
   http://localhost/echosphere/install.php
   ```

2. Wait for the installation to complete

3. Note the default admin credentials:
   - Username: `admin`
   - Password: `password123`

4. **IMPORTANT**: Delete `install.php` after installation

### Step 3: Start Using
1. **User Login**: `http://localhost/echosphere/login.php`
2. **Admin Panel**: `http://localhost/echosphere/admin/login.php`

## First Steps

### As a User:
1. Click "Create Account" on the login page
2. Fill in your details and sign up
3. Complete your profile with a bio and avatar
4. Start creating echoes!

### As an Admin:
1. Login with default credentials
2. **Change your password immediately** in Settings
3. Monitor the dashboard
4. Manage users and content

## Default Database Settings
```
Host: 127.0.0.1
User: root
Password: root
Database: echosphere
```

**Note**: If your MySQL uses different credentials, edit `common/config.php` before running install.php

## Troubleshooting

### Can't connect to database?
- Check if MySQL is running
- Verify credentials in `common/config.php`

### Upload not working?
```bash
# Linux/Mac
chmod 755 assets/uploads

# Windows
# Right-click folder → Properties → Security → Edit → Add write permissions
```

### Page not loading?
- Check if Apache/Nginx is running
- Verify mod_rewrite is enabled (Apache)
- Check file permissions

## Need Help?
Refer to the full `README.md` for detailed documentation.

---

**Happy Echoing! 🎉**
