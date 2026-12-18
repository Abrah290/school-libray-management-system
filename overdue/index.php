<?php
$pageTitle='Overdue Books';
require_once __DIR__.'/../includes/header.php';require_once __DIR__.'/../includes/sidebar.php';
$search=trim($_GET['search']??'');
$sql="SELECT br.*,s.full_name,s.student_id,b.title,DATEDIFF(CURDATE(),br.due_date) AS overdue_days FROM borrowings br JOIN students s ON s.student_id=br.student_id JOIN books b ON b.book_id=br.book_id WHERE br.status='Borrowed' AND br.due_date<CURDATE()";
$params=[];
if($search!==''){$sql.=' AND s.full_name LIKE ?';$params=["%$search%"];}
$sql.=' ORDER BY br.due_date ASC';
$stmt=$pdo->prepare($sql);$stmt->execute($params);$overdue=$stmt->fetchAll();
?>
<main class="main-content"><header class="topbar"><div><h1>Overdue Books</h1><p>Books that passed their return date</p></div><div class="profile"><div class="date"><?php echo e($today);?></div><div class="avatar">L</div><div><strong>Librarian</strong><small>Administrator</small></div></div></header>
<section class="toolbar"><form class="search-form" method="get"><input type="search" name="search" value="<?php echo e($search);?>" placeholder="Search overdue student"><button class="quick-btn" type="submit">Search</button></form></section>
<section class="panel full-panel"><div class="panel-head"><h2>Overdue Records</h2><span class="overdue-count"><?php echo count($overdue);?> overdue</span></div><div class="table-wrap"><table><thead><tr><th>Borrowing ID</th><th>Student</th><th>Student ID</th><th>Book</th><th>Borrow Date</th><th>Due Date</th><th>Days Overdue</th><th>Action</th></tr></thead><tbody><?php if(!$overdue):?><tr><td colspan="8" class="empty">No overdue books.</td></tr><?php endif;foreach($overdue as $row):?><tr class="overdue-row"><td>#<?php echo (int)$row['borrowing_id'];?></td><td><strong><?php echo e($row['full_name']);?></strong></td><td>#<?php echo (int)$row['student_id'];?></td><td><?php echo e($row['title']);?></td><td><?php echo e($row['borrow_date']);?></td><td><?php echo e($row['due_date']);?></td><td><span class="days-badge"><?php echo (int)$row['overdue_days'];?> days</span></td><td><a class="quick-btn small" href="/borrow/index.php?search=<?php echo urlencode((string)$row['borrowing_id']);?>">View</a></td></tr><?php endforeach;?></tbody></table></div></section></main>
<?php require_once __DIR__.'/../includes/footer.php';?>
