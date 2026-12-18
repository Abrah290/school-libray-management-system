<?php
$pageTitle='Student Borrowing History';
require_once __DIR__.'/../includes/header.php';require_once __DIR__.'/../includes/sidebar.php';
$id=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT);$stmt=$pdo->prepare('SELECT * FROM students WHERE student_id=?');$stmt->execute([$id]);$student=$stmt->fetch();
if(!$student){echo '<main class="main-content"><section class="panel"><h1>Student not found</h1></section></main>';require_once __DIR__.'/../includes/footer.php';exit;}
$stmt=$pdo->prepare('SELECT br.*,b.title FROM borrowings br JOIN books b ON b.book_id=br.book_id WHERE br.student_id=? ORDER BY br.borrowing_id DESC');$stmt->execute([$id]);$history=$stmt->fetchAll();
?>
<main class="main-content"><header class="topbar"><div><h1>Borrowing History</h1><p><?php echo e($student['full_name']);?> - <?php echo e($student['class']);?></p></div><div class="profile"><div class="avatar">L</div><div><strong>Librarian</strong><small>Administrator</small></div></div></header>
<section class="panel full-panel"><div class="panel-head"><h2>History</h2><a href="/students/index.php">Back to students</a></div><div class="table-wrap"><table><thead><tr><th>ID</th><th>Book</th><th>Borrowed</th><th>Due</th><th>Returned</th><th>Status</th></tr></thead><tbody><?php if(!$history):?><tr><td colspan="6" class="empty">No borrowing history.</td></tr><?php endif;foreach($history as $row):?><tr><td>#<?php echo (int)$row['borrowing_id'];?></td><td><?php echo e($row['title']);?></td><td><?php echo e($row['borrow_date']);?></td><td><?php echo e($row['due_date']);?></td><td><?php echo e($row['return_date']??'-');?></td><td><span class="badge <?php echo $row['status']==='Returned'?'returned':'borrowed';?>"><?php echo e($row['status']);?></span></td></tr><?php endforeach;?></tbody></table></div></section></main>
<?php require_once __DIR__.'/../includes/footer.php';?>
