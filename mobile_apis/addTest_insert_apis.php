<?php
require_once "../config/functions.php";

$SessionUserId = $_POST['security_id'];
$SessionRoleId = $_POST['role_id'];
$SessionOrgId = $_POST['org_id'];

$result = [];

$test_name = $_POST['test_name'];
$test_price = $_POST['test_price'];
$test_gst = $_POST['test_gst'];


if(isTrueValue($test_name) && isTrueValue($test_price) && isTrueValue($test_gst)) {
    $getAdminDepartment = mysqli_query($conn, "SELECT test_name FROM tests WHERE status='1' AND test_name='$test_name' AND org_id='$SessionOrgId'") or die(mysqli_error($conn));
    $count=mysqli_num_rows($getAdminDepartment);
    if ($count > 0) {
        $result = array(
            'status' => "warning",
            'message' => "Test Name Already Exists !",
            'data' => []
        );
    } else{
        $InsertTestData = mysqli_query($conn, "INSERT INTO tests(test_name, test_price, test_gst, status, created_by, modified_by, create_date_time, org_id) VALUES ('$test_name', '$test_price', '$test_gst', '1', '$SessionUserId', '$SessionUserId',  '$datetime', '$SessionOrgId')") or die(mysqli_error($conn));

        if ($InsertTestData) {
            $result = array(
                'status' => "success",
                'message' => "Test Added Successfully",
                'data' =>[] 
            );
        } else {
            $result = array(
                'status' => "failed",
                'message' => "Error occurred. Please try again !",
                'data' => []
            );
        }
    }
} else{
    $result = array(
        'status' => "warning",
        'message' => "Please provide mandatory fields !!!",
        'data' => []
    );
}

echo json_encode($result);

?>