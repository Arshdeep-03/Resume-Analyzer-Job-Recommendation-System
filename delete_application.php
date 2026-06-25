<?php
session_start();
require 'db.php';

if(!isset($_SESSION['admin_id'])){
    header("Location: admin_login.php");
    exit();
}

if(isset($_GET['id'])){
    $id = intval($_GET['id']);

    $stmt = $conn->prepare("DELETE FROM applications WHERE id=?");
    $stmt->bind_param("i",$id);
    $stmt->execute();
}

header("Location: admin_applications.php");
exit();
?>