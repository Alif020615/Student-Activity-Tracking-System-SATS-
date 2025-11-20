<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Home</title>
<link rel="stylesheet" href="navbar.css">
<link rel="stylesheet" href="footer.css">
<link rel="stylesheet" href="home.css">
<script src="https://kit.fontawesome.com/dbed6b6114.js" crossorigin="anonymous"></script>
</head>
<body>

<!-- Navbar -->
<div id="navbar-container"></div>

<!-- Main content -->
<div class="main-content">
  <!-- Slideshow -->
  <div class="slideshow-container">
    <div class="mySlides fade"><img src="images/B2.png"></div>
    <div class="mySlides fade"><img src="images/B4.png"></div>
    <div class="mySlides fade"><img src="images/B7.jpg"></div>
    <div class="mySlides fade"><img src="images/B5.png"></div>
  </div>
  <div class="dots-container">
    <span class="dot"></span><span class="dot"></span><span class="dot"></span><span class="dot"></span>
  </div>

  <!-- Upcoming Events -->
  <h2 class="title-1">UPCOMING <b>EVENTS</b></h2>
  <div class="card-container">
    <div class="card">
      <img src="images/eve1.png" class="card-image">
      <div class="card-content"><h2>Sports Carnival</h2><p>September 2025</p></div>
    </div>
    <div class="card">
      <img src="images/eve2.jpeg" class="card-image">
      <div class="card-content"><h2>Cultural Night</h2><p>October 2025</p></div>
    </div>
    <div class="card">
      <img src="images/eve3.jpg" class="card-image">
      <div class="card-content"><h2>Innovation Day</h2><p>November 2025</p></div>
    </div>
  </div>
  <div class="view-all-button"><a href="event.php" class="button-89">View All</a></div>
</div>

<!-- Footer -->
<div id="footer-container"></div>

<script>
// Load navbar & footer
fetch('navbar.html').then(r=>r.text()).then(h=>document.getElementById('navbar-container').innerHTML=h);
fetch('footer.html').then(r=>r.text()).then(h=>document.getElementById('footer-container').innerHTML=h);

// Slideshow
let slideIndex=0;
function showSlides(){
  let slides=document.getElementsByClassName("mySlides");
  let dots=document.getElementsByClassName("dot");
  for(let i=0;i<slides.length;i++){slides[i].style.display="none";}
  slideIndex++;
  if(slideIndex>slides.length){slideIndex=1;}
  for(let i=0;i<dots.length;i++){dots[i].className=dots[i].className.replace(" active","");}
  slides[slideIndex-1].style.display="block";
  dots[slideIndex-1].className += " active";
  setTimeout(showSlides,4000);
}
showSlides();
</script>
</body>
</html>
