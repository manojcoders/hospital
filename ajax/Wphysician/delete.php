<?php
require_once("../../config/functions.php");
$langDeleted = 0;

$delete_id = $_POST['physician_id'];
$qryDelete = mysqli_query($conn,"UPDATE doctor_physician SET status='0' WHERE physician_id ='$delete_id'") or die(mysqli_error($conn));
if($qryDelete) {
    $langDeleted = 1;
}

echo $langDeleted;
