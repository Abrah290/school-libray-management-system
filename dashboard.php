<?php
$pageTitle = 'Dashboard';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';

$stats = [
    'books' => (int)$pdo->query('SELECT COUNT(*) FROM books')->fetchColumn(),
    'students' => (int)$pdo->query('SELECT COUNT(*) FROM students')->fetchColumn(),
    'available' => (int)$pdo->query('SELECT COALESCE(SUM(available_copies),0) FROM books')->fetchColumn(),
    'borrowed' => (int)$pdo->query("SELECT COUNT(*) FROM borrowings WHERE status = 'Borrowed'")->fetchColumn(),
    'returned' => (int)$pdo->query("SELECT COUNT(*) FROM borrowings WHERE status = 'Returned'")->fetchColumn(),
    'overdue' => (int)$pdo->query("SELECT COUNT(*) FROM borrowings WHERE status = 'Borrowed' AND due_date < CURDATE()")->fetchColumn(),
];

$recentBorrowings = $pdo->query(
    'SELECT br.borrowing_id, br.borrow_date, br.due_date, br.status, s.full_name, b.title
     FROM borrowings br JOIN students s ON s.student_id=br.student_id
     JOIN books b ON b.book_id=br.book_id ORDER BY br.created_at DESC LIMIT 5'
)->fetchAll();
$recentBooks = $pdo->query('SELECT * FROM books ORDER BY created_at DESC LIMIT 5')->fetchAll();
$chart = $pdo->query(
    "SELECT DATE_FORMAT(borrow_date,'%b') month_name, MONTH(borrow_date) month_number, COUNT(*) total
     FROM borrowings WHERE borrow_date >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
     GROUP BY MONTH(borrow_date), DATE_FORMAT(borrow_date,'%b') ORDER BY month_number"
)->fetchAll();
?>
<main class="main-content">
    <header class="topbar">
        <div><h1><?php echo e($pageTitle); ?></h1><p>School Library Management System</p></div>
        <div class="profile"><div class="date"><?php echo e($today); ?></div><div class="avatar">L</div><div><strong>Librarian</strong><small>Administrator</small></div></div>
    </header>
    <?php showFlash(); ?>
    <section class="cards">
        <article class="stat-card blue"><div class="stat-icon">&#128218;</div><div><span>Total Books</span><strong><?php echo $stats['books']; ?></strong></div></article>
        <article class="stat-card green"><div class="stat-icon">&#128101;</div><div><span>Total Students</span><strong><?php echo $stats['students']; ?></strong></div></article>
        <article class="stat-card cyan"><div class="stat-icon">&#10003;</div><div><span>Available Books</span><strong><?php echo $stats['available']; ?></strong></div></article>
        <article class="stat-card orange"><div class="stat-icon">&#128221;</div><div><span>Borrowed Books</span><strong><?php echo $stats['borrowed']; ?></strong></div></article>
        <article class="stat-card purple"><div class="stat-icon">&#8634;</div><div><span>Returned Books</span><strong><?php echo $stats['returned']; ?></strong></div></article>
        <article class="stat-card red"><div class="stat-icon">&#9888;</div><div><span>Overdue Books</span><strong><?php echo $stats['overdue']; ?></strong></div></article>
    </section>
    <section class="quick-actions">
        <a class="quick-btn" href="/books/add.php">+ Register Book</a>
        <a class="quick-btn" href="/students/add.php">+ Register Student</a>
        <a class="quick-btn secondary" href="/borrow/add.php">Borrow Book</a>
        <a class="quick-btn secondary" href="/reports/index.php">View Reports</a>
    </section>
    <section class="dashboard-grid">
        <article class="panel chart-panel">
            <div class="panel-head"><h2>Borrowing Activity</h2><span>Last 6 months</span></div>
            <div class="bar-chart">
            <?php
            $max = 1;
            foreach ($chart as $row) { $max = max($max, (int)$row['total']); }
            if (!$chart): ?>
                <p class="empty">No borrowing activity recorded.</p>
            <?php else:
                foreach ($chart as $row):
                    $height = (int)round(((int)$row['total'] / $max) * 180);
            ?>
                <div class="bar-column"><div class="bar" style="height:<?php echo $height; ?>px"><b><?php echo (int)$row['total']; ?></b></div><span><?php echo e($row['month_name']); ?></span></div>
            <?php endforeach; endif; ?>
            </div>
        </article>
        <article class="panel">
            <div class="panel-head"><h2>Recent Borrowings</h2><a href="/borrow/index.php">View all</a></div>
            <div class="table-wrap"><table><thead><tr><th>Student</th><th>Book</th><th>Status</th></tr></thead><tbody>
            <?php if (!$recentBorrowings): ?><tr><td colspan="3" class="empty">No borrowing records.</td></tr>
            <?php else: foreach ($recentBorrowings as $row): ?>
                <tr><td><?php echo e($row['full_name']); ?></td><td><?php echo e($row['title']); ?></td><td><span class="badge <?php echo $row['status'] === 'Returned' ? 'returned' : 'borrowed'; ?>"><?php echo e($row['status']); ?></span></td></tr>
            <?php endforeach; endif; ?>
            </tbody></table></div>
        </article>
    </section>
    <section class="panel full-panel">
        <div class="panel-head"><h2>Recently Registered Books</h2><a href="/books/index.php">Manage books</a></div>
        <div class="table-wrap"><table><thead><tr><th>Book ID</th><th>Title</th><th>Author</th><th>Category</th><th>Available</th></tr></thead><tbody>
        <?php foreach ($recentBooks as $book): ?>
            <tr><td>#<?php echo (int)$book['book_id']; ?></td><td><?php echo e($book['title']); ?></td><td><?php echo e($book['author']); ?></td><td><?php echo e($book['category']); ?></td><td><?php echo (int)$book['available_copies']; ?> / <?php echo (int)$book['quantity']; ?></td></tr>
        <?php endforeach; ?>
        </tbody></table></div>
    </section>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
