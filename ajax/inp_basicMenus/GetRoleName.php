<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = (int)$_SESSION['org_id'];

$query = "SELECT r.roles_id, r.roles_name, r.org_id, o.organization_name 
          FROM inp_roles r
          LEFT JOIN organization o ON r.org_id = o.org_id
          WHERE r.status = 1";

if (!($SessionUserId == 1 && $SessionRoleId == 1)) {
    $query .= " AND r.org_id = $SessionOrgId";
}

$query .= " ORDER BY r.roles_id DESC";

$result = mysqli_query($conn, $query) or die(mysqli_error($conn));
?>

<table class="table" id="tableExport7" style="width:100%;">
    <thead class="text-center">
        <tr>
            <th>S.No</th>
            <?php if ($SessionUserId == 1) { ?>
                <th>Organization</th>
            <?php } ?>
            <th>Role Name</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody class="text-center">
        <?php
        $i = 1;
        while ($row = mysqli_fetch_object($result)) {
        ?>
            <tr>
                <td><?= $i++; ?></td>
                <?php if ($SessionUserId == 1) { ?>
                    <td><?= htmlspecialchars($row->organization_name) ?></td>
                <?php } ?>
                <td><?= htmlspecialchars($row->roles_name) ?></td>
                <td>
                    <a class="has-icon" style="cursor:pointer;" onclick="editRoleName(
                        '<?= $row->roles_id ?>',
                        '<?= htmlspecialchars($row->roles_name, ENT_QUOTES, 'UTF-8') ?>',
                        '<?= $row->org_id ?>')">
                        <i class="fa fa-edit fa-lg"></i>
                    </a>
                    <a class="has-icon text-danger" style="cursor:pointer; color:red;" onclick="deleteRoleName(
                        '<?= $row->roles_id ?>',
                        '<?= htmlspecialchars($row->roles_name, ENT_QUOTES, 'UTF-8') ?>')">
                        <i class="fa fa-trash fa-lg"></i>
                    </a>
                </td>
            </tr>
        <?php } ?>
    </tbody>
</table>