<?php
require_once("../../../config/functions.php");
$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];
$orgId = isset($_GET['org_id']) && !empty($_GET['org_id']) ? $_GET['org_id'] : $SessionOrgId;
$patientID = isset($_GET['patient_id']) && !empty($_GET['patient_id']) ? $_GET['patient_id'] : '';

$patients = [];

// $query = mysqli_query($conn, "SELECT * FROM appointment_online GROUP BY appoint_register_id");
$query = mysqli_query($conn, "SELECT * FROM inp_patient_registration WHERE org_id='$orgId' AND patient_id='$patientID' ORDER BY appointment_id DESC");
while ($row = mysqli_fetch_assoc($query)) {
    $patients[] = [
        'name' => $row['full_name'],
        'mobile' => $row['mobile_number'],
        'patient_id' => $row['patient_id'],
        'appointment_id' => $row['appointment_id'],
        'admission_type' => $row['admission_type'],
        'admission_status' => $row['admission_status']
    ];
}

echo json_encode($patients);
?>
