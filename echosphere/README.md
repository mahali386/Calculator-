# 🌐 EchoSphere - Social Media Web Application

A modern, mobile-first social media platform built with pure PHP, MySQL, Tailwind CSS, and vanilla JavaScript.

## 📋 Features

### User Features
- **Authentication System**: Unified login/signup page with secure password hashing
- **Echo Feed**: View posts from followed users with AI-suggested content
- **Create Echoes**: Post text, images, videos with optional "Silent Echo" mode
- **Voice-to-Post AI**: Record voice notes to generate posts (UI ready)
- **Profile Management**: Customizable profiles with bio, avatar, and stats
- **Vibe System**: React to posts with 5 different vibes (Chill, Funny, Deep, Inspiring, Wild)
- **Amplify & Remix**: Boost posts and create remixes
- **Voice Rooms**: Create and join live voice chat rooms
- **Search**: Find users and explore trending topics
- **Notifications**: Real-time activity updates
- **Vibe Meter**: Visual representation of user engagement
- **AI Avatar**: Digital twin that learns from your posts (UI ready)

### Admin Features
- **Dashboard**: Overview of platform statistics
- **User Management**: View, search, and manage users
- **Echo Management**: Monitor and moderate all posts
- **Report Management**: Handle reported content
- **Settings**: Change admin password and view system info

### Security Features
- ✅ Password hashing with bcrypt
- ✅ SQL injection prevention with prepared statements
- ✅ XSS protection with input sanitization
- ✅ Session-based authentication
- ✅ Right-click, text selection, and zoom disabled via JavaScript

## 🛠️ Technology Stack

- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+
- **Frontend**: HTML5, Tailwind CSS (CDN)
- **JavaScript**: Vanilla JS (No frameworks)
- **Icons**: Font Awesome 6.4.0

## 📦 Installation

### Prerequisites
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache/Nginx web server
- mod_rewrite enabled (for Apache)

### Step 1: Clone/Download
```bash
# Download the echosphere folder to your web server directory
# For XAMPP: C:/xampp/htdocs/echosphere
# For WAMP: C:/wamp64/www/echosphere
# For Linux: /var/www/html/echosphere
```

### Step 2: Database Configuration
The database configuration is already set in `common/config.php`:
```php
DB_HOST: 127.0.0.1
DB_USER: root
DB_PASS: root
DB_NAME: echosphere
```

**Note**: If your MySQL credentials are different, update them in `common/config.php`

### Step 3: Run Installation
1. Open your browser and navigate to:
   ```
   http://localhost/echosphere/install.php
   ```

2. The installation script will:
   - Create the database
   - Create all required tables
   - Insert default admin credentials
   - Display success message

3. **Default Admin Credentials**:
   - Username: `admin`
   - Password: `password123`

4. **Important**: Delete `install.php` after installation for security

### Step 4: Access the Application

**User Panel**:
```
http://localhost/echosphere/login.php
```

**Admin Panel**:
```
http://localhost/echosphere/admin/login.php
```

## 📁 Project Structure

```
echosphere/
├── admin/                      # Admin panel
│   ├── index.php              # Dashboard
│   ├── login.php              # Admin login
│   ├── manage_users.php       # User management
│   ├── manage_echoes.php      # Echo management
│   ├── manage_reports.php     # Report management
│   ├── settings.php           # Admin settings
│   └── logout.php             # Admin logout
│
├── assets/                     # Static assets
│   ├── css/                   # CSS files (Tailwind via CDN)
│   ├── js/
│   │   └── custom.js          # Custom JavaScript
│   └── uploads/               # User uploaded files
│
├── common/                     # Common includes
│   ├── config.php             # Database configuration
│   ├── header.php             # Header template
│   └── bottom_nav.php         # Bottom navigation
│
├── includes/                   # Core PHP files
│   ├── functions.php          # Helper functions
│   └── session.php            # Session management
│
├── index.php                   # Echo feed (homepage)
├── login.php                   # User login/signup
├── profile.php                 # User profile
├── create_echo.php             # Create new echo
├── rooms.php                   # Voice rooms
├── search.php                  # Search users
├── notifications.php           # Notifications
├── edit_profile.php            # Edit profile
├── logout.php                  # User logout
├── install.php                 # Installation script
└── README.md                   # This file
```

