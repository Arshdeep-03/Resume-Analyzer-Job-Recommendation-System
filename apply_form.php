<?php
session_start();
require 'db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$success = false;
$already = false;

if($_SERVER["REQUEST_METHOD"] == "POST"){

    // ✅ CHECK ALREADY APPLIED
    $check = $conn->prepare("SELECT id FROM applications WHERE user_id=? AND job_id=?");
    $check->bind_param("ii", $_SESSION['user_id'], $_POST['job_id']);
    $check->execute();
    $result = $check->get_result();

    if($result->num_rows > 0){
        $already = true; // already applied
    } else {

        $stmt = $conn->prepare("INSERT INTO applications 
        (user_id, job_id, resume_id, name, email, phone, dob, gender, address, 
        qualification, college, passing_year, marks, skills, skill_level, 
        project_title, tech_used, certifications, languages, linkedin, cover_letter)
        VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");

        $stmt->bind_param("iiissssssssisssssssss",
            $_SESSION['user_id'],
            $_POST['job_id'],
            $_POST['resume_id'],
            $_POST['name'],
            $_POST['email'],
            $_POST['phone'],
            $_POST['dob'],
            $_POST['gender'],
            $_POST['address'],
            $_POST['qualification'],
            $_POST['college'],
            $_POST['year'],
            $_POST['marks'],
            $_POST['skills'],
            $_POST['skill_level'],
            $_POST['project_title'],
            $_POST['tech_used'],
            $_POST['certifications'],
            $_POST['languages'],
            $_POST['linkedin'],
            $_POST['cover_letter']
        );

        if($stmt->execute()){
            $success = true;
        }
    }
}

$job_id = $_GET['job_id'] ?? '';
$resume_id = $_GET['resume_id'] ?? '';
?>

<!DOCTYPE html>
<html>
<head>
<title>Apply for Job</title>

<!-- Bootstrap (for navbar) -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- SAME FONT -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>

body {
    font-family: 'Poppins', sans-serif;
    margin: 0;
    background: linear-gradient(135deg, #4e73df, #1cc88a);
}

/* NAVBAR (SAME AS UPLOAD PAGE) */
.navbar {
    background: rgba(0,0,0,0.5);
    backdrop-filter: blur(12px);
    padding: 10px 90px;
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
/* CONTAINER */
.container {
    max-width: 750px;
    margin: 120px auto 40px; /* space for navbar */
    background: #fff;
    padding: 40px 35px;
    border-radius: 20px;
    box-shadow: 0 15px 25px rgba(0,0,0,0.3);
}

/* HEADING */
.container h2 {
    font-weight: 800;
    font-size: 2.4rem;
    text-align: center;
    background: linear-gradient(90deg, #4e73df, #1cc88a);
    color: transparent;
    background-clip: text;
    text-shadow: 1px 1px 5px rgba(0,0,0,0.2);
    margin-bottom: 30px;
}

.section-title {
    margin-top: 25px;
    font-weight: 700;
    font-size: 18px;
    color: #2c5364;
    border-left: 4px solid #4e73df;
    padding-left: 10px;
}

label {
    font-weight: 600;
    margin-top: 14px;
    display: block;
}

input, select, textarea {
    width: 100%;
    padding: 12px;
    margin-top: 6px;
    border-radius: 12px;
    border: 1px solid #ccc;
}

.gender-box {
    display: flex;
    gap: 15px;
    margin-top: 8px;
}

.gender-option {
    display: flex;
    align-items: center;
    gap: 6px;
    padding: 8px 14px;
    border: 1px solid #ccc;
    border-radius: 10px;
    cursor: pointer;
}

.error {
    color: red;
    font-size: 12px;
    display: none;
}

/* ✅ UPDATED BUTTON (SMALL + ROUND) */
button {
    width: 60%;
    padding: 10px;
    margin: 25px auto 0;
    display: block;
    border: none;
    color: white;
    font-weight: bold;
    font-size: 17px;
    border-radius: 50px; /* more round */
    background: linear-gradient(45deg, #4e73df, #1cc88a);
    cursor: pointer;
}

button:hover {
    background: linear-gradient(45deg, #1cc88a, #4e73df);
}

/* POPUP */
.popup {
    position: fixed;
    top: 0; left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.6);
    display: none;
    justify-content: center;
    align-items: center;
}

.popup-box {
    background: white;
    padding: 30px;
    border-radius: 15px;
    text-align: center;
    width: 300px;
}

.tick {
    font-size: 55px;
    color: #28a745;
}

</style>

<script>
function validateForm(){
    let valid = true;
    document.querySelectorAll("[data-required='true']").forEach(field=>{
        let error = field.nextElementSibling;
        if(!field.value.trim()){
            error.style.display="block";
            valid=false;
        } else {
            error.style.display="none";
        }
    });
    return valid;
}

function closePopup(){
    window.location.href = "dashboard.php";
}
</script>

</head>

<body>

<!-- ✅ SAME NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
<div class="container-fluid">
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

<div class="container">
<h2>Job Application Form</h2>

<form method="POST" onsubmit="return validateForm();">

<input type="hidden" name="job_id" value="<?php echo $job_id; ?>">
<input type="hidden" name="resume_id" value="<?php echo $resume_id; ?>">

<div class="section-title">Personal Information</div>

<label>Full Name</label>
<input type="text" name="name" data-required="true">
<span class="error">Fill this field</span>

<label>Email</label>
<input type="email" name="email" data-required="true">
<span class="error">Fill this field</span>

<label>Phone</label>
<input type="text" name="phone" data-required="true">
<span class="error">Fill this field</span>

<label>Date of Birth</label>
<input type="date" name="dob" data-required="true">
<span class="error">Fill this field</span>

<label>Gender</label>
<div class="gender-box">
    <label class="gender-option">
        <input type="radio" name="gender" value="Male" required> Male
    </label>
    <label class="gender-option">
        <input type="radio" name="gender" value="Female" required> Female
    </label>
</div>

<label>Address</label>
<select name="address" data-required="true">
<option value="">Select City</option>
<option>Amritsar</option>
<option>Delhi</option>
<option>Noida</option>
<option>Mumbai</option>
<option>Pune</option>
<option>Chandigarh</option>
<option>Ludhiana</option>
<option>Jalandhar</option>
</select>
<span class="error">Fill this field</span>

<!-- ✅ EDUCATION -->
<div class="section-title">Education</div>

<label>Qualification</label>
<select name="qualification" data-required="true">
<option value="">Select Qualification</option>
<option value="BCA - Bachelor of Computer Applications">BCA - Bachelor of Computer Applications</option>
<option value="MCA - Master of Computer Applications">MCA - Master of Computer Applications</option>
<option value="BSc - BSc Computer Science">BSc - BSc Computer Science</option>
<option value="MSc - MSc Computer Science">MSc - MSc Computer Science</option>
<option value="BA - Bachelor of Arts">BA - Bachelor of Arts</option>
<option value="BBA - Bachelor of Business Administration">BBA - Bachelor of Business Administration</option>
<option value="BCom - Bachelor of Commerce">BCom - Bachelor of Commerce</option>
<option value="MBA - Master of Business Administration">MBA - Master of Business Administration</option>
<option value="BTech - Bachelor of Technology">BTech - Bachelor of Technology</option>
<option value="MTech - Master of Technology">MTech - Master of Technology</option>
<option value="BE - Bachelor of Engineering">BE - Bachelor of Engineering</option>
<option value="ME - Master of Engineering">ME - Master of Engineering</option>
<option value="BHM - Bachelor of Hotel Management">BHM - Bachelor of Hotel Management</option>
<option value="MHM - Master of Hotel Management">MHM - Master of Hotel Management</option>
<option value="CA - Chartered Accountant">CA - Chartered Accountant</option>
</select>
<span class="error">Fill this field</span>

<label>College Name</label>
<input type="text" name="college" data-required="true">
<span class="error">Fill this field</span>

<label>Passing Year</label>
<input type="number" name="year" data-required="true">
<span class="error">Fill this field</span>

<label>Marks / Percentage</label>
<input type="text" name="marks" data-required="true">
<span class="error">Fill this field</span>

<!-- ✅ SKILLS -->
<div class="section-title">Skills</div>

<label>Skills</label>
<input type="text" name="skills" data-required="true">
<span class="error">Fill this field</span>

<label>Skill Level</label>
<select name="skill_level" data-required="true">
<option value="">Select Level</option>
<option value="Beginner">Beginner</option>
<option value="Intermediate">Intermediate</option>
<option value="Advanced">Advanced</option>
</select>
<span class="error">Fill this field</span>

<!-- ✅ PROJECTS -->
<div class="section-title">Projects</div>

<label>Project Title</label>
<input type="text" name="project_title" data-required="true">
<span class="error">Fill this field</span>

<label>Technologies Used</label>
<input type="text" name="tech_used" placeholder="HTML, CSS, JS, PHP" data-required="true">
<span class="error">Fill this field</span>

<!-- ✅ OTHER DETAILS -->
<div class="section-title">Other Details</div>

<label>Certifications (Optional)</label>
<input type="text" name="certifications">

<label>Languages Known</label>
<input type="text" name="languages" placeholder="Hindi, English, French" data-required="true">
<span class="error">Fill this field</span>

<label>LinkedIn Profile (Optional)</label>
<input type="text" name="linkedin">

<label>Cover Letter (Optional)</label>
<textarea name="cover_letter"></textarea>

<button type="submit">Submit Application</button>

</form>
</div>

<?php if($success){ ?>
<div class="popup" style="display:flex;">
    <div class="popup-box">
        <div class="tick">✔</div>
        <h3>Application Submitted!</h3>
        <p>Your job application has been successfully submitted.</p>
        <button onclick="closePopup()">OK</button>
    </div>
</div>
<?php } ?>
<?php if($already){ ?>
<div class="popup" style="display:flex;">
    <div class="popup-box">
        <div class="tick" style="color:red;">⚠</div>
        <h3>Already Applied!</h3>
        <p>You have already applied for this job.</p>
        <button onclick="closePopup()">OK</button>
    </div>
</div>
<?php } ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>