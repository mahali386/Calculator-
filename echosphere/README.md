# EchoSphere - Social Media Web Application

A modern, mobile-first social media platform built with PHP, MySQL, and Tailwind CSS.

## Features

### User Features
- **User Authentication**: Secure login and signup system
- **Echo Feed**: View posts from followed users
- **Create Echoes**: Post text, images, videos, and voice content
- **Silent Echoes**: Private posts visible only to followers
- **Voice-to-Post AI**: Record voice and generate content (Beta)
- **User Profiles**: Customizable profiles with bio and avatar
- **Vibe System**: React to posts with different vibes (Chill, Funny, Deep, Inspiring, Wild)
- **Remix Feature**: Remix other users' echoes
- **Voice Rooms**: Create and join live voice chat rooms
- **Search**: Find users and echoes
- **Follow System**: Follow and unfollow users
- **Notifications**: Stay updated with activity

### Admin Features
- **Dashboard**: Overview of platform statistics
- **User Management**: View, search, and manage users
- **Echo Management**: Monitor and moderate content
- **Report Management**: Handle reported content
- **Settings**: Change admin password

## Technology Stack

- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+
- **Frontend**: HTML5, Tailwind CSS, JavaScript
- **Icons**: Font Awesome 6.4.0

## Installation

1. **Prerequisites**
   - PHP 7.4 or higher
   - MySQL 5.7 or higher
   - Apache/Nginx web server

2. **Setup**
   - Clone or download the project to your web server directory
   - Navigate to `http://your-domain/install.php`
   - Click "Install EchoSphere" to create the database and tables

3. **Default Admin Credentials**
   - Username: `admin`
   - Password: `password123`
   - **Important**: Change the default password after first login!

4. **Configuration**
   - Database settings are in `common/config.php`
   - Default settings:
     - Host: 127.0.0.1
     - Username: root
     - Password: root
     - Database: echosphere

## Database Schema

The application uses the following tables:
- `users` - User accounts
- `admin` - Admin accounts
- `echoes` - User posts
- `vibes` - Post reactions
- `followers` - Follow relationships
- `remixes` - Remixed content
- `echo_coins` - User currency (future feature)
- `ai_avatars` - AI avatar data (future feature)
- `ai_posts` - AI-generated posts (future feature)
- `reports` - Content reports
- `rooms` - Voice chat rooms
- `room_participants` - Room membership

## Security Features

- Password hashing with bcrypt
- SQL injection prevention with prepared statements
- XSS protection with input sanitization
- Session-based authentication
- Right-click disabled
- Text selection disabled
- Zoom disabled
- Developer tools access restricted

## File Structure

```
echosphere/
├── admin/                  # Admin panel
│   ├── index.php          # Dashboard
│   ├── login.php          # Admin login
│   ├── manage_users.php   # User management
│   ├── manage_echoes.php  # Echo management
│   ├── manage_reports.php # Report management
│   ├── settings.php       # Admin settings
│   ├── sidebar.php        # Admin navigation
│   └── logout.php         # Admin logout
├── assets/                # Static assets
│   ├── css/              # Stylesheets
│   ├── js/               # JavaScript files
│   │   └── custom.js     # Custom JS with security features
│   └── uploads/          # User-uploaded content
├── common/               # Common includes
│   ├── config.php        # Database configuration
│   ├── header.php        # Page header
│   └── bottom_nav.php    # Bottom navigation
├── includes/             # Core functionality
│   ├── functions.php     # Helper functions
│   └── session.php       # Session management
├── index.php             # Home feed
├── login.php             # User login/signup
├── profile.php           # User profile
├── create_echo.php       # Create new echo
├── edit_profile.php      # Edit profile
├── rooms.php             # Voice rooms
├── search.php            # Search page
├── notifications.php     # Notifications
├── logout.php            # User logout
├── install.php           # Installation script
└── README.md             # This file
```

## Usage

### For Users
1. Visit the homepage and sign up for an account
2. Complete your profile with a bio and avatar
3. Start following other users
4. Create your first echo
5. Interact with echoes using vibes, remixes, and comments
6. Join or create voice rooms

### For Admins
1. Navigate to `/admin/login.php`
2. Login with admin credentials
3. Access the dashboard to view statistics
4. Manage users, echoes, and reports
5. Change password in settings

## Future Features

- AI Avatar system for automated posting
- Echo Coins currency system
- Real-time voice chat functionality
- Advanced search filters
- Direct messaging
- Story feature
- Live streaming
- Trending topics
- Hashtag system

## Browser Support

- Chrome (recommended)
- Firefox
- Safari
- Edge
- Mobile browsers (iOS Safari, Chrome Mobile)

## Notes

- The application uses Tailwind CSS via CDN for styling
- All forms use traditional PHP POST/GET (no AJAX)
- Mobile-first responsive design
- Dark theme by default

## License

This project is provided as-is for educational and demonstration purposes.

## Support

For issues or questions, please contact the development team.

---

**EchoSphere** - Connect, Share, Amplify 🌊
