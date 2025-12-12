<?php 
session_start();

if (!empty($_POST)) {
    
    extract($_POST);
    $_SESSION['error'] = [];

    // Validation
    if (empty($g_nm)) {
        $_SESSION['error']['g_nm'] = "Please enter ground name";
    }

    if (empty($g_price)) {
        $_SESSION['error']['g_price'] = "Please enter ground price";
    }

    if (empty($g_description)) {
        $_SESSION['error']['g_description'] = "Please enter ground description";
    }

    // Image validation
    if (!empty($_FILES['g_img']['name'])) {
        if (file_exists("../images/ground_img/" . $_FILES['g_img']['name'])) {
            $_SESSION['error']['g_img'] = "File already exists";
        }
    }

    // If there are any errors
    if (!empty($_SESSION['error'])) {
        header("Location: ground_edit.php?id=" . urlencode($g_id));
        exit;
    } else {
        include("include/config.php");

        if (!empty($_FILES['g_img']['name'])) {
            // Delete old image
            $f_q = "SELECT g_img FROM grounds WHERE g_id=" . intval($g_id);
            $f_res = mysqli_query($conn, $f_q);
            if ($f_res && mysqli_num_rows($f_res) > 0) {
                $f_row = mysqli_fetch_assoc($f_res);
                if (!empty($f_row['g_img']) && file_exists("../images/ground_img/" . $f_row['g_img'])) {
                    unlink("../images/ground_img/" . $f_row['g_img']);
                }
            }

            // Upload new image
            $img = time() . "_" . basename($_FILES['g_img']['name']);
            move_uploaded_file($_FILES['g_img']['tmp_name'], "../images/ground_img/" . $img);

            $q = "UPDATE grounds SET 
                g_nm = '" . mysqli_real_escape_string($conn, $g_nm) . "',
                category = '" . mysqli_real_escape_string($conn, $category) . "',
                g_price = '" . mysqli_real_escape_string($conn, $g_price) . "',
                g_description = '" . mysqli_real_escape_string($conn, $g_description) . "',
                g_img = '" . mysqli_real_escape_string($conn, $img) . "'
                WHERE g_id = " . intval($g_id);
        } else {
            $q = "UPDATE grounds SET 
                g_nm = '" . mysqli_real_escape_string($conn, $g_nm) . "',
                 category = '" . mysqli_real_escape_string($conn, $category) . "',
                g_price = '" . mysqli_real_escape_string($conn, $g_price) . "',
                g_description = '" . mysqli_real_escape_string($conn, $g_description) . "'
                WHERE g_id = " . intval($g_id);
        }

        if (mysqli_query($conn, $q)) {
            $_SESSION['success'] = "✅ Ground successfully updated.";
        } else {
            $_SESSION['error']['db'] = "Database error: " . mysqli_error($conn);
        }

        header("Location: ground_list.php");
        exit;
    }

} else {
    header("Location: ground.php");
    exit;
}
?>
