<?php
session_start();
require 'db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$resume_id = $_GET['id'] ?? 0;

// Fetch resume
$stmt = $conn->prepare("SELECT * FROM resumes WHERE id=? AND user_id=?");
$stmt->bind_param("ii", $resume_id, $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows == 0){
    echo "Resume not found.";
    exit();
}

$resume = $result->fetch_assoc();

// Normalize user data
$user_skills = array_map('trim', explode(',', strtolower($resume['skills'])));
$user_qualification = strtolower(trim($resume['qualification']));

// Fetch all jobs
$jobs_result = $conn->query("SELECT * FROM jobs");
$job_scores = [];

while($job = $jobs_result->fetch_assoc()){

    $job_skills = array_map('trim', explode(',', strtolower($job['required_skills'])));
    $job_qualifications = array_map('trim', explode(',', strtolower($job['qualification'])));

    $matched_skills = array_intersect($user_skills, $job_skills);
    $qualification_matched = in_array($user_qualification, $job_qualifications);

    if(count($matched_skills) == 0 || !$qualification_matched){
        continue;
    }

    $skill_score = (count($job_skills) > 0) 
        ? (count($matched_skills)/count($job_skills))*60 
        : 0;

    $qualification_score = $qualification_matched ? 40 : 0;
    $total_score = round($skill_score + $qualification_score);

    $highlighted_skills = [];
    foreach($job_skills as $skill){
        $skill_display = ucwords($skill);
        if(in_array($skill, $matched_skills)){
            $highlighted_skills[] = "<span class='matched'>$skill_display</span>";
        } else {
            $highlighted_skills[] = "<span class='unmatched'>$skill_display</span>";
        }
    }

    $highlighted_qualification = [];
    foreach($job_qualifications as $qual){
        $qual_display = ucwords($qual);
        if($qual == $user_qualification){
            $highlighted_qualification[] = "<span class='matched'>$qual_display</span>";
        } else {
            $highlighted_qualification[] = "<span class='unmatched'>$qual_display</span>";
        }
    }

    $job_scores[] = [
        'id' => $job['id'],
        'company' => $job['company'],
        'title' => $job['title'],
        'description' => $job['description'],
        'required_skills_html' => implode(', ', $highlighted_skills),
        'required_qualification_html' => implode(', ', $highlighted_qualification),
        'matched_skills_html' => implode(', ', array_map('ucwords', $matched_skills)),
        'matched_count' => count($matched_skills),
        'total_skills' => count($job_skills),
        'score' => $total_score
    ];
}

usort($job_scores, fn($a,$b) => $b['score'] <=> $a['score']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Resume Job Matches</title>

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>
body {
    font-family: 'Poppins', sans-serif;
    margin: 0;
    padding: 20px;
    padding-top: 90px;
    background: linear-gradient(135deg, #1e3c72, #2a5298);
    color: #fff;
}

/* NAVBAR */
.navbar {
    background:  rgba(8, 30, 71, 0.5);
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

/* Heading */
h1 {
    text-align: center;
    font-size: 36px;
    font-weight: 700;
    margin-bottom: 30px;
    color: #ffd43b;
    text-shadow: 2px 2px 10px rgba(0,0,0,0.5);
    animation: glowHeading 2s infinite alternate;
}
@keyframes glowHeading {
    0% { text-shadow: 2px 2px 10px rgba(255,212,59,0.6); }
    100% { text-shadow: 2px 2px 25px rgba(255,255,255,0.8); }
}

/* User info */
.user-info {
    text-align: center;
    margin-bottom: 40px;
}
.user-info p {
    font-size: 18px;
    color: #f5f5f5;
}

/* Job Card */
.job-card {
    background: rgba(255,255,255,0.05);
    backdrop-filter: blur(10px);
    border-radius: 15px;
    padding: 20px 25px;
    margin-bottom: 25px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.5);
    transition: transform 0.3s, box-shadow 0.3s;
}
.job-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 30px rgba(0,0,0,0.7);
}
.job-card h3 {
    font-size: 24px;
    margin-bottom: 10px;
    color: #00ffcc;
}
.job-card p {
    font-size: 16px;
    margin-bottom: 8px;
}

/* Skills */
.matched {
    background: linear-gradient(90deg,#00ff88,#00cc66);
    color: #000;
    padding: 4px 8px;
    border-radius: 5px;
    font-weight: 600;
    margin-right: 4px;
}
.unmatched {
    background: linear-gradient(90deg,#ff4b4b,#cc0000);
    color: #fff;
    padding: 4px 8px;
    border-radius: 5px;
    font-weight: 600;
    margin-right: 4px;
}

/* Progress Bar */
.progress-container {
    background: rgba(255,255,255,0.2);
    border-radius: 20px;
    overflow: hidden;
    margin: 12px 0;
    height: 28px;
}
.progress-bar {
    height: 100%;
    width: 0%;
    text-align: center;
    line-height: 28px;
    color: #fff;
    font-weight: bold;
    border-radius: 20px;
    background: linear-gradient(90deg,#28a745,#ffc107,#dc3545);
    transition: width 1s ease-in-out;
}

/* Apply Button */
.apply-btn {
    background: linear-gradient(45deg,#ff6b6b,#ffd43b);
    color: #000;
    border: none;
    padding: 10px 22px;
    font-size: 16px;
    font-weight: 700;
    border-radius: 12px;
    cursor: pointer;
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
<br>

<h1>Resume Job Matches for <?php echo htmlspecialchars($resume['name']); ?></h1>

<div class="user-info">
<p><strong>Your Skills:</strong> <?php echo htmlspecialchars($resume['skills']); ?></p>
<p><strong>Your Qualification:</strong> <?php echo htmlspecialchars($resume['qualification']); ?></p>
</div>

<?php if(empty($job_scores)): ?>
<p style="text-align:center;">No job matches found.</p>
<?php else: ?>
<?php foreach($job_scores as $job): ?>
<div class="job-card">
<h3><?php echo htmlspecialchars($job['title']); ?> @ <?php echo htmlspecialchars($job['company']); ?></h3>
<p><?php echo htmlspecialchars($job['description']); ?></p>

<p><strong>Company Skills:</strong> <?php echo $job['required_skills_html']; ?></p>
<p><strong>Qualification:</strong> <?php echo $job['required_qualification_html']; ?></p>
<p><strong>Your Matches:</strong> <?php echo $job['matched_skills_html']; ?></p>

<div class="progress-container">
<div class="progress-bar" style="width: <?php echo $job['score']; ?>%;">
<?php echo $job['score']; ?>%
</div>
</div>

<form action="apply_form.php" method="GET">
<input type="hidden" name="job_id" value="<?php echo $job['id']; ?>">
<input type="hidden" name="resume_id" value="<?php echo $resume_id; ?>">
<button class="apply-btn">Apply Now</button>
</form>
</div>
<?php endforeach; ?>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>