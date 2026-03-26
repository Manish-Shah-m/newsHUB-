<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

if (!isset($_GET['id'])) {
    header('Location: manage-categories.php');
    exit;
}

$category_id = $_GET['id'];

// Check if category has articles
$stmt = $pdo->prepare("SELECT COUNT(*) FROM articles WHERE category_id = ?");
$stmt->execute([$category_id]);
$articleCount = $stmt->fetchColumn();

if ($articleCount > 0) {
    header('Location: manage-categories.php?error=Cannot delete category with existing articles');
    exit;
}

// Delete category
$stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
$stmt->execute([$category_id]);

header('Location: manage-categories.php?success=deleted');
exit;
?>