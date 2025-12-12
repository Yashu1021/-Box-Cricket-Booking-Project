<?php
include("include_files/header.php");
?>

<!-- Banner -->
<div class="banner-wrap">
  <img src="images/banner2.png" alt="BOOKNPLAY Banner"  style="width: 100%; height:600px; display:block;"> </img>
</div>

<section class="booking bg-smallwhite">
  <div class="container">
    <div class="booking-fig"><h2>BOOKNPLAY</h2></div>
    <div class="booking-content">
      <a href="about.php" class="btn btn-white">read more</a>
      <a href="book.php" class="btn btn-red">book now</a>
    </div>
  </div>
</section>

<!-- About -->
<section class="about" id="about">
  <div class="container">
    <div class="row">
      <h2 class="heading">About <span>BOOKNPLAY</span></h2>
      <div class="about-wrap">
        <p class="about-desc" style="max-width:840px;margin:0 auto 20px;text-align:center;color:#666;line-height:1.7;">
        <h3><i>BOOKNPLAY is the simplest and safest way to book sports grounds online, designed for players, teams, and sports enthusiasts who want convenience at their fingertips. Whether you’re passionate about Box cricket, volleyball, pickleball, or other popular sports, BOOKNPLAY allows you to reserve your preferred time slots effortlessly with real‑time availability and instant confirmation.
 With BOOKNPLAY, you can explore available grounds.</i></h3>
       </p>
      </div>
    </div>
  </div>
</section>

<!-- IMAGE SHOWCASE SECTION -->
<section class="image-showcase py-5" style="background:#f9f9f9;">
  <div class="container text-center">
    <h2 class="heading">Our Sports Grounds</h2>
    <p style="max-width:700px;margin:0 auto 40px;color:#666;">Explore our premium facilities for Box Cricket, Volleyball, and Pickleball, designed for players of all levels.</p>
    <div class="image-wrapper" style="display:flex; flex-wrap:wrap; justify-content:center; gap:20px;">
      
      <div class="image-box" style="flex:1 1 300px; max-width:400px;">
        <img src="images/cricket2.jpg" alt="Box Cricket" style="width:100%; border-radius:10px; box-shadow:0 4px 10px rgba(0,0,0,0.1);">
        <h3 style="margin-top:10px;">Box Cricket</h3>
      </div>

      <div class="image-box" style="flex:1 1 300px; max-width:400px;">
        <img src="images/volleyball8.png" alt="Volleyball" style="width:100%; border-radius:10px; box-shadow:0 4px 10px rgba(0,0,0,0.1);">
        <h3 style="margin-top:10px;">Volleyball</h3>
      </div>

      <div class="image-box" style="flex:1 1 300px; max-width:400px;">
        <img src="images/pickle1.png" alt="Pickleball" style="width:100%; border-radius:10px; box-shadow:0 4px 10px rgba(0,0,0,0.1);">
        <h3 style="margin-top:10px;">Pickleball</h3>
      </div>

    </div>
  </div>
</section>



<!-- HOW TO PLAY & BOOK -->
<section class="how-to bg-light">
  <div class="container">
    <h2 class="heading">HOW TO <span>PLAY & BOOK</span></h2>
    <div class="steps-row">
      
      <div class="step-card">
        <div class="step-circle">1</div>
        <h3>Book Your Slot</h3>
        <p>Choose your game (Box Cricket, Volleyball, or Pickleball), check real‑time availability, and confirm instantly.</p>
      </div>

      <div class="step-card">
        <div class="step-circle">2</div>
        <h3>Gear Up</h3>
        <p>Bring your sports shoes and essentials, or rent equipment directly at the venue for extra convenience.</p>
      </div>

      <div class="step-card">
        <div class="step-circle">3</div>
        <h3>Warm‑Up & Strategize</h3>
        <p>Do a quick stretch, form teams, and plan your winning tactics before the match begins.</p>
      </div>

      <div class="step-card">
        <div class="step-circle">4</div>
        <h3>Let the Match Begin</h3>
        <p>Step onto the field, compete fairly, and most importantly—enjoy the game!</p>
      </div>

    </div>
  </div>
</section>

<!-- Features -->
<section class="features bg-smallwhite">
  <div class="container">
    <div class="row">
      <h2 class="heading">What Makes <span>BOOKNPLAY</span> Stand Out</h2>
      <div class="feature-wrap">
        <div class="feature-box">
          <div class="icon"><i class="fa fa-calendar-check-o"></i></div>
          <h3>Easy Booking</h3>
          <p>Book grounds in just a few taps with instant confirmation.</p>
        </div>
        <div class="feature-box">
          <div class="icon"><i class="fa fa-shield"></i></div>
          <h3>Safe & Secure</h3>
          <p>Verified venues, secure payments, and reliable support.</p>
        </div>
        <div class="feature-box">
          <div class="icon"><i class="fa fa-users"></i></div>
          <h3>Team Friendly</h3>
          <p>Manage group bookings, invite teammates, and play together.</p>
        </div>
        <div class="feature-box">
          <div class="icon"><i class="fa fa-trophy"></i></div>
          <h3>Events & Tournaments</h3>
          <p>Organize matches and tournaments seamlessly.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<?php 
