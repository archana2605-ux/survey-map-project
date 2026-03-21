<?php
session_start();

error_reporting(E_ALL);
ini_set('display_errors', 1);

/* LOGIN CHECK */
if(!isset($_SESSION['name'])){
    header("Location: login.php");
    exit();
}

/* DATABASE CONNECTION */
$conn = mysqli_connect("localhost","root","","survey_db");
if(!$conn){
    die("Database Connection Failed: " . mysqli_connect_error());
}

/* GET JOB ID */
$job_id = isset($_GET['job_id']) ? intval($_GET['job_id']) : 0;
if($job_id <= 0){
    die("Invalid Job ID");
}

/* FETCH JOB DETAILS */
$stmt = $conn->prepare("SELECT * FROM survey_jobs WHERE id=?");
$stmt->bind_param("i",$job_id);
$stmt->execute();
$result = $stmt->get_result();
$job_data = $result->fetch_assoc();

if(!$job_data){
    die("Job not found");
}

/* SAVE SURVEY */
if(isset($_POST['save'])){

    $survey_name = trim($_POST['survey_name']);
    $owner       = trim($_POST['owner_name']);
    $survey_no   = trim($_POST['survey_no']);
    $land_type   = $_POST['land_type'];
    $land_area   = trim($_POST['land_area']);
    $district    = $_POST['district'];
    $taluk       = trim($_POST['taluk']);
    $village     = trim($_POST['village']);
    $pincode     = trim($_POST['pincode']);
    $lat         = $_POST['latitude'];
    $lng         = $_POST['longitude'];
    $date        = $_POST['survey_date'];
    $desc        = !empty($_POST['description']) ? trim($_POST['description']) : "No description";

    if(empty($lat) || empty($lng)){
        echo "<script>alert('Please select location on map');</script>";
    } else {

        /* CREATE FOLDERS */
        if(!is_dir("uploads/pdfs")) mkdir("uploads/pdfs",0777,true);
        if(!is_dir("uploads/photos")) mkdir("uploads/photos",0777,true);

        $pdf_name = "";
        $photo_name = "";

        /* PDF UPLOAD */
        if(!empty($_FILES['owner_pdf']['name'])){
            $pdf_name = time() . "_pdf_" . basename($_FILES['owner_pdf']['name']);
            move_uploaded_file($_FILES['owner_pdf']['tmp_name'], "uploads/pdfs/" . $pdf_name);
        }

        /* PHOTO UPLOAD */
        if(!empty($_FILES['survey_photo']['name'])){
            $photo_name = time() . "_img_" . basename($_FILES['survey_photo']['name']);
            move_uploaded_file($_FILES['survey_photo']['tmp_name'], "uploads/photos/" . $photo_name);
        }

        /* DEFAULT STATUS */
        $status = "Pending";

        /* INSERT QUERY */
        $stmt = $conn->prepare("
            INSERT INTO surveys
            (job_id,survey_name,owner_name,survey_no,land_type,land_area,
             district,taluk,village,pincode,latitude,longitude,
             survey_date,description,owner_pdf,survey_photo,status)
            VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)
        ");

        $stmt->bind_param(
            "issssssssssssssss",
            $job_id,$survey_name,$owner,$survey_no,$land_type,$land_area,
            $district,$taluk,$village,$pincode,$lat,$lng,
            $date,$desc,$pdf_name,$photo_name,$status
        );

        if($stmt->execute()){

            /* UPDATE JOB STATUS */
            $update = $conn->prepare("UPDATE survey_jobs SET status='Completed' WHERE id=?");
            $update->bind_param("i",$job_id);
            $update->execute();

            echo "<script>alert('Survey Saved Successfully'); window.location='surveyor_dashboard.php';</script>";
            exit();

        } else {
            echo "Insert Error: " . $stmt->error;
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Survey</title>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<style>
body{
    font-family:Arial;
    background:#eef6f0;
    margin:0;
}
.container{
    max-width:900px;
    margin:20px auto;
    background:#fff;
    padding:25px;
    border-radius:10px;
    box-shadow:0 0 15px rgba(0,0,0,0.1);
}
input,select,textarea,button{
    width:100%;
    padding:10px;
    margin:6px 0;
    border:1px solid #ccc;
    border-radius:5px;
}
button{
    background:#1b5e20;
    color:white;
    border:none;
    cursor:pointer;
}
.location-map{
    display:flex;
    flex-wrap:wrap;
    gap:20px;
}
.location-fields{
    flex:1 1 300px;
}
#map{
    flex:1 1 350px;
    height:300px;
}
.job-box{
    background:#e8f5e9;
    padding:10px;
    border-radius:8px;
    margin-bottom:15px;
}
</style>
</head>

<body>

<div class="container">
<h2>Add Survey</h2>

<?php if($job_data){ ?>
<div class="job-box">
<b>Assigned Job</b><br>
Survey No: <?= htmlspecialchars($job_data['survey_no']) ?><br>
Client: <?= htmlspecialchars($job_data['client_name']) ?><br>
Location: <?= htmlspecialchars($job_data['location']) ?><br>
Date: <?= htmlspecialchars($job_data['survey_date']) ?>
</div>
<?php } ?>

<form method="POST" enctype="multipart/form-data">

<input type="text" name="survey_name" placeholder="Survey Name" required>

<input type="text" name="owner_name" placeholder="Owner Name" required>

<input type="text" name="survey_no"
value="<?= htmlspecialchars($job_data['survey_no']) ?>" readonly>

<select name="land_type">
<option>Agricultural</option>
<option>Residential</option>
<option>Commercial</option>
</select>

<input type="text" name="land_area" placeholder="Land Area">

<div class="location-map">

<div class="location-fields">

<select name="district" required>
<option value="">Select District</option>
<option>Bangalore</option>
<option>Mysore</option>
</select>

<input type="text" name="taluk" placeholder="Taluk">
<input type="text" name="village" placeholder="Village">
<input type="text" name="pincode" placeholder="Pincode">

<input type="hidden" id="latitude" name="latitude">
<input type="hidden" id="longitude" name="longitude">

</div>

<div id="map"></div>

</div>

<input type="date" name="survey_date" required>

<textarea name="description" placeholder="Description"></textarea>

<label>Owner PDF</label>
<input type="file" name="owner_pdf">

<label>Survey Photo</label>
<input type="file" name="survey_photo">

<button name="save">Submit Survey</button>

</form>
</div>

<script>
var map = L.map('map').setView([12.97,77.59],10);

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png')
.addTo(map);

var marker;

map.on('click',function(e){
    if(marker) map.removeLayer(marker);

    marker = L.marker(e.latlng).addTo(map);

    document.getElementById('latitude').value = e.latlng.lat;
    document.getElementById('longitude').value = e.latlng.lng;
});
</script>

</body>
</html>