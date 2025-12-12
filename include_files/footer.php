<!-- ================== FOOTER ================== -->
<footer class="footer-section">
  <div class="container">
    <div class="row footer-top">

      <!-- About / Short Description -->
      <div class="col-md-4 col-sm-12 footer-about">
        <a href="index.php" class="footer-logo">
          <img src="images/logoo.png" alt="BOOKNPLAY Logo" style="height:100px;width:400px;">
        </a>
        <br /><br /><br /><br /><br />
        <p>
          <strong>BOOKNPLAY</strong> is the easy, safe way to book sports grounds online.  
          Reserve slots for box cricket, volleyball, and pickleball with real-time availability, instant confirmation, and hassle-free experience.
        </p>
      </div>

      <!-- Quick Links -->
      <div class="col-md-4 col-sm-6 footer-links">
        <h5>Quick Links</h5>
        <ul>
          <li><a href="index.php">Home</a></li>
          <li><a href="about.php">About Us</a></li>
          <li><a href="news.php">News & Trends</a></li>
          <li><a href="book.php">Book Ground</a></li>
          <li><a href="contact.php">Contact Us</a></li>
        </ul>
      </div>

      <!-- Contact Info -->
      <div class="col-md-4 col-sm-6 footer-contact">
        <h5>Contact Us</h5>
        <p><i class="fa fa-phone"></i> +91 81560 19145</p>
        <p><i class="fa fa-envelope"></i>infobooknplay@gmail.com</p>
      </div>

    </div>
  </div>

  <!-- Copyright -->
  <div class="footer-bottom">
    <div class="container text-center">
      <p>© 2025 <b>BOOKNPLAY</b>. All Rights Reserved.</p>
    </div>
  </div>
</footer>

<!-- Scripts -->
<script src="js/vendor/vendor.js"></script>
<script src="js/main.js"></script>
<script>
  // Hide preloader after page load
  window.addEventListener("load", function() {
    document.getElementById("preloader").style.display = "none";
  });
</script>

</body>
</html>

<!-- ================== FOOTER CSS ================== -->
<style>
.footer-section {
  background: #111;
  color: #ccc;
  padding-top: 50px;
  font-family: Arial, sans-serif;
}
.footer-logo img {
  max-width: 160px;
  margin-bottom: 15px;
}
.footer-about p {
  font-size: 14px;
  line-height: 1.6;
  color: #aaa;
  margin-right: 20px;
}
.footer-links h5,
.footer-contact h5 {
  color: #fff;
  margin-bottom: 15px;
  font-size: 16px;
  text-transform: uppercase;
  letter-spacing: 1px;
}
.footer-links ul {
  list-style: none;
  padding: 0;
  margin: 0;
}
.footer-links ul li {
  margin-bottom: 8px;
}
.footer-links ul li a {
  color: #ccc;
  text-decoration: none;
  font-size: 14px;
  transition: color 0.3s ease;
}
.footer-links ul li a:hover {
  color: #b81e20;
}
.footer-contact p {
  margin: 5px 0;
  font-size: 14px;
  color: #ccc;
}
.footer-contact i {
  color: #b81e20;
  margin-right: 8px;
}
.footer-bottom {
  background: #0a0a0a;
  padding: 15px 0;
  margin-top: 30px;
}
.footer-bottom p {
  margin: 0;
  font-size: 14px;
  color: #999;
}
</style>