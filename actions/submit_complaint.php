<?php
session_start();
require_once("../config/db.php");

$user_id = $_SESSION['user_id'];
$department_id = $_POST['department_id'];
$title = $_POST['title'];
$description = $_POST['description'];
$location = $_POST['location'];

$stmt = $conn->prepare("INSERT INTO complaints 
(user_id, department_id, title, description, location) 
VALUES (?, ?, ?, ?, ?)");

$stmt->bind_param("iisss", $user_id, $department_id, $title, $description, $location);
$stmt->execute();

header("Location: ../public/userdash.php");
?>