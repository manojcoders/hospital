<?php
require_once("../../config/functions.php");

// Start session only if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Set response type
header('Content-Type: application/json');

// Get session values
$SessionUserId = $_SESSION['security_id'] ?? null;
$SessionRoleId = $_SESSION['role_id'] ?? null;
$SessionOrgId  = $_SESSION['org_id'] ?? null;

// Determine org ID from GET or session
$orgId = isset($_GET['org_id']) && !empty($_GET['org_id']) ? $_GET['org_id'] : $SessionOrgId;

// If orgId is not set, return error
if (!$orgId) {
    echo json_encode(['error' => 'Organization ID not provided']);
    exit();
}

// Fetch patient data
$patients = [];

$query = mysqli_query($conn, "SELECT * FROM inp_patient_registration WHERE appointment_id IS NOT NULL AND org_id='$orgId'");

if ($query) {
    while ($row = mysqli_fetch_assoc($query)) {
        $patients[] = [
            'patient_name'   => $row['full_name'],
            'patient_id'     => $row['patient_id'],
            'appointment_id' => $row['appointment_id']
        ];
    }
} else {
    echo json_encode(['error' => 'Query failed', 'details' => mysqli_error($conn)]);
    exit();
}

// Return data as JSON
echo json_encode($patients);
exit();
