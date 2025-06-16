<?php
require_once("../../config/functions.php");
session_start();

$SessionUserId = $_SESSION['security_id'] ?? '';
$SessionRoleId = $_SESSION['role_id'] ?? '';
$SessionOrgId = $_SESSION['org_id'] ?? '';
$CurrentDate = date('Y-m-d');

// Sample query condition — adjust table/columns as per your DB schema
if($SessionUserId == "1" && $SessionRoleId == "1"){
    $getRoomAllocations = mysqli_query($conn, "SELECT * FROM inp_room_allocation WHERE  allocation_status='1'  ORDER BY room_allocation_id DESC") or die(mysqli_error($conn));
} else {
    $getRoomAllocations = mysqli_query($conn, "SELECT * FROM inp_room_allocation WHERE  allocation_status='1' AND org_id='$SessionOrgId' ORDER BY room_allocation_id DESC") or die(mysqli_error($conn));
}

 
?>

<table class="table" id="tableExport1" style="width:100%;">
    <thead class="text-center">
        <tr>
            <th>S.No</th>
            <?php if($SessionUserId=="1"){ ?>
            <th>Organization</th>
            <?php } ?>
            <th>Action</th>
            <th>Allocated Room</th>
            <th>Start Date</th>
            <th>End Date</th>
        </tr>
    </thead>
    <tbody class="text-center">
        <?php 
        $i = 1;
        while($row = mysqli_fetch_object($getRoomAllocations)){ ?>
            <tr>
                <td><?=$i++;?></td>

                <?php if($SessionUserId=="1"){ ?>
                <td><?= getUserNameByOrgId($conn, $row->org_id) ?></td>
                <?php } ?>
                <td>
                    <a href="#" onclick="editRoomAllocation(
                        '<?=$row->room_allocation_id ?>',
                        '<?= $row->patient_id ?>',
                        '<?= $row->application_id ?>',
                        '<?= $row->previousroom ?>',
                        '<?= htmlspecialchars($row->floor_number) ?>',
                        '<?= htmlspecialchars($row->room_type) ?>',
                        '<?= htmlspecialchars($row->room_number) ?>',
                        '<?= htmlspecialchars($row->bed_number) ?>',
                        '<?= htmlspecialchars($row->bed_type) ?>',
                        '<?= $row->bed_id ?>',
                        '<?= htmlspecialchars($row->scheme_type) ?>',
                        '<?= $row->is_upgrade ?>',
                        '<?= $row->extra_charge ?>',
                        '<?= htmlspecialchars($row->final_room) ?>',
                        '<?= htmlspecialchars($row->previousroom) ?>',
                        '<?= $row->allocation_start ?>',
                        '<?= $row->allocation_end ?>',
                        '<?= htmlspecialchars($row->ward_name) ?>',
                        '<?= htmlspecialchars($row->note) ?>'
                    )"><i class="fa fa-edit fa-lg"></i></a>
                    &nbsp;&nbsp;
                    <a href="#" class="text-danger" onclick="deleteRoomAllocation('<?=$row->room_allocation_id?>', '<?= $row->patient_id ?>','<?= $row->org_id ?>')"><i class="fa fa-trash fa-lg"></i></a>
                </td>
                <td id="bed-detail-<?= $row->bed_id ?>" data-bed-id="<?= $row->bed_id ?>"></td>
                <td><?=htmlspecialchars($row->allocation_start)?></td>
                <td><?=htmlspecialchars($row->allocation_end)?></td>
            </tr>
        <?php } ?>
    </tbody>
</table>
                    