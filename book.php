<?php
include("include_files/header.php");
include_once("include_files/config.php");
?>

<section class="grounds-section py-5">
  <div class="container">
    <!-- Page Title -->
    <h2 class="section-title text-center mb-5">
      Available <span>Sports Grounds</span> in Rajkot
    </h2>

    <div class="row g-4">
      <?php
      if (isset($_GET['c_nm'])) {
          $category = $_GET['c_nm'];
          $qry = "SELECT * FROM grounds WHERE category='$category' ORDER BY g_id DESC";
      } else {
          $qry = "SELECT * FROM grounds ORDER BY g_id DESC";
      }

      $result = mysqli_query($conn, $qry) or exit("grounds select fail: " . mysqli_error($conn));

      if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
          // Color tag based on category
          $tagColor = "bg-danger";
          if (strtolower($row['category']) == "volleyball") $tagColor = "bg-primary";
          if (strtolower($row['category']) == "pickleball") $tagColor = "bg-success";
      ?>
      <div class="col-lg-4 col-md-6 col-sm-12">
        <div class="ground-card card border-0 shadow-sm h-100">
          <!-- Image Section -->
          <div class="card-img-container position-relative">
            <img src="images/ground_img/<?php echo $row['g_img']; ?>" 
                 class="card-img-top" 
                 alt="<?php echo htmlspecialchars($row['g_nm']); ?>">
            <span class="category-badge <?php echo $tagColor; ?>">
              <?php echo htmlspecialchars($row['category']); ?>
            </span>
          </div>

          <!-- Card Body -->
          <div class="card-body d-flex flex-column">
            <h5 class="ground-title"><?php echo htmlspecialchars($row['g_nm']); ?></h5>
            <p class="ground-location text-muted mb-2">
              <i class="fas fa-map-marker-alt text-danger me-1"></i> Rajkot
            </p>
            <p class="ground-description flex-grow-1">
              <?php echo htmlspecialchars($row['g_description']); ?>
            </p>
          </div>

          <!-- Footer -->
          <div class="card-footer bg-white border-0 d-flex justify-content-between align-items-center">
            <span class="ground-price fw-bold text-danger mb-0">
              ₹<?php echo $row['g_price']; ?>/hr
            </span>
            <a href="bookTicket.php?id=<?php echo $row['g_id']; ?>" class="btn book-btn">Book Now</a>
          </div>
        </div>
      </div>
      <?php
        }
      } else {
        echo '<div class="col-12 text-center"><h5>No grounds available yet.</h5></div>';
      }
      ?>
    </div>
  </div>
</section>

<style>
/* ======= SECTION BASE ======= */
.grounds-section {
  margin-top: 70px;
  background: #f5f6fa;
  font-family: 'Poppins', sans-serif;
}

/* ======= HEADING ======= */
.section-title {
  font-size: 2.2rem;  /* increased font size */
  font-weight: 700;
  text-transform: uppercase;
  color: #222;
}
.section-title span {
  color: #e74c3c;
}

/* ======= CARD ======= */
.ground-card {
  transition: all 0.3s ease;
  border-radius: 12px;
  overflow: hidden;
  background: #fff;
  height: 100%;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
}
.ground-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 12px 25px rgba(0,0,0,0.15);
}

/* ======= IMAGE ======= */
.card-img-container {
  overflow: hidden;
  height: 240px;  /* slightly larger image height */
}
.card-img-top {
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: transform 0.4s ease;
}
.card-img-container:hover .card-img-top {
  transform: scale(1.08);
}

/* ======= CATEGORY BADGE ======= */
.category-badge {
  position: absolute;
  top: 10px;
  left: 10px;
  padding: 0.4rem 0.8rem;
  font-size: 0.85rem;  /* medium font size */
  font-weight: 600;
  color: #000000ff !important;
  border-radius: 5px;
  text-transform: uppercase;
  box-shadow: 0 2px 5px rgba(0,0,0,0.2);
}

/* ======= TEXT ======= */
.ground-title {
  font-size: 1.2rem;  /* medium size */
  font-weight: 600;
  margin-bottom: 0.4rem;
  color: #222;
}
.ground-location {
  font-size: 1rem;   /* medium */
}
.ground-description {
  font-size: 1rem;  /* medium for better readability */
  color: #555;
  line-height: 1.6;
  min-height: 70px;
}

/* ======= FOOTER ======= */
.card-footer {
  background: #fff;
  border-top: 1px solid #eee;
  padding: 0.9rem 1rem;
  display: flex;
  justify-content: space-between;
  align-items: center;
}
.ground-price {
  font-size: 1.1rem; /* slightly bigger */
  font-weight: 600;
}

/* ======= BUTTON ======= */
.book-btn {
  background: #e74c3c;
  color: #fff;
  font-weight: 600;
  padding: 0.45rem 1rem;  /* slightly bigger for better balance */
  font-size: 0.95rem;     /* medium font */
  border-radius: 5px;
  transition: all 0.3s ease;
  line-height: 1.2;
}
.book-btn:hover {
  background: linear-gradient(to right, #f39c12, #e74c3c);
  color: #fff;
  transform: scale(1.05);
}

/* ======= RESPONSIVE ======= */
@media (max-width: 991px) {
  .ground-card {
    margin-bottom: 1.5rem;
  }
}
@media (max-width: 767px) {
  .section-title {
    font-size: 1.8rem;
  }
  .card-img-container {
    height: 200px;
  }
  .book-btn {
    font-size: 0.9rem;
    padding: 0.35rem 0.9rem;
  }
}
</style>

<?php include("include_files/footer.php"); ?>
