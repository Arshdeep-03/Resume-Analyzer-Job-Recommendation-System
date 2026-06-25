<?php
require 'db.php';

$email = $_GET['email'] ?? '';
$message = '';

if(isset($_POST['reset_password'])){

    $password_input = $_POST['password'];
    $confirm = $_POST['confirm_password'];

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
    elseif($password_input !== $confirm){
        $message = "Passwords do not match.";
    }
    else {
        $hash = password_hash($password_input, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE users SET password=? WHERE email=?");
        $stmt->bind_param("ss", $hash, $email);

        if($stmt->execute()){
    $message = 'Password updated successfully. <a href="login.php" class="login-link">Login Now</a>';
} else {
    $message = "Failed to update password. Try again.";
}
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Reset Password</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{
    font-family:Poppins;
    background: linear-gradient(135deg,#4e73df,#1cc88a);
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}
.card{
    padding:40px;
    border-radius:20px;
    box-shadow:0 15px 25px rgba(0,0,0,0.3);
}
.btn-custom{
    background:linear-gradient(45deg,#4e73df,#1cc88a);
    border:none;
    color:white;
    font-weight:600;
    padding:12px;
    border-radius:10px;
}
.btn-custom:hover{
    background:linear-gradient(45deg,#1cc88a,#4e73df);
}
.message {
    color: #ffdd57;
    margin-bottom: 15px;
}
/* Login Now Link Style */
.login-link {
    color: #38bdf8;          /* Sky blue */
    text-decoration: none;
    font-weight: 600;
    font-size: 15px;
    position: relative;
    transition: all 0.3s ease;
}

/* Animated underline */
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
    color: #1e3a8a;          /* Dark blue */
}

.login-link:hover::after {
    width: 100%;
}
</style>
</head>
<body>

<div class="card col-md-4">

<h3 class="text-center mb-4">Reset Password</h3>

<?php if($message){ ?>
<div class="alert alert-info text-center"><?php echo $message; ?></div>
<?php } ?>

<form method="POST">
    <input 
        type="password" 
        name="password" 
        class="form-control mb-3" 
        placeholder="New Password" 
        minlength="8"
        maxlength="12"
        pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_])[^\s].*[^\s]$"
        title="Password must be 8-12 characters, include uppercase, lowercase, number, symbol, and cannot start or end with spaces."
        required>

    <input 
        type="password" 
        name="confirm_password" 
        class="form-control mb-3" 
        placeholder="Confirm Password" 
        required>

    <button type="submit" name="reset_password" class="btn btn-custom w-100">
        Update Password
    </button>
</form>

</div>

</body>
</html>