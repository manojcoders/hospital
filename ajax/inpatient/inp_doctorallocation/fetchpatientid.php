<?php
require_once("../../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId  = $_SESSION['org_id'];
$orgId         = isset($_GET['org_id']) && !empty($_GET['org_id']) ? $_GET['org_id'] : $SessionOrgId;

$patients = [];

$query = mysqli_query($conn, "
    SELECT pr.patient_id, pr.full_name, pr.appointment_id
    FROM inp_patient_registration pr
    INNER JOIN (
        SELECT patient_id, MAX(appointment_id) AS latest_appointment
        FROM inp_patient_registration
        WHERE org_id = '$orgId' AND status1 = '1'
        GROUP BY patient_id
    ) latest ON pr.patient_id = latest.patient_id AND pr.appointment_id = latest.latest_appointment
    WHERE pr.org_id = '$orgId' AND pr.status1 = '1' AND pr.admission_status = 'Admitted'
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
