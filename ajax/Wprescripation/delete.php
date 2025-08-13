<?php
require_once("../../config/functions.php");
$langDeleted = 0;

$delete_id = $_POST['prescription_id'];
$qryDelete = mysqli_query($conn,"UPDATE prescripition SET status='0' WHERE prescription_id ='$delete_id'") or die(mysqli_error($conn));
$qryDelete2 = mysqli_query($conn,"UPDATE prescription_medicines SET status='0' WHERE prescription_id ='$delete_id'") or die(mysqli_error($conn));
if($qryDelete&$qryDelete2) {
    $langDeleted = 1;
}

echo $langDeleted;
