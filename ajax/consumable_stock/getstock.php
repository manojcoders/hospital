<?php
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId  = (int)$_SESSION['org_id'];
?>

<table class="table" style="width:100%;" id="tableexport1">
    <thead class="text-center">
        <tr>
            <th>S.No</th>
            <?php if ($SessionUserId == 1 && $SessionRoleId == 1) { ?>
                <th>Organization</th>
            <?php } ?>
            <th>Date</th>
            <th>Type</th>
            <th>Name</th>
            <th>Ward</th>
            <th>Quantity Used</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody class="text-center">
        <?php
        $query = "
            SELECT u.*, 
                   w.ward_name, 
                   t.item_type, 
                   n.item_name, 
                   o.organization_name
            FROM inp_consumables_used u
            LEFT JOIN inp_wards w ON u.ward_id = w.ward_id
            LEFT JOIN consumables_item_types t ON u.item_type_id = t.item_type_id
            LEFT JOIN consumables_item_names n ON u.item_name_id = n.item_name_id
            LEFT JOIN organization o ON u.org_id = o.org_id
            WHERE u.status1 = '1'
        ";

        if (!($SessionUserId == 1 && $SessionRoleId == 1)) {
            $query .= " AND u.org_id = $SessionOrgId";
        }

        $query .= " ORDER BY u.item_used_id DESC";

        $result = mysqli_query($conn, $query) or die(mysqli_error($conn));

        if (mysqli_num_rows($result) == 0) {
            echo "<tr><td colspan='7'>No consumable usage records found.</td></tr>";
        } else {
            $i = 1;
            while ($row = mysqli_fetch_object($result)) {
        ?>
                <tr>
                    <td><?= $i++; ?></td>
                    <?php if ($SessionUserId == 1 && $SessionRoleId == 1) { ?>
                        <td><?= htmlspecialchars($row->organization_name) ?></td>
                    <?php } ?>
                    <td><?= date('d-m-Y', strtotime($row->used_on)) ?></td>
                    <td><?= htmlspecialchars($row->item_type) ?></td>
                    <td><?= htmlspecialchars($row->item_name) ?></td>
                    <td><?= htmlspecialchars($row->ward_name) ?></td>
                    <td><?= htmlspecialchars($row->quantity_used) ?></td>
                    <td>
                        <a class="has-icon" style="cursor:pointer;"
                           onclick="editConsumableUsed(
                               '<?= $row->item_used_id ?>',
                               '<?= $row->used_on ?>',
                               '<?= $row->ward_id ?>',
                               '<?= $row->item_type_id ?>',
                               '<?= $row->item_name_id ?>',
                               '<?= $row->quantity_used ?>'
                           )">
                            <i class="fa fa-edit fa-lg"></i>
                        </a>

                        <a class="has-icon text-danger" style="cursor:pointer;"
                           onclick="deleteConsumableUsed(
                               '<?= $row->item_used_id ?>'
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
