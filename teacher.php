<?php

$fullname = $_GET["uname"];
$subject = $_GET["subject"];
$class = $_GET["class"];
$pdo = new PDO("mysql:host=localhost;dbname=user","root","");


$insert = "INSERT INTO teacher (fullname,subject,class) values (?,?,?)";
$stmt = $pdo->prepare($insert);
$stmt->execute([$fullname,$subject,$class]);
header("Location: admin.php");
exit;
?>
