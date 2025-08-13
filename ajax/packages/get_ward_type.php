<?php
require_once("../../config/functions.php"); 

if (isset($_POST['org_id']) && !empty($_POST['org_id'])) {
    $org_id = $_POST['org_id']; 
    $query = mysqli_query($conn, 
        "SELECT ward_id, ward_name 
         FROM inp_wards
         WHERE org_id = '$org_id' AND status='1'
         ORDER BY ward_name ASC"
    ) or die(mysqli_error($conn));

    echo '<option value="">Select Ward Type</option>';
    while ($row = mysqli_fetch_assoc($query)) {
        echo '<option value="' . $row['ward_id'] . '">' . htmlspecialchars($row['ward_name']) . '</option>';
    }
} else {
    echo '<option value="">Select Ward Name</option>';
}
?>
