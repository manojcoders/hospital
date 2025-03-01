<?php
require_once("../config/functions.php");

$SessionUserId = $_POST['security_id'];
$SessionRoleId = $_POST['role_id'];
$SessionOrgId = $_POST['org_id'];

$result = [];

$testGroup = mysqli_query($conn, "SELECT test_group_id,test_group_name FROM test_group  WHERE status='1'  AND org_id='$SessionOrgId' ORDER BY test_group_id DESC") or die(mysqli_error($conn));
$count = mysqli_num_rows($testGroup);
if($count > 0){
    while($resTestGroup = mysqli_fetch_object($testGroup)){

        $data[] =array(
            'test_group_id'=>$resTestGroup->test_group_id,
            'test_group_name'=>$resTestGroup->test_group_name
        );

        $result = array(
            'status' => "success",
            'message' => "Retrieving data for testGroups.",
            'data' =>$data
        );

    }
} else{
       $result = array(
           'status' => "success",
           'message' => "No Data Found",
           'data' => []
       );
   }

echo json_encode($result);
?>