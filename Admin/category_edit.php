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
  <!-- <div class="preloader flex-column justify-content-center align-items-center">
    <img class="animation__shake" src="dist/img/AdminLTELogo.png" alt="AdminLTELogo" height="60" width="60">
  </div> -->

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

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">categroies</h1>
          </div><!-- /.col -->
          <div class="col-sm-12">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="homepage.php">Home</a></li>
              <li class="breadcrumb-item"><a href="category.php">category</a></li>
              <li class="breadcrumb-item active">category Edit</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <!-- Small boxes (Stat box) -->
        <div class="row">
         <div class="col-md-12">
             <div class="card card-primary">
              <div class="card-header">
                <h3 class="card-title">CATEGORY EDIT</h3>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
              <?php
                    include_once("include/config.php");

                    $id = intval($_REQUEST['id']);  
                    $qry = "SELECT * FROM category WHERE id=$id"; 
                    $result = mysqli_query($conn, $qry) or exit("Category select fail: " . mysqli_error($conn));
                    $row = mysqli_fetch_array($result);
                ?>

              <form action="category_update_db.php" method="post" enctype="multipart/form-data">
                <div class="card-body">
                  <div class="form-group">
                    <label for="exampleInputEmail1">category name</label>
                    <input type="txt" class="form-control" id="txtcategory" name="catname" placeholder="Category name" value="<?php echo $row['catname'];?>">
                    <input type="hidden" name="id" value="<?php echo $row['id'];?>">
                  </div>
                  <!-- <div class="form-group">
                    <label for="exampleInputPassword1">category descripion</label>
                        <textarea name="catdescription"  class="form-control" id="submit"></textarea>
                  </div> -->
                  <!-- <div class="form-group">
                    <label for="exampleInputFile">select image</label>
                    <div class="input-group">
                      <div class="custom-file">
                        <input type="file" class="custom-file-input" id="exampleInputFile" name="image">
                        <label class="custom-file-label" for="exampleInputFile">Choose file</label>
                      </div>
                    
                    </div>
                  </div> -->
                  
                </div>
                <!-- /.card-body -->

                <div class="card-footer">
                  <button type="submit" class="btn btn-primary">UPDATE</button>
                </div>
              </form>
            </div>
         </div>
         
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
    <!-- add your footer here -->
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
else{
  $_SESSION['error']="you are not athorize to access to this page with out login";
  header("location:index.php");
}
?>
