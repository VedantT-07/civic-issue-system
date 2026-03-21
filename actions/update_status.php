<?php
session_start();
require_once("../config/db.php");

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../public/adminlog.php");
    exit();
}

$complaint_id = (int) $_POST['complaint_id'];
$new_status   = $_POST['status'];
$admin_id     = (int) $_SESSION['admin_id'];
$remarks      = isset($_POST['remarks']) ? trim($_POST['remarks']) : '';

$stmt = $conn->prepare("SELECT status FROM complaints WHERE complaint_id = ?");
$stmt->bind_param("i", $complaint_id);
$stmt->execute();
$row        = $stmt->get_result()->fetch_assoc();
$old_status = $row['status'];

$stmt = $conn->prepare("UPDATE complaints SET status = ? WHERE complaint_id = ?");
$stmt->bind_param("si", $new_status, $complaint_id);
$stmt->execute();

$stmt = $conn->prepare("INSERT INTO status_logs (complaint_id, old_status, new_status, updated_by, remarks)
    VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("isssi", $complaint_id, $old_status, $new_status, $admin_id, $remarks);
$stmt->execute();

header("Location: ../public/admindash.php");
exit();
?>