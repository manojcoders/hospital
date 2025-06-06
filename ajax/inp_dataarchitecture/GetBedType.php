<?php
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId  = (int)$_SESSION['org_id'];
?>

<table class="table" id="tableExport2" style="width:100%;">
    <thead class="text-center">
        <tr>
            <th>S.No</th>
            <?php if ($SessionUserId == 1) { ?>
                <th>Organization</th>
            <?php } ?>
            <th>Bed Type</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody class="text-center">
        <?php
        $query = "SELECT ibt.*, o.organization_name 
                  FROM inp_bed_type ibt
                  LEFT JOIN organization o ON ibt.org_id = o.org_id
                  WHERE ibt.status = '1'";

        if (!($SessionUserId == 1 && $SessionRoleId == 1)) {
            $query .= " AND ibt.org_id = $SessionOrgId";
        }

        $query .= " ORDER BY ibt.bed_type_id DESC";

        $getBedTypes = mysqli_query($conn, $query) or die(mysqli_error($conn));

        $i = 1;
        while ($bed = mysqli_fetch_object($getBedTypes)) {
        ?>
            <tr>
                <td><?= $i++; ?></td>
                <?php if ($SessionUserId == 1) { ?>
                    <td><?= htmlspecialchars($bed->organization_name) ?></td>
                <?php } ?>
                <td><?= htmlspecialchars($bed->bed_type_name) ?></td>
                <td>
                    <a class="has-icon me-3" style="cursor:pointer;" 
                       onclick="editBedType(
                         '<?= $bed->bed_type_id ?>',
                         '<?= htmlspecialchars($bed->bed_type_name, ENT_QUOTES, 'UTF-8') ?>',
                         '<?= $bed->org_id ?>'
                       )">
                       <i class="fa fa-edit fa-lg"></i>
                    </a>

                    <a class="has-icon text-danger" style="cursor:pointer;" 
                       onclick="deleteBedType('<?= $bed->bed_type_id ?>', '<?= htmlspecialchars($bed->bed_type_name, ENT_QUOTES, 'UTF-8') ?>')">
                       <i class="fa fa-trash fa-lg"></i>
                    </a>
                </td>
            </tr>
        <?php } ?>
    </tbody>
</table>