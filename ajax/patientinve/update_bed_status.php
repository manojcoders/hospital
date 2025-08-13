<?php
require_once("../../config/functions.php");

// Ensure required variables are set
$bed_id = $_POST['bed_id'] ?? '';
$orgId = $_POST['org_id'] ?? '';

// Validate input
if (!empty($bed_id) && !empty($orgId)) {
    $bedsQuery = "UPDATE inp_beds 
                  SET occupancy_status = '0' 
                  WHERE bed_id = '$bed_id' 
                    AND org_id = '$orgId' 
                    AND status = '1'";

    if (mysqli_query($conn, $bedsQuery)) {
        echo 1;
    } else {
        echo 'error (bed update): ' . mysqli_error($conn);
    }
} else {
    echo 'error: Missing bed_id or org_id';
}
