<?php
require_once("../config/functions.php");
$langDeleted = 0;

$test_id = $_POST['test_id'];

$result = [];

if($test_id !=""){
    $AppointmentQryDelete = mysqli_query($conn,"UPDATE tests SET status='0' WHERE test_id ='$test_id'") or die(mysqli_error($conn));

    if ($AppointmentQryDelete) {
        $result = array(
            'status' => "success",
            'message' => "Test Record Deleted Successfully",
            'data' =>[] 
        );
    } else {
        $result = array(
            'status' => "failed",
            'message' => "Error occurred. Please try again !",
            'data' => []
        );
    };
}else {
    $result = array(
        'status' => "failed",
        'message' => "Please provide mandatory fields !!!",
        'data' => []
    );
};

echo json_encode($result);
?>