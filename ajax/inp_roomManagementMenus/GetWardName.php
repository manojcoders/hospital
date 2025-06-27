<?php
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId  = (int)$_SESSION['org_id'];
?>

<table class="table" id="tableExport1" style="width:100%;">
    <thead class="text-center">
        <tr>
            <th>S.No</th>
            <?php if ($SessionUserId == 1) { ?>
                <th>Organization</th>
            <?php } ?>
            <th>Ward Name</th>
            <th>Ward Type</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody class="text-center">
        <?php
        $query = "SELECT iw.*, o.organization_name 
                  FROM inp_wards iw
                  LEFT JOIN organization o ON iw.org_id = o.org_id
                  WHERE iw.status = '1'";

        if (!($SessionUserId == 1 && $SessionRoleId == 1)) {
            $query .= " AND iw.org_id = $SessionOrgId";
        }

        $query .= " ORDER BY iw.ward_id DESC";

        $getWards = mysqli_query($conn, $query) or die(mysqli_error($conn));

        $i = 1;
        while ($ward = mysqli_fetch_object($getWards)) {
        ?>
            <tr>
                <td><?= $i++; ?></td>
                <?php if ($SessionUserId == 1) { ?>
                    <td><?= htmlspecialchars($ward->organization_name) ?></td>
                <?php } ?>
                <td><?= htmlspecialchars($ward->ward_name) ?></td>
                <td><?= htmlspecialchars($ward->ward_type) ?></td>
                <td>
                    <a class="has-icon me-3" style="cursor:pointer;" 
                       onclick="editWard(
                         '<?= $ward->ward_id ?>',
                         '<?= htmlspecialchars($ward->ward_name, ENT_QUOTES, 'UTF-8') ?>',
                         '<?= $ward->org_id ?>',
                         '<?= $ward->ward_type ?>' 
                       )">
                       <i class="fa fa-edit fa-lg"></i>
                    </a>

                    <a class="has-icon text-danger" style="cursor:pointer;" 
                       onclick="deleteWard('<?= $ward->ward_id ?>', '<?= htmlspecialchars($ward->ward_name, ENT_QUOTES, 'UTF-8') ?>')">
                       <i class="fa fa-trash fa-lg"></i>
                    </a>
                </td>
            </tr>
        <?php } ?>
    </tbody>
</table>