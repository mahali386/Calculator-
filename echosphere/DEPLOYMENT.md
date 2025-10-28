# EchoSphere - Deployment Guide

## 🚀 Deployment Checklist

### Pre-Deployment

- [ ] Test all features locally
- [ ] Backup your database
- [ ] Review security settings
- [ ] Update database credentials
- [ ] Change default admin password

### Server Requirements

#### Minimum Requirements
- **PHP:** 7.4 or higher
- **MySQL:** 5.7 or higher
- **Apache/Nginx:** Latest stable version
- **Disk Space:** 500MB minimum
- **RAM:** 512MB minimum

#### Recommended Requirements
- **PHP:** 8.0 or higher
- **MySQL:** 8.0 or higher
- **Disk Space:** 2GB+
- **RAM:** 2GB+
- **SSL Certificate:** Required for production

### PHP Extensions Required
- mysqli
- pdo_mysql
- gd (for image processing)
- fileinfo
- mbstring
- openssl

---

## 📦 Deployment Steps

### Option 1: Shared Hosting (cPanel)

#### Step 1: Upload Files
1. Compress the `echosphere` folder to `echosphere.zip`
2. Login to cPanel
3. Go to File Manager
4. Navigate to `public_html`
5. Upload `echosphere.zip`
6. Extract the archive
7. Delete the zip file

#### Step 2: Create Database
1. Go to MySQL Databases in cPanel
2. Create a new database: `yourusername_echosphere`
3. Create a new MySQL user
4. Add user to database with ALL PRIVILEGES
5. Note down: database name, username, password

#### Step 3: Configure Database
1. Edit `common/config.php`
2. Update database credentials:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'yourusername_dbuser');
define('DB_PASS', 'your_password');
define('DB_NAME', 'yourusername_echosphere');
```

#### Step 4: Set Permissions
1. Set `assets/uploads/` to 755 or 777
```bash
chmod -R 755 assets/uploads/
```

#### Step 5: Run Installation
1. Visit: `https://yourdomain.com/echosphere/install.php`
2. Click "Install EchoSphere"
3. Save admin credentials
4. Delete or rename `install.php` for security

---

### Option 2: VPS/Dedicated Server

#### Step 1: Server Setup
```bash
# Update system
sudo apt update && sudo apt upgrade -y

# Install Apache
sudo apt install apache2 -y

# Install MySQL
sudo apt install mysql-server -y

# Install PHP and extensions
sudo apt install php php-mysqli php-gd php-mbstring php-xml -y

# Restart Apache
sudo systemctl restart apache2
```

#### Step 2: Upload Files
```bash
# Using SCP
scp -r echosphere/ user@yourserver:/var/www/html/

# Or using Git
cd /var/www/html/
git clone your-repo-url echosphere
```

#### Step 3: Configure Apache
```bash
# Create virtual host
sudo nano /etc/apache2/sites-available/echosphere.conf
```

Add:
```apache
<VirtualHost *:80>
    ServerName yourdomain.com
    DocumentRoot /var/www/html/echosphere
    
    <Directory /var/www/html/echosphere>
        Options -Indexes +FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>
    
    ErrorLog ${APACHE_LOG_DIR}/echosphere_error.log
    CustomLog ${APACHE_LOG_DIR}/echosphere_access.log combined
</VirtualHost>
```

Enable site:
```bash
sudo a2ensite echosphere.conf
sudo a2enmod rewrite
sudo systemctl restart apache2
```

#### Step 4: Set Permissions
```bash
sudo chown -R www-data:www-data /var/www/html/echosphere
sudo chmod -R 755 /var/www/html/echosphere
sudo chmod -R 777 /var/www/html/echosphere/assets/uploads
```

#### Step 5: Configure MySQL
```bash
sudo mysql -u root -p
```

```sql
CREATE DATABASE echosphere CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'echosphere_user'@'localhost' IDENTIFIED BY 'strong_password_here';
GRANT ALL PRIVILEGES ON echosphere.* TO 'echosphere_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

#### Step 6: Update Configuration
Edit `common/config.php` with your database credentials.

#### Step 7: Install SSL (Let's Encrypt)
```bash
sudo apt install certbot python3-certbot-apache -y
sudo certbot --apache -d yourdomain.com
```

---

### Option 3: Docker Deployment

#### Create Dockerfile
```dockerfile
FROM php:8.0-apache

# Install extensions
RUN docker-php-ext-install mysqli pdo pdo_mysql

# Enable Apache modules
RUN a2enmod rewrite

# Copy application
COPY echosphere/ /var/www/html/

# Set permissions
RUN chown -R www-data:www-data /var/www/html
RUN chmod -R 755 /var/www/html
RUN chmod -R 777 /var/www/html/assets/uploads

