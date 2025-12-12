<?php 
session_start();

if (!empty($_POST)) {
    
    extract($_POST);
    $_SESSION['error'] = [];

    // Validation
    if (empty($n_title)) {
        $_SESSION['error']['n_title'] = "Please enter news title";
    }

    if (empty($n_category)) {
        $_SESSION['error']['n_category'] = "Please select category";
    }

    if (empty($n_desc)) {
        $_SESSION['error']['n_desc'] = "Please enter description";
    }

    // Image validation
    if (!empty($_FILES['n_img']['name'])) {
        if (file_exists("../images/news/" . $_FILES['n_img']['name'])) {
            $_SESSION['error']['n_img'] = "File already exists";
        }
    }

    // If there are any errors
    if (!empty($_SESSION['error'])) {
        header("Location: news_edit.php?id=" . urlencode($n_id));
        exit;
    } else {
        include("include/config.php");

        if (!empty($_FILES['n_img']['name'])) {
            // Delete old image
            $f_q = "SELECT n_img FROM news WHERE n_id=" . intval($n_id);
            $f_res = mysqli_query($conn, $f_q);
            if ($f_res && mysqli_num_rows($f_res) > 0) {
                $f_row = mysqli_fetch_assoc($f_res);
                if (!empty($f_row['n_img']) && file_exists("../images/news/" . $f_row['n_img'])) {
                    unlink("../images/news/" . $f_row['n_img']);
                }
            }

            // Upload new image
            $img = time() . "_" . basename($_FILES['n_img']['name']);
            move_uploaded_file($_FILES['n_img']['tmp_name'], "../images/news/" . $img);

            $q = "UPDATE news SET 
                n_title = '" . mysqli_real_escape_string($conn, $n_title) . "',
                n_category = '" . mysqli_real_escape_string($conn, $n_category) . "',
                n_desc = '" . mysqli_real_escape_string($conn, $n_desc) . "',
                n_img = '" . mysqli_real_escape_string($conn, $img) . "'
                WHERE n_id = " . intval($n_id);
        } else {
            $q = "UPDATE news SET 
                n_title = '" . mysqli_real_escape_string($conn, $n_title) . "',
                n_category = '" . mysqli_real_escape_string($conn, $n_category) . "',
                n_desc = '" . mysqli_real_escape_string($conn, $n_desc) . "'
                WHERE n_id = " . intval($n_id);
        }

        if (mysqli_query($conn, $q)) {
            $_SESSION['success'] = "✅ News successfully updated.";
        } else {
            $_SESSION['error']['db'] = "Database error: " . mysqli_error($conn);
        }

        header("Location: news_list.php"); // <-- your listing page
        exit;
    }

} else {
    header("Location: news_edit.php");
    exit;
}
?>
