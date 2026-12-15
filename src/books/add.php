<?php
// Feature: Add book
session_start();
require __DIR__ . '/../config/db.php';
$pdo = getDB();
$categories = $pdo->query('SELECT id, name FROM categories ORDER BY name')->fetchAll();
$errors = [];
$old = [
 'title' => '', 'author' => '', 'isbn' => '',
 'category_id' => '', 'year_published' => '', 'quantity' => '1',
];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
 foreach ($old as $key => $_) {
 $old[$key] = trim($_POST[$key] ?? '');
 }
 if ($old['title'] === '') $errors[] = 'Title is required.';
 if ($old['author'] === '') $errors[] = 'Author is required.';
 if ($old['isbn'] === '') $errors[] = 'ISBN is required.';
 $year = $old['year_published'];
 if (!ctype_digit($year) || (int) $year < 1000 || (int) $year > (int) date('Y')) {
 $errors[] = 'Year published must be a valid year.';
 }
 if (!ctype_digit($old['quantity'])) $errors[] = 'Quantity must be 0 or more.';
 if (!$errors) {
 $stmt = $pdo->prepare(
 'INSERT INTO books (title, author, isbn, category_id, year_published, quantity)
 VALUES (:title, :author, :isbn, :category_id, :year, :qty)'
 );
 $stmt->execute([
 ':title' => $old['title'],
 ':author' => $old['author'],
 ':isbn' => $old['isbn'],
 ':category_id' => $old['category_id'] !== '' ? (int) $old['category_id'] : null,
 ':year' => (int) $old['year_published'],
 ':qty' => (int) $old['quantity'],
 ]);
 $_SESSION['flash'] = 'Book added successfully.';
 header('Location: list.php');
 exit;
 }
}
$base = '..';
$pageTitle = 'Add Book';
$formAction = 'add.php';
$submitLabel = 'Add Book';
require __DIR__ . '/../includes/header.php';
?>
<h1>Add Book</h1>
<?php require __DIR__ . '/../includes/book_form.php'; ?>
<?php require __DIR__ . '/../includes/footer.php'; ?>
