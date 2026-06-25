<?php
require 'db.php';

$id = $_GET['id'] ?? 0;
$status = $_GET['status'] ?? '';

$allowed = ['Approved','Rejected'];

if(in_array($status, $allowed)){
    $stmt = $conn->prepare("UPDATE applications SET status=? WHERE id=?");
    $stmt->bind_param("si", $status, $id);
    $stmt->execute();
}

header("Location: admin_applications.php");
exit();
?>