<?php
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];

$orgId = isset($_GET['org_id']) && !empty($_GET['org_id']) ? $_GET['org_id'] : $SessionOrgId;

// 1. Get all patient names with their appoint_id (latest first)
$nameQuery = mysqli_query($conn, "
    SELECT appoint_id, patient_name 
    FROM appointment_online 
    WHERE appoint_status='1' AND org_id='$orgId' 
    ORDER BY appoint_id DESC
") or die(mysqli_error($conn));
$names = [];
while ($row = mysqli_fetch_assoc($nameQuery)) {
    $names[] = $row;
}

// 2. Get unique appointment IDs in descending order
$appointIdQuery = mysqli_query($conn, "
    SELECT appoint_register_id, appoint_id
    FROM appointment_online 
    WHERE appoint_status='1' AND org_id='$orgId' 
    ORDER BY appoint_id DESC
") or die(mysqli_error($conn));
$appointIds = [];
while ($row = mysqli_fetch_assoc($appointIdQuery)) {
    $appointIds[] = $row;
}

// 3. Get unique mobile numbers with latest appoint_id per number
$mobileQuery = mysqli_query($conn, "
    SELECT mobile_number, appoint_id 
    FROM appointment_online ao
    WHERE appoint_status='1' AND org_id='$orgId' 
    AND appoint_id = (
        SELECT MAX(appoint_id) 
        FROM appointment_online 
        WHERE mobile_number = ao.mobile_number AND org_id='$orgId' AND appoint_status='1'
    )
    ORDER BY appoint_id DESC
") or die(mysqli_error($conn));
$mobiles = [];
while ($row = mysqli_fetch_assoc($mobileQuery)) {
    $mobiles[] = $row;
}

// 4. Get unique patient_ids (appoint_unicode) with latest appoint_id
$patientIdQuery = mysqli_query($conn, "
    SELECT appoint_unicode, appoint_id 
    FROM appointment_online ao
    WHERE appoint_status='1' AND org_id='$orgId' 
    AND appoint_id = (
        SELECT MAX(appoint_id) 
        FROM appointment_online 
        WHERE appoint_unicode = ao.appoint_unicode AND org_id='$orgId' AND appoint_status='1'
    )
    ORDER BY appoint_id DESC
") or die(mysqli_error($conn));
$patientIds = [];
while ($row = mysqli_fetch_assoc($patientIdQuery)) {
    $patientIds[] = $row;
}

$response = [
    "patient_names" => $names,
    "appointment_ids" => $appointIds,
    "mobile_numbers" => $mobiles,
    "patient_ids" => $patientIds
];

echo json_encode($response);
exit;
?>
