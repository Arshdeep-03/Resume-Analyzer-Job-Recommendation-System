<?php
session_start();
require 'db.php';

$message = '';

if($_SERVER['REQUEST_METHOD'] === 'POST'){

$email = trim($_POST['email']);
$password = trim($_POST['password']);

$stmt = $conn->prepare("SELECT * FROM admin WHERE email=?");
$stmt->bind_param("s",$email);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows > 0){

$admin = $result->fetch_assoc();

if(password_verify($password,$admin['password'])){
$_SESSION['admin_id']=$admin['id'];
$_SESSION['admin_name']=$admin['fullname'];

header("Location: admin_dashboard.php");
exit();

}else{
$message="Incorrect password!";
}

}else{
$message="Email not registered!";
}
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    font-family:'Poppins',sans-serif;
    background:linear-gradient(135deg,#4e73df,#1cc88a);
    height:100vh;
}
.card{
    padding:40px;
    border-radius:20px;
    box-shadow:0 15px 25px rgba(0,0,0,0.3);
}
h2{
    text-align:center;
    font-weight:800;
    background:linear-gradient(90deg,#4e73df,#1cc88a);
    color:transparent;
    background-clip:text;
}
.message{
    background:linear-gradient(135deg,#ff4d4f,#b71c1c);
    color:white;
    padding:10px;
    border-radius:10px;
    text-align:center;
}
.btn-primary{
    background:linear-gradient(45deg,#4e73df,#1cc88a);
    border:none;
}
/* Register Link */
.register-link {
    color: #38bdf8;
    text-decoration: none;
    font-weight: 600;
    font-size: 15px;
    position: relative;
}
.register-link::after {
    content: "";
    position: absolute;
    width: 0%;
    height: 2px;
    left: 0;
    bottom: -2px;
    background: #38bdf8;
    transition: 0.3s;
}
.register-link:hover::after {
    width: 100%;
}
/* Forgot Password */
.forgot-link{
    color: #38bdf8;
    text-decoration: none;
    font-weight: 600;
    font-size: 14px;
    padding: 5px 12px;
    border: 2px solid #38bdf8;
    border-radius: 20px;
    transition: all 0.3s ease;
}
.forgot-link:hover{
    color: #ffffff;
    background: linear-gradient(45deg, #1cc88a, #4e73df);
}
</style>
</head>

<body>

<div class="container d-flex justify-content-center align-items-center" style="height:100vh;">
<div class="card col-md-5">

<h2>Admin Login</h2>

<?php if($message){ echo "<div class='message mb-3'>$message</div>"; } ?>

<form method="POST">

<input type="email" name="email" class="form-control mb-3" placeholder="Email" required>
<input type="password" name="password" class="form-control mb-3" placeholder="Password" required>

 <div class="text-end mb-3">
            <a href="forgot_password.php" class="forgot-link">Forgot Password?</a>
        </div>

<div class="d-grid">
<button class="btn btn-primary btn-lg">Login</button>
</div>

<p class="text-center mt-3">
No account? <a href="admin_register.php" class="register-link">Register here</a>
</p>

</form>

</div>
</div>

</body>
</html>