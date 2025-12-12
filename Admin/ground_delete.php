<?php
session_start();
if(isset($_SESSION['uname'])){
    include_once('include/config.php');
    $id=$_REQUEST["id"];
        $qry="delete from grounds where g_id=$id";
        mysqli_query($conn,$qry) or exit("delete fail ".mysqli_error($conn));
        header("location:ground_list.php");
         exit();
}else{
  $_SESSION['error']=" deleted  successfully";
  header("location:ground_list.php");
  exit();
}
?>

