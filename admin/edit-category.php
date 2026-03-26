<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

if (!isset($_GET['id'])) {
    header('Location: manage-categories.php');
    exit;
}

$category_id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
$stmt->execute([$category_id]);
$category = $stmt->fetch();

if (!$category) {
    header('Location: manage-categories.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    
    $slug = createSlug($name);
    if ($slug !== $category['slug']) {
        $checkSlug = $pdo->prepare("SELECT COUNT(*) FROM categories WHERE slug = ? AND id != ?");
        $checkSlug->execute([$slug, $category_id]);
        if ($checkSlug->fetchColumn() > 0) {
            $error = 'Category with similar name already exists';
        }
    } else {
        $slug = $category['slug'];
    }
    
    if (empty($error)) {
        try {
            $stmt = $pdo->prepare("UPDATE categories SET name = ?, slug = ?, description = ? WHERE id = ?");
            $stmt->execute([$name, $slug, $description, $category_id]);
            
            header('Location: manage-categories.php?success=updated');
            exit;
        } catch (PDOException $e) {
            $error = 'Database error: ' . $e->getMessage();
        }
    }
}

$pageTitle = "Edit Category";
include 'includes/admin-header.php';
?>

<div class="admin-container">
    <?php include 'includes/admin-sidebar.php'; ?>
    
    <main class="admin-main">
        <div class="admin-header">
            <h1><i class="fas fa-edit"></i> Edit Category</h1>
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
                               value="<?= escape($category['name']) ?>">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group full-width">
                        <label for="description">Description</label>
                        <textarea id="description" name="description" rows="4"><?= escape($category['description']) ?></textarea>
                    </div>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update Category
                    </button>
                    <a href="manage-categories.php" class="btn btn-secondary">Cancel</a>
                </div>
                
            </form>
        </div>
        
    </main>
</div>

<?php include '../includes/footer.php'; ?>