<?php
$conn = mysqli_connect("localhost","root","","survey_db");

$survey_no = $_GET['survey_no'];

$query = "SELECT * FROM surveys WHERE survey_no='$survey_no' AND status='Approved' LIMIT 1";
$result = mysqli_query($conn,$query);

if(mysqli_num_rows($result)>0){

$row = mysqli_fetch_assoc($result);

echo json_encode([
"status"=>"ok",
"latitude"=>$row['latitude'],
"longitude"=>$row['longitude'],
"owner"=>$row['owner_name'],
"village"=>$row['village'],
"district"=>$row['district'],
"area"=>$row['land_area'],
"pdf"=>"pdfs/".$row['owner_pdf'],
"photo"=>"photos/".$row['survey_photo']
]);

}else{
echo json_encode(["status"=>"no"]);
}
?>