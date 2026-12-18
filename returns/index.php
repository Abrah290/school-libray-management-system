<?php
$pageTitle='Return Books';
require_once __DIR__.'/../includes/header.php';require_once __DIR__.'/../includes/sidebar.php';
$errors=[];$search=trim($_GET['search']??'');
if($_SERVER['REQUEST_METHOD']==='POST'){
 $id=filter_input(INPUT_POST,'borrowing_id',FILTER_VALIDATE_INT);
 if(!$id)$errors[]='Select a valid borrowing record.';
 else{
  try{
   $pdo->beginTransaction();
   $stmt=$pdo->prepare("SELECT * FROM borrowings WHERE borrowing_id=? FOR UPDATE");$stmt->execute([$id]);$row=$stmt->fetch();
   if(!$row)throw new Exception('Borrowing record was not found.');
   if($row['status']==='Returned'||$row['return_date']!==null)throw new Exception('This borrowing record has already been returned.');
   $today=date('Y-m-d');
   $pdo->prepare("UPDATE borrowings SET return_date=?,status='Returned' WHERE borrowing_id=?")->execute([$today,$id]);
   $pdo->prepare('UPDATE books SET available_copies=available_copies+1 WHERE book_id=?')->execute([(int)$row['book_id']]);
   $pdo->commit();setFlash('Book returned successfully.');
  }catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();$errors[]=$e->getMessage();}
 }
}
$sql="SELECT br.*,s.full_name,b.title FROM borrowings br JOIN students s ON s.student_id=br.student_id JOIN books b ON b.book_id=br.book_id WHERE br.status='Borrowed'";
$params=[];
if($search!==''){$sql.=" AND (s.full_name LIKE ? OR b.title LIKE ?)";$params=["%$search%","%$search%"];}
$sql.=' ORDER BY br.due_date ASC';
$stmt=$pdo->prepare($sql);$stmt->execute($params);$borrowed=$stmt->fetchAll();
?>
<main class="main-content"><header class="topbar"><div><h1>Return Books</h1><p>Return currently borrowed books</p></div><div class="profile"><div class="date"><?php echo e($today);?></div><div class="avatar">L</div><div><strong>Librarian</strong><small>Administrator</small></div></div></header>
<?php showFlash();foreach($errors as $error):?><div class="alert alert-error"><?php echo e($error);?></div><?php endforeach;?>
<section class="toolbar"><form class="search-form" method="get"><input type="search" name="search" value="<?php echo e($search);?>" placeholder="Search borrowed student or book"><button class="quick-btn" type="submit">Search</button></form></section>
<section class="panel full-panel"><div class="panel-head"><h2>Currently Borrowed</h2><span><?php echo count($borrowed);?> records</span></div><div class="table-wrap"><table><thead><tr><th>ID</th><th>Student</th><th>Book</th><th>Borrowed</th><th>Due</th><th>Action</th></tr></thead><tbody><?php if(!$borrowed):?><tr><td colspan="6" class="empty">No borrowed books to return.</td></tr><?php endif;foreach($borrowed as $row):?><tr><td>#<?php echo (int)$row['borrowing_id'];?></td><td><?php echo e($row['full_name']);?></td><td><?php echo e($row['title']);?></td><td><?php echo e($row['borrow_date']);?></td><td><?php echo e($row['due_date']);?></td><td><form method="post" onsubmit="return confirm('Confirm return of this book?')"><input type="hidden" name="borrowing_id" value="<?php echo (int)$row['borrowing_id'];?>"><button class="quick-btn small" type="submit">Return</button></form></td></tr><?php endforeach;?></tbody></table></div></section></main>
<?php require_once __DIR__.'/../includes/footer.php';?>
