<?php
require_once("../../../config/functions.php");

header('Content-Type: application/json');

ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/doctor_allocation_errors.log');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$response = ['status' => 'error', 'message' => 'Unknown error'];

try {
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

    $conn->begin_transaction();

    $orgId = $_POST['organizations'] ?? $_SESSION['org_id'] ?? null;
    if (empty($orgId)) {
        throw new Exception("Organization ID is required");
    }

    $input = [
        'doctor_allocation_id' => intval($_POST['doctor_allocation_id'] ?? 0),
        'appoint_unicode'      => $_POST['appoint_unicode'] ?? '',
        'appointID'            => $_POST['appointID'] ?? '',
        'department_name'      => intval($_POST['department_name'] ?? 0),
        'doctor_name'          => intval($_POST['doctor_name'] ?? 0),
        'reviewCalculatedDate' => $_POST['reviewCalculatedDate'] ?? '',
        'start_date'           => !empty($_POST['start_date']) ? $_POST['start_date'] : null,
        'end_date'             => !empty($_POST['end_date']) ? $_POST['end_date'] : null,
        'testnotes'            => mysqli_real_escape_string($conn, $_POST['testnotes'] ?? ''),
        'organizations'        => intval($orgId)
    ];

    $required = ['appoint_unicode', 'appointID', 'department_name', 'doctor_name'];
    foreach ($required as $field) {
        if (empty($input[$field])) {
            throw new Exception("Missing required field: $field");
        }
    }

    if (strtotime($input['end_date']) < strtotime($input['start_date'])) {
        throw new Exception("End date must be after start date");
    }

    $doctor_name = $input['doctor_name'];
    $start = $input['start_date'];
    $end = $input['end_date'];
    $allocation_id = $input['doctor_allocation_id'];

    $checkQuery = "
        SELECT COUNT(*) as conflict_count 
        FROM inp_doctor_allocation 
        WHERE doctor_name = '$doctor_name'
          AND patient_id = '{$input['appoint_unicode']}'
          AND application_id = '{$input['appointID']}'
          AND status1 = '1'
          AND (
                (DATE('$start') BETWEEN start_date AND end_date) 
             OR (DATE('$end') BETWEEN start_date AND end_date) 
             OR (start_date BETWEEN DATE('$start') AND DATE('$end'))
             OR (end_date BETWEEN DATE('$start') AND DATE('$end'))
          )
    ";
    if ($allocation_id) {
        $checkQuery .= " AND doctor_allocation_id != '$allocation_id'";
    }

    $conflictRes = mysqli_query($conn, $checkQuery);
    $conflictRow = mysqli_fetch_assoc($conflictRes);

    if ($conflictRow['conflict_count'] > 0) {
        throw new Exception("Doctor is already allocated during this period");
    }

    $isUpdate = $allocation_id > 0;
    $assignDate = $input['reviewCalculatedDate'] ?: date('Y-m-d');
    $now = date('Y-m-d H:i:s');
    $securityId = $_SESSION['security_id'];

    $docQuery = mysqli_query($conn, "SELECT doctor_charge, doctor_name FROM doctors WHERE doc_id = '{$input['doctor_name']}'");
    $docData = mysqli_fetch_assoc($docQuery);
    if (!$docData) {
        throw new Exception("Doctor charge not found");
    }

    $doctorCharge = floatval($docData['doctor_charge']);
    $doctorName = $docData['doctor_name'];

    if ($isUpdate) {
        $updateQuery = "
            UPDATE inp_doctor_allocation SET
                org_id = '{$input['organizations']}',
                patient_id = '{$input['appoint_unicode']}',
                application_id = '{$input['appointID']}',
                department_name = '{$input['department_name']}',
                doctor_name = '{$input['doctor_name']}',
                assign_date = '$assignDate',
                start_date = '{$input['start_date']}',
                end_date = '{$input['end_date']}',
                remarks = '{$input['testnotes']}',
                updated_by = '$securityId',
                updated_at = '$now'
            WHERE doctor_allocation_id = '$allocation_id'
        ";
        $result = mysqli_query($conn, $updateQuery);
        if (!$result) throw new Exception("Failed to update allocation");

        $updateChargeQuery = "
            UPDATE inp_charges SET
                total_amount = '$doctorCharge',
                charge_name = '$doctorName',
                modified_by = '$securityId',
                updated_at = '$now'
            WHERE patient_id = '{$input['appoint_unicode']}'
              AND application_id = '{$input['appointID']}'
              AND charge_type = 'Doctor Charge'
        ";
        if (!mysqli_query($conn, $updateChargeQuery)) {
            throw new Exception("Failed to update doctor charge: " . mysqli_error($conn));
        }

    } else {
        $insertQuery = "
            INSERT INTO inp_doctor_allocation (
                org_id, patient_id, application_id, department_name, doctor_name,
                assign_date, start_date, end_date, remarks, status1, created_by
            ) VALUES (
                '{$input['organizations']}', '{$input['appoint_unicode']}', '{$input['appointID']}',
                '{$input['department_name']}', '{$input['doctor_name']}',
                '$assignDate', '{$input['start_date']}', '{$input['end_date']}',
                '{$input['testnotes']}', '1', '$securityId'
            )
        ";
        $result = mysqli_query($conn, $insertQuery);
        if (!$result) throw new Exception("Failed to insert allocation");

        $allocation_id = mysqli_insert_id($conn);
        $createdAt = date('Y-m-d H:i:s');

        $chargeInsert = "
            INSERT INTO inp_charges (
                patient_id, application_id, total_amount, charge_type, charge_name,
                created_by, org_id, created_at
            ) VALUES (
                '{$input['appoint_unicode']}', '{$input['appointID']}', '$doctorCharge',
                'Doctor Charge', '$doctorName',
                '$securityId', '{$input['organizations']}', '$createdAt'
            )
        ";
        if (!mysqli_query($conn, $chargeInsert)) {
            throw new Exception("Failed to insert doctor charge: " . mysqli_error($conn));
        }
    }

    $conn->commit();

    $response = [
        'status' => 'success',
        'message' => $isUpdate ? 'Record updated successfully' : 'Record added successfully',
        'id' => $allocation_id
    ];

} catch (Exception $e) {
    if (isset($conn) && $conn->errno === 0) {
        $conn->rollback();
    }

    error_log("Doctor Allocation Error: " . $e->getMessage() . " in " . $e->getFile() . ":" . $e->getLine());

    $response = [
        'status' => 'error',
        'message' => $e->getMessage(),
        'code' => $e->getCode()
    ];
}

echo json_encode($response);
exit;
