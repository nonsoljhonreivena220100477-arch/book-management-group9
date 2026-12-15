<?php
// Feature: Delete book (POST only; the confirmation prompt is in assets/js/app.js)
session_start();
require __DIR__ . '/../config/db.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ctype_digit((string) ($_POST['id'] ?? ''))) {
 $stmt = getDB()->prepare('DELETE FROM books WHERE id = :id');
 $stmt->execute([':id' => (int) $_POST['id']]);
 $_SESSION['flash'] = 'Book deleted.';
}
header('Location: list.php');
exit;
