<?php 
session_start();

if (!empty($_POST)) {
    extract($_POST);
    $_SESSION['error'] = array();

    // Validation
    if (empty($n_nm)) {
        $_SESSION['error']['n_nm'] = "Please enter News & Trends name";
    }

   

    if (empty($n_description)) {
        $_SESSION['error']['n_description'] = "Please enter News & Trends description";
    }

    if (empty($_FILES['n_img']['name'])) {
        $_SESSION['error']['n_img'] = "Please select News & Trends image";
    } else if (file_exists("../images/news/" . $_FILES['n_img']['name'])) {
        $_SESSION['error']['n_img'] = "File already exists";
    }

    // If validation fails
    if (!empty($_SESSION['error'])) {
        header("location:add_news.php");
        exit;
    } else {
        include("include/config.php");
        $t = time(); 
        $n_img_nm = $t . "_" . $_FILES['n_img']['name'];
        move_uploaded_file($_FILES['n_img']['tmp_name'], "../images/news/" . $n_img_nm);

        $q = "INSERT INTO news(n_title,n_category, n_desc, n_img) 
              VALUES ('" . mysqli_real_escape_string($conn, $n_nm) . "', 
                      '" . mysqli_real_escape_string($conn, $category) . "', 
                      
                      '" . mysqli_real_escape_string($conn, $n_description) . "', 
                      '" . mysqli_real_escape_string($conn, $n_img_nm) . "')";

        if (mysqli_query($conn, $q)) {
            $_SESSION['success'] = '✅ Done! News & Trends added successfully';
        } else {
            $_SESSION['error']['db'] = "Database Error: " . mysqli_error($conn);
        }

        header("location:news_list.php");
        exit;
    }
} else {
    header("location:add_news.php");
    exit;
}
?>
