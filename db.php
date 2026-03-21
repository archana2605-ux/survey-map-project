<?php
$conn = new mysqli("localhost","root","","survey_db");
if($conn->connect_error){
    die("Database connection failed");
}
?>
