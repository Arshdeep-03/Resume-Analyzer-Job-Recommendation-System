<?php
session_start();
require 'db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_name = $_SESSION['user_name'];
$user_id = $_SESSION['user_id'];

/* FETCH HISTORY */
$history_query = $conn->prepare("
SELECT applications.*, jobs.title, jobs.company 
FROM applications 
JOIN jobs ON applications.job_id = jobs.id
WHERE applications.user_id=? 
ORDER BY applications.id DESC
");

$history_query->bind_param("i", $user_id);
$history_query->execute();
$history = $history_query->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Application History</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>

body{
    font-family:'Poppins',sans-serif;
    background: linear-gradient(135deg,#4e73df,#1cc88a);
    color:white;
    padding-top:90px;
}

/* NAVBAR */
.navbar {
    background: rgba(0,0,0,0.5);
    backdrop-filter: blur(12px);
}
.navbar-brand {
    font-size: 28px;
    font-weight: 700;
}
.navbar-nav .nav-link {
    font-weight: 600;
    margin-right: 12px;
    border-radius: 12px;
    padding: 8px 18px;
    color: #fff !important;
    background: linear-gradient(45deg, #ff6b6b, #f06595);
}
.navbar-nav .nav-link:hover {
    background: linear-gradient(45deg, #ff922b, #ffd43b);
    color: #000 !important;
    transform: scale(1.1);
}

/* MAIN */
.container-box{
    max-width:1100px;
    margin:auto;
}

/* TITLE */
.title{
    text-align:center;
    font-size:32px;
    font-weight:800;
    margin-bottom:25px;
}

/* TABLE BOX */
.table-box{
    background: rgba(255,255,255,0.1);
    backdrop-filter: blur(12px);
    border-radius:20px;
    padding:20px;
    box-shadow:0 10px 35px rgba(0,0,0,0.4);
}

/* TABLE */
table{
    width:100%;
    background:white;
    color:black;
    border-radius:10px;
    overflow:hidden;
}

th{
    background:#4e73df;
    color:white;
    text-align:center;
}

td{
    text-align:center;
    padding:12px;
}

/* STATUS BADGE */
.status{
    padding:6px 14px;
    border-radius:20px;
    font-size:12px;
    font-weight:600;
}

.pending{
    background:#ffc107;
    color:black;
}

/* ✅ NEW STATUS (VIEWED) */
.viewed{
    background:#17a2b8;
    color:white;
}

.approved{
    background:#28a745;
    color:white;
}

.rejected{
    background:#dc3545;
    color:white;
}

/* HOVER */
tr:hover{
    background:#f1f5f9;
    transition:0.3s;
}

</style>

</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
<div class="container">
    <a class="navbar-brand" href="#"><span>🚀</span> 𝑺𝒎𝒂𝒓𝒕𝑯𝒊𝒓𝒆</a>
    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse justify-content-end" id="nav">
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

<!-- MAIN -->
<div class="container-box">

<h2 class="title">📊 Application History</h2>

<?php if($history->num_rows == 0): ?>
<p class="text-center">No applications yet 🚫</p>
<?php else: ?>

<div class="table-box">

<table class="table table-bordered">

<tr>
<th>Job</th>
<th>Company</th>
<th>Date</th>
<th>Time</th>
<th>Status</th>
</tr>

<?php while($app = $history->fetch_assoc()): ?>

<tr>

<td><?php echo htmlspecialchars($app['title']); ?></td>
<td><?php echo htmlspecialchars($app['company']); ?></td>
<td><?php echo date("d M Y", strtotime($app['created_at'])); ?></td>
<td><?php echo date("h:i A", strtotime($app['created_at'])); ?></td>

<td>
<span class="status <?php echo strtolower(trim($app['status'])); ?>">
<?php echo htmlspecialchars($app['status']); ?>
</span>
</td>

</tr>

<?php endwhile; ?>

</table>

</div>

<?php endif; ?>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>