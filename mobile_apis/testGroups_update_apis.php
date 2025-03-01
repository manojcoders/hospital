<?php
require_once "../config/functions.php";

$SessionUserId = $_POST['security_id'];
$SessionRoleId = $_POST['role_id'];
$SessionOrgId = $_POST['org_id'];

$result = [];

$test_group_id = $_POST['test_group_id'];
$test_group_name = $_POST['test_group_name'];
$test_id = $_POST['test_id'];


if($test_group_name != "" && $test_id != "" ) {
    if($test_group_id != "" ) {
        $getAdminTestGroup = mysqli_query($conn, "SELECT test_group_name FROM test_group WHERE test_group_name='$test_group_name' AND org_id='$SessionOrgId' AND test_group_id !='$test_group_id'") or die(mysqli_error($conn));
        $count=mysqli_num_rows($getAdminTestGroup);
        if ($count > 0) {
            $result = array(
                'status' => "warning",
                'message' => "Test Groups Name Already Exists !",
                'data' => []
            );
        } else{
            $UpdateTestGroupData = mysqli_query($conn, "UPDATE test_group SET test_group_name='$test_group_name',test_id='$test_id',  modified_by='$SessionUserId' WHERE test_group_id='$test_group_id'") or die(mysqli_error($conn));
            if ($UpdateTestGroupData) {
                $result = array(
                    'status' => "success",
                    'message' => "Test Groups Updated Successfully",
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