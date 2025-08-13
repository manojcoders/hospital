<?php
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];

$start_date = $_POST['start_date'] ?? '';
$end_date = $_POST['end_date'] ?? '';
$orgId = $_POST['org_id'] ?? $SessionOrgId;
$applyFilter = 'true';

$appoint_unicode = $_POST['appoint_unicode'] ?? '';
$appoint_register_id = $_POST['appoint_register_id'] ?? '';

// Initialize WHERE clause
$where = "pp.status1='1'";

// Add org condition for non-admin
if ($SessionUserId != "1" || $SessionRoleId != "1") {
    $where .= " AND pp.org_id = '$orgId'";
}

// Apply filters only when requested
if ($applyFilter === 'true') {
    if (!empty($appoint_unicode)) {
        $where .= " AND pp.patient_id = '$appoint_unicode'";
    }
    if (!empty($appoint_register_id)) {
        $where .= " AND pp.application_id = '$appoint_register_id'";
    }
    if (!empty($start_date)) {
        $effectiveEndDate = !empty($end_date) ? $end_date : date('Y-m-d');
        $where .= " AND DATE(pp.created_at) BETWEEN '$start_date' AND '$effectiveEndDate'";
    }
}

// Final query
$getprocedures = mysqli_query($conn, "
    SELECT pp.*, pr.full_name, pr.appointment_id 
    FROM inp_patient_procedures pp 
    LEFT JOIN inp_patient_registration pr 
        ON pp.patient_id = pr.patient_id 
        AND pp.application_id = pr.appointment_id
    WHERE $where
    ORDER BY pp.patient_procedure_id DESC
") or die(mysqli_error($conn));
?>

<table class="table" id="tableExport1">
    <thead class="text-center">
        <tr>
            <th>S.No</th>
            <th>Patient ID</th>
            <th>Patient Name</th>
            <th>Application ID</th>
            <th>Procedure Name</th>
            <th>Cost</th>
            <th>Procedure Type</th>
            <th>Duration</th>
            <th>Prescribed By</th>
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
            $procedureDetails = mysqli_query($conn, "SELECT procedure_name, procedure_cost, procedure_type, procedure_duration 
                FROM inp_procedures 
                WHERE procedure_id='$procedure_id' AND status1='1'") or die(mysqli_error($conn));
            $procedureData = mysqli_fetch_assoc($procedureDetails);
            $procedurename = $procedureData['procedure_name'] ?? '';
            $proceduretype = $procedureData['procedure_type'] ?? '';
            $procedureduration = $procedureData['procedure_duration'] ?? '';
            $procedurecost = $procedureData['procedure_cost'] ?? '';

            // Get procedure type name
            $procedureTypeName = '';
            if (!empty($proceduretype)) {
                $typeResult = mysqli_query($conn, "
                    SELECT procedure_type_name 
                    FROM inp_procedure_type 
                    WHERE procedure_type_id='$proceduretype' 
                    AND org_id='$resprocedures->org_id' 
                    AND status='1'
                ") or die(mysqli_error($conn));
                $typeRow = mysqli_fetch_assoc($typeResult);
                $procedureTypeName = $typeRow['procedure_type_name'] ?? '';
            }

            // Get doctor name
            $procedureDoctorQuery = mysqli_query($conn, "
                SELECT doctor_name 
                FROM doctors 
                WHERE doc_id='$prescribedby' AND status='1'
            ") or die(mysqli_error($conn));
            $doctorData = mysqli_fetch_assoc($procedureDoctorQuery);
            $doctorName = $doctorData['doctor_name'] ?? 'N/A';
        ?>
            <tr>
                <td><?= $i++; ?></td>
                <td><?= htmlspecialchars($resprocedures->patient_id); ?></td>
                <td><?= htmlspecialchars($resprocedures->full_name ?? 'N/A'); ?></td>
                <td><?= htmlspecialchars($resprocedures->application_id); ?></td>
                <td><?= htmlspecialchars($procedurename); ?></td>
                <td><?= htmlspecialchars($procedurecost); ?></td>
                <td><?= htmlspecialchars($procedureTypeName); ?></td>
                <td><?= htmlspecialchars($procedureduration); ?> Hours</td>
                <td><?= htmlspecialchars($doctorName); ?></td>
                <td><?= htmlspecialchars($resprocedures->remarks); ?></td>
            </tr>
        <?php } ?>
    </tbody>
</table>
