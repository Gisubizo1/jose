<?php
$id = $_GET["id"] ?? 0; 
$pdo = new PDO("mysql:host=localhost;dbname=user","root","");
$insert = "delete from students where id=?";
$stmt = $pdo->prepare($insert);
$stmt->execute([$id]);
echo json_encode(["message"=>"Deleted Successfully!"]);
exit;