<?php
ob_start(); // Start output buffering
require_once("../../config/functions.php");

header('Content-Type: application/json');
$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId  = $_SESSION['org_id'];
$appointment_id = $_GET['appointment_id'] ?? '';
$org_id = $_GET['org_id'] ?? $SessionOrgId;
$response = ['status' => 'fail']; // default

if (!empty($appointment_id)) {
    $query = "SELECT patient_id 
          FROM inp_patient_registration 
          WHERE appointment_id = ? 
            AND org_id = $org_id 
            AND status1 = '1' 
          ORDER BY patient_registration_id DESC 
          LIMIT 1";    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $appointment_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        $response = [
            'status' => 'success',
            'patient_id' => $row['patient_id']
        ];
    }
}

echo json_encode($response);
ob_end_flush(); // Ensure only JSON is sent to output
