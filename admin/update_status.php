<?php
require __DIR__ . '/../db.php';

$id=$_POST['id'];
$status=$_POST['status'];

$stmt=$conn->prepare("UPDATE orders SET status=? WHERE id=?");
$stmt->bind_param("si",$status,$id);
$stmt->execute();

header("Location: orders.php");