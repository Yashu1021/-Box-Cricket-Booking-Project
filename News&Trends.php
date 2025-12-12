<?php
include("include_files/header.php");
?>

<!-- NEWS SECTION -->
<section class="news-section">
    <div class="container">
        <h2 class="news-title">Latest <span>News & Trends</span></h2>
        <p class="news-subtitle">
            Stay updated with <strong>current happenings</strong> and <strong>future sports trends</strong> 
             — curated by <span style="color:#e63946;">BookNPlay</span>.
        </p>
      <div class="row">
<?php
include_once("include_files/config.php");
$qry = "SELECT * FROM news ORDER BY n_id DESC";
$result = mysqli_query($conn, $qry) or exit("news select fail: " . mysqli_error($conn));

while ($row = mysqli_fetch_assoc($result)) {
    ?>
    <div class="col-md-6 col-lg-4">
        <div class="news-card">
            <div class="news-img" style="background-image:url('images/news/<?php echo $row['n_img']; ?>');"></div>
            <div class="news-body">
                <span class="news-category"><?php echo $row['n_category']; ?></span>
                <div class="news-date"><i class="fa fa-calendar"></i> <?php echo $row['n_date']; ?></div>
                <h4><?php echo $row['n_title']; ?></h4>
                <p><?php echo $row['n_desc']; ?></p>
            </div>
            <div class="news-footer">
                <!-- You can add buttons like Read More, Share etc. here -->
            </div>
        </div>
    </div>
    <?php
}
?>
</div>
    </div>
</section>
<style>
/* NEWS PAGE STYLING */
.news-section {
    padding: 120px 0 80px; /* Added extra top spacing to fix nav overlap */
    background: #fff;
    font-family: 'Poppins', sans-serif;
}

.news-title {
    font-size: 42px;
    font-weight: 700;
    text-align: center;
    margin-bottom: 15px;
    text-transform: uppercase;
    color: #222;
}

.news-title span {
    color: #e63946;
}

.news-subtitle {
    font-size: 18px;
    color: #666;
    text-align: center;
    max-width: 900px;
    margin: 0 auto 60px auto;
    line-height: 1.7;
}

/* News card */
.news-card {
    background: #fff;
    border-radius: 12px;
    overflow: hidden;
    margin-bottom: 30px;
    transition: all 0.3s ease;
    box-shadow: 0px 4px 12px rgba(0,0,0,0.1);
    display: flex;
    flex-direction: column;
    height: 100%;
}

.news-card:hover {
    transform: translateY(-8px);
    box-shadow: 0px 8px 25px rgba(0,0,0,0.2);
}

/* Image on top */
.news-img {
    width: 100%;
    height: 200px;
    background-size: cover;
    background-position: center;
}

/* News body */
.news-body {
    padding: 25px;
    flex: 1;
}

.news-category {
    font-size: 13px;
    display: inline-block;
    background: #e63946;
    color: #fff;
    padding: 4px 12px;
    border-radius: 20px;
    margin-bottom: 12px;
    font-weight: 600;
    text-transform: uppercase;
}

.news-date {
    font-size: 14px;
    color: #999;
    margin-bottom: 8px;
}

.news-body h4 {
    font-size: 22px;
    font-weight: 600;
    margin-bottom: 12px;
    color: #222;
    line-height: 1.4;
}

.news-body p {
    font-size: 16px;
    color: #555;
    margin-bottom: 15px;
    line-height: 1.6;
}

.news-footer {
    padding: 0 25px 20px;
    font-size: 15px;
}

.news-footer a {
    color: #e63946;
    font-weight: 600;
    text-decoration: none;
}

.news-footer a:hover {
    text-decoration: underline;
}
</style>

<?php
include("include_files/footer.php");
?>