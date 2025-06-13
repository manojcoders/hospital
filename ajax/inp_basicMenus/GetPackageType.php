<?php
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId  = $_SESSION['org_id'];
?>

<table class="table" id="tableExport3" style="width:100%;">
    <thead class="text-center">
        <tr>
            <th>S.No</th>
            <?php if ($SessionUserId == 1) { ?>
                <th>Organization</th>
            <?php } ?>
            <th>Package Type</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody class="text-center">
        <?php
        $query = "SELECT ipt.*, o.organization_name 
                  FROM inp_package_type ipt
                  LEFT JOIN organization o ON ipt.org_id = o.org_id
                  WHERE ipt.status = '1'";

        if (!($SessionUserId == 1 && $SessionRoleId == 1)) {
            $query .= " AND ipt.org_id = '$SessionOrgId'";
        }

        $query .= " ORDER BY ipt.package_type_id DESC";
        $result = mysqli_query($conn, $query) or die(mysqli_error($conn));
        $i = 1;
        while ($row = mysqli_fetch_object($result)) {
        ?>
            <tr>
                <td><?= $i++ ?></td>
                <?php if ($SessionUserId == 1) { ?>
                    <td><?= htmlspecialchars($row->organization_name) ?></td>
                <?php } ?>
                <td><?= htmlspecialchars($row->package_type_name) ?></td>
                <td>
                    <a class="has-icon me-3" style="cursor:pointer;"
                       onclick="editPackageType(
                         '<?= $row->package_type_id ?>',
                         '<?= htmlspecialchars($row->package_type_name, ENT_QUOTES, 'UTF-8') ?>',
                         '<?= $row->org_id ?>'
                       )">
                       <i class="fa fa-edit fa-lg"></i>
                    </a>
                    <a class="has-icon text-danger" style="cursor:pointer;"
                       onclick="deletePackageType('<?= $row->package_type_id ?>', '<?= htmlspecialchars($row->package_type_name, ENT_QUOTES, 'UTF-8') ?>')">
                       <i class="fa fa-trash fa-lg"></i>
                    </a>
                </td>
            </tr>
        <?php } ?>
    </tbody>
</table>