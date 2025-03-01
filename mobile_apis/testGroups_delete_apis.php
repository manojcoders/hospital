<?php
require_once("../config/functions.php");
$langDeleted = 0;

$result = [];

$test_group_id=$_POST['test_group_id'];

if($test_group_id !=""){
    $qryDelete2 = mysqli_query($conn,"UPDATE test_group SET status='0' WHERE test_group_id ='$test_group_id'") or die(mysqli_error($conn));

    if ($qryDelete2) {
        $result = array(
            'status' => "success",
            'message' => "Test Groups Record Deleted Successfully",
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