<?php
require_once("../../config/functions.php");

if (isset($_POST['ward_id']) && !empty($_POST['ward_id'])) {
    $ward_id = $_POST['ward_id'];
    
    $query = mysqli_query($conn, "
        SELECT 
            b.bed_type_id,
            bt.bed_type_name,
            b.bed_price
        FROM inp_beds b
        JOIN inp_bed_type bt ON b.bed_type_id = bt.bed_type_id
        WHERE b.ward_id = '$ward_id' AND b.status = '1'
        GROUP BY b.bed_type_id
    ") or die(mysqli_error($conn));

    echo '<option value="">Select Bed Type</option>';
    while ($row = mysqli_fetch_assoc($query)) {
        echo '<option value="' . $row['bed_type_id'] . '" data-cost="' . $row['bed_price'] . '">' . 
             htmlspecialchars($row['bed_type_name']) . '</option>';
    }
} else {
    echo '<option value="">No beds found</option>';
}
?>