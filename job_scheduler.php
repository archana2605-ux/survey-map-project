<?php
$conn = mysqli_connect("localhost","root","","survey_db");
if(!$conn){ die("Database connection error"); }

$message = "";

if(isset($_POST['submit'])){
    $survey_no = $_POST['survey_no'];
    $client_name = $_POST['client_name'];
    $district = $_POST['district'];
    $taluk = $_POST['taluk'];
    $survey_date = $_POST['survey_date'];
    $survey_time = $_POST['survey_time'];
    $surveyor_name = $_POST['surveyor_name'];

    $location = $district . " - " . $taluk;

    $sql = "INSERT INTO survey_jobs 
            (survey_no, client_name, location, survey_date, survey_time, surveyor_name)
            VALUES 
            ('$survey_no','$client_name','$location','$survey_date','$survey_time','$surveyor_name')";

    if(mysqli_query($conn,$sql)){
        $message = "Job Scheduled Successfully!";
    } else {
        $message = "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Schedule Survey Job</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>
body{
    font-family:'Poppins',sans-serif;
    background:#e6f2ed;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

.container{
    background:#dff3e3;
    padding:30px;
    border-radius:18px;
    width:420px;
    box-shadow:0 15px 40px rgba(0,0,0,0.25);
}

h2{
    text-align:center;
    color:#2e7d32;
    margin-bottom:20px;
}

input, select{
    width:100%;
    padding:10px;
    margin:10px 0;
    border-radius:10px;
    border:1px solid #ccc;
}

button{
    width:100%;
    padding:12px;
    background:#2e7d32;
    color:white;
    border:none;
    border-radius:10px;
    cursor:pointer;
    font-weight:600;
}

button:hover{
    background:#1b5e20;
}

.message{
    text-align:center;
    margin-bottom:15px;
    color:#2e7d32;
    font-weight:600;
}

.map-link{
    text-align:center;
    margin-top:10px;
}
.map-link a{
    color:#1b5e20;
    font-weight:600;
    text-decoration:none;
}
</style>

<script>
const taluks = {
    "Bangalore Urban": ["Bangalore North","Bangalore South","Anekal"],
    "Mysore": ["Mysore","Nanjangud","Hunsur"],
    "Tumkur": ["Tumkur","Gubbi","Tiptur"]
};

function updateTaluks(){
    let district = document.getElementById("district").value;
    let talukSelect = document.getElementById("taluk");
    talukSelect.innerHTML = "<option value=''>Select Taluk</option>";

    if(taluks[district]){
        taluks[district].forEach(function(taluk){
            let option = document.createElement("option");
            option.value = taluk;
            option.text = taluk;
            talukSelect.add(option);
        });
    }

    updateMap();
}

function updateMap(){
    let district = document.getElementById("district").value;
    let taluk = document.getElementById("taluk").value;

    if(district && taluk){
        let query = district + " " + taluk;
        let mapURL = "https://www.google.com/maps?q=" + encodeURIComponent(query);
        document.getElementById("mapDisplay").innerHTML =
            "<a href='"+mapURL+"' target='_blank'>View Location on Map</a>";
    } else {
        document.getElementById("mapDisplay").innerHTML = "";
    }
}
</script>
</head>

<body>

<div class="container">
    <h2>Schedule Land Survey Job</h2>

    <?php if(!empty($message)) echo "<div class='message'>$message</div>"; ?>

    <form method="POST">
        <input type="text" name="survey_no" placeholder="Survey No" required>
        <input type="text" name="client_name" placeholder="Client Name" required>

        <select name="district" id="district" onchange="updateTaluks()" required>
            <option value="">Select District</option>
            <option value="Bangalore Urban">Bangalore Urban</option>
            <option value="Mysore">Mysore</option>
            <option value="Tumkur">Tumkur</option>
        </select>

        <select name="taluk" id="taluk" onchange="updateMap()" required>
            <option value="">Select Taluk</option>
        </select>

        <div class="map-link" id="mapDisplay"></div>

        <input type="date" name="survey_date" required>
        <input type="time" name="survey_time" required>

        <input type="text" name="surveyor_name" placeholder="Surveyor Name" required>

        <!-- Added Add Surveyor Button -->
        

        <button type="submit" name="submit">Schedule Job</button>

        <button type="button" 
                onclick="window.location.href='accessos.php'" 
                style="background:#388e3c; margin-top:5px;">
             Add Surveyor
        </button>
    </form>
</div>

</body>
</html>
