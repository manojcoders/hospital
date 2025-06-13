<?php
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId  = (int)$_SESSION['org_id'];

?>

<table class="table" id="tableExport11" style="width:100%;">
    <thead class="text-center">
        <tr>
            <th>S.No</th>
            <?php if ($SessionUserId == 1) { ?>
                <th>Organization</th>
            <?php } ?>
            <th>Bed Number</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody class="text-center">
        <?php
        $query = "SELECT ib.*, o.organization_name 
                  FROM inp_bed_no ib
                  LEFT JOIN organization o ON ib.org_id = o.org_id
                  WHERE ib.status = '1'";

        if (!($SessionUserId == 1 && $SessionRoleId == 1)) {
            $query .= " AND ib.org_id = $SessionOrgId";
        }

        $query .= " ORDER BY ib.bed_no_id DESC";

        $getBeds = mysqli_query($conn, $query) or die(mysqli_error($conn));

        $i = 1;
        while ($bed = mysqli_fetch_object($getBeds)) {
        ?>
            <tr>
                <td><?= $i++; ?></td>
                <?php if ($SessionUserId == 1) { ?>
                    <td><?= htmlspecialchars($bed->organization_name) ?></td>
                <?php } ?>
                <td><?= htmlspecialchars($bed->bed_no_name) ?></td>
                <td>
                    <a class="has-icon me-3" style="cursor:pointer;"
                       onclick="editBedNo(
                           '<?= $bed->bed_no_id ?>',
                           '<?= htmlspecialchars($bed->bed_no_name, ENT_QUOTES, 'UTF-8') ?>',
                           '<?= $bed->org_id ?>'
                       )">
                        <i class="fa fa-edit fa-lg"></i>
                    </a>

                    <a class="has-icon text-danger" style="cursor:pointer;"
                       onclick="deleteBedNo(
                           '<?= $bed->bed_no_id ?>',
                           '<?= htmlspecialchars($bed->bed_no_name, ENT_QUOTES, 'UTF-8') ?>'
                       )">
                        <i class="fa fa-trash fa-lg"></i>
                    </a>
                </td>
            </tr>
        <?php } ?>
    </tbody>
</table>