<?php
session_start();
require_once("../config/db.php");

$email    = $_POST['email'];
$password = $_POST['password'];

$stmt = $conn->prepare("
    SELECT a.*, d.department_name
    FROM admins a
    JOIN departments d ON a.department_id = d.department_id
    WHERE a.email = ?
");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
$admin  = $result->fetch_assoc();

if ($admin && password_verify($password, $admin['password'])) {
    $_SESSION['admin_id']        = $admin['admin_id'];
    $_SESSION['admin_name']      = $admin['full_name'];
    $_SESSION['department_id']   = $admin['department_id'];
    $_SESSION['department_name'] = $admin['department_name'];
    $_SESSION['role']            = "admin";
    header("Location: ../public/admindash.php");
    exit();
} else {
    header("Location: ../public/adminlog.php?error=1");
    exit();
}
?>