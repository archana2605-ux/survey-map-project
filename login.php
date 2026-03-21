<?php
session_start();

// Database connection
$conn = new mysqli("localhost","root","","survey_db");
if($conn->connect_error){
    die("Connection failed: ".$conn->connect_error);
}

$error = "";

if(isset($_POST['login'])){
    $login_id = trim($_POST['login_id']);
    $password = trim($_POST['password']);
    $role     = $_POST['role'];

    if(empty($login_id) || empty($password)){
        $error = "Please enter both Login ID and Password";
    } else {

        $stmt = $conn->prepare(
            "SELECT password, name FROM users WHERE login_id=? AND role=? LIMIT 1"
        );
        $stmt->bind_param("ss",$login_id,$role);
        $stmt->execute();
        $stmt->store_result();
        $stmt->bind_result($db_password,$db_name);

        if($stmt->num_rows === 1){
            $stmt->fetch();

            if(password_verify($password,$db_password) || $password === $db_password){

                // ✅ IMPORTANT SESSION FIX
                $_SESSION['username'] = $login_id; // login id
                $_SESSION['name']     = $db_name;  // real person name
                $_SESSION['role']     = $role;

                // Role-based redirect
                if($role === "surveyor"){
                    header("Location: ../dashboards/surveyor_dashboard.php");
                    exit;
                } elseif($role === "official"){
                    header("Location: ../dashboards/official_dashboard.php");
                    exit;
                } elseif($role === "user"){
                    header("Location: ../dashboards/user_dashboard.php");
                    exit;
                } else {
                    $error = "Unknown role!";
                }

            } else {
                $error = "Invalid password!";
            }
        } else {
            $error = "Invalid Login ID or Role!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login - Land Survey System</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}
body{height:100vh;background:#e6f2ed;display:flex;align-items:center;justify-content:center;}
.container{width:1100px;height:600px;display:flex;border-radius:18px;overflow:hidden;box-shadow:0 15px 40px rgba(0,0,0,0.35);}
.left{width:50%;background:#1b5e20;padding:25px;display:flex;flex-direction:column;}
.left h1{color:#fff;font-size:24px;}
.left p{color:#c8e6c9;font-size:14px;margin-bottom:12px;}
#map{flex:1;border-radius:15px;border:3px solid rgba(255,255,255,0.4);}
.right{width:50%;background:#dff3e3;display:flex;align-items:center;justify-content:center;}
.login-box{width:80%;max-width:360px;text-align:center;color:#2e7d32;}

.user-type-container{display:flex;gap:10px;margin-bottom:25px;}
.user-type-box{
    flex:1;padding:15px 5px;background:#c8e6c9;border-radius:10px;
    cursor:pointer;border:2px solid transparent;transition:.3s;
}
.user-type-box:hover{background:#a5d6a7;transform:translateY(-3px);}
.user-type-box.active{background:#2e7d32;color:#fff;border-color:#1b5e20;}
.user-type-box i{font-size:24px;margin-bottom:8px;display:block;}
.user-type-box span{font-size:13px;font-weight:600;}

.input-group{
    position:relative;background:#c8e6c9;border-radius:40px;
    height:54px;margin-bottom:20px;display:flex;align-items:center;
}
.input-group input{
    width:100%;border:none;background:none;outline:none;padding:0 72px;
}
.icon-circle{
    width:52px;height:52px;background:#fff;border-radius:50%;
    position:absolute;display:flex;align-items:center;justify-content:center;
    box-shadow:0 4px 10px rgba(0,0,0,.15);
}
.icon-left{left:-6px;}
.icon-right{right:-6px;}

.login-btn{
    width:100%;padding:14px;border:none;border-radius:40px;
    background:#2e7d32;color:#fff;font-weight:600;cursor:pointer;
}
.login-btn:hover{background:#1b5e20;}

.error{color:red;margin-bottom:10px;font-size:14px;}
.links{margin-top:12px;font-size:13px;}
.links a{color:#2e7d32;text-decoration:none;font-weight:500;}
.links a:hover{text-decoration:underline;}
</style>
</head>

<body>

<div class="container">

<div class="left">
    <h1>Land Survey System</h1>
    <p>Official Land & Boundary Monitoring</p>
    <div id="map"></div>
</div>

<div class="right">
<div class="login-box">

<?php if($error) echo "<div class='error'>$error</div>"; ?>

<div class="user-type-container">
    <div class="user-type-box active" data-role="surveyor">
        <i class="fa-solid fa-ruler-combined"></i>
        <span>SURVEYOR</span>
    </div>
    <div class="user-type-box" data-role="official">
        <i class="fa-solid fa-landmark"></i>
        <span>OFFICIAL</span>
    </div>
    <div class="user-type-box" data-role="user">
        <i class="fa-solid fa-user"></i>
        <span>USER</span>
    </div>
</div>

<form method="POST">
<input type="hidden" name="role" id="roleInput" value="surveyor">

<div class="input-group">
    <div class="icon-circle icon-left">
        <i class="fa-solid fa-id-card"></i>
    </div>
    <input type="text" name="login_id" id="loginId" placeholder="Surveyor ID" required>
</div>

<div class="input-group">
    <input type="password" name="password" placeholder="Password" required>
    <div class="icon-circle icon-right">
        <i class="fa-solid fa-lock"></i>
    </div>
</div>

<button class="login-btn" name="login">LOGIN</button>

<div class="links" id="extraLinks">
    <a href="forgot_password.php">Forgot Password?</a>
</div>
</form>

</div>
</div>
</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
var map = L.map('map').setView([12.9716,77.5946],12);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);
L.marker([12.9716,77.5946]).addTo(map).bindPopup("Survey Area - Bengaluru");

const boxes = document.querySelectorAll('.user-type-box');
const roleInput = document.getElementById('roleInput');
const loginId = document.getElementById('loginId');
const extraLinks = document.getElementById('extraLinks');

boxes.forEach(box=>{
    box.onclick = ()=>{
        boxes.forEach(b=>b.classList.remove('active'));
        box.classList.add('active');

        const role = box.dataset.role;
        roleInput.value = role;

        loginId.placeholder =
            role === 'surveyor' ? 'Surveyor ID' :
            role === 'official' ? 'Official ID' :
            'User ID / Email';

        if(role === 'user'){
            extraLinks.innerHTML = `
                <a href="forgot_password.php">Forgot Password?</a><br>
                New here? <a href="register.php">Register</a>
            `;
        } else {
            extraLinks.innerHTML = `<a href="forgot_password.php">Forgot Password?</a>`;
        }
    };
});
</script>

</body>
</html>