include("include_files/footer.php");
?>

<!-- CSS -->
<style>
.sports-tabs {
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 0;
  border: 1px solid #ddd;
  border-radius: 4px;
  overflow: hidden;
  max-width: 600px;
  margin: 0 auto;
}

.sports-tab {
  flex: 1;
  padding: 18px 20px;
  text-decoration: none;
  font-weight: 600;
  color: #a52a2a;
  background: #eee;
  transition: all 0.3s ease;
  border-right: 1px solid #ddd;
}

.sports-tab:last-child {
  border-right: none;
}

.sports-tab:hover {
  background: #dcdcdc;
  color: #000;
}

.sports-tab.active {
  background: #434a54; /* dark gray */
  color: #fff;
}

/* Responsive */
@media (max-width: 768px) {
  .sports-tabs {
    flex-direction: column;
  }
  .sports-tab {
    border-right: none;
    border-bottom: 1px solid #ddd;
    width: 100%;
  }
  .sports-tab:last-child {
    border-bottom: none;
  }
}
<!-- CSS Styling -->
.how-to {
  padding: 70px 0;
  text-align: center;
  background: #fff;
}
.how-to .heading {
  font-size: 28px;
  font-weight: bold;
  margin-bottom: 50px;
  color: #222;
  text-transform: uppercase;
}
.how-to .heading span {
  color: #b81e20;
}

/* Step Cards Layout */
.steps-row {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
  gap: 30px;
  justify-content: center;
}

/* Card Design */
.step-card {
  background: #fff;
  padding: 30px 20px;
  border-radius: 12px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.08);
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.step-card:hover {
  transform: translateY(-6px);
  box-shadow: 0 8px 20px rgba(0,0,0,0.15);
}

/* Circle Number */
.step-circle {
  width: 55px;
  height: 55px;
  display: flex;
  align-items: center;
  justify-content: center;
  background: #85008fff;
  color: #fff;
  font-size: 18px;
  font-weight: bold;
  border-radius: 50%;
  margin: 0 auto 15px auto;
  box-shadow: 0 2px 8px rgba(0,0,0,0.25);
}

/* Step Titles */
.step-card h3 {
  font-size: 18px;
  font-weight: 600;
  margin-bottom: 12px;
  color: #222;
}

/* Step Text */
.step-card p {
  font-size: 15px;
  color: #555;
  line-height: 1.6;
}
.steps {
  padding: 70px 0;
  text-align: center;
}
.steps .heading {
  font-size: 28px;
  margin-bottom: 40px;
  color: #6a1b9a;
}
.step-wrap {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
  gap: 25px;
}
.step-box {
  background: #fff;
  padding: 25px;
  border-radius: 10px;
  box-shadow: 0px 5px 12px rgba(0,0,0,0.08);
  transition: all 0.3s ease;
}
.step-box:hover {
  transform: translateY(-5px);
  box-shadow: 0px 6px 18px rgba(0,0,0,0.15);
}
.step-number {
  display: inline-block;
  font-size: 22px;
  font-weight: bold;
  color: #fff;
  background: #85008fff;
  padding: 10px 15px;
  border-radius: 50%;
  margin-bottom: 15px;
}
/* --- Features Section Styling --- */
.features {
  padding: 80px 0;
  text-align: center;
  background: #f8f8f8;
}

.features .heading {
  font-size: 30px;
  font-weight: bold;
  margin-bottom: 50px;
  color: #000;
  text-transform: uppercase;
}



/* Grid layout */
.feature-wrap {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 30px;
  max-width: 1100px;
  margin: 0 auto;
}

/* Feature Box Styling */
.feature-box {
  background: #ffffff;
  padding: 30px 20px;
  border-radius: 12px;
  box-shadow: 0px 4px 12px rgba(0,0,0,0.08);
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.feature-box:hover {
  transform: translateY(-8px);
  box-shadow: 0px 8px 18px rgba(0,0,0,0.15);
}

/* ICONS */
.feature-box .icon {
  font-size: 40px;
  margin-bottom: 15px;
  color: #b81e94ff;
}

/* Titles */
.feature-box h3 {
  font-size: 20px;
  font-weight: 600;
  margin-bottom: 12px;
  color: #222;
}

/* Paragraphs */
.feature-box p {
  font-size: 15px;
  color: #555;
  line-height: 1.6;
}

</style>