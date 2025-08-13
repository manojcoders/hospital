<?php
require_once("../../config/functions.php");

if (isset($_POST['scheme_id'])) {
    $scheme_id = $_POST['scheme_id'];

    // Soft delete: update status1 to 0 instead of deleting
    $query = "UPDATE inp_scheme_management SET status1 = '0' WHERE scheme_management_id = '$scheme_id'";

    if (mysqli_query($conn, $query)) {
        echo "success";
    } else {
        echo "error: " . mysqli_error($conn); // Helps debug if needed
    }
} else {
    echo "invalid";
}
?>
