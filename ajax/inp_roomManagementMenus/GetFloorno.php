<?php
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId  = (int)$_SESSION['org_id'];
?>

<table class="table" id="tableExport9" style="width:100%;">
    <thead class="text-center">
        <tr>
            <th>S.No</th>
            <?php if ($SessionUserId == 1) { ?>
                <th>Organization</th>
            <?php } ?>
            <th>Floor Number</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody class="text-center">
        <?php
        $query = "SELECT f.*, o.organization_name 
                  FROM inp_floor f
                  LEFT JOIN organization o ON f.org_id = o.org_id
                  WHERE f.status = '1'";

        if (!($SessionUserId == 1 && $SessionRoleId == 1)) {
            $query .= " AND f.org_id = $SessionOrgId";
        }

        $query .= " ORDER BY f.floor_id DESC";

        $getFloors = mysqli_query($conn, $query) or die(mysqli_error($conn));

        $i = 1;
        while ($floor = mysqli_fetch_object($getFloors)) {
        ?>
            <tr>
                <td><?= $i++; ?></td>
                <?php if ($SessionUserId == 1) { ?>
                    <td><?= htmlspecialchars($floor->organization_name) ?></td>
                <?php } ?>
                <td><?= htmlspecialchars($floor->floor_name) ?></td>
                <td>
                    <a class="has-icon me-3" style="cursor:pointer;" 
                       onclick="editFloorNumber(
                         '<?= $floor->floor_id ?>',
                         '<?= htmlspecialchars($floor->floor_name, ENT_QUOTES, 'UTF-8') ?>',
                         '<?= $floor->org_id ?>'
                       )">
                       <i class="fa fa-edit fa-lg"></i>
                    </a>

                    <a class="has-icon text-danger" style="cursor:pointer;" 
                       onclick="deleteFloorNumber('<?= $floor->floor_id ?>', '<?= htmlspecialchars($floor->floor_name, ENT_QUOTES, 'UTF-8') ?>')">
                       <i class="fa fa-trash fa-lg"></i>
                    </a>
                </td>
            </tr>
        <?php } ?>
    </tbody>
</table>