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
    <div class="row border-bottom border-primary">
        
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


            $getroomallocation = mysqli_query($conn, "SELECT * FROM inp_room_allocation WHERE status1='1' AND patient_id='$id2' AND org_id='$org_id'ORDER BY room_allocation_id DESC LIMIT 1") or die(mysqli_error($conn));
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

            $getfloorNumber = mysqli_query($conn, "SELECT * FROM inp_floor WHERE status='1' AND floor_id ='$resroomallocation->floor_number' AND org_id='$org_id'") or die(mysqli_error($conn));
            $resfloorNumber = mysqli_fetch_object($getfloorNumber);

            $getroomNumber = mysqli_query($conn, "SELECT * FROM inp_room_no WHERE status='1' AND room_no_id='$resroomallocation->room_number' AND org_id='$org_id'") or die(mysqli_error($conn));
            $resroomNumber = mysqli_fetch_object($getroomNumber);

            $getbednumber = mysqli_query($conn, "SELECT * FROM inp_bed_no WHERE status='1' AND bed_no_id ='$resroomallocation->bed_number' AND org_id='$org_id'") or die(mysqli_error($conn));
            $resbednumber = mysqli_fetch_object($getbednumber);

            $getward = mysqli_query($conn, "SELECT * FROM inp_wards WHERE status='1' AND ward_id='$resbed->ward_id' AND org_id='$org_id'") or die(mysqli_error($conn));
            $resward = mysqli_fetch_object($getward);

            $getcategory = mysqli_query($conn, "SELECT * FROM inp_category WHERE status1='1' AND category_id='$respatientData->patient_category' AND org_id='$org_id'") or die(mysqli_error($conn));
            $rescategory = mysqli_fetch_object($getcategory);

            
            
             
            ?>
        
    </div>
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
            <div class="col-5  align-items-start mt-3 mb-3">

                <div style="font-weight: 600;"><strong><?= strtoupper($respatientData->full_name) ?></strong></div>
                <div><strong><?= strtoupper($respatientData->gender) ?> | <?= $respatientData->age ?> YRS</strong></div>
                <div><strong>APP ID :</strong> <?= $respatientData->appointment_id ?></div>
                <div><strong>PAT ID :</strong> <?= $respatientData->patient_id ?></div>
                <i class="bi bi-geo-alt-fill me-1"></i><strong><?= 'F-'.strtoupper($resfloorNumber->floor_name).'/'.strtoupper($resward->ward_name).'/ R-'.strtoupper($resroomNumber->room_no_name).'/ B-'.strtoupper($resbednumber->bed_no_name) ?></strong>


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
            <div class="col-7 text-start mt-3 md-0 ps-4 pe-0">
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
                </div>
            </div>
        </div>
    </div>
