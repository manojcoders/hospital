<?php
require_once("../../config/functions.php");
$langDeleted = 0;

$delete_id = $_POST['patient_id'];
$qryDelete = mysqli_query($conn,"UPDATE patients SET status='0' WHERE patient_id ='$delete_id'") or die(mysqli_error($conn));
if($qryDelete) {
    $langDeleted = 1;
}

echo $langDeleted;
