<?php
session_start();
if (isset($_SESSION["uname"])){
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Master Layout | Dashboard</title>

            <!-- add your style here -->
              <?php
    include_once('include\style.php');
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
        <!-- add your sidebar here -->
          <?php
    include_once('include\sidebar.php');
    ?>
<?php 

    include("include/config.php");
    $poid=$_GET['id'];
    $g_q="select * from grounds where g_id=".$poid;
    $g_res=mysqli_query($conn,$g_q);
    $g_row=mysqli_fetch_assoc($g_res);
    extract($g_row);

?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Edit Latest Post</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="index.php">Home</a></li>
              <li class="breadcrumb-item active">Edit latest Post</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
  <div class="container-fluid">
    <div class="row">
      <!-- left column -->
      <div class="col-md-12">
        <!-- general form elements -->
        <div class="card card-primary">
          <div class="card-header">
            <h3 class="card-title">Update Ground</h3>
          </div>
          <!-- /.card-header -->

          <!-- form start -->
          <form action="ground_update_process.php" method="post" enctype="multipart/form-data">
            <div class="card-body">
              

              <div class="form-group">
                <label for="g_nm">Ground Name</label>
                <input type="text" name="g_nm" value="<?php echo $g_nm; ?>" class="form-control" id="g_nm">
                <?php
                  if(isset($_SESSION['error']['g_nm'])){
                    echo '<font color="red">'.$_SESSION['error']['g_nm'].'</font>';
                  }
                ?>
              </div>
               <div class="form-group">
                    <label for="g_nm">Ground Category</label>
                  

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
                <label for="g_price">Ground Price</label>
                <input type="text" name="g_price" value="<?php echo $g_price; ?>" class="form-control" id="g_price">
                <?php
                  if(isset($_SESSION['error']['g_price'])){
                    echo '<font color="red">'.$_SESSION['error']['g_price'].'</font>';
                  }
                ?>
              </div>

              <div class="form-group">
                <label for="g_description">Ground Description</label>
                <textarea name="g_description" class="form-control" id="g_description"><?php echo $g_description; ?></textarea>
                <?php
                  if(isset($_SESSION['error']['g_description'])){
                    echo '<font color="red">'.$_SESSION['error']['g_description'].'</font>';
                  }
                ?>
              </div>

              <div class="form-group">
                <label for="g_img">Ground Image &nbsp;&nbsp;&nbsp;
                  <img src="../images/ground_img/<?php echo $g_img; ?>" width="60">
                </label>
                <div class="input-group">
                  <div class="custom-file">
                    <input type="file" name="g_img" class="custom-file-input" id="g_img">
                    <label class="custom-file-label" for="g_img">Choose file</label>
                  </div>
                </div>
                <?php
                  if(isset($_SESSION['error']['g_img'])){
                    echo '<font color="red">'.$_SESSION['error']['g_img'].'</font>';
                  }
                ?>
              </div>
            </div>
            <!-- /.card-body -->

            <div class="card-footer">
              <input type="hidden" name="g_id" value="<?php echo $g_id; ?>">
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
      <!-- /.col -->
    </div>
    <!-- /.row -->
  </div><!-- /.container-fluid -->
</section>

    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
  
 <?php
    include_once('include\footer.php');
    ?>
</div>
<!-- ./wrapper -->

<!-- jQuery -->
  <!-- add script here -->

  <?php
    include_once('include\script.php');
    ?>
</body>
</html>
<?php
}
?>