<?php
session_start();
require 'db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$success = "";
$error = "";

/* FETCH USER */
$stmt = $conn->prepare("SELECT fullname, email, password, profile_photo FROM users WHERE id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

/* SET SESSION PHOTO */
$_SESSION['profile_photo'] = $user['profile_photo'];

/* UPDATE PROFILE */
if(isset($_POST['update_profile'])){
    $name = $_POST['fullname'];
    $email = $_POST['email'];

    $stmt = $conn->prepare("UPDATE users SET fullname=?, email=? WHERE id=?");
    $stmt->bind_param("ssi", $name, $email, $user_id);

    if($stmt->execute()){
        $_SESSION['user_name'] = $name;
        $success = "Profile updated successfully!";
    }
}

/* CHANGE PASSWORD */
if(isset($_POST['change_password'])){
    $current = $_POST['current_password'];
    $new = $_POST['new_password'];
    $confirm = $_POST['confirm_password'];

    $pattern = "/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_])[^\s].*[^\s]$/";

    // 🔥 ALWAYS FETCH LATEST PASSWORD FROM DB
    $stmt = $conn->prepare("SELECT password FROM users WHERE id=?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    $db_password = $result['password'];

    // ✅ VERIFY HASHED PASSWORD
    if(!password_verify($current, $db_password)){
        $error = "❌ Current password is incorrect!";
    }
    elseif(!preg_match($pattern, $new) || strlen($new) < 8 || strlen($new) > 12){
        $error = "❌ Password must be 8-12 chars with uppercase, lowercase, number & symbol!";
    }
    elseif($new !== $confirm){
        $error = "❌ New passwords do not match!";
    }
    else{
        // ✅ HASH NEW PASSWORD
        $hashed_password = password_hash($new, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("UPDATE users SET password=? WHERE id=?");
        $stmt->bind_param("si", $hashed_password, $user_id);
        
        if($stmt->execute()){
            $success = "✅ Password changed successfully!";
        } else {
            $error = "❌ Something went wrong!";
        }
    }
}

/* UPLOAD PHOTO */
if(isset($_POST['upload_photo'])){
    if(isset($_FILES['photo']) && $_FILES['photo']['error']==0){

        $folder = "uploads/";
        if(!is_dir($folder)){
            mkdir($folder);
        }

        $filename = time() . "_" . basename($_FILES['photo']['name']);
        $target = $folder . $filename;

        $ext = strtolower(pathinfo($target, PATHINFO_EXTENSION));

        if(!in_array($ext, ['jpg','jpeg','png'])){
            $error = "Only JPG, JPEG, PNG allowed!";
        }
        elseif(move_uploaded_file($_FILES['photo']['tmp_name'], $target)){

            $stmt = $conn->prepare("UPDATE users SET profile_photo=? WHERE id=?");
            $stmt->bind_param("si", $target, $user_id);
            $stmt->execute();

            $_SESSION['profile_photo'] = $target;

            $success = "✅ Profile photo updated!";
        }
        else{
            $error = "❌ Upload failed!";
        }
    }
}

/* REMOVE PHOTO */
if(isset($_POST['remove_photo'])){
    if(!empty($user['profile_photo']) && file_exists($user['profile_photo'])){
        unlink($user['profile_photo']);
    }

    $stmt = $conn->prepare("UPDATE users SET profile_photo=NULL WHERE id=?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();

    $_SESSION['profile_photo'] = null;

    $success = "🗑 Photo removed!";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Profile</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background: linear-gradient(135deg,#4e73df,#1cc88a);
    color:white;
    font-family:sans-serif;
}

.card{
    background: rgba(255,255,255,0.1);
    backdrop-filter: blur(10px);
    border-radius:20px;
    padding:40px;
    margin-bottom:20px;
}

.profile-img{
    width:120px;
    height:120px;
    border-radius:50%;
    object-fit:cover;
    border:3px solid white;
}
</style>
</head>

<body>

<div class="container mt-5">

<h2 class="text-center">👤 𝗠𝘆 𝗣𝗿𝗼𝗳𝗶𝗹𝗲</h2>

<?php if($success): ?><div class="alert alert-success"><?php echo $success; ?></div><?php endif; ?>
<?php if($error): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>

<div class="row">

<!-- LEFT -->
<div class="col-md-4">
<div class="card text-center">

<?php
$photo = !empty($user['profile_photo']) 
? $user['profile_photo'] 
: "https://cdn-icons-png.flaticon.com/512/3135/3135715.png";
?>

<img src="<?php echo $photo; ?>" class="profile-img mb-2">

<h5><?php echo $user['fullname']; ?></h5>
<p><?php echo $user['email']; ?></p>

<form method="POST" enctype="multipart/form-data">
<input type="file" name="photo" class="form-control mb-2" required>
<button name="upload_photo" class="btn btn-warning w-100 mb-2">Upload</button>
</form>

<form method="POST">
<button name="remove_photo" class="btn btn-danger w-100">Remove</button>
</form>

</div>
</div>

<!-- RIGHT -->
<div class="col-md-8">

<div class="card">
<h5>Update Profile</h5>
<form method="POST">
<input type="text" name="fullname" class="form-control mb-2" value="<?php echo $user['fullname']; ?>" required>
<input type="email" name="email" class="form-control mb-2" value="<?php echo $user['email']; ?>" required>
<button name="update_profile" class="btn btn-success">Save</button>
</form>
</div>

<div class="card">
<h5>Change Password</h5>

<form method="POST">

<input type="password" name="current_password" class="form-control mb-2" placeholder="Current Password" required>

<input type="password" name="new_password" class="form-control mb-2"
placeholder="New Password"
minlength="8"
maxlength="12"
pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_])[^\s].*[^\s]$"
title="Password must be 8-12 chars, include uppercase, lowercase, number, symbol, no spaces at start/end"
required>

<input type="password" name="confirm_password" class="form-control mb-2" placeholder="Confirm Password" required>

<button name="change_password" class="btn btn-primary">Change Password</button>

</form>

</div>

</div>

</div>

<a href="dashboard.php" class="btn btn-light mt-3">⬅ Back</a>

</div>

</body>
</html>