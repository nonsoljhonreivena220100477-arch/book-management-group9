<?php
// Shared page header. Usage: $pageTitle = 'Books'; require __DIR__ . '/header.php';
// $base is the URL path to the site root so links work from any subfolder.
$base = $base ?? '';
$pageTitle = $pageTitle ?? 'Book Management System';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($pageTitle) ?> | Book Management System</title>
    <link rel="stylesheet" href="<?= $base ?>/assets/css/style.css">
</head>
<body>
<header class="site-header">
    <div class="container">
        <a class="brand" href="<?= $base ?>/index.php">Book Management System</a>
        <nav>
            <a href="<?= $base ?>/books/list.php">Books</a>
            <a href="<?= $base ?>/books/add.php">Add Book</a>
            <a href="<?= $base ?>/categories/index.php">Categories</a>
        </nav>
    </div>
</header>
<main class="container">
<?php if (!empty($_SESSION['flash'])): ?>
    <div class="alert"><?= htmlspecialchars($_SESSION['flash']) ?></div>
    <?php unset($_SESSION['flash']); ?>
<?php endif; ?>
