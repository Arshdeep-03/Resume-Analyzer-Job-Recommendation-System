<?php
require 'db.php';
$message = '';

if(isset($_POST['check_email'])){
    $email = $_POST['email'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
    $stmt->bind_param("s",$email);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows > 0){
        header("Location: reset_password.php?email=".$email);
        exit();
    } else {
        $message = "Email not found!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Forgot Password</title>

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

</style>

</head>
<body>

<div class="card col-md-4">

<h3 class="text-center mb-4">Forgot Password</h3>

<?php if($message){ ?>
<div class="alert alert-danger text-center"><?php echo $message; ?></div>
<?php } ?>

<form method="POST">

<input type="email" name="email" class="form-control mb-3" placeholder="Enter your registered email" required>

<button type="submit" name="check_email" class="btn btn-custom w-100">
Continue
</button>

</form>

</div>

</body>
</html>