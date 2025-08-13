<?php
require_once "../../config/functions.php";

$SessionUserId = $_SESSION["security_id"];
$SessionRoleId = $_SESSION["role_id"];
$SessionOrgId = $_SESSION["org_id"];
?>



<div class="card-body" id="showSchemeData">
    <div class="col-12 col-md-12 table-responsive">
        <table class="table" id="tableExport1" style="width:100%;">
            <thead class="text-center">
                <tr id="schemeRow">
                    <th> S.No </th>
                    <?php if ($SessionUserId == "1") { ?>
                        <th> Organization </th>
                    <?php } ?>
                    <th> Action </th>
                    <th> Patient ID</th>
                    <th> Application ID </th>
                    <th> Test Name </th>
                    <th> Test Date </th>
                    <th> Result </th>
                    <th> Normal Range </th>

                </tr>
            </thead>
            <tbody>
                <?php
                // $addorgid = " AND org_id='$SessionOrgId'";
                
                // if ($SessionUserId == "1") {
                //     $addorgid = "";
                // }
                    $getTestReports = mysqli_query(
                        $conn,
                        "SELECT t.* 
                        FROM inp_testreports t
                        INNER JOIN inp_patient_registration p 
                            ON t.patient_id = p.patient_id 
                            AND t.application_id = p.appointment_id
                        WHERE t.status1 = '1' 
                        AND p.admission_status = 'Admitted'"
                    ) or die(mysqli_error($conn));
                $i = 1;
                while (
                    $testReport = mysqli_fetch_object(
                        $getTestReports
                    )
                ) { 
                    $testName = '';
                    if (!empty($testReport->test_name)) {
                        $testId = mysqli_real_escape_string($conn, $testReport->test_name);
                        $testQuery = mysqli_query($conn, "SELECT test_name FROM tests WHERE test_id = '$testId' LIMIT 1");
                        if ($testRow = mysqli_fetch_assoc($testQuery)) {
                            $testName = $testRow['test_name'];
                        }
                    }
                ?>
                    <tr class="text-center">
                        <td> <?= $i++ ?> </td>

                        <?php if ($SessionUserId == "1") { ?>
                            <td> <?= getUserNameByOrgId(
                                $conn,
                                $testReport->org_id
                            ) ?> </td>
                        <?php } ?>

                        <td class="text-center">
                            <a class="has-icon me-3" style="cursor:pointer;" onclick='editTestReports(
                                    `<?= $testReport->testreport_id ?>`,
                                    `<?= $testReport->org_id ?>`,
                                    `<?= $testReport->patient_id ?>`,
                                    `<?= $testReport->application_id ?>`,
                                    `<?= addslashes($testReport->test_name) ?>`,
                                    `<?= $testReport->test_date ?>`,
                                    `<?= addslashes($testReport->result) ?>`,
                                    `<?= addslashes($testReport->normal_range) ?>`,
                                    `<?= addslashes($testReport->investigation_number) ?>`,
                                    `<?= addslashes($testReport->unit) ?>`,
                                    `<?= addslashes($testReport->lab_technician) ?>`,
                                    `<?= addslashes($testReport->remarks) ?>`
                                )'>
                                <i class="fa fa-edit fa-lg"></i>
                            </a>
                            <a class="has-icon text-danger" style="cursor:pointer;"
                                onclick="deleteTestReport(`<?= $testReport->testreport_id ?>`)">
                                <i class="fa fa-trash fa-lg"></i>
                            </a>
                        </td>

                        <td> <?= $testReport->patient_id ?> </td>
                        <td> <?= $testReport->application_id ?> </td>
                        <td><?= htmlspecialchars($testName) ?></td>
                        <td> <?= $testReport->test_date ?> </td>
                        <td> <?= $testReport->result ?> </td>
                        <td> <?= $testReport->normal_range ?> </td>

                    </tr>
                <?php }
                ?>
            </tbody>
        </table>

    </div>
</div>