<?php
require_once("../../config/functions.php");

$msg = 0;

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId  = $_SESSION['org_id'];
$datetime     = date('Y-m-d H:i:s');

$patient_id    = $_POST['patientId'] ?? '';
$application_id= $_POST['applicationId'] ?? '';
$bed_id       = $_POST['bedNumber'] ?? '';
$staff_role   = $_POST['staff_role'] ?? '';
$staff_name   = $_POST['staff_name'] ?? '';
$shift_id     = $_POST['shift'] ?? '';
$visit_date   = $_POST['visit_datetime'] ?? '';
$notes = escape($_POST['notes'] ?? '');


$org_id = isset($_POST['organizations']) && $_POST['organizations'] !== "" ? $_POST['organizations'] : $SessionOrgId;

if ($SessionUserId == "1" && empty($_POST['organizations'])) {
    echo json_encode(["status" => "ORG_MISSING"]);
    exit;
}


if ($patient_id == "" || $staff_role == "" || $staff_name == "" || $shift_id == "" || $visit_date == "") {
    echo json_encode(["status" => 0]);
    exit;
}
$existingId = $_POST['staff_id'] ?? '';
if ($existingId != "") {
    // Update existing record
    $updateQuery = "UPDATE inp_staff_logs SET 
        patient_id = '$patient_id',
        application_id = '$application_id',
        bed_id = '$bed_id',
        staff_role = '$staff_role',
        staff_name = '$staff_name',
        shift_id = '$shift_id',
        visit_date = '$visit_date',
        notes='$notes',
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
    $insertQuery = "INSERT INTO inp_staff_logs (
        patient_id, application_id, bed_id, staff_role, staff_name, shift_id, visit_date,notes, org_id, created_by, modified_by, created_at, updated_at, status1
    ) VALUES (
        '$patient_id', '$application_id', '$bed_id', '$staff_role', '$staff_name', '$shift_id', '$visit_date','$notes', '$org_id', '$SessionUserId', '$SessionUserId', '$datetime', '$datetime', 1
    )";

    $result = mysqli_query($conn, $insertQuery) or die(mysqli_error($conn));
    if ($result) {
        $msg = 1;
    }
}

echo json_encode(["status" => $msg]);
?>