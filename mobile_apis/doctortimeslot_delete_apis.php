<?php
require_once("../config/functions.php");


$result = [];



$delete_id=$_POST['doctors_time_id'];

if($delete_id != ""){

    $qryDelete = mysqli_query($conn,"UPDATE doctors_time_slot SET status='0' WHERE doctors_time_id ='$delete_id'") or die(mysqli_error($conn));

    $qryDelete = mysqli_query($conn,"UPDATE doctors_time_slot2 SET status='0' WHERE  doctors_time_id ='$delete_id'") or die(mysqli_error($conn));

    if($qryDelete){
        $result = array(
            'status' => "success",
            'message' => "Doctor Time Slot Record Deleted Successfully",
            'data' =>[]
        );
    } else{
        $result = array(
            'status' => "failed",
            'message' => "Error occurred. Please try again !",
            'data' => []
        );
    }
}else {
    $result = array(
        'status' => "failed",
        'message' => "Please provide mandatory fields !!!",
        'data' => []
    );
}
echo json_encode($result);
?>