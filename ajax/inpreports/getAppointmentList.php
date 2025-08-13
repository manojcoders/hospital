<?php
require_once "../../config/functions.php";

$SessionUserId = $_SESSION["security_id"];
$SessionRoleId = $_SESSION["role_id"];
$SessionOrgId = $_SESSION["org_id"];

$orgId = ($SessionUserId == "1" && $SessionRoleId == "1" && isset($_GET['orgId']))
            ? $_GET['orgId']
            : $SessionOrgId;

$admissionStatus = isset($_GET['admissionStatus']) ? $_GET['admissionStatus'] : '';
$patientId       = isset($_GET['patientId']) ? trim($_GET['patientId']) : '';
$appointmentId   = isset($_GET['appointmentId']) ? trim($_GET['appointmentId']) : '';

$conditions = ["inp_patient_registration.status1 = '1'"];

if ($orgId != '0') {
    $conditions[] = "inp_patient_registration.org_id = '$orgId'";
    $conditions[] = "doctors.org_id = '$orgId'";
}

if (!empty($admissionStatus) && $admissionStatus != '0') {
    $conditions[] = "inp_patient_registration.admission_status = '$admissionStatus'";
}

if (!empty($patientId)) {
    $conditions[] = "inp_patient_registration.patient_id = '$patientId'";
}

if (!empty($appointmentId)) {
    $conditions[] = "inp_patient_registration.appointment_id = '$appointmentId'";
}

$whereClause = implode(" AND ", $conditions);

// Build the query
$getInPatientData = mysqli_query(
    $conn,
    "SELECT inp_patient_registration.*, doctors.doctor_name 
     FROM inp_patient_registration 
     INNER JOIN doctors ON doctors.doc_id = inp_patient_registration.doctor_in_charge 
     WHERE $whereClause 
     ORDER BY inp_patient_registration.created_at DESC"
) or die(mysqli_error($conn));
?>




<div class="card-body" id="showSchemeData">
    <div class="col-12 col-md-12 table-responsive">
        <table class="table" id="tableExport1" style="width:100%;">
            <thead class="text-center">
                <tr id="schemeRow">
                    <th> S.No </th>
                    <?php if ($SessionUserId == "1" && $SessionRoleId == "1") { ?>
                    <th> Organization </th>
                    <?php } ?>
                    <th> Appointment ID </th>
                    <th> Registration ID </th>
                    <th> Patient Name </th> 
                    <th> Gender </th>
                    <th> Age </th>
                    <th> Mobile </th>
                    <th> Date </th>
                    <th> Doctor </th>
                    <th> Aadhar Number </th>
                    <th> Addmission Status </th>
                    
                </tr>
            </thead>
            <tbody>
                <?php

                $i = 1;
                while (
                    $patientData = mysqli_fetch_object(
                        $getInPatientData
                    )
                ) { ?>
                <tr>
                    <td> <?= $i++ ?> </td>

                    <?php if ($SessionUserId == "1" && $SessionRoleId == "1") { ?>
                    <td> <?= getUserNameByOrgId(
                        $conn,
                        $patientData->org_id
                    ) ?> </td>
                    <?php } ?>

                    <td> <?= $patientData->appointment_id ?> </td>
                    <td> <?= $patientData->patient_id ?> </td>
                    <td> <?= $patientData->full_name ?> </td>
                    <td> <?= $patientData->gender ?> </td>
                    <td> <?= $patientData->age ?> </td>
                    <td> <?= $patientData->mobile_number ?> </td>
                    <td> <?= $patientData->admission_date ?> </td>
                    <td> <?= $patientData->doctor_name ?> </td>
                    <td> <?= $patientData->aadhar_number ?> </td>
                    <td> <?= $patientData->admission_status ?> </td>
                    
                </tr>
                <?php }
                ?>
            </tbody>
        </table>

    </div>
</div>