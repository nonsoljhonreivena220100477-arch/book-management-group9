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
 'UPDATE books SET title = :title, author = :author, isbn = :isbn,
 category_id = :category_id, year_published = :year, quantity = :qty
 WHERE id = :id'
 );
 $stmt->execute([
 ':title' => $old['title'],
 ':author' => $old['author'],
 ':isbn' => $old['isbn'],
 ':category_id' => $old['category_id'] !== '' ? (int) $old['category_id'] : null,
 ':year' => (int) $old['year_published'],
 ':qty' => (int) $old['quantity'],
 ':id' => $id,
 ]);
 $_SESSION['flash'] = 'Book updated successfully.';
 header('Location: list.php');
 exit;
 }
}
$base = '..';
$pageTitle = 'Edit Book';
$formAction = 'edit.php?id=' . $id;
$submitLabel = 'Save Changes';
require __DIR__ . '/../includes/header.php';
?>
<h1>Edit Book</h1>
<?php require __DIR__ . '/../includes/book_form.php'; ?>
<?php require __DIR__ . '/../includes/footer.php'; ?>
