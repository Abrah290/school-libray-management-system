<?php
require_once __DIR__.'/../includes/header.php';
if($_SERVER['REQUEST_METHOD']!=='POST')redirect('/students/index.php');
$id=filter_input(INPUT_POST,'id',FILTER_VALIDATE_INT);
$check=$pdo->prepare("SELECT COUNT(*) FROM borrowings WHERE student_id=? AND status='Borrowed'");$check->execute([$id]);
if((int)$check->fetchColumn()>0)setFlash('This student cannot be deleted because they have active borrowing records.','error');
else{try{$pdo->prepare('DELETE FROM students WHERE student_id=?')->execute([$id]);setFlash('Student deleted successfully.');}catch(PDOException $e){setFlash('The student could not be deleted because they have borrowing history.','error');}}
redirect('/students/index.php');