## 🗄️ Database Schema

### Tables Created:
1. **users** - User accounts
2. **admin** - Admin accounts
3. **echoes** - User posts
4. **vibes** - Post reactions
5. **followers** - Follow relationships
6. **remixes** - Remixed posts
7. **echo_coins** - User virtual currency
8. **ai_avatars** - AI avatar data
9. **ai_posts** - AI-generated posts
10. **reports** - Content reports
11. **rooms** - Voice chat rooms
12. **amplifies** - Post boosts
13. **comments** - Post comments

## 🎨 Design Features

- **Dark Theme**: Modern dark UI with purple/pink gradients
- **Mobile-First**: Responsive design optimized for mobile devices
- **Glass Morphism**: Frosted glass effects on cards
- **Smooth Animations**: Hover effects and transitions
- **Bottom Navigation**: Easy thumb-reach navigation on mobile
- **Fixed Header**: Always accessible search and notifications

## 🔒 Security Measures

1. **Password Security**: Bcrypt hashing with salt
2. **SQL Injection**: Prepared statements for all queries
3. **XSS Protection**: Input sanitization and output escaping
4. **Session Security**: Secure session management
5. **File Upload**: Type and size validation
6. **UI Protection**: Disabled right-click, text selection, and zoom

## 🚀 Usage Guide

### For Users:

1. **Sign Up**: Create an account on the login page
2. **Complete Profile**: Add bio and profile picture
3. **Follow Users**: Search and follow other users
4. **Create Echoes**: Share text, images, or videos
5. **Engage**: Amplify, remix, vibe, and comment on posts
6. **Join Rooms**: Participate in voice chat rooms

### For Admins:

1. **Login**: Use admin credentials at `/admin/login.php`
2. **Monitor**: View dashboard statistics
3. **Manage Users**: Search, view, and delete users
4. **Moderate Content**: Review and delete inappropriate echoes
5. **Handle Reports**: Review and act on reported content
6. **Settings**: Change admin password

## 🔧 Configuration

### Upload Settings
Edit `common/config.php` to change:
```php
define('MAX_FILE_SIZE', 10485760); // 10MB default
```

### Database Settings
Edit `common/config.php` to change:
```php
define('DB_HOST', '127.0.0.1');
define('DB_USER', 'root');
define('DB_PASS', 'root');
define('DB_NAME', 'echosphere');
```

## 📱 Browser Support

- Chrome (recommended)
- Firefox
- Safari
- Edge
- Opera

## ⚠️ Important Notes

1. **Delete install.php** after installation
2. **Change default admin password** immediately
3. **Set proper file permissions** for uploads folder (755)
4. **Enable mod_rewrite** if using Apache
5. **Use HTTPS** in production environment

## 🐛 Troubleshooting

### Database Connection Error
- Check MySQL is running
- Verify credentials in `common/config.php`
- Ensure database exists

### Upload Not Working
- Check folder permissions: `chmod 755 assets/uploads`
- Verify PHP upload settings in `php.ini`
- Check `upload_max_filesize` and `post_max_size`

### Session Issues
- Ensure session directory is writable
- Check PHP session configuration
- Clear browser cookies

## 📄 License

This project is open-source and available for educational purposes.

## 👨‍💻 Developer Notes

- All forms use traditional PHP POST/GET (no AJAX)
- Page reloads on form submission
- Tailwind CSS loaded via CDN
- Font Awesome icons via CDN
- No external PHP frameworks used
- Pure vanilla JavaScript

## 🎯 Future Enhancements

- Real-time notifications with WebSockets
- Actual voice recording implementation
- AI content generation integration
- Direct messaging system
- Story/Status feature
- Advanced search filters
- Email verification
- Two-factor authentication

## 📞 Support

For issues or questions, please refer to the code comments or contact the development team.

---

**Built with ❤️ using PHP, MySQL, Tailwind CSS, and JavaScript**
