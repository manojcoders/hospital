<?php
// get_app_id.php
// Given patient_id + org_id, return JSON { "appointment_id": "…" }

require_once("../../config/functions.php");

// Turn off display of PHP warnings in production
ini_set('display_errors', '0');
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);

header('Content-Type: application/json; charset=UTF-8');

$pidParam = $_GET['patient_id'] ?? '';
$orgParam = $_GET['org_id']     ?? '';

if (trim($pidParam) === '' || trim($orgParam) === '') {
    http_response_code(400);
    echo json_encode([ 'error' => 'Missing patient_id or org_id' ]);
    exit;
}

$pid     = mysqli_real_escape_string($conn, trim($pidParam));
$orgId   = intval($orgParam);

// Fetch the appointment_id for that patient & org.
$sql = "
  SELECT appointment_id
  FROM inp_patient_registration
  WHERE patient_id = '{$pid}'
    AND org_id      = '{$orgId}'
    AND status1 = '1' 
    AND admission_status = 'Admitted'
  ORDER BY patient_registration_id DESC 
  LIMIT 1
";
$res = mysqli_query($conn, $sql);
if (!$res) {
    http_response_code(500);
    echo json_encode([ 'error' => 'DB error' ]);
    exit;
}
if (mysqli_num_rows($res) === 0) {
    // No matching patient registration
    http_response_code(404);
    echo json_encode([ 'error' => 'Patient record not found' ]);
    exit;
}
$row = mysqli_fetch_assoc($res);
$appId = $row['appointment_id'];
echo json_encode([ 'appointment_id' => $appId ]);
exit;
