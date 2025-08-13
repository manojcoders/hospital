<?php
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];

$result = [];

$patient_number = $_POST['patient_number'];
if($SessionUserId == "1" && $SessionRoleId == "1"){
    $getAppoint = mysqli_query($conn, "SELECT DISTINCT appoint_unicode,patient_name,appoint_register_id FROM appointment_online WHERE appoint_status='1' AND mobile_number='$patient_number'") or die(mysqli_error($conn));

}else{
    $getAppoint = mysqli_query($conn, "SELECT DISTINCT appoint_unicode,patient_name,appoint_register_id FROM appointment_online WHERE appoint_status='1' AND org_id='$SessionOrgId' AND mobile_number='$patient_number'") or die(mysqli_error($conn));

}

$uniqueAppointIds = array();

while ($resAppoint = mysqli_fetch_object($getAppoint)) {
    $result[] = array(
        'appoint_unicode' => $resAppoint->appoint_unicode,
        'patient_name' => $resAppoint->patient_name,
        'appoint_register_id' => $resAppoint->appoint_register_id,
    );
}

echo json_encode($result);
?>
