<?php
session_start();

/* USER LOGOUT CONFIRM */
if(isset($_POST['confirm_logout'])){
    session_unset();
    session_destroy();
    header("Location: index.php"); // user goes to homepage
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>User Logout</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;600&family=Orbitron:wght@500&display=swap" rel="stylesheet">

<style>

body{
    margin:0;
    font-family:Poppins;
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background: linear-gradient(135deg, #4e73df, #1cc88a);
}

/* BOX */
.logout-box{
    background:white;
    padding:40px;
    border-radius:20px;
    text-align:center;
    box-shadow:0 15px 40px rgba(0,0,0,0.2);
    width:360px;
}

/* TITLE */
.title{
    font-family: 'Orbitron', sans-serif;
    font-size:22px;
    margin-bottom:15px;
    color:#111;
}

/* MESSAGE */
.msg{
    font-size:16px;
    margin-bottom:25px;
    color:#555;
}

/* BUTTONS */
.btn{
    padding:12px 25px;
    border:none;
    border-radius:25px;
    cursor:pointer;
    color:white;
    font-weight:600;
    margin:5px;
    transition:0.3s;
}

/* LOGOUT */
.logout-btn{
    background:linear-gradient(45deg,#ef4444,#dc2626);
}

/* CANCEL */
.cancel-btn{
    background:linear-gradient(45deg,#6366f1,#06b6d4);
    text-decoration:none;
    display:inline-block;
}

/* HOVER EFFECT */
.btn:hover{
    transform:scale(1.1);
    box-shadow:0 0 20px rgba(0,0,0,0.3);
}

</style>
</head>

<body>

<div class="logout-box">

    <div class="title">⚠️ 𝗟𝗢𝗚𝗢𝗨𝗧 𝗖𝗢𝗡𝗙𝗜𝗥𝗠𝗔𝗧𝗜𝗢𝗡</div>

    <div class="msg">
        Are you sure you want to logout from your account?
    </div>

    <!-- LOGOUT -->
    <form method="POST" style="display:inline;">
        <button type="submit" name="confirm_logout" class="btn logout-btn">
            🚪 Logout
        </button>
    </form>

    <!-- CANCEL -->
    <a href="dashboard.php" class="btn cancel-btn">
        ❌ Cancel
    </a>

</div>

</body>
</html>
