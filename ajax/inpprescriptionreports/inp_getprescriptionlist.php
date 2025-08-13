<?php
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];

$startDate = $_POST['start_date'] ?? '';
$endDate = $_POST['end_date'] ?? '';
$orgid = $_POST['org_id'] ?? $SessionOrgId;
$appoint_unicode = $_POST['appoint_unicode'] ?? '';
$appoint_register_id = $_POST['appoint_register_id'] ?? '';

// ✅ Build filter conditions
$where = "l.status1 = '1'";

// Apply organization filter (for non-super admin)
if ($SessionUserId != "1") {
    $where .= " AND l.org_id = '$orgid'";
}

// Apply application ID filter
if (!empty($appoint_register_id)) {
    $where .= " AND l.application_id = '$appoint_register_id'";
}

// Apply patient ID filter
if (!empty($appoint_unicode)) {
    $where .= " AND l.patient_id = '$appoint_unicode'";
}

// Apply date filter (based on created_at)
if (!empty($startDate)) {
    $effectiveEndDate = !empty($endDate) ? $endDate : date('Y-m-d');
    $where .= " AND DATE(l.created_at) BETWEEN '$startDate' AND '$effectiveEndDate'";
}

// ✅ Final query with all filters
$query = "
    SELECT 
        l.*, 
        p.prescribed_on,
        d.dosages,
        ip.intake_name,
        t.time AS times
    FROM inp_prescription_list l
    LEFT JOIN inp_prescription p ON l.prescription_id = p.prescription_id
    LEFT JOIN dosage d ON l.dosage = d.dosage_id
    LEFT JOIN in_take_period ip ON l.intake_period = ip.intake_id
    LEFT JOIN times t ON l.time = t.time_id
    WHERE $where
    ORDER BY l.prescription_id DESC
";

$result = mysqli_query($conn, $query) or die(mysqli_error($conn));
?>

<table class="table" id="tableExport1" style="width:100%;">
    <thead class="text-center">
        <tr>
            <th>S.No</th>
            <th>Patient ID</th>
            <th>Application No</th>
            <th>Medicine Name</th>
            <th>Medicine Price</th>
            <th>Dosage</th>
            <th>Unit</th>
            <th>Intake Period</th>
            <th>Time</th>
            <th>Duration (Days)</th>
            <th>Route</th>
            <th>Medicine Status</th>
            <th>Instructions</th>
            <th>Prescription Date</th>
        </tr>
    </thead>
    <tbody class="text-center">
        <?php $i = 1; while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?= $i++ ?></td>
            <td><?= htmlspecialchars($row['patient_id']) ?></td>
            <td><?= htmlspecialchars($row['application_id']) ?></td>
            <td><?= htmlspecialchars($row['medicine_name']) ?></td>
            <td><?= htmlspecialchars($row['price']) ?></td>
            <td><?= htmlspecialchars($row['dosages']) ?></td>
            <td><?= htmlspecialchars($row['unit']) ?></td>
            <td><?= htmlspecialchars($row['intake_name']) ?></td>
            <td><?= htmlspecialchars($row['times']) ?></td>
            <td><?= htmlspecialchars($row['duration_days']) ?></td>
            <td><?= htmlspecialchars($row['route']) ?></td>
            <td><?= htmlspecialchars($row['medicine_status']) ?></td>
            <td><?= htmlspecialchars($row['instructions']) ?></td>
            <td><?= htmlspecialchars($row['prescribed_on']) ?></td>
        </tr>
        <?php } ?>
    </tbody>
</table>
