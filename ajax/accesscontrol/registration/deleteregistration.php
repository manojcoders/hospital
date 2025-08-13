<?php
require_once("../../../config/config.php");
$langDeleted = 0;

$delete_id = $_POST['security_id'];
$qryDelete = mysqli_query($conn,"UPDATE security SET status='0' WHERE security_id ='$delete_id'") or die(mysqli_error($conn));
if($qryDelete) {
    $langDeleted = 1;
}

echo $langDeleted;










