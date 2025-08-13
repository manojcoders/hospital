<?php
require_once("../../config/functions.php");
$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];

$deptId = $_POST['deptId'];



$getDoctors = mysqli_query($conn, "SELECT * FROM doctors WHERE doctor_type = 'In' AND departments='$deptId'") or die(mysqli_error($conn));

$doctors = [];
while ($doctor = mysqli_fetch_object($getDoctors)) {
    $doctors[] = [
        'docId' => $doctor->doc_id,
        'doctorName' => $doctor->doctor_name,
        'doctor_charge' => $doctor->doctor_charge
    ];
}

echo json_encode($doctors);
?>