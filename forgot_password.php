<?php
$conn = new mysqli("localhost","root","","survey_db");
$message = "";

if(isset($_POST['reset'])){
    $login_id = $_POST['login_id'];
    $new_password = $_POST['new_password'];

    if(!empty($login_id) && !empty($new_password)){
        $hashed = password_hash($new_password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE users SET password=? WHERE login_id=?");
        $stmt->bind_param("ss",$hashed,$login_id);
        if($stmt->execute() && $stmt->affected_rows>0){
            $message = "Password updated successfully. You can login now.";
        } else {
            $message = "Invalid Login ID!";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Forgot Password</title>
<style>
body{font-family:Arial;background:#e6f2ed;display:flex;justify-content:center;align-items:center;height:100vh;}
.box{background:white;padding:30px;border-radius:10px;width:320px;text-align:center;box-shadow:0 10px 30px rgba(0,0,0,0.3);}
input{width:100%;padding:10px;margin:10px 0;}
button{width:100%;padding:10px;background:#2e7d32;color:white;border:none;border-radius:5px;}
a{display:block;margin-top:15px;color:#2e7d32;text-decoration:none;}
.msg{color:green;}
</style>
</head>
<body>

<div class="box">
<h3>Reset Password</h3>
<form method="POST">
    <input type="text" name="login_id" placeholder="Enter Login ID" required>
    <input type="password" name="new_password" placeholder="New Password" required>
    <button type="submit" name="reset">Change Password</button>
</form>

<div class="msg"><?php echo $message; ?></div>
<a href="login.php">Back to Login</a>
</div>

</body>
</html>
