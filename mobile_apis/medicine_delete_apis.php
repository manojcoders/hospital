<?php
require_once("../config/functions.php");

$result = [];

$delete_id = $_POST['medicine_id'];

if($delete_id != ""){
    
    $qryDelete = mysqli_query($conn,"UPDATE medicines SET status='0' WHERE medicine_id ='$delete_id'") or die(mysqli_error($conn));


    if($qryDelete){
        $result = array(
            'status' => "success",
            'message' => "Medicine Record Deleted Successfully",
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