<?php
session_start();

/* Get survey number */
$survey_no = $_POST['survey_no'] ?? ($_SESSION['survey_no'] ?? 0);
$_SESSION['survey_no'] = $survey_no;

/* DB connection */
$conn = mysqli_connect("localhost","root","","survey_db");
if(!$conn){ die("Database connection error"); }

/* ---------------- LIVE SURVEY STATUS ---------------- */
$liveSurveys = [];
if($survey_no){
    $stmt = $conn->prepare(
        "SELECT survey_no, owner_name, status
         FROM surveys
         WHERE survey_no = ?
         ORDER BY created_at DESC"
    );
    $stmt->bind_param("i", $survey_no);
    $stmt->execute();
    $res = $stmt->get_result();

    while($row = $res->fetch_assoc()){
        $row['status'] = $row['status'] ? strtolower($row['status']) : 'pending';
        $liveSurveys[] = $row;
    }
    $stmt->close();
}

/* ---------------- BAR + LINE DATA : LAND AREA VARIATION ---------------- */
$barLabels = [];
$barValues = [];

if($survey_no){
    $stmt = $conn->prepare(
        "SELECT land_area
         FROM surveys
         WHERE survey_no = ?
         ORDER BY created_at ASC"
    );
    $stmt->bind_param("i", $survey_no);
    $stmt->execute();
    $res = $stmt->get_result();

    $i = 1;
    while($row = $res->fetch_assoc()){
        $barLabels[] = "Attempt ".$i;
        $barValues[] = (float)$row['land_area'];
        $i++;
    }
    $stmt->close();
}

/* ---------------- PIE CHART DATA ---------------- */
$statuses = ['approved'=>0,'rejected'=>0,'pending'=>0];
if($survey_no){
    $stmt = $conn->prepare(
        "SELECT status, COUNT(*) total
         FROM surveys
         WHERE survey_no = ?
         GROUP BY status"
    );
    $stmt->bind_param("i", $survey_no);
    $stmt->execute();
    $res = $stmt->get_result();

    while($row = $res->fetch_assoc()){
        $key = $row['status'] ? strtolower($row['status']) : 'pending';
        if(isset($statuses[$key])){
            $statuses[$key] = (int)$row['total'];
        }
    }
    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
<title>Survey Performance Dashboard</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
body{font-family:Arial;background:#f5f5ff;padding:20px}

/* LOADER */
#loader{
  position:fixed;
  top:0;left:0;
  width:100%;height:100%;
  background:#f5f5ff;
  display:flex;
  flex-direction:column;
  align-items:center;
  justify-content:center;
  z-index:9999;
}
.spinner{
  width:60px;height:60px;
  border:6px solid #ddd;
  border-top:6px solid #1b5e20;
  border-radius:50%;
  animation:spin 1s linear infinite;
}
@keyframes spin{
  0%{transform:rotate(0deg)}
  100%{transform:rotate(360deg)}
}

.dashboard{display:flex;gap:20px;flex-wrap:wrap}

.card{
  background:#fff;
  border-radius:15px;
  padding:20px;
  flex:1;
  min-width:300px;
  box-shadow:0 6px 15px rgba(0,0,0,.1)
}

.card-title{font-weight:bold;color:#1b5e20;margin-bottom:15px}

table{width:100%;border-collapse:collapse}
th,td{padding:10px;border-bottom:1px solid #ddd;text-align:left}

.badge{padding:4px 10px;border-radius:10px;color:#fff;font-size:.85em}
.approved{background:#4caf50}
.rejected{background:#f44336}
.pending{background:#ff9800}

.form-box{text-align:center;margin-bottom:25px}
input{padding:8px;border-radius:8px;border:1px solid #ccc;width:200px}
button{padding:8px 15px;border:none;border-radius:8px;background:#1b5e20;color:#fff;cursor:pointer}

.empty{text-align:center;color:#777;padding:30px}

canvas{height:300px!important}
</style>
</head>

<body>

<!-- LOADING SCREEN -->
<div id="loader">
  <div class="spinner"></div>
  <p>Loading survey data…</p>
</div>

<h2 style="text-align:center;color:#1b5e20">Survey Performance Dashboard</h2>

<div class="form-box">
<form method="post">
  <input type="number" name="survey_no" required placeholder="Enter Survey No"
         value="<?= htmlspecialchars($survey_no) ?>">
  <button type="submit">View</button>
</form>
</div>

<?php if($survey_no): ?>
<div class="dashboard">

<!-- LIVE STATUS -->
<div class="card">
<div class="card-title">Live Survey Status</div>
<table>
<tr><th>Survey No</th><th>Owner</th><th>Status</th></tr>
<?php foreach($liveSurveys as $s): ?>
<tr>
<td><?= $s['survey_no'] ?></td>
<td><?= htmlspecialchars($s['owner_name'] ?: 'N/A') ?></td>
<td><span class="badge <?= $s['status'] ?>"><?= ucfirst($s['status']) ?></span></td>
</tr>
<?php endforeach; ?>
</table>
</div>

<!-- BAR + LINE -->
<div class="card">
<div class="card-title">Land Area Variation (Trend)</div>
<canvas id="barChart"></canvas>
</div>

<!-- PIE -->
<div class="card">
<div class="card-title">Survey Status Distribution</div>
<canvas id="pieChart"></canvas>
</div>

</div>
<?php else: ?>
<div class="empty">Please enter a Survey Number</div>
<?php endif; ?>

<script>
/* HIDE LOADER */
window.onload = () => document.getElementById("loader").style.display="none";

/* BAR + LINE TREND */
new Chart(document.getElementById('barChart'),{
data:{
labels: <?= json_encode($barLabels ?: ['No Data']) ?>,
datasets:[
{
type:'bar',
label:'Land Area',
data: <?= json_encode($barValues ?: [0]) ?>,
backgroundColor:'#1b5e20',
borderRadius:8,
barThickness:35
},
{
type:'line',
label:'Trend',
data: <?= json_encode($barValues ?: [0]) ?>,
borderColor:'#ff9800',
tension:0.4,
pointRadius:5,
fill:false
}
]
},
options:{
scales:{
y:{
beginAtZero:false,
ticks:{stepSize:0.5},
title:{display:true,text:'Land Area'}
},
x:{
title:{display:true,text:'Survey Attempts'}
}
},
plugins:{legend:{position:'bottom'}}
}
});

/* PIE CHART */
new Chart(document.getElementById('pieChart'),{
type:'doughnut',
data:{
labels:['Approved','Rejected','Pending'],
datasets:[{
data:[
<?= $statuses['approved'] ?>,
<?= $statuses['rejected'] ?>,
<?= $statuses['pending'] ?>
],
backgroundColor:['#4caf50','#f44336','#ff9800']
}]
},
options:{plugins:{legend:{position:'bottom'}}}
});
</script>

</body>
</html>
