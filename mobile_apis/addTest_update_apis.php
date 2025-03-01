<?php
require_once "../config/functions.php";

$SessionUserId = $_POST['security_id'];
$SessionRoleId = $_POST['role_id'];
$SessionOrgId = $_POST['org_id'];

$result = [];

$test_id = $_POST['test_id'];
$test_name = $_POST['test_name'];
$test_price = $_POST['test_price'];
$test_gst = $_POST['test_gst'];


if($test_name != "" && $test_price != "" && $test_gst != "") {
    if($test_id != "") {
        $getAdminDepartment = mysqli_query($conn, "SELECT test_name FROM tests WHERE status='1' AND test_name='$test_name' AND org_id='$SessionOrgId' AND test_id!='$test_id'") or die(mysqli_error($conn));
        $count=mysqli_num_rows($getAdminDepartment);
        if ($count > 0) {
            $result = array(
                'status' => "warning",
                'message' => "Test Name Already Exists !",
                'data' => []
            );
        } else{
            $updateTestData = mysqli_query($conn, "UPDATE tests SET test_name='$test_name',test_price='$test_price',test_gst='$test_gst',modified_by='$SessionUserId' WHERE test_id='$test_id'") or die(mysqli_error($conn));
            if ($updateTestData) {
                $result = array(
                    'status' => "success",
                    'message' => "Test Updated Successfully",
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

} else{
    $result = array(
        'status' => "warning",
        'message' => "Please provide mandatory fields !!!",
        'data' => []
    );
}

echo json_encode($result);

?>