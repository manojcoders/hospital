<?php
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];

$PatientID = $_GET['PatientID'];
$applicationID = $_GET['applicationID'];
$orgId = $_GET['orgId'];

if ($SessionUserId == "1" && $SessionRoleId == "1") {
    $getvitals = mysqli_query($conn, "SELECT * FROM inp_vitals WHERE patient_id='$PatientID' AND application_id='$applicationID' AND status1='1' ORDER BY vitals_id DESC") or die(mysqli_error($conn));
} else {
    if($orgId){
    $getvitals = mysqli_query($conn, "SELECT * FROM inp_vitals WHERE org_id='$orgId' AND patient_id='$PatientID' AND application_id='$applicationID' AND status1='1' ORDER BY vitals_id DESC") or die(mysqli_error($conn));
    }else{
        $getvitals = mysqli_query($conn, "SELECT * FROM inp_vitals WHERE org_id='$SessionOrgId' AND patient_id='$PatientID' AND application_id='$applicationID' AND status1='1' ORDER BY vitals_id DESC") or die(mysqli_error($conn));
    }
}

?>
<table class="table" id="tableExport1">
    <thead class="text-center">
        <tr>
            <th>S.No</th>
            <th>Action</th>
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
                
                <td class="text-center">
                    <a class="has-icon me-3" style="cursor:pointer;" onclick='editVitals(
                        "<?= $resvitals->vitals_id ?>",
                        "<?= $resvitals->org_id ?>",
                        "<?= $resvitals->patient_id ?>",
                        "<?= $resvitals->application_id ?>",
                        "<?= $resvitals->bpSit_systolic ?>",
                        "<?= $resvitals->bpSit_diastolic ?>",
                        "<?= $resvitals->bpStand_systolic ?>",
                        "<?= $resvitals->bpStand_diastolic ?>",
                        "<?= $resvitals->weight ?>",
                        "<?= $resvitals->height ?>",
                        "<?= $resvitals->bmi ?>",
                        "<?= $resvitals->grbs ?>",
                        "<?= $resvitals->heart_rate ?>",
                        "<?= $resvitals->temperature ?>",
                        "<?= $resvitals->respiration_rate ?>",
                        "<?= $resvitals->spo2 ?>",
                        "<?= $resvitals->patient_overview?>",
                        "<?= $resvitals->recorded_by?>",
                        "<?= $resvitals->recorded_at?>"
                    )'>
                        <i class="fa fa-edit fa-lg"></i>
                    </a>
                    <a class="has-icon text-danger" style="cursor:pointer;" onclick="deletevitals('<?= $resvitals->vitals_id ?>')">
                        <i class="fa fa-trash fa-lg"></i>
                    </a>
                </td>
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
