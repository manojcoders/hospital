<?php
require_once("../../config/functions.php");
$langDeleted = 0;

$delete_id = $_POST['id'];
$qryDelete = mysqli_query($conn,"UPDATE inp_final_prescription SET status1='0' WHERE id ='$delete_id'") or die(mysqli_error($conn));
if($qryDelete) {
    $langDeleted = 1;
}

echo $langDeleted;
