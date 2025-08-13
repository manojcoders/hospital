<?php
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];
?>
<table class="table" id="tableExport1" style="width:100%;">
    <thead class="text-center">
        <tr>
            <th>S.No</th>
            <th>Action</th>
            <?php if ($SessionUserId == "1") { ?>
                <th>Organization</th>
            <?php } ?>
            <th>Application Id</th>
            <th>Patient Id</th>
            <th>Department</th>
            <th>Doctor Name</th>
            <th>Review After</th>
            <th>Remarks</th>
            <th>Prescription Date</th>
            
        </tr>
    </thead>
    <tbody class="text-center">
        <?php
        $addOrgFilter = ($SessionUserId == "1") ? "" : "AND fp.org_id = '$SessionOrgId'";

        $sql = "
            SELECT 
                fp.*,
                dept.departmentName AS department_name,
                d.doctor_name AS doctor_name
            FROM inp_final_prescription fp
            LEFT JOIN department dept
                ON fp.departments = dept.dept_id
                AND fp.org_id = dept.org_id
            LEFT JOIN doctors d
                ON fp.doctor_name = d.doc_id
                AND fp.org_id = d.org_id
            INNER JOIN inp_patient_registration pr
                ON fp.patient_id = pr.patient_id
                AND fp.application_id = pr.appointment_id
            WHERE fp.status1 = '1'
                AND pr.admission_status = 'Admitted'
                $addOrgFilter
            ORDER BY fp.id DESC
        ";

        $getAdminDepartment = mysqli_query($conn, $sql) or die(mysqli_error($conn));
        $i = 1;
        while ($res = mysqli_fetch_object($getAdminDepartment)) {
            $testJson     = addslashes($res->test_details);
            $medicineJson = addslashes($res->medicine_details);
        ?>
            <tr>
                <td><?= $i++; ?></td>
                <td class="text-center">
                    <a class="has-icon text-danger" style="cursor:pointer;"
                       onclick="deleteP('<?= htmlspecialchars($res->id); ?>', '<?= htmlspecialchars($res->patient_id); ?>')">
                        <i class="fa fa-trash fa-lg"></i>
                    </a>
                </td>
                <?php if ($SessionUserId == "1") { ?>
                    <td><?= htmlspecialchars(getUserNameByOrgId($conn, $res->org_id)); ?></td>
                <?php } ?>

                <td><?= htmlspecialchars($res->application_id); ?></td>
                <td><?= htmlspecialchars($res->patient_id); ?></td>
                <td><?= htmlspecialchars($res->department_name ?: '—'); ?></td>
                <td><?= htmlspecialchars($res->doctor_name ?: '—'); ?></td>
                <td><?= htmlspecialchars($res->reviewafter); ?></td>
                <td><?= htmlspecialchars($res->remarks); ?></td>
                <td><?= htmlspecialchars($res->prescriptiondate); ?></td>
                
            </tr>
        <?php } ?>
    </tbody>
</table>
