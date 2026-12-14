<?php
// Feature: List books + Search / filter (title or author, and category)
session_start();
require __DIR__ . '/../config/db.php';
$pdo = getDB();
$search = trim($_GET['search'] ?? '');
$categoryId = $_GET['category'] ?? '';
$sql = 'SELECT b.*, c.name AS category_name
 FROM books b
 LEFT JOIN categories c ON c.id = b.category_id
 WHERE 1=1';
$params = [];
if ($search !== '') {
 $sql .= ' AND (b.title LIKE :s1 OR b.author LIKE :s2)';
 $params[':s1'] = '%' . $search . '%';
 $params[':s2'] = '%' . $search . '%';
}
if ($categoryId !== '' && ctype_digit((string) $categoryId)) {
 $sql .= ' AND b.category_id = :cat';
 $params[':cat'] = (int) $categoryId;
}
$sql .= ' ORDER BY b.title ASC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$books = $stmt->fetchAll();
$categories = $pdo->query('SELECT id, name FROM categories ORDER BY name')->fetchAll();
$base = '..';
$pageTitle = 'Books';
require __DIR__ . '/../includes/header.php';
?>
<h1>Books</h1>
<form method="get" class="filter-form">
 <input type="text" name="search" placeholder="Search title or author"
 value="<?= htmlspecialchars($search) ?>">
 <select name="category">
 <option value="">All categories</option>
 <?php foreach ($categories as $c): ?>
 <option value="<?= $c['id'] ?>" <?= ((string) $c['id'] === (string) $categoryId) ? 'selected' : '' ?>>
 <?= htmlspecialchars($c['name']) ?>
 </option>
 <?php endforeach; ?>
 </select>
 <button type="submit" class="btn">Search</button>
 <a href="list.php" class="btn btn-secondary">Reset</a>
</form>
<table>
 <thead>
 <tr>
 <th>Title</th><th>Author</th><th>ISBN</th><th>Category</th>
 <th>Year</th><th>Qty</th><th>Actions</th>
 </tr>
 </thead>
 <tbody>
 <?php if (!$books): ?>
 <tr><td colspan="7" class="empty">No books found.</td></tr>
 <?php endif; ?>
 <?php foreach ($books as $b): ?>
 <tr>
 <td><?= htmlspecialchars($b['title']) ?></td>
 <td><?= htmlspecialchars($b['author']) ?></td>
 <td><?= htmlspecialchars($b['isbn']) ?></td>
 <td><?= htmlspecialchars($b['category_name'] ?? 'Uncategorized') ?></td>
 <td><?= (int) $b['year_published'] ?></td>
 <td><?= (int) $b['quantity'] ?></td>
 <td class="actions">
 <a href="edit.php?id=<?= (int) $b['id'] ?>">Edit</a>
 <?php $confirmMsg = "Delete '" . $b['title'] . "'? This cannot be undone."; ?>
 <form method="post" action="delete.php" class="inline"
 data-confirm="<?= htmlspecialchars($confirmMsg, ENT_QUOTES) ?>">
 <input type="hidden" name="id" value="<?= (int) $b['id'] ?>">
 <button type="submit" class="link-danger">Delete</button>
 </form>
 </td>
 </tr>
 <?php endforeach; ?>
 </tbody>
</table>
<?php require __DIR__ . '/../includes/footer.php'; ?>