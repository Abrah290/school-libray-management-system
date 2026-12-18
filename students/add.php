<?php
$pageTitle='Register Student';
require_once __DIR__.'/../includes/header.php';
require_once __DIR__.'/../includes/sidebar.php';
$errors=[];$data=['full_name'=>'','gender'=>'','class'=>'','phone'=>''];
if($_SERVER['REQUEST_METHOD']==='POST'){
 foreach($data as $key=>$_){$data[$key]=trim($_POST[$key]??'');}
 if($data['full_name']===''||$data['gender']===''||$data['class']===''||$data['phone']==='')$errors[]='All fields are required.';
 if(!preg_match('/^[0-9+\-\s]{7,30}$/',$data['phone']))$errors[]='Enter a valid phone number.';
 if(!$errors){
  $check=$pdo->prepare('SELECT student_id FROM students WHERE full_name=? AND gender=? AND class=?');$check->execute([$data['full_name'],$data['gender'],$data['class']]);
  if($check->fetch())$errors[]='This student is already registered in the same class.';
 }
 if(!$errors){$stmt=$pdo->prepare('INSERT INTO students(full_name,gender,class,phone) VALUES(?,?,?,?)');$stmt->execute([$data['full_name'],$data['gender'],$data['class'],$data['phone']]);setFlash('Student registered successfully.');redirect('/students/index.php');}
}
?>
<main class="main-content"><header class="topbar"><div><h1>Register Student</h1><p>Add a new student to the library</p></div><div class="profile"><div class="date"><?php echo e($today);?></div><div class="avatar">L</div><div><strong>Librarian</strong><small>Administrator</small></div></div></header>
<section class="panel form-panel"><div class="panel-head"><h2>Student Details</h2><a href="/students/index.php">Back to students</a></div><?php foreach($errors as $error):?><div class="alert alert-error"><?php echo e($error);?></div><?php endforeach;?>
<form method="post" class="form-grid"><label>Full name<input name="full_name" required value="<?php echo e($data['full_name']);?>"></label><label>Gender<select name="gender" required><option value="">Select gender</option><option <?php echo $data['gender']==='Male'?'selected':'';?>>Male</option><option <?php echo $data['gender']==='Female'?'selected':'';?>>Female</option></select></label><label>Class/Form<input name="class" required value="<?php echo e($data['class']);?>"></label><label>Phone number<input name="phone" required value="<?php echo e($data['phone']);?>"></label><div class="form-actions"><button class="quick-btn" type="submit">Save Student</button><a class="quick-btn secondary" href="/students/index.php">Cancel</a></div></form></section></main>
<?php require_once __DIR__.'/../includes/footer.php';?>
