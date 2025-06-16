<?php
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];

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
      SELECT sl.*, o.organization_name, r.roles_name AS staff_role_name, sd.fullname AS staff_fullname,
             b.floor_number, w.ward_name, b.room_number, b.bed_number
      FROM inp_staff_logs sl
      LEFT JOIN organization o ON sl.org_id = o.org_id
      LEFT JOIN inp_roles r ON sl.staff_role = r.roles_id
      LEFT JOIN inp_staff_details sd ON sl.staff_name = sd.staff_id
      LEFT JOIN inp_beds b ON sl.bed_id = b.bed_id
      LEFT JOIN inp_wards w ON b.ward_id = w.ward_id
      WHERE sl.status1 = '1'
    ";

    if (!($SessionUserId == "1" && $SessionRoleId == "1")) {
      $query .= " AND sl.org_id = '$SessionOrgId'";
    }

    $query .= " ORDER BY sl.id DESC";

    $getLogs = mysqli_query($conn, $query) or die(mysqli_error($conn));
    $i = 1;
    while ($row = mysqli_fetch_object($getLogs)) {
      $bed_label = "Floor - {$row->floor_number}/{$row->ward_name}/{$row->room_number}/{$row->bed_number}";
    ?>
      <tr>
        <td><?= $i++; ?></td>
        <td>
          <a class="has-icon me-3" style="cursor:pointer;" onclick="editStaffLog(
            '<?= $row->id ?>',
            '<?= $row->org_id ?>',
            '<?= $row->patient_id ?>',
            '<?= $row->application_id ?>',
            '<?= $bed_label ?>',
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
          <td><?= $row->organization_name ?></td>
        <?php } ?>
        <td><?= $row->patient_id ?></td>
        <td><?= $row->application_id ?></td>
        <td><?= $bed_label ?></td>
        <td><?= $row->shift_id ?></td>
        <td><?= $row->staff_role_name ?></td>
        <td><?= $row->staff_fullname ?></td>
        <td><?= $row->visit_date ?></td>
        
      </tr>
    <?php } ?>
  </tbody>
</table>