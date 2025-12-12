<?php
session_start();
if(isset($_SESSION['uname'])){
    include_once('include/config.php');
    $id=$_REQUEST["id"];
        $qry="delete from category where id=$id";
        mysqli_query($conn,$qry) or exit("delete fail ".mysqli_error($conn));
        header("location:category.php");
         exit();
}else{
  $_SESSION['error']="category deleted  successfully";
  header("location:category.php");
  exit();
}
?>

