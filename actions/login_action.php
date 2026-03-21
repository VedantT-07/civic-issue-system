<?php
session_start();
require_once("../config/db.php");

$email    = $_POST['email'];
$password = $_POST['password'];

$stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
$user   = $result->fetch_assoc();

if ($user && password_verify($password, $user['password'])) {
    $_SESSION['user_id']   = $user['user_id'];
    $_SESSION['role']      = "user";
    $_SESSION['user_name'] = $user['full_name'];
    header("Location: ../public/userdash.php");
    exit();
} else {
    header("Location: ../public/login.php?error=1");
    exit();
}
?>