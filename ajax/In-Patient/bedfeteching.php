<?php
require_once("../../config/functions.php");

$SessionUserId  = $_SESSION['security_id'];
$SessionRoleId  = $_SESSION['role_id'];
$SessionOrgId   = $_SESSION['org_id'];
$orgId = isset($_GET['org_id']) && !empty($_GET['org_id']) ? $_GET['org_id'] : $SessionOrgId;

$patients = [];

$query = mysqli_query($conn, "
    SELECT DISTINCT patient_id, full_name, appointment_id
    FROM inp_patient_registration
    WHERE appointment_id IS NOT NULL
      AND org_id = '$orgId'
      AND admission_status = 'Admitted'
      AND status1 = '1'
    ORDER BY full_name ASC
");

while ($row = mysqli_fetch_assoc($query)) {
    $patients[] = [
        'patient_name'   => $row['full_name'],
        'patient_id'     => $row['patient_id'],
        'appointment_id' => $row['appointment_id'],
    ];
}

header('Content-Type: application/json');
echo json_encode($patients);
?>
