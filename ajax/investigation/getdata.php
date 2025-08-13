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
        SELECT i.*, d.departmentName
        FROM inp_investigations i
        JOIN department d ON i.department_name = d.dept_id
        INNER JOIN inp_patient_registration p 
            ON i.patient_id = p.patient_id 
            AND i.application_id = p.appointment_id
        WHERE i.status1 = '1'
          AND p.admission_status = 'Admitted'
        ORDER BY i.investigation_id DESC
    ") or die(mysqli_error($conn));
} else {
    $getRoomAllocations = mysqli_query($conn, "
        SELECT i.*, d.departmentName
        FROM inp_investigations i
        JOIN department d ON i.department_name = d.dept_id
        INNER JOIN inp_patient_registration p 
            ON i.patient_id = p.patient_id 
            AND i.application_id = p.appointment_id
        WHERE i.status1 = '1'
          AND p.admission_status = 'Admitted'
          AND i.org_id = '$SessionOrgId'
        ORDER BY i.investigation_id DESC
    ") or die(mysqli_error($conn));
} 
?>

<table class="table" id="tableExport1" style="width:100%;">
<thead class="text-center">
    <tr>
        <th>S.No</th>
        <th>Action</th>
        <?php if($SessionUserId=="1"){ ?>
        <th>Organization</th>
        <?php } ?>
        
        <th>Patient ID</th> <!-- New Column -->
        <th>Application ID</th> <!-- New Column -->
        <th>Department Name</th>
        <th>Test Name</th>
        <th>Charge</th>
        <th>Remarks</th>
        
    </tr>
</thead>
<tbody class="text-center">
<?php 
$i = 1;
while($row = mysqli_fetch_object($getRoomAllocations)){ ?>
    <tr>
        <td><?= $i++; ?></td>
        <td>
            <a class="has-icon" style="cursor:pointer;" href="#" onclick="editPatientInvestigation(
                `<?= $row->investigation_id ?>`,
                `<?= $row->patient_id ?>`,
                `<?= $row->application_id ?>`,
                `<?= $row->department_name ?>`,
                `<?= $row->test_name ?>`,
                `<?= $row->charge ?>`,
                `<?= $row->prescribed_by ?>`,
                `<?= $row->remarks ?>`,
                `<?= $row->inv_id ?>`,
                `<?= $row->inv_id_val ?>`
            )"><i class="fa fa-edit fa-lg"></i></a>

            &nbsp;&nbsp;

            <a href="#" class="has-icon danger" style="cursor:pointer;" onclick="deleteInvestigation(
                '<?= $row->investigation_id ?>',
                '<?= $row->patient_id ?>',
                '<?= $row->org_id ?>'
            )"><i class="fa fa-trash fa-lg"></i></a>
        </td>
        <?php if ($SessionUserId == "1") { ?>
        <td><?= getUserNameByOrgId($conn, $row->org_id) ?></td>
        <?php } ?>

        <td><?= $row->patient_id ?></td> <!-- Patient ID -->
        <td><?= $row->application_id ?></td> <!-- Application ID -->
        <td><?= $row->departmentName ?></td>
        
        <?php
        $testNames = [];
        $testIds = explode(',', $row->test_name);
        foreach ($testIds as $testId) {
            $testId = mysqli_real_escape_string($conn, trim($testId));
            $testQuery = mysqli_query($conn, "SELECT test_name FROM tests WHERE test_id = '$testId' AND org_id = '{$row->org_id}' AND status = '1'");
            if ($testQuery && mysqli_num_rows($testQuery)) {
                $testData = mysqli_fetch_assoc($testQuery);
                $testNames[] = $testData['test_name'];
            } else {
                $testNames[] = "Unknown(ID:$testId)";
            }
        }
        $testNameDisplay = implode(', ', $testNames);
        ?>
        <td><?= $testNameDisplay ?></td>

        <td><?= $row->charge ?></td>
        <td><?= $row->remarks ?></td>
        
    </tr>
<?php } ?>
</tbody>
</table>
                    