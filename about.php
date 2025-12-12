<?php
  include("include_files/header.php");
?>

<!-- BANNER -->
<div class="innerbannerwrap">
</div>

<!-- ABOUT US -->
<!-- ABOUT US -->
<section id="about" class="about-us py-5">
  <div class="container">
    <!-- Heading + Intro -->
    <div class="row mb-5">
      <div class="col-12 text-center">
        <h2 class="heading">About <span>BookNPlay</span></h2>
        <p class="intro">
          BookNPlay is India’s #1 online ground-booking platform for Box Cricket, Volleyball &amp; Pickleball.
          In just three taps you can:
        </p>
      </div>
    </div>

    <!-- Bullet List -->
    <div class="row justify-content-center">
      <div class="col-md-8">
        <ul class="why-choose-us list-unstyled">
          <li><i class="fa fa-calendar-check-o"></i>Check real-time availability</li>
          <li><i class="fa fa-map-marker"></i>Book top-rated grounds near you</li>
          <li><i class="fa fa-bolt"></i>Get instant confirmation &amp; reminders</li>
        </ul>
      </div>
    </div>
  </div>
</section>

</section>

<!-- FEATURES -->
<section>
  <div class="container">
    <h2 class="heading">Our <span>Features</span></h2>
    <div class="row">
      <div class="col-md-4 feature-box">
        <i class="fa fa-bolt"></i>
        <h4>Lightning-Fast Booking</h4>
        <p>No waiting, no phone calls. Reserve your slot in under 30 seconds.</p>
      </div>
      <div class="col-md-4 feature-box">
        <i class="fa fa-futbol-o"></i>
        <h4>Multi-Sport Support</h4>
        <p>Box Cricket. Volleyball. Pickleball. We support the hottest games in town.</p>
      </div>
      <div class="col-md-4 feature-box">
        <i class="fa fa-star"></i>
        <h4>Verified Grounds</h4>
        <p>All venues are vetted and rated by real players—play with peace of mind.</p>
      </div>
    </div>
  </div>
</section>

<!-- HOW IT WORKS -->
<section class="how-it-works">
  <div class="container">
    <h2 class="heading">How It <span>Works</span></h2>
    <div class="row">
      <div class="col-sm-3 step">
        <i class="fa fa-search"></i>
        <h5>SEARCH</h5>
        <p>Find venues by sport & location.</p>
      </div>
      <div class="col-sm-3 step">
        <i class="fa fa-calendar"></i>
        <h5>BOOK</h5>
        <p>Pick your date & time slot.</p>
      </div>
      <div class="col-sm-3 step">
        <i class="fa fa-credit-card"></i>
        <h5>PAY</h5>
        <p>Secure, instant payment.</p>
      </div>
      <div class="col-sm-3 step">
        <i class="fa fa-trophy"></i>
        <h5>PLAY</h5>
        <p>Show up and enjoy!</p>
      </div>
    </div>
  </div>

  
</section>

<?php
  include("include_files/footer.php");
?>
<style>
/* strip out any old BGs */
.about-us { background: #fff; }

/* Heading */
.about-us .heading {
  font-size: 40px;
  text-transform: uppercase;
  color: #222;
  margin-bottom: 20px;
}
.about-us .heading span {
  color: #E63946;
}

/* Intro Paragraph */
.about-us .intro {
  font-size: 20px;
  color: #555;
  line-height: 1.5;
  max-width: 800px;
  margin: 0 auto;
}

/* Bullet List */
.why-choose-us li {
  display: flex;
  align-items: center;
  font-size: 22px;
  color: #444;
  margin-bottom: 16px;
}
.why-choose-us li i {
  font-size: 28px;
  color: #E63946;
  margin-right: 12px;
}
  /* remove any section BG images */
  .innerbannerwrap,
  section { background: none !important; }

  /* Banner */
  .innerbannerwrap { padding: 40px 0; text-align: center; }
  .bannerHeadline {
    font-size: 40px;
    text-transform: uppercase;
    color: #222;
    letter-spacing: 2px;
  }
  .bannerHeadline span { color: #E63946; }

  /* Global headings & paragraphs */
  h2.heading {
    font-size: 36px;
    text-transform: uppercase;
    margin-bottom: 15px;
    color: #333;
  }
  h2.heading span { color: #E63946; }
  .headParagraph {
    font-size: 20px;
    line-height: 1.6;
    color: #555;
    max-width: 800px;
    margin: 0 auto 40px;
  }

  /* Features grid */
  .feature-box { text-align: center; padding: 20px; }
  .feature-box i {
    font-size: 45px;
    color: #E63946;
    margin-bottom: 15px;
  }
  .feature-box h4 {
    font-size: 28px;
    margin-bottom: 10px;
    color: #222;
  }
  .feature-box p {
    font-size: 18px;
    color: #555;
  }

  /* Why choose us list */
  ul.why-choose-us {
    list-style: none;
    max-width: 700px;
    margin: 0 auto;
    padding: 0;
  }
  ul.why-choose-us li {
    font-size: 20px;
    margin: 12px 0;
    color: #444;
  }
  ul.why-choose-us li i {
    color: #E63946;
    margin-right: 10px;
  }

  /* How it works */
  .how-it-works .step {
    text-align: center; padding: 20px;
  }
  .how-it-works .step i {
    font-size: 45px;
    color: #E63946;
    margin-bottom: 12px;
  }
  .how-it-works .step h5 {
    font-size: 26px;
    margin-bottom: 8px;
    color: #222;
  }
  .how-it-works .step p {
    font-size: 18px;
    color: #555;
  }
</style>