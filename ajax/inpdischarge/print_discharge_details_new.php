<?php
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];

$orgId = $_GET['orgId'] ?? $SessionOrgId;
$patId = $_GET['patId'] ?? '';
$appointId = $_GET['appId'] ?? '';
?>

<style>
    body {
        margin: 0 auto;
        padding: 0;
        background: rgb(204, 204, 204);
    }

    page {
        background: white;
        display: block;
        margin: 0 auto;
        width: 21cm;
        height: auto;
        padding: 1cm;
        page-break-after: auto;
        /* page-break-inside: avoid; */
    }

    @media print {
        body, page {
            margin: 0;
            box-shadow: none;
        }
    }

    .address {
        font-size: 14px;
        position: relative;
        top: -15px;
        left: 185px;
        width: 300px;
    }

    #logo {
        position: relative;
        left: 50px;
    }

    .salary-slip {
        display: flex;
        flex-direction: column;
        /* height: 25.7cm; */
        height: auto;
    }

    .empDetail {
        width: 100%;
        text-align: left;
        border: 0.1rem solid black;
        border-collapse: collapse;
        table-layout: fixed;
        flex-grow: 1;
    }

    .companyName {
        text-align: center;
        font-size: 25px;
        font-weight: bold;
    }

    .table-border-right {
        border-right: 0.1rem solid black;
    }

    .myBackground {
        padding-top: 10px;
        text-align: left;
        border: 0.1rem solid black;
    }

    th, td {
        padding-left: 0.3rem;
        font-size: 15px;
    }

    tr {
        height: 30px;
    }

    h5, h6 {
        margin: 4px 0;
        font-size: 1rem;
    }
</style>

<div id="htmlContent">
<?php
// Fetch organization
$orgQry = mysqli_query($conn, "SELECT * FROM organization WHERE org_id='$SessionOrgId'");
$org = mysqli_fetch_assoc($orgQry);

