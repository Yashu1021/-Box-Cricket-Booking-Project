<?php
session_start();
if(isset($_SESSION['uname'])){
    include_once('include/config.php');
    extract($_POST);
         $qry="INSERT INTO category (catname,id)VALUES(' ".$catname." ','".$id."')";
         mysqli_query($conn,$qry) or exit("category insert fail ".mysqli_error($conn));

          $_SESSION['error']="category added successfully";
          header("location:category.php");
          exit();

}else{
  $_SESSION['error']="you are not athorize to access to this page with out login";
  header("location: index.php");
  exit();
}
?>

