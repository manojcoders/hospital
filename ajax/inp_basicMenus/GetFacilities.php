<?php
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId  = (int)$_SESSION['org_id'];
?>

<table class="table" id="tableExport5" style="width:100%;">
    <thead class="text-center">
        <tr>
            <th>S.No</th>
            <?php if ($SessionUserId == 1) { ?>
                <th>Organization</th>
            <?php } ?>
            <th>Facility Name</th>
            <th>Cost</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody class="text-center">
        <?php
        $query = "SELECT f.*, o.organization_name 
        FROM inp_facilities f
        LEFT JOIN organization o ON f.org_id = o.org_id
        WHERE f.status = '1'";

        if (!($SessionUserId == 1 && $SessionRoleId == 1)) {
            $query .= " AND f.org_id = $SessionOrgId";
        }

        $query .= " ORDER BY f.facility_id DESC";

        $getFacilities = mysqli_query($conn, $query) or die(mysqli_error($conn));
        if (mysqli_num_rows($getFacilities) == 0) {
            echo "<tr><td colspan='5'>No facilities found.</td></tr>";
        }
        $i = 1;

        while ($facility = mysqli_fetch_object($getFacilities)) {
        ?>
            <tr>
                <td><?= $i++; ?></td>
                <?php if ($SessionUserId == 1) { ?>
                    <td><?= htmlspecialchars($facility->organization_name) ?></td>
                <?php } ?>
                <td><?= htmlspecialchars($facility->facility_name) ?></td>
                <td><?= htmlspecialchars($facility->facility_cost) ?></td>
                <td>
                    <a class="has-icon me-3" style="cursor:pointer;" 
                       onclick="editFacility(
                           '<?= $facility->facility_id ?>',
                           '<?= htmlspecialchars($facility->facility_name, ENT_QUOTES, 'UTF-8') ?>',
                           '<?= $facility->facility_cost ?>',
                           '<?= $facility->org_id ?>'
                       )">
                       <i class="fa fa-edit fa-lg"></i>
                    </a>
                    <a class="has-icon text-danger" style="cursor:pointer;" 
                       onclick="deleteFacility(
                           '<?= $facility->facility_id ?>', 
                           '<?= htmlspecialchars($facility->facility_name, ENT_QUOTES, 'UTF-8') ?>'
                       )">
                       <i class="fa fa-trash fa-lg"></i>
                    </a>
                </td>
            </tr>
        <?php } ?>
    </tbody>
</table>