<?php
include_once("include/config.php");

// Check if user ID is passed
if (isset($_GET['id'])) {
    $s_id = intval($_GET['id']); // Sanitize input

    // Verify if the user exists
    $check = "SELECT * FROM signup WHERE s_id = $s_id";
    $res = mysqli_query($conn, $check);

    if (mysqli_num_rows($res) > 0) {
        // Delete the user
        $delete = "DELETE FROM signup WHERE s_id = $s_id";
        if (mysqli_query($conn, $delete)) {
            echo "<script>
                    alert('✅ User deleted successfully.');
                    window.location.href = 'user.php';
                  </script>";
        } else {
            echo "<script>
                    alert('⚠ Error deleting user: " . mysqli_error($conn) . "');
                    window.location.href = 'user.php';
                  </script>";
        }
    } else {
        echo "<script>
                alert('⚠ User not found.');
                window.location.href = 'user.php';
              </script>";
    }
} else {
    echo "<script>
            alert('⚠ Invalid request.');
            window.location.href = 'user.php';
          </script>";
}
?>
