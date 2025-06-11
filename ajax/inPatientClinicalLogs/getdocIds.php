<?php
require_once "../../config/functions.php";
$SessionUserId = $_SESSION["security_id"];
$SessionRoleId = $_SESSION["role_id"];
$SessionOrgId = $_SESSION["org_id"];

$orgId = $_POST["orgId"] ?? '';
$patId = $_POST["patId"] ?? '';

if (empty($orgId)) {
    $orgId = $SessionOrgId;
}

if ($patId == "") {
    $getPatientIds = mysqli_query($conn, "
        SELECT DISTINCT patient_id 
        FROM inp_patient_registration 
        WHERE status1 = '1' AND org_id = '$orgId'
        ORDER BY patient_id ASC
    ") or die(mysqli_error($conn));

    $patientIds = [];
    while ($patient = mysqli_fetch_object($getPatientIds)) {
        $patientIds[] = [
            "patientId" => $patient->patient_id
        ];
    }

    echo json_encode($patientIds);
} else {
    $getData = mysqli_query($conn, "
        SELECT 
            ipr.appointment_id,
            ipr.doctor_in_charge,
            doc.doctor_name,
            ira.bed_id,
            ib.floor_number,
            ib.room_number,
            ib.bed_number,
            iw.ward_name
        FROM inp_patient_registration ipr
        JOIN inp_room_allocation ira ON ipr.patient_id = ira.patient_id
        JOIN inp_beds ib ON ira.bed_id = ib.bed_id
        JOIN inp_wards iw ON ib.ward_id = iw.ward_id
        JOIN doctors doc ON ipr.doctor_in_charge = doc.doc_id
        WHERE ipr.org_id = '$orgId' 
        AND ipr.patient_id = '$patId' 
        AND ipr.status1 = '1'
        ORDER BY ipr.appointment_id DESC
        LIMIT 1
    ") or die(mysqli_error($conn));

    $result = [];
    if ($row = mysqli_fetch_object($getData)) {
        $result[] = [
            "appId"     => $row->appointment_id,
            "bedId"     => $row->bed_id,
            "bedLabel"  => "Floor - {$row->floor_number}/{$row->ward_name}/{$row->room_number}/{$row->bed_number}",
            "doctorName"=> $row->doctor_name
        ];
    }

    echo json_encode($result);
}