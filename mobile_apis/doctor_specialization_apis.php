<?php
require_once("../config/functions.php");

$SessionUserId = $_POST['security_id'];
$SessionRoleId = $_POST['role_id'];
$SessionOrgId = $_POST['org_id'];

$data = [];

$getspecialization = mysqli_query($conn,"SELECT * FROM specialtis WHERE status='1' AND org_id='$SessionOrgId'") or die(mysqli_error($conn));
while($resspecialization = mysqli_fetch_object($getspecialization)){

$specialtisname = $resspecialization->specialtisname;
$specialtis_id = $resspecialization->specialtis_id;

$data[] = array(
    'specialtis_id' =>$specialtis_id,
    'specialtisname'=>$specialtisname
);

$result = array(
    'status' => "success",
    'message' => "Retrieving data for Specialization.",
    'data' =>$data
);
}
echo json_encode($result);
?>