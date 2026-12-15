<?php
session_start();
require __DIR__ . '/config/db.php';

$pdo = getDB();
$totalBooks = (int) $pdo->query('SELECT COUNT(*) FROM books')->fetchColumn();
$totalCopies = (int) $pdo->query('SELECT COALESCE(SUM(quantity),0) FROM books')->fetchColumn();
$totalCategories = (int) $pdo->query('SELECT COUNT(*) FROM categories')->fetchColumn();

$base = '';
$pageTitle = 'Home';
require __DIR__ . '/includes/header.php';
?>
<<<<<<< HEAD
<h1>Our Book Catalog</h1>
=======
<h1>Library Book Records</h1>
>>>>>>> 32839ba210f068a72774355c68dc6db26185f02b
<p>Keep a record of the library's books: add, view, search, update and delete them.</p>

<div class="stats">
    <div class="stat"><span><?= $totalBooks ?></span>Book titles</div>
    <div class="stat"><span><?= $totalCopies ?></span>Total copies</div>
    <div class="stat"><span><?= $totalCategories ?></span>Categories</div>
</div>

<p>
    <a class="btn" href="books/list.php">View all books</a>
    <a class="btn btn-secondary" href="books/add.php">Add a book</a>
</p>
<?php require __DIR__ . '/includes/footer.php'; ?>
