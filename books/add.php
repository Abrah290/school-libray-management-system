<?php
$pageTitle = 'Register Book';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
$errors = [];
$data = ['title'=>'','author'=>'','category'=>'','isbn'=>'','publication_year'=>'','quantity'=>''];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($data as $key => $_) $data[$key] = trim($_POST[$key] ?? '');
    if ($data['title'] === '' || $data['author'] === '' || $data['category'] === '' || $data['isbn'] === '') $errors[] = 'Title, author, category and ISBN are required.';
    if (!preg_match('/^\d{4}$/', $data['publication_year']) || (int)$data['publication_year'] < 1000 || (int)$data['publication_year'] > (int)date('Y')) $errors[] = 'Enter a valid publication year.';
    if (!filter_var($data['quantity'], FILTER_VALIDATE_INT) || (int)$data['quantity'] < 1) $errors[] = 'Quantity must be a whole number greater than zero.';
    if (!$errors) {
        $check = $pdo->prepare('SELECT book_id FROM books WHERE isbn = ?');
        $check->execute([$data['isbn']]);
        if ($check->fetch()) $errors[] = 'A book with this ISBN already exists.';
    }
    if (!$errors) {
        $stmt = $pdo->prepare('INSERT INTO books (title, author, category, isbn, publication_year, quantity, available_copies) VALUES (?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([$data['title'],$data['author'],$data['category'],$data['isbn'],(int)$data['publication_year'],(int)$data['quantity'],(int)$data['quantity']]);
        setFlash('Book registered successfully.');
        redirect('/books/index.php');
    }
}
?>
<main class="main-content"><header class="topbar"><div><h1>Register Book</h1><p>Add a new book to the library</p></div><div class="profile"><div class="date"><?php echo e($today); ?></div><div class="avatar">L</div><div><strong>Librarian</strong><small>Administrator</small></div></div></header>
<section class="panel form-panel"><div class="panel-head"><h2>Book Details</h2><a href="/books/index.php">Back to books</a></div><?php foreach ($errors as $error): ?><div class="alert alert-error"><?php echo e($error); ?></div><?php endforeach; ?>
<form method="post" class="form-grid">
<label>Book title<input name="title" required value="<?php echo e($data['title']); ?>"></label>
<label>Author<input name="author" required value="<?php echo e($data['author']); ?>"></label>
<label>Category<input name="category" required value="<?php echo e($data['category']); ?>" list="categories"><datalist id="categories"><option>Fiction</option><option>Science</option><option>Mathematics</option><option>Literature</option><option>History</option><option>Geography</option><option>Languages</option></datalist></label>
<label>ISBN<input name="isbn" required value="<?php echo e($data['isbn']); ?>"></label>
<label>Publication year<input type="number" name="publication_year" min="1000" max="<?php echo date('Y'); ?>" required value="<?php echo e($data['publication_year']); ?>"></label>
<label>Quantity<input type="number" name="quantity" min="1" required value="<?php echo e($data['quantity']); ?>"></label>
<div class="form-actions"><button class="quick-btn" type="submit">Save Book</button><a class="quick-btn secondary" href="/books/index.php">Cancel</a></div>
</form></section></main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
