<nav class="navbar">
    <div class="container">
        <div class="nav-wrapper">
            
            <!-- Logo -->
            <div class="logo">
                <a href="<?= strpos($_SERVER['PHP_SELF'], '/pages/') !== false ? '../' : '' ?>index.php">
                    <i class="fas fa-newspaper"></i>
                    <span>Article Blog</span>
                </a>
            </div>
            
            <!-- Mobile Menu Toggle -->
            <button class="mobile-toggle" onclick="toggleMobileMenu()">
                <i class="fas fa-bars"></i>
            </button>
            
            <!-- Navigation Links -->
            <ul class="nav-links" id="navLinks">
                <li><a href="<?= strpos($_SERVER['PHP_SELF'], '/pages/') !== false ? '../' : '' ?>index.php">Home</a></li>
                
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle">Categories <i class="fas fa-chevron-down"></i></a>
                    <ul class="dropdown-menu">
                        <?php
                        $catStmt = $pdo->query("SELECT * FROM categories ORDER BY name ASC");
                        $navCategories = $catStmt->fetchAll();
                        foreach ($navCategories as $navCat):
                        ?>
                            <li>
                                <a href="<?= strpos($_SERVER['PHP_SELF'], '/pages/') !== false ? '' : 'pages/' ?>category.php?slug=<?= escape($navCat['slug']) ?>">
                                    <?= escape($navCat['name']) ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </li>
                
                <li>
                    <a href="<?= strpos($_SERVER['PHP_SELF'], '/pages/') !== false ? '../' : '' ?>admin/login.php" class="admin-link">
                        <i class="fas fa-user-shield"></i> Admin Login
                    </a>
                </li>
            </ul>
            
        </div>
    </div>
</nav>