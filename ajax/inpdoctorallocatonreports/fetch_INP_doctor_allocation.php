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

$where = "status1 = '1'";

// Org filter
if (!empty($org_id)) {
    $where .= " AND org_id = '$org_id'";
}

// Date filter logic
if (!empty($start_date)) {
    $effective_end_date = !empty($end_date) ? $end_date : date('Y-m-d');
    $where .= " AND DATE(created_at) BETWEEN '$start_date' AND '$effective_end_date'";
}

// Other filters
if (!empty($appoint_register_id)) {
    $where .= " AND application_id = '$appoint_register_id'";
}
if (!empty($appoint_unicode)) {
    $where .= " AND patient_id = '$appoint_unicode'";
}

$query = "SELECT * FROM inp_doctor_allocation WHERE $where ORDER BY doctor_allocation_id DESC";
$getAppointmentData = mysqli_query($conn, $query) or die(mysqli_error($conn));

?>

<table class="table" id="tableExport1" style="width:100%;">
    <thead class="text-center">
        <tr>
            <th>S.No</th>
            <?php if ($SessionUserId == "1") { ?>
                <th>Organization</th>
            <?php } ?>
            <th>Application Id</th>
            <th>Patient ID</th>
            <th>Department Name</th>
            <th>Doctor Name</th>
            <th>Assign Date</th>
            <th>Start Date</th>
            <th>End Date</th>
            <th>Remarks</th>
        </tr>
    </thead>
    <tbody class="text-center">
        <?php
        $i = 1;
        while ($resAppointmentData = mysqli_fetch_object($getAppointmentData)) {
        ?>
            <tr>
                <td><?= $i++; ?></td>
                <?php if ($SessionUserId == "1") { ?>
                    <td><?= getUserNameByOrgId($conn, $resAppointmentData->org_id) ?></td>
                <?php } ?>
                <td><?= $resAppointmentData->application_id ?></td>
                <td><?= $resAppointmentData->patient_id ?></td>

                <?php
                $getDepartmentName = mysqli_query($conn, "SELECT departmentName FROM department WHERE dept_id='$resAppointmentData->department_name'");
                $resAppointment = mysqli_fetch_object($getDepartmentName);
                ?>
                <td><?= $resAppointment->departmentName ?? '' ?></td>

                <?php
                $doctor_ids = explode(',', $resAppointmentData->doctor_name);
                $sanitized_doctor_ids = array_map(function ($id) use ($conn) {
                    return mysqli_real_escape_string($conn, trim($id));
                }, $doctor_ids);
                $ids_str = implode(',', $sanitized_doctor_ids);

                $doctor_names = [];
                if (!empty($ids_str)) {
                    $getDoctorNames = mysqli_query($conn, "SELECT doctor_name FROM doctors WHERE doc_id IN ($ids_str)");
                    while ($resDoctorName = mysqli_fetch_object($getDoctorNames)) {
                        $doctor_names[] = $resDoctorName->doctor_name;
                    }
                }
                ?>
                <td><?= implode(', ', $doctor_names) ?></td>
                <td><?= !empty($resAppointmentData->assign_date) ? explode(' ', $resAppointmentData->assign_date)[0] : '' ?></td>
                <td><?= ($resAppointmentData->start_date == '0000-00-00' || empty($resAppointmentData->start_date)) ? '' : $resAppointmentData->start_date ?></td>
                <td><?= ($resAppointmentData->end_date == '0000-00-00' || empty($resAppointmentData->end_date)) ? '' : $resAppointmentData->end_date ?></td>
                <td><?= $resAppointmentData->remarks ?></td>
            </tr>
        <?php } ?>
    </tbody>
</table>
