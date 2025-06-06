<?php
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId  = (int)$_SESSION['org_id'];
?>

<table class="table" id="tableExport4" style="width:100%;">
    <thead class="text-center">
        <tr>
            <th>S.No</th>
            <?php if ($SessionUserId == 1) { ?>
                <th>Organization</th>
            <?php } ?>
            <th>Scheme Type</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody class="text-center">
        <?php
        $query = "SELECT ist.*, o.organization_name 
                  FROM inp_scheme_type ist
                  LEFT JOIN organization o ON ist.org_id = o.org_id
                  WHERE ist.status = '1'";

        if (!($SessionUserId == 1 && $SessionRoleId == 1)) {
            $query .= " AND ist.org_id = $SessionOrgId";
        }

        $query .= " ORDER BY ist.scheme_type_id DESC";

        $getSchemes = mysqli_query($conn, $query) or die(mysqli_error($conn));

        $i = 1;
        while ($scheme = mysqli_fetch_object($getSchemes)) {
        ?>
            <tr>
                <td><?= $i++; ?></td>
                <?php if ($SessionUserId == 1) { ?>
                    <td><?= htmlspecialchars($scheme->organization_name) ?></td>
                <?php } ?>
                <td><?= htmlspecialchars($scheme->scheme_type_name) ?></td>
                <td>
                    <a class="has-icon me-3" style="cursor:pointer;" 
                       onclick="editSchemeType(
                         '<?= $scheme->scheme_type_id ?>',
                         '<?= htmlspecialchars($scheme->scheme_type_name, ENT_QUOTES, 'UTF-8') ?>',
                         '<?= $scheme->org_id ?>'
                       )">
                       <i class="fa fa-edit fa-lg"></i>
                    </a>

                    <a class="has-icon text-danger" style="cursor:pointer;" 
                       onclick="deleteSchemeType('<?= $scheme->scheme_type_id ?>', '<?= htmlspecialchars($scheme->scheme_type_name, ENT_QUOTES, 'UTF-8') ?>')">
                       <i class="fa fa-trash fa-lg"></i>
                    </a>
                </td>
            </tr>
        <?php } ?>
    </tbody>
</table>