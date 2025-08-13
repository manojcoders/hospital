<?php
// ajax/Inp_Clinical_Supervision/inp_Patient_Details.php
require_once("../../config/functions.php");  

$SessionUserId = $_SESSION['security_id'] ?? '';
$SessionRoleId = $_SESSION['role_id']   ?? '';
$SessionOrgId  = $_SESSION['org_id']    ?? '';

// 1) Validate patient_id
if (!isset($_GET['patient_id']) || $_GET['patient_id'] === '') {
    header('Content-Type: application/json', true, 400);
    echo json_encode(['error' => 'Missing patient_id']);
    exit;
}
$patientId = mysqli_real_escape_string($conn, $_GET['patient_id']);

// 2) Determine which org_id to use
$passedOrgId = isset($_GET['org_id']) && $_GET['org_id'] !== ''
    ? intval($_GET['org_id'])
    : $SessionOrgId;

// If not super-admin, override passedOrgId to session org
if ($SessionRoleId !== '1') {
    $orgToUse = $SessionOrgId;
} else {
    $orgToUse = $passedOrgId;
}

// 3) Fetch the single latest appointment_id
$sql = "
  SELECT appointment_id
  FROM inp_patient_registration
  WHERE patient_id = '{$patientId}'
    AND org_id      = '{$orgToUse}'
    AND status1     = '1'
  ORDER BY appointment_id DESC
  LIMIT 1
";
$res = mysqli_query($conn, $sql) or die(mysqli_error($conn));
$data = mysqli_fetch_assoc($res);

if (!$data) {
    header('Content-Type: application/json', true, 404);
    echo json_encode(['error' => 'No registration found for this patient in that organization']);
    exit;
}

// 4) Return JSON
header('Content-Type: application/json');
echo json_encode([
    'appointment_id' => $data['appointment_id']
]);
  