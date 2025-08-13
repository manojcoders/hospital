<?php
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];

$result = [];

$patient_id = $_POST['patient_id'];
$application_id = $_POST['application_id'];
if($SessionUserId == "1" && $SessionRoleId == "1"){
    $getAppoint = mysqli_query($conn, "SELECT DISTINCT(patient_id) FROM  inp_patient_registration WHERE status1='1' AND patient_id='$patient_id' AND application_id='$application_id'") or die(mysqli_error($conn));

}else{
    $getAppoint = mysqli_query($conn, "SELECT DISTINCT(patient_id) FROM  inp_patient_registration WHERE status1='1' AND org_id='$SessionOrgId' AND patient_id='$patient_name' AND application_id='$application_id'") or die(mysqli_error($conn));

}

$uniqueAppointIds = array(); // Create an array to store unique appoint_register_ids

while ($resAppoint = mysqli_fetch_object($getAppoint)) {
    $result[] = array(
        // 'appoint_register_id' => $resAppoint->appoint_register_id,
        'patient_id' => $resAppoint->patient_id,
        // 'org_id' => $resAppoint->org_id,
        // 'org_name' => getUserNameByOrgId($conn, $resAppoint->org_id)
    );
}

echo json_encode($result);
?>
