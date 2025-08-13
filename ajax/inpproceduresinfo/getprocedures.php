<?php
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];

$PatientID = $_GET['PatientID'] ?? '';
$applicationID = $_GET['applicationID'] ?? '';
$orgId = $_GET['orgId'] ?? '';
$applyFilter = $_GET['applyFilter'] ?? ''; // New parameter to control filtering

// Only filter when explicitly requested (applyFilter=true) AND both PatientID and applicationID are provided
if ($applyFilter === 'true' && !empty($PatientID) && !empty($applicationID)) {
    // Filtered query (when explicit filter is applied)
    if ($SessionUserId == "1" && $SessionRoleId == "1") {
        $getprocedures = mysqli_query($conn, "
            SELECT pp.*, pr.full_name, pr.appointment_id 
            FROM inp_patient_procedures pp 
            INNER JOIN inp_patient_registration pr 
                ON pp.patient_id = pr.patient_id 
                AND pp.application_id = pr.appointment_id
            WHERE pp.patient_id = '$PatientID' 
              AND pp.application_id = '$applicationID' 
              AND pp.status1 = '1' 
              AND pr.admission_status = 'Admitted'
            ORDER BY pp.patient_procedure_id DESC
        ") or die(mysqli_error($conn));
    } else {
        $getprocedures = mysqli_query($conn, "
            SELECT pp.*, pr.full_name, pr.appointment_id 
            FROM inp_patient_procedures pp 
            INNER JOIN inp_patient_registration pr 
                ON pp.patient_id = pr.patient_id 
                AND pp.application_id = pr.appointment_id
            WHERE pp.org_id = '$orgId' 
              AND pp.patient_id = '$PatientID' 
              AND pp.application_id = '$applicationID' 
              AND pp.status1 = '1' 
              AND pr.admission_status = 'Admitted'
            ORDER BY pp.patient_procedure_id DESC
        ") or die(mysqli_error($conn));
    }
} else {
    // Default: Load ALL procedures (no filtering based on input field selections)
    if ($SessionUserId == "1" && $SessionRoleId == "1") {
        $getprocedures = mysqli_query($conn, "
            SELECT pp.*, pr.full_name, pr.appointment_id 
            FROM inp_patient_procedures pp 
            INNER JOIN inp_patient_registration pr 
                ON pp.patient_id = pr.patient_id 
                AND pp.application_id = pr.appointment_id
            WHERE pp.status1 = '1' 
              AND pr.admission_status = 'Admitted'
            ORDER BY pp.patient_procedure_id DESC
        ") or die(mysqli_error($conn));
    } else {
        $getprocedures = mysqli_query($conn, "
            SELECT pp.*, pr.full_name, pr.appointment_id 
            FROM inp_patient_procedures pp 
            INNER JOIN inp_patient_registration pr 
                ON pp.patient_id = pr.patient_id 
                AND pp.application_id = pr.appointment_id
            WHERE pp.org_id = '$SessionOrgId' 
              AND pp.status1 = '1' 
              AND pr.admission_status = 'Admitted'
            ORDER BY pp.patient_procedure_id DESC
        ") or die(mysqli_error($conn));
    }
}
?>

<table class="table" id="tableExport1">
    <thead class="text-center">
        <tr>
            <th>S.No</th>
            <th>Action</th>
            <th>Patient ID</th>
            <th>Patient Name</th>
            <th>Application ID</th>
            <th>Procedure Name</th>
            <th>Cost</th>
            <th>Procedure Type</th>
            <th>Duration</th>
            <th>Prescribed By</th>
            <!-- <th>Performed From</th>
            <th>Performed To</th> -->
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
            $procedureDetails = mysqli_query($conn, "SELECT procedure_name,procedure_cost, procedure_type, procedure_duration FROM inp_procedures WHERE procedure_id='$procedure_id' AND status1='1'") or die(mysqli_error($conn));
            $procedureData = mysqli_fetch_assoc($procedureDetails);
            $procedurename = $procedureData['procedure_name'] ?? '';
            $proceduretype = $procedureData['procedure_type'] ?? '';
            $procedureduration = $procedureData['procedure_duration'] ?? '';
            $procedurecost = $procedureData['procedure_cost'] ?? '';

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
                <td><?= htmlspecialchars($resprocedures->patient_id); ?></td>
                <td><?= htmlspecialchars($resprocedures->full_name ?? 'N/A'); ?></td>
                <td><?= htmlspecialchars($resprocedures->application_id); ?></td>
                <td><?= htmlspecialchars($procedurename); ?></td>
                <td><?= htmlspecialchars($procedurecost); ?></td>
                <td><?= htmlspecialchars($procedureTypeName); ?></td>
                <td><?= htmlspecialchars($procedureduration); ?> Hours</td>
                <td><?= htmlspecialchars($doctorName); ?></td>
                <!-- <td><?= htmlspecialchars($resprocedures->performed_from); ?></td> -->
                <!-- <td><?= htmlspecialchars($resprocedures->performed_to); ?></td> -->
                <td><?= htmlspecialchars($resprocedures->remarks); ?></td>
            </tr>
        <?php } ?>
    </tbody>
</table>