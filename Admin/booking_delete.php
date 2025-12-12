<?php
session_start();
if (isset($_SESSION['uname'])) {
    include_once('include/config.php');

    if (isset($_GET['id'])) {
        $id = intval($_GET['id']); // sanitize

        $qry = "DELETE FROM bookings WHERE id = $id";
        if (mysqli_query($conn, $qry)) {
            $_SESSION['success'] = "Booking deleted successfully.";
        } else {
            $_SESSION['error'] = "Delete failed: " . mysqli_error($conn);
        }
    } else {
        $_SESSION['error'] = "Invalid booking ID.";
    }

    header("Location: booking.php");
    exit();
} else {
    $_SESSION['error'] = "You must log in first.";
    header("Location: login.php");
    exit();
}
?>
