<?php
// AI-based recommendation and content generation engine

// Get recommended apps for user
function get_recommended_apps($user_id, $conn, $limit = 10) {
    if (!$user_id) {
        // For non-logged-in users, return popular apps
        $query = "SELECT a.*, COUNT(d.id) as download_count 
                  FROM apps a 
                  LEFT JOIN downloads d ON a.id = d.app_id 
                  WHERE a.status = 'published' 
                  GROUP BY a.id 
                  ORDER BY download_count DESC 
                  LIMIT ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("i", $limit);
    } else {
        // Get user's download history and viewing patterns
        $query = "SELECT DISTINCT a.*, 
                  (SELECT COUNT(*) FROM downloads WHERE app_id = a.id) as download_count,
                  (SELECT COUNT(*) FROM app_views WHERE app_id = a.id AND user_id = ?) as user_views
                  FROM apps a
                  WHERE a.status = 'published'
                  AND a.category_id IN (
                      SELECT DISTINCT category_id FROM apps 
                      WHERE id IN (
                          SELECT app_id FROM downloads WHERE user_id = ?
                          UNION
                          SELECT app_id FROM app_views WHERE user_id = ?
                      )
                  )
                  AND a.id NOT IN (SELECT app_id FROM downloads WHERE user_id = ?)
                  ORDER BY download_count DESC, user_views DESC
                  LIMIT ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("iiiii", $user_id, $user_id, $user_id, $user_id, $limit);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    $apps = [];
    while ($row = $result->fetch_assoc()) {
        $apps[] = $row;
    }
    $stmt->close();
    
    // If not enough recommendations, fill with popular apps
    if (count($apps) < $limit) {
        $remaining = $limit - count($apps);
        $app_ids = array_column($apps, 'id');
        $placeholders = $app_ids ? str_repeat('?,', count($app_ids) - 1) . '?' : '';
        
        if ($placeholders) {
            $query = "SELECT a.*, COUNT(d.id) as download_count 
                      FROM apps a 
                      LEFT JOIN downloads d ON a.id = d.app_id 
                      WHERE a.status = 'published' AND a.id NOT IN ($placeholders)
                      GROUP BY a.id 
                      ORDER BY download_count DESC 
                      LIMIT ?";
            $stmt = $conn->prepare($query);
            $types = str_repeat('i', count($app_ids)) . 'i';
            $params = array_merge($app_ids, [$remaining]);
            $stmt->bind_param($types, ...$params);
        } else {
            $query = "SELECT a.*, COUNT(d.id) as download_count 
                      FROM apps a 
                      LEFT JOIN downloads d ON a.id = d.app_id 
                      WHERE a.status = 'published'
                      GROUP BY a.id 
                      ORDER BY download_count DESC 
                      LIMIT ?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("i", $remaining);
        }
        
        $stmt->execute();
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $apps[] = $row;
        }
        $stmt->close();
    }
    
    return $apps;
}

// Get trending apps (based on recent downloads)
function get_trending_apps($conn, $days = 7, $limit = 10) {
    $query = "SELECT a.*, COUNT(d.id) as recent_downloads 
              FROM apps a 
              LEFT JOIN downloads d ON a.id = d.app_id 
              WHERE a.status = 'published' 
              AND d.download_time >= DATE_SUB(NOW(), INTERVAL ? DAY)
              GROUP BY a.id 
              ORDER BY recent_downloads DESC 
              LIMIT ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ii", $days, $limit);
    $stmt->execute();
    $result = $stmt->get_result();
    $apps = [];
    while ($row = $result->fetch_assoc()) {
        $apps[] = $row;
    }
    $stmt->close();
    return $apps;
}

