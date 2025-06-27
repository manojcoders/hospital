<?php
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];

$start_date = $_POST['start_date'] ?? '';
$end_date = $_POST['end_date'] ?? '';
$org_id = $_POST['org_id'] ?? $SessionOrgId;
$appoint_unicode = $_POST['appoint_unicode'] ?? '';
$appoint_register_id = $_POST['appoint_register_id'] ?? '';

// Build dynamic WHERE clause
$where = "status1 = '1'";

// Restrict to organization if not super admin
if ($SessionUserId != "1") {
    $where .= " AND org_id = '$org_id'";
}

// Apply date filter only if start_date is given
if (!empty($start_date)) {
    $effective_end_date = !empty($end_date) ? $end_date : date('Y-m-d');
    $where .= " AND DATE(created_at) BETWEEN '$start_date' AND '$effective_end_date'";
}

// Filter by application and patient ID
if (!empty($appoint_register_id)) {
    $where .= " AND application_id = '$appoint_register_id'";
}
if (!empty($appoint_unicode)) {
    $where .= " AND patient_id = '$appoint_unicode'";
}

// Final Query
$query = "SELECT * FROM inp_doctor_notes WHERE $where ORDER BY doctor_note_id DESC";
$getNotes = mysqli_query($conn, $query) or die(mysqli_error($conn));
?>

<table class="table" id="tableExport1" style="width:100%;">
    <thead class="text-center">
        <tr>
            <th>S.No</th>
            <?php if ($SessionUserId == "1") { ?>
                <th>Organization</th>
            <?php } ?>
            <th>Patient ID</th>
            <th>Application ID</th>
            <th>Date Of Note</th>
            <th>Visit Type</th>
            <th>Doctor Name</th>
            <th>Patient Status</th>
            <th>Clinical Note</th>
        </tr>
    </thead>
    <tbody class="text-center">
        <?php
        $i = 1;
        while ($res = mysqli_fetch_object($getNotes)) {
            // Get Doctor Name
            $procedureDoctorQuery = mysqli_query($conn, "SELECT doctor_name FROM doctors WHERE doc_id='$res->doctor_name' AND status='1'") or die(mysqli_error($conn));
            $doctorData = mysqli_fetch_assoc($procedureDoctorQuery);
            $doctorName = $doctorData['doctor_name'] ?? 'N/A';
        ?>
            <tr>
                <td><?= $i++; ?></td>
                <?php if ($SessionUserId == "1") { ?>
                    <td><?= getUserNameByOrgId($conn, $res->org_id); ?></td>
                <?php } ?>
                <td><?= $res->patient_id ?></td>
                <td><?= $res->application_id ?></td>
                <td><?= $res->date_of_note ?></td>
                <td><?= $res->doctor_type ?></td>
                <td><?= $doctorName ?></td>
                <td><?= $res->patient_status ?></td>
                <td><?= $res->clinical_note ?></td>
            </tr>
        <?php } ?>
    </tbody>
</table>
