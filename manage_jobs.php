<?php
session_start();
require 'db.php';

if(!isset($_SESSION['admin_id'])){
    header("Location: admin_login.php");
    exit();
}

$search = $_GET['search'] ?? '';

/* ADD JOB */
if(isset($_POST['add_job'])){
    $stmt = $conn->prepare("INSERT INTO jobs (title, company, description, experience, required_skills, qualification, location) VALUES (?,?,?,?,?,?,?)");
    $stmt->bind_param("sssssss",
        $_POST['title'],
        $_POST['company'],
        $_POST['description'],
        $_POST['experience'],
        $_POST['required_skills'],
        $_POST['qualification'],
        $_POST['location']
    );
    $stmt->execute();
}

/* DELETE */
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    mysqli_query($conn,"DELETE FROM jobs WHERE id=$id");
}

/* EDIT FETCH */
$editData = null;
if(isset($_GET['edit'])){
    $id = intval($_GET['edit']);
    $editData = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM jobs WHERE id=$id"));
}

/* UPDATE */
if(isset($_POST['update_job'])){
    $stmt = $conn->prepare("UPDATE jobs SET title=?, company=?, description=?, experience=?, required_skills=?, qualification=?, location=? WHERE id=?");
    $stmt->bind_param("sssssssi",
        $_POST['title'],
        $_POST['company'],
        $_POST['description'],
        $_POST['experience'],
        $_POST['required_skills'],
        $_POST['qualification'],
        $_POST['location'],
        $_POST['id']
    );
    $stmt->execute();

    header("Location: manage_jobs.php");
    exit();
}

/* FETCH */
$query = "SELECT * FROM jobs";
if($search){
    $search = mysqli_real_escape_string($conn, $search);

    $query .= " WHERE 
        title LIKE '%$search%' 
        OR company LIKE '%$search%' 
        OR required_skills LIKE '%$search%'";
}
$query .= " ORDER BY id DESC";

$result = mysqli_query($conn,$query);
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Jobs</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;600&family=Orbitron:wght@500&display=swap" rel="stylesheet">

<style>

