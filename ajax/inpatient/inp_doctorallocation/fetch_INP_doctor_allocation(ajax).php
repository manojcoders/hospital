<?php
require_once("../../../config/functions.php");
$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];
$CurrentDate = date('Y-m-d');
?>

<table class="table" id="tableExport1" style="width:100%;">
    <thead class="text-center">
        <tr>
            <th> S.No </th>
            <?php
                if($SessionUserId=="1"){
            ?>
            <th> Organization </th>
            <?php
                }
            ?>
            <th> Action </th>
            <th> Application Id </th>
            <th> Patient ID</th>
            <th> Department Name</th>
            <th> Doctor Name </th>
            <th>Assign Date </th>
            <th> Start Date </th>
            <th> End Date </th>
            <th>Remarks</th>
        </tr>
    </thead>
    <tbody class="text-center">

<?php
if ($SessionUserId == "1" && $SessionRoleId == "1") {
    $getAppointmentData = mysqli_query($conn, "
        SELECT a.* 
        FROM inp_doctor_allocation a
        INNER JOIN inp_patient_registration p 
            ON a.patient_id = p.patient_id 
            AND a.application_id = p.appointment_id
        WHERE a.status1 = '1' 
          AND p.admission_status = 'Admitted'
        ORDER BY a.doctor_allocation_id DESC
    ") or die(mysqli_error($conn));
} else {
    $getAppointmentData = mysqli_query($conn, "
        SELECT a.* 
        FROM inp_doctor_allocation a
        INNER JOIN inp_patient_registration p 
            ON a.patient_id = p.patient_id 
            AND a.application_id = p.appointment_id
        WHERE a.status1 = '1' 
          AND a.org_id = '$SessionOrgId'
          AND p.admission_status = 'Admitted'
        ORDER BY a.doctor_allocation_id DESC
    ") or die(mysqli_error($conn));
}

$i = 1;
while($resAppointmentData = mysqli_fetch_object($getAppointmentData)){
?>
    <tr>
        <td> <?=$i++;?> </td>
        <?php
            if($SessionUserId=="1"){
        ?>
        <td> <?=getUserNameByOrgId($conn, $resAppointmentData->org_id)?> </td>
        <?php
            }
        ?>
        <td class="text-center">
           <a href="#" class="has-icon me-3" onclick="editAppointment(
    '<?= $resAppointmentData->doctor_allocation_id ?>',
    '<?= htmlspecialchars($resAppointmentData->application_id, ENT_QUOTES) ?>',
    '<?= htmlspecialchars($resAppointmentData->patient_id, ENT_QUOTES) ?>',
    '<?= htmlspecialchars($resAppointmentData->department_name, ENT_QUOTES) ?>',
    '<?= htmlspecialchars($resAppointmentData->doctor_name, ENT_QUOTES) ?>',
    '<?= htmlspecialchars($resAppointmentData->assign_date, ENT_QUOTES) ?>',
    '<?= htmlspecialchars($resAppointmentData->start_date, ENT_QUOTES) ?>',
    '<?= htmlspecialchars($resAppointmentData->end_date, ENT_QUOTES) ?>',
    '<?= htmlspecialchars($resAppointmentData->remarks, ENT_QUOTES) ?>',
    '<?= htmlspecialchars($resAppointmentData->org_id, ENT_QUOTES) ?>',
    '<?= $resAppointmentData->doctor_type === 'Out' ? 'out' : 'in' ?>'
)">
    <i class="fa fa-edit fa-lg"></i>
</a>

</a>&nbsp;&nbsp;&nbsp;

            <a class="text-danger has-icon" style="cursor:pointer;" onclick="deleteAppointment('<?=$resAppointmentData->doctor_allocation_id?>', '<?=$resAppointmentData->patient_name?>')"> <i class="fa fa-trash fa-lg"></i>  </a>
        </td>
        <td> <?=$resAppointmentData->application_id?> </td>
        <td> <?=$resAppointmentData->patient_id?> </td>
         
        <?php
            $getDepartmentName = mysqli_query($conn, "SELECT departmentName FROM department WHERE dept_id='$resAppointmentData->department_name'");
            $resAppointment=mysqli_fetch_object($getDepartmentName);
        ?>
        <td> <?=$resAppointment->departmentName?> </td>

        <?php
        $doctor_ids = explode(',', $resAppointmentData->doctor_name);
        $sanitized_doctor_ids = array_map(function($id) use ($conn) {
            return mysqli_real_escape_string($conn, trim($id));
        }, $doctor_ids);
        $ids_str = implode(',', $sanitized_doctor_ids);

        $doctor_names = [];
        if (!empty($ids_str)) {
            $getDoctorNames = mysqli_query($conn, "SELECT doctor_name FROM doctors WHERE doc_id IN ($ids_str)") or die(mysqli_error($conn));
            while ($resDoctorName = mysqli_fetch_object($getDoctorNames)) {
                $doctor_names[] = $resDoctorName->doctor_name;
            }
        }
        $all_doctor_names = implode(', ', $doctor_names);
        ?>
        <td><?= $all_doctor_names ?></td>

        <td><?= isset($resAppointmentData->assign_date) ? explode(' ', $resAppointmentData->assign_date)[0] : '' ?></td>
       <td> <?= ($resAppointmentData->start_date == '0000-00-00' || empty($resAppointmentData->start_date)) ? '' : $resAppointmentData->start_date ?> </td>
<td> <?= ($resAppointmentData->end_date == '0000-00-00' || empty($resAppointmentData->end_date)) ? '' : $resAppointmentData->end_date ?> </td>

        <td> <?=$resAppointmentData->remarks?> </td>
    </tr>

<?php } ?>

</tbody>                            
</table>
