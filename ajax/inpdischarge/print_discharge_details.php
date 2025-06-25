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
        height: 29.7cm;
        padding: 1cm;
        page-break-after: always;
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
        height: 25.7cm;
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
$qry = mysqli_query($conn, "SELECT * FROM organization WHERE org_id='$SessionOrgId'");
$org = mysqli_fetch_assoc($qry);

$registrationQuery = mysqli_query($conn, "
    SELECT * 
    FROM inp_patient_registration 
    WHERE status1 = '1' AND appointment_id = '$appointId'
");
$registrationData = mysqli_fetch_assoc($registrationQuery);

$patient_id = $registrationData['patient_id'] ?? '';

$dischargeQuery = mysqli_query($conn, "
    SELECT * 
    FROM inp_discharge 
    WHERE patient_id = '$patient_id'
");

$dischargeData = mysqli_fetch_assoc($dischargeQuery);

$roomQuery = mysqli_query($conn, "
    SELECT * 
    FROM inp_room_allocation 
    WHERE application_id = '$appointId'
");
$roomData = mysqli_fetch_assoc($roomQuery);

$doctor_id = $registrationData['doctor_in_charge'] ?? '';
$doctorQuery = mysqli_query($conn, "
    SELECT * 
    FROM doctors 
    WHERE doc_id = '$doctor_id'
");
$doctorData = mysqli_fetch_assoc($doctorQuery);

$ward_id = $roomData['ward_name'] ?? '';
$wardQuery = mysqli_query($conn, "
    SELECT * 
    FROM inp_wards 
    WHERE ward_id = '$ward_id'
");
$wardData = mysqli_fetch_assoc($wardQuery);

$patient_id = $registrationData['patient_id'] ?? '';

$procedureQuery = mysqli_query($conn, "
    SELECT 
        ipp.*, 
        ip.procedure_name 
    FROM 
        inp_patient_procedures AS ipp
    JOIN 
        inp_procedures AS ip 
        ON ipp.procedure_id = ip.procedure_id
    WHERE 
        ipp.patient_id = '$patient_id'
");

$procedureData = mysqli_fetch_assoc($procedureQuery);
$procedureRemarks = $procedureData['remarks'] ?? 'N/A';

$patient_id = $registrationData['patient_id'] ?? '';
$investigationQuery = mysqli_query($conn, "
    SELECT 
        ii.*, 
        t.test_name 
    FROM 
        inp_investigations AS ii
    JOIN 
        tests AS t 
        ON ii.test_name = t.test_id
    WHERE 
        ii.patient_id = '$patient_id'
");

$investigationData = mysqli_fetch_assoc($investigationQuery);

$patient_id = $registrationData['patient_id'] ?? '';

$medicineList = [];

$medicineQuery = mysqli_query($conn, "
    SELECT 
        medicine_details
    FROM 
        inp_final_prescription
    WHERE 
        patient_id = '$patient_id'
");

while ($row = mysqli_fetch_assoc($medicineQuery)) {
    $decoded = json_decode($row['medicine_details'], true); 
    if (is_array($decoded)) {
        foreach ($decoded as $medicine) {
            $medicineList[] = $medicine;
        }
    }
}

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
                <tr style="border-top: 2px solid black">
                    <td colspan='2'><h5>Name</h5></td>
                    <td colspan='2' class="table-border-right"><?= $registrationData['full_name'] ?></td>
                    <td colspan='2'><h5>Admission Date</h5></td>
                    <td colspan='2'><?= $registrationData['admission_date'] ?></td>
                </tr>
                <tr>
                    <td colspan='2'><h5>Gender/Age</h5></td>
                    <td colspan='2' class="table-border-right"><?= $registrationData['gender'] ?> / <?= $registrationData['age'] ?></td>
                    <td colspan="2"><h5>Discharge Date</h5></td>
                    <td colspan='2'><?=$dischargeData['discharge_date'] ?></td>                    
                </tr>
                <tr>
                    <td colspan="2"><h5>Appointment ID</h5></td>
                    <td colspan="2" class="table-border-right"><?= $registrationData['appointment_id'] ?></td>
                    <td colspan="2"><h5>Reason for Admission</h5></td>
                    <td colspan='2'><?= $registrationData['reason_for_admission'] ?></td>
                </tr>
                <tr>
                    <td colspan="2"><h5>Patient ID</h5></td>
                    <td colspan="2" class="table-border-right"><?= $registrationData['patient_id'] ?></td>
                    
                    <td colspan='2'><h5>Doctor</h5></td>
                    <td colspan='2'><?= $doctorData['doctor_name'] ?></td>
                </tr>
                <tr>
                    <td colspan="2"><h5>Blood Group</h5></td>
                    <td colspan="2" class="table-border-right"><?= $registrationData['blood_group'] ?></td>
                    <td colspan="4"></td>
                </tr>
                <!-- <tr style="border-top: 2px solid black">
             
                </tr> -->
            </thead>
           <tbody>
    <tr>
        <td><strong>Consultant :</strong></td>
        <td><?= $doctorData['doctor_name'] ?></td>
    </tr>
    <tr>
        <td><strong>Procedure :</strong></td>
        <td><?= $procedureRemarks ?></td>
    </tr>
    <tr>
        <td><strong>Procedure Done :</strong></td>
        <td><?= $procedureData['procedure_name'] ?? 'N/A' ?></td>
    </tr>
    <tr>
        <td><strong>Course in Hospital :</strong></td>
        <td><?= $dischargeData['treatment_summary'] ?? 'N/A' ?></td>
    </tr>
    <tr>
        <td><strong>Investigation Reports :</strong></td>
        <td><?= $investigationData['test_name'] ?? 'N/A' ?></td>
    </tr>
    <tr>
        <td colspan='2'><strong>Follow Up Instructions :</strong></td>
        <td><?= $investigationData['remarks'] ?? 'N/A' ?></td>
    </tr>
    <tr>
        <td><strong>Medicine :</strong></td>
        <td colspan='8'>
            <?php if (!empty($medicineList)): ?>
                <ul class="medicine-list" style="margin: 0; padding-left: 20px;">
                    <?php foreach ($medicineList as $medicine): ?>
                        <?php for($i=0 ; $i<50 ; $i++){
                             ?><li>
                            <?= $i.htmlspecialchars($medicine['type_text']) ?> --(<?= htmlspecialchars($medicine['medicine_name']) ?>)-- <?= htmlspecialchars($medicine['unit_text']) ?>-- <?= htmlspecialchars($medicine['timeText']) ?>--(<?= htmlspecialchars($medicine['whenText']) ?>)--<?= htmlspecialchars($medicine['duration_value']) ?> <?= htmlspecialchars($medicine['duration']) ?>
                        </li><?php
                        } ?>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                No medicines found.
            <?php endif; ?>
        </td>
    </tr>

</tbody>

        </table>
    </div>
</page>
</div>

<script>
    window.onload = function () {
        window.print();
    };
</script>
