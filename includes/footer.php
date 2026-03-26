<footer class="footer">
    <div class="container">
        <div class="footer-content">
            
            <div class="footer-section">
                <h3>About Article Blog</h3>
                <p>Your trusted source for the latest news, insights, and stories across multiple categories including technology, business, sports, entertainment, and health.</p>
            </div>
            
            <div class="footer-section">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="<?= strpos($_SERVER['PHP_SELF'], '/pages/') !== false ? '../' : '' ?>index.php">Home</a></li>
                    <li><a href="<?= strpos($_SERVER['PHP_SELF'], '/pages/') !== false ? '../' : '' ?>admin/login.php">Admin Panel</a></li>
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
                            <a href="<?= strpos($_SERVER['PHP_SELF'], '/pages/') !== false ? '' : 'pages/' ?>category.php?slug=<?= escape($fCat['slug']) ?>">
                                <?= escape($fCat['name']) ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
            
            <div class="footer-section">
                <h3>Follow Us</h3>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-linkedin"></i></a>
                </div>
            </div>
            
        </div>
        
        <div class="footer-bottom">
            <p>&copy; <?= date('Y') ?> Article Blog. All rights reserved. | Academic Project</p>
        </div>
    </div>
</footer>

<script src="<?= strpos($_SERVER['PHP_SELF'], '/admin/') !== false || strpos($_SERVER['PHP_SELF'], '/pages/') !== false ? '../' : '' ?>assets/js/main.js"></script>
</body>
</html>