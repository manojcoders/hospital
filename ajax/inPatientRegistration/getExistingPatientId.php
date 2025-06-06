<?php
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];

$orgId = isset($_POST['orgId']) ? $_POST['orgId'] : $SessionOrgId;
$name = isset($_POST['name']) ? $_POST['name'] : '';
$mobile = isset($_POST['mobile']) ? $_POST['mobile'] : '';

if (empty($orgId)) {    
    echo json_encode(['status' => 'error', 'message' => 'Organization ID is missing', 'patientId' => '']);
    exit;
}

$getPatient = mysqli_query($conn, "SELECT patient_id FROM inp_patient_registration WHERE full_name = '$name' AND mobile_number = '$mobile'");
if (!$getPatient) {
    echo json_encode(['status' => 'error', 'message' => 'DB error: ' . mysqli_error(), 'patientId' => '']);
    exit;
}

if (mysqli_num_rows($getPatient) > 0) {
    $row = mysqli_fetch_assoc($getPatient);
    echo json_encode([
        'status' => 'success',
        'message' => 'Patient found in registration',
        'patientId' => $row['patient_id']
    ]);
    exit;
}

$getAppointment = mysqli_query($conn, "SELECT appoint_unicode FROM appointment_online WHERE patient_name = '$name' AND mobile_number = '$mobile'");
if (!$getAppointment) {
    echo json_encode(['status' => 'error', 'message' => 'DB error: ' . mysqli_error(), 'patientId' => '']);
    exit;
}

if (mysqli_num_rows($getAppointment) > 0) {
    $row = mysqli_fetch_assoc($getAppointment);
    echo json_encode([
        'status' => 'success',
        'message' => 'Patient found in appointment',
        'patientId' => $row['appoint_unicode']
    ]);
    exit;
}

echo json_encode([
    'status' => 'not_found',
    'message' => 'No matching patient found in either table',
    'patientId' => ''
]);
?>
