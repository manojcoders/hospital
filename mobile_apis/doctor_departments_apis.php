<?php
require_once("../config/functions.php");

$SessionUserId = $_POST['security_id'];
$SessionRoleId = $_POST['role_id'];
$SessionOrgId = $_POST['org_id'];

$data = [];

$getdepartment = mysqli_query($conn,"SELECT * FROM department WHERE status='1' AND org_id='$SessionOrgId'") or die(mysqli_error($conn));
while($resdepartment = mysqli_fetch_object($getdepartment)){

$departmentName = $resdepartment->departmentName;
$dept_id = $resdepartment->dept_id;

$data[] = array(
    'dept_id'=>$dept_id,
    'departmentName'=>$departmentName
);

$result = array(
    'status' => "success",
    'message' => "Retrieving data for Department.",
    'data' =>$data
);
}
echo json_encode($result);
?>