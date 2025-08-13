<?php
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];

$orgId = $_GET['orgId'] ?? $SessionOrgId;
$patId = $_GET['patId'] ?? '';
$appointId = $_GET['appId'] ?? '';
$invNum = $_GET['invNum'] ?? '';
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

$patientDetails = mysqli_query($conn, "SELECT * FROM inp_patient_registration, doctors 
    WHERE inp_patient_registration.status1='1' 
    AND inp_patient_registration.patient_id='$patId' 
    AND inp_patient_registration.appointment_id = '$appointId' 
    AND inp_patient_registration.doctor_in_charge = doctors.doc_id");

$patientData = mysqli_fetch_assoc($patientDetails);

$getTestReports = mysqli_query($conn, "SELECT *, inp_testreports.normal_range as testRange, tests.test_name as testName 
    FROM inp_testreports, tests 
    WHERE inp_testreports.test_name = tests.test_id 
    AND inp_testreports.investigation_number='$invNum' 
    AND inp_testreports.status1='1'");

$testReports = [];
while ($test = mysqli_fetch_assoc($getTestReports)) {
    $testReports[] = $test;
}

$getRemarks = mysqli_query($conn, "SELECT * FROM inp_investigations WHERE inv_id = '$invNum'");
$invData = mysqli_fetch_assoc($getRemarks);

$rowsPerPage = 20;
$totalRows = count($testReports);
$pages = ceil($totalRows / $rowsPerPage);
$index = 0;

for ($p = 0; $p < $pages; $p++) {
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
                <tr style="border-top: 1px solid black">
                    <td colspan='2'><h5>NAME</h5></td>
                    <td colspan='2' class="table-border-right"><?= $patientData['full_name'] ?></td>
                    <td colspan='2'><h5>Admission Date</h5></td>
                    <td colspan='2'><?= $patientData['created_at'] ?></td>
                </tr>
                <tr>
                    <td colspan='2'><h5>Gender/Age</h5></td>
                    <td colspan='2' class="table-border-right"><?= $patientData['gender'] ?></td>
                    <td colspan="2"><h5>Reason for Admission</h5></td>
                    <td colspan='2'><?= $patientData['reason_for_admission'] ?></td>
                </tr>
                <tr>
                    <td colspan="2"><h5>Appointment ID</h5></td>
                    <td colspan="2" class="table-border-right"><?= $patientData['appointment_id'] ?></td>
                    <td colspan='2'><h5>Doctor</h5></td>
                    <td colspan='2'><?= $patientData['doctor_name'] ?></td>
                </tr>
                <tr>
                    <td colspan="2"><h5>Patient ID</h5></td>
                    <td colspan="2" class="table-border-right"><?= $patientData['patient_id'] ?></td>
                    <td colspan="4"></td>
                </tr>
                <tr class='myBackground'>
                    <th colspan='3'><h5>Test Name</h5></th>
                    <th colspan='2'><h5>Test Date</h5></th>
                    <th colspan='2'><h5>Result</h5></th>
                    <th><h5>Range</h5></th>
                </tr>
            </thead>
            <tbody>
                <?php
                $rowCount = 0;
                for ($i = 0; $i < $rowsPerPage && $index < $totalRows; $i++, $index++, $rowCount++) {
                    $test = $testReports[$index];
                ?>
                <tr>
                    <td colspan='3'><h6><?= $test['testName'] ?></h6></td>
                    <td colspan='2'><?= $test['test_date'] ?></td>
                    <td colspan='2'><h6><?= $test['result'] ?></h6></td>
                    <td><?= $test['testRange'] ?></td>
                </tr>
                <?php } ?>

                <?php for ($e = $rowCount; $e < $rowsPerPage; $e++) { ?>
                <tr>
                    <td colspan='3'>&nbsp;</td>
                    <td colspan='2'>&nbsp;</td>
                    <td colspan='2'>&nbsp;</td>
                    <td>&nbsp;</td>
                </tr>
                <?php } ?>
            </tbody>
            <tfoot>
                <tr class='myBackground'>
                    <th colspan='8' style="height: 100px;">
                        Remarks
                        <p style="font-weight: lighter; margin-top: 5px;">
                            <?= nl2br($invData['remarks']) ?>
                        </p>
                    </th>
                </tr>
                <tr style='height: 90px;'><td colspan='8'></td></tr>
                <tr><td colspan='6'></td><td colspan="2">Signature</td></tr>
                <tr class='myBackground'><td colspan='8'></td></tr>
            </tfoot>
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