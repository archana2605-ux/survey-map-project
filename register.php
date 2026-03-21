<?php
session_start();
$conn = new mysqli("localhost","root","","survey_db");
if($conn->connect_error) die("Connection failed: ".$conn->connect_error);

$error = "";

if(isset($_POST['register'])){
    $name = trim($_POST['name']);
    $login_id = trim($_POST['login_id']);
    $password = trim($_POST['password']);
    $role = 'user';

    if(empty($name) || empty($login_id) || empty($password)){
        $error = "Please fill all fields!";
    } else {
        // Check if login_id exists
        $stmt = $conn->prepare("SELECT user_id FROM users WHERE login_id=?");
        if(!$stmt) die("Prepare failed: ".$conn->error);
        $stmt->bind_param("s",$login_id);
        $stmt->execute();
        $stmt->store_result();

        if($stmt->num_rows > 0){
            $error = "Login ID already exists!";
        } else {
            // Hash password
            $hash = password_hash($password,PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (name, role, login_id, password) VALUES (?,?,?,?)");
            if(!$stmt) die("Prepare failed: ".$conn->error);
            $stmt->bind_param("ssss",$name,$role,$login_id,$hash);
            $stmt->execute();
            header("Location: login.php");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>User Registration</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
<style>
body{font-family:'Poppins',sans-serif;background:#e6f2ed;display:flex;justify-content:center;align-items:center;height:100vh;}
.container{background:#dff3e3;padding:30px;border-radius:18px;width:350px;box-shadow:0 15px 40px rgba(0,0,0,0.25);}
h2{text-align:center;color:#2e7d32;margin-bottom:20px;}
input{width:100%;padding:10px;margin:10px 0;border-radius:10px;border:1px solid #ccc;}
button{width:100%;padding:12px;background:#2e7d32;color:white;border:none;border-radius:10px;cursor:pointer;font-weight:600;}
button:hover{background:#1b5e20;}
.links{text-align:center;margin-top:15px;}
.links a{text-decoration:none;color:#2e7d32;}
.error{color:red;margin-bottom:10px;text-align:center;}
</style>
</head>
<body>
<div class="container">
    <h2>User Registration</h2>
    <?php if(!empty($error)) echo '<div class="error">'.$error.'</div>'; ?>
    <form method="POST">
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="text" name="login_id" placeholder="User ID / Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="register">Register</button>
    </form>
    <div class="links">
        Already have an account? <a href="login.php">Login Here</a>
    </div>
</div>
</body>
</html>
