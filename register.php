<?php
session_start();
require 'db.php';

$message = '';

if(isset($_POST['register'])) {
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $password_input = $_POST['password'];

    // Password validation
    if(strlen($password_input) < 8 || strlen($password_input) > 12){
        $message = "Password must be between 8 and 12 characters.";
    }
    elseif($password_input !== trim($password_input)){
        $message = "Password cannot start or end with spaces.";
    }
    elseif(!preg_match('/[A-Z]/', $password_input)){
        $message = "Password must contain at least one uppercase letter.";
    }
    elseif(!preg_match('/[a-z]/', $password_input)){
        $message = "Password must contain at least one lowercase letter.";
    }
    elseif(!preg_match('/[0-9]/', $password_input)){
        $message = "Password must contain at least one number.";
    }
    elseif(!preg_match('/[\W_]/', $password_input)){
        $message = "Password must contain at least one symbol.";
    }
    else{
        $password = password_hash($password_input, PASSWORD_DEFAULT);

        // Check if email exists
        $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if($result->num_rows > 0){
            $message = "Email already registered!";
        } else {
            // Insert new user
            $stmt = $conn->prepare("INSERT INTO users (fullname,email,password) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $fullname, $email, $password);
            if($stmt->execute()){
                header("Location: login.php");
                exit();
            } else {
                $message = "Registration failed. Try again!";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SmartHire - Register</title>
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

/* ✅ Gradient Heading like login.php */
.card h2 {
    font-weight: 800;
    font-size: 2.5rem;
    text-align: center;
    color: transparent;
    background: linear-gradient(90deg, #4e73df, #1cc88a);
    background-clip: text;
    -moz-background-clip: text; /* Firefox */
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

/* Error message */
.message {
    color: #ffdd57;
    margin-bottom: 15px;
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
</style>
</head>
<body>
<div class="container d-flex justify-content-center align-items-center" style="height:100vh;">
<div class="card col-md-5">

    <!-- ✅ Gradient Heading -->
    <h2>Register Here</h2>

    <?php if($message){ echo '<p class="message text-center">'.$message.'</p>'; } ?>

    <form method="POST" action="">
        <div class="mb-3">
            <input type="text" name="fullname" class="form-control" placeholder="Full Name" required>
        </div>
        <div class="mb-3">
            <input type="email" name="email" class="form-control" placeholder="Email Address" required>
        </div>
        <div class="mb-3">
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
        </div>
        <div class="d-grid">
            <button type="submit" name="register" class="btn btn-primary btn-lg">Register</button>
        </div>
       <p class="text-center mt-3">
    Remember your password? 
    <a href="login.php" class="login-link">Login here</a>
</p>
    </form>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>