<?php
require_once("../../config/functions.php");

if (isset($_POST['org_id']) && !empty($_POST['org_id'])) {
    $org_id = $_POST['org_id'];

    $query = mysqli_query($conn, "SELECT package_type_id, package_type_name FROM inp_package_type WHERE status='1' AND org_id='$org_id' ORDER BY package_type_name ASC") or die(mysqli_error($conn));

    echo '<option value="">Select Package Type</option>';
    while ($row = mysqli_fetch_assoc($query)) {
        echo '<option value="' . $row['package_type_id'] . '">' . htmlspecialchars($row['package_type_name']) . '</option>';
    }
} else {
    echo '<option value="">Select Package Type</option>';
}
?>
