<?php
// Feature: Categories (add / list)
session_start();
require __DIR__ . '/../config/db.php';
$pdo = getDB();

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    if ($name === '') {
        $errors[] = 'Category name is required.';
    } elseif (mb_strlen($name) > 100) {
        $errors[] = 'Category name is too long (max 100 characters).';
    } else {
        $check = $pdo->prepare('SELECT COUNT(*) FROM categories WHERE name = :name');
        $check->execute([':name' => $name]);
        if ($check->fetchColumn() > 0) {
            $errors[] = 'That category already exists.';
        } else {
            $stmt = $pdo->prepare('INSERT INTO categories (name) VALUES (:name)');
            $stmt->execute([':name' => $name]);
            $_SESSION['flash'] = 'Category added.';
            header('Location: index.php');
            exit;
        }
    }
}

$categories = $pdo->query(
    'SELECT c.id, c.name, COUNT(b.id) AS book_count
     FROM categories c LEFT JOIN books b ON b.category_id = c.id
     GROUP BY c.id, c.name ORDER BY c.name'
)->fetchAll();

$base = '..';
$pageTitle = 'Categories';
require __DIR__ . '/../includes/header.php';
?>

<h1>Categories</h1>

<?php if ($errors): ?>
    <div class="alert alert-error"><ul>
        <?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?>
    </ul></div>
<?php endif; ?>

<form method="post" class="filter-form">
    <input type="text" name="name" placeholder="New category name" required maxlength="100">
    <button type="submit" class="btn">Add category</button>
</form>

<table>
    <thead><tr><th>#</th><th>Name</th><th>Books</th></tr></thead>
    <tbody>
    <?php if (!$categories): ?>
        <tr><td colspan="3" class="empty">No categories yet.</td></tr>
    <?php endif; ?>
    <?php foreach ($categories as $c): ?>
        <tr>
            <td><?= (int) $c['id'] ?></td>
            <td><?= htmlspecialchars($c['name']) ?></td>
            <td><?= (int) $c['book_count'] ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<?php require __DIR__ . '/../includes/footer.php'; ?>