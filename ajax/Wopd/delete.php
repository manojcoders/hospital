<?php
require_once("../../config/functions.php");
$langDeleted = 0;

$delete_id = $_POST['opd_id'];
$qryDelete = mysqli_query($conn,"UPDATE opd SET status='0' WHERE opd_id ='$delete_id'") or die(mysqli_error($conn));
if($qryDelete) {
    $langDeleted = 1;
}

echo $langDeleted;
