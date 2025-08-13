<?php
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId  = (int)$_SESSION['org_id'];
?>

<table class="table" style="width:100%;" id="tableexport3">
    <thead class="text-center">
        <tr>
            <th>S.No</th>
            <?php if ($SessionUserId == 1 && $SessionRoleId == 1) { ?>
                <th>Organization</th>
            <?php } ?>
            <th>Item Type</th>
            <th>Item Name</th>
            <th>Inducted Quantity</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody class="text-center">
        <?php
        $query = "
            SELECT cin.id, cin.item_type_id, cin.item_name_id, cin.inducted_quatity, cin.org_id,
                   cit.item_type,
                   cinm.item_name,
                   o.organization_name
            FROM consumables_stock cin
            LEFT JOIN consumables_item_types cit ON cin.item_type_id = cit.item_type_id
            LEFT JOIN consumables_item_names cinm ON cin.item_name_id = cinm.item_name_id
            LEFT JOIN organization o ON cin.org_id = o.org_id
            WHERE cin.status = '1'
        ";

        if (!($SessionUserId == 1 && $SessionRoleId == 1)) {
            $query .= " AND cin.org_id = $SessionOrgId";
        }

        $query .= " ORDER BY cin.id DESC";

        $result = mysqli_query($conn, $query) or die(mysqli_error($conn));

        if (mysqli_num_rows($result) == 0) {
            echo "<tr><td colspan='6'>No items found.</td></tr>";
        } else {
            $i = 1;
            while ($row = mysqli_fetch_object($result)) {
        ?>
                <tr>
                    <td><?= $i++; ?></td>

                    <?php if ($SessionUserId == 1 && $SessionRoleId == 1) { ?>
                        <td><?= htmlspecialchars($row->organization_name) ?></td>
                    <?php } ?>

                    <td><?= htmlspecialchars($row->item_type) ?></td>
                    <td><?= htmlspecialchars($row->item_name) ?></td>
                    <td><?= htmlspecialchars($row->inducted_quatity) ?></td>

                    <td>
                        <a class="has-icon" style="cursor:pointer;"
                           onclick="editItemNamesType(
                               '<?= $row->id ?>',
                               '<?= $row->item_type_id ?>',
                               '<?= $row->item_name_id ?>',
                               '<?= $row->inducted_quatity ?>',
                               '<?= $row->org_id ?>'
                           )">
                            <i class="fa fa-edit fa-lg"></i>
                        </a>

                        <a class="has-icon text-danger" style="cursor:pointer;"
                           onclick="deleteItemNamesType(
                               '<?= $row->id ?>',
                               '<?= htmlspecialchars($row->item_name, ENT_QUOTES, 'UTF-8') ?>'
                           )">
                            <i class="fa fa-trash fa-lg"></i>
                        </a>
                    </td>
                </tr>
        <?php
            }
        }
        ?>
    </tbody>
</table>
