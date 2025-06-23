<?php
require_once("../../config/functions.php");
$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId  = $_SESSION['org_id'];
$patient_id = $_GET['patient_id'] ?? '';
$org_id = $_GET['org_id'] ?? $SessionOrgId;
$response = [];

if (!empty($patient_id)) {
    $query = "SELECT appointment_id, admission_status 
              FROM inp_patient_registration 
              WHERE patient_id = ? 
                AND status1 = '1' 
                AND admission_status = 'Admitted'
                AND org_id = $org_id 
              ORDER BY patient_registration_id DESC 
              LIMIT 1";

    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $patient_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        $response = $row;
    }
}

header('Content-Type: application/json');
echo json_encode($response);
