<?php  
session_start();
if(!isset($_SESSION["access_admin"]) || $_SESSION["access_admin"]!= true){
    die("Access died!");
    exit;
}
$pdo = new PDO("mysql:host=localhost;dbname=user","root","");

$select = "SELECT * FROM teacher";
$stmt = $pdo->prepare($select);
$stmt->execute();

$teachers = $stmt->fetchAll(PDO::FETCH_ASSOC);
// foreach($teachers as $t){
//     echo $t["fullname"].$t["subject"].$t["class"];
// }
$data = json_encode($teachers);
echo $data; 
?>