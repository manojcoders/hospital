<?php
require_once("../../config/functions.php");
$langDeleted = 0;

$delete_id = $_POST['org_id'];
$qryDelete = mysqli_query($conn,"UPDATE organization SET status='0' WHERE org_id ='$delete_id'") or die(mysqli_error($conn));
if($qryDelete) {
    $langDeleted = 1;
}

echo $langDeleted;
