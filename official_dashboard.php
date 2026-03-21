<?php
session_start();
// Logged-in surveyor's name
$userName = isset($_SESSION['name']) ? $_SESSION['name'] : 'User';
$shortName = explode(' ', $userName)[0]; // First name only
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Land Survey Analyzer</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&family=Playfair+Display:ital@1&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:Poppins;background:#e8f5e9}

/* HEADER */
header{
  background:#1b5e20;color:#fff;
  padding:15px 40px;
  display:flex;justify-content:space-between;align-items:center;
}
nav a{color:#fff;margin:0 12px;text-decoration:none}

/* PROFILE */
.profile{position:relative;cursor:pointer}
.profile i{font-size:24px}
.dropdown{
  display:none;position:absolute;right:0;top:35px;
  background:#fff;width:200px;border-radius:10px;
  box-shadow:0 5px 15px rgba(0,0,0,.2);
}
.dropdown div,.dropdown a,.dropdown select{
  padding:10px;display:block;width:100%;
  border:none;background:none;color:#000;text-decoration:none;
}

/* HERO */
.hero{
  display:grid;
  grid-template-columns:1fr 1fr;
  gap:40px;
  padding:60px 40px;
  align-items:center;
}

.quote{
  font-family:'Playfair Display';
  font-size:30px;
  color:#1b5e20;
}

/* SVG aligned right */
.svg-box{
  display:flex;
  justify-content:flex-end;
  align-items:center;
}

.svg-box svg{
  max-width:100%;
  height:auto;
}

/* SECTIONS */
.section{padding:60px 40px;text-align:center}
.section h2{color:#1b5e20;margin-bottom:20px}

/* SECTIONS */
.section{
    padding:60px 40px;
    text-align:center;
}
.section h2{
    color:#1b5e20;
    margin-bottom:20px;
}

/* ABOUT */
.about{
    max-width:900px;
    margin:auto;
    background:white;
    padding:30px;
    border-radius:20px;
    box-shadow:0 6px 15px rgba(0,0,0,.15);
}

/* SERVICES */
.cards{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(230px,1fr));
    gap:30px;
    max-width:900px;
    margin:auto;
}
.cards a.card{
    background:white;
    padding:30px;
    border-radius:20px;
    box-shadow:0 6px 15px rgba(0,0,0,.15);
    transition:.3s;
    cursor:pointer;
    text-align:center;
    text-decoration:none;
    display:flex;
    flex-direction:column;
    justify-content:center;
    align-items:center;
}
.cards a.card:hover{
    transform:translateY(-10px);
    background:#f1f8f3;
}
.cards a.card i{
    font-size:45px;
    color:#1b5e20;
    margin-bottom:15px;
}
.cards a.card h3{
    margin:0;
    font-size:18px;
    color:#1b5e20;
}
/* CONTACT - Light Skin Color Rounded Boxes */
.contact-boxes{
  display:flex;
  justify-content:center;
  gap:30px;
  flex-wrap:wrap;
}

.contact{
  width:230px;
  background:#dcedc8; /* your same color */
  padding:25px;
  border-radius:30px; /* more rounded */
  text-align:center;
  box-shadow:0 8px 20px rgba(0,0,0,.12);
  border:2px solid #c5e1a5; /* soft border */
  transition:all .3s ease;
}

.contact:hover{
  transform:translateY(-6px);
  background:#c5e1a5; /* same hover shade */
  box-shadow:0 12px 25px rgba(0,0,0,.18);
}

.contact i{
  font-size:30px;
  color:#1b5e20;
  margin-bottom:12px;
  background:#ffffff;
  padding:12px;
  border-radius:50%; /* circle icon background */
}

.contact a{
  color:#1b5e20;
  text-decoration:none;
  font-weight:600;
}

.contact p{
  margin:0;
  color:#2e7d32;
}



/* FOOTER */
footer{
    background:#1b5e20;
    color:white;
    padding:25px;
    text-align:center;
}
</style>
</head>
<body>

<!-- HEADER -->
<header>
  <div>🌱 Land Survey Analyzer</div>
  <nav>
    <a href="#">Home</a>
    <a href="#about">About</a>
    <a href="#services">Services</a>
    <a href="#contact">Contact</a>
  </nav>

  <div class="profile" onclick="toggleMenu()">
    <i class="fa-solid fa-user-circle"></i>
    <div class="dropdown" id="menu">
      <div><strong>Welcome, <?php echo $shortName; ?></strong></div>
      <select>
        <option>English</option>
        <option>Kannada</option>
        <option>Hindi</option>
      </select>
      <a href="#">Help</a>
      <a href="#">Logout</a>
    </div>
  </div>
</header>

<section class="hero">
  <div>
    <h1 id="welcomeText">Welcome, <?php echo $shortName; ?> 👋</h1>
    <p class="quote" id="quoteText">
      “Precision on the ground, trust in every boundary.”
    </p>
  </div>

  <div class="svg-box">
    <svg viewBox="0 0 500 300" width="450" height="260">
      <!-- Background removed -->
      <g stroke="#c8e6c9">
        <line x1="0" y1="60" x2="500" y2="60"/>
        <line x1="0" y1="120" x2="500" y2="120"/>
        <line x1="0" y1="180" x2="500" y2="180"/>
        <line x1="100" y1="0" x2="100" y2="300"/>
        <line x1="200" y1="0" x2="200" y2="300"/>
        <line x1="300" y1="0" x2="300" y2="300"/>
        <line x1="400" y1="0" x2="400" y2="300"/>
      </g>
      <circle cx="250" cy="150" r="55" fill="none" stroke="#a5d6a7" stroke-width="3"/>
      <circle cx="250" cy="150" r="75" fill="none" stroke="#c8e6c9" stroke-width="3"/>
      <path d="M250 90 C225 90 210 110 210 130
               C210 160 250 210 250 210
               C250 210 290 160 290 130
               C290 110 275 90 250 90Z"
            fill="#1b5e20"/>
      <circle cx="250" cy="130" r="12" fill="#fff"/>
      <text x="250" y="265" text-anchor="middle"
            font-size="20" fill="#1b5e20" font-weight="600">
        Live GPS Survey Mapping
      </text>
    </svg>
  </div>
</section>

<!-- SERVICES -->
<section class="section" id="services">
  <h2>Services</h2>
  <div class="cards">
    <a href="task_status.php" class="card">
      <i class="fa-solid fa-list-check"></i>
      <h3>Task Status</h3>
    </a>
    <a href="job_scheduler.php" class="card">
      <i class="fa-solid fa-calendar-plus"></i>
      <h3>Job Scheduler</h3>
    </a>
    <a href="reports.php" class="card">
      <i class="fa-solid fa-chart-pie"></i>
      <h3>Reports & Analytics</h3>
    </a>
  </div>
</section>

<!-- CONTACT -->
<section class="section" id="contact">
  <h2>Contact</h2>
  <div class="contact-boxes">

    <div class="contact">
      <i class="fa-solid fa-phone"></i>
      <p><a href="tel:+919876543210">+91 98765 43210</a></p>
    </div>

    <div class="contact">
      <i class="fa-solid fa-envelope"></i>
      <p><a href="mailto:landsurvey@gmail.com">landsurvey@gmail.com</a></p>
    </div>

    <div class="contact">
      <i class="fa-solid fa-location-dot"></i>
      <p>Bengaluru, Karnataka</p>
    </div>

  </div>
</section>

<footer>
  <p>© 2026 Land Survey Analyzer</p>
  <p>#45, MG Road, Bengaluru – 560001</p>
</footer>

<script>
function toggleMenu(){
  let m=document.getElementById("menu");
  m.style.display = m.style.display==="block"?"none":"block";
}
</script>

</body>
</html>
