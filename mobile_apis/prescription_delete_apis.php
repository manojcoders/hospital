<?php
require_once("../config/functions.php");
$langDeleted = 0;

$result = [];

$prescription_id = $_POST['prescription_id'];

if($prescription_id !=""){
    $qryDelete = mysqli_query($conn,"UPDATE prescripition SET status='0' WHERE prescription_id ='$prescription_id'") or die(mysqli_error($conn));
    $qryDelete2 = mysqli_query($conn,"UPDATE prescription_medicines SET status='0' WHERE prescription_id ='$prescription_id'") or die(mysqli_error($conn));


    if ($qryDelete&$qryDelete2) {
        $result = array(
            'status' => "success",
            'message' => "Prescription Record Deleted Successfully",
            'data' =>[] 
        );
    }else {
        $result = array(
            'status' => "failed",
            'message' => "Error occurred. Please try again !",
            'data' => []
        );
    }
} else {
    $result = array(
        'status' => "failed",
        'message' => "Please provide mandatory fields !!!",
        'data' => []
    );
}

echo json_encode($result);
?>