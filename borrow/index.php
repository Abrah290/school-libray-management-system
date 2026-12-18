<?php
$pageTitle='Borrow Books';
require_once __DIR__.'/../includes/header.php';require_once __DIR__.'/../includes/sidebar.php';
$search=trim($_GET['search']??'');
$sql='SELECT br.*,s.full_name,b.title FROM borrowings br JOIN students s ON s.student_id=br.student_id JOIN books b ON b.book_id=br.book_id';
$params=[];
if($search!==''){$sql.=' WHERE s.full_name LIKE ? OR b.title LIKE ? OR br.borrowing_id LIKE ?';$params=["%$search%","%$search%","%$search%"];}
$sql.=' ORDER BY br.borrowing_id DESC';
$stmt=$pdo->prepare($sql);$stmt->execute($params);$records=$stmt->fetchAll();
?>
<main class="main-content"><header class="topbar"><div><h1>Borrow Books</h1><p>Manage borrowing transactions</p></div><div class="profile"><div class="date"><?php echo e($today);?></div><div class="avatar">L</div><div><strong>Librarian</strong><small>Administrator</small></div></div></header>
<?php showFlash();?><section class="toolbar"><form class="search-form" method="get"><input type="search" name="search" value="<?php echo e($search);?>" placeholder="Search student or book"><button class="quick-btn" type="submit">Search</button></form><a class="quick-btn" href="/borrow/add.php">+ New Borrowing</a></section>
<section class="panel full-panel"><div class="panel-head"><h2>Borrowing Records</h2><span><?php echo count($records);?> records</span></div><div class="table-wrap"><table><thead><tr><th>ID</th><th>Student</th><th>Book</th><th>Borrow Date</th><th>Due Date</th><th>Status</th></tr></thead><tbody><?php if(!$records):?><tr><td colspan="6" class="empty">No borrowing records.</td></tr><?php endif;foreach($records as $row):?><tr><td>#<?php echo (int)$row['borrowing_id'];?></td><td><?php echo e($row['full_name']);?></td><td><?php echo e($row['title']);?></td><td><?php echo e($row['borrow_date']);?></td><td><?php echo e($row['due_date']);?></td><td><span class="badge <?php echo $row['status']==='Returned'?'returned':($row['due_date']<date('Y-m-d')?'overdue':'borrowed');?>"><?php echo e($row['status']==='Borrowed'&&$row['due_date']<date('Y-m-d')?'Overdue':$row['status']);?></span></td></tr><?php endforeach;?></tbody></table></div></section></main>
<?php require_once __DIR__.'/../includes/footer.php';?>
