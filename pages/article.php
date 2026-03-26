<?php
require_once '../config/database.php';

if (!isset($_GET['slug'])) {
    header('Location: ../index.php');
    exit;
}

$slug = $_GET['slug'];

$stmt = $pdo->prepare("
    SELECT a.*, c.name as category_name, c.slug as category_slug, ad.name as author_name
    FROM articles a
    LEFT JOIN categories c ON a.category_id = c.id
    LEFT JOIN admins ad ON a.author_id = ad.id
    WHERE a.slug = ? AND a.status = 'published'
");
$stmt->execute([$slug]);
$article = $stmt->fetch();

if (!$article) {
    header('Location: ../index.php');
    exit;
}

$pdo->prepare("UPDATE articles SET views = views + 1 WHERE id = ?")->execute([$article['id']]);

$stmt = $pdo->prepare("
    SELECT * FROM articles 
    WHERE category_id = ? AND id != ? AND status = 'published'
    ORDER BY created_at DESC LIMIT 3
");
$stmt->execute([$article['category_id'], $article['id']]);
$relatedArticles = $stmt->fetchAll();

$pageTitle = escape($article['title']);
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

<main class="main-content single-article">
    <div class="container">
        <article class="article-full">
            
            <header class="article-header">
                <div class="breadcrumb">
                    <a href="../index.php">Home</a> / 
                    <a href="category.php?slug=<?= escape($article['category_slug']) ?>">
                        <?= escape($article['category_name']) ?>
                    </a> / 
                    <span><?= escape($article['title']) ?></span>
                </div>
                
                <h1><?= escape($article['title']) ?></h1>
                
                <div class="article-meta-full">
                    <span><i class="fas fa-user"></i> <?= escape($article['author_name']) ?></span>
                    <span><i class="fas fa-calendar"></i> <?= formatDate($article['created_at']) ?></span>
                    <!-- <span><i class="fas fa-eye"></i> <?= $article['views'] ?> views</span> -->
                    <span><i class="fas fa-folder"></i> 
                        <a href="category.php?slug=<?= escape($article['category_slug']) ?>" style="color: #0ea5e9;">
                            <?= escape($article['category_name']) ?>
                        </a>
                    </span>
                </div>
            </header>
            
            <?php if ($article['featured_image']): ?>
                <div class="featured-image">
                    <img src="../assets/images/uploads/<?= escape($article['featured_image']) ?>" 
                         alt="<?= escape($article['title']) ?>">
                </div>
            <?php endif; ?>
            
            <div class="article-body">
                <?= $article['content'] ?>
            </div>
            
            <footer class="article-footer">
                <div class="share-buttons">
                    <span><i class="fas fa-share-alt"></i> Share:</span>
                    <button onclick="shareOnSocial('facebook')" class="btn-share">
                        <i class="fab fa-facebook"></i> Facebook
                    </button>
                    <button onclick="shareOnSocial('twitter')" class="btn-share">
                        <i class="fab fa-twitter"></i> Twitter
                    </button>
                    <button onclick="shareOnSocial('linkedin')" class="btn-share">
                        <i class="fab fa-linkedin"></i> LinkedIn
                    </button>
                </div>
            </footer>
            
        </article>
        
        <?php if (count($relatedArticles) > 0): ?>
            <section class="related-articles">
                <h2>Related Articles</h2>
                <div class="related-grid">
                    <?php foreach ($relatedArticles as $related): ?>
                        <div class="related-card">
                            <?php if ($related['featured_image']): ?>
                                <img src="../assets/images/uploads/<?= escape($related['featured_image']) ?>" 
                                     alt="<?= escape($related['title']) ?>">
                            <?php else: ?>
                                <div class="placeholder-image" style="height: 180px;">
                                    <i class="fas fa-image"></i>
                                </div>
                            <?php endif; ?>
                            <h3>
                                <a href="article.php?slug=<?= escape($related['slug']) ?>">
                                    <?= escape($related['title']) ?>
                                </a>
                            </h3>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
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
            <p>&copy; <?= date('Y') ?> NewsHub. All rights reserved. | </p>
        </div>
    </div>
</footer>

<script src="../assets/js/main.js"></script>
</body>
</html>