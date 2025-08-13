<?php
require_once "../../config/functions.php";
$SessionUserId = $_SESSION["security_id"];
$SessionRoleId = $_SESSION["role_id"];
$SessionOrgId = $_SESSION["org_id"];

$orgId = $_POST["orgId"] ?? $SessionOrgId;
$patId = $_POST["patId"] ?? '';

if ($patId == "") {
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
} else {
   $getData = mysqli_query($conn, "
    SELECT 
        ipr.appointment_id,
        ipr.doctor_in_charge,
        doc.doctor_name,
        ira.bed_id,
        ib.floor_id,
        f.floor_name,
        ib.room_no_id,
        r.room_no_name,
        ib.bed_no_id,
        b.bed_no_name,
        bt.bed_type_name,
        iw.ward_name,
        rt.room_type_name
    FROM inp_patient_registration ipr
    LEFT JOIN inp_room_allocation ira ON ipr.patient_id = ira.patient_id
    LEFT JOIN inp_beds ib ON ira.bed_id = ib.bed_id
    LEFT JOIN inp_wards iw ON ib.ward_id = iw.ward_id
    LEFT JOIN inp_floor f ON ib.floor_id = f.floor_id AND f.org_id = '$orgId' AND f.status = '1'
    LEFT JOIN inp_room_no r ON ib.room_no_id = r.room_no_id AND r.org_id = '$orgId' AND r.status = '1'
    LEFT JOIN inp_bed_no b ON ib.bed_no_id = b.bed_no_id AND b.org_id = '$orgId' AND b.status = '1'
    LEFT JOIN inp_bed_type bt ON ib.bed_type_id = bt.bed_type_id AND bt.org_id = '$orgId' AND bt.status = '1'
    LEFT JOIN inp_room_types rt ON ib.room_type_id = rt.room_type_id AND rt.org_id = '$orgId' AND rt.status = '1'
    LEFT JOIN doctors doc ON ipr.doctor_in_charge = doc.doc_id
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
        "bedLabel"  => "{$row->floor_name} / {$row->ward_name} / {$row->room_type_name} / {$row->room_no_name} / {$row->bed_type_name} / {$row->bed_no_name}",
        "doctor"    => $row->doctor_name
    ];
}

echo json_encode($result);

}