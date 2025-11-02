<?php
require_once __DIR__ . '/common/db.php';
require_once __DIR__ . '/include/functions.php';
require_once __DIR__ . '/include/ai-engine.php';

if (!is_logged_in() || !is_developer()) {
    redirect('index.php');
}

$page_title = 'Upload App';
$developer_id = $_SESSION['user_id'];

$error = '';
$success = '';
$generated_description = '';

// Get all categories
$categories_query = "SELECT * FROM categories ORDER BY name ASC";
$categories_result = $conn->query($categories_query);
$categories = [];
while ($row = $categories_result->fetch_assoc()) {
    $categories[] = $row;
}

// Handle AI description generation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['generate_description'])) {
    $app_name = sanitize_input($_POST['app_name']);
    $category_id = intval($_POST['category_id']);
    $keywords = sanitize_input($_POST['keywords']);
    
    if (!empty($app_name) && $category_id > 0) {
        // Get category name
        $stmt = $conn->prepare("SELECT name FROM categories WHERE id = ?");
        $stmt->bind_param("i", $category_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $category = $result->fetch_assoc();
        $stmt->close();
        
        $generated_description = generate_app_description($app_name, $category['name'], $keywords);
    } else {
        $error = 'Please provide app name and category to generate description';
    }
}

// Handle app upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['upload_app'])) {
    $app_name = sanitize_input($_POST['app_name']);
    $description = sanitize_input($_POST['description']);
    $category_id = intval($_POST['category_id']);
    $version = sanitize_input($_POST['version']);
    $size = sanitize_input($_POST['size']);
    
    if (empty($app_name) || empty($description) || $category_id <= 0) {
        $error = 'Please fill in all required fields';
    } else {
        // Upload app icon
        $icon_filename = '';
        if (isset($_FILES['app_icon']) && $_FILES['app_icon']['error'] === UPLOAD_ERR_OK) {
            $upload_result = upload_file($_FILES['app_icon'], APP_ICONS_PATH, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
            if ($upload_result['success']) {
                $icon_filename = $upload_result['filename'];
            } else {
                $error = 'Icon upload failed: ' . $upload_result['message'];
            }
        }
        
        if (empty($error)) {
            // Insert app
            $stmt = $conn->prepare("INSERT INTO apps (developer_id, name, description, category_id, version, size, icon_url, status) VALUES (?, ?, ?, ?, ?, ?, ?, 'pending')");
            $stmt->bind_param("issssss", $developer_id, $app_name, $description, $category_id, $version, $size, $icon_filename);
            
            if ($stmt->execute()) {
                $app_id = $conn->insert_id;
                
                // Upload screenshots
                if (isset($_FILES['screenshots']) && is_array($_FILES['screenshots']['name'])) {
                    for ($i = 0; $i < count($_FILES['screenshots']['name']); $i++) {
                        if ($_FILES['screenshots']['error'][$i] === UPLOAD_ERR_OK) {
                            $screenshot_file = [
                                'name' => $_FILES['screenshots']['name'][$i],
                                'type' => $_FILES['screenshots']['type'][$i],
                                'tmp_name' => $_FILES['screenshots']['tmp_name'][$i],
                                'error' => $_FILES['screenshots']['error'][$i],
                                'size' => $_FILES['screenshots']['size'][$i]
                            ];
                            
                            $upload_result = upload_file($screenshot_file, APP_SCREENSHOTS_PATH, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                            if ($upload_result['success']) {
                                $screenshot_filename = $upload_result['filename'];
                                $stmt = $conn->prepare("INSERT INTO app_screenshots (app_id, image_url) VALUES (?, ?)");
                                $stmt->bind_param("is", $app_id, $screenshot_filename);
                                $stmt->execute();
                            }
                        }
                    }
                }
                
                $stmt->close();
                redirect('dashboard.php?uploaded=1');
            } else {
                $error = 'Failed to upload app. Please try again.';
            }
        }
    }
}

include __DIR__ . '/common/header.php';
?>

<div class="container mx-auto px-4 py-8 max-w-4xl">
    <div class="mb-6">
        <a href="dashboard.php" class="text-blue-400 hover:text-blue-300">
            <i class="fas fa-arrow-left mr-2"></i>Back to Dashboard
        </a>
    </div>
    
    <div class="bg-dark-card rounded-lg p-6 border border-gray-700">
        <h1 class="text-3xl font-bold mb-6">
            <i class="fas fa-upload text-blue-500 mr-3"></i>Upload New App
        </h1>
        
        <?php if ($error): ?>
            <div class="bg-red-500/10 border border-red-500 text-red-500 rounded-lg p-4 mb-6">
                <i class="fas fa-exclamation-circle mr-2"></i><?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="bg-green-500/10 border border-green-500 text-green-500 rounded-lg p-4 mb-6">
                <i class="fas fa-check-circle mr-2"></i><?php echo htmlspecialchars($success); ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" enctype="multipart/form-data" class="space-y-6">
            <!-- App Name -->
            <div>
                <label class="block text-sm font-medium mb-2">App Name <span class="text-red-500">*</span></label>
                <input type="text" name="app_name" required 
                       value="<?php echo isset($_POST['app_name']) ? htmlspecialchars($_POST['app_name']) : ''; ?>"
                       class="w-full bg-dark-bg text-gray-100 rounded-lg py-3 px-4 focus:outline-none focus:ring-2 focus:ring-blue-500 border border-gray-700">
            </div>
            
            <!-- Category -->
            <div>
                <label class="block text-sm font-medium mb-2">Category <span class="text-red-500">*</span></label>
                <select name="category_id" required 
                        class="w-full bg-dark-bg text-gray-100 rounded-lg py-3 px-4 focus:outline-none focus:ring-2 focus:ring-blue-500 border border-gray-700">
                    <option value="">Select a category</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?php echo $category['id']; ?>" 
                                <?php echo (isset($_POST['category_id']) && $_POST['category_id'] == $category['id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($category['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <!-- AI Description Generator -->
            <div class="bg-purple-500/10 border border-purple-500 rounded-lg p-4">
                <h3 class="font-semibold mb-3 flex items-center">
                    <i class="fas fa-magic text-purple-500 mr-2"></i>AI Description Generator
                </h3>
                <p class="text-sm text-gray-400 mb-3">Let AI generate a professional description for your app!</p>
                
                <div class="mb-3">
                    <label class="block text-sm font-medium mb-2">Keywords (optional)</label>
                    <input type="text" name="keywords" placeholder="e.g., multiplayer, offline mode, HD graphics"
                           value="<?php echo isset($_POST['keywords']) ? htmlspecialchars($_POST['keywords']) : ''; ?>"
                           class="w-full bg-dark-bg text-gray-100 rounded-lg py-2 px-4 focus:outline-none focus:ring-2 focus:ring-purple-500 border border-gray-700">
                </div>
                
                <button type="submit" name="generate_description" class="bg-purple-600 hover:bg-purple-700 px-6 py-2 rounded-lg font-semibold transition">
                    <i class="fas fa-wand-magic-sparkles mr-2"></i>Generate Description
                </button>
            </div>
            
            <!-- Description -->
            <div>
                <label class="block text-sm font-medium mb-2">Description <span class="text-red-500">*</span></label>
                <textarea name="description" rows="6" required 
                          class="w-full bg-dark-bg text-gray-100 rounded-lg py-3 px-4 focus:outline-none focus:ring-2 focus:ring-blue-500 border border-gray-700"><?php echo $generated_description ? htmlspecialchars($generated_description) : (isset($_POST['description']) ? htmlspecialchars($_POST['description']) : ''); ?></textarea>
            </div>
            
            <!-- Version -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-2">Version</label>
                    <input type="text" name="version" value="1.0.0" 
                           class="w-full bg-dark-bg text-gray-100 rounded-lg py-3 px-4 focus:outline-none focus:ring-2 focus:ring-blue-500 border border-gray-700">
                </div>
                
                <div>
                    <label class="block text-sm font-medium mb-2">Size</label>
                    <input type="text" name="size" placeholder="e.g., 25 MB" 
                           class="w-full bg-dark-bg text-gray-100 rounded-lg py-3 px-4 focus:outline-none focus:ring-2 focus:ring-blue-500 border border-gray-700">
                </div>
            </div>
            
            <!-- App Icon -->
            <div>
                <label class="block text-sm font-medium mb-2">App Icon</label>
                <input type="file" name="app_icon" accept="image/*" 
                       class="w-full bg-dark-bg text-gray-100 rounded-lg py-3 px-4 focus:outline-none focus:ring-2 focus:ring-blue-500 border border-gray-700">
                <p class="text-sm text-gray-400 mt-1">Recommended: 512x512px, PNG or JPG</p>
            </div>
            
            <!-- Screenshots -->
            <div>
                <label class="block text-sm font-medium mb-2">Screenshots (Multiple)</label>
                <input type="file" name="screenshots[]" accept="image/*" multiple 
                       class="w-full bg-dark-bg text-gray-100 rounded-lg py-3 px-4 focus:outline-none focus:ring-2 focus:ring-blue-500 border border-gray-700">
                <p class="text-sm text-gray-400 mt-1">You can select multiple images</p>
            </div>
            
            <!-- Submit Button -->
            <div class="flex gap-4">
                <button type="submit" name="upload_app" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg transition">
                    <i class="fas fa-upload mr-2"></i>Upload App
                </button>
                <a href="dashboard.php" class="flex-1 bg-gray-600 hover:bg-gray-700 text-white font-semibold py-3 rounded-lg transition text-center">
                    <i class="fas fa-times mr-2"></i>Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/common/footer.php'; ?>
