```php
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
<title>Contact Us - SmartHire</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Google Font -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

<!-- Animate.css -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

<style>

body{
    font-family:'Poppins',sans-serif;
    background: linear-gradient(135deg, #4e73df, #1cc88a);
    color:#e5e7eb;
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

/* CONTACT BOX */
.contact-box{
    background:#111827;
    padding:20px;
    border-radius:10px;
    border-left:4px solid #38bdf8;
    margin-bottom:15px;
}
.contact-name{
    font-weight:600;
    color:#f8fafc;
}
.contact-info{
    color:#94a3b8;
    font-size:14px;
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
            <li class="nav-item"><a class="nav-link active" href="contact.php">Contact Us</a></li>
            <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
        </ul>
    </div>
</div>
</nav>

<div class="container main">

<!-- MESSAGE -->
<h2 class="heading">Contact Us</h2>
<div class="card-pro">
<p>
If you have any queries or suggestions regarding our system, feel free to contact us.
</p>
</div>

<!-- CONTACT DETAILS -->
<h2 class="heading">Our Team Contacts</h2>

<div class="row">

<div class="col-md-6">
<div class="contact-box">
<div class="contact-name">Arshdeep Kaur</div>
<div class="contact-info">📧 arsh@gmail.com</div>
<div class="contact-info">📞 9876543211</div>
</div>
</div>

<div class="col-md-6">
<div class="contact-box">
<div class="contact-name">Jasleen Kaur</div>
<div class="contact-info">📧 jasleen@gmail.com</div>
<div class="contact-info">📞 9876543212</div>
</div>
</div>

</div>

</div>

<!-- FOOTER -->
<div class="footer">
© 2026 SmartHire | Resume Analyzer & Job Recommendation System
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

