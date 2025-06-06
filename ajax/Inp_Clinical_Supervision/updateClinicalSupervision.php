<?php
// File: ajax/Inp_Clinical_Supervision/updateClinicalSupervision.php

require_once("../../config/functions.php");
// (functions.php must call session_start() and set up $conn)

$SessionUserId = $_SESSION['security_id'] ?? '';
$SessionRoleId = $_SESSION['role_id']   ?? '';
$SessionOrgId  = $_SESSION['org_id']    ?? '';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    // Only POST is allowed
    echo '2'; // invalid method
    exit;
}

// Must receive: mode, original_mode, record_id
if (!isset($_POST['mode'], $_POST['original_mode'], $_POST['record_id'])) {
    echo '3'; // missing parameters
    exit;
}

$mode          = $_POST['mode'];           
$origMode      = $_POST['original_mode'];  
$recordId      = $_POST['record_id'];

$patientId     = $_POST['patient_id']     ?? '';
$appId         = $_POST['application_id'] ?? '';
$orgId         = $_POST['org_id']        ?? '';
$prescribedBy  = $_POST['prescribed_by'] ?? '';
$performedBy   = $_POST['performed_by']  ?? '';
$status        = $_POST['status']        ?? '';
$remarks       = $_POST['remarks']       ?? '';
$items         = isset($_POST['items']) ? $_POST['items'] : [];
$performedOn   = $_POST['performed_on']   ?? '';
$performedFrom = $_POST['performed_from'] ?? '';
$performedTo   = $_POST['performed_to']   ?? '';

// 1) If the mode changed, soft‐delete the old record first
if ($origMode !== $mode && $recordId > 0) {
    echo '99';
    exit;
    switch ($origMode) {
        case 'medicines':
            $table = 'inp_medication';
            $pk    = 'id';
            break;
        case 'investigations':
            $table = 'inp_investigations';
            $pk    = 'investigation_id';
            break;
        case 'procedures':
            $table = 'inp_patient_procedures';
            $pk    = 'patient_procedure_id';
            break;
        default:
            echo '3';
            exit;
    }

    $delSql = "
      UPDATE `{$table}`
      SET status1 = '0'
      WHERE `{$pk}` = '{$recordId}'
    ";
    if (! mysqli_query($conn, $delSql)) {
        echo '0';
        exit;
    }
    // Reset recordId so that we INSERT a new row instead of updating
    $recordId = 0;
}

// 2) If modes match and recordId > 0, perform an UPDATE in the same table
if ($recordId > 0 && $origMode === $mode) {
    if ($mode === 'medicines') {
        $updSql = "
          UPDATE inp_medication
          SET
            performed_on       = '{$performedOn}',
            medication_status  = '{$status}',
            performed_by       = '{$performedBy}',
            modified_by        = '{$SessionUserId}',
            updated_at         = NOW()
          WHERE id = '{$recordId}'
        ";
        echo (mysqli_query($conn, $updSql) ? '1' : '0');
        exit;
    }

    if ($mode === 'investigations') {
        $updSql = "
          UPDATE inp_investigations
          SET
            performed_by         = '{$performedBy}',
            investigation_status = '{$status}',
            remarks              = '{$remarks}',
            modified_by          = '{$SessionUserId}',
            updated_at           = NOW()
          WHERE investigation_id = '{$recordId}'
        ";
        echo (mysqli_query($conn, $updSql) ? '1' : '0');
        exit;
    }

    if ($mode === 'procedures') {
        $updSql = "
          UPDATE inp_patient_procedures
          SET
            performed_by   = '{$performedBy}',
            performed_from = '{$performedFrom}',
            performed_to   = '{$performedTo}',
            remarks        = '{$remarks}',
            modified_by    = '{$SessionUserId}',
            updated_at     = NOW()
          WHERE patient_procedure_id = '{$recordId}'
        ";
        echo (mysqli_query($conn, $updSql) ? '1' : '0');
        exit;
    }
}

// 3) Otherwise (recordId == 0), INSERT a new record
if ($mode === 'medicines') {
    // Look up prescription_list_id from application_id + medicine_name
    $medicineName = mysqli_real_escape_string($conn, $items[0]);
    $prescSql = "
      SELECT prescription_id
      FROM inp_prescription_list
      WHERE application_id = '{$appId}'
        AND medicine_name   = '{$medicineName}'
      LIMIT 1
    ";
    $prescRes = mysqli_query($conn, $prescSql);
    if (! $prescRes || mysqli_num_rows($prescRes) === 0) {
        echo '4'; // no matching prescription entry found
        exit;
    }
    $plRow = mysqli_fetch_assoc($prescRes);
    $prescriptionListId = $plRow['prescription_id'];

    $insSql = "
      INSERT INTO inp_medication
        (prescription_list_id, prescribed_by, performed_by, performed_on,
         medication_status, org_id, created_by, created_at, status1)
      VALUES
        ('{$prescriptionListId}', '{$prescribedBy}', '{$performedBy}', '{$performedOn}',
         '{$status}', '{$orgId}', '{$SessionUserId}', NOW(), '1')
    ";
    echo (mysqli_query($conn, $insSql) ? '1' : '0');
    exit;
}

if ($mode === 'investigations') {
    $testName = mysqli_real_escape_string($conn, $items[0]);
    $insSql = "
      INSERT INTO inp_investigations
        (patient_id, application_id, department_name, test_name, charge,
         prescribed_by, performed_by, investigation_status, remarks,
         org_id, created_by, created_at, status1)
      VALUES
        ('{$patientId}', '{$appId}', '', '{$testName}', '0',
         '{$prescribedBy}', '{$performedBy}', '{$status}', '{$remarks}',
         '{$orgId}', '{$SessionUserId}', NOW(), '1')
    ";
    echo (mysqli_query($conn, $insSql) ? '1' : '0');
    exit;
}

if ($mode === 'procedures') {
    $procedureId = intval($items[0]);
    $insSql = "
      INSERT INTO inp_patient_procedures
        (patient_id, application_id, procedure_id, prescibed_by, performed_by,
         performed_from, performed_to, remarks, org_id, created_by, created_at, status1)
      VALUES
        ('{$patientId}', '{$appId}', '{$procedureId}', '{$prescribedBy}', '{$performedBy}',
         '{$performedFrom}', '{$performedTo}', '{$remarks}', '{$orgId}',
         '{$SessionUserId}', NOW(), '1')
    ";
    echo (mysqli_query($conn, $insSql) ? '1' : '0');
    exit;
}

echo '3'; 
exit;
