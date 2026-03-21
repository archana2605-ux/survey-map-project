<?php
session_start();
include("../db/db_config.php");
?>

<!DOCTYPE html>
<html>
<head>

<title>Survey Map Portal</title>

<link rel="stylesheet"
href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

body{
margin:0;
font-family:Poppins;
}

/* MAP */
#map{
height:100vh;
width:100%;
z-index:1;
}

/* SEARCH */
.search-box{
position:absolute;
top:20px;
left:50%;
transform:translateX(-50%);
background:white;
padding:10px;
border-radius:10px;
z-index:9999;
box-shadow:0 2px 10px rgba(0,0,0,0.2);
}

/* TOOLBAR */
.map-tools{
position:absolute;
right:15px;
top:120px;
display:flex;
flex-direction:column;
gap:12px;
z-index:9999;
}

.tool{
width:50px;
height:50px;
background:#2e7d32;
color:white;
border-radius:50%;
display:flex;
align-items:center;
justify-content:center;
cursor:pointer;
font-size:18px;
}

/* SIDE PANEL (FIXED) */
#infoPanel{
position:absolute;
top:80px;
left:20px;
background:white;
padding:20px;
border-radius:12px;
box-shadow:0 5px 20px rgba(0,0,0,0.2);
display:none;
width:260px;
z-index:10000;
}

/* TEXT */
#infoPanel h3{
margin:0 0 10px;
color:#2e7d32;
}

.info-row{
margin-bottom:6px;
}

/* BUTTON */
.action-btn{
display:block;
margin-top:10px;
padding:10px;
text-align:center;
background:#2e7d32;
color:white;
border-radius:8px;
text-decoration:none;
font-size:14px;
z-index:10001;
}

/* CLOSE BUTTON */
.close-btn{
float:right;
cursor:pointer;
font-size:16px;
}

/* AREA LABEL */
.areaLabel{
background:#ff9800;
color:white;
padding:5px 10px;
border-radius:5px;
}

</style>

</head>

<body>

<div id="map"></div>

<!-- SEARCH -->
<div class="search-box">
<input type="text" id="surveyNo" placeholder="Enter Survey No">
<button onclick="searchSurvey()">Search</button>
</div>

<!-- TOOLBAR -->
<div class="map-tools">
<div class="tool" onclick="map.zoomIn()"><i class="fa fa-plus"></i></div>
<div class="tool" onclick="map.zoomOut()"><i class="fa fa-minus"></i></div>
<div class="tool" onclick="startMeasure()"><i class="fa fa-ruler"></i></div>
<div class="tool" onclick="locateUser()"><i class="fa fa-location-crosshairs"></i></div>
</div>

<!-- INFO PANEL -->
<div id="infoPanel"></div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>

var map = L.map('map').setView([13.067,77.638],15);

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png')
.addTo(map);

let surveyMarker;

/* SEARCH */
function searchSurvey(){

var no = document.getElementById("surveyNo").value;

fetch("getSurvey.php?survey_no="+no)

.then(res=>res.json())

.then(data=>{

if(data.status=="ok"){

if(surveyMarker) map.removeLayer(surveyMarker);

surveyMarker = L.marker([data.latitude,data.longitude]).addTo(map);

map.setView([data.latitude,data.longitude],18);

document.getElementById("infoPanel").style.display="block";

document.getElementById("infoPanel").innerHTML = `

<h3>📍 Survey Details 
<span class="close-btn" onclick="closePanel()">✖</span>
</h3>

<div class="info-row"><b>Owner:</b> ${data.owner}</div>
<div class="info-row"><b>Village:</b> ${data.village}</div>
<div class="info-row"><b>District:</b> ${data.district}</div>
<div class="info-row"><b>Area:</b> ${data.area} Acres</div>

${data.pdf ? `
<a href="../uploads/${data.pdf}" target="_blank" class="action-btn">
📄 View Owner PDF
</a>` : ''}

${data.photo ? `
<a href="../uploads/${data.photo}" target="_blank" class="action-btn">
🖼 View Survey Photo
</a>` : ''}

`;

}else{
alert("Survey Not Found or Not Approved");
}

});
}

/* CLOSE PANEL */
function closePanel(){
document.getElementById("infoPanel").style.display="none";
}

/* GPS */
function locateUser(){
map.locate({setView:true,maxZoom:18});
map.on('locationfound',function(e){
L.marker(e.latlng).addTo(map).bindPopup("You are here");
});
}

/* MEASURE */
let points=[];
let polygon;
let label;

function startMeasure(){
alert("Select at least 3 points");
points=[];
map.on("click",addPoint);
}

function addPoint(e){
points.push(e.latlng);

if(polygon) map.removeLayer(polygon);

polygon = L.polygon(points,{color:'red'}).addTo(map);

if(points.length>=3){
calculateArea();
}
}

function calculateArea(){
var area = L.GeometryUtil.geodesicArea(points);
var acres = area * 0.000247105;

var center = polygon.getBounds().getCenter();

if(label) map.removeLayer(label);

label = L.marker(center,{
icon:L.divIcon({
className:'areaLabel',
html:acres.toFixed(2)+" Acres"
})
}).addTo(map);
}

</script>

</body>
</html>