<?php
require_once("../../config/functions.php");

$appoint_id = $_POST['appoint_id'];
$visitorStatus = 0;

$getAppointmentData = mysqli_query($conn, "SELECT visitor_status FROM appointment_online WHERE org_id='$SessionOrgId' AND appoint_id='$appoint_id'") or die(mysqli_error($conn));
$resAppointmentData = mysqli_fetch_object($getAppointmentData);
$currentVisitorStatus = $resAppointmentData->visitor_status;

if ($currentVisitorStatus == 1) {
    $visitorStatus = 2 ;
    $AppointmentQryUpdate = mysqli_query($conn, "UPDATE appointment_online SET visitor_status='$visitorStatus' WHERE appoint_id='$appoint_id'") or die(mysqli_error($conn));

    $AppointmentQryUpdate = mysqli_query($conn, "UPDATE appointment_online SET visitor_status='0' WHERE appoint_id!='$appoint_id' AND visitor_status='2'") or die(mysqli_error($conn));

    if ($AppointmentQryUpdate) {
        echo $visitorStatus; 
    } else {
        echo "Error updating visitor status";
    }
} else {
    echo "Already 2";
}
?>

