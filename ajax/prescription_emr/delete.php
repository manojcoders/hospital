<?php
require_once("../../config/config.php");
$langDeleted = 0;

$delete_id = $_POST['emr_id'];
$qryDelete = mysqli_query($conn,"UPDATE prescription_emr SET status='0' WHERE emr_id ='$delete_id'") or die(mysqli_error($conn));
if($qryDelete) {
    $langDeleted = 1;
}

echo $langDeleted;

