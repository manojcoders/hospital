<?php
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];
?>

<style>
    .reportsFile {
        width: 150px;
        height: 150px;
        margin-left: 20px;
        overflow: hidden;
    }

    .viewReports {
        margin-left: 60px;
        margin-top: 25px;
    }

    .file-preview {
        margin-bottom: 20px;
        border: 1px solid #ccc;
        padding: 10px;
        display: inline-block;
        border-radius: 10px;
        text-align: center;
        max-width: 200px;
        min-height: 260px;
        background-color: #f9f9f9;
    }

    .pages {
        max-width: 700vw;
        margin-left: 200px;
        margin-right: 200px;
    }

    .table {
        width: 100%;
        border-collapse: collapse;
        border-spacing: 0;
        margin-bottom: 20px;
    }

    table th,
    table td {
        text-align: left;
        padding: 20px;
    }

    table th {
        padding: 5px 20px;
        color: #5D6975;
        border-bottom: 1px solid #C1CED9;
        white-space: nowrap;
        font-weight: normal;
    }

    table td.unit,
    table td.qty,
    table td.total {
        font-size: 1.2em;
        text-align: center;
    }

    table td.grand {
        border-top: 1px solid #5D6975;
    }

    .center-vertically {
        vertical-align: middle;
    }

    .text {
        margin-right: 600px;
    }
</style>

