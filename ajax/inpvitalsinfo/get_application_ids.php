<?php
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'] ?? '';
$SessionRoleId = $_SESSION['role_id'] ?? '';
$SessionOrgId  = $_SESSION['org_id'] ?? '';

$patient_id = isset($_GET['patient_id']) ? escape($_GET['patient_id']) : '';
$org_id     = isset($_GET['org_id']) ? escape($_GET['org_id']) : $SessionOrgId;

$response = [];

if (!empty($patient_id)) {
    $query = "
        SELECT appointment_id, admission_status 
        FROM inp_patient_registration 
        WHERE patient_id = '$patient_id' 
          AND status1 = '1' 
          AND admission_status = 'Admitted'
          AND org_id = '$org_id'
        ORDER BY patient_registration_id DESC 
        LIMIT 1
    ";

    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $response = mysqli_fetch_assoc($result);
    }
}

header('Content-Type: application/json');
echo json_encode($response);
