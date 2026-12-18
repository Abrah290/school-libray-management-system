<?php
$pageTitle = 'Manage Books';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
$search = trim($_GET['search'] ?? '');
$category = trim($_GET['category'] ?? '');
$where = [];
$params = [];
if ($search !== '') {
    $where[] = '(title LIKE ? OR author LIKE ? OR isbn LIKE ?)';
    $params[] = "%$search%"; $params[] = "%$search%"; $params[] = "%$search%";
}
if ($category !== '') { $where[] = 'category = ?'; $params[] = $category; }
$sql = 'SELECT * FROM books';
if ($where) $sql .= ' WHERE ' . implode(' AND ', $where);
$sql .= ' ORDER BY book_id DESC';
$stmt = $pdo->prepare($sql); $stmt->execute($params); $books = $stmt->fetchAll();
$categories = $pdo->query('SELECT DISTINCT category FROM books ORDER BY category')->fetchAll();
?>
<main class="main-content"><header class="topbar"><div><h1>Manage Books</h1><p>School Library Management System</p></div><div class="profile"><div class="date"><?php echo e($today); ?></div><div class="avatar">L</div><div><strong>Librarian</strong><small>Administrator</small></div></div></header>
<?php showFlash(); ?>
<section class="toolbar"><form class="search-form" method="get"><input type="search" name="search" value="<?php echo e($search); ?>" placeholder="Search title, author or ISBN"><select name="category"><option value="">All categories</option><?php foreach ($categories as $cat): ?><option value="<?php echo e($cat['category']); ?>" <?php echo $category === $cat['category'] ? 'selected' : ''; ?>><?php echo e($cat['category']); ?></option><?php endforeach; ?></select><button class="quick-btn" type="submit">Search</button></form><a class="quick-btn" href="/books/add.php">+ Register Book</a></section>
<section class="panel full-panel"><div class="panel-head"><h2>Registered Books</h2><span><?php echo count($books); ?> records</span></div><div class="table-wrap"><table><thead><tr><th>ID</th><th>Title</th><th>Author</th><th>Category</th><th>ISBN</th><th>Year</th><th>Copies</th><th>Actions</th></tr></thead><tbody>
<?php if (!$books): ?><tr><td colspan="8" class="empty">No books found.</td></tr><?php endif; foreach ($books as $book): ?>
<tr><td>#<?php echo (int)$book['book_id']; ?></td><td><strong><?php echo e($book['title']); ?></strong></td><td><?php echo e($book['author']); ?></td><td><?php echo e($book['category']); ?></td><td><?php echo e($book['isbn']); ?></td><td><?php echo (int)$book['publication_year']; ?></td><td><span class="copies <?php echo (int)$book['available_copies'] === 0 ? 'zero' : ''; ?>"><?php echo (int)$book['available_copies']; ?> / <?php echo (int)$book['quantity']; ?></span></td><td class="actions"><a href="/books/edit.php?id=<?php echo (int)$book['book_id']; ?>">Edit</a><form method="post" action="/books/delete.php" onsubmit="return confirm('Delete this book?')"><input type="hidden" name="id" value="<?php echo (int)$book['book_id']; ?>"><button type="submit" class="link-danger">Delete</button></form></td></tr>
<?php endforeach; ?></tbody></table></div></section></main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
