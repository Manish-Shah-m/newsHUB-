<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    
    $slug = createSlug($name);
    
    // Check if slug exists
    $checkSlug = $pdo->prepare("SELECT COUNT(*) FROM categories WHERE slug = ?");
    $checkSlug->execute([$slug]);
    if ($checkSlug->fetchColumn() > 0) {
        $error = 'Category with similar name already exists';
    }
    
    if (empty($error)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO categories (name, slug, description) VALUES (?, ?, ?)");
            $stmt->execute([$name, $slug, $description]);
            
            header('Location: manage-categories.php?success=added');
            exit;
        } catch (PDOException $e) {
            $error = 'Database error: ' . $e->getMessage();
        }
    }
}

$pageTitle = "Add New Category";
include 'includes/admin-header.php';
?>

<div class="admin-container">
    <?php include 'includes/admin-sidebar.php'; ?>
    
    <main class="admin-main">
        <div class="admin-header">
            <h1><i class="fas fa-folder-plus"></i> Add New Category</h1>
            <a href="manage-categories.php" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Categories
            </a>
        </div>
        
        <?php if ($error): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i> <?= escape($error) ?>
            </div>
        <?php endif; ?>
        
        <div class="admin-section">
            <form method="POST" class="admin-form">
                
                <div class="form-row">
                    <div class="form-group full-width">
                        <label for="name">Category Name *</label>
                        <input type="text" id="name" name="name" required 
                               placeholder="e.g., Technology, Sports, Health"
                               value="<?= isset($_POST['name']) ? escape($_POST['name']) : '' ?>">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group full-width">
                        <label for="description">Description</label>
                        <textarea id="description" name="description" rows="4" 
                                  placeholder="Brief description of this category"><?= isset($_POST['description']) ? escape($_POST['description']) : '' ?></textarea>
                    </div>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Add Category
                    </button>
                    <a href="manage-categories.php" class="btn btn-secondary">Cancel</a>
                </div>
                
            </form>
        </div>
        
    </main>
</div>

<?php include '../includes/footer.php'; ?>