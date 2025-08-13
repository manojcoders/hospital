<?php
require_once "../../config/functions.php";

$SessionUserId = $_SESSION["security_id"];
$SessionRoleId = $_SESSION["role_id"];
$SessionOrgId = $_SESSION["org_id"];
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
                    <th> Action </th>
                    <th> Appointment ID </th>
                    <th> Registration ID </th>
                    <th> Patient Name </th> 
                    <th> Gender </th>
                    <th> Age </th>
                    <th> Mobile </th>
                    <th> Date </th>
                    <th> Doctor </th>
                    <th> Aadhar Number </th>
                    
                </tr>
            </thead>
            <tbody>
                <?php
                // $addorgid = " AND org_id='$SessionOrgId'";

                // if ($SessionUserId == "1") {
                //     $addorgid = "";
                // }

                $getInPatientData = mysqli_query(
                    $conn,
                    "SELECT inp_patient_registration.*, doctors.doctor_name 
                    FROM inp_patient_registration 
                    INNER JOIN doctors ON doctors.doc_id = inp_patient_registration.doctor_in_charge 
                    WHERE inp_patient_registration.status1 = '1' AND inp_patient_registration.admission_status = 'Admitted' 
                    ORDER BY inp_patient_registration.created_at DESC"
                ) or die(mysqli_error($conn));


                $i = 1;
                while (
                    $patientData = mysqli_fetch_object(
                        $getInPatientData
                    )
                ) { ?>
                <tr>
                    <td> <?= $i++ ?> </td>

                    <?php if ($SessionUserId == "1") { ?>
                    <td> <?= getUserNameByOrgId(
                        $conn,
                        $patientData->org_id
                    ) ?> </td>
                    <?php } ?>

                    <td class="text-center">
                        <a class="has-icon me-3" style="cursor:pointer;"
                            onclick='editPatientData(`<?= $patientData->patient_registration_id ?>`, `<?= $patientData->org_id ?>`, `<?= $patientData->patient_id ?>`, `<?= $patientData->appointment_id ?>`, `<?= $patientData->full_name ?>`,`<?= $patientData->mobile_number ?>`, `<?= $patientData->age ?>`, `<?= $patientData->gender ?>`, `<?= $patientData->aadhar_number ?>`, `<?= $patientData->occupation ?>`, `<?= $patientData->marital_status ?>`, `<?= $patientData->nationality ?>`, `<?= $patientData->email ?>`, `<?= $patientData->blood_group ?>`, `<?= $patientData->address ?>`, `<?= $patientData->allergies ?>`, `<?= $patientData->medical_history ?>`, `<?= $patientData->registered_on ?>`,  `<?= $patientData->referred_by ?>`, `<?= $patientData->emergency_contact ?>`, `<?= $patientData->emergency_contact_name ?>`, `<?= $patientData->emergency_contact_relation ?>`, `<?= $patientData->consent_status ?>`, `<?= $patientData->insurance_scheme_type ?>`, `<?= $patientData->admission_date ?>`, `<?= $patientData->package_id ?>`, `<?= $patientData->department ?>`, `<?= $patientData->doctor_in_charge ?>`, `<?= $patientData->reason_for_admission ?>`)'>
                            <i class="fa fa-edit fa-lg"></i>
                        </a>
                        <a class="has-icon text-danger" style="cursor:pointer;"
                            onclick="deletePatientData(`<?= $patientData->patient_registration_id ?>`)">
                            <i class="fa fa-trash fa-lg"></i>
                        </a>
                    </td>

                    <td> <?= $patientData->appointment_id ?> </td>
                    <td> <?= $patientData->patient_id ?> </td>
                    <td> <?= $patientData->full_name ?> </td>
                    <td> <?= $patientData->gender ?> </td>
                    <td> <?= $patientData->age ?> </td>
                    <td> <?= $patientData->mobile_number ?> </td>
                    <td> <?= $patientData->admission_date ?> </td>
                    <td> <?= $patientData->doctor_name ?> </td>
                    <td> <?= $patientData->aadhar_number ?> </td>
                    
                </tr>
                <?php }
                ?>
            </tbody>
        </table>

    </div>
</div>