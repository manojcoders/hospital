<?php
require_once("../../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];

$startDate = $_POST['startdate'] ?? '';
$endDate = $_POST['enddate'] ?? '';
$orgid = $_POST['org_id'] ?? $SessionOrgId;

// Set date filter
if ($startDate && $endDate) {
    $dateCondition = "f.prescriptiondate BETWEEN '$startDate' AND '$endDate'";
} elseif ($startDate) {
    $dateCondition = "f.prescriptiondate >= '$startDate'";
} elseif ($endDate) {
    $dateCondition = "f.prescriptiondate <= '$endDate'";
} else {
    $today = date('Y-m-d');
    $dateCondition = "f.prescriptiondate = '$today'";
}

// Build query using patient_id join
$query = "
    SELECT 
        f.id AS prescription_id,
        f.patient_id,
        f.application_id,
        f.org_id,
        f.prescriptiondate,
        p.patient_registration_id,
        p.full_name,
        p.age,
        p.gender,
        p.mobile_number,
        p.appointment_id
    FROM 
        inp_final_prescription f
    INNER JOIN 
        inp_patient_registration p 
        ON f.patient_id = p.patient_id AND f.org_id = p.org_id
    WHERE 
        f.status1 = '1' 
        AND p.status1 = '1'
        AND $dateCondition
        AND f.org_id = '1'
";


// Apply organization restriction
if ($SessionUserId != "1" || $SessionRoleId != "1") {
    $query .= " AND f.org_id = '$SessionOrgId'";
} elseif (!empty($orgid)) {
    $query .= " AND f.org_id = '$orgid'";
}

$query .= " ORDER BY f.id DESC";

$result = mysqli_query($conn, $query);
?>

<!-- HTML Table -->
<table class="table table-bordered" id="prescriptionTable">
    <thead class="text-center">
        <tr>
            <th>S.No</th>
            <th>Actions</th>
            <?php if ($SessionUserId == "1" && $SessionRoleId == "1") { ?>
                <th>Organization</th>
            <?php } ?>
            <th>Patient Name</th>
            <th>Application ID</th>
            <th>Patient ID</th>
            <th>Age</th>
            <th>Gender</th>
            <th>Date</th>
            <th>Mobile</th>
        </tr>
    </thead>
    <tbody class="text-center">
        <?php
        $i = 1;
        while ($row = mysqli_fetch_assoc($result)) {
        ?>
            <tr>
                <td><?= $i++ ?></td>
                <td>
                    <button class="btn btn-sm btn-primary" 
                        onclick="window.open('inp_patientprescription.php?ItemId=<?= $row['prescription_id'] ?>&OrgID=<?= $row['org_id'] ?>&PatientID=<?= $row['patient_id'] ?>', '_blank')">
                        Print
                    </button>
                </td>
                <?php if ($SessionUserId == "1" && $SessionRoleId == "1") { ?>
                    <td><?= htmlspecialchars($row['organization_name']) ?></td>
                <?php } ?>
                <td><?= htmlspecialchars($row['full_name']) ?></td>
                <td><?= htmlspecialchars($row['application_id']) ?></td>
                <td><?= htmlspecialchars($row['patient_id']) ?></td>
                <td><?= htmlspecialchars($row['age']) ?></td>
                <td><?= htmlspecialchars($row['gender']) ?></td>
                <td><?= htmlspecialchars($row['prescriptiondate']) ?></td>
                <td><?= htmlspecialchars($row['mobile_number']) ?></td>
            </tr>
        <?php } ?>
    </tbody>
</table>
