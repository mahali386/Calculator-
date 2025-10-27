# PixConnect - Social Media Web Application

![PixConnect](https://img.shields.io/badge/PixConnect-v1.0-purple)
![PHP](https://img.shields.io/badge/PHP-7.4+-blue)
![MySQL](https://img.shields.io/badge/MySQL-5.7+-orange)
![Tailwind CSS](https://img.shields.io/badge/Tailwind-CSS-38B2AC)

A fully functional, mobile-first social media web application built with PHP, MySQL, Tailwind CSS, and JavaScript.

## 🚀 Features

### User Features
- ✅ User Registration & Login
- ✅ Profile Management (Edit profile, bio, profile picture)
- ✅ Create Posts (Images & Videos)
- ✅ Like & Comment on Posts
- ✅ Follow/Unfollow Users
- ✅ Real-time Notifications
- ✅ Explore Page (Trending & New Posts)
- ✅ Search Users
- ✅ Bookmark Posts
- ✅ Report Posts
- ✅ Dark/Light Theme Toggle
- ✅ Mobile-First Responsive Design

### Admin Features
- ✅ Admin Dashboard with Statistics
- ✅ Manage Users (Suspend/Delete)
- ✅ Manage Posts (View/Delete)
- ✅ Manage Reports
- ✅ View Analytics

### Security Features
- ✅ Password Hashing (bcrypt)
- ✅ SQL Injection Prevention (Prepared Statements)
- ✅ XSS Protection
- ✅ Session Management
- ✅ File Upload Validation
- ✅ Right-click, Text Selection, and Zoom Disabled

## 📁 Project Structure

```
PixConnect/
├── admin/
│   ├── index.php              # Admin Dashboard
│   ├── login.php              # Admin Login
│   ├── manage_users.php       # User Management
│   ├── manage_posts.php       # Post Management
│   ├── manage_reports.php     # Report Management
│   └── logout.php             # Admin Logout
├── common/
│   ├── config.php             # Database Configuration
│   ├── header.php             # Common Header
│   └── bottom.php             # Common Footer
├── uploads/
│   ├── posts/                 # Post Media Files
│   └── profile_pics/          # Profile Pictures
├── index.php                  # Home Feed
├── login.php                  # User Login
├── register.php               # User Registration
├── profile.php                # User Profile
├── post.php                   # Single Post View
├── create_post.php            # Create New Post
├── explore.php                # Explore Page
├── search_results.php         # Search Users
├── notifications.php          # Notifications
├── settings.php               # User Settings
├── logout.php                 # User Logout
├── install.php                # Installation Wizard
└── README.md                  # Documentation
```

## 🛠️ Installation

### Prerequisites
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache/Nginx Web Server
- XAMPP/MAMP/WAMP (for local development)

### Step 1: Clone/Download the Project
```bash
# Download and extract the PixConnect folder to your web server directory
# For XAMPP: C:/xampp/htdocs/PixConnect
# For MAMP: /Applications/MAMP/htdocs/PixConnect
```

### Step 2: Configure Database
1. Open `common/config.php`
2. Update database credentials if needed:
```php
define('DB_HOST', '127.0.0.1');
define('DB_USER', 'root');
define('DB_PASS', 'root');
define('DB_NAME', 'pixconnect_db');
```

### Step 3: Run Installation
1. Start your web server (Apache) and MySQL
2. Open your browser and navigate to:
   ```
   http://localhost/PixConnect/install.php
   ```
3. Click "Install PixConnect" button
4. Wait for installation to complete

### Step 4: Login
After installation, you can login with:

**User Account:** Create a new account via registration page

**Admin Account:**
- Username: `admin`
- Password: `admin123`
- URL: `http://localhost/PixConnect/admin/login.php`

⚠️ **Important:** Change the admin password after first login!

## 📱 Usage

### For Users

1. **Register an Account**
   - Go to `http://localhost/PixConnect/register.php`
   - Fill in your details
   - Upload a profile picture (optional)
   - Click "Create Account"

2. **Create a Post**
   - Click the "+" button in the bottom navigation (mobile) or top button (desktop)
   - Upload an image or video (JPG, PNG, MP4)
   - Add a caption (max 2200 characters)
   - Click "Post"

3. **Interact with Posts**
   - Like: Click the heart icon
   - Comment: Click the comment icon and add your comment
   - Share: Click the share icon

4. **Follow Users**
   - Search for users via the search bar
   - Visit their profile
   - Click "Follow" button

5. **Explore Content**
   - Click "Explore" in the navigation
   - Filter by: All, Trending, Photos, Videos

### For Admins

1. **Access Admin Panel**
   - Go to `http://localhost/PixConnect/admin/login.php`
   - Login with admin credentials

2. **Manage Users**
   - View all registered users
   - Suspend or delete users
   - View user profiles

3. **Manage Posts**
   - View all posts
   - Delete inappropriate content

4. **Handle Reports**
   - Review reported posts
   - Delete posts or dismiss reports

## 🎨 Design Features

- **Mobile-First Design**: Optimized for mobile devices
- **Dark/Light Theme**: Toggle between themes
- **Responsive Layout**: Works on all screen sizes
- **Modern UI**: Clean and intuitive interface
- **Smooth Animations**: Hover effects and transitions
- **Font Awesome Icons**: Beautiful icon set

## 🔒 Security Features

1. **Password Security**
   - Passwords are hashed using bcrypt
   - Minimum 6 characters required

2. **SQL Injection Prevention**
   - All queries use prepared statements
   - Input sanitization

3. **XSS Protection**
   - HTML special characters escaped
   - User input sanitized

4. **File Upload Security**
   - File type validation
   - File size limits
   - Unique filename generation

5. **Session Security**
   - Secure session management
   - Session timeout

## 🗄️ Database Schema

### Tables
- `users` - User accounts
- `posts` - User posts
- `likes` - Post likes
- `comments` - Post comments
- `followers` - Follow relationships
- `notifications` - User notifications
- `bookmarks` - Saved posts
- `reports` - Reported posts
- `admin` - Admin accounts

## 🌐 Browser Support

- Chrome (recommended)
- Firefox
- Safari
- Edge
- Opera

## 📝 Configuration

### Upload Limits
Edit `php.ini` to change upload limits:
```ini
upload_max_filesize = 50M
post_max_size = 50M
```

### Base URL
If your project is in a subdirectory, update `BASE_URL` in `common/config.php`:
```php
define('BASE_URL', '/PixConnect');
```

## 🐛 Troubleshooting

### Issue: Database Connection Failed
**Solution:** Check your database credentials in `common/config.php`

### Issue: Images Not Uploading
**Solution:** 
1. Check folder permissions for `uploads/` directory
2. Ensure PHP upload limits are sufficient

### Issue: Page Not Found
**Solution:** Check your `BASE_URL` configuration in `common/config.php`

### Issue: Admin Can't Login
**Solution:** Run `install.php` again to reset admin credentials

## 📄 License

This project is open-source and available for educational purposes.

## 👨‍💻 Developer Notes

### Technologies Used
- **Backend:** PHP (Procedural)
- **Database:** MySQL
- **Frontend:** HTML5, Tailwind CSS, JavaScript
- **Icons:** Font Awesome 6.4.0

### No External Frameworks
- ❌ No React, Vue, Angular
- ❌ No Laravel, CodeIgniter
- ❌ No Bootstrap, jQuery
- ❌ No AJAX (Traditional form submissions only)

### Code Standards
- Clean, readable code
- Prepared statements for all queries
- Consistent naming conventions
- Comprehensive error handling

## 🚀 Future Enhancements

- [ ] Direct Messaging
- [ ] Stories Feature
- [ ] Video Calls
- [ ] Live Streaming
- [ ] Advanced Search Filters
- [ ] Email Notifications
- [ ] Two-Factor Authentication
- [ ] API Integration

## 📞 Support

For issues or questions:
1. Check the troubleshooting section
2. Review the code comments
3. Check database table structures

## 🎉 Credits

Developed with ❤️ using:
- PHP
- MySQL
- Tailwind CSS
- Font Awesome

---

**PixConnect v1.0** - A Modern Social Media Platform

Made with 💜 by the PixConnect Team
