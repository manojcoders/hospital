<?php
require_once("../../config/functions.php");
header('Content-Type: application/json');

$response = ['status' => 0];

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId  = $_SESSION['org_id'];
$datetime      = date('Y-m-d H:i:s');

$patient_id     = $_POST['doc_patient_id'] ?? '';
$application_id = $_POST['application_id'] ?? '';
$bed_id         = $_POST['doc_bed_id'] ?? '';
$dept_id        = $_POST['dept_id'] ?? '';
$doctor_name    = $_POST['doctor_name'] ?? '';
$visit_date     = $_POST['visit_datetime'] ?? '';
$notes          = escape($_POST['notes'] ?? '');
$fee            = $_POST['fee'] ?? '';
$app_id         = $_POST['app_id'] ?? '';
$existingId     = $_POST['doctor_log_id'] ?? '';
$org_id         = $_POST['organizations'] ?? $SessionOrgId;

if ($SessionUserId == "1" && empty($_POST['organizations'])) {
    echo json_encode(["status" => "ORG_MISSING"]);
    exit;
}

if (empty($patient_id) || empty($visit_date)) {
    echo json_encode(["status" => 0]);
    exit;
}

try {
    $conn->begin_transaction();

    if (!empty($existingId)) {
        // Update existing record
        $updateVisit = "
            UPDATE inp_doctor_visit_logs SET 
                patient_id = '$patient_id',
                application_id = '$application_id',
                bed_id = '$bed_id',
                dept_id = '$dept_id',
                doctor_name = '$doctor_name',
                visit_date = '$visit_date',
                notes = '$notes',
                modified_by = '$SessionUserId',
                updated_at = '$datetime',
                org_id = '$org_id'
            WHERE id = '$existingId'
        ";

        $updateCharge = "
            UPDATE inp_charges SET 
                total_amount = '$fee',
                updated_at = '$datetime',
                modified_by = '$SessionUserId'
            WHERE charge_name = '$existingId'
        ";

        if (!mysqli_query($conn, $updateVisit)) {
            throw new Exception("Failed to update visit log.");
        }

        if (!mysqli_query($conn, $updateCharge)) {
            throw new Exception("Failed to update charge.");
        }

        $response['status'] = 2; // updated
    } else {
        // Insert new record
        $insertVisit = "
            INSERT INTO inp_doctor_visit_logs (
                patient_id, application_id, bed_id, dept_id, doctor_name, visit_date, notes, 
                org_id, created_by, created_at, status1
            ) VALUES (
                '$patient_id', '$application_id', '$bed_id', '$dept_id', '$doctor_name', 
                '$visit_date', '$notes', '$org_id', '$SessionUserId', '$datetime', 1
            )
        ";

        if (!mysqli_query($conn, $insertVisit)) {
            throw new Exception("Failed to insert visit log.");
        }

        $visit_log_id = mysqli_insert_id($conn);

        $insertCharge = "
            INSERT INTO inp_charges (
                patient_id, application_id, charge_name, charge_type, total_amount, 
                created_at, created_by, org_id
            ) VALUES (
                '$patient_id', '$application_id', '$visit_log_id', 'doctor_visit_charge', 
                '$fee', '$datetime', '$SessionUserId', '$org_id'
            )
        ";

        if (!mysqli_query($conn, $insertCharge)) {
            throw new Exception("Failed to insert charge.");
        }

        $response['status'] = 1; // inserted
    }

    $conn->commit();
} catch (Exception $e) {
    $conn->rollback();
    error_log("Doctor Visit Log Error: " . $e->getMessage());
    $response['status'] = 0;
}

echo json_encode($response);
