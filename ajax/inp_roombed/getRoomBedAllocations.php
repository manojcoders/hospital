<?php
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];
?>

<table class="table" id="roomBedTable" style="width:100%;">
    <thead class="text-center">
        <tr>
            <th>S.No</th>
            <?php if ($SessionUserId == "1") { ?>
                <th>Organization</th>
            <?php } ?>
            <th>Department</th>
            <th>Floor</th>
            <th>Ward Name</th> 
            <th>Room Number</th>
            <th>No. of Beds</th>
            <th>Gender</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody class="text-center">
<?php

// $query = "
//     SELECT rb.*, d.dept_id AS d.departmentName, rt.ward_name AS ward_name, rt.ward_id AS ward_id, o.organization_name
//     FROM inp_rooms_beds rb
//     LEFT JOIN department d ON rb.department = d.dept_id
//     LEFT JOIN inp_wards rt ON rb.ward_id = rt.ward_id
//     LEFT JOIN organization o ON rb.org_id = o.org_id
//     WHERE rb.status1 = '1'
// ";

$query = "
    SELECT 
    rb.*, 
    d.departmentName AS departmentName,  -- Correct column and alias
    rt.ward_name AS ward_name, 
    rt.ward_id AS ward_id, 
    o.organization_name
FROM inp_rooms_beds rb
LEFT JOIN department d ON rb.dept_id = d.dept_id
LEFT JOIN inp_wards rt ON rb.ward_id = rt.ward_id
LEFT JOIN organization o ON rb.org_id = o.org_id
WHERE rb.status1 = '1'
";

if (!($SessionUserId == "1" && $SessionRoleId == "1")) {
    $query .= " AND rb.org_id = '$SessionOrgId'";
}

$query .= " ORDER BY rb.room_bed_id DESC";

$getRooms = mysqli_query($conn, $query) or die(mysqli_error($conn));

$i = 1;
while ($room = mysqli_fetch_object($getRooms)) {
?>
    <tr>
        <td><?= $i++; ?></td>
        <?php if ($SessionUserId == "1") { ?>
            <td><?= $room->organization_name ?></td>
        <?php } ?>
        <td><?= $room->departmentName ?></td>
        <td><?= $room->floor_number ?></td>
        <td><?= $room->ward_name ?></td>
        <td><?= $room->room_number ?></td>
        <td><?= $room->number_of_beds ?></td>
        <td><?= $room->gender_restriction ?></td>
        <td>
            <a class="has-icon me-3" style="cursor:pointer;" onclick="editRoomBed(
  '<?= $room->room_bed_id ?>',
  '<?= $room->dept_id ?>',
  '<?= $room->floor_number ?>',
  '<?= $room->ward_id ?>',
  '<?= $room->room_number ?>',
  '<?= $room->number_of_beds ?>',
  '<?= $room->gender_restriction ?>',
  '<?= $room->org_id ?>',
  `<?= htmlspecialchars($room->room_features, ENT_QUOTES, 'UTF-8') ?>`
)"><i class="fa fa-edit fa-lg"></i></a>

            <a class="has-icon text-danger" style="cursor:pointer;" onclick="deleteRoomBed('<?= $room->room_bed_id ?>', '<?= $room->room_number ?>')">
                <i class="fa fa-trash fa-lg"></i>
            </a>
        </td>
    </tr>
<?php } ?>
    </tbody>
</table>