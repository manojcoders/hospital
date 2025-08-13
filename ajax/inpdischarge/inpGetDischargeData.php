<?php
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];

$org_id = isset($_GET['org_id']) ? mysqli_real_escape_string($conn, $_GET['org_id']) : $SessionOrgId;
?>

<table class="table" id="tableExport1" style="width:100%;">
    <thead class="text-center">
        <tr>
            <th>S.No</th>
            <th>Action</th>
            <th>Application Id</th>
            <th>Patient Id</th>
            <th>Discharge Date</th>
            <th>Follow-Up Date</th>
            <th>Approved By</th>
            <th>Scheme Approval Status</th>
            <th>Scheme Approval Date</th>
            <th>Remarks</th>
        </tr>
    </thead>
    <tbody class="text-center">
    <?php
    $addorgid = ($SessionUserId == "1") ? "" : " AND org_id='" . mysqli_real_escape_string($conn, $org_id) . "'";
    
    $getDischargeData = mysqli_query($conn, 
    "SELECT d.*, doc.doctor_name 
     FROM inp_discharge d
     LEFT JOIN doctors doc ON d.discharged_by = doc.doc_id
     WHERE d.status1='1'
     ORDER BY d.discharge_id DESC;"
) or die(mysqli_error($conn));
    
    $i = 1;
    while ($resDischargeData = mysqli_fetch_object($getDischargeData)):
    ?>
        <tr>
            <td><?= $i++; ?></td>
            <td class="text-center">
                <a class="has-icon me-3" style="cursor:pointer;"
                 onclick="editDischargeData(
                    '<?= $resDischargeData->discharge_id ?>',
                    '<?= addslashes($resDischargeData->application_id) ?>', 
                    '<?= addslashes($resDischargeData->patient_id) ?>', 
                    '<?= addslashes($resDischargeData->discharge_date) ?>', 
                    '<?= addslashes($resDischargeData->follow_up_date) ?>',
                    '<?= addslashes($resDischargeData->scheme_processed_date) ?>', 
                    '<?= addslashes($resDischargeData->scheme_bill_status) ?>',
                    '<?= addslashes($resDischargeData->department_id) ?>', // department_id as 8th parameter
                    '<?= addslashes($resDischargeData->discharged_by) ?>', // doctor_id as 9th parameter
                    '<?= addslashes($resDischargeData->treatment_summary ?? '') ?>', 
                    '<?= addslashes($resDischargeData->refered_hospital ?? '') ?>', 
                    '<?= addslashes($resDischargeData->scheme_approval ?? '') ?>', 
                    '<?= addslashes($resDischargeData->doctor_approval ?? '') ?>', 
                    '<?= addslashes($resDischargeData->org_id ?? '') ?>',
                    '<?= addslashes($resDischargeData->follow_up_instructions ?? '') ?>', 
                    '<?= addslashes($resDischargeData->remarks ?? '') ?>'
                )">
                    <i class="fa fa-edit fa-lg"></i> 
                </a>
                <a class="has-icon text-danger" style="cursor:pointer;"
                   onclick="deleteDischargeData('<?= $resDischargeData->discharge_id ?>', '<?= addslashes($resDischargeData->patient_id) ?>')">
                    <i class="fa fa-trash fa-lg"></i> 
                </a>
            </td>
            <td><?= htmlspecialchars($resDischargeData->application_id) ?></td>
            <td><?= htmlspecialchars($resDischargeData->patient_id) ?></td>
            <td><?= htmlspecialchars($resDischargeData->discharge_date) ?></td>
            <td><?= htmlspecialchars($resDischargeData->follow_up_date) ?></td>
            <td><?= htmlspecialchars($resDischargeData->doctor_name) ?></td>
            <td><?= htmlspecialchars($resDischargeData->scheme_bill_status) ?></td>
            <td><?= htmlspecialchars($resDischargeData->scheme_processed_date) ?></td>
            <td><?= htmlspecialchars($resDischargeData->remarks) ?></td>
        </tr>
    <?php endwhile; ?>
    </tbody>                            
</table>