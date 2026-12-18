<?php
$pageTitle='Manage Students';
require_once __DIR__.'/../includes/header.php';
require_once __DIR__.'/../includes/sidebar.php';
$search=trim($_GET['search']??'');
$sql='SELECT * FROM students';
$params=[];
if($search!==''){ $sql.=' WHERE full_name LIKE ? OR student_id LIKE ?'; $params=["%$search%","%$search%"]; }
$sql.=' ORDER BY student_id DESC';
$stmt=$pdo->prepare($sql);$stmt->execute($params);$students=$stmt->fetchAll();
?>
<main class="main-content"><header class="topbar"><div><h1>Manage Students</h1><p>School Library Management System</p></div><div class="profile"><div class="date"><?php echo e($today); ?></div><div class="avatar">L</div><div><strong>Librarian</strong><small>Administrator</small></div></div></header>
<?php showFlash(); ?><section class="toolbar"><form class="search-form" method="get"><input type="search" name="search" value="<?php echo e($search); ?>" placeholder="Search name or student ID"><button class="quick-btn" type="submit">Search</button></form><a class="quick-btn" href="/students/add.php">+ Register Student</a></section>
<section class="panel full-panel"><div class="panel-head"><h2>Registered Students</h2><span><?php echo count($students); ?> records</span></div><div class="table-wrap"><table><thead><tr><th>ID</th><th>Full Name</th><th>Gender</th><th>Class/Form</th><th>Phone</th><th>Actions</th></tr></thead><tbody>
<?php if(!$students):?><tr><td colspan="6" class="empty">No students found.</td></tr><?php endif; foreach($students as $student):?>
<tr><td>#<?php echo (int)$student['student_id'];?></td><td><strong><?php echo e($student['full_name']);?></strong></td><td><?php echo e($student['gender']);?></td><td><?php echo e($student['class']);?></td><td><?php echo e($student['phone']);?></td><td class="actions"><a href="/students/edit.php?id=<?php echo (int)$student['student_id'];?>">Edit</a><a href="/students/history.php?id=<?php echo (int)$student['student_id'];?>">History</a><form method="post" action="/students/delete.php" onsubmit="return confirm('Delete this student?')"><input type="hidden" name="id" value="<?php echo (int)$student['student_id'];?>"><button type="submit" class="link-danger">Delete</button></form></td></tr>
<?php endforeach;?></tbody></table></div></section></main>
<?php require_once __DIR__.'/../includes/footer.php';?>
