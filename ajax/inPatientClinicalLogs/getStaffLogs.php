<?php
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId  = $_SESSION['org_id'];
?>

<table class="table" id="staffLogsTable" style="width:100%;">
  <thead class="text-center">
    <tr>
      <th>S.No</th>
      <th>Action</th>
      <?php if ($SessionUserId == "1") { ?>
        <th>Organization</th>
      <?php } ?>
      <th>Patient ID</th>
      <th>Application ID</th>
      <th>Bed Number</th>
      <th>Shift</th>
      <th>Staff Role</th>
      <th>Staff Name</th>
      <th>Visit Date</th>
    </tr>
  </thead>
  <tbody class="text-center">
    <?php
    $query = "
      SELECT sl.*, o.organization_name, 
        r.roles_name AS staff_role_name, 
        sd.fullname AS staff_fullname,
        ipr.appointment_id, ipr.patient_id,
        ib.floor_id, f.floor_name, 
        ib.room_no_id, rno.room_no_name,
        ib.bed_no_id, bno.bed_no_name,
        bt.bed_type_name,
        iw.ward_name,
        rt.room_type_name
      FROM inp_staff_logs sl
      LEFT JOIN organization o ON sl.org_id = o.org_id
      LEFT JOIN inp_roles r ON sl.staff_role = r.roles_id
      LEFT JOIN inp_staff_details sd ON sl.staff_name = sd.staff_id
      LEFT JOIN inp_patient_registration ipr 
        ON sl.patient_id = ipr.patient_id AND sl.application_id = ipr.appointment_id


      LEFT JOIN (
        SELECT patient_id, application_id, MAX(room_allocation_id) AS latest_alloc
        FROM inp_room_allocation
        GROUP BY patient_id,application_id
      ) latest_alloc ON ipr.patient_id = latest_alloc.patient_id AND ipr.appointment_id = latest_alloc.application_id
      LEFT JOIN inp_room_allocation ira ON ira.room_allocation_id = latest_alloc.latest_alloc

      LEFT JOIN inp_beds ib ON ira.bed_id = ib.bed_id
      LEFT JOIN inp_wards iw ON ib.ward_id = iw.ward_id
      LEFT JOIN inp_floor f ON ib.floor_id = f.floor_id AND f.org_id = sl.org_id AND f.status = '1'
      LEFT JOIN inp_room_no rno ON ib.room_no_id = rno.room_no_id AND rno.org_id = sl.org_id AND rno.status = '1'
      LEFT JOIN inp_bed_no bno ON ib.bed_no_id = bno.bed_no_id AND bno.org_id = sl.org_id AND bno.status = '1'
      LEFT JOIN inp_bed_type bt ON ib.bed_type_id = bt.bed_type_id AND bt.org_id = sl.org_id AND bt.status = '1'
      LEFT JOIN inp_room_types rt ON ib.room_type_id = rt.room_type_id AND rt.org_id = '$SessionOrgId' AND rt.status = '1'
      WHERE sl.status1 = '1'
      AND ipr.admission_status = 'Admitted'
    ";

    if (!($SessionUserId == "1" && $SessionRoleId == "1")) {
      $query .= " AND sl.org_id = '$SessionOrgId'";
    }

    $query .= " ORDER BY sl.id DESC";

    $getLogs = mysqli_query($conn, $query) or die(mysqli_error($conn));
    $i = 1;
    while ($row = mysqli_fetch_object($getLogs)) {
      $bed_label = "{$row->floor_name} / {$row->ward_name} / {$row->room_type_name} / {$row->room_no_name} / {$row->bed_type_name} / {$row->bed_no_name}";
    ?>
      <tr>
        <td><?= $i++; ?></td>
        <td>
          <a class="has-icon me-3" style="cursor:pointer;" onclick="editStaffLog(
            '<?= $row->id ?>',
            '<?= $row->org_id ?>',
            '<?= htmlspecialchars($row->patient_id) ?>',
            '<?= htmlspecialchars($row->appointment_id) ?>',
            '<?= htmlspecialchars($bed_label) ?>',
            '<?= $row->shift_id ?>',
            '<?= $row->staff_role ?>',
            '<?= $row->staff_name ?>',
            '<?= $row->visit_date ?>',
            `<?= htmlspecialchars($row->notes, ENT_QUOTES, 'UTF-8') ?>`
          )"><i class="fa fa-edit fa-lg"></i></a>

          <a class="has-icon text-danger" style="cursor:pointer;" onclick="deleteStaffLog('<?= $row->id ?>')">
            <i class="fa fa-trash fa-lg"></i>
          </a>
        </td>
        <?php if ($SessionUserId == "1") { ?>
          <td><?= htmlspecialchars($row->organization_name) ?></td>
        <?php } ?>
        <td><?= htmlspecialchars($row->patient_id) ?></td>
        <td><?= htmlspecialchars($row->appointment_id) ?></td>
        <td><?= htmlspecialchars($bed_label) ?></td>
        <td><?= htmlspecialchars($row->shift_id) ?></td>
        <td><?= htmlspecialchars($row->staff_role_name) ?></td>
        <td><?= htmlspecialchars($row->staff_fullname) ?></td>
        <td><?= htmlspecialchars($row->visit_date) ?></td>
      </tr>
    <?php } ?>
  </tbody>
</table>
