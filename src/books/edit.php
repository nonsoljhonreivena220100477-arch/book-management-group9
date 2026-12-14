<?php
// Feature: Edit book
session_start();
require __DIR__ . '/../config/db.php';
$pdo = getDB();
$id = $_GET['id'] ?? ($_POST['id'] ?? '');
if (!ctype_digit((string) $id)) {
 header('Location: list.php');
 exit;
}
$id = (int) $id;
$stmt = $pdo->prepare('SELECT * FROM books WHERE id = :id');
$stmt->execute([':id' => $id]);
$book = $stmt->fetch();
if (!$book) {
 $_SESSION['flash'] = 'Book not found.';
 header('Location: list.php');
 exit;
}
$categories = $pdo->query('SELECT id, name FROM categories ORDER BY name')->fetchAll();
$errors = [];
$old = [
 'title' => $book['title'], 'author' => $book['author'], 'isbn' => $book['isbn'],
 'category_id' => (string) ($book['category_id'] ?? ''),
 'year_published' => (string) $book['year_published'], 'quantity' => (string) $book['quantity'],
];
$base = '..';
$pageTitle = 'Edit Book';
$formAction = 'edit.php?id=' . $id;
$submitLabel = 'Save Changes';
require __DIR__ . '/../includes/header.php';
?>
<h1>Edit Book</h1>
<?php require __DIR__ . '/../includes/book_form.php'; ?>
<?php require __DIR__ . '/../includes/footer.php'; ?>