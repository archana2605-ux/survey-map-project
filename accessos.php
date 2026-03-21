<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$conn = mysqli_connect("localhost","root","","survey_db");

if(!$conn){
die("Database connection failed: " . mysqli_connect_error());
}

$message="";

if(isset($_POST['submit']))
{
$name = $_POST['name'];
$user_id = $_POST['user_id'];
$login_id = $_POST['login_id'];
$password = $_POST['password'];

$role = "Surveyor";

/* Only required fields inserted */
$sql = "INSERT INTO users (user_id,name,role,login_id,password)
VALUES ('$user_id','$name','$role','$login_id','$password')";

if(mysqli_query($conn,$sql))
{
$message="Surveyor Registered Successfully!";
}
else
{
$message="Error: ".mysqli_error($conn);
}
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Surveyor Registration</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>

body{
font-family:'Poppins',sans-serif;
background:#e6f2ed;
display:flex;
justify-content:center;
align-items:center;
min-height:100vh;
margin:0;
}

.container{
background:#dff3e3;
padding:30px;
border-radius:18px;
width:450px;
box-shadow:0 15px 40px rgba(0,0,0,0.25);
}

h2{
text-align:center;
color:#2e7d32;
margin-bottom:20px;
}

label{
font-weight:500;
color:#333;
}

input, select{
width:100%;
padding:10px;
margin:6px 0 12px 0;
border-radius:10px;
border:1px solid #ccc;
font-family:'Poppins';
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

.role-box{
background:#e8f5e9;
}

</style>

</head>

<body>

<div class="container">

<h2>Surveyor Registration</h2>

<?php
if(!empty($message)){
echo "<div class='message'>$message</div>";
}
?>

<form method="POST">

<label>Full Name</label>
<input type="text" name="name" placeholder="Enter Surveyor Name" required>

<label>User ID</label>
<input type="text" name="user_id" placeholder="Example: SURV001" required>

<label>Login ID</label>
<input type="text" name="login_id" placeholder="Enter Login Username" required>

<label>Password</label>
<input type="password" name="password" placeholder="Enter Password" required>

<label>Email Address (Reference)</label>
<input type="email" placeholder="Enter Email">

<label>Phone Number (Reference)</label>
<input type="text" placeholder="Enter Mobile Number">

<label>Qualification (Reference)</label>
<input type="text" placeholder="Example: Diploma in Land Surveying">

<label>Years of Experience (Reference)</label>
<input type="number" placeholder="Enter Years of Experience">

<label>Role</label>
<input class="role-box" type="text" value="Surveyor" readonly>

<label>Department (Reference)</label>
<select>

<option value="">Select Department</option>

<option>Land Surveying Division</option>

<option>Construction Survey Division</option>

<option>Geospatial & Mapping Division</option>

<option>GIS & Remote Sensing</option>

</select>

<button type="submit" name="submit">Register Surveyor</button>

</form>

</div>

</body>
</html>