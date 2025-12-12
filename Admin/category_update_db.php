<?php
session_start();
if (isset($_SESSION['uname'])) {
    include_once('include/config.php');

    if (isset($_POST['catname']) && isset($_POST['id'])) {
        $catname = mysqli_real_escape_string($conn, $_POST['catname']);
        $id = intval($_POST['id']);

        // Get old category name first
        $oldQry = "SELECT catname FROM category WHERE id = $id";
        $oldRes = mysqli_query($conn, $oldQry);

        if ($oldRes && mysqli_num_rows($oldRes) > 0) {
            $oldData = mysqli_fetch_assoc($oldRes);
            $oldCatName = $oldData['catname'];

            // Update category table
            $qry = "UPDATE category SET catname='$catname' WHERE id=$id";

            if (mysqli_query($conn, $qry)) {
                // Update ALL grounds with old category name
                $updateGrounds = "UPDATE grounds SET category='$catname' WHERE category='$oldCatName'";
                mysqli_query($conn, $updateGrounds);

                // Update ALL news with old category name
                $updateNews = "UPDATE news SET n_category='$catname' WHERE n_category='$oldCatName'";
                mysqli_query($conn, $updateNews);

                $_SESSION['msg'] = "Category updated successfully in category, grounds, and news.";
            } else {
                $_SESSION['error'] = "Category update fail: " . mysqli_error($conn);
            }
        } else {
            $_SESSION['error'] = "Invalid category ID!";
        }
    } else {
        $_SESSION['error'] = "Required fields missing (catname or id)";
    }

    // Redirect back to category page
    header("location: category.php");
    exit();

} else {
    $_SESSION['error'] = "You are not authorized to access this page without login";
    header("location: index.php");
    exit();
}
?>
