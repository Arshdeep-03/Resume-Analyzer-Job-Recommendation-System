<!DOCTYPE html>
<html>
<head>
<title>Admin Panel - SmartHire</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    font-family:'Poppins',sans-serif;
    background:linear-gradient(to right,#4e73df,#1cc88a);
    color:white;
}

/* Navbar */
.navbar{
    background: rgba(0,0,0,0.3);
}

/* Hero */
.hero{
    padding:100px 0;
}

.hero h1{
    font-size:50px;
    font-weight:700;
}

/* Features */
.features{
    background:white;
    color:black;
    padding:80px 0;
    border-radius:50px 50px 0 0;
}

.box{
    padding:30px;
    border-radius:20px;
    background:#f8f9fc;
    transition:0.4s;
    box-shadow:0 10px 20px rgba(0,0,0,0.1);
}

.box:hover{
    transform:translateY(-10px);
    background:linear-gradient(45deg,#4e73df,#1cc88a);
    color:white;
}
</style>

</head>

<body>

<nav class="navbar navbar-dark">
<div class="container">

<h3>🚀 𝑺𝒎𝒂𝒓𝒕𝑯𝒊𝒓𝒆 𝑨𝒅𝒎𝒊𝒏</h3>

<div>
<a href="admin_login.php" class="btn btn-light me-2"><b>Login</b></a>
<a href="admin_register.php" class="btn btn-warning"><b>Register</b></a>
</div>

</div>
</nav>

<section class="hero">
<div class="container">
<div class="row align-items-center">

<div class="col-md-6">
<h1>Control Your Platform Smartly</h1>
<p>Admin panel to manage users, jobs, analytics and system securely.</p>

<a href="admin_register.php" class="btn btn-warning btn-lg me-3"><b>Get Started</b></a>
<a href="admin_login.php" class="btn btn-outline-light btn-lg"><b>Login</b></a>
</div>

<div class="col-md-6 text-center">
<img src="https://cdn-icons-png.flaticon.com/512/3064/3064197.png" style="max-width:400px;">
</div>

</div>
</div>
</section>

<section class="features text-center">
<div class="container">

<h2 class="mb-5 fw-bold">Admin Features</h2>

<div class="row g-4">

<div class="col-md-4">
<div class="box">
<h4>👥 Manage Users</h4>
<p>View, edit and delete users easily.</p>
</div>
</div>

<div class="col-md-4">
<div class="box">
<h4>📊 Dashboard Analytics</h4>
<p>Track performance and system growth.</p>
</div>
</div>

<div class="col-md-4">
<div class="box">
<h4>💼 Manage Jobs</h4>
<p>Create and control job listings.</p>
</div>
</div>

</div>

</div>
</section>

</body>
</html>