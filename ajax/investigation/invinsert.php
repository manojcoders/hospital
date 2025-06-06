<?php
header('Content-Type: application/json');
session_start();
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId  = $_SESSION['org_id'];

// Get POST data, defaults if not set
$patient_id       = $_POST['patient_id'] ?? '';
$application_id   = $_POST['application_id'] ?? '';
$department_name  = $_POST['department_name'] ?? '';
$investigation_id = $_POST['investigation_id'] ?? '';
$charge           = $_POST['charge'] ?? '';
$prescribed_by    = $_POST['prescribed_by'] ?? '';
$remarks          = $_POST['remarks'] ?? '';
$test_name        = $_POST['test_name'] ?? '';
$organizations    = $_POST['organizations'] ?? '';

$datetime = date('Y-m-d H:i:s');

// Sanitize inputs
$patient_id       = mysqli_real_escape_string($conn, $patient_id);
$application_id   = mysqli_real_escape_string($conn, $application_id);
$department_name  = mysqli_real_escape_string($conn, $department_name);
$investigation_id = mysqli_real_escape_string($conn, $investigation_id);
$charge           = mysqli_real_escape_string($conn, $charge);
$prescribed_by    = mysqli_real_escape_string($conn, $prescribed_by);
$remarks          = mysqli_real_escape_string($conn, $remarks);
$test_name        = mysqli_real_escape_string($conn, $test_name);
$organizations    = mysqli_real_escape_string($conn, $organizations);

// Decide org_id to use
$final_org_id = ($SessionUserId == "1") ? $organizations : $SessionOrgId;

// Duplicate check - check if record with same test_name, charge, etc. exists, excluding current id if updating
$duplicateCheckSql = "SELECT * FROM inp_investigations 
                      WHERE test_name = '$test_name' 
                        AND department_name = '$department_name' 
                        AND charge = '$charge' 
                        AND prescribed_by = '$prescribed_by' 
                        AND remarks = '$remarks' 
                        AND org_id = '$final_org_id' 
                        AND modified_by = '$SessionUserId'";

if ($investigation_id != "") {
    $duplicateCheckSql .= " AND investigation_id != '$investigation_id' ";
}

$duplicateCheckQry = mysqli_query($conn, $duplicateCheckSql);

if (!$duplicateCheckQry) {
    echo json_encode(['status' => 'error', 'message' => 'DB Error: ' . mysqli_error($conn)]);
    exit;
}

if (mysqli_num_rows($duplicateCheckQry) > 0) {
    echo json_encode(['status' => 'error', 'message' => 'Duplicate record found.']);
    exit;
}

if ($investigation_id != "") {
    // UPDATE existing record
   $updateSql = "UPDATE inp_investigations SET
                        patient_id = '$patient_id',
                        application_id = '$application_id',
                        department_name = '$department_name',
                        charge = '$charge',
                        remarks = '$remarks',
                        test_name = '$test_name',
                        prescribed_by = '$prescribed_by',
                        org_id = '$final_org_id',
                        modified_by = '$SessionUserId'
                      WHERE investigation_id = '$investigation_id'";

    $updateQry = mysqli_query($conn, $updateSql);

    if ($updateQry) {
        echo json_encode(['status' => 'success', 'message' => 'Record updated successfully.']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Update failed: ' . mysqli_error($conn)]);
    }
} else {
    // INSERT new record
    $insertSql = "INSERT INTO inp_investigations
                  (patient_id, application_id, department_name, charge, prescribed_by, remarks, test_name, org_id, modified_by, created_at)
                  VALUES
                  ('$patient_id', '$application_id', '$department_name', '$charge', '$prescribed_by', '$remarks', '$test_name', '$final_org_id', '$SessionUserId', '$datetime')";

    $insertQry = mysqli_query($conn, $insertSql);

    if ($insertQry) {
        echo json_encode(['status' => 'success', 'message' => 'Record inserted successfully.']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Insert failed: ' . mysqli_error($conn)]);
    }
}
exit;
