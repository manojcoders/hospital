<?php
require_once("../config/functions.php");

$data = [];

$SessionUserId = $_POST['security_id'];
$SessionRoleId = $_POST['role_id'];
$SessionOrgId = $_POST['org_id'];

function generateNextAppointmentID($conn, $SessionOrgId, $SessionUserId) {
    $getDateForPatientId = mysqli_query($conn, "SELECT COUNT(DISTINCT appoint_unicode) FROM appointment_online WHERE  org_id='$SessionOrgId' AND modified_by='$SessionUserId' ORDER BY appoint_id ASC") or die(mysqli_error($conn));
    $resDateForPatientId = mysqli_fetch_array($getDateForPatientId);
    $count = $resDateForPatientId[0];

    $result = $count + 1;

    $patient = 'PAT';
    $Patient_id = $patient . str_pad($result, 4, '0', STR_PAD_LEFT);

    return $Patient_id;
}
$Patient_id = generateNextAppointmentID($conn, $SessionOrgId, $SessionUserId);

function generateNextPatientID($conn, $SessionOrgId, $SessionUserId, $currentDate)
{
    $getDateForPatientId = mysqli_query($conn, "SELECT COUNT(1) FROM appointment_online WHERE  org_id='$SessionOrgId' AND modified_by='$SessionUserId' AND appoint_date='$currentDate'") or die(mysqli_error($conn));
    $resDateForPatientId = mysqli_fetch_array($getDateForPatientId);
    $count = $resDateForPatientId[0];

    $result = $count + 1;

    $today = date('d-m-Y');
    $dateComponents = explode('-', $today);
    $date = $dateComponents[0];
    $month = $dateComponents[1];
    $year = $dateComponents[2];
    $patient = 'A';
    $Appointment_id = $patient . $year . $month . $date . str_pad($result, 4, '0', STR_PAD_LEFT);

    return $Appointment_id;
}
$Appointment_id = generateNextPatientID($conn, $SessionOrgId, $SessionUserId, $currentDate);


$data[] = array(
    "patient_id" => $Patient_id,
    "Appointment_id" => $Appointment_id
);
$result = array(
    'status' => "success",
    'message' => "Retrieving data for Appointment and Patients Ids.",
    'data' => $data
);


echo json_encode($result);

?>