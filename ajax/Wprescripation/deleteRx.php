<?php
require_once("../../config/functions.php");
$langDeleted = 0;

$delete_id = $_POST['medicine_id'];
$qryDelete = mysqli_query($conn,"UPDATE inp_vitals SET status1='0' WHERE medicine_id ='$delete_id'") or die(mysqli_error($conn));
if($qryDelete) {
    $langDeleted = 1;
}

echo $langDeleted;
