<?php
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];

$PatientID = $_GET['PatientID'];
$applicationID = $_GET['applicationID'];
$orgId = $_GET['orgId'];

if ($SessionUserId == "1" && $SessionRoleId == "1") {
    $getprocedures = mysqli_query($conn, "SELECT * FROM inp_patient_procedures WHERE patient_id='$PatientID' AND application_id='$applicationID' AND status1='1' ORDER BY patient_procedure_id DESC") or die(mysqli_error($conn));
} else {
    $getprocedures = mysqli_query($conn, "SELECT * FROM inp_patient_procedures WHERE org_id='$orgId' AND patient_id='$PatientID' AND application_id='$applicationID' AND status1='1' ORDER BY patient_procedure_id DESC") or die(mysqli_error($conn));
}
?>

<table class="table" id="tableExport1">
    <thead class="text-center">
        <tr>
            <th>S.No</th>
            <th>Action</th>
            <th>Procedure Name</th>
            <th>Procedure Type</th>
            <th>Duration</th>
            <th>Prescribed By</th>
            <th>Performed From</th>
            <th>Performed To</th>
            <th>Remarks</th>
        </tr>
    </thead>
    <tbody class="text-center">
        <?php
        $i = 1;
        while ($resprocedures = mysqli_fetch_object($getprocedures)) {
            $procedure_id = $resprocedures->procedure_id;
            $prescribedby = $resprocedures->prescribed_by;

            // Get procedure details
            $procedureDetails = mysqli_query($conn, "SELECT procedure_name, procedure_type, procedure_duration FROM inp_procedures WHERE procedure_id='$procedure_id' AND status1='1'") or die(mysqli_error($conn));
            $procedureData = mysqli_fetch_assoc($procedureDetails);
            $procedurename = $procedureData['procedure_name'] ?? '';
            $proceduretype = $procedureData['procedure_type'] ?? '';
            $procedureduration = $procedureData['procedure_duration'] ?? '';

            // Get procedure_type_name from procedure_type_id
            $procedureTypeName = '';
            if (!empty($proceduretype)) {
                $typeResult = mysqli_query($conn, "SELECT procedure_type_name FROM inp_procedure_type 
                                                    WHERE procedure_type_id='$proceduretype' 
                                                    AND org_id='$resprocedures->org_id' 
                                                    AND status='1'") or die(mysqli_error($conn));
                $typeRow = mysqli_fetch_assoc($typeResult);
                $procedureTypeName = $typeRow['procedure_type_name'] ?? '';
            }

            // Get doctor name
            $procedureDoctorQuery = mysqli_query($conn, "SELECT doctor_name FROM doctors WHERE doc_id='$prescribedby' AND status='1'") or die(mysqli_error($conn));
            $doctorData = mysqli_fetch_assoc($procedureDoctorQuery);
            $doctorName = $doctorData['doctor_name'] ?? 'N/A';
        ?>
            <tr>
                <td><?= $i++; ?></td>
                <td class="text-center">
                    <a class="has-icon me-3" style="cursor:pointer;" onclick='editProcedures(
                        "<?= $resprocedures->patient_procedure_id ?>",
                        "<?= $resprocedures->org_id ?>",
                        "<?= $resprocedures->patient_id ?>",
                        "<?= $resprocedures->application_id ?>",
                        "<?= $procedure_id ?>",
                        "<?= $proceduretype ?>",
                        "<?= $procedureduration ?>",
                        "<?= $prescribedby ?>",
                        "<?= $resprocedures->remarks ?>")'>
                        <i class="fa fa-edit fa-lg"></i>
                    </a>
                    <a class="has-icon text-danger" style="cursor:pointer;" onclick="deleteProcedures('<?= $resprocedures->patient_procedure_id ?>')">
                        <i class="fa fa-trash fa-lg"></i>
                    </a>
                </td>
                <td><?= htmlspecialchars($procedurename); ?></td>
                <td><?= htmlspecialchars($procedureTypeName); ?></td>
                <td><?= htmlspecialchars($procedureduration); ?></td>
                <td><?= htmlspecialchars($doctorName); ?></td>
                <td><?= htmlspecialchars($resprocedures->performed_from); ?></td>
                <td><?= htmlspecialchars($resprocedures->performed_to); ?></td>
                <td><?= htmlspecialchars($resprocedures->remarks); ?></td>
            </tr>
        <?php } ?>
    </tbody>
</table>
