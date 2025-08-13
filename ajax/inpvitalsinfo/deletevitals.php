<?php
require_once("../../config/functions.php");
$langDeleted = 0;

$vitals_id = $_POST['vitals_id'];
$qryDelete = mysqli_query($conn,"UPDATE inp_vitals SET status1='0' WHERE vitals_id ='$vitals_id'") or die(mysqli_error($conn));
if($qryDelete) {
    $langDeleted = 1;
}

echo $langDeleted;
