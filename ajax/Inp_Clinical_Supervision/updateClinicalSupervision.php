<?php

require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'] ?? '';
$SessionRoleId = $_SESSION['role_id']   ?? '';
$SessionOrgId  = $_SESSION['org_id']    ?? '';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo '2';
    exit;
}

if (!isset($_POST['mode'], $_POST['record_name'], $_POST['record_id'])) {
    echo '3';
    exit;
}

$mode          = $_POST['mode'];
$origMode      = $_POST['record_name'];
$recordId      = intval($_POST['record_id']);

$patientId     = $_POST['patient_id']     ?? '';
$appId         = $_POST['application_id'] ?? '';
$orgId         = $_POST['org_id']        ?? '';
$prescribedBy  = $_POST['prescribed_by'] ?? '';
$performedBy   = $_POST['performed_by']  ?? '';
$status        = $_POST['treatsment_status'] ?? '';
$remarks       = escape($_POST['remarks'] ?? '');
$performedOn   = $_POST['performed_on']   ?? '';
$performedFrom = $_POST['performed_from'] ?? '';
$performedTo   = $_POST['performed_to']   ?? '';

// If user changed mode on an existing record, mark old as inactive
if ($origMode !== $mode && $recordId > 0) {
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
    if (!mysqli_query($conn, $delSql)) {
        echo '0';
        exit;
    }
    // force re-insert path                                                                                   
    $recordId = 0;
}

// Existing-record updates
if ($recordId > 0 && $origMode === $mode) {
    if ($mode === 'medicines') {
        $updSql = "
          UPDATE inp_medication
          SET
            performed_on      = '{$performedOn}',
            medication_status = '{$status}',
            performed_by      = '{$performedBy}',
            modified_by       = '{$SessionUserId}',
            observations      = '{$remarks}',
            updated_at        = NOW()
          WHERE id = '{$recordId}'
        ";
        echo (mysqli_query($conn, $updSql) ? '1' : '0');
        exit;
    }

    if ($mode === 'investigations') {
        // sanitize inputs
        $performedByEsc = mysqli_real_escape_string($conn, $performedBy);
        $statusEsc      = mysqli_real_escape_string($conn, $status);
        $remarksEsc     = mysqli_real_escape_string($conn, $remarks);

        $updSql = "
          UPDATE inp_investigations
          SET
            performed_by         = '{$performedByEsc}',
             performaed_on      = '{$performedOn}',
            investigation_status = '{$statusEsc}',
            remarks              = '{$remarksEsc}',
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
            performed_by = '{$performedBy}',
            performed_from = '{$performedFrom}',
            performed_to   = '{$performedTo}',
            observations   = '{$remarks}',
             treatment_status = '{$status}', 
            modified_by    = '{$SessionUserId}',
            updated_at     = NOW()
          WHERE patient_procedure_id = '{$recordId}'
        ";
        echo (mysqli_query($conn, $updSql) ? '1' : '0');
        exit;
    }
}
if (mysqli_query($conn, $updSql)) {
    if (mysqli_affected_rows($conn) > 0) {
        echo '1'; // update successful
    } else {
        echo 'Updated query ran, but no rows changed (values may be same)';
    }
} else {
    echo 'Update failed: ' . mysqli_error($conn);
}
exit;

echo '3';
exit;
