<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

// Fetch all categories with article count
$stmt = $pdo->query("
    SELECT c.*, COUNT(a.id) as article_count
    FROM categories c
    LEFT JOIN articles a ON c.id = a.category_id
    GROUP BY c.id
    ORDER BY c.name ASC
");
$categories = $stmt->fetchAll();

$pageTitle = "Manage Categories";
include 'includes/admin-header.php';
?>

<div class="admin-container">
    <?php include 'includes/admin-sidebar.php'; ?>
    
    <main class="admin-main">
        <div class="admin-header">
            <h1><i class="fas fa-folder-open"></i> Manage Categories</h1>
            <a href="add-category.php" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add New Category
            </a>
        </div>
        
        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                <?php
                    if ($_GET['success'] === 'added') echo 'Category added successfully!';
                    elseif ($_GET['success'] === 'updated') echo 'Category updated successfully!';
                    elseif ($_GET['success'] === 'deleted') echo 'Category deleted successfully!';
                ?>
            </div>
        <?php endif; ?>
        
        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i>
                <?= escape($_GET['error']) ?>
            </div>
        <?php endif; ?>
        
        <div class="admin-section">
            <div class="table-responsive">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Slug</th>
                            <th>Description</th>
                            <th>Articles</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($categories) > 0): ?>
                            <?php foreach ($categories as $category): ?>
                                <tr>
                                    <td><?= $category['id'] ?></td>
                                    <td><strong><?= escape($category['name']) ?></strong></td>
                                    <td><?= escape($category['slug']) ?></td>
                                    <td><?= escape(truncate($category['description'], 50)) ?></td>
                                    <td><?= $category['article_count'] ?></td>
                                    <td><?= formatDate($category['created_at']) ?></td>
                                    <td class="action-buttons">
                                        <a href="../pages/category.php?slug=<?= $category['slug'] ?>" 
                                           class="btn-icon btn-view" title="View Category">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="edit-category.php?id=<?= $category['id'] ?>" 
                                           class="btn-icon btn-edit" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="delete-category.php?id=<?= $category['id'] ?>" 
                                           class="btn-icon btn-delete" 
                                           onclick="return confirm('Are you sure? This will delete all articles in this category!')" 
                                           title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center">No categories found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
    </main>
</div>

<?php include '../includes/footer.php'; ?>