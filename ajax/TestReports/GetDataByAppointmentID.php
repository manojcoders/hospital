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
    table th, table td {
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
    table td.unit, table td.qty, table td.total {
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
    <div class="row border-bottom border-primary">
        <div class="form-group col-lg-6 col-sm-12 border_name" style="padding:40px">
            <?php
            $id = $_POST['appoint_register_id'];
            $id2 = $_POST['patient_uid'];
            $mobile_number = $_POST['mobile_number'];
            $patient_name = $_POST['patient_name'];
            $org_id = $_POST['org_id'];

            $getappoint = mysqli_query($conn, "SELECT * FROM appointment_online WHERE appoint_status='1' AND appoint_id='$id' AND org_id='$org_id'");
            $resAppointmentData = mysqli_fetch_object($getappoint);

            $getPrescriptionData = mysqli_query($conn, "SELECT * FROM prescripition WHERE status='1' AND patient_uid='$resAppointmentData->appoint_unicode' AND org_id='$org_id' ORDER BY prescription_id DESC LIMIT 1") or die(mysqli_error($conn));
            $resPrescriptionData = mysqli_fetch_object($getPrescriptionData);

            $getDoctorTime = mysqli_query($conn, "SELECT * FROM doctors_time_slot WHERE doctors_time_id='$resAppointmentData->doctor_name' AND org_id='$resAppointmentData->org_id'") or die(mysqli_error($conn));
            $resDoctorID = mysqli_fetch_object($getDoctorTime);

            $getDoctorName = mysqli_query($conn, "SELECT * FROM doctors WHERE doc_id='$resAppointmentData->doctor_name' AND org_id='$resAppointmentData->org_id'") or die(mysqli_error($conn));
            $resDoctorName = mysqli_fetch_object($getDoctorName);

            $getOrganizationAddress = mysqli_query($conn, "SELECT * FROM organization WHERE org_id='$resPrescriptionData->org_id'") or die(mysqli_error($conn));
            $resOrganizationAddress = mysqli_fetch_object($getOrganizationAddress);
            ?>
        </div>
    </div>

    <div class="row">
        <div class="col-sm-12 col-lg-6">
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
        <div class="col-sm-12 col-lg-6">
            <h3><b>DR. <?= $resDoctorName->doctor_name ?></b></h3>
            <span><?= $resOrganizationAddress->address ?></span>
        </div>
    </div>

    <p class="mt-4"><b>Appointment ID:</b> <?= $resAppointmentData->appoint_register_id; ?></p>
    <div class="row mt-5">
        <div class="col-4"><p><b>Patient Name:</b> <?= $resAppointmentData->patient_name; ?></p></div>
        <div class="col-4"><p><b>Patient ID:</b> <?= $resAppointmentData->appoint_unicode; ?></p></div>
        <div class="col-4"><p><b>Gender:</b> <?= $resAppointmentData->gender; ?></p></div>
    </div>
    <div class="row">
        <div class="col-4"><p><b>Age:</b> <?= $resAppointmentData->age; ?></p></div>
        <div class="col-4"><p><b>Date:</b> <?= $resAppointmentData->appoint_date; ?></p></div>
        <div class="col-4"><p><b>Ph. No:</b> <?= $resAppointmentData->mobile_number; ?></p></div>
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
                $test_data_array = json_decode($resPrescriptionData->test_id);
                $test_id_array = [];
                if ($test_data_array && is_array($test_data_array)) {
                    foreach ($test_data_array as $test_obj) {
                        if (isset($test_obj->test_id)) {
                            $test_id_array[] = intval($test_obj->test_id);
                        }
                    }
                }

                if (!empty($test_id_array)) {
                    $test_id_string = "'" . implode("','", $test_id_array) . "'";
                    $gettests = mysqli_query($conn, "SELECT * FROM tests WHERE test_id IN ($test_id_string)") or die(mysqli_error($conn));

                    $actual_total = 0;
                    $final_total = 0;
                    $i = 1;
                    while ($res6 = mysqli_fetch_object($gettests)) {
                        $matched_test_obj = null;
                        foreach ($test_data_array as $test_obj) {
                            if ($test_obj->test_id == $res6->test_id) {
                                $matched_test_obj = $test_obj;
                                break;
                            }
                        }

                        $standard_price = $matched_test_obj->standard_price ?? 0;
                        $doctor_price = $matched_test_obj->doctor_price ?? 0;
                        $actual_total += $standard_price;
                        $final_total += $doctor_price;
                        ?>
                        <tr>
                            <td><?= $i++ ?></td>
                            <td><?= date('d-m-Y h:i:s A', strtotime($resPrescriptionData->create_date)) ?></td>
                            <td><?= $res6->test_name ?></td>
                            <td><?= $res6->test_gst ?>%</td>
                            <td>Rs. <?= number_format($standard_price, 2, '.', '') ?> /-</td>
                            <td>Rs. <?= number_format($doctor_price, 2, '.', '') ?> /-</td>
                        </tr>
                        <?php
                    }
                    ?>
                    <tr>
                        <td colspan="4"><b>Sub Total</b></td>
                        <td>
                            <?php if ($actual_total != $final_total): ?>
                                <span style="text-decoration: line-through; color: #888;">
                                    Rs <?= number_format($actual_total, 2, '.', '') ?> /-
                                </span>
                            <?php else: ?>
                                <span>Rs <?= number_format($actual_total, 2, '.', '') ?> /-</span>
                            <?php endif; ?>
                        </td>
                        <td><b>Rs <?= number_format($final_total, 2, '.', '') ?> /-</b></td>
                    </tr>
                    <?php
                } else {
                    echo "<tr><td colspan='6'>No valid test data found.</td></tr>";
                }
                ?>
            </tbody>
        </table>

        <table>
            <tbody>
                <tr>
                    <td><b>In Words:</b></td>
                    <td><?= convertNumber($final_total); ?></td>
                    <td><b>Total Amount:</b></td>
                    <td><b>Rs <?= number_format($final_total, 2, '.', '') ?> /-</b></td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="row mt-5">
        <div class="col-sm-12" style="display: flex; flex-wrap: wrap; gap: 10px; overflow-x: auto; padding: 10px;">
            <?php
           $getPres = mysqli_query($conn, "SELECT patient_history FROM appointment_online WHERE appoint_status='1' AND appoint_unicode='$resAppointmentData->appoint_unicode' AND org_id='$org_id'") or die(mysqli_error($conn));
        //    echo"SELECT patient_history FROM appointment_online WHERE appoint_status='1' AND appoint_unicode='$resAppointmentData->appoint_unicode' AND org_id='$org_id'";
           $allImages = [];
           
           while ($row = mysqli_fetch_object($getPres)) {
               if (!empty($row->patient_history)) {
                   $imageList = explode(',', $row->patient_history);
                   $allImages = array_merge($allImages, $imageList);
               }
           }
           
           // Remove duplicates and trim whitespace
           $allImages = array_unique(array_map('trim', $allImages));
           
           // Print as comma-separated values
        //    echo implode(',', $allImages);
           
            // while ($row = mysqli_fetch_assoc($getPres)) {
            //     $imageList = explode(',', $row['patient_history']);
            //     foreach ($imageList as $img) {
            //         $trimmed = trim($img);
            //         if (!empty($trimmed)) {
            //             $allImages[] = $trimmed;
            //         }
            //     }
            // }
            $allImages = array_unique($allImages);

            foreach ($allImages as $file) {
                $filePath = "ajax/Testimages/" . htmlspecialchars($file);
                $fileExt = strtolower(pathinfo($file, PATHINFO_EXTENSION));
            
                echo '<div style="max-width: 180px; height: auto; border: 1px solid #ccc; border-radius: 10px; background: #fff; box-shadow: 0 2px 6px rgba(0,0,0,0.1); padding: 8px; margin: 10px; display: flex; flex-direction: column; align-items: center; justify-content: space-between;">';
            
                // File preview
                echo '<div style="width: 100%; height: 160px; display: flex; align-items: center; justify-content: center;">';
                if (in_array($fileExt, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                    echo '<img src="' . $filePath . '" alt="Prescription Image" style="max-width: 100%; max-height: 100%; object-fit: contain; border-radius: 6px;">';
                } elseif ($fileExt === 'pdf') {
                    echo '<object data="' . $filePath . '" type="application/pdf" width="100%" height="100%">
                            <a href="' . $filePath . '" target="_blank">View PDF</a>
                          </object>';
                } else {
                    echo '<a href="' . $filePath . '" target="_blank" style="font-size: 14px;">Download File</a>';
                }
                echo '</div>';
            
                // Icon bar
                echo '<div style="margin-top: 8px; text-align: center; display: flex; justify-content: space-around; width: 100%;">';
                echo '<a href="' . $filePath . '" target="_blank" title="View" style="color: #000;">
                        <i class="fa-solid fa-eye" style="background-color: #4f5ecd; color: white; padding: 5px; border-radius: 4px;"></i>
                      </a>';
                echo '<a href="' . $filePath . '" download title="Download" style="color: #000;">
                        <i class="fa-solid fa-download" style="background-color: #4f5ecd; color: white; padding: 5px; border-radius: 4px;"></i>

                      </a>';
                echo '</div>';
            
                echo '</div>';
            }
            
            ?>
        </div>
    </div>
</div>

<script src="https://unpkg.com/mammoth/mammoth.browser.min.js"></script>
<script src="https://cdn.sheetjs.com/xlsx-0.20.0/package/xlsx.mini.min.js"></script>
