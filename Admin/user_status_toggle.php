<?php
include_once("include/config.php");

if (isset($_POST['s_id'])) {
    $s_id = intval($_POST['s_id']);

    // Get current status
    $qry = "SELECT s_status FROM signup WHERE s_id = $s_id";
    $res = mysqli_query($conn, $qry);
    $user = mysqli_fetch_assoc($res);

    if ($user) {
        $new_status = ($user['s_status'] == 1) ? 0 : 1;
        $update = "UPDATE signup SET s_status = $new_status WHERE s_id = $s_id";
        mysqli_query($conn, $update);
    }
}

header("Location: user.php"); // redirect back to user table
exit;
?>
