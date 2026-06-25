<?php
session_start();
require 'db.php';

if(!isset($_SESSION['admin_id'])){
    header("Location: admin_login.php");
    exit();
}

/* GET ID SAFELY */
$id = $_GET['id'] ?? 0;

/* ✅ UPDATE STATUS TO VIEWED (ONLY IF PENDING) */
$update = $conn->prepare("UPDATE applications SET status='Viewed' WHERE id=? AND status='Pending'");
$update->bind_param("i", $id);
$update->execute();

/* ✅ FETCH DATA SAFELY */
$stmt = $conn->prepare("
SELECT applications.*, jobs.title, jobs.company 
FROM applications 
LEFT JOIN jobs ON applications.job_id = jobs.id 
WHERE applications.id = ?
");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<title>Application Details</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">

<style>

body{
    font-family:Poppins;
    margin:0;
    background: linear-gradient(135deg,#eef2ff,#c7d2fe,#475569);
}

.container{
    max-width:900px;
    margin:40px auto;
    background:white;
    padding:30px;
    border-radius:15px;
    box-shadow:0 10px 25px rgba(0,0,0,0.2);
}

h2{
    text-align:center;
    margin-bottom:20px;
}

/* GRID */
.grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:15px;
}

.box{
    background:#f8fafc;
    padding:10px;
    border-radius:10px;
}

.full{
    grid-column:1/3;
}

/* BACK BUTTON */
.back{
    display:inline-block;
    margin-bottom:20px;
    text-decoration:none;
    background:#4e73df;
    color:white;
    padding:8px 15px;
    border-radius:10px;
}

/* STATUS BADGE (NEW – small addition, no UI break) */
.status{
    padding:6px 14px;
    border-radius:20px;
    color:white;
    font-size:12px;
    font-weight:600;
}

.pending{background:orange;}
.viewed{background:#17a2b8;}
.approved{background:green;}
.rejected{background:red;}

</style>
</head>

<body>

<div class="container">

<a href="admin_applications.php" class="back">⬅ Back</a>

<h2>Application Details</h2>

<!-- ✅ STATUS DISPLAY (NEW) -->
<div style="text-align:center; margin-bottom:20px;">
<span class="status <?php echo strtolower($data['status']); ?>">
<?php echo $data['status']; ?>
</span>
</div>

<div class="grid">

<div class="box"><b>Name:</b> <?php echo htmlspecialchars($data['name']); ?></div>
<div class="box"><b>Email:</b> <?php echo htmlspecialchars($data['email']); ?></div>

<div class="box"><b>Phone:</b> <?php echo htmlspecialchars($data['phone']); ?></div>
<div class="box"><b>DOB:</b> <?php echo htmlspecialchars($data['dob']); ?></div>

<div class="box"><b>Gender:</b> <?php echo htmlspecialchars($data['gender']); ?></div>
<div class="box"><b>Address:</b> <?php echo htmlspecialchars($data['address']); ?></div>

<div class="box"><b>Qualification:</b> <?php echo htmlspecialchars($data['qualification']); ?></div>
<div class="box"><b>College:</b> <?php echo htmlspecialchars($data['college']); ?></div>

<div class="box"><b>Passing Year:</b> <?php echo htmlspecialchars($data['passing_year']); ?></div>
<div class="box"><b>Marks:</b> <?php echo htmlspecialchars($data['marks']); ?></div>

<div class="box"><b>Skills:</b> <?php echo htmlspecialchars($data['skills']); ?></div>
<div class="box"><b>Skill Level:</b> <?php echo htmlspecialchars($data['skill_level']); ?></div>

<div class="box"><b>Project:</b> <?php echo htmlspecialchars($data['project_title']); ?></div>
<div class="box"><b>Tech Used:</b> <?php echo htmlspecialchars($data['tech_used']); ?></div>

<div class="box full"><b>Languages:</b> <?php echo htmlspecialchars($data['languages']); ?></div>
<div class="box full"><b>Certifications:</b> <?php echo htmlspecialchars($data['certifications']); ?></div>

<div class="box full"><b>LinkedIn:</b> 
<?php 
if(!empty($data['linkedin'])){ 
    $link = $data['linkedin'];
    if(!preg_match("~^(?:f|ht)tps?://~i", $link)){
        $link = "https://" . $link;
    }
?>
    <a href="<?php echo htmlspecialchars($link); ?>" target="_blank" style="color:#007bff; font-weight:600;">
        <?php echo htmlspecialchars($data['linkedin']); ?>
    </a>
<?php } else { echo "N/A"; } ?>
</div>
<div class="box full"><b>Cover Letter:</b> <?php echo htmlspecialchars($data['cover_letter']); ?></div>

<div class="box full"><b>Applied Job:</b> 
<?php echo htmlspecialchars($data['title']); ?> 
(<?php echo htmlspecialchars($data['company']); ?>)
</div>

</div>

</div>

</body>
</html>