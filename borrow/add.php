<?php
$pageTitle='New Borrowing';
require_once __DIR__.'/../includes/header.php';require_once __DIR__.'/../includes/sidebar.php';
$errors=[];$data=['student_id'=>'','book_id'=>'','borrow_date'=>date('Y-m-d'),'due_date'=>''];
$students=$pdo->query('SELECT student_id,full_name,class FROM students ORDER BY full_name')->fetchAll();
$books=$pdo->query('SELECT book_id,title,available_copies FROM books WHERE available_copies>0 ORDER BY title')->fetchAll();
if($_SERVER['REQUEST_METHOD']==='POST'){
 foreach(['student_id','book_id','borrow_date','due_date'] as $key){$data[$key]=trim($_POST[$key]??'');}
 $today=date('Y-m-d');
 if(!filter_var($data['student_id'],FILTER_VALIDATE_INT)||!filter_var($data['book_id'],FILTER_VALIDATE_INT))$errors[]='Select a registered student and an available book.';
 if(!preg_match('/^\d{4}-\d{2}-\d{2}$/',$data['borrow_date'])||!preg_match('/^\d{4}-\d{2}-\d{2}$/',$data['due_date']))$errors[]='Enter valid borrowing and due dates.';
 elseif($data['borrow_date']>$today)$errors[]='Borrowing date cannot be in the future.';
 elseif($data['due_date']<$data['borrow_date'])$errors[]='Due date cannot be before the borrowing date.';
 if(!$errors){
  try{
   $pdo->beginTransaction();
   $student=$pdo->prepare('SELECT student_id FROM students WHERE student_id=? FOR UPDATE');$student->execute([(int)$data['student_id']]);
   $book=$pdo->prepare('SELECT book_id,available_copies FROM books WHERE book_id=? FOR UPDATE');$book->execute([(int)$data['book_id']]);$bookRow=$book->fetch();
   if(!$student->fetch())throw new Exception('The selected student is not registered.');
   if(!$bookRow)throw new Exception('The selected book was not found.');
   if((int)$bookRow['available_copies']<1)throw new Exception('This book has no available copies.');
   $insert=$pdo->prepare("INSERT INTO borrowings(student_id,book_id,borrow_date,due_date,status) VALUES(?,?,?,?, 'Borrowed')");
   $insert->execute([(int)$data['student_id'],(int)$data['book_id'],$data['borrow_date'],$data['due_date']]);
   $update=$pdo->prepare('UPDATE books SET available_copies=available_copies-1 WHERE book_id=? AND available_copies>0');
   $update->execute([(int)$data['book_id']]);
   $pdo->commit();setFlash('Book borrowing recorded successfully.');redirect('/borrow/index.php');
  }catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();$errors[]=$e->getMessage();}
 }
}
?>
<main class="main-content"><header class="topbar"><div><h1>New Borrowing</h1><p>Record a book loan</p></div><div class="profile"><div class="date"><?php echo e($today);?></div><div class="avatar">L</div><div><strong>Librarian</strong><small>Administrator</small></div></div></header>
<section class="panel form-panel"><div class="panel-head"><h2>Borrowing Details</h2><a href="/borrow/index.php">Back to records</a></div><?php foreach($errors as $error):?><div class="alert alert-error"><?php echo e($error);?></div><?php endforeach;?>
<form method="post" class="form-grid"><label>Student<select name="student_id" required><option value="">Select student</option><?php foreach($students as $student):?><option value="<?php echo (int)$student['student_id'];?>" <?php echo $data['student_id']===(string)$student['student_id']?'selected':'';?>><?php echo e($student['full_name'].' - '.$student['class']);?></option><?php endforeach;?></select></label><label>Available book<select name="book_id" required><option value="">Select available book</option><?php foreach($books as $book):?><option value="<?php echo (int)$book['book_id'];?>" <?php echo $data['book_id']===(string)$book['book_id']?'selected':'';?>><?php echo e($book['title'].' ('.$book['available_copies'].' available)');?></option><?php endforeach;?></select></label><label>Borrowing date<input type="date" name="borrow_date" max="<?php echo date('Y-m-d');?>" required value="<?php echo e($data['borrow_date']);?>"></label><label>Due date<input type="date" name="due_date" required value="<?php echo e($data['due_date']);?>"></label><div class="form-actions"><button class="quick-btn" type="submit">Save Borrowing</button><a class="quick-btn secondary" href="/borrow/index.php">Cancel</a></div></form></section></main>
<?php require_once __DIR__.'/../includes/footer.php';?>
