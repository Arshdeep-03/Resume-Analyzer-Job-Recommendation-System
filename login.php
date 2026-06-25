<?php
session_start();
require 'db.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

$message = '';

if($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $sql);

    if($result && mysqli_num_rows($result) > 0){

        $user = mysqli_fetch_assoc($result);

        if(password_verify($password, $user['password'])){
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['fullname'];

            header("Location: dashboard.php");
            exit();
        } else {
            $message = "Incorrect password!";
        }

    } else {
        $message = "Email not registered!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SmartHire - Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>
body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #4e73df, #1cc88a);
    height: 100vh;
}

/* Card */
.card {
    border-radius: 20px;
    box-shadow: 0 15px 25px rgba(0,0,0,0.3);
    padding: 40px;
}

/* ✅ Professional Gradient Login Heading (no webkit) */
.card h2 {
    font-weight: 800;
    font-size: 2.5rem;
    text-align: center;
    color: #fff; /* fallback */
    background: linear-gradient(90deg, #4e73df, #1cc88a);
    color: transparent;
    background-clip: text;
    -moz-background-clip: text; /* Firefox support */
    text-shadow: 1px 1px 5px rgba(0,0,0,0.2);
    margin-bottom: 40px;
}

/* Button */
.btn-primary {
    background: linear-gradient(45deg, #4e73df, #1cc88a);
    border: none;
}
.btn-primary:hover {
    background: linear-gradient(45deg, #1cc88a, #4e73df);
}

/* Inputs */
input.form-control {
    border-radius: 15px;
    padding: 15px;
}

/* ✅ Red Gradient Error Message */
.message {
    background: linear-gradient(135deg, #ff4d4f, #b71c1c);
    color: #fff;
    padding: 12px;
    border-radius: 10px;
    text-align: center;
    font-weight: 500;
    box-shadow: 0 5px 15px rgba(183, 28, 28, 0.4);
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
</style>
</head>

<body>

<div class="container d-flex justify-content-center align-items-center" style="height:100vh;">
<div class="card col-md-5">

    <!-- ✅ Stylish Gradient Heading -->
    <h2>Login</h2>

    <!-- ✅ ERROR MESSAGE -->
    <?php if(!empty($message)){ ?>
        <div class="message mb-3" id="errorBox">
            <?php echo $message; ?>
        </div>
    <?php } ?>

    <form method="POST">
        <div class="mb-3">
            <input type="email" name="email" class="form-control input-field" placeholder="Email Address" required>
        </div>

        <div class="mb-3">
            <input type="password" name="password" class="form-control input-field" placeholder="Password" required>
        </div>

        <div class="text-end mb-3">
            <a href="forgot_password.php" class="forgot-link">Forgot Password?</a>
        </div>

        <div class="d-grid">
            <button type="submit" class="btn btn-primary btn-lg">Login</button>
        </div>

        <p class="text-center mt-3">
            Don't have an account? 
            <a href="register.php" class="register-link">Register here</a>
        </p>
    </form>

</div>
</div>

<script>
// ✅ Hide error when user starts typing
const inputs = document.querySelectorAll('.input-field');
const errorBox = document.getElementById('errorBox');

inputs.forEach(input => {
    input.addEventListener('input', () => {
        if(errorBox){
            errorBox.style.display = 'none';
        }
    });
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>