<?php
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId  = $_SESSION['org_id'];

$patient_id = $_GET['patient_id'] ?? '';
$org_id = $_GET['org_id'] ?? $SessionOrgId;
$response = [];

if (!empty($patient_id)) {
    // Sanitize inputs to prevent SQL injection
    $patient_id = mysqli_real_escape_string($conn, $patient_id);
    $org_id = mysqli_real_escape_string($conn, $org_id);

    $query = "
        SELECT appointment_id, admission_status 
        FROM inp_patient_registration 
        WHERE patient_id = '$patient_id' 
          AND status1 = '1' 
          AND org_id = '$org_id' 
        ORDER BY patient_registration_id DESC 
        LIMIT 1
    ";

    $result = mysqli_query($conn, $query);

    if ($result && $row = mysqli_fetch_assoc($result)) {
        $response = $row;
    }
}

header('Content-Type: application/json');
echo json_encode($response);
?>
