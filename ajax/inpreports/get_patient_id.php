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
    // Sanitize inputs
    $appointment_id = mysqli_real_escape_string($conn, $appointment_id);
    $org_id = mysqli_real_escape_string($conn, $org_id);

    $query = "SELECT patient_id 
              FROM inp_patient_registration 
              WHERE appointment_id = '$appointment_id' 
                AND org_id = '$org_id' 
                AND status1 = '1' 
              ORDER BY patient_registration_id DESC 
              LIMIT 1";

    $result = mysqli_query($conn, $query);

    if ($result && $row = mysqli_fetch_assoc($result)) {
        $response = [
            'status' => 'success',
            'patient_id' => $row['patient_id']
        ];
    }
}

echo json_encode($response);
ob_end_flush(); // Ensure only JSON is sent to output
