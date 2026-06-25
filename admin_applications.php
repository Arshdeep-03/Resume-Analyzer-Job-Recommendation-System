<?php
session_start();
require 'db.php';

if(!isset($_SESSION['admin_id'])){
    header("Location: admin_login.php");
    exit();
}

$search = $_GET['search'] ?? '';

$query = "SELECT applications.*, jobs.title AS job_title, jobs.company 
          FROM applications 
          LEFT JOIN jobs ON applications.job_id = jobs.id";

if($search){
    $query .= " WHERE applications.name LIKE '%$search%' 
                OR applications.skills LIKE '%$search%'
                OR jobs.title LIKE '%$search%'
                OR jobs.company LIKE '%$search%'";
}

/* ✅ FIXED ORDER */
$query .= " ORDER BY applications.id ASC";

$result = mysqli_query($conn,$query);
?>

<!DOCTYPE html>
<html>
<head>
<title>Applications</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">

<style>

body{
    font-family:Poppins;
    margin:0;
    background: linear-gradient(135deg,#eef2ff,#c7d2fe,#475569);
}

/* NAVBAR */
.nav{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:20px 50px;
    background: linear-gradient(90deg,#ffffff,#e0f2fe);
    box-shadow:0 5px 25px rgba(0,0,0,0.15);
}

.nav h2{
    margin:0;
    font-size:28px;
    font-weight:700;
    letter-spacing:1px;
}

/* NAV BUTTONS */
.nav a{
    text-decoration:none;
    margin-left:12px;
    padding:10px 20px;
    border-radius:30px;
    background:linear-gradient(45deg,#4e73df,#1cc88a);
    color:white;
    font-weight:600;
    transition:all 0.3s ease;
}

.nav a:hover{
    transform:scale(1.1);
    box-shadow:0 0 18px rgba(78,115,223,0.8);
}

/* SEARCH */
.search-box{
    text-align:center;
    margin:35px 0;
}

.search-box input{
    padding:16px;
    width:400px; /* increased more */
    border-radius:30px;
    border:1px solid #ccc;
    outline:none;
    font-size:15px;
}

.search-box button{
    padding:16px 28px;
    border:none;
    border-radius:30px;
    background:linear-gradient(45deg,#36d1dc,#5b86e5);
    color:white;
    font-weight:600;
    font-size: 15px;
    margin-left:10px;
    cursor:pointer;
    transition:all 0.3s ease;
}

.search-box button:hover{
    transform:scale(1.1);
    box-shadow:0 0 20px #36d1dc;
}

/* TABLE */
.container{
    padding:20px 50px;
}

table{
    width:100%;
    background:white;
    border-radius:15px;
    overflow:hidden;
    border-collapse:collapse;
    box-shadow:0 10px 35px rgba(0,0,0,0.2);
}

th, td{
    padding:14px;
    text-align:left;
}

th{
    background:#4e73df;
    color:white;
}

tr{
    border-bottom:1px solid #eee;
    transition:0.3s;
}

tr:hover{
    background:#f1f5f9;
}

/* HIGHLIGHT */
.highlight{
     background:linear-gradient(45deg,#36d1dc,#5b86e5);
    color:black;
    animation:glow 1s infinite alternate;
}

@keyframes glow{
    from{box-shadow:0 0 8px #36d1dc;}
    to{box-shadow:0 0 25px #5b86e5;}
}

/* STATUS */
.status{
    padding:6px 14px;
    border-radius:20px;
    color:white;
    font-size:12px;
    font-weight:600;
}

.pending{background:orange;}
.approved{background:green;}
.rejected{background:red;}

/* BUTTONS */
.btn{
    padding:8px 14px;
    border-radius:25px;
    text-decoration:none;
    color:white;
    font-size:12px;
    font-weight:600;
    display:inline-block;
    transition:all 0.3s ease;
}

.view{background:linear-gradient(45deg,#1cc88a,#17a673);}
.approve{background:linear-gradient(45deg,#28a745,#20c997);}
.reject{background:linear-gradient(45deg,#dc3545,#ff6b6b);}
.delete{background:linear-gradient(45deg,#e74a3b,#c0392b);}

.btn:hover{
    transform:scale(1.12);
    box-shadow:0 0 12px rgba(0,0,0,0.3),
               0 0 25px rgba(255,255,255,0.3) inset;
}

/* ACTIONS */
.actions{
    display:flex;
    gap:6px;
    flex-wrap:wrap;
}

</style>
</head>

<body>

<!-- NAVBAR -->
<div class="nav">
    <h2>📄 𝑱𝑶𝑩 𝑨𝑷𝑷𝑳𝑰𝑪𝑨𝑻𝑰𝑶𝑵𝑺</h2>
    <div>
        <a href="admin_dashboard.php">🏠 Dashboard</a>
        <a href="manage_jobs.php">💼 Jobs</a>
        <a href="admin_logout.php">🚪 Logout</a>
    </div>
</div>

<!-- SEARCH -->
<div class="search-box">
<form method="GET">
<input type="text" name="search" placeholder="🔍 Search name, skills, job, company..." value="<?php echo $search; ?>">
<button type="submit">Search</button>
</form>
</div>

<div class="container">

<table>
<tr>
<th>ID</th>
<th>Name</th>
<th>Job</th>
<th>Company</th>
<th>Skills</th>
<th>Status</th>
<th>Actions</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ 

$highlight = ($search && (
    stripos($row['name'],$search)!==false ||
    stripos($row['skills'],$search)!==false ||
    stripos($row['job_title'],$search)!==false ||
    stripos($row['company'],$search)!==false
)) ? "highlight" : "";

?>

<tr class="<?php echo $highlight; ?>">

<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['job_title']; ?></td>
<td><?php echo $row['company']; ?></td>
<td><?php echo $row['skills']; ?></td>

<td>
<span class="status <?php echo strtolower($row['status']); ?>">
<?php echo $row['status']; ?>
</span>
</td>

<td class="actions">

<a class="btn view" href="view_application.php?id=<?php echo $row['id']; ?>&status=Viewed">👁 View</a>

<a class="btn approve" href="update_status.php?id=<?php echo $row['id']; ?>&status=Approved">✔ Approve</a>

<a class="btn reject" href="update_status.php?id=<?php echo $row['id']; ?>&status=Rejected">✖ Reject</a>

<a class="btn delete" href="delete_application.php?id=<?php echo $row['id']; ?>">🗑 Delete</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>