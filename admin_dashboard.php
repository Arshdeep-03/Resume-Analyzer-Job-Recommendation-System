<?php
session_start();
require 'db.php';

if(!isset($_SESSION['admin_id'])){
    header("Location: admin_login.php");
    exit();
}

// Stats
$users = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM users"))['total'];
$admins = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM admin"))['total'];
$applications = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM applications"))['total'];
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;600&family=Orbitron:wght@500&display=swap" rel="stylesheet">

<style>

body{
    margin:0;
    height:100vh;
    overflow:hidden;
    font-family:'Poppins',sans-serif;
    background: linear-gradient(135deg, #eef2ff, #c7d2fe, #475569);
    background-attachment: fixed;
}

/* NAVBAR */
.navbar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:20px 50px;
    background:linear-gradient(90deg,#ffffff,#e0f2fe);
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

/* WELCOME TEXT */
.welcome{
    font-size:26px;
    font-weight:600;
    color:#1e293b;
}

/* ADMIN NAME */
.admin-name{
    font-family:'Orbitron',sans-serif;
    font-size:20px;
    font-weight:700;
    background:linear-gradient(90deg,#6366f1,#06b6d4);
    color:transparent;
    background-clip:text;
    text-shadow:0 0 10px rgba(99,102,241,0.5);
}

/* RIGHT SIDE */
.right{
    display:flex;
    align-items:center;
    gap:20px;
}

/* LOGOUT BUTTON */
.logout{
    padding:10px 22px;
    border-radius:50px;
    background:linear-gradient(45deg,#ef4444,#f97316);
    text-decoration:none;
    color:white;
    font-weight:600;
    transition:0.3s;
}
.logout:hover{
    transform:scale(1.08);
    box-shadow:0 0 15px #ef4444;
}

/* MAIN */
.container{
    height:calc(100vh - 80px);
    display:flex;
    flex-direction:column;
    justify-content:center;
    align-items:center;
}

/* CARDS */
.grid{
    display:flex;
    gap:30px;
    flex-wrap:wrap;
    justify-content:center;
}

/* CARD */
.card{
    width:240px;
    padding:30px;
    border-radius:20px;
    background:linear-gradient(135deg,#ffffff,#f1f5f9);
    text-align:center;
    box-shadow:0 10px 25px rgba(0,0,0,0.1);
    transition:0.3s;
}

.card:hover{
    transform:translateY(-8px) scale(1.05);
}

/* CARD TEXT */
.card h4{
    color:#64748b;
}

.card h2{
    font-size:36px;
    color:#0f172a;
    margin-top:10px;
}

/* BUTTONS */
.actions{
    margin-top:40px;
    display:flex;
    gap:25px;
}

/* BUTTON STYLE */
.btn{
    padding:14px 30px;
    border-radius:50px;
    text-decoration:none;
    font-weight:600;
    color:white;
    transition:0.3s;
}

/* BUTTON COLORS */
.btn-app{
    background:linear-gradient(45deg,#06b6d4,#3b82f6);
}
.btn-job{
    background:linear-gradient(45deg,#f59e0b,#ef4444);
}

/* HOVER */
.btn:hover{
    transform:scale(1.08);
    box-shadow:0 10px 25px rgba(0,0,0,0.2);
}

.btn-app:hover{
    box-shadow:0 0 15px #06b6d4;
}
.btn-job:hover{
    box-shadow:0 0 15px #ef4444;
}

</style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">

    <div class="welcome">
        🚀 𝑾𝑬𝑳𝑪𝑶𝑴𝑬 𝑻𝑶 𝑨𝑫𝑴𝑰𝑵 𝑫𝑨𝑺𝑯𝑩𝑶𝑨𝑹𝑫
    </div>

    <div class="right">
        <div class="admin-name">
            <?php echo $_SESSION['admin_name']; ?>
        </div>

        <a href="admin_logout.php" class="logout">Logout</a>
    </div>

</div>

<!-- MAIN -->
<div class="container">

    <!-- CARDS -->
    <div class="grid">

        <div class="card">
            <h3><b>Total Users</b></h3>
            <h2><?php echo $users; ?></h2>
        </div>

        <div class="card">
            <h3><b>Total Admins</b></h3>
            <h2><?php echo $admins; ?></h2>
        </div>

        <div class="card">
            <h3><b> Applications</b></h3>
            <h2><?php echo $applications; ?></h2>
        </div>

    </div>

    <!-- BUTTONS -->
    <div class="actions">
        <a href="admin_applications.php" class="btn btn-app">📄 View Applications</a>
        <a href="manage_jobs.php" class="btn btn-job">💼 Manage Jobs</a>
    </div>

</div>

</body>
</html>