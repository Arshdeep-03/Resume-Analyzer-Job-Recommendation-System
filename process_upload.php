<?php
session_start();
require 'db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

if(isset($_POST['submit'])){

    $user_id = $_SESSION['user_id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $linkedin = $_POST['linkedin'];
    $skills = $_POST['skills'];
    $qualification = $_POST['qualification'];
    $experience = $_POST['experience'];

    // Insert into DB (NO FILE)
    $stmt = $conn->prepare("INSERT INTO resumes 
        (user_id, name, email, phone, address, linkedin, skills, qualification, experience) 
        VALUES (?,?,?,?,?,?,?,?,?)");

    $stmt->bind_param("issssssss", 
        $user_id, $name, $email, $phone, $address, 
        $linkedin, $skills, $qualification, $experience
    );

    if($stmt->execute()){
        header("Location: resumescore.php?id=".$conn->insert_id);
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }

} else {
    echo "Invalid request.";
}
?>