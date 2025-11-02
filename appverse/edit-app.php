<?php
require_once __DIR__ . '/common/db.php';
require_once __DIR__ . '/include/functions.php';
require_once __DIR__ . '/include/ai-engine.php';

if (!is_logged_in() || !is_developer()) {
    redirect('index.php');
}

$page_title = 'Edit App';
$developer_id = $_SESSION['user_id'];
$app_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($app_id <= 0) {
    redirect('dashboard.php');
}

// Get app details and verify ownership
$stmt = $conn->prepare("SELECT * FROM apps WHERE id = ? AND developer_id = ?");
$stmt->bind_param("ii", $app_id, $developer_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    redirect('dashboard.php');
}

$app = $result->fetch_assoc();
$stmt->close();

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
        $stmt = $conn->prepare("SELECT name FROM categories WHERE id = ?");
        $stmt->bind_param("i", $category_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $category = $result->fetch_assoc();
        $stmt->close();
        
        $generated_description = generate_app_description($app_name, $category['name'], $keywords);
    }
}

// Handle app update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_app'])) {
    $app_name = sanitize_input($_POST['app_name']);
    $description = sanitize_input($_POST['description']);
    $category_id = intval($_POST['category_id']);
    $version = sanitize_input($_POST['version']);
    $size = sanitize_input($_POST['size']);
    
    if (empty($app_name) || empty($description) || $category_id <= 0) {
        $error = 'Please fill in all required fields';
    } else {
        $icon_filename = $app['icon_url'];
        
        // Upload new icon if provided
        if (isset($_FILES['app_icon']) && $_FILES['app_icon']['error'] === UPLOAD_ERR_OK) {
            $upload_result = upload_file($_FILES['app_icon'], APP_ICONS_PATH, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
            if ($upload_result['success']) {
                $icon_filename = $upload_result['filename'];
                // Delete old icon
                if ($app['icon_url'] && file_exists(APP_ICONS_PATH . $app['icon_url'])) {
                    unlink(APP_ICONS_PATH . $app['icon_url']);
                }
            }
        }
        
        // Update app
        $stmt = $conn->prepare("UPDATE apps SET name = ?, description = ?, category_id = ?, version = ?, size = ?, icon_url = ? WHERE id = ? AND developer_id = ?");
        $stmt->bind_param("ssisssii", $app_name, $description, $category_id, $version, $size, $icon_filename, $app_id, $developer_id);
        
        if ($stmt->execute()) {
            // Upload new screenshots if provided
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
            
            $success = 'App updated successfully!';
            // Refresh app data
            $stmt = $conn->prepare("SELECT * FROM apps WHERE id = ?");
            $stmt->bind_param("i", $app_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $app = $result->fetch_assoc();
        } else {
            $error = 'Failed to update app. Please try again.';
        }
        $stmt->close();
    }
}

// Get existing screenshots
$stmt = $conn->prepare("SELECT * FROM app_screenshots WHERE app_id = ?");
$stmt->bind_param("i", $app_id);
$stmt->execute();
$screenshots_result = $stmt->get_result();
$screenshots = [];
while ($row = $screenshots_result->fetch_assoc()) {
    $screenshots[] = $row;
}
$stmt->close();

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
            <i class="fas fa-edit text-blue-500 mr-3"></i>Edit App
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
                       value="<?php echo isset($_POST['app_name']) ? htmlspecialchars($_POST['app_name']) : htmlspecialchars($app['name']); ?>"
                       class="w-full bg-dark-bg text-gray-100 rounded-lg py-3 px-4 focus:outline-none focus:ring-2 focus:ring-blue-500 border border-gray-700">
            </div>
            
            <!-- Category -->
            <div>
                <label class="block text-sm font-medium mb-2">Category <span class="text-red-500">*</span></label>
                <select name="category_id" required 
                        class="w-full bg-dark-bg text-gray-100 rounded-lg py-3 px-4 focus:outline-none focus:ring-2 focus:ring-blue-500 border border-gray-700">
                    <?php foreach ($categories as $category): ?>
                        <option value="<?php echo $category['id']; ?>" 
                                <?php echo (isset($_POST['category_id']) ? $_POST['category_id'] == $category['id'] : $app['category_id'] == $category['id']) ? 'selected' : ''; ?>>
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
                
                <div class="mb-3">
                    <label class="block text-sm font-medium mb-2">Keywords (optional)</label>
                    <input type="text" name="keywords" placeholder="e.g., multiplayer, offline mode"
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
                          class="w-full bg-dark-bg text-gray-100 rounded-lg py-3 px-4 focus:outline-none focus:ring-2 focus:ring-blue-500 border border-gray-700"><?php echo $generated_description ? htmlspecialchars($generated_description) : (isset($_POST['description']) ? htmlspecialchars($_POST['description']) : htmlspecialchars($app['description'])); ?></textarea>
            </div>
            
            <!-- Version & Size -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-2">Version</label>
                    <input type="text" name="version" 
                           value="<?php echo isset($_POST['version']) ? htmlspecialchars($_POST['version']) : htmlspecialchars($app['version']); ?>"
                           class="w-full bg-dark-bg text-gray-100 rounded-lg py-3 px-4 focus:outline-none focus:ring-2 focus:ring-blue-500 border border-gray-700">
                </div>
                
                <div>
                    <label class="block text-sm font-medium mb-2">Size</label>
                    <input type="text" name="size" 
                           value="<?php echo isset($_POST['size']) ? htmlspecialchars($_POST['size']) : htmlspecialchars($app['size']); ?>"
                           class="w-full bg-dark-bg text-gray-100 rounded-lg py-3 px-4 focus:outline-none focus:ring-2 focus:ring-blue-500 border border-gray-700">
                </div>
            </div>
            
            <!-- Current Icon -->
            <?php if ($app['icon_url']): ?>
                <div>
                    <label class="block text-sm font-medium mb-2">Current Icon</label>
                    <img src="/appverse/assets/uploads/app_icons/<?php echo htmlspecialchars($app['icon_url']); ?>" 
                         alt="Current Icon" class="w-24 h-24 rounded-lg object-cover">
                </div>
            <?php endif; ?>
            
            <!-- New Icon -->
            <div>
                <label class="block text-sm font-medium mb-2">Upload New Icon (optional)</label>
                <input type="file" name="app_icon" accept="image/*" 
                       class="w-full bg-dark-bg text-gray-100 rounded-lg py-3 px-4 focus:outline-none focus:ring-2 focus:ring-blue-500 border border-gray-700">
            </div>
            
            <!-- Existing Screenshots -->
            <?php if (!empty($screenshots)): ?>
                <div>
                    <label class="block text-sm font-medium mb-2">Current Screenshots</label>
                    <div class="flex gap-2 overflow-x-auto pb-2">
                        <?php foreach ($screenshots as $screenshot): ?>
                            <img src="/appverse/assets/uploads/app_screenshots/<?php echo htmlspecialchars($screenshot['image_url']); ?>" 
                                 alt="Screenshot" class="h-32 rounded-lg object-cover">
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
            
            <!-- Add More Screenshots -->
            <div>
                <label class="block text-sm font-medium mb-2">Add More Screenshots (optional)</label>
                <input type="file" name="screenshots[]" accept="image/*" multiple 
                       class="w-full bg-dark-bg text-gray-100 rounded-lg py-3 px-4 focus:outline-none focus:ring-2 focus:ring-blue-500 border border-gray-700">
            </div>
            
            <!-- Submit Button -->
            <div class="flex gap-4">
                <button type="submit" name="update_app" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg transition">
                    <i class="fas fa-save mr-2"></i>Update App
                </button>
                <a href="dashboard.php" class="flex-1 bg-gray-600 hover:bg-gray-700 text-white font-semibold py-3 rounded-lg transition text-center">
                    <i class="fas fa-times mr-2"></i>Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/common/footer.php'; ?>
