<?php
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];
?>

<table class="table" id="doctorLogTable" style="width:100%;">
  <thead class="text-center">
    <tr>
      <th>S.No</th>
      <?php if ($SessionUserId == "1") { ?>
        <th>Organization</th>
      <?php } ?>
      <th>Patient ID</th>
      <th>Application ID</th>
      <th>Bed Number</th>
      <th>Doctor Name</th>
      <th>Visit Date</th>
      <th>Action</th>
    </tr>
  </thead>
  <tbody class="text-center">
    <?php
    $query = "
      SELECT dl.*, o.organization_name,
        ipr.appointment_id, ipr.patient_id as ipr_patient_id, ipr.doctor_in_charge,
        doc.doctor_name,
        ira.bed_id,
        ib.floor_number,
        ib.room_number,
        ib.bed_number,
        iw.ward_name
      FROM inp_doctor_visit_logs dl
      LEFT JOIN organization o ON dl.org_id = o.org_id
      LEFT JOIN inp_patient_registration ipr ON dl.patient_id = ipr.patient_id
      LEFT JOIN inp_room_allocation ira ON ipr.patient_id = ira.patient_id
      LEFT JOIN inp_beds ib ON ira.bed_id = ib.bed_id
      LEFT JOIN inp_wards iw ON ib.ward_id = iw.ward_id
      LEFT JOIN doctors doc ON ipr.doctor_in_charge = doc.doc_id
      WHERE dl.status1 = '1'
    ";

    if (!($SessionUserId == "1" && $SessionRoleId == "1")) {
      $query .= " AND dl.org_id = '$SessionOrgId'";
    }

    $query .= " ORDER BY dl.id DESC";

    $getLogs = mysqli_query($conn, $query) or die(mysqli_error($conn));
    $i = 1;
    while ($row = mysqli_fetch_object($getLogs)) {
      // Use patient registration appointment_id if available, otherwise use the doctor's log appointment_id if you store it.
      $application_id = $row->appointment_id ?? '';
      $bed_label = "Floor - {$row->floor_number}/{$row->ward_name}/{$row->room_number}/{$row->bed_number}";
    ?>
      <tr>
        <td><?= $i++; ?></td>
        <?php if ($SessionUserId == "1") { ?>
          <td><?= $row->organization_name ?></td>
        <?php } ?>
        <td><?= htmlspecialchars($row->patient_id) ?></td>
        <td><?= htmlspecialchars($application_id) ?></td>
        <td><?= htmlspecialchars($bed_label) ?></td>
        <td><?= htmlspecialchars($row->doctor_name) ?></td>
        <td><?= htmlspecialchars($row->visit_date) ?></td>
        <td>
          <a class="has-icon me-3" style="cursor:pointer;" onclick="editDoctorLog(
            '<?= $row->id ?>',
            '<?= $row->org_id ?>',
            '<?= htmlspecialchars($row->patient_id) ?>',
            '<?= htmlspecialchars($application_id) ?>',
            '<?= htmlspecialchars($bed_label) ?>',
            '<?= htmlspecialchars($row->doctor_name) ?>',
            '<?= $row->visit_date ?>',
            `<?= htmlspecialchars($row->notes, ENT_QUOTES, 'UTF-8') ?>`
          )"><i class="fa fa-edit fa-lg"></i></a>

          <a class="has-icon text-danger" style="cursor:pointer;" onclick="deleteDoctorLog('<?= $row->id ?>')">
            <i class="fa fa-trash fa-lg"></i>
          </a>
        </td>
      </tr>
    <?php } ?>
  </tbody>
</table>