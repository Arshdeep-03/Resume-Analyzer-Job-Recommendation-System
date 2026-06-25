<?php
session_start();
require 'db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_name = $_SESSION['user_name'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Upload Resume - SmartHire</title>

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- Google Font -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
<!-- Animate.css -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

<style>
body {
    font-family: 'Poppins', sans-serif;
    margin: 0;
    background: linear-gradient(135deg, #4e73df, #1cc88a);
    color: #fff;
}

/* NAVBAR */
.navbar {
    background: rgba(0,0,0,0.5);
    backdrop-filter: blur(12px);
    padding: 10px 20px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.2);
}
.navbar-brand {
    font-size: 28px;
    font-weight: 700;
    color: #fff !important;
}
.navbar-brand span {
    font-size: 36px;
    margin-right: 10px;
    animation: bounce 2s infinite;
}
.navbar-nav .nav-link {
    font-weight: 600;
    margin-right: 12px;
    border-radius: 12px;
    padding: 8px 18px;
    color: #fff !important;
    background: linear-gradient(45deg, #ff6b6b, #f06595);
    transition: 0.4s;
}
.navbar-nav .nav-link:hover {
    background: linear-gradient(45deg, #ff922b, #ffd43b);
    color: #000 !important;
    transform: scale(1.1);
    box-shadow: 0 5px 15px rgba(0,0,0,0.3);
}

/* SIDEBAR */
.sidebar {
    position: fixed;
    top: 70px;
    left: 0;
    width: 260px;
    height: 100%;
    background: linear-gradient(180deg,#1cc88a,#4e73df);
    padding: 30px 20px;
    box-shadow: 5px 0 15px rgba(0,0,0,0.2);
    border-radius: 0 20px 20px 0;
}
.profile {
    text-align: center;
    margin-bottom: 30px;
}
.profile img {
    width: 100px;
    border-radius: 50%;
    margin-bottom: 10px;
    border: 4px solid #fff;
    box-shadow: 0 0 20px #ffd43b;
    animation: glow 2.5s ease-in-out infinite alternate;
}
@keyframes glow {
    0% { box-shadow: 0 0 10px #ffd43b; }
    50% { box-shadow: 0 0 25px #ff4b5c; }
    100% { box-shadow: 0 0 10px #ffd43b; }
}
.profile h5 {
    font-weight: 700;
    color: #fff;
}
.sidebar a {
    display: block;
    padding: 12px;
    margin-bottom: 10px;
    border-radius: 12px;
    text-decoration: none;
    color: #fff;
    font-weight: 600;
    transition: 0.3s;
}
.sidebar a:hover {
    background: linear-gradient(45deg,#ff4b5c,#ffd43b);
    color: #000;
    transform: scale(1.05);
    box-shadow: 0 5px 15px rgba(0,0,0,0.3);
}

/* MAIN CONTENT */
.main-content {
    margin-left: 270px;
    padding: 100px 50px 50px 50px;
    text-align: center;
}

/* UPLOAD RESUME SECTION */
.upload-section {
    background: rgba(255,255,255,0.1);
    backdrop-filter: blur(15px);
    border-radius: 20px;
    padding: 40px 30px;
    max-width: 600px;
    margin: auto;
    box-shadow: 0 0 25px rgba(255,255,255,0.4);
    animation: float 3s ease-in-out infinite;
}

.upload-section h2 {
    font-weight: 700;
    margin-bottom: 15px;
    color: #fff;
    text-shadow: 2px 2px 15px rgba(0,0,0,0.4);
}

.upload-section p {
    font-size: 16px;
    margin-bottom: 25px;
    color: #f5f5f5;
}

.upload-section input[type="file"] {
    display: block;
    margin: 20px auto;
    padding: 12px;
    border-radius: 12px;
    border: none;
    width: 80%;
    background: linear-gradient(45deg,#ff4b5c,#ff758f);
    color: #fff;
    font-weight: 600;
    cursor: pointer;
    box-shadow: 0 5px 15px rgba(0,0,0,0.3);
    transition: 0.4s;
}
.upload-section input[type="file"]:hover {
    background: linear-gradient(45deg,#ff922b,#ffd43b);
    color: #000;
    transform: scale(1.05);
}

.upload-section button {
    background: linear-gradient(45deg,#1cc88a,#4e73df);
    color: #fff;
    font-weight: 700;
    padding: 12px 30px;
    border-radius: 12px;
    border: none;
    cursor: pointer;
    box-shadow: 0 5px 20px rgba(0,0,0,0.4);
    transition: 0.4s;
    margin-top: 15px;
}
.upload-section button:hover {
    background: linear-gradient(45deg,#ffd43b,#ff4b5c);
    color: #000;
    transform: scale(1.08);
    box-shadow: 0 8px 25px rgba(0,0,0,0.5), 0 0 15px #ffd43b, 0 0 25px #ff4b5c;
}

@keyframes float {
    0% { transform: translateY(0px); }
    50% { transform: translateY(-10px); }
    100% { transform: translateY(0px); }
}

/* INLINE ERROR MESSAGE */
.field-error {
    color: #ff4b5c;
    font-size: 14px;
    margin-top: 5px;
    display: none;
}
</style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
<div class="container">
    <a class="navbar-brand" href="#"><span>🚀</span> 𝑺𝒎𝒂𝒓𝒕𝑯𝒊𝒓𝒆</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavTop">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse justify-content-end" id="navbarNavTop">
        <ul class="navbar-nav">
            <li class="nav-item"><a class="nav-link" href="dashboard.php">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="uploadresume.php">Create Resume</a></li>
            <li class="nav-item"><a class="nav-link" href="about.php">About Us</a></li>
            <li class="nav-item"><a class="nav-link" href="contact.php">Contact Us</a></li>
            <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
        </ul>
    </div>
</div>
</nav>

<!-- LEFT SIDEBAR -->
<div class="sidebar">
    <div class="profile">
        <?php
$photo = !empty($_SESSION['profile_photo']) 
? $_SESSION['profile_photo'] 
: "https://cdn-icons-png.flaticon.com/512/3135/3135715.png";
?>

<img src="<?php echo $photo; ?>" width="100" style="border-radius:50%;">
        <h5><?php echo $user_name; ?></h5>
    </div>
   <a href="profile.php">👤 My Profile</a>
    <a href="jobs.php">📊 Application Tracker</a>
    
</div>

<!-- MAIN CONTENT -->
<div class="main-content">
<div class="upload-section animate__animated animate__fadeIn" style="padding:60px 40px; max-width:700px;">

<h2 style="
font-weight:800;
font-size:36px;
color:#fff;
text-shadow: 2px 2px 15px rgba(0,0,0,0.5);
padding:15px 25px;
border:3px solid #ffd43b;
border-radius:15px;
box-shadow: 0 0 20px rgba(255,213,59,0.7);
background: rgba(0,0,0,0.2);
display:inline-block;
margin-bottom:30px;
">
📄 Create Your Resume
</h2>

<p style="
font-size:18px;
line-height:1.8;
color:#f5f5f5;
margin-bottom:30px;
">
Boost your chances of landing your dream job!
Fill in your details to create your resume step by step.
SmartHire will analyze your resume, provide a score to evaluate its effectiveness, and recommend jobs that match your skills.
Make sure your resume clearly highlights your skills and experience.
</p>

<form id="resumeForm" action="process_upload.php" method="POST" onsubmit="return validateForm();">

    <!-- Name -->
    <input type="text" name="name" placeholder="Full Name" class="form-control mb-3" required>
    <div class="field-error">Please fill out your Name.</div>

    <!-- Email -->
    <input type="email" name="email" placeholder="Email Address" class="form-control mb-3" required>
    <div class="field-error">Please fill out your Email.</div>

    <!-- Phone -->
    <input type="text" name="phone" placeholder="Phone Number" class="form-control mb-3" required>
    <div class="field-error">Please fill out your Phone Number.</div>

    <!-- Location -->
    <input list="locations" name="address" placeholder="Select or type location" class="form-control mb-3" required>
    <datalist id="locations">
        <option value="Amritsar, Punjab">
        <option value="Delhi, India">
        <option value="Noida, Uttar Pradesh">
        <option value="Greater Noida, Uttar Pradesh">
        <option value="Mumbai, Maharashtra">
        <option value="Pune, Maharashtra">
        <option value="Gurgaon, Haryana, India">
        <option value="Bangalore, Karnataka, India">
        <option value="Hyderabad, Telangana, India">
        <option value="Chennai, Tamil Nadu, India">
        <option value="Jaipur, Rajasthan, India">
        <option value="Goa, India">
        <option value="Chandigarh, India">
        <option value="Ludhiana, Punjab, India">
        <option value="Jalandhar, Punjab, India">
    </datalist>
    <div class="field-error">Please select your Location.</div>

    <!-- LinkedIn (optional) -->
    <input type="text" name="linkedin" placeholder="LinkedIn     Profile URL" class="form-control mb-3">

    <!-- Qualification -->
    <input list="qualifications" name="qualification" placeholder="Select Qualification" class="form-control mb-3" required>
    <datalist id="qualifications">
        <option value="BCA - Bachelor of Computer Applications">
        <option value="MCA - Master of Computer Applications">
        <option value="BSc - BSc Computer Science">
        <option value="MSc - MSc Computer Science">
        <option value="BA - Bachelor of Arts">
        <option value="BBA - Bachelor of Business Administration">
        <option value="BCom - Bachelor of Commerce">
        <option value="MBA - Master of Business Administration">
        <option value="BTech - Bachelor of Technology">
        <option value="MTech - Master of Technology">
        <option value="BE - Bachelor of Engineering">
        <option value="ME - Master of Engineering">
        <option value="BHM - Bachelor of Hotel Management">
        <option value="MHM - Master of Hotel Management">
        <option value="CA - Chartered Accountant">
    </datalist>
    <div class="field-error">Please select your Qualification.</div>

    <!-- Skills -->
    <textarea name="skills" placeholder="Enter Skills (comma separated e.g. HTML, CSS, JavaScript, PHP)" class="form-control mb-3" required></textarea>
    <div class="field-error">Please enter your Skills.</div>

    <!-- Experience -->
    <input list="experience_list" name="experience" placeholder="Select Experience" class="form-control mb-3" required>
    <datalist id="experience_list">
        <option value="Fresher">
        <option value="0-3 years">
        <option value="4-6 years">
        <option value="7-10 years">
        <option value="10+ years">
    </datalist>
    <div class="field-error">Please select your Experience.</div>

    <!-- Submit Button -->
    <button type="submit" name="submit" style="font-size:18px; font-weight:700; padding:14px 35px; margin-top:20px;">
        Submit Resume
    </button>

</form>

</div>
</div>

<script>
function validateForm() {
    let valid = true;
    const form = document.getElementById('resumeForm');
    const fields = form.querySelectorAll('input[required], textarea[required]');
    
    fields.forEach(field => {
        const errorDiv = field.nextElementSibling;
        if(field.value.trim() === '') {
            errorDiv.style.display = 'block';
            valid = false;
        } else {
            errorDiv.style.display = 'none';
        }
    });
    
    return valid;
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>