<?php
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];

$PatientID = $_GET['PatientID'] ?? '';
$applicationID = $_GET['applicationID'] ?? '';
$startDate = $_GET['startDate'] ?? '';
$endDate = $_GET['endDate'] ?? '';

$orgId = ($SessionUserId == "1" && $SessionRoleId == "1" && isset($_GET['orgId']) && $_GET['orgId'] != '')
            ? $_GET['orgId']
            : $SessionOrgId;

$filter = "v.status1 = '1' AND v.org_id = '$orgId' AND p.org_id = '$orgId'";

if (!empty($PatientID)) {
    $filter .= " AND v.patient_id = '$PatientID'";
}

if (!empty($applicationID)) {
    $filter .= " AND v.application_id = '$applicationID'";
}

if (!empty($startDate) && empty($endDate)) {
    $today = date('Y-m-d');
    $filter .= " AND DATE(v.recorded_at) BETWEEN '$startDate' AND '$today'";
} elseif (!empty($startDate) && !empty($endDate)) {
    $filter .= " AND DATE(v.recorded_at) BETWEEN '$startDate' AND '$endDate'";
}

$getvitals = mysqli_query($conn, "
    SELECT v.*, p.full_name 
    FROM inp_vitals v 
    LEFT JOIN inp_patient_registration p 
        ON v.patient_id = p.patient_id AND v.application_id = p.appointment_id
    WHERE $filter
    ORDER BY v.vitals_id DESC
") or die(mysqli_error($conn));
?>
<div class="card-body" id="showSchemeData">
    <div class="col-12 col-md-12 table-responsive">
        <table class="table" id="tableExport1" style="width:100%;">
            <thead class="text-center">
                <tr>
                    <th>S.No</th>
                    <th>Patient Id</th>
                    <th>Application Id</th>
                    <th>Patient Name</th>
                    <th>BP Sit (Systolic/Diastolic)</th>
                    <th>BP Stand (Systolic/Diastolic)</th>
                    <th>Weight (Kg)</th>
                    <th>Height (cm)</th>
                    <th>BMI</th>
                    <th>GRBS (mg/dL)</th>
                    <th>Heart Rate (bpm)</th>
                    <th>Temperature (°F)</th>
                    <th>Respiration Rate (/min)</th>
                    <th>SpO2 (%)</th>
                    <th>Overview</th>
                    <th>Recorded By</th>
                    <th>Recorded On</th>
                </tr>
            </thead>
            <tbody class="text-center">
                <?php
                $i = 1;
                while ($resvitals = mysqli_fetch_object($getvitals)) {
                ?>
                    <tr>
                        <td><?= $i++; ?></td>
                        <td><?= $resvitals->patient_id; ?></td>
                        <td><?= $resvitals->application_id; ?></td>
                        <td><?= $resvitals->full_name; ?></td>
                        <td><?= $resvitals->bpSit_systolic . '/' . $resvitals->bpSit_diastolic; ?></td>
                        <td><?= $resvitals->bpStand_systolic . '/' . $resvitals->bpStand_diastolic; ?></td>
                        <td><?= $resvitals->weight; ?></td>
                        <td><?= $resvitals->height; ?></td>
                        <td><?= $resvitals->bmi; ?></td>
                        <td><?= $resvitals->grbs; ?></td>
                        <td><?= $resvitals->heart_rate; ?></td>
                        <td><?= $resvitals->temperature; ?></td>
                        <td><?= $resvitals->respiration_rate; ?></td>
                        <td><?= $resvitals->spo2; ?></td>
                        <td><?= $resvitals->patient_overview; ?></td>
                        <td><?= $resvitals->recorded_by; ?></td>
                        <td><?= $resvitals->recorded_at; ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>

    </div>
</div>


