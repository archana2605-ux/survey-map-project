<?php
$conn = mysqli_connect("localhost","root","","survey_db");
if(!$conn){ die("DB Connection Failed"); }

/* FILTER VALUES */
$ownerFilter = isset($_GET['owner']) ? $_GET['owner'] : "";
$dateFilter = isset($_GET['date']) ? $_GET['date'] : "";

/* FILTER CONDITION */
$where = "WHERE 1=1";

if($ownerFilter != ""){
$where .= " AND owner_name='$ownerFilter'";
}

if($dateFilter != ""){
$where .= " AND survey_date='$dateFilter'";
}

/* DASHBOARD COUNTS */

$totalJobs = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM surveys $where"))[0];

$pendingJobs = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM surveys $where AND status='Pending'"))[0];

$completedJobs = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM surveys $where AND status='Completed'"))[0];

$totalSurveyors = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(DISTINCT owner_name) FROM surveys"))[0];


/* STATUS DATA */
$statusData = mysqli_query($conn,"
SELECT status, COUNT(*) as total 
FROM surveys $where 
GROUP BY status
");


/* DISTRICT DATA */
$districtData = mysqli_query($conn,"
SELECT district, COUNT(*) as total 
FROM surveys $where 
GROUP BY district
");


/* TREND DATA */
$trend = mysqli_query($conn,"
SELECT survey_date, COUNT(*) as total 
FROM surveys $where 
GROUP BY survey_date 
ORDER BY survey_date
");


/* LIVE TABLE */
$live = mysqli_query($conn,"
SELECT survey_no, owner_name, district, taluk, status 
FROM surveys $where 
ORDER BY created_at DESC 
LIMIT 6
");


/* OWNER LIST FOR FILTER */
$owners = mysqli_query($conn,"SELECT DISTINCT owner_name FROM surveys");

?>

<!DOCTYPE html>
<html>
<head>

<title>Survey Administration Dashboard</title>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>

body{
font-family:Poppins, sans-serif;
background:#eef2f7;
margin:0;
padding:20px;
}

h1{
text-align:center;
color:#1f5e2c;
}

.filters{
display:flex;
justify-content:center;
gap:15px;
margin-top:20px;
}

select,input,button{
padding:8px 12px;
border-radius:6px;
border:1px solid #ccc;
}

button{
background:#1f5e2c;
color:white;
border:none;
cursor:pointer;
}

.cards{
display:grid;
grid-template-columns:repeat(4,1fr);
gap:20px;
margin-top:30px;
}

.card{
background:white;
padding:20px;
border-radius:12px;
box-shadow:0 4px 12px rgba(0,0,0,0.1);
text-align:center;
}

.card h3{
margin:0;
color:#666;
}

.card h2{
color:#1f5e2c;
}

.dashboard{
display:grid;
grid-template-columns:1fr 1fr 1fr;
gap:20px;
margin-top:30px;
}

.box{
background:white;
padding:20px;
border-radius:12px;
box-shadow:0 4px 12px rgba(0,0,0,0.1);
}

table{
width:100%;
border-collapse:collapse;
}

table th,table td{
padding:8px;
border-bottom:1px solid #eee;
}

.status{
padding:4px 10px;
border-radius:20px;
color:white;
font-size:12px;
}

.Pending{background:orange;}
.Completed{background:green;}
Rejected{background:red;}

.centerBox{
display:flex;
justify-content:center;
margin-top:30px;
}

.centerBox .box{
width:60%;
}

</style>

</head>

<body>

<h1>Survey Administration Dashboard</h1>

<!-- FILTERS -->

<form method="GET">

<div class="filters">

<select name="owner">

<option value="">All Surveyors</option>

<?php while($o=mysqli_fetch_assoc($owners)){ ?>

<option value="<?php echo $o['owner_name']; ?>"
<?php if($ownerFilter==$o['owner_name']) echo "selected"; ?>>

<?php echo $o['owner_name']; ?>

</option>

<?php } ?>

</select>

<input type="date" name="date" value="<?php echo $dateFilter; ?>">

<button type="submit">Apply Filter</button>

</div>

</form>

<!-- CARDS -->

<div class="cards">

<div class="card">
<h3>Total Surveyors</h3>
<h2><?php echo $totalSurveyors; ?></h2>
</div>

<div class="card">
<h3>Total Jobs</h3>
<h2><?php echo $totalJobs; ?></h2>
</div>

<div class="card">
<h3>Pending Jobs</h3>
<h2><?php echo $pendingJobs; ?></h2>
</div>

<div class="card">
<h3>Completed Jobs</h3>
<h2><?php echo $completedJobs; ?></h2>
</div>

</div>

<!-- MAIN DASHBOARD -->

<div class="dashboard">

<!-- LIVE TABLE -->

<div class="box">

<h3>Live Survey Monitoring</h3>

<table>

<tr>
<th>Survey No</th>
<th>Owner</th>
<th>Location</th>
<th>Status</th>
</tr>

<?php while($row=mysqli_fetch_assoc($live)){ ?>

<tr>

<td><?php echo $row['survey_no']; ?></td>

<td><?php echo $row['owner_name']; ?></td>

<td><?php echo $row['district']." - ".$row['taluk']; ?></td>

<td>
<span class="status <?php echo $row['status']; ?>">
<?php echo $row['status']; ?>
</span>
</td>

</tr>

<?php } ?>

</table>

</div>

<!-- STATUS PIE -->

<div class="box">

<h3>Survey Status Distribution</h3>

<canvas id="statusChart"></canvas>

</div>

<!-- DISTRICT BAR -->

<div class="box">

<h3>District Survey Activity</h3>

<canvas id="districtChart"></canvas>

</div>

</div>

<!-- TREND LINE -->

<div class="centerBox">

<div class="box">

<h3 style="text-align:center">Survey Activity Trend</h3>

<canvas id="trendChart"></canvas>

</div>

</div>

<script>

/* STATUS PIE */

var statusLabels=[];
var statusValues=[];

<?php while($s=mysqli_fetch_assoc($statusData)){ ?>

statusLabels.push("<?php echo $s['status']; ?>");
statusValues.push(<?php echo $s['total']; ?>);

<?php } ?>

new Chart(document.getElementById("statusChart"),{

type:'doughnut',

data:{
labels:statusLabels,
datasets:[{
data:statusValues,
backgroundColor:["green","orange","red"]
}]
}

});


/* DISTRICT BAR */

var dLabels=[];
var dValues=[];

<?php while($d=mysqli_fetch_assoc($districtData)){ ?>

dLabels.push("<?php echo $d['district']; ?>");
dValues.push(<?php echo $d['total']; ?>);

<?php } ?>

new Chart(document.getElementById("districtChart"),{

type:'bar',

data:{
labels:dLabels,
datasets:[{
label:'Surveys',
data:dValues,
backgroundColor:"#2e7d32"
}]
}

});


/* TREND LINE */

var tLabels=[];
var tValues=[];

<?php while($t=mysqli_fetch_assoc($trend)){ ?>

tLabels.push("<?php echo $t['survey_date']; ?>");
tValues.push(<?php echo $t['total']; ?>);

<?php } ?>

new Chart(document.getElementById("trendChart"),{

type:'line',

data:{
labels:tLabels,
datasets:[{
label:'Survey Activity',
data:tValues,
borderColor:"#1f5e2c",
backgroundColor:"rgba(46,125,50,0.2)",
fill:true,
tension:0.4
}]
}

});

</script>

</body>
</html>