// Patient details
$patQry = mysqli_query($conn, "
    SELECT * 
    FROM inp_patient_registration
    JOIN inp_room_allocation ON inp_patient_registration.appointment_id = inp_room_allocation.application_id
    JOIN doctors ON inp_patient_registration.doctor_in_charge = doctors.doc_id
    JOIN inp_wards ON inp_room_allocation.ward_name = inp_wards.ward_id
    WHERE inp_patient_registration.patient_id = '$patId' AND inp_patient_registration.status1 = '1'
");
$pat = mysqli_fetch_assoc($patQry);

// Discharge + procedure info
$disQry = mysqli_query($conn, "
    SELECT *,
        doctors.doctor_name as docName,
        inp_patient_procedures.remarks as patProcedure,
        inp_investigations.remarks as instructions
    FROM inp_final_prescription
    JOIN doctors ON inp_final_prescription.doctor_name = doctors.doc_id
    JOIN inp_patient_procedures ON inp_final_prescription.patient_id = inp_patient_procedures.patient_id
    JOIN inp_procedures ON inp_procedures.procedure_id = inp_patient_procedures.procedure_id
    JOIN inp_discharge ON inp_discharge.patient_id = inp_final_prescription.patient_id AND inp_discharge.application_id = inp_final_prescription.application_id
    JOIN inp_investigations ON inp_investigations.patient_id = inp_final_prescription.patient_id
    JOIN tests ON inp_investigations.test_name = tests.test_id
    WHERE inp_final_prescription.patient_id = '$patId' AND inp_final_prescription.application_id = '$appointId' AND inp_discharge.status1 = '1'
    LIMIT 1
");
$dis = mysqli_fetch_assoc($disQry);

// Medicine list
$medQry = mysqli_query($conn, "
    SELECT medicine_details FROM inp_final_prescription 
    WHERE patient_id='$patId' AND application_id='$appointId' AND status1='1'
");
$med = mysqli_fetch_assoc($medQry);
$medList = json_decode($med['medicine_details'], true) ?? [];
$chunks = array_chunk($medList, 13);
$pageIndex = 0;

foreach ($chunks as $chunk) {
    if (empty($chunk)) continue;
    $pageIndex++;
?>
<page size="A4">
    <div class="salary-slip">
        <table class="empDetail">
            <thead>
                <tr>
                    <td><img id="logo" height='90px' src="../../organisation_images/<?= $org['logo']; ?>" alt="logo" /></td>
                    <td colspan='7' class='companyName'>
                        <h3><?= $org['organization_name'] ?></h3>
                        <p class="address"><?= $org['address'] ?></p>
                    </td>
                </tr>

                <?php if ($pageIndex == 1): ?>
<tr style="border-top: 1px solid black">
    <td colspan='2'><h5>NAME</h5></td>
    <td colspan='2' class="table-border-right"><?= $pat['full_name'] ?></td>
    <td colspan='2'><h5>Admission Date</h5></td>
    <td colspan='2'><?= $pat['created_at'] ?></td>
</tr>
<tr>
    <td colspan='2'><h5>Gender/Age</h5></td>
    <td colspan='2' class="table-border-right"><?= $pat['gender'] ?> / <?= $pat['age'] ?></td>
    <td colspan="2"><h5>Discharge Date</h5></td>
    <td colspan='2'><?= $pat['discharge_date'] ?></td>                    
</tr>
<tr>
    <td colspan="2"><h5>Appointment ID</h5></td>
    <td colspan="2" class="table-border-right"><?= $pat['appointment_id'] ?></td>
    <td colspan="2"><h5>Reason for Admission</h5></td>
    <td colspan='2'><?= $pat['reason_for_admission'] ?></td>
</tr>
<tr>
    <td colspan="2"><h5>Patient ID</h5></td>
    <td colspan="2" class="table-border-right"><?= $pat['patient_id'] ?></td>
    <td colspan='2'><h5>Doctor</h5></td>
    <td colspan='2'><?= $pat['doctor_name'] ?></td>
</tr>
<tr>
    <td colspan="2"><h5>Blood Group</h5></td>
    <td colspan="2" class="table-border-right"><?= $pat['blood_group'] ?></td>
    <td colspan="4"></td>
</tr>
<?php endif; ?>

<!-- ✅ Discharge summary shown on all pages -->
<tr class='myBackground'>
    <th colspan="8" style="text-align: center; font-size: 20px; font-weight: bold;">
        Discharge Summary
    </th>
</tr>
<tr>
    <th colspan='3'>Consultant</th>
    <td colspan='2'><?= $dis['docName'] ?></td>
</tr>
<tr>
    <th colspan='3'>Procedure</th>
    <td colspan='2'><?= $dis['patProcedure'] ?></td>
</tr>
<tr>
    <th colspan='3'>Procedure Done</th>
    <td colspan='2'><?= $dis['procedure_name'] ?></td>
</tr>
<tr>
    <th colspan='3'>Course in Hospital</th>
    <td colspan='2'><?= $dis['treatment_summary'] ?></td>
</tr>
<tr>
    <th colspan='3'>Investigation Reports</th>
    <td colspan='2'><?= $dis['test_name'] ?></td>
</tr>
<tr>
    <th colspan='3'>Follow up instructions</th>
    <td colspan='2'><?= $dis['instructions'] ?></td>
</tr>


                <tr style="border-top: 1px solid black">
                    <th colspan="8" style="text-align: center; font-size: 18px; font-weight: bold;">
                        <?= ($pageIndex == 1) ? 'Medicines Details' : 'Medicines Details' ?>
                    </th>
                </tr>
            </thead>
<tbody>
    <?php
    $medCount = count($chunk);
    $rowsPerPage = 13;

    foreach ($chunk as $m): ?>
    <tr>
        <td style="height: 50px" colspan="8">
            <?= "Medicine Name: {$m['medicine_name']} | Type: {$m['type_text']} | Unit: {$m['unit_text']} | Route: {$m['routes']} | Dosage: {$m['dosageText']} | Time: {$m['timeText']} | When: {$m['whenText']} | Duration: {$m['duration_value']} {$m['duration']} | Notes: {$m['notes']}" ?>
        </td>
    </tr>
    <?php endforeach; ?>

    <?php for ($i = $medCount; $i < $rowsPerPage; $i++): ?>
    <tr>
        <td style="height: 50px" colspan="8">&nbsp;</td>
    </tr>
    <?php endfor; ?>
</tbody>


        </table>
    </div>
</page>
<?php } ?>
</div>

<script>
    window.onload = function () {
        window.print();
    };
</script>
