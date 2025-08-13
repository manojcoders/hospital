<?php
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];
$currentDate = date('Y-m-d');

$result = [];

$patient_name = $_POST['patient_name'];
if($SessionUserId == "1" && $SessionRoleId == "1"){
    $getAppoint = mysqli_query($conn, "SELECT DISTINCT appoint_unicode,mobile_number,appoint_register_id FROM appointment_online WHERE appoint_status='1' AND appoint_date = '$currentDate' AND patient_name='$patient_name' ORDER BY appoint_register_id DESC") or die(mysqli_error($conn));

}else{
    $getAppoint = mysqli_query($conn, "SELECT DISTINCT appoint_unicode,mobile_number,appoint_register_id FROM appointment_online WHERE appoint_status='1' AND appoint_date = '$currentDate' AND org_id='$SessionOrgId' AND patient_name='$patient_name' ORDER BY appoint_register_id DESC") or die(mysqli_error($conn));

}

$uniqueAppointIds = array();

while ($resAppoint = mysqli_fetch_object($getAppoint)) {
    $result[] = array(
        'appoint_unicode' => $resAppoint->appoint_unicode,
        'mobile_number' => $resAppoint->mobile_number,
        'appoint_register_id' => $resAppoint->appoint_register_id,
    );
}

echo json_encode($result);
?>
