<?php
require_once("../../config/functions.php");
$langDeleted = 0;

$delete_id = $_POST['consul_id'];
$qryDelete = mysqli_query($conn,"UPDATE consultation SET status='0' WHERE consul_id ='$delete_id'") or die(mysqli_error($conn));
if($qryDelete) {
    $langDeleted = 1;
}

echo $langDeleted;
