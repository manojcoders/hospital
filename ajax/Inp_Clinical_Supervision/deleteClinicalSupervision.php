<?php

require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'] ?? '';
$SessionRoleId = $_SESSION['role_id'] ?? '';
$SessionOrgId  = $_SESSION['org_id'] ?? '';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['mode']) || empty($_POST['record_id'])) {
    echo '0'; 
    exit;
}

$modeRaw  = strtolower(trim($_POST['mode'])); 
$recordId = intval($_POST['record_id']);

switch ($modeRaw) {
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
        echo '0';
        exit;
}

$delSql = "
    UPDATE `{$table}`
    SET status1 = '0',
        modified_by = '{$SessionUserId}',
        updated_at = NOW()
    WHERE `{$pk}` = {$recordId}
";

if (mysqli_query($conn, $delSql)) {
    echo '1';
} else {
    echo '0';
}
exit;
