<?php
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId  = (int)$_SESSION['org_id'];
?>

<table class="table" id="tableExport8" style="width:100%;">
    <thead class="text-center">
        <tr>
            <th>S.No</th>
            <?php if ($SessionUserId == 1) { ?>
                <th>Organization</th>
            <?php } ?>
            <th>Room Type</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody class="text-center">
        <?php
        $query = "SELECT irt.*, o.organization_name 
                  FROM inp_room_types irt
                  LEFT JOIN organization o ON irt.org_id = o.org_id
                  WHERE irt.status = '1'";

        if (!($SessionUserId == 1 && $SessionRoleId == 1)) {
            $query .= " AND irt.org_id = $SessionOrgId";
        }

        $query .= " ORDER BY irt.room_type_id DESC";

        $getRoomTypes = mysqli_query($conn, $query) or die(mysqli_error($conn));

        $i = 1;
        while ($room = mysqli_fetch_object($getRoomTypes)) {
        ?>
            <tr>
                <td><?= $i++; ?></td>
                <?php if ($SessionUserId == 1) { ?>
                    <td><?= htmlspecialchars($room->organization_name) ?></td>
                <?php } ?>
                <td><?= htmlspecialchars($room->room_type_name) ?></td>
                <td>
                    <a class="has-icon me-3" style="cursor:pointer;" 
                       onclick="editRoomType(
                         '<?= $room->room_type_id ?>',
                         '<?= htmlspecialchars($room->room_type_name, ENT_QUOTES, 'UTF-8') ?>',
                         '<?= $room->org_id ?>'
                       )">
                       <i class="fa fa-edit fa-lg"></i>
                    </a>

                    <a class="has-icon text-danger" style="cursor:pointer;" 
                       onclick="deleteRoomType('<?= $room->room_type_id ?>', '<?= htmlspecialchars($room->room_type_name, ENT_QUOTES, 'UTF-8') ?>')">
                       <i class="fa fa-trash fa-lg"></i>
                    </a>
                </td>
            </tr>
        <?php } ?>
    </tbody>
</table>