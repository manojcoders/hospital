<?php
require_once("../../config/functions.php");

$msg = 0;

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId  = $_SESSION['org_id'];
$datetime      = date('Y-m-d H:i:s');

$patient_id     = $_POST['doc_patient_id'] ?? '';
$application_id = $_POST['application_id'] ?? '';
$bed_id         = $_POST['bed_id'] ?? '';
$doctor_name    = $_POST['doctor_name'] ?? '';
$visit_date     = $_POST['visit_datetime'] ?? '';
$notes          = $_POST['notes'] ?? '';

$org_id = isset($_POST['organizations']) && $_POST['organizations'] !== "" ? $_POST['organizations'] : $SessionOrgId;

if ($SessionUserId == "1" && empty($_POST['organizations'])) {
    echo json_encode(["status" => "ORG_MISSING"]);
    exit;
}

if ($patient_id == "" || $visit_date == "") {
    echo json_encode(["status" => 0]);
    exit;
}

$existingId = $_POST['doctor_log_id'] ?? '';

if ($existingId != "") {
    // Update existing record
    $updateQuery = "UPDATE inp_doctor_visit_logs SET 
        patient_id = '$patient_id',
        application_id = '$application_id',
        bed_id = '$bed_id',
        doctor_name = '$doctor_name',
        visit_date = '$visit_date',
        notes = '$notes',
        modified_by = '$SessionUserId',
        updated_at = '$datetime',
        org_id = '$org_id'
        WHERE id = '$existingId'";

    $result = mysqli_query($conn, $updateQuery) or die(mysqli_error($conn));
    if ($result) {
        $msg = 2;
    }
} else {
    // Insert new record
    $insertQuery = "INSERT INTO inp_doctor_visit_logs (
        patient_id, application_id, bed_id, doctor_name, visit_date, notes, org_id, created_by, modified_by, created_at, updated_at, status1
    ) VALUES (
        '$patient_id', '$application_id', '$bed_id', '$doctor_name', '$visit_date', '$notes', '$org_id', '$SessionUserId', '$SessionUserId', '$datetime', '$datetime', 1
    )";

    $result = mysqli_query($conn, $insertQuery) or die(mysqli_error($conn));
    if ($result) {
        $msg = 1;
    }
}

echo json_encode(["status" => $msg]);
?>