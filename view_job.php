<?php
require 'db.php';

$id = intval($_GET['id']);
$data = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM jobs WHERE id=$id"));
?>

<!DOCTYPE html>
<html>
<head>
<title>View Job</title>

<style>
body{
    font-family:Poppins;
    background:linear-gradient(135deg,#e0f2fe,#f8fafc);
    padding:40px;
}

.box{
    background:white;
    padding:30px;
    border-radius:15px;
    max-width:700px;
    margin:auto;
}

h2{
    color:#3b82f6;
}

p{
    margin:10px 0;
}

.back{
    display:inline-block;
    margin-top:20px;
    padding:10px 20px;
    background:#3b82f6;
    color:white;
    text-decoration:none;
    border-radius:20px;
}
</style>
</head>

<body>

<div class="box">
<h2><?php echo $data['title']; ?></h2>

<p><b>Company:</b> <?php echo $data['company']; ?></p>
<p><b>Description:</b> <?php echo $data['description']; ?></p>
<p><b>Experience:</b> <?php echo $data['experience']; ?></p>
<p><b>Skills:</b> <?php echo $data['required_skills']; ?></p>
<p><b>Qualification:</b> <?php echo $data['qualification']; ?></p>
<p><b>Location:</b> <?php echo $data['location']; ?></p>
<p><b>Created:</b> <?php echo $data['created_at']; ?></p>

<a href="manage_jobs.php" class="back">⬅ Back</a>
</div>

</body>
</html>