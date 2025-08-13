<?php
require_once("../../config/functions.php");

$rx_id = $_GET['rx_id']; // Assuming you are using GET method to pass the 'rx_id' parameter
$result = array();

$getrx = mysqli_query($conn, "SELECT medicine_name, dosage, in_time_period FROM rx_groups WHERE status = '1' AND org_id='$SessionOrgId' AND rx_id = '$rx_id'") or die(mysqli_error($conn));
while ($resrx = mysqli_fetch_assoc($getrx)) {
    $result[] = $resrx;
}

echo json_encode($result);

?>



