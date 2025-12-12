<?php
session_start();

if (isset($_SESSION['uname'])) {
    include_once('include/config.php');
    $id = intval($_REQUEST["id"]);

    // Fetch old image to delete
    $f_q = "SELECT n_img FROM news WHERE n_id = $id";
    $f_res = mysqli_query($conn, $f_q);
    if ($f_res && mysqli_num_rows($f_res) > 0) {
        $f_row = mysqli_fetch_assoc($f_res);
        if (!empty($f_row['n_img']) && file_exists("../images/news/" . $f_row['n_img'])) {
            unlink("../images/news/" . $f_row['n_img']);
        }
    }

    // Delete news record
    $qry = "DELETE FROM news WHERE n_id = $id";
    if (mysqli_query($conn, $qry)) {
        $_SESSION['success'] = "✅ News deleted successfully.";
    } else {
        $_SESSION['error'] = "❌ Delete failed: " . mysqli_error($conn);
    }

    header("location:news_list.php");
    exit();
} else {
    $_SESSION['error'] = "⚠️ Unauthorized access!";
    header("location:index.php");
    exit();
}
?>
