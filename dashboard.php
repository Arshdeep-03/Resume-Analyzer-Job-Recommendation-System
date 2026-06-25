<?php
session_start();
require 'db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_name = $_SESSION['user_name'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SmartHire Dashboard</title>

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- Google Font -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
<!-- Animate.css -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

<style>
body {
    font-family: 'Poppins', sans-serif;
    margin: 0;
    background: linear-gradient(135deg, #4e73df, #1cc88a);
    color: #fff;
}

/* NAVBAR */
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

/* SIDEBAR */
.sidebar {
    position: fixed;
    top: 70px;
    left: 0;
    width: 260px;
    height: 100%;
    background: linear-gradient(180deg,#1cc88a,#4e73df);
    padding: 30px 20px;
    box-shadow: 5px 0 15px rgba(0,0,0,0.2);
    border-radius: 0 20px 20px 0;
}
.profile {
    text-align: center;
    margin-bottom: 30px;
}
.profile img {
    width: 100px;
    border-radius: 50%;
    margin-bottom: 10px;
    border: 4px solid #fff;
    box-shadow: 0 0 20px #ffd43b;
    animation: glow 2.5s ease-in-out infinite alternate;
}
@keyframes glow {
    0% { box-shadow: 0 0 10px #ffd43b; }
    50% { box-shadow: 0 0 25px #ff4b5c; }
    100% { box-shadow: 0 0 10px #ffd43b; }
}
.profile h5 {
    font-weight: 700;
    color: #fff;
}
.sidebar a {
    display: block;
    padding: 12px;
    margin-bottom: 10px;
    border-radius: 12px;
    text-decoration: none;
    color: #fff;
    font-weight: 600;
    transition: 0.3s;
}
.sidebar a:hover {
    background: linear-gradient(45deg,#ff4b5c,#ffd43b);
    color: #000;
    transform: scale(1.05);
    box-shadow: 0 5px 15px rgba(0,0,0,0.3);
}

/* MAIN CONTENT */
.main-content {
    margin-left: 270px;
    padding: 100px 50px 50px 50px;
    text-align: center;
}

/* WELCOME SECTION */
.welcome h1 {
    font-size: 50px;
    font-weight: 700;
    margin-bottom: 20px;
    text-shadow: 2px 2px 10px rgba(0,0,0,0.3);
}
.welcome p {
    font-size: 22px;
    margin-bottom: 40px;
    line-height: 1.6;
}

/* HERO IMAGE */
.hero-image {
    max-width: 450px;
    border-radius: 20px;
    box-shadow: 0 15px 25px rgba(0,0,0,0.3);
    animation: float 4s ease-in-out infinite;
}
@keyframes float {
    0% { transform: translateY(0px); }
    50% { transform: translateY(-15px); }
    100% { transform: translateY(0px); }
}

/* CTA BUTTONS */
.btn-custom {
    background: linear-gradient(45deg,#ff4b5c,#ff758f);
    border: none;
    color: #fff;
    font-weight: 600;
    padding: 12px 25px;
    margin: 5px;
    border-radius: 12px;
    transition: 0.4s;
}
.btn-custom:hover {
    background: linear-gradient(45deg,#ff922b,#ffd43b);
    color: #000;
    transform: scale(1.05);
    box-shadow: 0 8px 20px rgba(0,0,0,0.3);
}

/* PROFESSIONAL HOVER EFFECT FOR ACTION CARDS */
.action-card{
    transition: all 0.35s ease;
}

.action-card:hover{
    transform: translateY(-6px) scale(1.02);
    box-shadow:
        0 12px 25px rgba(0,0,0,0.35),
        0 0 20px rgba(255,107,107,0.7),
        0 0 35px rgba(240,101,149,0.6);
}


/* CAREER TIP PROFESSIONAL FONT */
.tip-title{
    font-weight:700;
    font-size:20px;
    letter-spacing:0.5px;
}

.tip-text{
    font-size:16px;
    line-height:1.7;
    font-weight:400;
    color:#444;
}
/* ACTION BUTTON HOVER EFFECT */
.action-btn{
    transition: all 0.35s ease;
}

.action-btn:hover{
    transform: translateY(-3px) scale(1.07);
    box-shadow:
        0 6px 18px rgba(0,0,0,0.35),
        0 0 15px #ffd43b,
        0 0 25px #ffd43b;
}

.footer{
    background: rgba(0,0,0,0.5);
    color: white;
    padding: 15px;
    text-align: center;
    padding-left:300px ;
}
</style>
</head>
<body>

<!-- NAVBAR -->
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
            <li class="nav-item"><a class="nav-link" href="about.php">About Us</a></li>
            <li class="nav-item"><a class="nav-link" href="contact.php">Contact Us</a></li>
            <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
        </ul>
    </div>
</div>
</nav>

<!-- LEFT SIDEBAR -->
<div class="sidebar">
    <div class="profile">
        <?php
$photo = !empty($_SESSION['profile_photo']) 
? $_SESSION['profile_photo'] 
: "https://cdn-icons-png.flaticon.com/512/3135/3135715.png";
?>

<img src="<?php echo $photo; ?>" width="100" style="border-radius:50%;"> 
        <h5><?php echo $user_name; ?></h5>
    </div>
    <a href="profile.php">👤 My Profile</a>
    <a href="jobs.php">📊 Application Tracker</a>
    
    <!-- Logout removed from sidebar -->
</div>
<!-- MAIN CONTENT -->
<div class="main-content">

<div class="welcome animate__animated animate__fadeIn">

<h1 style="font-weight:700; font-size:48px;">
Welcome, <?php echo $user_name; ?>!
</h1>

<p style="font-size:18px; max-width:720px; margin:auto; line-height:1.6; color:#f5f5f5;">
SmartHire helps you build a strong resume and discover job opportunities that match your skills.
Create your resume, get it analyzed, and explore personalized job recommendations—all in one place.
Take the next step toward your professional career.
</p>

<!-- MAIN IMAGE (same as profile image) -->
<img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png"
style="
max-width:260px;
margin:35px auto;
display:block;
border-radius:50%;
box-shadow:0 0 25px rgba(255,255,255,0.6);
padding:10px;
background:white;
">

<!-- SMART CAREER SECTION (ERROR-FREE) -->
<div class="row justify-content-center mt-4">

<div class="col-md-8">

<div class="card text-center p-5 shadow-lg action-card"
style="
border-radius:20px;
background: linear-gradient(135deg, #4e73df, #1cc88a);
backdrop-filter: blur(10px);
color:white;
border:1px solid rgba(255,255,255,0.3);
box-shadow:0 10px 25px rgba(0,0,0,0.4);
">

<!-- ICON -->
<div style="font-size:50px; margin-bottom:15px;">

</div>

<h3 style="font-weight:700; letter-spacing:1px;">
🚀 Smart Career Journey

</h3>

<p style="font-size:15px; line-height:1.8; margin-top:15px; color:#f1f1f1;">

Create your resume using SmartHire. Once submitted, the system analyzes your 
<b>skills and education</b> to generate a <b>resume score</b>.

<br><br>

Based on your profile, you will get <b>recommended jobs</b> that match your skills. 
You can explore and <b>apply</b> easily to start your career.

</p>

<!-- STEPS -->
<div class="d-flex justify-content-center flex-wrap gap-2 mt-4">

<span style="background:rgba(255,255,255,0.2); padding:8px 14px; border-radius:20px; font-weight:600;">
📝 Create Resume
</span>

<span style="background:rgba(255,255,255,0.2); padding:8px 14px; border-radius:20px; font-weight:600;">
📊 Get Score
</span>

<span style="background:rgba(255,255,255,0.2); padding:8px 14px; border-radius:20px; font-weight:600;">
💼 Get Jobs
</span>

<span style="background:rgba(255,255,255,0.2); padding:8px 14px; border-radius:20px; font-weight:600;">
✅ Apply
</span>

</div>

</div>
</div>

</div>

<!-- CAREER TIPS -->
<div class="mt-5 text-center">

<h3 style="
font-weight:800;
letter-spacing:1px;
background: linear-gradient(45deg,#ff6b6b,#ff922b,#ffd43b);
padding:12px 35px;
display:inline-block;
border-radius:30px;
color:#000;
box-shadow:
0 5px 15px rgba(0,0,0,0.3),
0 0 20px rgba(255,214,59,0.8);
text-transform:uppercase;">
🚀 Career Tips
</h3>

<div id="careerSlider" class="carousel slide mt-5" data-bs-ride="carousel">

<div class="carousel-inner">

<!-- Tip 1 -->
<div class="carousel-item active">
<div class="card p-4 text-center tip-card"
style="
border-radius:22px;
background: linear-gradient(135deg,#667eea,#764ba2);
color:white;
max-width:650px;
margin:auto;
box-shadow:
0 10px 30px rgba(0,0,0,0.4),
0 0 25px rgba(102,126,234,0.7);
">
<h4 style="font-weight:700;">👤 Personal Details</h4>
<p style="font-size:16px; line-height:1.7;">
Enter your <b>name, email, and contact number</b> correctly.
Use a professional email and avoid mistakes.
</p>
</div>
</div>

<!-- Tip 2 -->
<div class="carousel-item">
<div class="card p-4 text-center tip-card"
style="
border-radius:22px;
background: linear-gradient(135deg,#00c6ff,#0072ff);
color:white;
max-width:650px;
margin:auto;
box-shadow:
0 10px 30px rgba(0,0,0,0.4),
0 0 25px rgba(0,114,255,0.7);
">
<h4 style="font-weight:700;">💻 Skills</h4>
<p style="font-size:16px; line-height:1.7;">
Add skills like <b>HTML, CSS, JavaScript, PHP</b> that you actually know.
Keep them relevant to your career.
</p>
</div>
</div>

<!-- Tip 3 -->
<div class="carousel-item">
<div class="card p-4 text-center tip-card"
style="
border-radius:22px;
background: linear-gradient(135deg,#f7971e,#ffd200);
color:#000;
max-width:650px;
margin:auto;
box-shadow:
0 10px 30px rgba(0,0,0,0.4),
0 0 25px rgba(255,210,0,0.7);
">
<h4 style="font-weight:700;">🎓 Qualification</h4>
<p style="font-size:16px; line-height:1.7;">
Choose correct qualification like <b>BCA, MCA, MSc</b>.
Ensure it matches your education.
</p>
</div>
</div>

<!-- Tip 4 -->
<div class="carousel-item">
<div class="card p-4 text-center tip-card"
style="
border-radius:22px;
background: linear-gradient(135deg,#ff6a00,#ee0979);
color:white;
max-width:650px;
margin:auto;
box-shadow:
0 10px 30px rgba(0,0,0,0.4),
0 0 25px rgba(238,9,121,0.7);
">
<h4 style="font-weight:700;">📊 Experience</h4>
<p style="font-size:16px; line-height:1.7;">
Select your level like <b>Fresher, 0–3 years, 4–6 years</b>.
This improves job recommendations.
</p>
</div>
</div>

<!-- Tip 5 -->
<div class="carousel-item">
<div class="card p-4 text-center tip-card"
style="
border-radius:22px;
background: linear-gradient(135deg,#43e97b,#38f9d7);
color:#000;
max-width:650px;
margin:auto;
box-shadow:
0 10px 30px rgba(0,0,0,0.4),
0 0 25px rgba(56,249,215,0.7);
">
<h4 style="font-weight:700;">✅ Complete Resume</h4>
<p style="font-size:16px; line-height:1.7;">
Fill all fields properly. Complete details improve your
<b>resume score</b> and job matching.
</p>
</div>
</div>

</div>

<button class="carousel-control-prev" type="button" data-bs-target="#careerSlider" data-bs-slide="prev">
<span class="carousel-control-prev-icon"></span>
</button>

<button class="carousel-control-next" type="button" data-bs-target="#careerSlider" data-bs-slide="next">
<span class="carousel-control-next-icon"></span>
</button>

</div>

</div>

<style>
.tip-card{
transition:0.35s ease;
}
.tip-card:hover{
transform: translateY(-6px) scale(1.03);
box-shadow:
0 15px 35px rgba(0,0,0,0.5),
0 0 35px rgba(255,255,255,0.3);
}
</style>
</div>
</div>

<!-- FOOTER -->
<div class="footer">
© 2026 SmartHire | Resume Analyzer & Job Recommendation System
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>