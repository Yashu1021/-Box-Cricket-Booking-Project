<?php
session_start();
if (isset($_SESSION["uname"])) {
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Master Layout | Dashboard</title>

  <!-- style include -->
  <?php include_once('include/style.php'); ?>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

  <!-- Navbar -->
  <?php include_once('include/header.php'); ?>
  <!-- Sidebar -->
  <?php include_once('include/sidebar.php'); ?>

  <!-- Content Wrapper -->
  <div class="content-wrapper">
    <!-- Page Header -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">News & Trends Add</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="homepage.php">Home</a></li>
              <li class="breadcrumb-item"><a href="news_list.php">News & Trends</a></li>
              <li class="breadcrumb-item active"> Add</li>
            </ol>
          </div>
        </div>
      </div>
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
         <div class="col-md-12">
             <div class="card card-primary">
              <div class="card-header">
                <h3 class="card-title">ADD News & Trends</h3>
              </div>
              <!-- form start -->
              <form action="news_process.php" method="post" enctype="multipart/form-data">
                <div class="card-body">
                  <div class="form-group">
                    <label for="n_nm">News & Trends Name</label>
                    <input type="text" class="form-control" id="n_nm" name="n_nm" placeholder="Enter News & Trends Name">
                  </div>

                   <div class="form-group">
                    <label for="n_nm">News & Trends Category</label>
                  

                    <select class="form-control" id="cat_id" name="category">
                        <option value="">-- Select Category --</option>
                        <?php 
                        include_once("include/config.php");
                        $sql = "SELECT * FROM category";
                        $res = mysqli_query($conn, $sql);
                        while ($row = mysqli_fetch_assoc($res)) {
                            echo '<option value="'.$row['catname'].'">'.$row['catname'].'</option>';
                        }
                        ?>
                    </select>

                  </div>            
                  <div class="form-group">
                    <label for="n_description">News & Trends Description</label>
                    <textarea class="form-control" id="n_description" name="n_description" placeholder="Enter News & Trends Description"></textarea>
                  </div>

                  <div class="form-group">
                    <label for="n_img">News & Trends Image</label>
                    <div class="input-group">
                      <div class="custom-file">
                        <input type="file" class="custom-file-input" id="n_img" name="n_img">
                        <label class="custom-file-label" for="n_img">Choose file</label>
                      </div>
                    </div>
                  </div>
                </div>
                <!-- /.card-body -->

                <div class="card-footer">
                  <button type="submit" class="btn btn-primary">ADD</button>
                </div>
              </form>
            </div>
         </div>
        </div>
      </div>
    </section>
  </div>
  <!-- /.content-wrapper -->

  <?php include_once('include/footer.php'); ?>
</div>
<!-- ./wrapper -->

<?php include_once('include/script.php'); ?>
</body>
</html>
<?php
} else {
  $_SESSION['error'] = "You are not authorized to access this page without login";
  header("location:index.php");
}
?>
