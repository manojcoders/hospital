<?php
require_once("../../config/functions.php");
session_start();
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request']);
    exit;
}

$id = isset($_POST['id']) ? intval($_POST['id']) : 0;
$userId = isset($_SESSION['security_id']) ? intval($_SESSION['security_id']) : 1;

if ($id <= 0) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid ID']);
    exit;
}

// Sanitize inputs just to be safe, although intval already used
$id = mysqli_real_escape_string($conn, $id);
$userId = mysqli_real_escape_string($conn, $userId);

$updateSql = "
    UPDATE inp_medical_services 
    SET status1 = '0', 
        updated_by = '$userId', 
        updated_at = NOW() 
    WHERE medical_service_id = '$id'
";

if (mysqli_query($conn, $updateSql)) {
    echo json_encode(['status' => 'success', 'message' => 'Record deleted (soft) successfully.']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Failed to delete record.']);
}

mysqli_close($conn);
