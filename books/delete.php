<?php
require_once __DIR__ . '/../includes/header.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('/books/index.php');
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id) { setFlash('Invalid book ID.', 'error'); redirect('/books/index.php'); }
try {
    $check = $pdo->prepare("SELECT COUNT(*) FROM borrowings WHERE book_id=? AND status='Borrowed'");
    $check->execute([$id]);
    if ((int)$check->fetchColumn() > 0) {
        setFlash('This book cannot be deleted because it has active borrowing records.', 'error');
    } else {
        $pdo->prepare('DELETE FROM books WHERE book_id=?')->execute([$id]);
        setFlash('Book deleted successfully.');
    }
} catch (PDOException $exception) {
    setFlash('The book could not be deleted because it is linked to other records.', 'error');
}
redirect('/books/index.php');
