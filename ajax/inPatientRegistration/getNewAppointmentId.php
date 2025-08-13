<?php
require_once("../../config/functions.php");

session_start();

$SessionUserId = $_SESSION['security_id'] ?? '';
$SessionRoleId = $_SESSION['role_id'] ?? '';
$SessionOrgId = $_SESSION['org_id'] ?? '';
$orgId = $_POST['orgId'] ?? '';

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

$currentDate = date('ymd');    
$prefix = "I" . $currentDate;     

// Get today's latest appointment_id for this org
$query = "
    SELECT appointment_id 
    FROM inp_patient_registration 
    WHERE org_id = '$orgId' 
      AND appointment_id LIKE '$prefix%' 
    ORDER BY appointment_id DESC 
    LIMIT 1
";

$getMaxPatUnicode = mysqli_query($conn, $query);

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
$maxPatUnicode = $row['appointment_id'] ?? '';

if (empty($maxPatUnicode)) {
    $nextCountVal = 1;
} else {
    // Extract last 4 digits from appointment_id 
    preg_match('/(\d{4})$/', $maxPatUnicode, $matches);
    $nextCountVal = isset($matches[1]) ? ((int)$matches[1] + 1) : 1;
}

// Generate new appointment ID
$patientUnicode = $prefix . str_pad($nextCountVal, 4, '0', STR_PAD_LEFT);

echo json_encode([
    'status' => 'success',
    'appointmentId' => $patientUnicode,
    'appoint_val' => $nextCountVal
]);
?>
