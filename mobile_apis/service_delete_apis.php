<?php
require_once("../config/functions.php");

$delete_id = $_POST['service_id'];

$result = []; 
if($delete_id != ""){

    $qryDelete = mysqli_query($conn,"UPDATE services SET status='0' WHERE service_id ='$delete_id' ") or die(mysqli_error($conn));


    if($qryDelete){
        $result = array(
            'status' => "success",
            'message' => " Service Record Deleted Successfully",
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