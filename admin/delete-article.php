<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

if (!isset($_GET['id'])) {
    header('Location: manage-articles.php');
    exit;
}

$article_id = $_GET['id'];

// Fetch article to get image
$stmt = $pdo->prepare("SELECT featured_image FROM articles WHERE id = ?");
$stmt->execute([$article_id]);
$article = $stmt->fetch();

if ($article) {
    // Delete image file
    if ($article['featured_image'] && file_exists('../assets/images/uploads/' . $article['featured_image'])) {
        unlink('../assets/images/uploads/' . $article['featured_image']);
    }
    
    // Delete article
    $stmt = $pdo->prepare("DELETE FROM articles WHERE id = ?");
    $stmt->execute([$article_id]);
}

header('Location: manage-articles.php?success=deleted');
exit;
?>