EXPOSE 80
```

#### Create docker-compose.yml
```yaml
version: '3.8'

services:
  web:
    build: .
    ports:
      - "80:80"
    volumes:
      - ./echosphere:/var/www/html
    depends_on:
      - db
    environment:
      - DB_HOST=db
      - DB_USER=echosphere
      - DB_PASS=echosphere123
      - DB_NAME=echosphere

  db:
    image: mysql:8.0
    environment:
      MYSQL_ROOT_PASSWORD: root123
      MYSQL_DATABASE: echosphere
      MYSQL_USER: echosphere
      MYSQL_PASSWORD: echosphere123
    volumes:
      - db_data:/var/lib/mysql

volumes:
  db_data:
```

#### Deploy
```bash
docker-compose up -d
```

---

## 🔒 Security Hardening

### 1. Change Default Credentials
```sql
UPDATE admin SET password = '$2y$10$NEW_HASH_HERE' WHERE username = 'admin';
```

### 2. Disable install.php
```bash
# Rename or delete
mv install.php install.php.bak
# Or remove
rm install.php
```

### 3. Secure config.php
```bash
chmod 600 common/config.php
```

### 4. Enable HTTPS
- Install SSL certificate
- Force HTTPS in .htaccess:
```apache
RewriteEngine On
RewriteCond %{HTTPS} off
RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
```

### 5. Update PHP Settings
Edit `php.ini`:
```ini
display_errors = Off
log_errors = On
error_log = /var/log/php_errors.log
upload_max_filesize = 10M
post_max_size = 10M
max_execution_time = 300
```

### 6. Configure Firewall
```bash
# UFW (Ubuntu)
sudo ufw allow 80/tcp
sudo ufw allow 443/tcp
sudo ufw allow 22/tcp
sudo ufw enable
```

### 7. Regular Backups
```bash
# Database backup script
#!/bin/bash
mysqldump -u root -p echosphere > backup_$(date +%Y%m%d).sql
```

---

## 📊 Performance Optimization

### 1. Enable PHP OPcache
Edit `php.ini`:
```ini
opcache.enable=1
opcache.memory_consumption=128
opcache.max_accelerated_files=10000
opcache.revalidate_freq=2
```

### 2. Enable Gzip Compression
Already configured in `.htaccess`

### 3. MySQL Optimization
```sql
-- Add indexes if needed
ALTER TABLE echoes ADD INDEX idx_created_at (created_at);
ALTER TABLE users ADD INDEX idx_username (username);
```

### 4. CDN for Static Assets
- Use CDN for Tailwind CSS (already configured)
- Use CDN for Font Awesome (already configured)

---

## 🔍 Monitoring

### 1. Error Logging
Check logs regularly:
```bash
tail -f /var/log/apache2/echosphere_error.log
tail -f /var/log/php_errors.log
```

### 2. Database Monitoring
```sql
SHOW PROCESSLIST;
SHOW STATUS LIKE 'Threads_connected';
```

### 3. Disk Space
```bash
df -h
du -sh /var/www/html/echosphere/assets/uploads/
```

---

## 🆘 Troubleshooting

### Common Issues

#### 500 Internal Server Error
- Check Apache error logs
- Verify .htaccess syntax
- Check file permissions

#### Database Connection Failed
- Verify MySQL is running
- Check credentials in config.php
- Test connection manually

#### Upload Not Working
- Check folder permissions (777 for uploads/)
- Verify PHP upload settings
- Check disk space

#### Slow Performance
- Enable OPcache
- Optimize database queries
- Add more indexes
- Increase server resources

---

## 📋 Post-Deployment Checklist

- [ ] All pages load correctly
- [ ] User registration works
- [ ] Login/logout functions properly
- [ ] File uploads work
- [ ] Admin panel accessible
- [ ] Database queries optimized
- [ ] SSL certificate installed
- [ ] Backups configured
- [ ] Error logging enabled
- [ ] Monitoring set up
- [ ] Default passwords changed
- [ ] install.php removed/secured
- [ ] Firewall configured
- [ ] Performance tested
- [ ] Security audit completed

---

## 🎉 Go Live!

Once all checks are complete:

1. ✅ Test all features thoroughly
2. ✅ Verify security measures
3. ✅ Set up monitoring
4. ✅ Configure backups
5. ✅ Update DNS if needed
6. ✅ Announce launch!

---

## 📞 Support

For deployment issues:
1. Check error logs first
2. Review this guide
3. Consult server documentation
4. Contact hosting support if needed

---

**Good luck with your deployment! 🚀**

EchoSphere - Connect, Share, Amplify 🌊