body{
    margin:0;
    font-family:Poppins;
    background: linear-gradient(135deg,#e0f2fe,#dbeafe,#f8fafc);
}

/* NAVBAR */
.navbar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:20px 50px;
    background:linear-gradient(90deg,#ffffff,#e0f2fe);
}

.title{
    font-size:24px;
    font-weight:600;
}

.admin-name{
    font-family:Orbitron;
    font-weight:bold;
    background:linear-gradient(90deg,#6366f1,#06b6d4);
    color:transparent;
    background-clip:text;
}

/* NAV BUTTONS */
.nav-links a{
    margin:0 8px;
    padding:10px 18px;
    border-radius:25px;
    text-decoration:none;
    color:white;
    font-weight:900;
    background:linear-gradient(45deg,#6366f1,#06b6d4);
    transition:0.3s;
}

.nav-links a:hover{
    transform:scale(1.1);
    box-shadow:0 0 15px #6366f1;
}

/* SEARCH */
.search-box{
    padding:20px 50px;
}

.search-box form{
    display:flex;
    align-items:center;
    gap:10px;
}

.search-box input{
    padding:12px 20px;
    width:350px;
    border-radius:25px;
    border:1px solid #ccc;
    outline:none;
    transition:0.3s;
}

.search-box input:focus{
    box-shadow:0 0 10px #3b82f6;
}

/* SEARCH BUTTON */
.search-btn{
    padding:12px 25px;
    border:none;
    border-radius:25px;
    background:linear-gradient(45deg,#6366f1,#06b6d4);
    color:white;
    cursor:pointer;
    font-weight:600;
    transition:0.3s;
}

/* RESET BUTTON */
.reset-btn{
    padding:12px 20px;
    border-radius:25px;
    text-decoration:none;
    color:white;
    background:linear-gradient(45deg,#ef4444,#dc2626);
    transition:0.3s;
}

/* GLOW EFFECT */
.search-btn:hover{
    transform:scale(1.1);
    box-shadow:0 0 15px #6366f1, 0 0 30px #06b6d4;
}

.reset-btn:hover{
    transform:scale(1.1);
    box-shadow:0 0 15px #ef4444, 0 0 30px #dc2626;
}

/* FORM */
.form-box{
    margin:20px 50px;
    background:white;
    padding:25px;
    border-radius:15px;
    box-shadow:0 10px 25px rgba(0,0,0,0.1);
}

.form-box input, textarea, select{
    width:100%;
    padding:12px;
    margin-bottom:12px;
    border-radius:10px;
    border:1px solid #ccc;
}

/* ADD BUTTON */
.add-btn{
    padding:10px;
    width:200px;
    border:none;
    border-radius:30px;
    background:linear-gradient(45deg,#06b6d4,#3b82f6);
    color:white;
    cursor:pointer;
    transition:0.3s;
}

.add-btn:hover{
    transform:scale(1.1);
    box-shadow:0 0 20px #06b6d4;
}

/* TABLE */
.container{
    padding:20px 50px;
}

table{
    width:100%;
    background:white;
    border-radius:15px;
    border-collapse:collapse;
    box-shadow:0 10px 30px rgba(0,0,0,0.2);
}

th,td{
    padding:12px;
}

th{
    background:#4e73df;
    color:white;
}

/* ACTION BUTTONS */
.btn{
    padding:6px 14px;
    border-radius:25px;
    color:white;
    text-decoration:none;
    margin-right:5px;
    transition:0.3s;
}

.view{background:linear-gradient(45deg,#22c55e,#16a34a);}
.edit{background:linear-gradient(45deg,#3b82f6,#06b6d4);}
.delete{background:linear-gradient(45deg,#ef4444,#dc2626);}

.btn:hover{
    transform:scale(1.1);
    box-shadow:0 0 15px rgba(0,0,0,0.3);
}

</style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
    <div class="title">💼 𝑴𝑨𝑵𝑨𝑮𝑬 𝑱𝑶𝑩𝑺</div>

    <div class="nav-links">
        <a href="admin_dashboard.php">🏠 Dashboard</a>
        <a href="admin_applications.php">📄 Applications</a>
        <a href="admin_logout.php">🚪 Logout</a>
    </div>

    <div class="admin-name"><?php echo $_SESSION['admin_name']; ?></div>
</div>

<!-- SEARCH -->
<div class="search-box">
<form method="GET">

<input type="text" name="search" placeholder="🔍 Search by job, company, or skills..." value="<?php echo $search; ?>">

<button type="submit" class="search-btn">🔍 Search</button>

<a href="manage_jobs.php" class="reset-btn">✖ Reset</a>

</form>
</div>

<!-- FORM -->
<div class="form-box">

<h3>➕ Add / Edit Job</h3>

<form method="POST">

<input type="hidden" name="id" value="<?php echo $editData['id'] ?? ''; ?>">

<input type="text" name="title" placeholder="Job Title" value="<?php echo $editData['title'] ?? ''; ?>" required>

<input type="text" name="company" placeholder="Company" value="<?php echo $editData['company'] ?? ''; ?>" required>

<textarea name="description" placeholder="Description"><?php echo $editData['description'] ?? ''; ?></textarea>

<select name="experience">
<option value="">Select Experience</option>
<option>Fresher</option>
<option>0-3 years</option>
<option>4-6 years</option>
<option>7-10 years</option>
<option>10+ years</option>
</select>

<input type="text" name="required_skills" placeholder="Required Skills" value="<?php echo $editData['required_skills'] ?? ''; ?>">

<select name="qualification">
<option value="">Select Qualification</option>
<option>BCA</option>
<option>MCA</option>
<option>BSc</option>
<option>MSc</option>
<option>BA</option>
<option>BBA</option>
<option>BCom</option>
<option>MBA</option>
<option>BTech</option>
<option>MTech</option>
<option>BE</option>
<option>ME</option>
<option>BHM</option>
<option>MHM</option>
<option>CA</option>
</select>

<select name="location">
<option value="">Select Location</option>
<option>Amritsar</option>
<option>Delhi</option>
<option>Noida</option>
<option>Greater Noida</option>
<option>Mumbai</option>
<option>Pune</option>
<option>Gurgaon</option>
<option>Bangalore</option>
<option>Hyderabad</option>
<option>Chennai</option>
<option>Jaipur</option>
<option>Goa</option>
<option>Chandigarh</option>
<option>Ludhiana</option>
<option>Jalandhar</option>
</select>

<br>

<button name="<?php echo $editData ? 'update_job':'add_job'; ?>" class="add-btn">
<?php echo $editData ? '✔ Update Job':'➕ Add Job'; ?>
</button>

</form>
</div>

<!-- TABLE -->
<div class="container">

<table>
<tr>
<th>ID</th>
<th>Title</th>
<th>Company</th>
<th>Location</th>
<th>Experience</th>
<th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>
<tr>

<td><?php echo $row['id']; ?></td>
<td><?php echo $row['title']; ?></td>
<td><?php echo $row['company']; ?></td>
<td><?php echo $row['location']; ?></td>
<td><?php echo $row['experience']; ?></td>

<td>
<a class="btn view" href="view_job.php?id=<?php echo $row['id']; ?>">View</a>
<a class="btn edit" href="?edit=<?php echo $row['id']; ?>">Edit</a>
<a class="btn delete" href="?delete=<?php echo $row['id']; ?>" onclick="return confirm('Delete this job?');">Delete</a>
</td>

</tr>
<?php } ?>

</table>

</div>

</body>
</html>