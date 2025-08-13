<?php
require_once("../../config/functions.php");
session_start();

$SessionUserId = $_SESSION['security_id'] ?? '';
$SessionRoleId = $_SESSION['role_id'] ?? '';
$SessionOrgId = $_SESSION['org_id'] ?? '';

$start_date = $_POST['start_date'] ?? '';
$end_date = $_POST['end_date'] ?? '';
$orgId = $_POST['org_id'] ?? $SessionOrgId;
$appoint_unicode = $_POST['appoint_unicode'] ?? '';
$appoint_register_id = $_POST['appoint_register_id'] ?? '';

// ✅ Build WHERE clause
$where = "status1='1'";

// Org restriction for non-super admin
if ($SessionUserId != "1" || $SessionRoleId != "1") {
    $where .= " AND org_id = '$orgId'";
}

// Apply patient & appointment filters
if (!empty($appoint_unicode)) {
    $where .= " AND patient_id = '$appoint_unicode'";
}
if (!empty($appoint_register_id)) {
    $where .= " AND application_id = '$appoint_register_id'";
}

// Date range filtering
if (!empty($start_date)) {
    $effectiveEndDate = !empty($end_date) ? $end_date : date('Y-m-d');
    $where .= " AND DATE(created_at) BETWEEN '$start_date' AND '$effectiveEndDate'";
}

// ✅ Final Query using filters
$getRoomAllocations = mysqli_query($conn, "
    SELECT * FROM inp_room_allocation
    WHERE $where
    ORDER BY room_allocation_id DESC
") or die(mysqli_error($conn));
?>

<table class="table" id="tableExport1" style="width:100%;">
    <thead class="text-center">
        <tr>
            <th>S.No</th>
            <?php if($SessionUserId == "1"){ ?>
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
        while ($row = mysqli_fetch_object($getRoomAllocations)) { ?>
            <tr>
                <td><?= $i++; ?></td>
                <?php if ($SessionUserId == "1") { ?>
                    <td><?= getUserNameByOrgId($conn, $row->org_id) ?></td>
                <?php } ?>
                <td><?= htmlspecialchars($row->patient_id) ?></td>
                <td><?= htmlspecialchars($row->application_id) ?></td>
                <td><?= htmlspecialchars($row->ward_type) ?></td>
                <td id="bed-detail-<?= $row->bed_id ?>" data-bed-id="<?= $row->bed_id ?>"></td>
                <td><?= htmlspecialchars($row->amount) ?></td>
                <td><?= htmlspecialchars($row->allocation_start) ?></td>
                <td><?= (!empty($row->allocation_end) && $row->allocation_end !== '0000-00-00 00:00:00') ? htmlspecialchars($row->allocation_end) : '' ?></td>
                <td><?= htmlspecialchars($row->note) ?></td>
            </tr>
        <?php } ?>
    </tbody>
</table>
