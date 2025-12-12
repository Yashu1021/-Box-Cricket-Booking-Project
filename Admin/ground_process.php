<?php 
session_start();

if (!empty($_POST)) {
    extract($_POST);
    $_SESSION['error'] = array();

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

    if (empty($_FILES['g_img']['name'])) {
        $_SESSION['error']['g_img'] = "Please select ground image";
    } else if (file_exists("../images/ground_img/" . $_FILES['g_img']['name'])) {
        $_SESSION['error']['g_img'] = "File already exists";
    }

    // If validation fails
    if (!empty($_SESSION['error'])) {
        header("location:ground.php");
        exit;
    } else {
        include("include/config.php");
        $t = time(); 
        $g_img_nm = $t . "_" . $_FILES['g_img']['name'];
        move_uploaded_file($_FILES['g_img']['tmp_name'], "../images/ground_img/" . $g_img_nm);

        $q = "INSERT INTO grounds (g_nm,category, g_price, g_description, g_img) 
              VALUES ('" . mysqli_real_escape_string($conn, $g_nm) . "', 
                      '" . mysqli_real_escape_string($conn, $category) . "', 
                      '" . mysqli_real_escape_string($conn, $g_price) . "', 
                      '" . mysqli_real_escape_string($conn, $g_description) . "', 
                      '" . mysqli_real_escape_string($conn, $g_img_nm) . "')";

        if (mysqli_query($conn, $q)) {
            $_SESSION['success'] = '✅ Done! Ground added successfully';
        } else {
            $_SESSION['error']['db'] = "Database Error: " . mysqli_error($conn);
        }

        header("location:ground_list.php");
        exit;
    }
} else {
    header("location:ground.php");
    exit;
}
?>
