<?php
include "db.php";
$result = mysqli_query($conn,"SELECT * FROM surveys");
?>

<!DOCTYPE html>
<html>
<head>
<title>View Surveys</title>
</head>
<body>

<h2>Survey List</h2>

<table border="1" cellpadding="8">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Location</th>
    <th>Date</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>
<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['survey_name']; ?></td>
    <td><?php echo $row['location']; ?></td>
    <td><?php echo $row['survey_date']; ?></td>
</tr>
<?php } ?>

</table>

</body>
</html>
