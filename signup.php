<?php
/* ================= DATABASE CONNECTION ================= */
$conn = new mysqli("localhost", "root", "", "land_survey");

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

/* ================= FORM SUBMISSION ================= */
$success = $error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $user_type  = $_POST['user_type'];
    $full_name  = trim($_POST['full_name']);
    $email      = trim($_POST['email']);
    $phone      = trim($_POST['phone']);
    $department = $_POST['department'] ?? "";
    $username   = trim($_POST['username']);
    $password   = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // ✅ Basic validation
    if ($password !== $confirm_password) {
        $error = "Passwords do not match!";
    } else {
        // Check if username/email already exists
        $stmt = $conn->prepare("SELECT * FROM users WHERE username=? OR email=?");
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $error = "Username or Email already exists!";
        } else {
            $hashed_pass = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare("INSERT INTO users 
                (user_type, full_name, email, phone, department, username, password)
                VALUES (?,?,?,?,?,?,?)");
            $stmt->bind_param("sssssss", $user_type, $full_name, $email, $phone, $department, $username, $hashed_pass);

            if ($stmt->execute()) {
                $success = "Registration successful! Redirecting to login...";
                header("refresh:2;url=login.php"); // redirect after 2 seconds
            } else {
                $error = "Registration failed! Please try again.";
            }
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Land Survey Management System - Sign Up</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}
body{height:100vh;background:#e6f2ed;display:flex;align-items:center;justify-content:center;}
.container{width:1100px;height:600px;display:flex;border-radius:18px;overflow:hidden;box-shadow:0 15px 40px rgba(0,0,0,.35);}
.left{width:50%;background:#1b5e20;padding:25px;display:flex;flex-direction:column;}
.left h1{color:#fff;font-size:24px;margin-bottom:6px;}
.left p{color:#c8e6c9;font-size:14px;margin-bottom:12px;}
#map{flex:1;border-radius:15px;border:3px solid rgba(255,255,255,.4);}
.right{width:50%;background:#dff3e3;display:flex;align-items:center;justify-content:center;}
.signup-box{width:90%;max-width:400px;text-align:center;color:#2e7d32;}
.signup-box h2{margin-bottom:20px;}
.user-type-container{display:flex;gap:10px;margin-bottom:20px;}
.user-type-box{flex:1;padding:15px;background:#c8e6c9;border-radius:10px;cursor:pointer;transition:0.3s;}
.user-type-box.active{background:#2e7d32;color:#fff;}
.input-group{background:#c8e6c9;border-radius:40px;height:50px;margin-bottom:15px;display:flex;align-items:center;padding:0 20px;}
.input-group input,.input-group select{width:100%;border:none;outline:none;background:none;font-size:14px;color:#2e7d32;}
.form-row{display:flex;gap:10px;}
.signup-btn{width:100%;padding:12px;border:none;border-radius:40px;background:#2e7d32;color:#fff;font-weight:600;cursor:pointer;transition:0.3s;}
.signup-btn:hover{background:#1b5e20;}
.message{margin-bottom:15px;font-size:14px;}
.error{color:red;}
.success{color:green;}
</style>
</head>
<body>

<div class="container">

<!-- MAP SECTION -->
<div class="left">
    <h1>Land Survey System</h1>
    <p>Current Location Detection</p>
    <div id="map"></div>
</div>

<!-- SIGNUP SECTION -->
<div class="right">
<div class="signup-box">

<h2>CREATE ACCOUNT</h2>

<?php if($error): ?>
<div class="message error"><?php echo $error; ?></div>
<?php endif; ?>
<?php if($success): ?>
<div class="message success"><?php echo $success; ?></div>
<?php endif; ?>

<div class="user-type-container">
    <div class="user-type-box active" data-user="surveyor">SURVEYOR</div>
    <div class="user-type-box" data-user="govt">GOVT OFFICIAL</div>
    <div class="user-type-box" data-user="user">USER</div>
</div>

<form method="POST">
<input type="hidden" name="user_type" id="user_type" value="surveyor">

<div class="input-group">
    <input type="text" name="full_name" placeholder="Full Name" required>
</div>

<div class="input-group">
    <input type="email" name="email" placeholder="Email" required>
</div>

<div class="form-row">
    <div class="input-group">
        <input type="tel" name="phone" placeholder="Phone" required>
    </div>
    <div class="input-group">
        <select name="department" id="department">
            <option value="">Department</option>
            <option>Survey</option>
            <option>Revenue</option>
            <option>Urban</option>
        </select>
    </div>
</div>

<div class="input-group">
    <input type="text" name="username" placeholder="Username" required>
</div>

<div class="form-row">
    <div class="input-group">
        <input type="password" name="password" placeholder="Password" required>
    </div>
    <div class="input-group">
        <input type="password" name="confirm_password" placeholder="Confirm Password" required>
    </div>
</div>

<button class="signup-btn" type="submit">SIGN UP</button>
</form>

</div>
</div>
</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
/* ================= MAP ================= */
var map = L.map('map').setView([20.5937, 78.9629], 5);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{
    attribution:'© OpenStreetMap'
}).addTo(map);

if (navigator.geolocation) {
    navigator.geolocation.getCurrentPosition(function(pos){
        let lat = pos.coords.latitude;
        let lon = pos.coords.longitude;
        map.setView([lat, lon], 15);
        L.marker([lat, lon]).addTo(map)
         .bindPopup("📍 Your Location").openPopup();
    });
}

/* ================= USER TYPE LOGIC ================= */
const boxes = document.querySelectorAll('.user-type-box');
const dept = document.getElementById('department');
const userTypeInput = document.getElementById('user_type');

boxes.forEach(box=>{
    box.addEventListener('click',()=>{
        boxes.forEach(b=>b.classList.remove('active'));
        box.classList.add('active');
        userTypeInput.value = box.dataset.user;

        if(box.dataset.user === 'user'){
            dept.disabled = true;
            dept.value = "";
        } else {
            dept.disabled = false;
        }
    });
});
</script>

</body>
</html>
