<?php
require_once("../../config/config.php");
$langDeleted = 0;

$delete_id = $_POST['id'];
$qryDelete = mysqli_query($conn,"UPDATE doctor_date_slot SET status='0' WHERE id ='$delete_id'") or die(mysqli_error($conn));
if($qryDelete) {
    $langDeleted = 1;
}

echo $langDeleted;












