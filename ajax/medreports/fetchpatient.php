<?php
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId  = $_SESSION['org_id'];

$orgId = isset($_GET['org_id']) && !empty($_GET['org_id']) ? $_GET['org_id'] : $SessionOrgId;

$query = mysqli_query($conn, "
    SELECT 
        patient_registration_id AS id, 
        patient_id AS name 
    FROM inp_patient_registration 
    WHERE status1 = '1' AND org_id = '$orgId' 
    ORDER BY patient_registration_id DESC
") or die(mysqli_error($conn));

$patients = [];

while ($row = mysqli_fetch_assoc($query)) {
    $patients[] = $row;
}

echo json_encode($patients);
exit;
?>
