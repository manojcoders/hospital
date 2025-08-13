<?php
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];

$orgId = isset($_GET['org_id']) && !empty($_GET['org_id']) ? $_GET['org_id'] : $SessionOrgId;

// 1. Get unique appointment IDs in descending order
$appointIdQuery = mysqli_query($conn, "
    SELECT appointment_id
    FROM inp_patient_registration 
    WHERE status1='1' AND org_id='$orgId' 
    ORDER BY patient_registration_id DESC
") or die(mysqli_error($conn));
$appointIds = [];
while ($row = mysqli_fetch_assoc($appointIdQuery)) {
    $appointIds[] = $row;
}

// 2. Get unique patient_ids (appoint_unicode) with latest appoint_id
$patientIdQuery = mysqli_query($conn, "
    SELECT patient_id 
    FROM inp_patient_registration
    WHERE status1 = '1' AND org_id = '$orgId' AND admission_status = 'Admitted'
    ORDER BY patient_registration_id DESC
") or die(mysqli_error($conn));
$patientIds = [];
while ($row = mysqli_fetch_assoc($patientIdQuery)) {
    $patientIds[] = $row;
}

$response = [
    "appointment_ids" => $appointIds,
    "patient_ids" => $patientIds
];
echo json_encode($response);
exit;
?>
