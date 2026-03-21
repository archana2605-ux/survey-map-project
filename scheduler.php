<?php
session_start();

/* ---------------- SESSION CHECK ---------------- */
if(!isset($_SESSION['name'])){
    header("Location: login.php");
    exit();
}

/* ---------------- DATABASE CONNECTION ---------------- */
$conn = mysqli_connect("localhost","root","","survey_db");
if(!$conn){
    die("Database Connection Failed");
}

/* ---------------- GET LOGGED SURVEYOR ---------------- */
$surveyor = trim($_SESSION['name']);

/* ---------------- FETCH ASSIGNED JOBS ---------------- */
$query = "
SELECT * FROM survey_jobs 
WHERE TRIM(surveyor_name) = '$surveyor'
ORDER BY id DESC
";

$result = mysqli_query($conn,$query);
?>

<!DOCTYPE html>
<html>
<head>
<title>Surveyor Dashboard</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<style>
body{
    margin:0;
    font-family:'Segoe UI', sans-serif;
    background: linear-gradient(135deg,#d4fcf0,#f5f7fa);
    padding:30px;
}

/* HEADER */
.header{
    background:white;
    padding:20px 30px;
    border-radius:15px;
    box-shadow:0 10px 25px rgba(0,0,0,0.1);
    margin-bottom:30px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.header-left h2{
    margin:0;
    color:#2e7d32;
}

.quote{
    font-style:italic;
    color:#555;
    margin-top:5px;
}

.logout-btn{
    background:#c62828;
    color:white;
    padding:8px 15px;
    border:none;
    border-radius:8px;
    cursor:pointer;
    font-weight:bold;
}

.logout-btn:hover{
    background:#8e0000;
}

/* JOB CARD */
.job-card{
    background:white;
    padding:20px;
    margin-bottom:20px;
    border-radius:15px;
    box-shadow:0 10px 25px rgba(0,0,0,0.08);
    transition:0.3s ease;
}

.job-card:hover{
    transform:translateY(-5px);
}

.job-title{
    font-weight:bold;
    font-size:18px;
    color:#1b5e20;
    margin-bottom:10px;
}

.job-details{
    margin-bottom:10px;
    color:#444;
    line-height:1.6;
}

.status{
    font-weight:bold;
    padding:5px 12px;
    border-radius:20px;
    display:inline-block;
    margin-bottom:10px;
}

.pending{ background:#fff3cd; color:#856404; }
.completed{ background:#d4edda; color:#155724; }
.rejected{ background:#f8d7da; color:#721c24; }

/* BUTTON */
.action-btn{
    background:#2e7d32;
    color:white;
    padding:8px 15px;
    border:none;
    border-radius:8px;
    cursor:pointer;
    font-weight:bold;
    text-decoration:none;
}

.action-btn:hover{
    background:#1b5e20;
}

/* NO JOB BOX */
.no-job{
    background:white;
    padding:40px;
    text-align:center;
    border-radius:15px;
    box-shadow:0 10px 25px rgba(0,0,0,0.1);
}

.no-job h3{
    color:#c62828;
    font-size:22px;
    margin-bottom:10px;
}

.no-job p{
    color:#555;
    font-size:16px;
}
</style>
</head>

<body>

<!-- HEADER -->
<div class="header">
    <div class="header-left">
        <h2>Welcome, <?= htmlspecialchars($surveyor) ?> 👋</h2>
        <div class="quote">
            “Precision on the ground, trust in every boundary.”
        </div>
    </div>

    <form method="post">
        <button name="logout" class="logout-btn">Logout</button>
    </form>
</div>

<?php
/* ---------------- LOGOUT FUNCTION ---------------- */
if(isset($_POST['logout'])){
    session_destroy();
    header("Location: login.php");
    exit();
}

/* ---------------- DISPLAY JOBS ---------------- */
if(mysqli_num_rows($result) > 0){

    while($row = mysqli_fetch_assoc($result)){

        $statusClass = strtolower($row['status']);
?>

<div class="job-card">

    <div class="job-title">
        Survey No: <?= htmlspecialchars($row['survey_no']) ?>
    </div>

    <div class="job-details">
        <b>Client:</b> <?= htmlspecialchars($row['client_name']) ?><br>
        <b>Location:</b> <?= htmlspecialchars($row['location']) ?><br>
        <b>Date:</b> <?= htmlspecialchars($row['survey_date']) ?><br>
    </div>

    <div class="status <?= $statusClass ?>">
        <?= htmlspecialchars($row['status']) ?>
    </div>

    <br>

    <a class="action-btn" href="add_survey.php?job_id=<?= $row['id'] ?>">
        Add Survey
    </a>

</div>

<?php
    }

}else{
?>

<!-- NO ASSIGNED JOB -->
<div class="no-job">
    <h3>No Assigned Jobs Yet 🚫</h3>
    <p>Please wait for admin to assign a survey task.</p>
</div>

<?php } ?>

</body>
</html>
