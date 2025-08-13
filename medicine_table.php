<?php
require_once("config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionOrgId = $_SESSION['org_id'];

if ($SessionUserId == "1") {
    $query = "SELECT * FROM inp_prescription_list 
              WHERE status1 = '1' 
              ORDER BY prescription_id DESC";
} else {
    $query = "SELECT * FROM inp_prescription_list 
              WHERE status1 = '1' AND org_id = '$SessionOrgId' 
              ORDER BY prescription_id DESC";
}

$result = mysqli_query($conn, $query);
?>

<!-- Medicine Table -->
<table class="table" id="tableExportP" style="width:100%;">
    <thead class="text-center">
        <tr>
            <th>S.No</th>
          
            <th>Medicine Name</th>
            <th>Dosage</th>
            <th>Unit</th>
            <th>Intake Period</th>
            <th>Time</th>
            <th>Duration (Days)</th>
            <th>Route</th>
            <!-- <th>Prescribed On</th> -->
            <th>Instructions</th>
            <!-- <th>Status</th> -->
            <!-- <th>Created By</th>
            <th>Modified By</th> -->
            <!-- <th>Created At</th>
            <th>Updated At</th>
            <th>Org ID</th> -->
            <th>Actions</th>
        </tr>
    </thead>
    <tbody class="text-center">
        <?php $i = 1; while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?= $i++ ?></td>

            <td><?= htmlspecialchars($row['medicine_name']) ?></td>
            <td><?= htmlspecialchars($row['dosage']) ?></td>
            <td><?= htmlspecialchars($row['unit']) ?></td>
            <td><?= htmlspecialchars($row['intake_period']) ?></td>
            <td><?= htmlspecialchars($row['time']) ?></td>
            <td><?= htmlspecialchars($row['duration_days']) ?></td>
            <td><?= htmlspecialchars($row['route']) ?></td>
            <!-- <td><?= htmlspecialchars($row['prescribed_on']) ?></td> -->
            <td><?= htmlspecialchars($row['instructions']) ?></td>
            <!-- <td><?= htmlspecialchars($row['medicine_status']) ?></td> -->
            <!-- <td><?= htmlspecialchars($row['created_by']) ?></td>
            <td><?= htmlspecialchars($row['modified_by']) ?></td>
            <td><?= htmlspecialchars($row['created_at']) ?></td>
            <td><?= htmlspecialchars($row['updated_at']) ?></td> -->
            <!-- <td><?= htmlspecialchars($row['org_id']) ?></td> -->
            <td>

           <a class="has-icon" style="cursor:pointer;margin-right: 20px;" 
    onclick="editMedicine(
        '<?= $row['prescription_id'] ?>',
        '<?= $row['id'] ?>',
        '<?= htmlspecialchars($row['patient_id'], ENT_QUOTES) ?>',
        '<?= htmlspecialchars($row['application_id'], ENT_QUOTES) ?>',
        '<?= htmlspecialchars($row['medicine_name'], ENT_QUOTES) ?>',
        '<?= htmlspecialchars($row['dosage'], ENT_QUOTES) ?>',
        '<?= htmlspecialchars($row['unit'], ENT_QUOTES) ?>',
        '<?= htmlspecialchars($row['intake_period'], ENT_QUOTES) ?>',
        '<?= htmlspecialchars($row['time'], ENT_QUOTES) ?>',
        '<?= htmlspecialchars($row['duration_days'], ENT_QUOTES) ?>',
        '<?= htmlspecialchars($row['route'], ENT_QUOTES) ?>',
        '<?= htmlspecialchars($row['instructions'], ENT_QUOTES) ?>',
        '<?= htmlspecialchars($row['org_id'], ENT_QUOTES) ?>'

    )">
    <i class="fa fa-edit fa-lg"></i>
</a>

             <a class="has-icon text-danger" style="cursor:pointer;" 
                 onclick="deleteMedicine('<?= $row['id'] ?>')">
               <i class="fa fa-trash fa-lg"></i>
            </a>
              
            </td>
        </tr>
        <?php } ?>
    </tbody>
</table>