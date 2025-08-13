<?php
require_once("../../config/functions.php");
session_start();

$SessionUserId = $_SESSION['security_id'] ?? '';
$SessionRoleId = $_SESSION['role_id'] ?? '';
$SessionOrgId = $_SESSION['org_id'] ?? '';
$CurrentDate = date('Y-m-d');

// Sample query condition — adjust table/columns as per your DB schema
if ($SessionUserId == "1" && $SessionRoleId == "1") {
    $getRoomAllocations = mysqli_query($conn, "
        SELECT r.*
        FROM inp_room_allocation r
        INNER JOIN inp_patient_registration p 
            ON r.patient_id = p.patient_id 
            AND r.application_id = p.appointment_id
        WHERE r.status1 = '1'
          AND p.admission_status = 'Admitted'
        ORDER BY r.room_allocation_id DESC
    ") or die(mysqli_error($conn));
} else {
    $getRoomAllocations = mysqli_query($conn, "
        SELECT r.*
        FROM inp_room_allocation r
        INNER JOIN inp_patient_registration p 
            ON r.patient_id = p.patient_id 
            AND r.application_id = p.appointment_id
        WHERE r.status1 = '1'
          AND r.org_id = '$SessionOrgId'
          AND p.admission_status = 'Admitted'
        ORDER BY r.room_allocation_id DESC
    ") or die(mysqli_error($conn));
}
?>
<div class="table-responsive" style="overflow-x: auto;">
<table class="table" id="tableExport1" style="width:100%;">
    <thead class="text-center">
        <tr>
            <th>S.No</th>
            <th>Action</th>
            <?php if($SessionUserId=="1"){ ?>
            <th>Organization</th>
            <?php } ?>
            <th>Patient ID</th>
            <th>Application Number</th>
            <th>Ward Type</th>
            <th>Allocated Room</th>
            <th>Price</th>
            <th>Start Date</th>
            <th>End Date</th>
            <th>Note</th>
        </tr>
    </thead>
    <tbody class="text-center">
        <?php 
        $i = 1;
        while($row = mysqli_fetch_object($getRoomAllocations)){ ?>
            <tr>
                <td><?=$i++;?></td>
                <td>
                    <a class="has-icon" style="cursor:pointer;" href="#" onclick="editRoomAllocation(
                        '<?=$row->room_allocation_id ?>',
                        '<?= $row->patient_id ?>',
                        '<?= $row->application_id ?>',
                        '<?= htmlspecialchars($row->floor_number) ?>',
                        '<?= htmlspecialchars($row->room_type) ?>',
                        '<?= htmlspecialchars($row->room_number) ?>',
                        '<?= htmlspecialchars($row->bed_number) ?>',
                        '<?= htmlspecialchars($row->bed_type) ?>',
                        '<?= $row->bed_id ?>',
                        '<?= $row->is_upgraded ?>',
                        '<?= $row->amount ?>',
                        '<?= $row->extra_charge ?>',
                        '<?= $row->allocation_start ?>',
                        '<?= $row->allocation_end ?>',
                        '<?= htmlspecialchars($row->ward_name) ?>',
                        '<?= htmlspecialchars($row->note) ?>'
                    )"><i class="fa fa-edit fa-lg"></i></a>
                    &nbsp;&nbsp;
                    <a href="#" class="has-icon danger" style="cursor:pointer;"  onclick="deleteRoomAllocation('<?=$row->room_allocation_id?>', '<?= $row->patient_id ?>','<?= $row->org_id ?>')"><i class="fa fa-trash fa-lg"></i></a>
                </td>
                <?php if($SessionUserId=="1"){ ?>
                <td><?= getUserNameByOrgId($conn, $row->org_id) ?></td>
                <?php } ?>
                <td><?=htmlspecialchars($row->patient_id)?></td>
                <td><?=htmlspecialchars($row->application_id)?></td>
                <td><?= htmlspecialchars($row->ward_type) ?></td>
                <td id="bed-detail-<?= $row->bed_id ?>" data-bed-id="<?= $row->bed_id ?>"></td>
                <td><?=htmlspecialchars($row->amount)?></td>
                <td><?=htmlspecialchars($row->allocation_start)?></td>
                <td><?= (!empty($row->allocation_end) && $row->allocation_end !== '0000-00-00 00:00:00') ? htmlspecialchars($row->allocation_end) : '' ?></td>
                <td><?=htmlspecialchars($row->note)?></td>
            </tr>
        <?php } ?>
    </tbody>
</table>
</div>              