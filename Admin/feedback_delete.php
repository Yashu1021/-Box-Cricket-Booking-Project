<?php
include_once("include/config.php");
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $qry = "DELETE FROM feedback WHERE id=$id";
    if (mysqli_query($conn, $qry)) {
        header("Location: feedback.php");
        exit();
    } else {
        echo "Error deleting record: " . mysqli_error($conn);
    }
}
?>
