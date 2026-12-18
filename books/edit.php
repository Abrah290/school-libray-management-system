<?php
$pageTitle = 'Edit Book';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$stmt = $pdo->prepare('SELECT * FROM books WHERE book_id = ?'); $stmt->execute([$id]); $data = $stmt->fetch();
if (!$data) { http_response_code(404); echo '<main class="main-content"><section class="panel"><h1>Book not found</h1></section></main>'; require_once __DIR__ . '/../includes/footer.php'; exit; }
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (['title','author','category','isbn','publication_year','quantity'] as $key) $data[$key] = trim($_POST[$key] ?? '');
    if ($data['title'] === '' || $data['author'] === '' || $data['category'] === '' || $data['isbn'] === '') $errors[] = 'All text fields are required.';
    if (!filter_var($data['quantity'], FILTER_VALIDATE_INT) || (int)$data['quantity'] < 0) $errors[] = 'Quantity must not be negative.';
    $borrowed = (int)$data['quantity'] - (int)$data['available_copies'];
    if ((int)$data['quantity'] < $borrowed) $errors[] = 'Quantity cannot be less than the number of currently borrowed copies.';
    if (!$errors) {
        $check = $pdo->prepare('SELECT book_id FROM books WHERE isbn = ? AND book_id <> ?');
        $check->execute([$data['isbn'], $id]);
        if ($check->fetch()) $errors[] = 'A different book already uses this ISBN.';
    }
    if (!$errors) {
        $available = (int)$data['quantity'] - $borrowed;
        $update = $pdo->prepare('UPDATE books SET title=?, author=?, category=?, isbn=?, publication_year=?, quantity=?, available_copies=? WHERE book_id=?');
        $update->execute([$data['title'],$data['author'],$data['category'],$data['isbn'],(int)$data['publication_year'],(int)$data['quantity'],$available,$id]);
        setFlash('Book information updated.');
        redirect('/books/index.php');
    }
}
?>
<main class="main-content"><header class="topbar"><div><h1>Edit Book</h1><p>Update book information</p></div><div class="profile"><div class="date"><?php echo e($today); ?></div><div class="avatar">L</div><div><strong>Librarian</strong><small>Administrator</small></div></div></header>
<section class="panel form-panel"><div class="panel-head"><h2>Book Details</h2><a href="/books/index.php">Back to books</a></div><?php foreach ($errors as $error): ?><div class="alert alert-error"><?php echo e($error); ?></div><?php endforeach; ?>
<form method="post" class="form-grid"><label>Book title<input name="title" required value="<?php echo e($data['title']); ?>"></label><label>Author<input name="author" required value="<?php echo e($data['author']); ?>"></label><label>Category<input name="category" required value="<?php echo e($data['category']); ?>"></label><label>ISBN<input name="isbn" required value="<?php echo e($data['isbn']); ?>"></label><label>Publication year<input type="number" name="publication_year" required value="<?php echo e((string)$data['publication_year']); ?>"></label><label>Quantity<input type="number" name="quantity" min="0" required value="<?php echo e((string)$data['quantity']); ?>"></label><div class="form-actions"><button class="quick-btn" type="submit">Update Book</button><a class="quick-btn secondary" href="/books/index.php">Cancel</a></div></form></section></main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
