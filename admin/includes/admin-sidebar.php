<aside class="admin-sidebar">
    <div class="sidebar-header">
        <h2><i class="fas fa-newspaper"></i> NewsHub</h2>
        <p>Admin Panel</p>
    </div>
    
    <nav class="sidebar-nav">
        <a href="index.php" class="nav-item <?= basename($_SERVER['PHP_SELF']) === 'index.php' ? 'active' : '' ?>">
            <i class="fas fa-tachometer-alt"></i> Dashboard
        </a>
        
        <div class="nav-group">
            <span class="nav-label">Articles</span>
            <a href="manage-articles.php" class="nav-item <?= basename($_SERVER['PHP_SELF']) === 'manage-articles.php' ? 'active' : '' ?>">
                <i class="fas fa-list"></i> All Articles
            </a>
            <a href="add-article.php" class="nav-item <?= basename($_SERVER['PHP_SELF']) === 'add-article.php' || basename($_SERVER['PHP_SELF']) === 'edit-article.php' ? 'active' : '' ?>">
                <i class="fas fa-plus-circle"></i> Add New Article
            </a>
        </div>
        
        <div class="nav-group">
            <span class="nav-label">Categories</span>
            <a href="manage-categories.php" class="nav-item <?= basename($_SERVER['PHP_SELF']) === 'manage-categories.php' ? 'active' : '' ?>">
                <i class="fas fa-folder-open"></i> All Categories
            </a>
            <a href="add-category.php" class="nav-item <?= basename($_SERVER['PHP_SELF']) === 'add-category.php' || basename($_SERVER['PHP_SELF']) === 'edit-category.php' ? 'active' : '' ?>">
                <i class="fas fa-folder-plus"></i> Add Category
            </a>
        </div>
        
        <div class="nav-group">
            <span class="nav-label">Account</span>
            <a href="../index.php" class="nav-item">
                <i class="fas fa-home"></i> Back to Website
            </a>
            <a href="logout.php" class="nav-item">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
    </nav>
    
    <div class="sidebar-footer">
        <p>Logged in as:<br><strong><?= escape($_SESSION['admin_name']) ?></strong></p>
    </div>
</aside>