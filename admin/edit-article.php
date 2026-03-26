<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

// Get article ID
if (!isset($_GET['id'])) {
    header('Location: manage-articles.php');
    exit;
}

$article_id = $_GET['id'];

// Fetch article
$stmt = $pdo->prepare("SELECT * FROM articles WHERE id = ?");
$stmt->execute([$article_id]);
$article = $stmt->fetch();

if (!$article) {
    header('Location: manage-articles.php');
    exit;
}

// Fetch categories
$categories = $pdo->query("SELECT * FROM categories ORDER BY name ASC")->fetchAll();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    $excerpt = trim($_POST['excerpt']);
    $category_id = $_POST['category_id'];
    $status = $_POST['status'];
    
    // Generate slug if title changed
    $slug = createSlug($title);
    if ($slug !== $article['slug']) {
        $checkSlug = $pdo->prepare("SELECT COUNT(*) FROM articles WHERE slug = ? AND id != ?");
        $checkSlug->execute([$slug, $article_id]);
        if ($checkSlug->fetchColumn() > 0) {
            $slug = $slug . '-' . time();
        }
    } else {
        $slug = $article['slug'];
    }
    
    // Handle image upload
    $featured_image = $article['featured_image'];
    if (isset($_FILES['featured_image']) && $_FILES['featured_image']['error'] === 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $filename = $_FILES['featured_image']['name'];
        $filetype = pathinfo($filename, PATHINFO_EXTENSION);
        
        if (in_array(strtolower($filetype), $allowed)) {
            $newFilename = uniqid() . '_' . time() . '.' . $filetype;
            $uploadPath = '../assets/images/uploads/' . $newFilename;
            
            if (move_uploaded_file($_FILES['featured_image']['tmp_name'], $uploadPath)) {
                // Delete old image
                if ($article['featured_image'] && file_exists('../assets/images/uploads/' . $article['featured_image'])) {
                    unlink('../assets/images/uploads/' . $article['featured_image']);
                }
                $featured_image = $newFilename;
            }
        }
    }
    
    try {
        $stmt = $pdo->prepare("
            UPDATE articles 
            SET title = ?, slug = ?, content = ?, excerpt = ?, featured_image = ?, category_id = ?, status = ?
            WHERE id = ?
        ");
        $stmt->execute([$title, $slug, $content, $excerpt, $featured_image, $category_id, $status, $article_id]);
        
        header('Location: manage-articles.php?success=updated');
        exit;
    } catch (PDOException $e) {
        $error = 'Database error: ' . $e->getMessage();
    }
}

$pageTitle = "Edit Article";
include 'includes/admin-header.php';
?>

<div class="admin-container">
    <?php include 'includes/admin-sidebar.php'; ?>
    
    <main class="admin-main">
        <div class="admin-header">
            <h1><i class="fas fa-edit"></i> Edit Article</h1>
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
                               value="<?= escape($article['title']) ?>">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="category_id">Category *</label>
                        <select id="category_id" name="category_id" required>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat['id'] ?>" 
                                    <?= $article['category_id'] == $cat['id'] ? 'selected' : '' ?>>
                                    <?= escape($cat['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="status">Status *</label>
                        <select id="status" name="status" required>
                            <option value="published" <?= $article['status'] === 'published' ? 'selected' : '' ?>>Published</option>
                            <option value="draft" <?= $article['status'] === 'draft' ? 'selected' : '' ?>>Draft</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group full-width">
                        <label for="excerpt">Excerpt</label>
                        <textarea id="excerpt" name="excerpt" rows="3"><?= escape($article['excerpt']) ?></textarea>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group full-width">
                        <label for="content">Article Content *</label>
                        <textarea id="content" name="content" rows="15" required><?= escape($article['content']) ?></textarea>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group full-width">
                        <label for="featured_image">Featured Image</label>
                        <?php if ($article['featured_image']): ?>
                            <div class="current-image">
                                <img src="../assets/images/uploads/<?= escape($article['featured_image']) ?>" 
                                     alt="Current image" style="max-width: 200px; margin-bottom: 10px;">
                                <p><small>Current image (upload new to replace)</small></p>
                            </div>
                        <?php endif; ?>
                        <input type="file" id="featured_image" name="featured_image" accept="image/*">
                    </div>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update Article
                    </button>
                    <a href="manage-articles.php" class="btn btn-secondary">Cancel</a>
                </div>
                
            </form>
        </div>
        
    </main>
</div>

<?php include '../includes/footer.php'; ?>