<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SmartHire - Resume Analyzer & Job Portal</title>

<!-- Bootstrap CDN -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Google Font -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>
body{
    font-family: 'Poppins', sans-serif;
    margin:0;
    padding:0;
    background: linear-gradient(to right, #4e73df, #1cc88a);
    color: white;
}

/* Navbar */
.navbar{
    background: rgba(0,0,0,0.3);
    backdrop-filter: blur(10px);
}

.navbar-brand{
    font-size: 28px;
    font-weight: bold;
    color: #fff !important;
}

.logo-icon{
    font-size: 30px;
    margin-right: 8px;
}

/* Hero Section */
.hero{
    padding: 100px 0;
}

.hero h1{
    font-size: 55px;
    font-weight: 700;
}

.hero p{
    font-size: 20px;
    margin-top: 20px;
}

.hero-btn{
    margin-top: 30px;
}

/* Features Section */
.features{
    background: #fff;
    color: #333;
    padding: 80px 0;
    border-top-left-radius: 60px;
    border-top-right-radius: 60px;
}

.feature-box{
    background: #f8f9fc;
    padding: 30px;
    border-radius: 20px;
    transition: 0.4s;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}

.feature-box:hover{
    transform: translateY(-10px);
    background: linear-gradient(45deg,#4e73df,#1cc88a);
    color: white;
}

.feature-icon{
    font-size: 40px;
    margin-bottom: 15px;
}

.footer{
    background: #222;
    color: white;
    padding: 15px;
    text-align: center;
}

</style>

</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container">

    <!-- Logo -->
    <a class="navbar-brand" href="#">
      <span class="logo-icon"> 🚀</span>𝑺𝒎𝒂𝒓𝒕𝑯𝒊𝒓𝒆</a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
      <div>
        <a href="login.php" class="btn btn-light me-2"><b>Login</b></a>
        <a href="register.php" class="btn btn-warning"><b>Register</b></a>
      </div>
    </div>

  </div>
</nav>

<!-- HERO SECTION -->
<section class="hero">
<div class="container">
<div class="row align-items-center">

<div class="col-md-6">
    <h1>Build Smarter Resumes. <br> Get Better Jobs.</h1>
    <p>
        SmartHire analyzes your resume, calculates your score, 
        and recommends the best jobs based on your skills.
    </p>
    <div class="hero-btn">
        <a href="register.php" class="btn btn-warning btn-lg me-3"><b>Get Started</b></a>
        <a href="login.php" class="btn btn-outline-light btn-lg"><b>Login</b></a>
    </div>
</div>

<div class="col-md-6 text-center">
    <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" 
         alt="Resume Image" 
         class="img-fluid" 
         style="max-width:400px;">
</div>

</div>
</div>
</section>

<!-- FEATURES SECTION -->
<section class="features">
<div class="container text-center">
<h2 class="mb-5 fw-bold">Why Choose SmartHire?</h2>

<div class="row g-4">

<div class="col-md-4">
    <div class="feature-box">
        <div class="feature-icon">📊</div>
        <h4>Resume Score Analysis</h4>
        <p>Get instant resume score and detailed suggestions to improve your profile.</p>
    </div>
</div>

<div class="col-md-4">
    <div class="feature-box">
        <div class="feature-icon">💼</div>
        <h4>Smart Job Matching</h4>
        <p>Automatically match your skills with the best job opportunities.</p>
    </div>
</div>

<div class="col-md-4">
    <div class="feature-box">
        <div class="feature-icon">📈</div>
        <h4>Career Growth Insights</h4>
        <p>Track your improvement and discover trending skills in the job market.</p>
    </div>
</div>

</div>
</div>
</section>

<!-- FOOTER -->
<div class="footer">
© 2026 SmartHire | Resume Analyzer & Job Recommendation System
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>


</body>
</html>