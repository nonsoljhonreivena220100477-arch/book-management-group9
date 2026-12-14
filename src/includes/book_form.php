<?php
// Shared form used by add.php and edit.php.
// Expects: $old (values), $errors, $categories, $formAction, $submitLabel
?>
<?php if (!empty($errors)): ?>
 <div class="alert alert-error">
 <ul>
 <?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?>
 </ul>
 </div>
<?php endif; ?>
<form method="post" action="<?= htmlspecialchars($formAction) ?>" class="book-form">
 <label>Title
 <input type="text" name="title" required maxlength="255" value="<?= htmlspecialchars($old['title']) ?>">
 </label>
 <label>Author
 <input type="text" name="author" required maxlength="255" value="<?= htmlspecialchars($old['author']) ?>">
 </label>
 <label>ISBN
 <input type="text" name="isbn" required maxlength="20" value="<?= htmlspecialchars($old['isbn']) ?>">
 </label>
 <label>Category
 <select name="category_id">
 <option value="">-- None --</option>
 <?php foreach ($categories as $c): ?>
 <?php $isSelected = ((string) $c['id'] === (string) $old['category_id']); ?>
 <option value="<?= $c['id'] ?>" <?= $isSelected ? 'selected' : '' ?>>
 <?= htmlspecialchars($c['name']) ?>
 </option>
 <?php endforeach; ?>
 </select>
 </label>
 <label>Year published
 <input type="number" name="year_published" required min="1000" max="<?= date('Y') ?>"
 value="<?= htmlspecialchars($old['year_published']) ?>">
 </label>
 <label>Quantity
 <input type="number" name="quantity" required min="0" value="<?= htmlspecialchars($old['quantity']) ?>">
 </label>
 <div>
 <button type="submit" class="btn"><?= htmlspecialchars($submitLabel) ?></button>
 <a href="list.php" class="btn btn-secondary">Cancel</a>
 </div>
</form>
