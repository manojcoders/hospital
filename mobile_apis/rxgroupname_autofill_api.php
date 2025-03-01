<?php
require_once("../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];

$result = [];

$rx_group_id = $_POST['rx_group_id'];
$rx_group_name = $_POST['rx_group_name'];

if($rx_group_id != ""){

$getAdminRxGroup = mysqli_query($conn,"SELECT rx_group_name FROM rx_groups_names WHERE status='1' AND rx_group_id='$rx_group_id' AND org_id='$SessionOrgId'") or die(mysqli_error($conn));
$res1=mysqli_fetch_object($getAdminRxGroup);

if($getAdminRxGroup){
    $result = array(
        'status' => "success",
        'message' => "Data Received  Successfully",
        'data' =>$res1->rx_group_name
    );

}
} else{
    $result = array(
        'status' => "failed",
        'message' => "Please provide mandatory field !",
        'data' => []
    );
}

echo json_encode($result);
?>