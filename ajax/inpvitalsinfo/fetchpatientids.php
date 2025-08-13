<?php
require_once "../../config/functions.php";

header('Content-Type: application/json');

$SessionUserId = $_SESSION["security_id"];
$SessionRoleId = $_SESSION["role_id"];
$SessionOrgId  = $_SESSION["org_id"];

$orgId = $_POST["orgId"] ?? $SessionOrgId;

$getPatientIds = mysqli_query($conn, "
    SELECT DISTINCT patient_id 
    FROM inp_patient_registration 
    WHERE status1 = '1' AND org_id = '$orgId' AND admission_status = 'Admitted'
    ORDER BY patient_id ASC
") or die(mysqli_error($conn));

$patientIds = [];
while ($patient = mysqli_fetch_object($getPatientIds)) {
    $patientIds[] = [
        "patientId" => $patient->patient_id
    ];
}

echo json_encode($patientIds);
