<?php
require_once '../config/database.php';

$searchQuery = isset($_GET['q']) ? trim($_GET['q']) : '';
$articles = [];

if (!empty($searchQuery)) {
    $stmt = $pdo->prepare("
        SELECT a.*, c.name as category_name, c.slug as category_slug, ad.name as author_name
        FROM articles a
        LEFT JOIN categories c ON a.category_id = c.id
        LEFT JOIN admins ad ON a.author_id = ad.id
        WHERE a.status = 'published' 
        AND (a.title LIKE ? OR a.content LIKE ? OR a.excerpt LIKE ?)
        ORDER BY a.created_at DESC
    ");
    $searchTerm = "%{$searchQuery}%";
    $stmt->execute([$searchTerm, $searchTerm, $searchTerm]);
    $articles = $stmt->fetchAll();
}

$pageTitle = "Search Results for: " . htmlspecialchars($searchQuery);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&family=Playfair+Display:wght@700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<nav class="navbar">
    <div class="container">
        <div class="nav-wrapper">
            <div class="logo">
                <a href="../index.php">
                    <i class="fas fa-newspaper"></i>
                    <span>NewsHub</span>
                </a>
            </div>
            
            <div class="search-bar-nav">
                <form action="search.php" method="GET" class="search-form-nav">
                    <input type="text" name="q" placeholder="Search articles..." 
                           value="<?= htmlspecialchars($searchQuery) ?>" required>
                    <button type="submit"><i class="fas fa-search"></i></button>
                </form>
            </div>
            
            <button class="mobile-toggle" onclick="toggleMobileMenu()">
                <i class="fas fa-bars"></i>
            </button>
            
            <ul class="nav-links" id="navLinks">
                <li><a href="../index.php">Home</a></li>
                
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle">Categories <i class="fas fa-chevron-down"></i></a>
                    <ul class="dropdown-menu">
                        <?php
                        $catStmt = $pdo->query("SELECT * FROM categories ORDER BY name ASC");
                        $navCategories = $catStmt->fetchAll();
                        foreach ($navCategories as $navCat):
                        ?>
                            <li>
                                <a href="category.php?slug=<?= escape($navCat['slug']) ?>">
                                    <?= escape($navCat['name']) ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </li>
                
                <li>
                    <a href="../admin/login.php" class="admin-link">
                        <i class="fas fa-user-shield"></i> Admin
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<main class="main-content search-page">
    <div class="container">
        
        <div class="search-header">
            <h1><i class="fas fa-search"></i> Search Results</h1>
            <p>Showing results for: <strong>"<?= htmlspecialchars($searchQuery) ?>"</strong></p>
            <p class="search-count"><?= count($articles) ?> article<?= count($articles) != 1 ? 's' : '' ?> found</p>
        </div>
        
        <?php if (!empty($searchQuery)): ?>
            <?php if (count($articles) > 0): ?>
                <div class="articles-grid">
                    <?php foreach ($articles as $article): ?>
                        <article class="article-card">
                            <div class="article-image">
                                <?php if ($article['featured_image']): ?>
                                    <img src="../assets/images/uploads/<?= escape($article['featured_image']) ?>" 
                                         alt="<?= escape($article['title']) ?>">
                                <?php else: ?>
                                    <div class="placeholder-image">
                                        <i class="fas fa-image"></i>
                                    </div>
                                <?php endif; ?>
                                <span class="category-badge">
                                    <?= escape($article['category_name']) ?>
                                </span>
                                <div class="article-overlay">
                                    <a href="article.php?slug=<?= escape($article['slug']) ?>" class="read-article-btn">
                                        Read Article <i class="fas fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                            
                            <div class="article-content">
                                <h3 class="article-title">
                                    <a href="article.php?slug=<?= escape($article['slug']) ?>">
                                        <?= escape($article['title']) ?>
                                    </a>
                                </h3>
                                
                                <div class="article-meta">
                                    <span><i class="fas fa-user"></i> <?= escape($article['author_name']) ?></span>
                                    <span><i class="fas fa-calendar"></i> <?= formatDate($article['created_at']) ?></span>
                                    <span><i class="fas fa-eye"></i> <?= $article['views'] ?></span>
                                </div>
                                
                                <p class="article-excerpt">
                                    <?= escape(truncate(strip_tags($article['excerpt'] ?? $article['content']), 120)) ?>
                                </p>
                                
                                <a href="article.php?slug=<?= escape($article['slug']) ?>" class="read-more">
                                    Read More <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="no-results">
                    <i class="fas fa-search"></i>
                    <h3>No Results Found</h3>
                    <p>We couldn't find any articles matching "<strong><?= htmlspecialchars($searchQuery) ?></strong>"</p>
                    <p>Try different keywords or browse our <a href="../index.php">latest articles</a></p>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <div class="no-results">
                <i class="fas fa-keyboard"></i>
                <h3>Enter Search Query</h3>
                <p>Please enter a search term to find articles</p>
            </div>
        <?php endif; ?>
        
    </div>
</main>

<footer class="footer">
    <div class="container">
        <div class="footer-content">
            <div class="footer-section">
                <h3><i class="fas fa-newspaper"></i> NewsHub</h3>
                <p>Your trusted source for quality articles and news across multiple categories.</p>
            </div>
            
            <div class="footer-section">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="../index.php">Home</a></li>
                    <li><a href="../admin/login.php">Admin Panel</a></li>
                </ul>
            </div>
            
            <div class="footer-section">
                <h3>Categories</h3>
                <ul>
                    <?php
                    $footerCats = $pdo->query("SELECT * FROM categories LIMIT 5")->fetchAll();
                    foreach ($footerCats as $fCat):
                    ?>
                        <li>
                            <a href="category.php?slug=<?= escape($fCat['slug']) ?>">
                                <?= escape($fCat['name']) ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
            
            <div class="footer-section">
                <h3>Connect</h3>
                <div class="social-links">
                    <a href="#" title="Facebook"><i class="fab fa-facebook"></i></a>
                    <a href="#" title="Twitter"><i class="fab fa-twitter"></i></a>
                    <a href="#" title="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="#" title="LinkedIn"><i class="fab fa-linkedin"></i></a>
                </div>
            </div>
        </div>
        
        <div class="footer-bottom">
            <p>&copy; <?= date('Y') ?> NewsHub. All rights reserved. | Developed with ❤️</p>
        </div>
    </div>
</footer>

<script src="../assets/js/main.js"></script>
</body>
</html>