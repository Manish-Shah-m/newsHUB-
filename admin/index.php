<?php
session_start();
require_once '../config/database.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

// Fetch statistics
$totalArticles = $pdo->query("SELECT COUNT(*) FROM articles")->fetchColumn();
$publishedArticles = $pdo->query("SELECT COUNT(*) FROM articles WHERE status = 'published'")->fetchColumn();
$draftArticles = $pdo->query("SELECT COUNT(*) FROM articles WHERE status = 'draft'")->fetchColumn();
$totalCategories = $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
$totalViews = $pdo->query("SELECT SUM(views) FROM articles")->fetchColumn();

// Recent articles
$recentArticles = $pdo->query("
    SELECT a.*, c.name as category_name 
    FROM articles a 
    LEFT JOIN categories c ON a.category_id = c.id 
    ORDER BY a.created_at DESC 
    LIMIT 5
")->fetchAll();

$pageTitle = "Admin Dashboard";
include 'includes/admin-header.php';
?>

<div class="admin-container">
    <?php include 'includes/admin-sidebar.php'; ?>
    
    <main class="admin-main">
        <div class="admin-header">
            <h1>Dashboard</h1>
            <p>Welcome back, <?= escape($_SESSION['admin_name']) ?>!</p>
        </div>
        
        <!-- Statistics Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon" style="background: #3b82f6;">
                    <i class="fas fa-file-alt"></i>
                </div>
                <div class="stat-info">
                    <h3><?= $totalArticles ?></h3>
                    <p>Total Articles</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon" style="background: #10b981;">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-info">
                    <h3><?= $publishedArticles ?></h3>
                    <p>Published</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon" style="background: #f59e0b;">
                    <i class="fas fa-edit"></i>
                </div>
                <div class="stat-info">
                    <h3><?= $draftArticles ?></h3>
                    <p>Drafts</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon" style="background: #8b5cf6;">
                    <i class="fas fa-folder"></i>
                </div>
                <div class="stat-info">
                    <h3><?= $totalCategories ?></h3>
                    <p>Categories</p>
                </div>
            </div>
            
            <!-- <div class="stat-card">
                <div class="stat-icon" style="background: #ef4444;">
                    <i class="fas fa-eye"></i>
                </div>
                <div class="stat-info">
                    <h3><?= number_format($totalViews) ?></h3>
                    <p>Total Views</p>
                </div>
            </div> -->
        </div>
        
        <!-- Recent Articles -->
        <div class="admin-section">
            <div class="section-header">
                <h2>Recent Articles</h2>
                <a href="add-article.php" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Add New
                </a>
            </div>
            
            <div class="table-responsive">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Views</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentArticles as $article): ?>
                            <tr>
                                <td>
                                    <strong><?= escape($article['title']) ?></strong>
                                </td>
                                <td><?= escape($article['category_name']) ?></td>
                                <td><?= $article['views'] ?></td>
                                <td>
                                    <span class="badge badge-<?= $article['status'] === 'published' ? 'success' : 'warning' ?>">
                                        <?= ucfirst($article['status']) ?>
                                    </span>
                                </td>
                                <td><?= formatDate($article['created_at']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
    </main>
</div>

<?php include '../includes/footer.php'; ?>