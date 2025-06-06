<?php
// ajax/Inp_Clinical_Supervision/add_patient_procedure.php

require_once("../../config/functions.php"); 
// (Assumes functions.php calls session_start() and sets up $conn.)

// 1) Only accept POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    // 2 = Method not allowed
    echo 2;
    exit;
}

// 2) Pull & sanitize inputs
$patientId       = isset($_POST['patient_id'])
                     ? mysqli_real_escape_string($conn, $_POST['patient_id'])
                     : '';
$applicationId   = isset($_POST['application_id'])
                     ? mysqli_real_escape_string($conn, $_POST['application_id'])
                     : '';
$procedureIds    = $_POST['procedure_ids'] ?? []; // array of ints
if (!is_array($procedureIds)) {
    $procedureIds = [];
}
$prescribedBy    = isset($_POST['prescribed_by'])
                     ? intval($_POST['prescribed_by'])
                     : 0;
$performedBy     = isset($_POST['performed_by'])
                     ? intval($_POST['performed_by'])
                     : 0;
$performedFrom   = isset($_POST['performed_from'])
                     ? mysqli_real_escape_string($conn, $_POST['performed_from'])
                     : '';
$performedTo     = isset($_POST['performed_to'])
                     ? mysqli_real_escape_string($conn, $_POST['performed_to'])
                     : '';
$remarks         = isset($_POST['remarks'])
                     ? mysqli_real_escape_string($conn, $_POST['remarks'])
                     : '';
$orgId           = isset($_POST['org_id'])
                     ? intval($_POST['org_id'])
                     : 0;

// Current user:
$SessionUserId   = $_SESSION['security_id'] ?? '';
$createdBy       = mysqli_real_escape_string($conn, $SessionUserId);
$modifiedBy      = $createdBy;

// 3) Basic validation
if (
    empty($patientId) ||
    empty($applicationId) ||
    empty($procedureIds) ||
    $prescribedBy <= 0 ||
    $performedBy <= 0 ||
    empty($performedFrom) ||
    empty($performedTo) ||
    $orgId <= 0
) {
    // 3 = Missing required fields
    echo 3;
    exit;
}

// 4) Loop through each selected procedure_id and INSERT
$insertedCount = 0;
foreach ($procedureIds as $rawPid) {
    // Reject anything that isn’t all digits (so “foo” or “12abc” get skipped)
    if (!ctype_digit($rawPid)) {
        continue;
    }
    $pid = intval($rawPid);

    $insertSql = "
      INSERT INTO inp_patient_procedures (
        patient_id,
        application_id,
        procedure_id,
        prescibed_by,
        performed_by,
        performed_from,
        performed_to,
        remarks,
        org_id,
        created_by,
        modified_by,
        created_at,
        updated_at,
        status1
      ) VALUES (
        '{$patientId}',
        '{$applicationId}',
        '{$pid}',
        '{$prescribedBy}',
        '{$performedBy}',
        '{$performedFrom}',
        '{$performedTo}',
        '{$remarks}',
        '{$orgId}',
        '{$createdBy}',
        '{$modifiedBy}',
        NOW(),
        NOW(),
        '1'
      )
    ";
    if (mysqli_query($conn, $insertSql)) {
        $insertedCount++;
    }
}


// 5) Decide which $msg code to echo
if ($insertedCount > 0) {
    // 1 = At least one row inserted
    echo 1;
} else {
    // 4 = No rows inserted (e.g. nothing found or error)
    echo 4;
}
exit;
