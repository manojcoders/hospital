<?php
require_once("../../../config/functions.php");

header('Content-Type: application/json');

// Error handling
ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/doctor_allocation_errors.log');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$response = ['status' => 'error', 'message' => 'Unknown error'];

try {
    // Validate request
    if (empty($_SERVER['HTTP_X_REQUESTED_WITH']) || strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) !== 'xmlhttprequest') {
        throw new Exception("Invalid request");
    }

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception("Only POST requests allowed");
    }

    if (!isset($conn) || !$conn) {
        throw new Exception("Database connection failed");
    }

    if (empty($_SESSION['security_id'])) {
        throw new Exception("Session expired - please login again");
    }

    // Get organization ID from POST or session
    $orgId = $_POST['organizations'] ?? $_SESSION['org_id'] ?? null;
    if (empty($orgId)) {
        throw new Exception("Organization ID is required");
    }

    // Sanitize and validate input
    $input = [
        'doctor_allocation_id' => filter_input(INPUT_POST, 'doctor_allocation_id', FILTER_SANITIZE_NUMBER_INT),
        'appoint_unicode' => filter_input(INPUT_POST, 'appoint_unicode', FILTER_SANITIZE_FULL_SPECIAL_CHARS),
        'appointID' => filter_input(INPUT_POST, 'appointID', FILTER_SANITIZE_FULL_SPECIAL_CHARS),
        'department_name' => filter_input(INPUT_POST, 'department_name', FILTER_SANITIZE_NUMBER_INT),
        'doctor_name' => filter_input(INPUT_POST, 'doctor_name', FILTER_SANITIZE_NUMBER_INT),
        'reviewCalculatedDate' => filter_input(INPUT_POST, 'reviewCalculatedDate', FILTER_SANITIZE_FULL_SPECIAL_CHARS),
        'start_date' => filter_input(INPUT_POST, 'start_date', FILTER_SANITIZE_FULL_SPECIAL_CHARS),
        'end_date' => filter_input(INPUT_POST, 'end_date', FILTER_SANITIZE_FULL_SPECIAL_CHARS),
        'testnotes' => filter_input(INPUT_POST, 'testnotes', FILTER_SANITIZE_FULL_SPECIAL_CHARS),
        'organizations' => $orgId
    ];

    // Validate required fields
    $required = ['appoint_unicode', 'appointID', 'department_name', 'doctor_name', 'start_date', 'end_date'];
    foreach ($required as $field) {
        if (empty($input[$field])) {
            throw new Exception("Missing required field: $field");
        }
    }

    // Validate dates
    $dateFields = ['start_date', 'end_date', 'reviewCalculatedDate'];
    foreach ($dateFields as $field) {
        if (!empty($input[$field])) {
            $date = DateTime::createFromFormat('Y-m-d', $input[$field]);
            if (!$date || $date->format('Y-m-d') !== $input[$field]) {
                throw new Exception("Invalid date format for $field. Expected format: Y-m-d");
            }
        }
    }

    // Check date order
    if (strtotime($input['end_date']) < strtotime($input['start_date'])) {
        throw new Exception("End date must be after start date");
    }

    // Check doctor availability
    $checkQuery = "SELECT COUNT(*) as conflict_count FROM inp_doctor_allocation 
                  WHERE doctor_name = ? 
                  AND ((? BETWEEN start_date AND end_date) 
                  OR (? BETWEEN start_date AND end_date)
                  OR (start_date BETWEEN ? AND ?))
                  AND status1 = 1";

    if ($input['doctor_allocation_id']) {
        $checkQuery .= " AND doctor_allocation_id != ?";
    }

    $checkStmt = $conn->prepare($checkQuery);
    if (!$checkStmt) {
        throw new Exception("Prepare failed: " . $conn->error);
    }

    if ($input['doctor_allocation_id']) {
        $checkStmt->bind_param(
            "issssi",
            $input['doctor_name'],
            $input['start_date'],
            $input['end_date'],
            $input['start_date'],
            $input['end_date'],
            $input['doctor_allocation_id']
        );
    } else {
        $checkStmt->bind_param(
            "issss",
            $input['doctor_name'],
            $input['start_date'],
            $input['end_date'],
            $input['start_date'],
            $input['end_date']
        );
    }

    $checkStmt->execute();
    $result = $checkStmt->get_result();
    $row = $result->fetch_assoc();

    if ($row['conflict_count'] > 0) {
        throw new Exception("Doctor is already allocated during this period");
    }

    // Insert or Update
    $isUpdate = !empty($input['doctor_allocation_id']);
    $assignDate = $input['reviewCalculatedDate'] ?: date('Y-m-d');

    if ($isUpdate) {
        $stmt = $conn->prepare("UPDATE inp_doctor_allocation SET
            org_id = ?, patient_id = ?, application_id = ?, department_name = ?, doctor_name = ?,
            assign_date = ?, start_date = ?, end_date = ?, remarks = ?, updated_by = ?, updated_at = NOW()
            WHERE doctor_allocation_id = ?");

        $stmt->bind_param(
            "ississsssii",
            $input['organizations'],
            $input['appoint_unicode'],
            $input['appointID'],
            $input['department_name'],
            $input['doctor_name'],
            $assignDate,
            $input['start_date'],
            $input['end_date'],
            $input['testnotes'],
            $_SESSION['security_id'],
            $input['doctor_allocation_id']
        );
    } else {
        $stmt = $conn->prepare("INSERT INTO inp_doctor_allocation (
            org_id, patient_id, application_id, department_name, doctor_name,
            assign_date, start_date, end_date, remarks, status1, created_by, updated_by
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, '1', ?, ?)");

        $stmt->bind_param(
            "ississssssi",
            $input['organizations'],
            $input['appoint_unicode'],
            $input['appointID'],
            $input['department_name'],
            $input['doctor_name'],
            $assignDate,
            $input['start_date'],
            $input['end_date'],
            $input['testnotes'],
            $_SESSION['security_id'],
            $_SESSION['security_id']
        );
    }

    if (!$stmt->execute()) {
        throw new Exception("Database error: " . $stmt->error);
    }

    $response = [
        'status' => 'success',
        'message' => $isUpdate ? 'Record updated successfully' : 'Record added successfully',
        'id' => $isUpdate ? $input['doctor_allocation_id'] : $stmt->insert_id
    ];

} catch (Exception $e) {
    error_log("Doctor Allocation Error: " . $e->getMessage() . " in " . $e->getFile() . ":" . $e->getLine());
    $response = [
        'status' => 'error',
        'message' => $e->getMessage(),
        'code' => $e->getCode()
    ];
}

echo json_encode($response);
exit;
?>
