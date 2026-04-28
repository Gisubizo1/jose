<?php  
$pdo = new PDO("mysql:host=localhost;dbname=user","root","");

$select = "SELECT * FROM students";
$stmt = $pdo->prepare($select);
$stmt->execute();

$students = $stmt->fetchAll(PDO::FETCH_ASSOC);
 
$data = json_encode($students);
echo $data;
?>