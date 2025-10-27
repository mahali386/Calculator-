<?php
require_once 'config/database.php';

echo "<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>FestivaVerse X - Installation</title>
    <script src='https://cdn.tailwindcss.com'></script>
</head>
<body class='bg-gradient-to-br from-purple-900 via-blue-900 to-black min-h-screen flex items-center justify-center'>
    <div class='bg-white/10 backdrop-blur-lg p-8 rounded-2xl shadow-2xl max-w-2xl w-full mx-4'>
        <h1 class='text-4xl font-bold text-white mb-6 text-center'>🌍✨ FestivaVerse X</h1>
        <h2 class='text-xl text-purple-300 mb-8 text-center'>Installation Wizard</h2>
        <div class='space-y-4'>";

// Initialize database
try {
    initializeDatabase();
    echo "<div class='bg-green-500/20 border border-green-500 text-green-300 p-4 rounded-lg'>
            ✅ Database created successfully!
          </div>";
    
    // Insert default festivals
    $conn = getDBConnection();
    
    $festivals = [
        ['Diwali', 'Festival of Lights', '2025-11-01', '🪔', 'diwali-bg.jpg', '#FF6B35', 'diwali-music.mp3', 'India'],
        ['Holi', 'Festival of Colors', '2025-03-14', '🎨', 'holi-bg.jpg', '#FF1493', 'holi-music.mp3', 'India'],
        ['Christmas', 'Festival of Joy', '2025-12-25', '🎄', 'christmas-bg.jpg', '#C41E3A', 'christmas-music.mp3', 'Global'],
        ['Chinese New Year', 'Spring Festival', '2025-01-29', '🏮', 'cny-bg.jpg', '#DC143C', 'cny-music.mp3', 'China'],
        ['Eid', 'Festival of Breaking Fast', '2025-03-30', '🌙', 'eid-bg.jpg', '#00A86B', 'eid-music.mp3', 'Global'],
        ['New Year', 'Global Celebration', '2026-01-01', '🎆', 'newyear-bg.jpg', '#FFD700', 'newyear-music.mp3', 'Global'],
        ['Durga Puja', 'Victory of Good', '2025-10-02', '🙏', 'durga-bg.jpg', '#FF4500', 'durga-music.mp3', 'India'],
        ['Halloween', 'Spooky Festival', '2025-10-31', '🎃', 'halloween-bg.jpg', '#FF8C00', 'halloween-music.mp3', 'Global']
    ];
    
    $stmt = $conn->prepare("INSERT INTO festivals (name, description, date, icon, bg_image, theme_color, music_url, country) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    
    foreach ($festivals as $festival) {
        $stmt->bind_param("ssssssss", ...$festival);
        $stmt->execute();
    }
    
    echo "<div class='bg-green-500/20 border border-green-500 text-green-300 p-4 rounded-lg'>
            ✅ Default festivals added!
          </div>";
    
    // Insert default games
    $games = [
        ['Rang Toss', 2, 'Throw colors at targets in this Holi special game!', 0, 15],
        ['Light the Diyas', 1, 'Light all the diyas before time runs out!', 0, 20],
        ['Gift Drop', 3, 'Catch falling gifts in this Christmas game!', 0, 15],
        ['Lantern Fly', 4, 'Guide lanterns to the sky!', 0, 18],
        ['Firecracker Blast', 6, 'Pop firecrackers in sequence!', 0, 25]
    ];
    
    $stmt = $conn->prepare("INSERT INTO games (name, festival_id, description, high_score, points_reward) VALUES (?, ?, ?, ?, ?)");
    
    foreach ($games as $game) {
        $stmt->bind_param("sisii", ...$game);
        $stmt->execute();
    }
    
    echo "<div class='bg-green-500/20 border border-green-500 text-green-300 p-4 rounded-lg'>
            ✅ Games initialized!
          </div>";
    
    // Insert default badges
    $badges = [
        ['Festive Newbie', 'Welcome to FestivaVerse!', 0, '🌱', 'beginner'],
        ['Color Enthusiast', 'Celebrate 5 festivals', 100, '🎨', 'beginner'],
        ['Festive Hero', 'Reach level 5', 500, '🔥', 'hero'],
        ['Master Creator', 'Create 50 greetings', 1000, '🎭', 'hero'],
        ['Global Celebrator', 'Reach level 8', 2000, '👑', 'celebrator'],
        ['Metaverse Legend', 'Reach level 10', 5000, '💫', 'legend']
    ];
    
    $stmt = $conn->prepare("INSERT INTO badges (name, description, required_xp, icon, tier) VALUES (?, ?, ?, ?, ?)");
    
    foreach ($badges as $badge) {
        $stmt->bind_param("ssiss", ...$badge);
        $stmt->execute();
    }
    
    echo "<div class='bg-green-500/20 border border-green-500 text-green-300 p-4 rounded-lg'>
            ✅ Badges system ready!
          </div>";
    
    // Create admin user
    $admin_email = 'admin@festivaverse.com';
    $admin_password = password_hash('admin123', PASSWORD_BCRYPT);
    $admin_name = 'Admin';
    
    $stmt = $conn->prepare("INSERT INTO users (name, email, password, level, xp, coins) VALUES (?, ?, ?, 10, 10000, 10000)");
    $stmt->bind_param("sss", $admin_name, $admin_email, $admin_password);
    $stmt->execute();
    
    echo "<div class='bg-blue-500/20 border border-blue-500 text-blue-300 p-4 rounded-lg'>
            ℹ️ Admin account created:<br>
            Email: admin@festivaverse.com<br>
            Password: admin123
          </div>";
    
    $stmt->close();
    $conn->close();
    
    echo "<div class='mt-8 text-center'>
            <a href='index.php' class='inline-block bg-gradient-to-r from-purple-500 to-pink-500 text-white px-8 py-3 rounded-full font-bold hover:scale-105 transition-transform'>
                🚀 Launch FestivaVerse X
            </a>
          </div>";
    
} catch (Exception $e) {
    echo "<div class='bg-red-500/20 border border-red-500 text-red-300 p-4 rounded-lg'>
            ❌ Error: " . $e->getMessage() . "
          </div>";
}

echo "    </div>
    </div>
</body>
</html>";
?>
