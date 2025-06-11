<?php
require_once "../../config/functions.php";
$SessionUserId = $_SESSION["security_id"];
$SessionRoleId = $_SESSION["role_id"];
$SessionOrgId = $_SESSION["org_id"];

$orgId = $_POST["orgId"];
$patId = $_POST["patId"];

if (empty($orgId)) {
    $orgId = $SessionOrgId;
}

if ($patId == "") {    
    $getPatientIds = mysqli_query($conn, "SELECT DISTINCT patient_id FROM inp_patient_registration WHERE status1 = '1' AND org_id='$orgId' ORDER BY patient_id ASC") or die(mysqli_error($conn));

    $patientIds = [];
    while ($patientId = mysqli_fetch_object($getPatientIds)) {
        $patientIds[] = [
            "patientId" => $patientId->patient_id,
        ];
    }

    echo json_encode($patientIds);
} else {
    //  $getApplicationId = mysqli_query($conn, "SELECT appointment_id FROM inp_patient_registration WHERE patient_id = '$patId' AND org_id = '$orgId' AND status1 = '1' ORDER BY appointment_id DESC LIMIT 1") or die(mysqli_error($conn));
    $getApplicationId = mysqli_query($conn, "SELECT * FROM inp_patient_registration, inp_room_allocation, inp_beds WHERE inp_patient_registration.patient_id = inp_room_allocation.patient_id AND inp_patient_registration.org_id = '1' AND inp_room_allocation.bed_id = inp_beds.bed_id AND inp_patient_registration.status1 = '$orgId' ORDER BY inp_patient_registration.appointment_id DESC LIMIT 1;") or die(mysqli_error($conn));

    $applicationIds = [];
    if ($row = mysqli_fetch_object($getApplicationId)) {
        $applicationIds[] = [
            "appId" => $row->appointment_id,
            "bedId" => $row->bed_id,    
            "bedLabel" => 'Floor - '. $row->floor_number .'/'. $row->ward_name .'/'. $row->room_number .'/'. $row->bed_number,
        ];
    }

    echo json_encode($applicationIds);
}
?>
