<?php
require_once("../../../config/functions.php");

// Get POST data
$doctor_allocation_id = isset($_POST['doctor_allocation_id']) ? (int)$_POST['doctor_allocation_id'] : 0;

// Validate record ID
if ($doctor_allocation_id <= 0) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid record ID']);
    exit;
}

// Prepare update data
$organizations = mysqli_real_escape_string($conn, $_POST['organizations'] ?? '');
$appointID = mysqli_real_escape_string($conn, $_POST['appointID'] ?? '');
$appoint_unicode = mysqli_real_escape_string($conn, $_POST['appoint_unicode'] ?? '');
$department_name = mysqli_real_escape_string($conn, $_POST['department_name'] ?? '');
$doctor_name = mysqli_real_escape_string($conn, $_POST['doctor_name'] ?? '');
$reviewCalculatedDate = mysqli_real_escape_string($conn, $_POST['reviewCalculatedDate'] ?? '');
$start_date = mysqli_real_escape_string($conn, $_POST['start_date'] ?? '');
$end_date = mysqli_real_escape_string($conn, $_POST['end_date'] ?? '');
$testnotes = mysqli_real_escape_string($conn, $_POST['testnotes'] ?? '');

// Update query
$updateQuery = "UPDATE inp_doctor_allocation SET 
    org_id = '$organizations',
    application_id = '$appointID',
    patient_id = '$appoint_unicode',
    department_name = '$department_name',
    doctor_name = '$doctor_name',
    assign_date = '$reviewCalculatedDate',
    start_date = '$start_date',
    end_date = '$end_date',
    remarks = '$testnotes',
    updated_at = NOW()
    WHERE doctor_allocation_id = $doctor_allocation_id";

if (mysqli_query($conn, $updateQuery)) {
    echo json_encode(['status' => 'success', 'message' => 'Record updated successfully']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Failed to update record: ' . mysqli_error($conn)]);
}
?>