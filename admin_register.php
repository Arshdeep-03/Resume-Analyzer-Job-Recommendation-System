<?php
session_start();
require 'db.php';

$message = '';

if(isset($_POST['register'])) {

    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $password_input = $_POST['password'];

    // Password validation
    if(strlen($password_input) < 8 || strlen($password_input) > 12){
        $message = "Password must be between 8 and 12 characters.";
    }
    elseif($password_input !== trim($password_input)){
        $message = "No spaces at start/end.";
    }
    elseif(!preg_match('/[A-Z]/', $password_input)){
        $message = "Add uppercase letter.";
    }
    elseif(!preg_match('/[a-z]/', $password_input)){
        $message = "Add lowercase letter.";
    }
    elseif(!preg_match('/[0-9]/', $password_input)){
        $message = "Add number.";
    }
    elseif(!preg_match('/[\W_]/', $password_input)){
        $message = "Add symbol.";
    }
    else{

        $password = password_hash($password_input, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("SELECT id FROM admin WHERE email=?");
        $stmt->bind_param("s",$email);
        $stmt->execute();
        $result = $stmt->get_result();

        if($result->num_rows > 0){
            $message = "Admin already exists!";
        } else {

            $stmt = $conn->prepare("INSERT INTO admin (fullname,email,password) VALUES (?,?,?)");
            $stmt->bind_param("sss",$fullname,$email,$password);

            if($stmt->execute()){
                header("Location: admin_login.php");
                exit();
            } else {
                $message = "Registration failed!";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Register</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    font-family:'Poppins',sans-serif;
    background:linear-gradient(135deg,#4e73df,#1cc88a);
    height:100vh;
}
.card{
    border-radius:20px;
    padding:40px;
    box-shadow:0 15px 25px rgba(0,0,0,0.3);
}
h2{
    text-align:center;
    font-weight:800;
    background:linear-gradient(90deg,#4e73df,#1cc88a);
    color:transparent;
    background-clip:text;
}
input{
    border-radius:15px !important;
    padding:15px !important;
}
.btn-primary{
    background:linear-gradient(45deg,#4e73df,#1cc88a);
    border:none;
    transition:0.3s;
}
.btn-primary:hover{
    transform:scale(1.05);
}
.message{
    background:#ff4d4f;
    color:white;
    padding:10px;
    border-radius:10px;
    text-align:center;
}
/* Login Here Link Style */
.login-link {
    color: #38bdf8;
    text-decoration: none;
    font-weight: 600;
    font-size: 15px;
    position: relative;
    transition: all 0.3s ease;
}
.login-link::after {
    content: "";
    position: absolute;
    width: 0%;
    height: 2px;
    left: 0;
    bottom: -2px;
    background: #38bdf8;
    transition: 0.3s;
}
.login-link:hover {
    color: #1e3a8a;
}
.login-link:hover::after {
    width: 100%;
}
/* Inputs */
input.form-control {
    border-radius: 15px;
    padding: 15px;
}
</style>
</head>

<body>

<div class="container d-flex justify-content-center align-items-center" style="height:100vh;">
<div class="card col-md-5">

<h2>Admin Register</h2>

<?php if($message){ echo "<div class='message mb-3'>$message</div>"; } ?>

<form method="POST">

<input type="text" name="fullname" class="form-control mb-3" placeholder="Full Name" required>
<input type="email" name="email" class="form-control mb-3" placeholder="Email Address" required>

 <input 
            type="password" 
            name="password" 
            class="form-control" 
            placeholder="Password" 
            minlength="8"
            maxlength="12"
            pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_])[^\s].*[^\s]$"
            title="Password must be 8-12 characters, include uppercase, lowercase, number, symbol, and cannot start or end with spaces."
            required>
            <br>

<button name="register" class="btn btn-primary w-100">Register</button>

<p class="text-center mt-3">
Already admin? <a href="admin_login.php" class="login-link">Login here</a>
</p>

</form>

</div>
</div>

</body>
</html>