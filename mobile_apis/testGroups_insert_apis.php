<?php
require_once "../config/functions.php";

$SessionUserId = $_POST['security_id'];
$SessionRoleId = $_POST['role_id'];
$SessionOrgId = $_POST['org_id'];

$result = [];

$test_group_name = $_POST['test_group_name'];
$test_id = $_POST['test_id'];


if(isTrueValue($test_group_name) && isTrueValue($test_id)) {

    $getAdminTestGroup = mysqli_query($conn, "SELECT * FROM test_group WHERE status='1' AND test_group_name LIKE '$test_group_name' AND org_id='$SessionOrgId'") or die(mysqli_error($conn));
    $count=mysqli_num_rows($getAdminTestGroup);
    if ($count > 0) {
        $result = array(
            'status' => "warning",
            'message' => "Test Groups Name Already Exists !",
            'data' => []
        );
    } else{
        $InsertTestGroupsData = mysqli_query($conn, "INSERT INTO test_group(test_group_name,test_id, status,  created_by, modified_by, create_date_time, org_id) VALUES ('$test_group_name','$test_id', '1', '$SessionUserId', '$SessionUserId','$datetime','$SessionOrgId')") or die(mysqli_error($conn));
        if ($InsertTestGroupsData) {
            $result = array(
                'status' => "success",
                'message' => "Test Groups Added Successfully",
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