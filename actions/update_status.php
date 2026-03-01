<?php
session_start();
require_once("../config/db.php");

$complaint_id = $_POST['complaint_id'];
$new_status = $_POST['status'];
$admin_id = $_SESSION['admin_id'];

# Get old status
$result = $conn->query("SELECT status FROM complaints WHERE complaint_id = $complaint_id");
$row = $result->fetch_assoc();
$old_status = $row['status'];

# Update complaint
$conn->query("UPDATE complaints SET status='$new_status' WHERE complaint_id=$complaint_id");

# Insert into status_logs
$stmt = $conn->prepare("INSERT INTO status_logs (complaint_id, old_status, new_status, updated_by) VALUES (?, ?, ?, ?)");
$stmt->bind_param("issi", $complaint_id, $old_status, $new_status, $admin_id);
$stmt->execute();

header("Location: ../public/admindash.php");
?>