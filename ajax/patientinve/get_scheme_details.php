<?php
require_once "../../config/functions.php";
header('Content-Type: application/json');

session_start();
$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];

$patient_id = $_POST['patient_id'] ?? '';
$appoint_id = $_POST['appoint_id'] ?? '';
$org_id = $_POST['org_id'] ?? $SessionOrgId;

$response = null;

if ($patient_id !== '' && $appoint_id !== '' && $org_id !== '') {
    $sql = mysqli_query($conn, 
        "SELECT scheme_name FROM inp_schemes  
         WHERE patient_id = '$patient_id' 
           AND application_id = '$appoint_id' 
           AND org_id = '$org_id' 
           AND status1 = '1' 
         ORDER BY id"
    ) or die(mysqli_error($conn));

    if ($row = mysqli_fetch_assoc($sql)) {
        $response = $row;
    }
}

echo json_encode($response);
?>
