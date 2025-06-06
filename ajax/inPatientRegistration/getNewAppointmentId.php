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
    echo json_encode([
        'status' => 'error',
        'message' => 'Organization ID is missing',
        'appointmentId' => '',
        'appoint_val' => ''
    ]);
    exit;
}

$getMaxPatUnicode = mysqli_query($conn, "SELECT appoint_id_val FROM inp_patient_registration WHERE org_id = '$orgId' ORDER BY created_at DESC LIMIT 1;");

if (!$getMaxPatUnicode) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Database query failed: ' . mysqli_error($conn),
        'appointmentId' => '',
        'appoint_val' => ''
    ]);
    exit;
}

$row = mysqli_fetch_assoc($getMaxPatUnicode);
$maxPatUnicode = $row['appoint_id_val'] ?? '';

if (empty($maxPatUnicode)) {
    $nextCountVal = 1;
} else {
    preg_match('/\d+/', $maxPatUnicode, $matches);
    $nextCountVal = (int)$matches[0] + 1;
}

$currentDate = date('Ymd');
$prefix = "I" . $currentDate;
$patientUnicode = $prefix . str_pad($nextCountVal, 4, '0', STR_PAD_LEFT);

echo json_encode([
    'status' => 'success',
    'appointmentId' => $patientUnicode,
    'appoint_val' => $nextCountVal
]);
?>
