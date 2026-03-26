<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

// Fetch categories for dropdown
$categories = $pdo->query("SELECT * FROM categories ORDER BY name ASC")->fetchAll();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    $excerpt = trim($_POST['excerpt']);
    $category_id = $_POST['category_id'];
    $status = $_POST['status'];
    $author_id = $_SESSION['admin_id'];
    
    // Generate slug
    $slug = createSlug($title);
    
    // Check if slug exists
    $checkSlug = $pdo->prepare("SELECT COUNT(*) FROM articles WHERE slug = ?");
    $checkSlug->execute([$slug]);
    if ($checkSlug->fetchColumn() > 0) {
        $slug = $slug . '-' . time();
    }
    
    // Handle image upload
    $featured_image = '';
    if (isset($_FILES['featured_image']) && $_FILES['featured_image']['error'] === 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $filename = $_FILES['featured_image']['name'];
        $filetype = pathinfo($filename, PATHINFO_EXTENSION);
        
        if (in_array(strtolower($filetype), $allowed)) {
            $newFilename = uniqid() . '_' . time() . '.' . $filetype;
            $uploadPath = '../assets/images/uploads/' . $newFilename;
            
            if (move_uploaded_file($_FILES['featured_image']['tmp_name'], $uploadPath)) {
                $featured_image = $newFilename;
            } else {
                $error = 'Failed to upload image';
            }
        } else {
            $error = 'Invalid file type. Allowed: JPG, PNG, GIF, WEBP';
        }
    }
    
    if (empty($error)) {
        try {
            $stmt = $pdo->prepare("
                INSERT INTO articles (title, slug, content, excerpt, featured_image, category_id, author_id, status)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([$title, $slug, $content, $excerpt, $featured_image, $category_id, $author_id, $status]);
            
            header('Location: manage-articles.php?success=added');
            exit;
        } catch (PDOException $e) {
            $error = 'Database error: ' . $e->getMessage();
        }
    }
}

$pageTitle = "Add New Article";
include 'includes/admin-header.php';
?>

<div class="admin-container">
    <?php include 'includes/admin-sidebar.php'; ?>
    
    <main class="admin-main">
        <div class="admin-header">
            <h1><i class="fas fa-plus-circle"></i> Add New Article</h1>
            <a href="manage-articles.php" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Articles
            </a>
        </div>
        
        <?php if ($error): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i> <?= escape($error) ?>
            </div>
        <?php endif; ?>
        
        <div class="admin-section">
            <form method="POST" enctype="multipart/form-data" class="admin-form">
                
                <div class="form-row">
                    <div class="form-group full-width">
                        <label for="title">Article Title *</label>
                        <input type="text" id="title" name="title" required 
                               placeholder="Enter article title"
                               value="<?= isset($_POST['title']) ? escape($_POST['title']) : '' ?>">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="category_id">Category *</label>
                        <select id="category_id" name="category_id" required>
                            <option value="">Select Category</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat['id'] ?>" 
                                    <?= (isset($_POST['category_id']) && $_POST['category_id'] == $cat['id']) ? 'selected' : '' ?>>
                                    <?= escape($cat['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="status">Status *</label>
                        <select id="status" name="status" required>
                            <option value="published" <?= (isset($_POST['status']) && $_POST['status'] === 'published') ? 'selected' : '' ?>>Published</option>
                            <option value="draft" <?= (isset($_POST['status']) && $_POST['status'] === 'draft') ? 'selected' : '' ?>>Draft</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group full-width">
                        <label for="excerpt">Excerpt (Optional)</label>
                        <textarea id="excerpt" name="excerpt" rows="3" 
                                  placeholder="Short summary of the article (150-200 characters recommended)"><?= isset($_POST['excerpt']) ? escape($_POST['excerpt']) : '' ?></textarea>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group full-width">
                        <label for="content">Article Content *</label>
                        <textarea id="content" name="content" rows="15" required 
                                  placeholder="Write your article content here. You can use HTML tags for formatting."><?= isset($_POST['content']) ? escape($_POST['content']) : '' ?></textarea>
                        <small class="form-help">You can use HTML tags like &lt;p&gt;, &lt;h2&gt;, &lt;strong&gt;, &lt;ul&gt;, &lt;ol&gt;, etc.</small>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group full-width">
                        <label for="featured_image">Featured Image</label>
                        <input type="file" id="featured_image" name="featured_image" accept="image/*">
                        <small class="form-help">Supported formats: JPG, PNG, GIF, WEBP (Max 5MB)</small>
                    </div>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Publish Article
                    </button>
                    <a href="manage-articles.php" class="btn btn-secondary">Cancel</a>
                </div>
                
            </form>
        </div>
        
    </main>
</div>

<?php include '../includes/footer.php'; ?>