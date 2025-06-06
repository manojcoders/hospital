<?php
// ajax/Inp_Clinical_Supervision/add_investigation.php

require_once("../../config/functions.php");

// Pull session info (assuming functions.php has started the session already)
$SessionUserId = $_SESSION['security_id'] ?? '';
$SessionOrgId  = $_SESSION['org_id']      ?? '';

$msg = 0;

// 1) Only accept POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    // Code 2 = “Method not allowed”
    echo 2;
    exit;
}

// 2) Pull & sanitize inputs (treat patient_id as a string, not intval)
$patientId         = isset($_POST['patient_id'])
                       ? mysqli_real_escape_string($conn, $_POST['patient_id'])
                       : '';

$applicationId     = isset($_POST['application_id'])
                       ? mysqli_real_escape_string($conn, $_POST['application_id'])
                       : '';

$selectedTests     = $_POST['items'] ?? []; // array of test_name strings
if (!is_array($selectedTests)) {
    $selectedTests = [];
}

$prescribedBy      = isset($_POST['prescribed_by'])
                       ? mysqli_real_escape_string($conn, $_POST['prescribed_by'])
                       : '';

$performedBy       = isset($_POST['performed_by'])
                       ? mysqli_real_escape_string($conn, $_POST['performed_by'])
                       : '';

$investigationStatus = isset($_POST['status'])
                         ? mysqli_real_escape_string($conn, $_POST['status'])
                         : '';

$remarks           = isset($_POST['remarks'])
                       ? mysqli_real_escape_string($conn, $_POST['remarks'])
                       : '';

$orgId             = isset($_POST['org_id'])
                       ? intval($_POST['org_id'])
                       : intval($SessionOrgId);

// 3) Basic validation: require non-empty patient_id instead of “> 0”
if (
    empty($patientId) ||
    empty($applicationId) ||
    empty($selectedTests) ||
    empty($prescribedBy) ||
    empty($performedBy) ||
    empty($investigationStatus)
) {
    // Code 3 = “Missing required fields”
    echo 3;
    exit;
}

// 4) Loop through each selected test and INSERT
$insertedCount = 0;
foreach ($selectedTests as $rawTest) {
    $testName = mysqli_real_escape_string($conn, $rawTest);

    // 4a) Lookup inp_investigation_list to get department_name, charge, created_at, updated_at
    $lookupSql = "
      SELECT
        department_name,
        charge,
        created_at AS list_created_at,
        updated_at AS list_updated_at
      FROM inp_investigations
      WHERE application_id = '{$applicationId}'
        AND test_name       = '{$testName}'
        AND status1         = '1'
      LIMIT 1
    ";
    $lookupRes = mysqli_query($conn, $lookupSql);
    if (!$lookupRes) {
        // Skip this test if lookup fails
        continue;
    }
    $row = mysqli_fetch_assoc($lookupRes);
    if (empty($row['department_name'])) {
        // No matching investigation_list entry → skip
        continue;
    }
    $departmentName  = mysqli_real_escape_string($conn, $row['department_name']);
    $charge          = mysqli_real_escape_string($conn, $row['charge']);
    $listCreatedAt   = $row['list_created_at'];
    $listUpdatedAt   = $row['list_updated_at'];

    // 4b) Insert into inp_investigations
    $insertSql = "
      INSERT INTO inp_investigations (
        patient_id,
        application_id,
        department_name,
        test_name,
        charge,
        prescribed_by,
        performed_by,
        investigation_status,
        remarks,
        status1,
        org_id,
        created_by,
        modified_by,
        created_at,
        updated_at
      ) VALUES (
        '{$patientId}',
        '{$applicationId}',
        '{$departmentName}',
        '{$testName}',
        '{$charge}',
        '{$prescribedBy}',
        '{$performedBy}',
        '{$investigationStatus}',
        '{$remarks}',
        '1',
        '{$orgId}',
        '{$SessionUserId}',
        '{$SessionUserId}',
        '{$listCreatedAt}',
        '{$listUpdatedAt}'
      )
    ";
    if (mysqli_query($conn, $insertSql)) {
        $insertedCount++;
    }
}

// 5) Decide which $msg code to echo
if ($insertedCount > 0) {
    // Code 1 = “At least one row was inserted successfully”
    echo 1;
} else {
    // Code 4 = “No matching investigation_list rows found for selected tests”
    echo 4;
}
exit;
