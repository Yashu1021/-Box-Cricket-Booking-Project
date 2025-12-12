<?php
 session_start();
if(!isset($_SESSION['uname'])){
  
      header("location:index.php");
      exit();
}
else{
    
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>User | Dashboard</title>

  <!-- add your style here -->
  <?php
  include_once ('include/style.php');
  ?>
    <!-- DataTables -->
  <link rel="stylesheet" href="plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
  <link rel="stylesheet" href="plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
  <link rel="stylesheet" href="plugins/datatables-buttons/css/buttons.bootstrap4.min.css">
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

  <!-- Preloader -->
  <!-- <div class="preloader flex-column justify-content-center align-items-center">
    <img class="animation__shake" src="dist/img/AdminLTELogo.png" alt="AdminLTELogo" height="60" width="60">
  </div> -->

  <!-- Navbar -->
  <!-- add navbar here -->
  <?php
  include_once ('include/header.php');
  ?>
  <!-- /.navbar -->

  <!-- Main Sidebar Container -->
  <!-- add sidebar here -->
  <?php
  include_once ('include/sidebar.php');
  ?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">User </h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="homepage.php">Home</a></li>
              <li class="breadcrumb-item active">User</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
   <section class="content">
 <div class="container-fluid">
  <div class="row">
    <div class="col-12">
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">User Management</h3>
        </div>

        <div class="card-body">
          <table id="example1" class="table table-bordered table-striped">
            <thead>
              <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Password</th>
                <th>Registered Time</th>
                <th>Status</th>
                <th>Action</th>
              </tr>
            </thead>

            <tbody>
              <?php
              include_once("include/config.php");

              // Fetch all users
              $qry = "SELECT * FROM signup ORDER BY s_id DESC";
              $result = mysqli_query($conn, $qry) or exit("User select failed: " . mysqli_error($conn));

              while ($row = mysqli_fetch_assoc($result)) {
                  // status color and label
                  $status_label = ($row['s_status'] == 1) ? 'Active' : 'Inactive';
                  $status_class = ($row['s_status'] == 1) ? 'btn-success' : 'btn-secondary';
              ?>
              <tr>
                <td><?php echo $row['s_id']; ?></td>
                <td><?php echo htmlspecialchars($row['s_fnm']); ?></td>
                <td><?php echo htmlspecialchars($row['s_email']); ?></td>
                <td><?php echo htmlspecialchars($row['s_pwd']); ?></td>
                <td><?php echo date("d-m-Y h:i A", $row['s_time']); ?></td>
                <td>
                  <!-- Toggle Status Button -->
                  <form method="post" action="user_status_toggle.php" style="display:inline;">
                    <input type="hidden" name="s_id" value="<?php echo $row['s_id']; ?>">
                    <button type="submit" class="btn <?php echo $status_class; ?> btn-sm">
                      <?php echo $status_label; ?>
                    </button>
                  </form>
                </td>
                <td>
                  <a href="user_delete.php?id=<?php echo $row['s_id']; ?>" 
                     onclick="return confirm('Are you sure you want to delete this user?');">
                    <i class="fas fa-trash text-danger"></i>
                  </a>
                </td>
              </tr>
              <?php
              }
              ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

</section>

    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
   <!-- add your footer -->
 <?php
 include_once('include/footer.php');
 ?>
 
</div>
<!-- ./wrapper -->

<!-- jQuery -->
 <!-- add script here -->
  <?php
  include_once('include/script.php');
  ?>
  <!-- DataTables  & Plugins -->
<script src="plugins/datatables/jquery.dataTables.min.js"></script>
<script src="plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
<script src="plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
<script src="plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
<script src="plugins/jszip/jszip.min.js"></script>
<script src="plugins/pdfmake/pdfmake.min.js"></script>
<script src="plugins/pdfmake/vfs_fonts.js"></script>
<script src="plugins/datatables-buttons/js/buttons.html5.min.js"></script>
<script src="plugins/datatables-buttons/js/buttons.print.min.js"></script>
<script src="plugins/datatables-buttons/js/buttons.colVis.min.js"></script>
<!-- Page specific script -->
<script>
  $(function () {
    $("#example1").DataTable({
      "responsive": true, "lengthChange": false, "autoWidth": false,
      "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
    }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
    $('#example2').DataTable({
      "paging": true,
      "lengthChange": false,
      "searching": false,
      "ordering": true,
      "info": true,
      "autoWidth": false,
      "responsive": true,
    });
  });
</script>
</body>
</html>
<?php

}
?>