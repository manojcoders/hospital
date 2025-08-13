<?php
require_once("../../config/functions.php");
$rx_group_id=$_POST['rx_get_id'];
$rx_id=$_POST['drug_id'];
// $machine=$_POST['machine'];
$result=[];

$getrx=mysqli_query($conn, "SELECT drug_id, drug_names FROM drug_name  WHERE status='1'  AND rx_get_id='$rx_get_id'") or die(mysqli_error($conn));
while ($resrx=mysqli_fetch_object($getrx)){
    $result[]=$resrx;
}

echo json_encode($result);
?>

