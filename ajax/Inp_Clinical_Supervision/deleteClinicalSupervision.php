<?php
// ajax/Inp_Clinical_Supervision/deleteClinicalSupervision.php

require_once("../../config/functions.php");
// (functions.php must call session_start() and set up $conn)

$SessionUserId = $_SESSION['security_id'] ?? '';
$SessionRoleId = $_SESSION['role_id']   ?? '';
$SessionOrgId  = $_SESSION['org_id']    ?? '';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['mode'], $_POST['record_id'])) {
    echo '0'; // failure
    exit;
}

$mode     = $_POST['mode'];       // 'Medicines' | 'Investigations' | 'Procedures'
$recordId = intval($_POST['record_id']);

switch ($mode) {
    case 'Medicines':
        $table = 'inp_medication';
        $pk    = 'id';
        break;
    case 'Investigations':
        $table = 'inp_investigations';
        $pk    = 'investigation_id';
        break;
    case 'Procedures':
        $table = 'inp_patient_procedures';
        $pk    = 'patient_procedure_id';
        break;
    default:
        echo '0';
        exit;
}

// Soft‐delete by setting status1 = '0'
$delSql = "
  UPDATE `{$table}`
  SET status1 = '0'
  WHERE `{$pk}` = '{$recordId}'
";
if (mysqli_query($conn, $delSql)) {
    echo '1';
} else {
    echo '0';
}
exit;
