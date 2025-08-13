<?php
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId  = $_SESSION['org_id'];
?>

<table id="tableExportProcedure" class="table" style="width:100%">
<!-- <div id="procedureExportButtons" class="mb-1"></div> -->

    <thead class="text-center">
        <tr>
            <th>S.No</th>
            <th>Action</th>
            <?php if ($SessionUserId == "1" && $SessionRoleId == "1") { ?>
                <th>Organization Name</th>
            <?php } ?>
            <th>Procedure Name</th>
            <th>Type</th>
            <th>Duration (per day)</th>
            <th>Cost</th>
        </tr>
    </thead>
    <tbody class="text-center">
        <?php
        if ($SessionUserId == "1" && $SessionRoleId == "1") {
            $getProcedures = mysqli_query($conn,
                "SELECT p.*, t.procedure_type_name
                 FROM inp_procedures p
                 LEFT JOIN inp_procedure_type t ON p.procedure_type = t.procedure_type_id
                 WHERE p.status1 = '1'
                 ORDER BY p.procedure_id DESC"
            ) or die(mysqli_error($conn));
        } else {
            $getProcedures = mysqli_query($conn,
                "SELECT p.*, t.procedure_type_name
                 FROM inp_procedures p
                 LEFT JOIN inp_procedure_type t ON p.procedure_type = t.procedure_type_id
                 WHERE p.status1 = '1' AND p.org_id = '$SessionOrgId'
                 ORDER BY p.procedure_id DESC"
            ) or die(mysqli_error($conn));
        }

        $i = 1;
        while ($row = mysqli_fetch_object($getProcedures)) {
        ?>
            <tr>
                <td><?= $i++ ?></td>
                <td>
                    <a href="#" class="has-icon me-3"
                   onclick='editProcedure(
                    "<?= $row->procedure_id ?>",
                    "<?= addslashes($row->procedure_name) ?>",
                    "<?= $row->procedure_duration ?>",
                    "<?= $row->procedure_type ?>",
                    "<?= $row->org_id ?>",
                    "<?= $row->procedure_cost ?>",
                    "<?= htmlspecialchars($row->procedure_description)?>"
                )'>
                       <i class="fa fa-edit fa-lg"></i>
                    </a>
                    <a class="text-danger has-icon" style="cursor:pointer;"
                       onclick="deleteProcedure('<?= $row->procedure_id ?>', '<?= addslashes($row->procedure_name) ?>')">
                       <i class="fa fa-trash fa-lg"></i>
                    </a>
                </td>
                <?php if ($SessionUserId == "1" && $SessionRoleId == "1") { ?>
                    <td><?= getUserNameByOrgId($conn, $row->org_id) ?></td>
                <?php } ?>
                <td><?= $row->procedure_name ?></td>
                <td><?= $row->procedure_type_name ?></td>
                <td><?= $row->procedure_duration ?></td>
                <td><?= $row->procedure_cost ?></td>
            </tr>
        <?php } ?>
    </tbody>
</table>
