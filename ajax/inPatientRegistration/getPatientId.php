<?php
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];
$orgId = $_POST['orgId'];

if (empty($orgId)) {
    $orgId = $SessionOrgId;
}

if (empty($orgId)) {    
    echo json_encode(['status' => 'error', 'message' => 'Organization ID is missing', 'patientUnicode' => '']);
    exit;
}

$getMaxPatientId = mysqli_query($conn, "SELECT patient_id FROM inp_patient_registration WHERE org_id = '$orgId' ORDER BY patient_id DESC LIMIT 1;");

$getMaxAppointUnicode = mysqli_query($conn, "SELECT appoint_unicode FROM appointment_online WHERE org_id = '$orgId' ORDER BY appoint_unicode DESC LIMIT 1;");

if (!$getMaxPatientId || !$getMaxAppointUnicode) {    
    echo json_encode(['status' => 'error', 'message' => 'Database query failed: ' . mysqli_error($conn), 'patientUnicode' => '']);
    exit;
}

$maxPatientId = mysqli_fetch_assoc($getMaxPatientId)['patient_id'];
$maxAppointUnicode = mysqli_fetch_assoc($getMaxAppointUnicode)['appoint_unicode'];

if (!empty($maxPatientId) && !empty($maxAppointUnicode)) {
    
    $maxPatUnicode = ($maxPatientId > $maxAppointUnicode) ? $maxPatientId : $maxAppointUnicode;
} elseif (!empty($maxPatientId)) {
    $maxPatUnicode = $maxPatientId;
} elseif (!empty($maxAppointUnicode)) {
    $maxPatUnicode = $maxAppointUnicode;
} else {    
    $maxPatUnicode = '0';
}

if ($maxPatUnicode === '0') {
    $nextCountVal = 1;
} else {        
    preg_match('/\d+/', $maxPatUnicode, $matches);
    $nextCountVal = (int)$matches[0] + 1;
}

$patient = "PAT";
$patientUnicode = $patient . str_pad($nextCountVal, 4, '0', STR_PAD_LEFT);

echo json_encode([
    'status' => 'success',
    'patientUnicode' => $patientUnicode,
    'largest_value' => $maxPatUnicode
]);
?>
