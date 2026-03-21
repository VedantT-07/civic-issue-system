<?php
session_start();
require_once("../config/db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: ../public/login.php");
    exit();
}

$user_id       = $_SESSION['user_id'];
$department_id = $_POST['department_id'];
$title         = $_POST['title'];
$description   = $_POST['description'];
$location      = $_POST['location'];
$city          = $_POST['city'];
$image_path    = NULL;

if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
    $allowed = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $finfo   = finfo_open(FILEINFO_MIME_TYPE);
    $mime    = finfo_file($finfo, $_FILES['image']['tmp_name']);
    finfo_close($finfo);

    if (in_array($mime, $allowed)) {
        $ext       = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $filename  = 'complaint_' . time() . '_' . $user_id . '.' . $ext;
        $uploadDir = __DIR__ . '/../public/uploads/';
        move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $filename);
        $image_path = 'uploads/' . $filename;
    }
}

$stmt = $conn->prepare("INSERT INTO complaints
    (user_id, department_id, title, description, location, city, image_path)
    VALUES (?, ?, ?, ?, ?, ?, ?)");

$stmt->bind_param("iisssss", $user_id, $department_id, $title, $description, $location, $city, $image_path);
$stmt->execute();

header("Location: ../public/userdash.php");
exit();
?>