// Generate app description using AI-like logic
function generate_app_description($app_name, $category, $keywords = '') {
    $templates = [
        'Games' => [
            "Experience the ultimate gaming adventure with {app_name}! This exciting game brings you hours of entertainment with stunning graphics and engaging gameplay. {keywords} Download now and join millions of players worldwide!",
            "{app_name} is the next-generation gaming experience you've been waiting for. Featuring immersive gameplay, challenging levels, and stunning visuals. {keywords} Get ready for an unforgettable gaming journey!",
            "Dive into the world of {app_name}, where excitement meets innovation. This game offers unique features, smooth controls, and endless fun. {keywords} Perfect for gamers of all skill levels!"
        ],
        'Tools' => [
            "{app_name} is your essential tool for productivity and efficiency. Designed with simplicity and power in mind, it helps you accomplish tasks faster and smarter. {keywords} Download now and transform the way you work!",
            "Discover {app_name}, the ultimate utility tool that simplifies your daily tasks. With an intuitive interface and powerful features, it's the perfect companion for your device. {keywords} Try it today!",
            "Enhance your productivity with {app_name}. This powerful tool offers everything you need to stay organized and efficient. {keywords} Join thousands of satisfied users!"
        ],
        'Productivity' => [
            "Boost your productivity with {app_name}! This comprehensive app helps you manage tasks, organize your workflow, and achieve your goals efficiently. {keywords} Perfect for professionals and students alike!",
            "{app_name} revolutionizes the way you work. With smart features and seamless integration, it's designed to help you accomplish more in less time. {keywords} Download now and experience the difference!",
            "Stay organized and productive with {app_name}. This powerful productivity app offers intuitive tools to help you manage your time and tasks effectively. {keywords} Your success starts here!"
        ],
        'Social' => [
            "Connect with friends and family like never before with {app_name}. This social platform brings people together with innovative features and a user-friendly interface. {keywords} Join the community today!",
            "{app_name} is your gateway to meaningful connections. Share moments, chat with friends, and discover new communities. {keywords} Download now and start connecting!",
            "Experience social networking reimagined with {app_name}. Stay connected, share your life, and discover what matters to you. {keywords} Join millions of users worldwide!"
        ],
        'Entertainment' => [
            "Endless entertainment awaits with {app_name}! Discover a world of content designed to keep you engaged and entertained. {keywords} Download now and enjoy!",
            "{app_name} brings you the best in entertainment. With a vast library of content and personalized recommendations, there's always something new to discover. {keywords} Start your entertainment journey today!",
            "Transform your free time with {app_name}. This entertainment app offers premium content and features to keep you entertained anytime, anywhere. {keywords} Try it now!"
        ]
    ];
    
    // Default template for other categories
    $default_template = "{app_name} is a powerful and innovative application designed to enhance your mobile experience. With cutting-edge features and an intuitive interface, it delivers exceptional performance and usability. {keywords} Download now and discover what makes it special!";
    
    // Select template based on category
    $category_templates = $templates[$category] ?? [$default_template];
    $template = $category_templates[array_rand($category_templates)];
    
    // Replace placeholders
    $description = str_replace('{app_name}', $app_name, $template);
    $description = str_replace('{keywords}', $keywords, $description);
    
    return trim($description);
}

// Get featured apps
function get_featured_apps($conn, $limit = 5) {
    $query = "SELECT a.* FROM apps a
              INNER JOIN featured_apps f ON a.id = f.app_id
              WHERE a.status = 'published'
              AND f.start_date <= NOW()
              AND (f.end_date IS NULL OR f.end_date >= NOW())
              ORDER BY f.start_date DESC
              LIMIT ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $limit);
    $stmt->execute();
    $result = $stmt->get_result();
    $apps = [];
    while ($row = $result->fetch_assoc()) {
        $apps[] = $row;
    }
    $stmt->close();
    
    // If no featured apps, return popular apps
    if (empty($apps)) {
        $query = "SELECT a.*, COUNT(d.id) as download_count 
                  FROM apps a 
                  LEFT JOIN downloads d ON a.id = d.app_id 
                  WHERE a.status = 'published' 
                  GROUP BY a.id 
                  ORDER BY download_count DESC 
                  LIMIT ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("i", $limit);
        $stmt->execute();
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $apps[] = $row;
        }
        $stmt->close();
    }
    
    return $apps;
}

// Get new releases
function get_new_releases($conn, $limit = 10) {
    $query = "SELECT a.* FROM apps a
              WHERE a.status = 'published'
              ORDER BY a.created_at DESC
              LIMIT ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $limit);
    $stmt->execute();
    $result = $stmt->get_result();
    $apps = [];
    while ($row = $result->fetch_assoc()) {
        $apps[] = $row;
    }
    $stmt->close();
    return $apps;
}
?>
