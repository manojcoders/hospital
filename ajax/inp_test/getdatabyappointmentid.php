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
            $id = $_POST['appoint_register_id'];
            $id2 = $_POST['appoint_unicode'];
            $org_id = $_POST['org_id'];

           $getOrganizationAddress = mysqli_query($conn, "SELECT * FROM organization WHERE status='1' AND org_id='$org_id'") or die(mysqli_error($conn));
            $resOrganizationAddress = mysqli_fetch_object($getOrganizationAddress);

            $getpatientData = mysqli_query($conn, "SELECT * FROM inp_patient_registration WHERE status1='1' AND patient_id='$id2' AND org_id='$org_id' ORDER BY patient_id DESC LIMIT 1") or die(mysqli_error($conn));
            $respatientData = mysqli_fetch_object($getpatientData);

             $getappoint = mysqli_query($conn, "SELECT * FROM inp_testreports WHERE status1='1' AND application_id='$id' AND org_id='$org_id'");
            $resAppointmentData = mysqli_fetch_object($getappoint);


            $getroomallocation = mysqli_query($conn, "SELECT * FROM inp_room_allocation WHERE status1='1' AND patient_id='$id2' AND org_id='$org_id'ORDER BY patient_id DESC LIMIT 1") or die(mysqli_error($conn));
            $resroomallocation = mysqli_fetch_object($getroomallocation);

            $getdischarge = mysqli_query($conn, "SELECT * FROM inp_discharge WHERE status1='1' AND patient_id='$id2'  AND org_id='$org_id'ORDER BY patient_id DESC LIMIT 1") or die(mysqli_error($conn));
            $resdischarge = mysqli_fetch_object($getdischarge);

            $getbillData = mysqli_query($conn, "SELECT * FROM inp_billing WHERE status1='1' AND patient_id='$id2'  AND org_id='$org_id' ORDER BY patient_id DESC LIMIT 1") or die(mysqli_error($conn));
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




    <div class="row border-bottom">
    <table style="width: 100%;">
        <thead class="text-center">
            <tr>
                <th><b>S.No</b></th>
                <th><b>Date</b></th>
                <th><b>Test</b></th>
                <th><b>GST</b></th>
                <th><b>Actual Amount</b></th>
                <th><b>Billed Amount</b></th>
            </tr>
        </thead>
        <tbody class="text-center">
            <?php
            $getappoint1 = mysqli_query($conn, "SELECT test_name, created_at FROM inp_testreports WHERE status1='1' AND application_id='$id' AND org_id='$org_id'");

            $test_name_array = [];
            $report_date = '';
            $i = 1;
            $actual_total = 0;
            $final_total = 0;

            while ($resAppointmentData1 = mysqli_fetch_object($getappoint1)) {
                if (!empty($resAppointmentData1->test_name)) {
                    $names = explode(',', $resAppointmentData1->test_name);
                    $report_date = $resAppointmentData1->created_at;

                    foreach ($names as $testName) {
                        $testName = trim($testName);

                        // Fetch matching test data from `tests` table
                        $getTest = mysqli_query($conn, "SELECT * FROM tests WHERE test_name = '" . mysqli_real_escape_string($conn, $testName) . "' LIMIT 1");
                        if ($res6 = mysqli_fetch_object($getTest)) {
                            $gst = $res6->test_gst ?? 0;
                            $standard_price = $res6->test_price ?? 0;
                            $doctor_price = $standard_price + ($standard_price * $gst / 100);

                            $actual_total += $standard_price;
                            $final_total += $doctor_price;
                            ?>
                            <tr>
                                <td><?= $i++ ?></td>
                                <td><?= date('d-m-Y h:i:s A', strtotime($report_date)) ?></td>
                                <td><?= htmlspecialchars($res6->test_name) ?></td>
                                <td><?= $gst ?>%</td>
                                <td>Rs. <?= number_format($standard_price, 2) ?> /-</td>
                                <td>Rs. <?= number_format($doctor_price, 2) ?> /-</td>
                            </tr>
                            <?php
                        }
                    }
                }
            }

            if ($i === 1) {
                echo "<tr><td colspan='6'>No test data found.</td></tr>";
            } else {
                ?>
                <tr>
                    <td colspan="4"><b>Sub Total</b></td>
                    <td>
                        <?php if ($actual_total != $final_total): ?>
                            <span style="text-decoration: line-through; color: #888;">
                                Rs <?= number_format($actual_total, 2) ?> /-
                            </span>
                        <?php else: ?>
                            Rs <?= number_format($actual_total, 2) ?> /-
                        <?php endif; ?>
                    </td>
                    <td><b>Rs <?= number_format($final_total, 2) ?> /-</b></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

    <div class="row mt-5">
    <div class="col-sm-12" style="display: flex; flex-wrap: wrap; gap: 10px; overflow-x: auto; padding: 10px;">
        <?php
        // Fetch all matching test reports
        $getPres = mysqli_query($conn, "SELECT file_url, result FROM inp_testreports WHERE status1='1' AND application_id='$resAppointmentData->application_id' AND org_id='$org_id'") or die(mysqli_error($conn));

        while ($row = mysqli_fetch_object($getPres)) {
            // Explode file_url and result arrays
            $fileUrls = !empty($row->file_url) ? explode(',', $row->file_url) : [];
            $results = !empty($row->result) ? explode(',', $row->result) : [];

            foreach ($fileUrls as $index => $file) {
                $file = trim($file);
                $filePath = "ajax/inptestreports/" . htmlspecialchars($file);
                $fileExt = strtolower(pathinfo($file, PATHINFO_EXTENSION));

                // Match corresponding result by index
                $resultValue = isset($results[$index]) ? trim($results[$index]) : 'N/A';

                // Container
                echo '<div style="display: inline-block; margin: 10px; vertical-align: top;">';

                // Card wrapper
                echo '<div style="width: 180px; border: 1px solid #ccc; border-radius: 10px; background: #fff; box-shadow: 0 2px 6px rgba(0,0,0,0.1); padding: 8px; display: flex; flex-direction: column; align-items: center;">';

                // File preview
                echo '<div style="width: 100%; height: 160px; display: flex; align-items: center; justify-content: center;">';
                if (in_array($fileExt, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                    echo '<img src="' . $filePath . '" alt="Report Image" style="max-width: 100%; max-height: 100%; object-fit: contain; border-radius: 6px;">';
                } elseif ($fileExt === 'pdf') {
                    echo '<object data="' . $filePath . '" type="application/pdf" width="100%" height="100%">
                            <a href="' . $filePath . '" target="_blank">View PDF</a>
                          </object>';
                } else {
                    echo '<a href="' . $filePath . '" target="_blank" style="font-size: 14px;">Download File</a>';
                }
                echo '</div>';

                // Action buttons
                echo '<div style="margin-top: 10px; text-align: center; display: flex; justify-content: space-around; width: 100%;">';
                echo '<a href="' . $filePath . '" target="_blank" title="View">
                        <i class="fa-solid fa-eye" style="background-color: #4f5ecd; color: white; padding: 5px; border-radius: 4px;"></i>
                      </a>';
                echo '<a href="' . $filePath . '" download title="Download">
                        <i class="fa-solid fa-download" style="background-color: #4f5ecd; color: white; padding: 5px; border-radius: 4px;"></i>
                      </a>';
                echo '</div>';

                echo '</div>'; // end of card

                // Result input
                echo '<div style="margin-top: 5px; width: 180px;">';
                echo '<label style="font-size: 13px; font-weight: 500;">Result:</label>';
                echo '<input type="text" class="form-control" value="' . htmlspecialchars($resultValue) . '" readonly>';
                echo '</div>';

                echo '</div>'; // end of outer wrapper
            }
        }
        ?>
    </div>
</div>

</div>

<script src="https://unpkg.com/mammoth/mammoth.browser.min.js"></script>
<script src="https://cdn.sheetjs.com/xlsx-0.20.0/package/xlsx.mini.min.js"></script>