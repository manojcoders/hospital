<?php
require_once("../../config/functions.php");
session_start();
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request']);
    exit;
}

$id = isset($_POST['id']) ? intval($_POST['id']) : 0;
$userId = isset($_SESSION['security_id']) ? $_SESSION['security_id'] : 1;

if ($id <= 0) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid ID']);
    exit;
}

$updateSql = "UPDATE inp_medical_services SET status1 = '0', updated_by = ?, updated_at = NOW() WHERE medical_service_id = ?";
$stmt = $conn->prepare($updateSql);
$stmt->bind_param("ii", $userId, $id);

if ($stmt->execute()) {
    echo json_encode(['status' => 'success', 'message' => 'Record deleted (soft) successfully.']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Failed to delete record.']);
}

$stmt->close();
$conn->close();