<div class="pages">
            <?php
            $appointmentId = $_POST['appoint_register_id'];
            $patientId = $_POST['appoint_unicode'];
            $investigationNumber = $_POST['investigationNumber'];
            $org_id = $_POST['org_id'];

            $getOrganizationAddress = mysqli_query($conn, "SELECT * FROM organization WHERE status='1' AND org_id='$org_id'") or die(mysqli_error($conn));
            $resOrganizationAddress = mysqli_fetch_object($getOrganizationAddress);

            $getpatientData = mysqli_query($conn, "SELECT * FROM inp_patient_registration WHERE status1='1' AND patient_id='$patientId' AND org_id='$org_id' ORDER BY patient_id DESC LIMIT 1") or die(mysqli_error($conn));
            $respatientData = mysqli_fetch_object($getpatientData);

            $getappoint = mysqli_query($conn, "SELECT * FROM inp_testreports WHERE status1='1' AND application_id='$appointmentId' AND org_id='$org_id'");
            $resAppointmentData = mysqli_fetch_object($getappoint);


            $getroomallocation = mysqli_query($conn, "SELECT * FROM inp_room_allocation WHERE status1='1' AND patient_id='$patientId' AND org_id='$org_id'ORDER BY patient_id DESC LIMIT 1") or die(mysqli_error($conn));
            $resroomallocation = mysqli_fetch_object($getroomallocation);

            $getdischarge = mysqli_query($conn, "SELECT * FROM inp_discharge WHERE status1='1' AND patient_id='$patientId'  AND org_id='$org_id'ORDER BY patient_id DESC LIMIT 1") or die(mysqli_error($conn));
            $resdischarge = mysqli_fetch_object($getdischarge);

            $getbillData = mysqli_query($conn, "SELECT * FROM inp_billing WHERE status1='1' AND patient_id='$patientId'  AND org_id='$org_id' ORDER BY patient_id DESC LIMIT 1") or die(mysqli_error($conn));
            $resbillData = mysqli_fetch_object($getbillData);

            

            $getdoctor = mysqli_query($conn, "SELECT * FROM doctors WHERE status='1' AND org_id='$org_id' And doc_id='$respatientData->doctor_in_charge'") or die(mysqli_error($conn));
            $resdoctor = mysqli_fetch_object($getdoctor);

            $getdepartment = mysqli_query($conn, "SELECT * FROM department WHERE status='1' AND org_id='$org_id' AND dept_id='$respatientData->department' ") or die(mysqli_error($conn));
            $resdepartment = mysqli_fetch_object($getdepartment);
            $getbed = mysqli_query($conn, "SELECT * FROM inp_beds WHERE status='1' AND bed_id='$resroomallocation->bed_id' AND org_id='$org_id'") or die(mysqli_error($conn));
            $resbed = mysqli_fetch_object($getbed);
            $getbed1 = mysqli_query($conn,"SELECT * FROM inp_bed_no WHERE status='1' AND bed_no_id='$resbed->bed_no_id' AND org_id='$org_id'") or die (mysqli_error($conn));
            $resbed1 = mysqli_fetch_object($getbed1);

            $getward = mysqli_query($conn, "SELECT * FROM inp_wards WHERE status='1' AND ward_id='$resbed->ward_id' AND org_id='$org_id'") or die(mysqli_error($conn));
            $resward = mysqli_fetch_object($getward);
            
            $getroom= mysqli_query($conn, "SELECT * FROM inp_room_no WHERE status='1' AND room_no_id='$resbed->room_no_id' AND org_id='$org_id'") or die(mysqli_error($conn));
            $resroom = mysqli_fetch_object($getroom);

            $getfloor = mysqli_query($conn,"SELECT * FROM inp_floor WHERE status='1' AND floor_id='$resbed->floor_id' AND org_id='$org_id'") or die(mysqli_error($conn));
            $resfloor = mysqli_fetch_object($getfloor);

            // $getcategory = mysqli_query($conn, "SELECT * FROM inp_category WHERE status1='1' AND category_id='$respatientData->patient_category' AND org_id='$org_id'") or die(mysqli_error($conn));
            // $rescategory = mysqli_fetch_object($getcategory);
            
             
            ?>
    <div class="container-fluid px-3 pt-3" style="font-family: 'Segoe UI', sans-serif; font-size: 14px;">
        <div class="row align-items-start">
            <div class="col-sm-12 col-lg-4 pb-2">
                <?php
                $uploadDir = __DIR__ . '/../../organisation_images/';
                $getLogoQuery = "SELECT logo FROM organization WHERE org_id = '$org_id' AND status = '1'";
                $result = mysqli_query($conn, $getLogoQuery);

                if ($result) {
                    $org = mysqli_fetch_assoc($result);
                    $logoFileName = $org['logo'];
                    $logoPath = $uploadDir . $logoFileName;
                    if (!empty($logoFileName) && file_exists($logoPath)) {
                        echo '<img alt="Organization Logo" src="organisation_images/' . $logoFileName . '" style="margin-top: 20px;">';
                    } else {
                        echo '<img alt="Organization Logo" src="assets/img/h360.png" style="margin-top: 20px; width: 100px; margin-right: 20px;">';
                    }
                } else {
                    echo '<img alt="Organization Logo" src="assets/img/h360.png" style="margin-top: 20px; width: 100px; margin-right: 20px;">';
                }
                ?>
            </div>
            <div class="col-sm-12 col-lg-8">
                <h3><b>DR. <?= $resdoctor->doctor_name ?></b></h3>
                <span><?= $resOrganizationAddress->address ?></span>
            </div>
        </div>
        <div class="row mt-3">
            <!-- Profile Image + Name -->
            <div class="col-5  align-items-start mb-5">

                <div style="font-weight: 600;"><strong><?= strtoupper($respatientData->full_name) ?></strong></div>
                <div class="mt-3"><strong><?= strtoupper($respatientData->gender) ?> | <?= $respatientData->age ?> YRS</strong></div>
                <div><strong>APP ID :</strong> <?= $respatientData->appointment_id ?></div>
                <div><strong>PAT ID :</strong> <?= $respatientData->patient_id ?></div>
                <div class="mt-2"><i class="bi bi-geo-alt-fill me-1"></i><strong><?= ''.strtoupper($resfloor->floor_name).'/'.strtoupper($resward->ward_name).'/'.strtoupper($resroom->room_no_name).'/'.strtoupper($resbed1->bed_no_name) ?></strong>
            </div>

            </div>
                <?php
                $admission_ts = strtotime($respatientData->admission_date);
                $pdd_ts = strtotime($resdischarge->discharge_date);
                $los = 0;
                if ($admission_ts && $pdd_ts && $pdd_ts > $admission_ts) {
                    $los = floor(($pdd_ts - $admission_ts) / (60 * 60 * 24));
                }
                ?>
            <!-- Admission, Doctor, LOS -->
            <div class="col-7 text-start mt-3 mt-md-0 ps-5 pe-0">
                <div style="font-size: 13px;">
                    <span class="badge bg-light border text-dark"><strong>Length Of Stay :- <?= $los ?> days</strong></span>
                </div>
                <div class="mt-2">
                    <div><strong>Admission Date :-</strong> <?= $respatientData->admission_date ?></div>
                    <div>
                       
                        <strong>Probable Discharge Date:-</strong> <?= $resdischarge->discharge_date ?>
                    </div>
                    <div>
                        <strong>Doctor :-</strong>
                        <?= strtoupper($resdoctor->doctor_name) . " (" . strtoupper($resdepartment->departmentName) . ")" ?>
                    </div>
                    <!-- <div class="mt-2"><strong>Category :</strong> <?= strtoupper($rescategory->category_name) ?></div> -->
                </div>
            </div>
        </div>
    </div>




    <div class="row border-bottom mb-5">
        <table style="width: 100%;">
            <thead class="text-center">
                <tr>
                    <th><b>S.No</b></th>
                    <th><b>Performed Date</b></th>
                    <th><b>Test</b></th>
                    <th><b>Amount</b></th>
                </tr>
            </thead>
            <tbody class="text-center">
                <?php
                $getappoint1 = mysqli_query($conn, "
                    SELECT created_at, test_name 
                    FROM inp_testreports 
                    WHERE status1 = '1' 
                    AND application_id = '$appointmentId' 
                    AND patient_id = '$patientId' 
                    AND investigation_number = '$investigationNumber' 
                    AND org_id = '$org_id'
                ");

                $i = 1;
                $totalAmount = 0;
                while ($res = mysqli_fetch_object($getappoint1)) {
                    $testId = $res->test_name; 
                    $createdDate = $res->created_at;

                    // Fetch test name from `tests` table using ID
                    $getTestName = mysqli_query($conn, "SELECT test_name FROM tests WHERE test_id = '$testId' LIMIT 1");
                    $testRow = mysqli_fetch_object($getTestName);

                    // Fetch amount from inp_investigations using all matching conditions
                    $getAmount = mysqli_query($conn, "
                        SELECT charge 
                        FROM inp_investigations 
                        WHERE patient_id = '$patientId' 
                        AND application_id = '$appointmentId' 
                        AND inv_id = '$investigationNumber' 
                        AND test_name = '$testId' 
                        AND org_id = '$org_id' 
                        LIMIT 1
                    ");
                    $amountRow = mysqli_fetch_object($getAmount);
                    $amount = $amountRow->charge ?? 0;

                    $totalAmount += $amount;

                    ?>
                    <tr>
                        <td><?= $i++ ?></td>
                        <td><?= date('d-m-Y h:i:s A', strtotime($createdDate)) ?></td>
                        <td><?= htmlspecialchars($testRow->test_name ?? 'N/A') ?></td>
                        <td>Rs. <?= number_format($amount, 2) ?> /-</td>
                    </tr>
                <?php }

                if ($i === 1) {
                    echo "<tr><td colspan='4'>No test data found.</td></tr>";
                } else { ?>
                    <tr>
                        <td colspan="3"><b>Total</b></td>
                        <td><b>Rs. <?= number_format($totalAmount, 2) ?> /-</b></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>

    </div>

    <div class="row border-bottom mb-5">
        <table style="width: 100%;">
            <thead class="text-center">
                <tr>
                    <th><b>S.No</b></th>
                    <th><b>Test Name</b></th>
                    <th><b>Result</b></th>
                    <th><b>Normal Range</b></th>
                    <th><b>Attachment</b></th>
                </tr>
            </thead>
            <tbody class="text-center">
                <?php
                $query = mysqli_query($conn, "
                    SELECT test_name, result, normal_range, file_url 
                    FROM inp_testreports 
                    WHERE status1 = '1' 
                    AND patient_id = '$patientId' 
                    AND application_id = '$appointmentId' 
                    AND investigation_number = '$investigationNumber' 
                    AND org_id = '$org_id'
                ");

                $i = 1;
                while ($row = mysqli_fetch_object($query)) {
                    $testId = $row->test_name;
                    $testName = 'N/A';
                    $testQuery = mysqli_query($conn, "SELECT test_name FROM tests WHERE test_id = '$testId' LIMIT 1");
                    if ($testRow = mysqli_fetch_object($testQuery)) {
                        $testName = $testRow->test_name;
                    }

                    $result = $row->result ?? '';
                    $normalRange = $row->normal_range ?? '';
                    $attachments = explode(',', $row->file_url ?? '');

                    echo "<tr >";
                    echo "<td>" . $i++ . "</td>";
                    echo "<td>" . htmlspecialchars($testName) . "</td>";
                    echo "<td>" . htmlspecialchars($result) . "</td>";
                    echo "<td>" . htmlspecialchars($normalRange) . "</td>";
                    echo "<td class='text-center'>";

                    if (!empty($attachments)) {
                        // Build base URL dynamically
                        $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https://" : "http://";
                        $host = $_SERVER['HTTP_HOST'];
                        $projectPath = "/h360"; // Change or empty this if your project root is different in production
                        $base_url = $protocol . $host . $projectPath . "/ajax/inptestreports/";

                        // Clean and convert attachment paths to full URLs
                        $fullPaths = array_map(function($file) use ($base_url) {
                            return $base_url . trim($file);
                        }, $attachments);

                        $encodedFiles = htmlspecialchars(json_encode($fullPaths), ENT_QUOTES, 'UTF-8');

                        echo "<a href='javascript:void(0);' class='download-all-files' data-files='$encodedFiles'>
                                <i class='fa fa-paperclip fa-lg'></i>
                            </a>";
                    } else {
                        echo "No files";
                    }


                    echo "</td>";
                    echo "</tr>";
                }

                if ($i === 1) {
                    echo "<tr><td colspan='5'>No test reports found.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
          



</div>

<script src="https://unpkg.com/mammoth/mammoth.browser.min.js"></script>
<script src="https://cdn.sheetjs.com/xlsx-0.20.0/package/xlsx.mini.min.js"></script>
<script>
$(document).ready(function () {
    $('.download-all-files').on('click', function () {
        var files = $(this).data('files'); 
        if (Array.isArray(files)) {
            files.forEach(function (fileUrl) {
                var fileName = fileUrl.split('/').pop();
                var link = $('<a>')
                    .attr('href', fileUrl)
                    .attr('download', fileName)
                    .attr('target', '_blank')
                    .css('display', 'none')
                    .appendTo('body');

                link[0].click(); 
                link.remove();   
            });
        }
    });
    
});
</script>
