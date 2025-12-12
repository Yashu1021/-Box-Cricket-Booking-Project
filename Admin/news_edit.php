<?php
session_start();
if (!isset($_SESSION['uname'])) {
    header("location:index.php");
    exit();
} else {
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Master Layout | Dashboard</title>

  <?php include_once('include/style.php'); ?>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

  <!-- Navbar -->
  <?php include_once('include/header.php'); ?>
  <!-- /.navbar -->

  <!-- Sidebar -->
  <?php include_once('include/sidebar.php'); ?>
  <!-- /.sidebar -->

<?php 
    include("include/config.php");
    $nid = $_GET['id'];
    $n_q = "SELECT * FROM news WHERE n_id=".$nid;
    $n_res = mysqli_query($conn, $n_q);
    $n_row = mysqli_fetch_assoc($n_res);
    extract( $n_row);
?>

  <!-- Content Wrapper -->
  <div class="content-wrapper">
    <!-- Page header -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Edit News & Trends</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="homepage.php">Home</a></li>
              <li class="breadcrumb-item active">Edit News</li>
            </ol>
          </div>
        </div>
      </div>
    </section>

    <!-- Main Content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-12">

            <div class="card card-primary">
              <div class="card-header">
                <h3 class="card-title">Update News</h3>
              </div>

              <!-- Form start -->
              <form action="news_update_process.php" method="post" enctype="multipart/form-data">
                <div class="card-body">

    

                  <div class="form-group">
                    <label for="n_title">Title</label>
                    <input type="text" name="n_title" value="<?php echo $n_title; ?>" class="form-control" id="n_title">
                    <?php
                      if(isset($_SESSION['error']['n_title'])){
                        echo '<font color="red">'.$_SESSION['error']['n_title'].'</font>';
                      }
                    ?>
                  </div>

                  <div class="form-group">
                    <label for="n_category">Category</label>
                    <select class="form-control" id="n_category" name="n_category">
                      <option value="">-- Select Category --</option>
                      <?php 
                      $sql = "SELECT * FROM category";
                      $res = mysqli_query($conn, $sql);
                      while ($row = mysqli_fetch_assoc($res)) {
                          $selected = ($n_category == $row['catname']) ? "selected" : "";
                          echo '<option value="'.$row['catname'].'" '.$selected.'>'.$row['catname'].'</option>';
                      }
                      ?>
                    </select>
                  </div>

                  <div class="form-group">
                    <label for="n_desc">Description</label>
                    <textarea name="n_desc" class="form-control" id="n_desc"><?php echo $n_desc; ?></textarea>
                    <?php
                      if(isset($_SESSION['error']['n_desc'])){
                        echo '<font color="red">'.$_SESSION['error']['n_desc'].'</font>';
                      }
                    ?>
                  </div>

                  <div class="form-group">
                    <label for="n_img">Image &nbsp;&nbsp;&nbsp;
                      <img src="../images/news/<?php echo $n_img; ?>" width="80">
                    </label>
                    <div class="input-group">
                      <div class="custom-file">
                        <input type="file" name="n_img" class="custom-file-input" id="n_img">
                        <label class="custom-file-label" for="n_img">Choose file</label>
                      </div>
                    </div>
                    <?php
                      if(isset($_SESSION['error']['n_img'])){
                        echo '<font color="red">'.$_SESSION['error']['n_img'].'</font>';
                      }
                    ?>
                  </div>

                </div>
                <!-- /.card-body -->

                <div class="card-footer">
                  <input type="hidden" name="n_id" value="<?php echo $n_id; ?>">
                  <button type="submit" class="btn btn-primary">Update</button>
                </div>

                <?php
                  if(!empty($_SESSION['error'])){
                    unset($_SESSION['error']);
                  }
                ?>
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

<?php include_once('include/script.php'); ?>
</body>
</html>
<?php
}
?>
