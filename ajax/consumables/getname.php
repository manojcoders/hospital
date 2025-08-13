<?php
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId  = (int)$_SESSION['org_id'];
?>

<table class="table" style="width:100%;" id="tableexport2">
    <thead class="text-center">
        <tr>
            <th>S.No</th>
            <?php if ($SessionUserId == 1 && $SessionRoleId == 1) { ?>
                <th>Organization</th>
            <?php } ?>
            <th>Item Type</th>
            <th>Item Name</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody class="text-center">
        <?php
        $query = "
            SELECT cin.item_name_id, cin.item_name, cin.item_type_id, cin.org_id, 
                   cit.item_type,
                   o.organization_name
            FROM consumables_item_names cin
            LEFT JOIN consumables_item_types cit ON cin.item_type_id = cit.item_type_id
            LEFT JOIN organization o ON cin.org_id = o.org_id
            WHERE cin.status = '1'
        ";

        if (!($SessionUserId == 1 && $SessionRoleId == 1)) {
            $query .= " AND cin.org_id = $SessionOrgId";
        }

        $query .= " ORDER BY cin.item_name_id DESC";

        $result = mysqli_query($conn, $query) or die(mysqli_error($conn));

        if (mysqli_num_rows($result) == 0) {
            echo "<tr><td colspan='5'>No items found.</td></tr>";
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

                    <td>
                        <a class="has-icon" style="cursor:pointer;"
                           onclick="editItemNames(
                               '<?= $row->item_name_id ?>',
                               '<?= htmlspecialchars($row->item_type_id) ?>',
                               '<?= htmlspecialchars($row->item_name, ENT_QUOTES, 'UTF-8') ?>',
                               '<?= $row->org_id ?>'
                           )">
                            <i class="fa fa-edit fa-lg"></i>
                        </a>

                        <a class="has-icon text-danger" style="cursor:pointer;"
                           onclick="deleteItemNames(
                               '<?= $row->item_name_id ?>',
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
