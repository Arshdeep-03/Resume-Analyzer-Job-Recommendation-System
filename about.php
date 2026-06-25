<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>About Us - SmartHire</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Google Font -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

<!-- Animate.css (for logo animation) -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

<style>

body{
    font-family:'Poppins',sans-serif;
    background: linear-gradient(135deg, #4e73df, #1cc88a);
    color:#e5e7eb;
}

/* ===== NAVBAR (SAME AS DASHBOARD) ===== */
.navbar {
    background: rgba(0,0,0,0.5);
    backdrop-filter: blur(12px);
    padding: 10px 20px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.2);
}
.navbar-brand {
    font-size: 28px;
    font-weight: 700;
    color: #fff !important;
}
.navbar-brand span {
    font-size: 36px;
    margin-right: 10px;
    animation: bounce 2s infinite;
}
.navbar-nav .nav-link {
    font-weight: 600;
    margin-right: 12px;
    border-radius: 12px;
    padding: 8px 18px;
    color: #fff !important;
    background: linear-gradient(45deg, #ff6b6b, #f06595);
    transition: 0.4s;
}
.navbar-nav .nav-link:hover {
    background: linear-gradient(45deg, #ff922b, #ffd43b);
    color: #000 !important;
    transform: scale(1.1);
    box-shadow: 0 5px 15px rgba(0,0,0,0.3);
}

/* MAIN */
.main{
    margin-top:100px;
}

/* HEADING */
.heading{
    font-size:28px;
    font-weight:600;
    margin-bottom:20px;
    color:#f1f5f9;
    position:relative;
}
.heading::after{
    content:'';
    width:50px;
    height:3px;
    background:#38bdf8;
    position:absolute;
    left:0;
    bottom:-8px;
    border-radius:2px;
}

/* CARD */
.card-pro{
    background:#1e293b;
    padding:30px;
    border-radius:12px;
    border:1px solid rgba(255,255,255,0.05);
    margin-bottom:25px;
    transition:0.3s;
}
.card-pro:hover{
    transform:translateY(-4px);
    box-shadow:0 8px 20px rgba(0,0,0,0.4);
}

/* TEXT */
.text-content{
    font-size:16px;
    line-height:1.7;
    color:#cbd5e1;
}

/* FEATURES */
.feature{
    background:#111827;
    padding:20px;
    border-radius:10px;
    border:1px solid rgba(255,255,255,0.05);
    transition:0.3s;
}
.feature:hover{
    background:#1e293b;
}

/* TEAM */
.team-box{
    background:#111827;
    padding:20px;
    border-radius:10px;
    border-left:4px solid #38bdf8;
}
.team-name{
    font-weight:600;
    color:#f8fafc;
}
.roll{
    color:#94a3b8;
}

/* FOOTER */
.footer{
    text-align:center;
    padding:15px;
    margin-top:40px;
    background:#020617;
    font-size:14px;
    color:#94a3b8;
}

</style>
</head>

<body>

<!-- ===== NAVBAR (UPDATED) ===== -->
<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
<div class="container">
    <a class="navbar-brand" href="#"><span>🚀</span> 𝑺𝒎𝒂𝒓𝒕𝑯𝒊𝒓𝒆</a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavTop">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse justify-content-end" id="navbarNavTop">
        <ul class="navbar-nav">
            <li class="nav-item"><a class="nav-link" href="dashboard.php">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="uploadresume.php">Create Resume</a></li>
            <li class="nav-item"><a class="nav-link active" href="about.php">About Us</a></li>
            <li class="nav-item"><a class="nav-link" href="contact.php">Contact Us</a></li>
            <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
        </ul>
    </div>
</div>
</nav>

<div class="container main">

<!-- OVERVIEW -->
<h2 class="heading">Project Overview</h2>
<div class="card-pro">
<p class="text-content">
<strong>SmartHire</strong> is a Resume Analyzer and Job Recommendation System that helps users build professional resumes, evaluate their strengths, and find suitable job opportunities based on their skills.
</p>
</div>

<!-- FEATURES -->
<h2 class="heading">Key Features</h2>
<div class="row g-3">

<div class="col-md-4"><div class="feature">Resume Builder</div></div>
<div class="col-md-4"><div class="feature">Resume Score Analysis</div></div>
<div class="col-md-4"><div class="feature">Skill Evaluation</div></div>

<div class="col-md-4"><div class="feature">Job Recommendations</div></div>
<div class="col-md-4"><div class="feature">Apply for Jobs</div></div>
<div class="col-md-4"><div class="feature">User Dashboard</div></div>

</div>

<!-- OBJECTIVE -->
<h2 class="heading mt-4">Project Objective</h2>
<div class="card-pro">
<p class="text-content">
The system aims to improve resume quality and connect users with relevant job opportunities through intelligent analysis and recommendations.
</p>
</div>

<!-- TECHNOLOGY -->
<h2 class="heading">Technologies Used</h2>
<div class="card-pro">
<p class="text-content">
HTML • CSS • JavaScript • Bootstrap • PHP • MySQL
</p>
</div>

<!-- TEAM -->
<h2 class="heading">Our Team</h2>

<p class="text-content mb-3">
<strong>This project is developed by:</strong>
</p>

<div class="row g-3">
<div class="col-md-6">
<div class="team-box">
<div class="team-name">Arshdeep Kaur</div>
<div class="roll">Roll No: 22372421207</div>
</div>
</div>

<div class="col-md-6">
<div class="team-box">
<div class="team-name">Jasleen Kaur</div>
<div class="roll">Roll No: 22372421204</div>
</div>
</div>
</div>

<p class="text-content mt-3">
We are students working on this project as part of our academic curriculum.
</p>

</div>

<!-- FOOTER -->
<div class="footer">
© 2026 SmartHire | Resume Analyzer & Job Recommendation System
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
