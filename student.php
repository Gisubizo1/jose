<?php 
$fullname = $_GET["uname"];
$class = $_GET["class"];
$pdo = new PDO("mysql:host=localhost;dbname=user","root","");
$insert = "INSERT INTO students (fullname,class) values (?,?)";
$stmt = $pdo->prepare($insert);
$stmt->execute([$fullname,$class]);
header("Location: admin.php");
exit;
?>
