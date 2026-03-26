<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

// Fetch all articles
$stmt = $pdo->query("
    SELECT a.*, c.name as category_name, ad.name as author_name
    FROM articles a
    LEFT JOIN categories c ON a.category_id = c.id
    LEFT JOIN admins ad ON a.author_id = ad.id
    ORDER BY a.created_at DESC
");
$articles = $stmt->fetchAll();

$pageTitle = "Manage Articles";
include 'includes/admin-header.php';
?>

<div class="admin-container">
    <?php include 'includes/admin-sidebar.php'; ?>
    
    <main class="admin-main">
        <div class="admin-header">
            <h1><i class="fas fa-file-alt"></i> Manage Articles</h1>
            <a href="add-article.php" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add New Article
            </a>
        </div>
        
        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                <?php
                    if ($_GET['success'] === 'added') echo 'Article added successfully!';
                    elseif ($_GET['success'] === 'updated') echo 'Article updated successfully!';
                    elseif ($_GET['success'] === 'deleted') echo 'Article deleted successfully!';
                ?>
            </div>
        <?php endif; ?>
        
        <div class="admin-section">
            <div class="table-responsive">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Author</th>
                            <!-- <th>Views</th> -->
                            <th>Status</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($articles) > 0): ?>
                            <?php foreach ($articles as $article): ?>
                                <tr>
                                    <td><?= $article['id'] ?></td>
                                    <td>
                                        <strong><?= escape($article['title']) ?></strong><br>
                                        <small class="text-muted">/<?= escape($article['slug']) ?></small>
                                    </td>
                                    <td><?= escape($article['category_name']) ?></td>
                                    <td><?= escape($article['author_name']) ?></td>
                                    <!-- <td><?= $article['views'] ?></td> -->
                                    <td>
                                        <span class="badge badge-<?= $article['status'] === 'published' ? 'success' : 'warning' ?>">
                                            <?= ucfirst($article['status']) ?>
                                        </span>
                                    </td>
                                    <td><?= formatDate($article['created_at']) ?></td>
                                    <td class="action-buttons">
                                        <a href="../pages/article.php?slug=<?= $article['slug'] ?>" 
                                           class="btn-icon btn-view" title="View Article">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="edit-article.php?id=<?= $article['id'] ?>" 
                                           class="btn-icon btn-edit" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="delete-article.php?id=<?= $article['id'] ?>" 
                                           class="btn-icon btn-delete" 
                                           onclick="return confirm('Are you sure you want to delete this article?')" 
                                           title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="text-center">No articles found. <a href="add-article.php">Add your first article</a></td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
    </main>
</div>

<?php include '../includes/footer.php'; ?>