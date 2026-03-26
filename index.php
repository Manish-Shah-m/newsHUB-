<?php
require_once 'config/database.php';

// Featured Article (Latest Published)
$featuredStmt = $pdo->query("
    SELECT a.*, c.name as category_name, c.slug as category_slug, ad.name as author_name
    FROM articles a
    LEFT JOIN categories c ON a.category_id = c.id
    LEFT JOIN admins ad ON a.author_id = ad.id
    WHERE a.status = 'published'
    ORDER BY a.id DESC
    LIMIT 1
");
$featuredArticle = $featuredStmt->fetch();

// Latest Articles (including all published articles - NO OFFSET)
$latestStmt = $pdo->query("
    SELECT a.*, c.name as category_name, c.slug as category_slug, ad.name as author_name
    FROM articles a
    LEFT JOIN categories c ON a.category_id = c.id
    LEFT JOIN admins ad ON a.author_id = ad.id
    WHERE a.status = 'published'
    ORDER BY a.id DESC
    LIMIT 9
");
$latestArticles = $latestStmt->fetchAll();

// Categories with article count
$categoriesStmt = $pdo->query("
    SELECT c.*, COUNT(a.id) as article_count
    FROM categories c
    LEFT JOIN articles a ON c.id = a.category_id AND a.status = 'published'
    GROUP BY c.id
    ORDER BY c.id DESC
");
$categories = $categoriesStmt->fetchAll();

// Statistics
$totalArticles = $pdo->query("SELECT COUNT(*) FROM articles WHERE status = 'published'")->fetchColumn();
$totalCategories = $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
$totalViews = $pdo->query("SELECT SUM(views) FROM articles")->fetchColumn();

$pageTitle = "Home - Latest News & Articles";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&family=Playfair+Display:wght@700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<nav class="navbar">
    <div class="container">
        <div class="nav-wrapper">
            <div class="logo">
                <a href="index.php">
                    <i class="fas fa-newspaper"></i>
                    <span>NewsHub</span>
                </a>
            </div>
            
            <div class="search-bar-nav">
                <form action="pages/search.php" method="GET" class="search-form-nav">
                    <input type="text" name="q" placeholder="Search articles..." required>
                    <button type="submit"><i class="fas fa-search"></i></button>
                </form>
            </div>
            
            <button class="mobile-toggle" onclick="toggleMobileMenu()">
                <i class="fas fa-bars"></i>
            </button>
            
            <ul class="nav-links" id="navLinks">
                <li><a href="index.php" class="active">Home</a></li>
                
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle">Categories <i class="fas fa-chevron-down"></i></a>
                    <ul class="dropdown-menu">
                        <?php foreach ($categories as $navCat): ?>
                            <li>
                                <a href="pages/category.php?slug=<?= escape($navCat['slug']) ?>">
                                    <?= escape($navCat['name']) ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </li>
                
                <li>
                    <a href="admin/login.php" class="admin-link">
                        <i class="fas fa-user-shield"></i> Admin
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Simplified Hero Section -->
<section class="hero-simple">
    <div class="container">
        <div class="hero-content-simple">
            <div class="hero-text-simple">
                <h1>Discover Stories That Matter</h1>
                <p>Read the latest news, insights, and articles from trusted sources</p>
                
                <div class="hero-search-simple">
                    <form action="pages/search.php" method="GET">
                        <div class="search-input-wrapper">
                            <i class="fas fa-search"></i>
                            <input type="text" name="q" placeholder="Search for articles..." required>
                            <button type="submit">Search</button>
                        </div>
                    </form>
                </div>
                
                <div class="hero-stats-simple">
                    <div class="stat-box">
                        <strong><?= $totalArticles ?></strong>
                        <span>Articles</span>
                    </div>
                    <div class="stat-box">
                        <strong><?= $totalCategories ?></strong>
                        <span>Categories</span>
                    </div>
                    <div class="stat-box">
                        <strong><?= number_format($totalViews) ?></strong>
                        <span>Readers</span>
                    </div>
                </div>
            </div>
            
            <?php if ($featuredArticle): ?>
            <div class="hero-featured-simple">
                <div class="featured-badge-top">Latest Article</div>
                <a href="pages/article.php?slug=<?= escape($featuredArticle['slug']) ?>" class="featured-article-card">
                    <div class="featured-img">
                        <?php if ($featuredArticle['featured_image']): ?>
                            <img src="assets/images/uploads/<?= escape($featuredArticle['featured_image']) ?>" 
                                 alt="<?= escape($featuredArticle['title']) ?>">
                        <?php else: ?>
                            <div class="featured-placeholder">
                                <i class="fas fa-image"></i>
                            </div>
                        <?php endif; ?>
                        <span class="featured-category-badge"><?= escape($featuredArticle['category_name']) ?></span>
                    </div>
                    <div class="featured-details">
                        <h3><?= escape($featuredArticle['title']) ?></h3>
                        <p><?= escape(truncate(strip_tags($featuredArticle['excerpt'] ?? $featuredArticle['content']), 100)) ?></p>
                        <div class="featured-meta">
                            <span><i class="fas fa-user"></i> <?= escape($featuredArticle['author_name']) ?></span>
                            <span><i class="fas fa-calendar"></i> <?= formatDate($featuredArticle['created_at']) ?></span>
                        </div>
                    </div>
                </a>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Simplified Categories Section -->
<section class="categories-simple">
    <div class="container">
        <div class="section-title-simple">
            <h2>Browse Categories</h2>
            <p>Explore articles by topic</p>
        </div>
        
        <div class="categories-grid-simple">
            <?php 
            $categoryColors = [
                '#3b82f6', // Blue
                '#ef4444', // Red
                '#10b981', // Green
                '#f59e0b', // Orange
                '#8b5cf6', // Purple
                '#ec4899', // Pink
            ];
            
            foreach ($categories as $index => $cat): 
                $color = $categoryColors[$index % count($categoryColors)];
            ?>
                <a href="pages/category.php?slug=<?= escape($cat['slug']) ?>" class="category-item-simple" style="--cat-color: <?= $color ?>;">
                    <div class="category-content-simple">
                        <h3><?= escape($cat['name']) ?></h3>
                        <p><?= $cat['article_count'] ?> Article<?= $cat['article_count'] != 1 ? 's' : '' ?></p>
                    </div>
                    <div class="category-arrow">
                        <i class="fas fa-arrow-right"></i>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Latest Articles -->
<section class="latest-articles">
    <div class="container">
        <div class="section-title-simple">
            <h2>Latest Articles</h2>
            <p>Fresh content just published</p>
        </div>
        
        <?php if (count($latestArticles) > 0): ?>
            <div class="articles-grid">
                <?php foreach ($latestArticles as $article): ?>
                    <article class="article-card">
                        <div class="article-image">
                            <?php if ($article['featured_image']): ?>
                                <img src="assets/images/uploads/<?= escape($article['featured_image']) ?>" 
                                     alt="<?= escape($article['title']) ?>">
                            <?php else: ?>
                                <div class="placeholder-image">
                                    <i class="fas fa-image"></i>
                                </div>
                            <?php endif; ?>
                            <span class="category-badge">
                                <?= escape($article['category_name']) ?>
                            </span>
                            <!-- <div class="article-overlay">
                                <a href="pages/article.php?slug=<?= escape($article['slug']) ?>" class="read-article-btn">
                                    Read Article <i class="fas fa-arrow-right"></i>
                                </a>
                            </div> -->
                        </div>
                        
                        <div class="article-content">
                            <h3 class="article-title">
                                <a href="pages/article.php?slug=<?= escape($article['slug']) ?>">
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
                            
                            <a href="pages/article.php?slug=<?= escape($article['slug']) ?>" class="read-more">
                                Read More <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="no-articles-message">
                <i class="fas fa-inbox"></i>
                <p>No articles available at the moment. Check back soon!</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Newsletter Section -->
<section class="newsletter-section">
    <div class="container">
        <div class="newsletter-box">
            <div class="newsletter-icon">
                <i class="fas fa-envelope"></i>
            </div>
            <h2>Stay Updated</h2>
            <p>Subscribe to our newsletter and never miss our latest articles</p>
            <form class="newsletter-form" onsubmit="return subscribeNewsletter(event)">
                <input type="email" placeholder="Enter your email address" required>
                <button type="submit">Subscribe</button>
            </form>
        </div>
    </div>
</section>

<footer class="footer">
    <div class="container">
        <div class="footer-content">
            
            <div class="footer-section">
                <h3><i class="fas fa-newspaper"></i> NewsHub</h3>
                <p>Your trusted source for quality articles and news across multiple categories including technology, business, sports, entertainment, and health.</p>
            </div>
            
            <div class="footer-section">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="pages/search.php">Search</a></li>
                    <li><a href="admin/login.php">Admin Panel</a></li>
                </ul>
            </div>
            
            <div class="footer-section">
                <h3>Categories</h3>
                <ul>
                    <?php foreach (array_slice($categories, 0, 5) as $fCat): ?>
                        <li>
                            <a href="pages/category.php?slug=<?= escape($fCat['slug']) ?>">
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
            <p>&copy; <?= date('Y') ?> NewsHub. All rights reserved. | </p>
        </div>
    </div>
</footer>

<script src="assets/js/main.js"></script>
</body>
</html>