<?php
session_start(); 

$fullName = $_GET["fname"];
$password = $_GET["pwd"];

$pdo = new PDO("mysql:host=localhost;dbname=user","root","");

$select = "SELECT * FROM users WHERE username = ?";
$stmt = $pdo->prepare($select);
$stmt->execute([$fullName]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user && password_verify($password, $user['password'])) {
    $_SESSION['username'] = $user['username'];
    $_SESSION['user_id'] = $user['id']; 
    $_SESSION["access_admin"] = true;
    header("Location: admin.php");
    exit;

} else {
    echo "Invalid credentials";
}
?>