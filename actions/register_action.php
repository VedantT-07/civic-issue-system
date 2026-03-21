<?php
require_once("../config/db.php");

$full_name = $_POST['full_name'];
$address   = $_POST['address'];
$email     = $_POST['email'];
$password  = password_hash($_POST['password'], PASSWORD_DEFAULT);

$stmt = $conn->prepare("INSERT INTO users (full_name, address, email, password) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $full_name, $address, $email, $password);

if($stmt->execute()){
    header("Location: ../public/login.php?registered=1");
    exit();
} else {
    header("Location: ../public/register.php?error=1");
    exit();
}
?>