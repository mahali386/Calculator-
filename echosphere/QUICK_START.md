# EchoSphere - Quick Start Guide

## 🚀 Getting Started in 5 Minutes

### Prerequisites
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache or Nginx web server
- Web browser (Chrome, Firefox, Safari, Edge)

---

## 📦 Installation

### Step 1: Copy Files
Copy the entire `echosphere` folder to your web server directory:
- **XAMPP:** `C:\xampp\htdocs\echosphere`
- **WAMP:** `C:\wamp\www\echosphere`
- **MAMP:** `/Applications/MAMP/htdocs/echosphere`
- **Linux:** `/var/www/html/echosphere`

### Step 2: Start Your Server
- **XAMPP/WAMP/MAMP:** Start Apache and MySQL services
- **Linux:** Ensure Apache and MySQL are running

### Step 3: Run Installation
1. Open your web browser
2. Navigate to: `http://localhost/echosphere/install.php`
3. Click the **"Install EchoSphere"** button
4. Wait for the installation to complete (usually 2-3 seconds)

### Step 4: Save Admin Credentials
After installation, you'll see:
```
Username: admin
Password: password123
```
**Important:** Save these credentials! You'll need them to access the admin panel.

---

## 👤 First User Account

### Create Your Account
1. Click **"Go to Login"** or navigate to `http://localhost/echosphere/login.php`
2. Click the **"Sign Up"** tab
3. Fill in the form:
   - Username: Choose a unique username
   - Email: Your email address
   - Password: At least 6 characters
   - Confirm Password: Same as password
4. Click **"Sign Up"**
5. You'll be automatically logged in and redirected to the home feed

---

## 🎯 Quick Tour

### User Panel

#### 1. Home Feed (`/index.php`)
- View echoes from users you follow
- React with vibes (😎 Chill, 😂 Funny, 🤔 Deep, ✨ Inspiring, 🔥 Wild)
- Amplify, remix, or comment on posts
- Toggle "Silent Echo" filter

#### 2. Create Echo (`/create_echo.php`)
- Click the **+** button in the bottom navigation
- Write your echo (text)
- Upload media (image, video, or audio)
- Check "Silent Echo" for followers-only posts
- Click **"Publish Echo"**

#### 3. Profile (`/profile.php`)
- View your profile stats
- See your echoes
- Edit your profile
- Check your Vibe Meter

#### 4. Search (`/search.php`)
- Search for users
- Search for echoes
- Click results to view profiles or content

#### 5. Rooms (`/rooms.php`)
- View active voice rooms
- Create a new room
- Join existing rooms

### Admin Panel

#### Access Admin Panel
1. Navigate to: `http://localhost/echosphere/admin/login.php`
2. Login with:
   - Username: `admin`
   - Password: `password123`

#### Admin Features
- **Dashboard:** View platform statistics
- **Manage Users:** View, search, and delete users
- **Manage Echoes:** Monitor and delete content
- **Manage Reports:** Handle reported content
- **Settings:** Change admin password

---

## 🎨 Navigation Guide

### Bottom Navigation Bar (User Panel)
- 🏠 **Home** - Feed of echoes
- 🔍 **Search** - Find users and content
- ➕ **Create** - Post new echo
- 👥 **Rooms** - Voice chat rooms
- 👤 **Profile** - Your profile

### Top Header
- 🌊 **EchoSphere Logo** - Return to home
- 🔍 **Search Icon** - Quick search
- 🔔 **Notifications** - View notifications (with badge)

---

## 💡 Tips & Tricks

### For Users
1. **Complete Your Profile First**
   - Add a profile picture
   - Write a bio
   - This helps others find and follow you

2. **Start Following Users**
   - Use the search feature
   - Follow users to see their echoes in your feed

3. **Engage with Content**
   - Give vibes to echoes you like
   - Remix interesting content
   - Leave comments

4. **Use Silent Echoes**
   - For personal or sensitive content
   - Only your followers can see them

### For Admins
1. **Change Default Password**
   - Go to Settings immediately after installation
   - Use a strong, unique password

2. **Monitor Reports**
   - Check the Reports section regularly
   - Take action on inappropriate content

3. **User Management**
   - Use the search feature to find specific users
   - View user profiles before taking action

---

## 🔧 Troubleshooting

### Installation Issues

**Problem:** "Connection failed" error
- **Solution:** Check MySQL is running and credentials in `common/config.php` are correct

**Problem:** Blank page after installation
- **Solution:** Check PHP error logs, ensure PHP 7.4+ is installed

**Problem:** "Database already exists" error
- **Solution:** Drop the existing database or use a different database name

### Login Issues

**Problem:** Can't login after signup
- **Solution:** Check if cookies are enabled in your browser

**Problem:** Forgot admin password
- **Solution:** Reset via MySQL:
```sql
UPDATE admin SET password = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi' WHERE username = 'admin';
```
(This sets password to: `password`)

### Upload Issues

**Problem:** Can't upload images
- **Solution:** Check `assets/uploads/` folder has write permissions (chmod 755 or 777)

**Problem:** File too large error
- **Solution:** Increase `upload_max_filesize` in php.ini (default is 10MB)

---

## 📱 Mobile Access

### Access from Mobile Device
1. Find your computer's IP address:
   - **Windows:** `ipconfig` in Command Prompt
   - **Mac/Linux:** `ifconfig` in Terminal
2. On mobile browser, navigate to: `http://YOUR_IP/echosphere/`
3. Login or signup as normal

### Mobile Features
- Fully responsive design
- Touch-optimized interface
- Bottom navigation for easy thumb access
- Swipe gestures disabled (for security)

---

## 🔒 Security Notes

### Built-in Security Features
- ✅ Right-click disabled
- ✅ Text selection disabled
- ✅ Copy/paste disabled
- ✅ Zoom disabled
- ✅ Developer tools restricted
- ✅ Password hashing (bcrypt)
- ✅ SQL injection prevention
- ✅ XSS protection

### Best Practices
1. Change admin password immediately
2. Use strong passwords for user accounts
3. Keep PHP and MySQL updated
4. Regular database backups
5. Monitor admin panel for suspicious activity

---

## 📞 Need Help?

### Common Questions

**Q: Can I use this in production?**
A: Yes, but ensure you:
- Change all default passwords
- Configure proper database credentials
- Set up SSL/HTTPS
- Regular backups

**Q: How do I add more admins?**
A: Insert into the `admin` table via MySQL:
```sql
INSERT INTO admin (username, password) VALUES ('newadmin', '$2y$10$...');
```

**Q: Can I customize the design?**
A: Yes! Edit:
- `assets/css/custom.css` for custom styles
- Tailwind classes in PHP files for layout changes
- `assets/js/custom.js` for JavaScript functionality

**Q: How do I backup my data?**
A: Export the MySQL database:
```bash
mysqldump -u root -p echosphere > backup.sql
```

---

## 🎉 You're All Set!

Your EchoSphere installation is complete and ready to use!

### Next Steps
1. ✅ Create your first user account
2. ✅ Complete your profile
3. ✅ Create your first echo
4. ✅ Explore the features
5. ✅ Invite friends to join

### Useful URLs
- **User Login:** `http://localhost/echosphere/login.php`
- **Admin Login:** `http://localhost/echosphere/admin/login.php`
- **Home Feed:** `http://localhost/echosphere/index.php`

---

**Happy Echoing! 🌊**

For detailed documentation, see `README.md`
For technical details, see `PROJECT_SUMMARY.md`
