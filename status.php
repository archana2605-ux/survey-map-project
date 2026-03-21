<?php
$conn = mysqli_connect("localhost","root","","survey_db");
if(!$conn){ die("Database connection error"); }

/* FETCH SURVEYS */
$result = mysqli_query($conn,
    "SELECT *,
     COALESCE(status,'Pending') AS final_status
     FROM surveys
     ORDER BY id DESC"
);
?>

<!DOCTYPE html>
<html>
<head>
<title>Survey Task Status</title>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<style>
body{font-family:Arial,sans-serif;background:#eef6f0;margin:0;padding:0;}
.container{width:95%;margin:20px auto;}

table{
  width:100%;
  border-collapse:collapse;
  background:#fff;
  border-radius:10px;
  overflow:hidden;
}

th,td{
  padding:10px;
  border-bottom:1px solid #ccc;
  text-align:left;
  vertical-align:top;
}

th{background:#1b5e20;color:#fff;}

.status{
  padding:5px 10px;
  border-radius:5px;
  color:white;
}
.status.Pending{background:orange;}
.status.Approved{background:green;}
.status.Rejected{background:red;}

.edit-link{
  display:inline-block;
  margin-top:6px;
  font-size:13px;
  color:#1b5e20;
  font-weight:bold;
  text-decoration:none;
}
.edit-link:hover{text-decoration:underline;}

.map-small{
  width:250px;
  height:150px;
  border:1px solid #ccc;
  border-radius:5px;
  margin-top:5px;
}

img.photo-thumb{width:100px;border-radius:5px;}

.back-box{text-align:center;margin:25px 0;}
.back-link{
  background:#1b5e20;
  color:#fff;
  padding:10px 18px;
  border-radius:6px;
  text-decoration:none;
}
</style>
</head>

<body>
<div class="container">

<h2>Survey Task Status</h2>

<table>
<tr>
<th>ID</th>
<th>Survey Name</th>
<th>Owner</th>
<th>District / Taluk / Village</th>
<th>Map</th>
<th>PDF</th>
<th>Photo</th>
<th>Status</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)): ?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= htmlspecialchars($row['survey_name']) ?></td>
<td><?= htmlspecialchars($row['owner_name']) ?></td>
<td><?= htmlspecialchars($row['district']) ?>/<?= htmlspecialchars($row['taluk']) ?>/<?= htmlspecialchars($row['village']) ?></td>

<!-- MAP -->
<td>
<div id="map<?= $row['id'] ?>" class="map-small"></div>
<script>
L.map('map<?= $row['id'] ?>',{scrollWheelZoom:false})
 .setView([<?= $row['latitude'] ?>, <?= $row['longitude'] ?>],12)
 .addLayer(
   L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png')
 )
 .addLayer(L.marker([<?= $row['latitude'] ?>, <?= $row['longitude'] ?>]));
</script>
</td>

<!-- PDF -->
<td>
<?php if($row['owner_pdf']): ?>
<a href="uploads/pdfs/<?= $row['owner_pdf'] ?>" target="_blank">View PDF</a>
<?php else: ?>No PDF<?php endif; ?>
</td>

<!-- PHOTO -->
<td>
<?php if($row['survey_photo']): ?>
<img src="uploads/photos/<?= $row['survey_photo'] ?>" class="photo-thumb">
<?php else: ?>No Photo<?php endif; ?>
</td>

<!-- STATUS + RESUBMIT -->
<td>
<span class="status <?= $row['final_status'] ?>">
<?= $row['final_status'] ?>
</span>

<?php if($row['final_status'] === 'Rejected'): ?>
<br>
<a class="edit-link" href="add_survey.php?id=<?= $row['id'] ?>">
✎ Edit & Re-Submit
</a>
<?php endif; ?>
</td>

</tr>
<?php endwhile; ?>

</table>

<div class="back-box">
  <a href="surveyor_dashboard.php" class="back-link">← Back to Dashboard</a>
</div>

</div>
</body>
</html>
