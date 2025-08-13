<?php
header('Content-Type: application/json');
session_start();
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId  = $_SESSION['org_id'];

$patient_id       = $_POST['patient_id'] ?? '';
$application_id   = $_POST['application_id'] ?? '';
$department_name  = $_POST['department_name'] ?? '';
$investigation_id = $_POST['investigation_id'] ?? '';
$charge           = $_POST['charge'] ?? '';
$prescribed_by    = $_POST['prescribed_by'] ?? '';
$test_ids         = $_POST['test_name'] ?? ''; // ⚠️ test IDs sent as test_name
$organizations    = $_POST['organizations'] ?? '';
$inv_id           = $_POST['inv_id'] ?? '';
$inv_id_val       = $_POST['inv_id_val'] ?? 0;
$remarks          = escape($_POST['remarks'] ?? '');
$datetime         = date('Y-m-d H:i:s');

// Sanitize
$patient_id       = mysqli_real_escape_string($conn, $patient_id);
$application_id   = mysqli_real_escape_string($conn, $application_id);
$department_name  = mysqli_real_escape_string($conn, $department_name);
$investigation_id = mysqli_real_escape_string($conn, $investigation_id);
$prescribed_by    = mysqli_real_escape_string($conn, $prescribed_by);
$remarks          = mysqli_real_escape_string($conn, $remarks);
$organizations    = mysqli_real_escape_string($conn, $organizations);
$inv_id           = mysqli_real_escape_string($conn, $inv_id);
$inv_id_val       = is_numeric($inv_id_val) ? (int)$inv_id_val : 0;

$final_org_id = ($SessionUserId == "1") ? $organizations : $SessionOrgId;

if ($investigation_id != "") {
    // ✅ UPDATE mode — only one test allowed
    $test_id = trim($test_ids);

    $testQuery = mysqli_query($conn, "
        SELECT test_price FROM tests
        WHERE test_id = '$test_id' AND org_id = '$final_org_id' AND status = '1'
        LIMIT 1
    ");

    if (!$testQuery || mysqli_num_rows($testQuery) == 0) {
        echo json_encode(['status' => 'error', 'message' => "Update failed: Invalid Test ID: $test_id"]);
        exit;
    }

    $testRow = mysqli_fetch_assoc($testQuery);
    $individualCharge = $testRow['test_price'];
    $test_id_escaped = mysqli_real_escape_string($conn, $test_id);

    $updateSql = "UPDATE inp_investigations SET
        patient_id = '$patient_id',
        application_id = '$application_id',
        department_name = '$department_name',
        charge = '$individualCharge',
        remarks = '$remarks',
        test_name = '$test_id_escaped',  -- ✅ storing test ID in test_name field
        prescribed_by = '$prescribed_by',
        inv_id = '$inv_id',
        inv_id_val = '$inv_id_val',
        org_id = '$final_org_id',
        modified_by = '$SessionUserId',
        updated_at = '$datetime'
        WHERE investigation_id = '$investigation_id'";

    $updateQry = mysqli_query($conn, $updateSql);

    if ($updateQry) {
        echo json_encode(['status' => 'success', 'message' => 'Record updated successfully.']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Update failed: ' . mysqli_error($conn)]);
    }
    exit;
}

// ✅ INSERT Mode — multiple test IDs possible
$testIdArray = array_map('trim', explode(",", $test_ids));
$insertSuccess = true;
$errorMessage = '';

foreach ($testIdArray as $singleTestId) {
    $escapedTestId = mysqli_real_escape_string($conn, $singleTestId);

    $testQuery = mysqli_query($conn, "
        SELECT test_price FROM tests
        WHERE test_id = '$escapedTestId' AND org_id = '$final_org_id' AND status = '1'
        LIMIT 1
    ");

    if (!$testQuery || mysqli_num_rows($testQuery) == 0) {
        $insertSuccess = false;
        $errorMessage = "Test not found or invalid for ID: $escapedTestId";
        break;
    }

    $testRow = mysqli_fetch_assoc($testQuery);
    $individualCharge = $testRow['test_price'];

    $insertSql = "INSERT INTO inp_investigations
        (patient_id, application_id, inv_id, inv_id_val, department_name,
         test_name, charge, prescribed_by, remarks, org_id, modified_by, created_at)
        VALUES
        ('$patient_id', '$application_id', '$inv_id', '$inv_id_val', '$department_name',
         '$escapedTestId', '$individualCharge', '$prescribed_by', '$remarks',
         '$final_org_id', '$SessionUserId', '$datetime')";

    if (!mysqli_query($conn, $insertSql)) {
        $insertSuccess = false;
        $errorMessage = mysqli_error($conn);
        break;
    }
}

if ($insertSuccess) {
    echo json_encode(['status' => 'success', 'message' => 'All tests inserted with test IDs.']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Insert failed: ' . $errorMessage]);
}
?>