<?php
require_once("../../config/functions.php");
$langDeleted = 0;

$delete_id = $_POST['lab_id'];
$qryDelete = mysqli_query($conn,"UPDATE laboratory_add_test SET status='0' WHERE lab_id ='$delete_id'") or die(mysqli_error($conn));
if($qryDelete) {
    $langDeleted = 1;
}

echo $langDeleted;
