<?php
  session_start();
  if(isset($_SESSION['uname']))
  {

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>BOOKNPLAY</title>
  <!--add your style here-->
  <?php
     include_once('include/style.php');
    ?>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

  <!-- Preloader -->
  <div class="preloader flex-column justify-content-center align-items-center">
    <img class="animation__shake" src="dist/img/AdminLTELogo.png" alt="AdminLTELogo" height="60" width="60">
  </div>

  <!-- Navbar -->
        <!-- add your navbar here -->
          <?php
    include_once('include\header.php');
    ?>
  <!-- /.navbar -->

  <!-- Main Sidebar Container -->
   <!-- add sidebar here -->
    <?php
     include_once('include/sidebar.php');
    ?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Dashboard</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Dashboard</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <!-- Small boxes (Stat box) -->
        <div class="row">
        <div class="col-lg-3 col-6">
  <!-- small box -->
  <div class="small-box bg-info">
    <div class="inner">
      <?php
        include_once("include/config.php"); // adjust path as needed

        // Query to count total categories
        $qry = "SELECT COUNT(*) AS total_cat FROM category";
        $result = mysqli_query($conn, $qry) or exit("Category count query failed: " . mysqli_error($conn));

        $data = mysqli_fetch_assoc($result);
        $total_categories = $data['total_cat'];
      ?>

      <h3><?php echo $total_categories; ?></h3>
      <p>Total Categories</p>
    </div>
    <div class="icon">
      <i class="ion ion-bag"></i>
    </div>
    <a href="category_list.php" class="small-box-footer">
      More info <i class="fas fa-arrow-circle-right"></i>
    </a>
  </div>
</div>

          <!-- ./col -->
        <div class="col-lg-3 col-6">
  <!-- small box -->
  <div class="small-box bg-success">
    <div class="inner">
      <?php
        include_once("include/config.php"); // adjust the path if needed

        // Query to count total grounds
        $qry = "SELECT COUNT(*) AS total_grounds FROM grounds";
        $result = mysqli_query($conn, $qry) or exit("Grounds count query failed: " . mysqli_error($conn));
        $data = mysqli_fetch_assoc($result);
        $total_grounds = $data['total_grounds'];
      ?>

      <h3><?php echo $total_grounds; ?></h3>
      <p>Total Grounds</p>
    </div>
    <div class="icon">
      <i class="ion ion-stats-bars"></i>
    </div>
    <a href="ground_list.php" class="small-box-footer">
      More info <i class="fas fa-arrow-circle-right"></i>
    </a>
  </div>
</div>

          <!-- ./col -->
         <div class="col-lg-3 col-6">
  <!-- small box -->
  <div class="small-box bg-warning">
    <div class="inner">
      <?php
       // adjust path if needed

        // Query to count total registered users
        $qry = "SELECT COUNT(*) AS total_users FROM signup";
        $result = mysqli_query($conn, $qry) or exit("User count query failed: " . mysqli_error($conn));
        $data = mysqli_fetch_assoc($result);
        $total_users = $data['total_users'];
      ?>

      <h3><?php echo $total_users; ?></h3>
      <p>Total User Registrations</p>
    </div>
    <div class="icon">
      <i class="ion ion-person-add"></i>
    </div>
    <a href="user_list.php" class="small-box-footer">
      More info <i class="fas fa-arrow-circle-right"></i>
    </a>
  </div>
</div>

          <!-- ./col -->
          <div class="col-lg-3 col-6">
  <!-- small box -->
  <div class="small-box bg-danger">
    <div class="inner">
      <?php
        include_once("include/config.php"); // adjust the path if needed

        // Query to count today's total bookings (all grounds)
        $today = date("Y-m-d");
        $qry = "
          SELECT COUNT(*) AS total_today 
          FROM bookings 
          WHERE DATE(slot_start) = '$today'
        ";
        $result = mysqli_query($conn, $qry) or exit("Booking count query failed: " . mysqli_error($conn));
        $data = mysqli_fetch_assoc($result);
        $total_today = $data['total_today'];
      ?>

      <h3><?php echo $total_today; ?></h3>
      <p>Today's Bookings</p>
    </div>
    <div class="icon">
      <i class="ion ion-pie-graph"></i>
    </div>
    <a href="booking_list.php" class="small-box-footer">
      More info <i class="fas fa-arrow-circle-right"></i>
    </a>
  </div>
</div>

          <!-- ./col -->
        </div>
        <!-- /.row -->
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
    <!-- add footer here -->
    <?php
     include_once('include/footer.php');
    ?>
<!-- ./wrapper -->

<!-- jQuery -->
 <!-- add script here -->
  <?php
    include_once('include/script.php');
   ?> 
</body>
</html>
<?php
  }
  else
    {
        $_SESSION['error']="you are not authorized to access this page";
        header("location:index.php");
    }
?>