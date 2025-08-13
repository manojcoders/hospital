<?php
require_once("../../config/functions.php");
$langDeleted = 0;

$procedures_id = $_POST['procedures_id'];
$qryDelete = mysqli_query($conn,"UPDATE inp_patient_procedures SET status1='0' WHERE patient_procedure_id ='$procedures_id'") or die(mysqli_error($conn));
if($qryDelete) {
    $langDeleted = 1;
}

echo $langDeleted;
