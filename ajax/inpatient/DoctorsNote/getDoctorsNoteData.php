<?php
require_once("../../../config/functions.php");
$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];
?>

<table class="table" id="tableExport1" style="width:100%;">
    <thead class="text-center">
        <tr>
            <th>S.No</th>
            <?php if ($SessionUserId == "1") { ?>
                <th>Organization</th>
            <?php } ?>
            <th>Action</th>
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
$query = "
    SELECT n.* 
    FROM inp_doctor_notes n
    INNER JOIN inp_patient_registration p 
        ON n.patient_id = p.patient_id 
        AND n.application_id = p.appointment_id
    WHERE p.admission_status = 'Admitted'
";

if ($SessionUserId != "1") {
    $query .= " AND n.org_id = '$SessionOrgId' AND n.status1 = '1'";
}

$query .= " ORDER BY n.doctor_note_id DESC";

$getNotes = mysqli_query($conn, $query) or die(mysqli_error($conn));
$i = 1;

while ($res = mysqli_fetch_object($getNotes)) {
    $procedureDoctorQuery = mysqli_query($conn, "SELECT doctor_name FROM doctors WHERE doc_id='$res->doctor_name' AND status='1'") or die(mysqli_error($conn));
            $doctorData = mysqli_fetch_assoc($procedureDoctorQuery);
            $doctorName = $doctorData['doctor_name'] ?? 'N/A';
?>
    <tr>
        <td><?= $i++; ?></td>
        <?php if ($SessionUserId == "1") { ?>
            <td><?= getUserNameByOrgId($conn, $res->org_id); ?></td>
        <?php } ?>      
        <td>
            <a href="#" class="has-icon me-3" onclick="editbutton(`<?= $res->doctor_note_id ?>`,
                                                                    `<?= $res->patient_id ?>`,
                                                                     `<?= $res->application_id ?>`, 
                                                                     `<?= $res->date_of_note ?>`, 
                                                                     `<?= $res->doctor_type ?>`, 
                                                                     `<?= $res->doctor_name ?>`, 
                                                                     `<?= $res->patient_status ?>`, 
                                                                     `<?= htmlspecialchars($res->clinical_note, ENT_QUOTES) ?>`
                                                                )"><i class="fa fa-edit fa-lg"></i></a>
            <a href="#" class="text-danger has-icon" style="cursor:pointer;" onclick="deleteNote('<?= $res->doctor_note_id ?>')"><i class="fa fa-trash fa-lg"></i></a>
        </td>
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
