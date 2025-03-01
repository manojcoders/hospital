<?php
require_once("ajax/header.php");
?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/bbbootstrap/libraries@main/choices.min.css">
<style>

    .btn-group, .btn-group-vertical {
    position: relative;
    display: -webkit-inline-box;
    display: -ms-inline-flexbox;
    display: inline-flex;
    vertical-align: middle;
    margin-top: 20px;
}

.Pule {
    font-weight: 600;
    font-size: 12px;
    line-height: 26px;
    padding: 0.3rem 0.8rem;
    letter-spacing: .5px;
    margin-top: 21px;
    margin-right: 18px;
}


.col-lg-4 {
    width: 31.333333%;
    margin-left: 18px;
}

.form-group {
    margin-bottom: 5px;
}

.add_row{
    margin-right: 17px;
    margin-top: 16px;
}
.form-controlnew{
    font-size: 14px;
    padding: 10px 15px;
    background-color: #fdfdff;
    border-color: #bdc1c5;
    border-radius: .25rem;
}


</style>

<!-- Main Content -->
<div class="main-content">
    <section class="section">
    <ul class="breadcrumb breadcrumb-style ">
            <li class="breadcrumb-item">
              <h4 class="page-title m-b-0">Prescription</h4>
            </li>
            <li class="breadcrumb-item">
                <a href="dashboard.php">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-home">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                        <polyline points="9 22 9 12 15 12 15 22"></polyline>
                    </svg>
                </a>
            </li>
            <li class="breadcrumb-item">Doctor Menu</li>
            <li class="breadcrumb-item">Add/Modify Prescription</li>
        </ul>
        
        <ul class="breadcrumb breadcrumb-style" >
            <li class="breadcrumb-item" style="z-index: 1; position: absolute; left: 91%; top: 0;">
                <div class="form-group">
                    
                </div>
            </li>
        </ul>

        <div class="col-12 col-md-12 col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h4>Prescription</h4>
                </div>
                <div class="card-body">
                    <div class="tab-content" id="pills-tabContent">
                        <form method="POST" id="FormId" action="" >
                        <input type="hidden" name="prescription_id" id="prescription_id" value="" >
                            <?php
                                $Getpages1=mysqli_query($conn, "SELECT * FROM bill_sizes WHERE status='1' AND pagetype='1' AND org_id='$SessionOrgId' ORDER BY bill_size_id ASC") or die(mysqli_error($conn));
                                $resSize=mysqli_fetch_object($Getpages1);

                                $GetValue=mysqli_query($conn, "SELECT size_id,size_name FROM pagessize WHERE status='1' AND size_id='$resSize->sizes' ORDER BY size_id ASC") or die(mysqli_error($conn));
                            ?>
                            <input type="hidden" name="size_id" id="size_id" value="<?php echo $resSize->bill_size_id ?>">
                            <div class="row">
                                <div class="form-group col-lg-4 col-sm-12">
                                    <label for="sizes" class=""> Page Size <span class="text-danger">*</span></label>
                                    <select class="form-control form-select " name="sizes" id="sizes" >
                                        <?php
                                        while($Values=mysqli_fetch_object($GetValue)){
                                            ?>
                                        <option value="<?php echo $Values->size_id ?>"><?php echo $Values->size_name ?></option>
                                        <?php
                                        }
                                        $Getpages=mysqli_query($conn, "SELECT size_id,size_name FROM pagessize WHERE status='1' ORDER BY size_id ASC") or die(mysqli_error($conn));
                                        while($Respagesize=mysqli_fetch_object($Getpages)){
                                        ?>
                                            <option value="<?= $Respagesize->size_id?>"><?= $Respagesize->size_name?></option>
                                        <?php
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>  
                            <div class="card mt-5">
                                <div class="card-body">
                                <?php
                                    if ($SessionUserId == "1" && $SessionRoleId == "1") {
                                    ?>
                                        <div class="row" style="margin-left: 2px;">
                                            <div class="form-group col-lg-3 col-sm-12">
                                                <label for="Organization" class="Organization"> Organization <span class="text-danger">*</span></label>
                                                <select class="form-control form-select organizations" name="organizations" id="organizations" onchange="OrgIdByPatientNames()">
                                                    <option value="">Select Organization</option>
                                                    <?php
                                                    $GetOrganization=mysqli_query($conn, "SELECT org_id, organization_name FROM organization WHERE status='1' ORDER BY org_id ASC") or die(mysqli_error($conn));
                                                    while($ResOrganization=mysqli_fetch_object($GetOrganization)){
                                                    ?>
                                                        <option value="<?= $ResOrganization->org_id?>"><?= $ResOrganization->organization_name?></option>
                                                    <?php
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        <div class="d-flex flex-column align-items-end">
                                            <div class="d-flex mt-2 align-items-center">
                                                <div class="form-group me-2">
                                                    <label for="todaydate">Date:</label>
                                                </div>
                                                <div class="form-group" style="width: 200px;">
                                                    <input type="date" name="todaydate" id="todaydate" class="form-control">
                                                </div>
                                            </div>
                                            <div class="d-flex mt-2 align-items-center">
                                                <div class="form-group me-2">
                                                    <label for="place">Place:</label>
                                                </div>
                                                <div class="form-group" style="width: 200px;">
                                                    <input type="text" name="place" id="place" class="form-control" value="Visakhapatnam">
                                                </div>
                                            </div>
                                        </div>
                                        <?php
                                        } else{
                                            $GetUserOrganization = mysqli_query($conn, "SELECT org_id FROM organization WHERE org_id='$SessionOrgId' AND status='1'") or die(mysqli_error($conn));
                                            $ResUserOrg = mysqli_fetch_object($GetUserOrganization);
                                        ?>
                                        
                                    <div class="d-flex flex-column align-items-end">
                                        <input type="hidden" name="organizations" id="organizations" value="<?= $ResUserOrg->org_id ?>">
                                        <div class="d-flex mt-2 align-items-center">
                                            <div class="form-group me-2">
                                                <label for="todaydate">Date:</label>
                                            </div>
                                            <div class="form-group" style="width: 200px;">
                                                <input type="date" name="todaydate" id="todaydate" class="form-control">
                                            </div>
                                        </div>
                                        <div class="d-flex mt-2 align-items-center">
                                            <div class="form-group me-2">
                                                <label for="place">Place:</label>
                                            </div>
                                            <div class="form-group" style="width: 200px;">
                                                <input type="text" name="place" id="place" class="form-control" value="Visakhapatnam">
                                            </div>
                                        </div>
                                    </div>
                                    <?php
                                }
                                ?>
                                    <div class="row mt-4">
                                        <div class="col-lg-12">
                                            <div class="card shadow-none">
                                                <div class="card-body">
                                                    <div class="row">
                                                        <div class="form-group col-lg-12">
                                                            <div class="row" style="margin-left: 2px;">
                                                                <div class="form-group col-lg-3 col-md-3 col-sm-12">
                                                                    <label for="patientId"> Name <span id="patient" class="text-danger">*</span> </label>
                                                                    <select class="form-control form-select patientIdName" name="patientIdName" id="patientIdName" onchange="GetNameByIds()">
                                                                        <option value="">Select Name</option>
                                                                        <?php
                                                                        if ($SessionUserId == "1") {
                                                                            $query1 = "SELECT DISTINCT(patient_name) FROM appointment_online WHERE appoint_status='1' AND appoint_date='$currentDate'";
                                                                            $result1 = mysqli_query($conn, $query1) or die(mysqli_error($conn));

                                                                            $query2 = "SELECT DISTINCT(patient_name) FROM appointment_existing WHERE appoint_status='1' AND appoint_date='$currentDate'";
                                                                            $result2 = mysqli_query($conn, $query2) or die(mysqli_error($conn));
                                                                        } else {
                                                                            $query1 = "SELECT DISTINCT(patient_name) FROM appointment_online WHERE appoint_status='1' AND appoint_date='$currentDate' AND org_id='$SessionOrgId'";
                                                                            $result1 = mysqli_query($conn, $query1) or die(mysqli_error($conn));

                                                                            $query2 = "SELECT DISTINCT(patient_name) FROM appointment_existing WHERE appoint_status='1' AND appoint_date='$currentDate' AND org_id='$SessionOrgId'";
                                                                            $result2 = mysqli_query($conn, $query2) or die(mysqli_error($conn));
                                                                        }

                                                                        $options = array();

                                                                        while ($row1 = mysqli_fetch_assoc($result1)) {
                                                                            $options[] = $row1;
                                                                        }

                                                                        while ($row2 = mysqli_fetch_assoc($result2)) {
                                                                            $options[] = $row2;
                                                                        }

                                                                        $isDataIdentical = count($options) > 0 ? true : false;
                                                                        $PatientNamesArray = array();

                                                                        foreach ($options as $option) {
                                                                            $Keyvalue1 = $option['patient_name'];

                                                                            $PatientNamesArray[] = array(
                                                                                'Keyvalue' => $Keyvalue1
                                                                            );
                                                                        }

                                                                        $PatientNamesArray = array_unique($PatientNamesArray, SORT_REGULAR);

                                                                        foreach ($PatientNamesArray as $patient) {
                                                                            ?>
                                                                            <option  value="<?= $patient['Keyvalue'] ?>"><?= $patient['Keyvalue'] ?></option>
                                                                        <?php
                                                                        }
                                                                        ?>
                                                                    </select>
                                                                </div>
                                                                <div class="form-group col-lg-3 col-md-3 col-sm-12">
                                                                    <label for="patientId"> Id <span id="patient" class="text-danger">*</span> </label>
                                                                    <select class="form-control form-select patientId" name="patientId" id="patientId" onchange="GetNameByAgeGender()">
                                                                        <option value="">Select Id</option>
                                                                        <?php
                                                                        if ($SessionUserId == "1" && $SessionRoleId == "1") {
                                                                            $query1 = "SELECT DISTINCT(appoint_unicode), appoint_id FROM appointment_online WHERE appoint_status='1' AND appoint_date='$currentDate'";
                                                                            $result1 = mysqli_query($conn, $query1) or die(mysqli_error($conn));

                                                                            $query2 = "SELECT DISTINCT(appoint_unicode), appoint_id FROM appointment_existing WHERE appoint_status='1' AND appoint_date='$currentDate'";
                                                                            $result2 = mysqli_query($conn, $query2) or die(mysqli_error($conn));
                                                                        } else {
                                                                            $query1 = "SELECT DISTINCT(appoint_unicode), appoint_id FROM appointment_online WHERE appoint_status='1' AND appoint_date='$currentDate' AND org_id='$SessionOrgId'";
                                                                            $result1 = mysqli_query($conn, $query1) or die(mysqli_error($conn));

                                                                            $query2 = "SELECT DISTINCT(appoint_unicode), appoint_id FROM appointment_existing WHERE appoint_status='1' AND appoint_date='$currentDate' AND org_id='$SessionOrgId'";
                                                                            $result2 = mysqli_query($conn, $query2) or die(mysqli_error($conn));
                                                                        }

                                                                        $options = array();

                                                                        while ($row1 = mysqli_fetch_assoc($result1)) {
                                                                            $options[] = $row1;
                                                                        }

                                                                        while ($row2 = mysqli_fetch_assoc($result2)) {
                                                                            $options[] = $row2;
                                                                        }

                                                                        $isDataIdentical = count($options) > 0 ? true : false;
                                                                        $PatientNamesArray = array();

                                                                        foreach ($options as $option) {
                                                                            $Keyvalue = $option['appoint_unicode'];
                                                                            $Keyvalue2 = $option['appoint_id'];

                                                                            $PatientNamesArray[] = array(
                                                                                'Keyvalue' => $Keyvalue,
                                                                                'Keyvalue2' => $Keyvalue2
                                                                            );
                                                                        }

                                                                        $PatientNamesArray = array_unique($PatientNamesArray, SORT_REGULAR);

                                                                        foreach ($PatientNamesArray as $patient) {
                                                                            ?>
                                                                            <option data-custom-value="<?= $patient['Keyvalue2'] ?>" value="<?= $patient['Keyvalue'] ?>"><?= $patient['Keyvalue'] ?></option>
                                                                        <?php
                                                                        }
                                                                        ?>
                                                                    </select>
                                                                </div>
                                                                <div class="form-group col-lg-3 col-md-3 col-sm-12">
                                                                    <label for="appoint_register_id"> Appointment Id <span id="patient" class="text-danger">*</span></label>
                                                                        <select class="form-control form-select appoint_register_id " name="appoint_register_id" id="appoint_register_id">
                                                                            <option value="">Select Appointment Ids</option>
                                                                            <?php
                                                                                $AppointmentIdsArray = [];
                                                                                if($SessionUserId == "1" && $SessionRoleId=="1"){
                                                                                    // $sql = mysqli_query($conn, "SELECT * FROM appointment_online m, appointment_existing mr WHERE m.appoint_status='1' AND mr.appoint_status='1' AND m.appoint_unicode=mr.appoint_unicode AND (m.appoint_date='$currentDate' OR mr.appoint_date='$currentDate') ") or die(mysqli_error($conn));
                                                                                
                                                                                    $sql1 = "SELECT * FROM appointment_online WHERE appoint_status='1' AND appoint_date='$currentDate'";
                                                                                    $sqlres1 = mysqli_query($conn, $sql1) or die(mysqli_error($conn));
                                            
                                                                                    $sql2 = "SELECT * FROM appointment_existing WHERE appoint_status='1' AND appoint_date='$currentDate'";
                                                                                    $sqlres2 = mysqli_query($conn, $sql2) or die(mysqli_error($conn));
                                                                                } else{
                                                                                    // $sql = mysqli_query($conn, "SELECT * FROM appointment_online m, appointment_existing mr WHERE m.appoint_status='1' AND mr.appoint_status='1' AND m.appoint_unicode=mr.appoint_unicode AND (m.appoint_date='$currentDate' OR mr.appoint_date='$currentDate') AND m.org_id='$SessionOrgId' AND mr.org_id='$SessionOrgId'") or die(mysqli_error($conn));
                                                                                
                                                                                    $sql1 = "SELECT * FROM appointment_online WHERE appoint_status='1' AND appoint_date='$currentDate' AND org_id='$SessionOrgId'";
                                                                                    $sqlres1 = mysqli_query($conn, $sql1) or die(mysqli_error($conn));
                                            
                                                                                    $sql2 = "SELECT * FROM appointment_existing WHERE appoint_status='1' AND appoint_date='$currentDate' AND org_id='$SessionOrgId'";
                                                                                    $sqlres2 = mysqli_query($conn, $sql2) or die(mysqli_error($conn));
                                                                                }
                                                                                while ($row = mysqli_fetch_object($sqlres1)) {
                                                                                    $AppointmentIdsArray[] = $row->appoint_register_id;
                                                                                }
                                                                                while ($row = mysqli_fetch_object($sqlres2)) {
                                                                                    $AppointmentIdsArray[] = $row->appoint_register_id;
                                                                                }
                                                                                
                                                                                
                                                                                $AppointmentIdsArray = array_unique($AppointmentIdsArray);
                                                                                foreach ($AppointmentIdsArray as $appointmentids) {
                                                                            ?>
                                                                                <option value="<?=$appointmentids?>" > <?=$appointmentids?> </option>
                                                                            <?php   
                                                                            }
                                                                            ?>
                                                                        </select>
                                                                </div>
                                                                <div class="form-group col-lg-3 col-md-3 col-sm-12">
                                                                    <label for="age"> Age <span id="patient" class="text-danger">*</span> </label>
                                                                    <input class="form-control" name="age" id="age" value="">
                                                                </div>
                                                            </div>
                                                            <div class="row mt-3" style="margin-left: 0px;">
                                                                <div class="form-group col-lg-3 col-md-3 col-sm-12">
                                                                    <label for="menu_web_url" style="margin: 4px; margin-left: 20px;"> Gender <span class="text-danger">*</span></label>
                                                                    <div class="" style="margin: 5px; margin-left: 20px;">
                                                                        <input  type="radio" name="gender" id="male" value="Male" /> 
                                                                        <span style="margin-top: -100px;">Male</span></br>
                                                                        <input type="radio" name="gender" id="female" value="Female"  /> Female</br>
                                                                        <input type="radio" name="gender" id="others"  value="Others"  /> Others </br>
                                                                    </div>
                                                                </div>
                                                                <div class="form-group col-lg-3 col-md-3 col-sm-12">
                                                                    <input type="hidden" name="dept_id" id="dept_id">
                                                                    <label for="menu_web_url">RX Groups</label>
                                                                    <select class="form-control form-select RX_Group" name="RX_Group_Id" id="RX_Group_Id" >
                                                                        <option value="" >Select RX Group</option>
                                                                            <?php
                                                                            if($SessionUserId == "1" && $SessionRoleId=="1"){
                                                                                $getRXGroups = mysqli_query($conn, "SELECT rx_group_id, rx_group_name FROM rx_groups_names WHERE status='1' ORDER BY rx_group_id DESC") or die(mysqli_error($conn));
                                                                            } else{
                                                                                $getRXGroups = mysqli_query($conn, "SELECT rx_group_id, rx_group_name FROM rx_groups_names WHERE status='1' AND org_id='$SessionOrgId' ORDER BY rx_group_id DESC") or die(mysqli_error($conn));
                                                                            }
                                                                                while($row=mysqli_fetch_object($getRXGroups)) {
                                                                            ?>
                                                                            <option value="<?=$row->rx_group_id ?>" > <?= $row->rx_group_name ?> </option>
                                                                            <?php } ?>
                                                                    </select> 
                                                                </div>
                                                                <div class="form-group col-lg-3 col-md-3 col-sm-12">
                                                                    <input type="hidden" name="dept_id" id="dept_id">
                                                                    <label for="menu_web_url">Test Groups</label>
                                                                    <select class="form-control form-select " name="test_group_id" id="test_group_id" onchange="GetAutoTest()">
                                                                        <option value="" >Select Test Groups</option>
                                                                            <?php
                                                                            if($SessionUserId == "1" && $SessionRoleId=="1"){
                                                                            $getTestGroup = mysqli_query($conn, "SELECT test_group_id, test_group_name FROM test_group WHERE status='1' ORDER BY test_group_id DESC") or die(mysqli_error($conn));
                                                                            } else{
                                                                                $getTestGroup = mysqli_query($conn, "SELECT test_group_id, test_group_name FROM test_group WHERE status='1' AND org_id='$SessionOrgId' ORDER BY test_group_id DESC") or die(mysqli_error($conn));
                                                                            }
                                                                                while($row=mysqli_fetch_object($getTestGroup)) {
                                                                            ?>
                                                                            <option value="<?=$row->test_group_id ?>" > <?= $row->test_group_name ?> </option>
                                                                            <?php } ?>
                                                                    </select> 
                                                                </div>
                                                                <div class="form-group col-lg-3 col-md-3 col-sm-12">
                                                                    <label for="test_name"> Test Name <span class="text-danger">*</span> </label>
                                                                    <select class="form-control form-select tests" name="tests[]" id="tests" multiple>
                                                                        <?php
                                                                        if($SessionUserId == "1" && $SessionRoleId=="1"){
                                                                            $getTestGroup = mysqli_query($conn, "SELECT test_id, test_name FROM tests WHERE status='1' ORDER BY test_id DESC") or die(mysqli_error($conn));
                                                                        } else{
                                                                            $getTestGroup = mysqli_query($conn, "SELECT test_id, test_name FROM tests WHERE status='1' AND org_id='$SessionOrgId' ORDER BY test_id DESC") or die(mysqli_error($conn));
                                                                        }
                                                                            while($row=mysqli_fetch_object($getTestGroup)) {
                                                                        ?>
                                                                            <option value="<?= $row->test_id ?>" > <?= $row->test_name ?> </option>
                                                                        <?php } ?>
                                                                    </select> 
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row align-items-start g-3">
                                                        <div class="col-lg-4">
                                                            <div class="form-group mt-4">
                                                                <label>Chief Complaint</label></br>
                                                                <textarea name="chiefcomplaint" id="chiefcomplaint" class="form-controlnew" placeholder="Enter notes" style="min-width:300px;height:auto;resize: both;overflow: hidden;"></textarea> 
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-4">
                                                            <div class="form-group mt-4">
                                                                <label>Past History</label></br>
                                                                <textarea name="pasthistory" id="pasthistory" class="form-controlnew" placeholder="Enter notes" style="min-width:300px;height:auto;resize: both;overflow: hidden;"></textarea> 
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-4">
                                                            <div class="form-group mt-4">
                                                                <label>Systemic Examination /Other Findings</label></br>
                                                                <textarea name="systematicexam" id="systematicexam" class="form-controlnew" placeholder="Enter notes" style="min-width:300px;height:auto;resize: both;overflow: hidden;"></textarea> 
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row align-items-start g-3">
                                                        <div class="col-lg-4">
                                                            <div class="form-group mt-4">
                                                                <label>Previous Investigations</label></br>
                                                                <textarea name="previousinv" id="previousinv" class="form-controlnew" placeholder="Enter notes" style="min-width:300px;height:auto;resize: both;overflow: hidden;"></textarea> 
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-4">
                                                            <div class="form-group mt-4">
                                                                <label>Review</label></br>
                                                                <textarea name="review" id="review" class="form-controlnew" placeholder="Enter notes" style="min-width:300px;height:auto;resize: both;overflow: hidden;"></textarea> 
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-4">
                                                            <div class="form-group mt-4">
                                                                <label>Remarks</label></br>
                                                                <textarea name="remarks" id="remarks" class="form-controlnew" placeholder="Enter notes" style="min-width:300px;height:auto;resize: both;overflow: hidden;"></textarea>
                                                                <div class="mt-3" name="testdetails" id="testdetails" ></div> 
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row align-items-start px-3">
                                                        <div class="col-lg-10">
                                                            <div class="form-group mt-4">
                                                                <label>Transfer/Shiftout/Discharge Details</label>
                                                                <div class="d-flex flex-wrap pt-3">
                                                                    <div class="form-check">
                                                                        <input class="form-check-input" type="radio" name="transferDetails" id="opDischarge" value="OP Discharge">
                                                                        <label class="form-check-label" for="opDischarge">OP Discharge</label>
                                                                    </div>
                                                                    <div class="form-check">
                                                                        <input class="form-check-input" type="radio" name="transferDetails" id="advisedAdmission" value="Advised admission">
                                                                        <label class="form-check-label" for="advisedAdmission">Advised admission</label>
                                                                    </div>
                                                                    <div class="form-check">
                                                                        <input class="form-check-input" type="radio" name="transferDetails" id="refusedAdmission" value="Refused admission">
                                                                        <label class="form-check-label" for="refusedAdmission">Refused admission</label>
                                                                    </div>
                                                                    <div class="form-check">
                                                                        <input class="form-check-input" type="radio" name="transferDetails" id="crossConsultations" value="Cross Consultations">
                                                                        <label class="form-check-label" for="crossConsultations">Cross Consultations</label>
                                                                    </div>
                                                                    <div class="form-check">
                                                                        <input class="form-check-input" type="radio" name="transferDetails" id="reviewWithReports" value="Review with Reports">
                                                                        <label class="form-check-label" for="reviewWithReports">Review with Reports</label>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!-- Add Button -->
                                                    <div class="d-flex justify-content-end">
                                                        <a href="javascript:void(0)" class="adding-form float-end btn btn-primary Pule">
                                                            <i class="fas fa-plus"></i>
                                                        </a>
                                                    </div>
                                                    <div class="row align-items-start g-3">
                                                        <div class="col-lg-12">
                                                            <div class="adding-new-record card-body">
                                                                <div class="row g-3">
                                                                    <div class="col-lg-3 col-md-3">
                                                                        <label for="type">Medicine Type</label>
                                                                        <select class="form-control form-select type" name="type[]" id="type">
                                                                            <option value="">Select Type</option>
                                                                        </select>
                                                                    </div>

                                                                    <div class="col-lg-3 col-md-3">
                                                                        <label for="drugName">Medicine</label>
                                                                        <select class="form-control form-select medicine" name="drugName[]" id="drugName">
                                                                            <option value="">Select Medicine</option>
                                                                        </select>
                                                                    </div>

                                                                    <div class="col-lg-3 col-md-3">
                                                                        <label for="unit">Unit</label>
                                                                        <select class="form-control form-select unit" name="unit[]" id="unit">
                                                                            <option value="">Select Unit</option>
                                                                        </select>
                                                                    </div>

                                                                    <div class="col-lg-3 col-md-3">
                                                                        <label for="quantity">Quantity</label>
                                                                        <input class="form-control" name="quantity[]" id="quantity">
                                                                        <span id="lblError2" style="color: gray"></span>
                                                                    </div>

                                                                    <div class="col-lg-6 col-md-6">
                                                                        <label for="dosagetime">Dosage and Time</label>
                                                                        <select class="form-control form-select dosagetime" name="dosagetime[]" id="dosagetime">
                                                                            <option value="">Select Dosage Time</option>
                                                                        </select>
                                                                    </div>

                                                                    <div class="col-lg-3 col-md-3">
                                                                        <label for="frequency">Frequency <span class="text-danger">*</span></label>
                                                                        <select class="form-control form-select frequency" name="frequency[]" id="frequency">
                                                                            <option value="">Select Frequency</option>
                                                                        </select>
                                                                    </div>

                                                                    <div class="col-lg-3 col-md-3">
                                                                        <label for="duration">Duration <span class="text-danger">*</span></label>
                                                                        <input class="form-control" name="duration[]" id="duration">
                                                                        <span id="lblError3" style="color: gray"></span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div> <!-- Row Ends -->
                                                    </div>
                                                    <div class="row align-items-start ms-3">
                                                        <div class="col-lg-8 ">
                                                            <div class="form-group mt-4">
                                                                <label for="reviewAfter">Review After</label>
                                                                <div class="d-flex">
                                                                    <input type="number" id="reviewAfterDays" class="form-control me-2" placeholder="Enter days" value="">(OR) 
                                                                    <input type="date" id="reviewAfterDate" class="form-control" value="">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row align-items-start g-3">
                                                        <div class="col-lg-8">
                                                            <div class="form-group mt-4">
                                                                <label>Instructions</label>
                                                                <textarea name="instructions" id="instructions" class="form-controlnew" placeholder="Enter instructions"  style="height:auto;resize: both;overflow: hidden;"></textarea>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer text-center">
                                    <button class="btn btn-primary" name="saveData" id="saveData">Submit</button>
                                </div>
                            </div>

                        </form>
                    </div>
                </div>
            </div>

            

            <!--<div class="card">
                <div class="card-header">
                    <h4>Prescription List</h4>
                </div>
                <div class="card-body"id="showPData">
                    <div class="col-12 col-md-12 table-responsive">
                        
                    </div>
                </div>
            </div>-->
        </div>
        <form action="" method="POST" id="deleteFormId">
            <input type="hidden" name="deleteID" id="deleteID" value="" />
        </form>

    </section>

</div>


<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/gh/bbbootstrap/libraries@main/choices.min.js"></script>

<?php require_once("ajax/footer.php") ?>


<script>

 
    var NewInputsCountIni = 100;
    var Timing = "";

    // var Tests ="";

    $("document").ready(function() {
        $("#appoint_register_id").select2();
        $(".patientId").select2();
        $(".patientIdName").select2();
        // $(".RX_Group").select2();
        $(".organizations").select2();
        $(".medicine").select2();
        $(".type").select2();
        $(".unit").select2();
        $(".dosagetime").select2();
        $(".time").select2();
        $(".frequency").select2();
        getpriscription();
        getMedichines('');
        getMedicineType('');
        getUnit('');
        getDosages('');
        getInTakePeriod('');
        getTime('');
        getFrequencyTime('');
        gettests();

        getDuration('');
        getQuantity('');
        // getNote('');

        duration();
        quantity();

        // GetPatientNameIDByID();
        GetAutoTest();
    });

    // var Tests = new Choices('#tests', {
    //    removeItemButton: true,
    //  }); 


    //get data view 
    document.addEventListener("DOMContentLoaded", function () {
        let textareas = ["note", "patientvitals", "additionalnote"]; // List of textarea IDs

        textareas.forEach(id => {
            let textarea = document.getElementById(id);
            if (textarea) {
                textarea.addEventListener("focus", function () {
                    this.addEventListener("input", autoExpand);
                });

                textarea.addEventListener("blur", function () {
                    this.removeEventListener("input", autoExpand);
                });
            }
        });

        function autoExpand() {
            this.style.height = "auto"; // Reset height
            this.style.height = this.scrollHeight + "px"; // Expand based on content
        }
    });

    function getpriscription() {
        var org_id = '<?=$SessionOrgId ?>';

        $.ajax({
            url: 'ajax/Wprescripation/GetMenu.php',
            type: 'GET',
            success: function(data) {
                if(data) {
                    $("#showPData").html(data);
                    document.getElementById("FormId").reset();
                    var buttons_array =  [0, 1, 2, 3, 4]; 
                    if(org_id == "0"){
                        buttons_array = [0, 1, 2, 3, 4, 5];
                        }
                    // $("#tableExportP").dataTable().destroy();
                    $("#tableExportP").dataTable({
                        retrieve: true,
                        // paging: false, 
                        dom: 'lBrftip',
                        // dom: '<"top"B>rt<"bottom"flip><"clear">',
                        buttons: [
                            {
                                extend: 'copy',
                                exportOptions: {
                                columns: buttons_array
                                },
                            },
                            {
                                extend: 'excel',
                                exportOptions: {
                                columns: buttons_array
                                },
                            },
                            {
                                extend: 'csv',
                                exportOptions: {
                                columns: buttons_array
                                },
                            },
                            {
                                extend: 'pdf',
                                exportOptions: {
                                columns: buttons_array
                                },
                            },
                            {
                                extend: 'print',
                                exportOptions: {
                                columns: buttons_array
                                },
                            },
                        ],
                    });
                }
            },
            error: function(err)  {
                console.log(err);
            }
        });
    }

    // onclick rx group auto fill data
    $("#RX_Group_Id").change(function() {
        var rx_group_id = $(this).val();
        $.ajax({
            type: 'POST',
            url: 'ajax/Wprescripation/GetRXgroup.php',
            data: {
                RXGroup:rx_group_id
            },
            dataType: 'json',
            success: function(data) {
                // console.log(data);
                $('.adding-new-record').html('');
                NewInputsCount = 1;
                $.each(data, function(key, val){
                    $('.adding-new-record').append('<div class="row open-form">\
                        <input type="hidden" name="lastid[]" id="lastid" value="" >\
                        <div class="form-group col-lg-12 col-sm-12">\
                            <span style="margin-right: 100px;"><a href="javascript:void(0)" class="delet-btn float-end btn btn-danger add_row"><i class=" fas fa-minus"></i></a></span>\
                        </div>\
                            <div class="form-group col-lg-3 col-sm-12 ">\
                                <label for="type"> Medicine Type <span class="text-danger">*</span> </label>\
                                <select class="form-control form-select type" name="type[]" id="type'+ NewInputsCount +'">\
                                    <option value=""> Select Type </option> \
                                </select>\
                            </div>\
                            <div class="form-group col-lg-3 col-sm-12">\
                                <label for="drugName">  Medicine <span class="text-danger">*</span> </label>\
                                <select class="form-control form-select medicine"  name="drugName[]" id="drugName'+ NewInputsCount +'" >\
                                    <option value="">Select Medicine</option>\
                            </select>\
                            </div>\
                            <div class="form-group col-lg-3 col-sm-12 ">\
                            <label for="dose_d"> Unit  <span class="text-danger">*</span> </label>\
                            <select class="form-control form-select unit" name="unit[]" id="unit'+ NewInputsCount +'" >\
                                    <option value=""> Select Unit </option>\
                                </select>\
                            </div>\
                            <div class="form-group col-lg-3 col-sm-12">\
                                <label for="quantity"> Quantity <span class="text-danger">*</span> </label>\
                                <input class="form-control" name="quantity[]" id="quantity'+ NewInputsCount +'" value="">\
                                <span id="lblError2" style="color: gray"></span>\
                                </select>\
                            </div>\
                            <div class="form-group col-lg-6 col-sm-12 ">\
                            <label for="dosagetime"> Dosage and Time<span class="text-danger">*</span> </label>\
                            <select class="form-control form-select dosagetime" name="dosagetime[]" id="dosagetime'+ NewInputsCount +'" >\
                            <option value=""> Select Dosage </option>\
                            </select>\
                            </div>\
                            <div class="form-group col-lg-3 col-sm-12">\
                                <label for="frequency1">  Frequency <span class="text-danger">*</span> </label>\
                                <select class="form-control form-select"  name="frequency[]" id="frequency'+ NewInputsCount +'" >\
                                    <option value="">Select Frequency</option>\
                                </select>\
                            </div>\
                            <div class="form-group col-lg-3 col-sm-12">\
                                <label for="duration">  Duration <span class="text-danger">*</span> </label>\
                                <input class="form-control" name="duration[]" id="duration'+ NewInputsCount +'" value="">\
                                <span id="lblError3" style="color: gray"></span>\
                                </select>\
                            </div>\
                            </div>');
                            $('#drugName' + NewInputsCount + ', #type' + NewInputsCount + ', #unit' + NewInputsCount + ', #dosagetime' + NewInputsCount + ', #time' + NewInputsCount + ', #frequency' + NewInputsCount).select2();
                    getMedichines(NewInputsCount, val.medicine_name);
                    getMedicineType(NewInputsCount, val.medicine_type);
                    getDosages(NewInputsCount, val.dosage);
                    getUnit(NewInputsCount, val.unit);
                    getTime(NewInputsCount, val.timing);
                    getInTakePeriod(NewInputsCount, val.in_time_period);
                    getFrequencyTime(NewInputsCount, val.frequency);
                    getDuration(NewInputsCount, val.duration);
                    getQuantity(NewInputsCount, val.quantity);
                    // getNote(NewInputsCount, val.notes);
                    quantity(NewInputsCount);
                    duration(NewInputsCount); 
                    NewInputsCount++;
                });
            }
        });
    });



    // get medicine name
    function getMedichines(id, value=null) { 
        var org_id = $("#organizations").val();
        $.ajax({
            url: 'ajax/Wprescripation/getMedichines.php',
            type: 'post',
            data: {
                'org_id': org_id
            },
            dataType: 'json',
            success: function(data) {
                // console.log(data);
                var optionData = '<option value="" >Select Medicine Name</option>';
                $.each(data, function(key, val) {
                    optionData += '<option value="' + val.medicine_id + '"> ' + val.medicine_name + '-(' + val.scientific_name + ') </option>';
                });
                $("#drugName" + id).html(optionData);
                if(value) {
                    $("#drugName" + id).val(value);
                }
            },
            error: function(err) {
                console.log(err);
            }
        });
    }


    // get medicine type
    function getMedicineType(id, value=null) {
        $.ajax({
            url: 'ajax/Wprescripation/getMedicineType.php',
            type: 'get',
            dataType: 'json',
            success: function(data) {
                // console.log(data);
                var optionData = '<option value="" >Select Medicine Type</option>';
                $.each(data, function(key, val) {
                    optionData += '<option value="' + val.type_id + '"> ' + val.type_name + ' </option>';
                });
                $("#type" + id).html(optionData);
                if(value) {
                    $("#type" + id).val(value);
                }
            },
            error: function(err) {
                console.log(err);
            }
        });
    }

    // get unit 
    function getUnit(id, value=null) {
        $.ajax({
            url: 'ajax/Wprescripation/getUnit.php',
            type: 'get',
            dataType: 'json',
            success: function(data) {
                // console.log(data);
                var optionData = '<option value="" >Select Unit</option>';
                $.each(data, function(key, val) {
                    optionData += '<option value="' + val.unit_id + '"> ' + val.unit_name + ' </option>';
                });
                $("#unit" + id).html(optionData);
                if(value) {
                    value = value.split(',')
                    $("#unit" + id).val(value);
                }
                // var Timing = new Choices('#unit' + id, {
                //     removeItemButton: true,
                // }); 
            },
            error: function(err) {
                console.log(err);
            }
        });
    }


    // get dosages 
    function getDosages(id, value=null) {
        $.ajax({
            url: 'ajax/Wprescripation/getDosages.php',
            type: 'get',
            dataType: 'json',
            success: function(data) {
                var optionData = '<option value=""> Select Dosage </option>';
                $.each(data, function(key, val) {
                    optionData += '<option value="' + val.doseandtime_id + '"> ' + val.dose_schedule + ' </option>';
                });
                $("#dosagetime" + id).html(optionData);
                // console.log(data);
                if(value) {
                    $("#dosagetime" + id).val(value);
                }
            },
            error: function(err) {
                console.log(err);
            }
        });
    }
        
    // get In Take Period 
    function getInTakePeriod(id, value=null) {
        $.ajax({
            url: 'ajax/Wprescripation/getInTakePeriod.php',
            type: 'get',
            dataType: 'json',
            success: function(data) {
                // console.log(data);
                var optionData = '';
                $.each(data, function(key, val) {
                    optionData += '<option value="' + val.intake_id + '"> ' + val.intake_name + ' </option>';
                });
                $("#when" + id).html(optionData);
                if(value) {
                    value = value.split(',')
                    $("#when" + id).val(value);
                }
                var Timing = new Choices('#when' + id, {
                    removeItemButton: true,
                }); 
            },
            error: function(err) {
                console.log(err);
            }
        });
    }


    // get Time 
    function getTime(id, value=null) {
        $.ajax({
            url: 'ajax/Wprescripation/getTime.php',
            type: 'get',
            dataType: 'json',
            success: function(data) {
                // console.log(data);
                var optionData = '<option value="" >Select Time</option>';
                $.each(data, function(key, val) {
                    optionData += '<option value="' + val.time_id + '"> ' + val.time + ' </option>';
                });
                $("#time" + id).html(optionData);
                if(value) {
                    value = value.split(',')
                    $("#time" + id).val(value);
                }
                // var Timing = new Choices('#when' + id, {
                //     removeItemButton: true,
                // }); 
            },
            error: function(err) {
                console.log(err);
            }
        });
    }

    // get frequency 
    function getFrequencyTime(id, value=null) {
        $.ajax({
            url: 'ajax/Wprescripation/getFrequencyTime.php',
            type: 'get',
            dataType: 'json',
            success: function(data) {
                // console.log(data);
                var optionData = '<option value="" >Select Frequency</option>';
                $.each(data, function(key, val) {
                    optionData += '<option value="' + val.freq_id + '"> ' + val.freq_name + ' </option>';
                    // console.log("loop",optionData);
                });
                $("#frequency" + id).html(optionData);
                // console.log($("#frequency" + id));
                if(value) {
                    value = value.split(',')
                    $("#frequency" + id).val(value);
                }
                // var Timing = new Choices('#frequency' + id, {
                //     removeItemButton: true,
                // }); 
            },
            error: function(err) {
                console.log(err);
            }
        });
    }

    // get Duration
    function getDuration(id, value=null) { 
        $.ajax({
            url: 'ajax/Wprescripation/getDuration.php',
            type: 'get',
            dataType: 'json',
            success: function(data) {
                // console.log(data);
                var optionData = '';
                $.each(data, function(key, val) {
                    optionData += '' + val.duration + '';
                });
                $("#duration" + id).html(optionData);
                if(value) {
                    $("#duration" + id).val(value);
                }
            },
            error: function(err) {
                console.log(err);
            }
        });
    }

    // get quantity
    function getQuantity(id, value=null) { 
        $.ajax({
            url: 'ajax/Wprescripation/getQuantity.php',
            type: 'get',
            dataType: 'json',
            success: function(data) {
                // console.log(data);
                var optionData = '';
                $.each(data, function(key, val) {
                    optionData += '' + val.quantity + '';
                });
                $("#quantity" + id).html(optionData);
                if(value) {
                    $("#quantity" + id).val(value);
                }
            },
            error: function(err) {
                console.log(err);
            }
        });
    }

    // get note
    // function getNote(id, value=null) { 
    //     $.ajax({
    //         url: 'ajax/Wprescripation/getNote.php',
    //         type: 'get',
    //         dataType: 'json',
    //         success: function(data) {
    //             console.log(data);
    //             var optionData = '';
    //             $.each(data, function(key, val) {
    //                 optionData += '' + val.notes + '';
    //             });
    //             $("#note").html(optionData);
    //             if(value) {
    //                 $("#notes" + id).val(value);
    //             }
    //         },
    //         error: function(err) {
    //             console.log(err);
    //         }
    //     });
    // }

    // data insert and update functionality

    $("#FormId").submit(function() {
        event.preventDefault();
        // var note_array=[];
        var duration_array=[];
        var quantity_array=[];

        var prescription_id = $("#prescription_id").val();
        var organizations = $("#organizations").val();
        var patientIdName = $("#patientIdName").val();
        var patientId = $("#patientId").val();
        var appoint_register_id = $("#appoint_register_id").val();
        var age = $("#age").val();
        var RX_Group = $("#RX_Group_Id").val();
        var Test_Group = $("#test_group_id").val();
        var Gender = $("input[name='gender']:checked").val();
        var additionalnote = $("#additionalnote").val();
        var patientvitals = $("#patientvitals").val();
        var notes = $("#note").val();

        var drugName = [];
        let drugName_elements = document.getElementsByName("drugName[]");
        for (var i = 0; i < drugName_elements.length; i++) {
        var drugNameVal = drugName_elements[i].value;
            drugName.push(drugNameVal);

            if(drugNameVal == "") {
                swal('warning', 'Please Select Medicine Name!', 'warning')
                return false; 
            }
        }

        var Type = [];
        let Type_elements = document.getElementsByName("type[]");
        for (var i = 0; i < Type_elements.length; i++) {
        var TypeVal = Type_elements[i].value;
            Type.push(TypeVal);

            if(TypeVal == "") {
                swal('warning', 'Please Select Medicine Type!', 'warning')
                return false; 
            }
        }



        var unitName = [];
        let unitName_elements = document.getElementsByName("unit[]");
        for (var i = 0; i < unitName_elements.length; i++) {
        var unitNameVal = unitName_elements[i].value;
            unitName.push(unitNameVal);

            if(unitNameVal == "") {
                swal('warning', 'Please Select Unit!', 'warning')
                return false; 
            }
        }

        var dosage = [];
        let dosage_elements = document.getElementsByName("dosagetime[]");
        for (var i = 0; i < dosage_elements.length; i++) {
        var dosageVal = dosage_elements[i].value;
            dosage.push(dosageVal);

            if(dosageVal == "") {
                swal('warning', 'Please Select Dosage!', 'warning')
                return false; 
            }
        }

        //var inTake = [];
        //$("select[name='when[]']").each(function() {
            //inTake.push($(this).val());
        //});
        

        var frequency = [];
        let frequency_elements = document.getElementsByName("frequency[]");
        for (var i = 0; i < frequency_elements.length; i++) {
        var frequencyVal = frequency_elements[i].value;
            frequency.push(frequencyVal);

            if(frequencyVal == "") {
                swal('warning', 'Please Select Frequency!', 'warning')
                return false; 
            }
        }

        //var Time = [];
        //let Time_elements = document.getElementsByName("time[]");
        //for (var i = 0; i < Time_elements.length; i++) {
        //var TimeVal = Time_elements[i].value;
            //Time.push(TimeVal);

            //if(TimeVal == "") {
                //swal('warning', 'Please Select Time!', 'warning')
                //return false; 
            //}
        //}

        var tests = $("#tests").val();


        if(!patientId) {
        swal('warning', 'Please Select Patient Name!', 'warning');
        return;
        }

        if(!appoint_register_id) {
        swal('warning', 'Please Select Appointment Id!', 'warning');
        return;
        }

        if(!age) {
        swal('warning', 'Please enter Age!', 'warning');
        return;
        }

        if(!Gender) {
        swal('warning', 'Please select Gender!', 'warning');
        return;
        }

        // if(!RX_Group) {
        // swal('warning', 'Please select RX_Group!', 'warning');
        // return;
        // }

        // if(!Test_Group) {
        // swal('warning', 'Please Select Test Group!', 'warning');
        // return;
        // }


        if(!tests) {
            swal('warning', 'Please Select Tests!', 'warning');
            return;
        }

        if(!patientIdName) {
            swal('warning', 'Please Select Patient Name!', 'warning');
            return;
        }


        var duration_element = document.getElementsByName("duration[]");
        var quantity_element = document.getElementsByName("quantity[]");
        var note_element = document.getElementsByName("notes[]");

        for (var i = 0; i < duration_element.length; i++) {
        var duration = duration_element[i].value;
        duration_array.push(duration);

            if(duration == "") {
                swal('', 'All fields Required','warning')
                return false; 
            }
        }


        for (var i = 0; i < quantity_element.length; i++) {
        var quantity = quantity_element[i].value;
        quantity_array.push(quantity);
            if(quantity == "") {
                swal('', 'All fields Required','warning')
                return false; 
            }
        }

        
        // for (var i = 0; i < note_element.length; i++) {
        // var note = note_element[i].value;
        // note_array.push(note);
        //     if(note == "") {
        //         swal('', 'All fields Required','warning')
        //         return false; 
        //     }
        // }


        if (drugName !="") {

            var subitem = {};

            subitem['prescription_id'] = prescription_id;
            subitem['organizations'] = organizations;
            subitem['patientIdName'] = patientIdName;
            subitem['patientId'] = patientId;
            subitem['appoint_register_id'] = appoint_register_id;
            subitem['age'] = age;
            subitem['gender'] = Gender;
            subitem['rx_id'] = RX_Group;
            subitem['test_group_id'] = Test_Group;
            subitem['drugName'] = drugName;
            subitem['type'] = Type;
            subitem['unit'] = unitName;
            subitem['dosage'] = dosage;
            subitem['frequency'] = frequency;
            subitem['duration'] = duration_array;
            subitem['quantity'] = quantity_array;
            subitem['notes'] = notes;
            subitem['tests'] = tests.toString();
            subitem['additionalnote'] = additionalnote;
            subitem['patientvitals'] = patientvitals;

            console.log(subitem);

             $.ajax({
                 url: 'ajax/Wprescripation/addpatient.php',
                 type: 'POST',
                 data: subitem,
                 success: function(data) {
                      console.log(data);
                     if(data == 1) {
                          swal("success", "Prescription Added Successfully", "success");
                          $("#prescription_id").val('');
                          getpriscription();
                          clearData();
                         swal({
                         title: '',
                         text: 'Prescription Added Successfully',
                         icon: 'success',
                         buttons: {
                             ok: {
                                 text: 'OK',
                                 value: true,
                                 visible: true,
                                 className: 'btn btn-primary'
                             }
                         },
                         allowOutsideClick: false
                         }).then(function() {
                             $("#prescription_id").val('');
                             getpriscription();
                             clearData();
                             location.reload(); 
                         });
                     } else if(data == 2) {
                          swal("success", "Prescription update Successfully", "success");
                          $("#prescription_id").val('');
                          getpriscription();
                          clearData();
                         swal({
                         title: '',
                         text: 'Prescription updated Successfully',
                         icon: 'success',
                         buttons: {
                             ok: {
                                 text: 'OK',
                                 value: true,
                                 visible: true,
                                 className: 'btn btn-primary'
                             }
                         },
                         allowOutsideClick: false
                     }).then(function() {
                         $("#prescription_id").val('');
                         getpriscription();
                         clearData();
                         location.reload(); 
                    });
                     } else {
                         swal('', 'All fields Required','warning');
                     }
                 },
                     error: function(err)  {
                         console.log(err);
                     }
             });
        }

    });



    // adding flied's clear data

    function clearData() {
        NewInputsCountIni = 1;
        $('.adding-new-record').html('');
        $('.adding-new-record').append('<div class="row open-form">\
                        <input type="hidden" name="lastid[]" id="lastid" value="" >\
                        <div class="form-group col-lg-12 col-sm-12">\
                            <span style="margin-right: 100px;"><a href="javascript:void(0)" class="delet-btn float-end btn btn-danger add_row"><i class=" fas fa-minus"></i></a></span>\
                        </div>\
                            <div class="form-group col-lg-3 col-sm-12 ">\
                                <label for="type"> Medicine Type <span class="text-danger">*</span> </label>\
                                <select class="form-control form-select type" name="type[]" id="type'+ NewInputsCount +'">\
                                    <option value=""> Select Type </option> \
                                </select>\
                            </div>\
                            <div class="form-group col-lg-3 col-sm-12">\
                                <label for="drugName">  Medicine <span class="text-danger">*</span> </label>\
                                <select class="form-control form-select medicine"  name="drugName[]" id="drugName'+ NewInputsCount +'" >\
                                    <option value="">Select Medicine</option>\
                            </select>\
                            </div>\
                            <div class="form-group col-lg-3 col-sm-12 ">\
                            <label for="dose_d"> Unit  <span class="text-danger">*</span> </label>\
                            <select class="form-control form-select unit" name="unit[]" id="unit'+ NewInputsCount +'" >\
                                    <option value=""> Select Unit </option>\
                                </select>\
                            </div>\
                            <div class="form-group col-lg-3 col-sm-12">\
                                <label for="quantity"> Quantity <span class="text-danger">*</span> </label>\
                                <input class="form-control" name="quantity[]" id="quantity'+ NewInputsCount +'" value="">\
                                <span id="lblError2" style="color: gray"></span>\
                                </select>\
                            </div>\
                            <div class="form-group col-lg-6 col-sm-12 ">\
                            <label for="dosagetime"> Dosage and Time<span class="text-danger">*</span> </label>\
                            <select class="form-control form-select" name="dosagetime[]" id="dosagetime'+ NewInputsCount +'" >\
                            <option value=""> Select Dosage </option>\
                            </select>\
                            </div>\
                            <div class="form-group col-lg-3 col-sm-12">\
                                <label for="frequency1">  Frequency <span class="text-danger">*</span> </label>\
                                <select class="form-control form-select"  name="frequency[]" id="frequency'+ NewInputsCount +'" >\
                                    <option value="">Select Frequency</option>\
                                </select>\
                            </div>\
                            <div class="form-group col-lg-3 col-sm-12">\
                                <label for="duration">  Duration <span class="text-danger">*</span> </label>\
                                <input class="form-control" name="duration[]" id="duration'+ NewInputsCount +'" value="">\
                                <span id="lblError3" style="color: gray"></span>\
                                </select>\
                            </div>\
                            </div>');
        $('#drugName' + NewInputsCount + ', #type' + NewInputsCount + ', #unit' + NewInputsCount + ', #dosage' + NewInputsCount + ', #time' + NewInputsCount + ', #frequency' + NewInputsCount).select2();
        getMedichines(NewInputsCountIni);
        getDosages(NewInputsCountIni);
        getFrequencyTime(NewInputsCountIni);
        getMedicineType(NewInputsCountIni);
        getUnit(NewInputsCountIni);
        getInTakePeriod(NewInputsCountIni);
        getTime(NewInputsCountIni);
        getDuration(NewInputsCountIni);
        getQuantity(NewInputsCountIni);
        // getNote(NewInputsCountIni);
        NewInputsCountIni++;
    }


    // // edit data
    function editP(prescription_id, organizations, patientIdName, patientId, appoint_register_id, age, gender, rx_id, test_group_id, tests) {
        $("#prescription_id").val(prescription_id);
        $("#organizations").val(organizations).trigger('change');
        setTimeout(function() {
            $("#patientIdName").val(patientIdName).trigger('change');
            $("#RX_Group_Id").val(rx_id);
            $("#test_group_id").val(test_group_id);
            $("#tests").val(tests);
            Timing.setChoiceByValue(tests.split(','));
            getPresMedi(prescription_id);

            setTimeout(function() {
                $("#patientId").val(patientId).trigger('change');
            }, 200);
        }, 200);
        
        $("#appoint_register_id").val(appoint_register_id).trigger('change');
        $("#age").val(age);
        $("#male").prop("checked", gender === "Male");
        $("#female").prop("checked", gender === "Female");
        $("#others").prop("checked", gender === "Other");

    }
    

    // get prescription_id
    function getPresMedi(prescription_id) {
        if(!patientId) {
        swal('warning', 'Please Select Patient Name!', 'warning');
        return;
        }

        $.ajax({
            url: 'ajax/Wprescripation/getPresMedi.php',
            type: 'post',
            data: {
                'prescription_id': prescription_id
            },
            dataType: 'json',
            success: function(data) {
                // console.log(data);
                $('.adding-new-record').html('');
                NewInputsCount = 1;
                $.each(data, function(key, val){
                    $('.adding-new-record').append('<div class="row open-form">\
                        <input type="hidden" name="lastid[]" id="lastid" value="" >\
                        <div class="form-group col-lg-12 col-sm-12">\
                            <span style="margin-right: 100px;"><a href="javascript:void(0)" class="delet-btn float-end btn btn-danger add_row"><i class=" fas fa-minus"></i></a></span>\
                        </div>\
                            <div class="form-group col-lg-3 col-sm-12 ">\
                                <label for="type"> Medicine Type <span class="text-danger">*</span> </label>\
                                <select class="form-control form-select type" name="type[]" id="type'+ NewInputsCount +'">\
                                    <option value=""> Select Type </option> \
                                </select>\
                            </div>\
                            <div class="form-group col-lg-3 col-sm-12">\
                                <label for="drugName">  Medicine <span class="text-danger">*</span> </label>\
                                <select class="form-control form-select medicine"  name="drugName[]" id="drugName'+ NewInputsCount +'" >\
                                    <option value="">Select Medicine</option>\
                            </select>\
                            </div>\
                            <div class="form-group col-lg-3 col-sm-12 ">\
                            <label for="dose_d"> Unit  <span class="text-danger">*</span> </label>\
                            <select class="form-control form-select unit" name="unit[]" id="unit'+ NewInputsCount +'" >\
                                    <option value=""> Select Unit </option>\
                                </select>\
                            </div>\
                            <div class="form-group col-lg-3 col-sm-12">\
                                <label for="quantity"> Quantity <span class="text-danger">*</span> </label>\
                                <input class="form-control" name="quantity[]" id="quantity'+ NewInputsCount +'" value="">\
                                <span id="lblError2" style="color: gray"></span>\
                                </select>\
                            </div>\
                            <div class="form-group col-lg-6 col-sm-12 ">\
                            <label for="dosagetime"> Dosage and Time<span class="text-danger">*</span> </label>\
                            <select class="form-control form-select" name="dosagetime[]" id="dosagetime'+ NewInputsCount +'" >\
                            <option value=""> Select Dosage </option>\
                            </select>\
                            </div>\
                            <div class="form-group col-lg-3 col-sm-12">\
                                <label for="frequency1">  Frequency <span class="text-danger">*</span> </label>\
                                <select class="form-control form-select"  name="frequency[]" id="frequency'+ NewInputsCount +'" >\
                                    <option value="">Select Frequency</option>\
                                </select>\
                            </div>\
                            <div class="form-group col-lg-3 col-sm-12">\
                                <label for="duration">  Duration <span class="text-danger">*</span> </label>\
                                <input class="form-control" name="duration[]" id="duration'+ NewInputsCount +'" value="">\
                                <span id="lblError3" style="color: gray"></span>\
                                </select>\
                            </div>\
                            </div>');
                    $('#drugName' + NewInputsCount + ', #type' + NewInputsCount + ', #unit' + NewInputsCount + ', #dosage' + NewInputsCount + ', #time' + NewInputsCount + ', #frequency' + NewInputsCount).select2();
                    // getmedical(NewInputsCount);
                    getMedichines(NewInputsCount, val.medicine_id);
                    getMedicineType(NewInputsCount, val.type_id);
                    getUnit(NewInputsCount, val.unit_id);
                    getDosages(NewInputsCount, val.dosage_id);
                    getInTakePeriod(NewInputsCount, val.intake_id);
                    getTime(NewInputsCount, val.time_id);
                    getFrequencyTime(NewInputsCount, val.frequency_ids);
                    getDuration(NewInputsCount, val.duration);
                    getQuantity(NewInputsCount, val.quantity);
                    // getNote(NewInputsCount, val.note);
                    // gettests(NewInputsCount, val.test_id);
                    NewInputsCount++;
                });
            },
            error: function(err) {
                console.log(err);
            }
        });
    }


    // delete functionality

    function deleteP(prescription_id, patientName) {
        swal({
            title: "Are you sure?",
            text: "Do you really want to Delete Prescripition  Record?",
            icon: "warning",
            buttons: true,
            dangerMode: true,
        }).then((willDelete) => {
            if (willDelete) {
                $.ajax({
                    url: 'ajax/Wprescripation/delete.php',
                    type: 'POST',
                    data: {
                        'prescription_id': prescription_id
                    },
                    success: function(data) {
                        if(data == 1) {
                            swal('',  ' Deleted Successfully', 'success');
                            getpriscription();
                            clearData();
                        } else {
                            swal('error','Error occured. Please try again', 'error')
                        }
                    },
                    error: function(err)  {
                        console.log(err);
                    }
                });
                
                $('#deleteID').val(prescription_id);
                swal('',' Deleted Successfully', 'success').then((result) => {
                    $('#deleteFormId').submit();
                });
            }
        });
    }

    // remove form data

    $(document).on('click', '.delet-btn', function () {
        $(this).closest('.open-form').remove();
    });


    // adding flied's
    $(document).on('click', '.adding-form', function () {
        $('.adding-new-record').append('<div class="row open-form">\
                        <input type="hidden" name="lastid[]" id="lastid" value="" >\
                        <div class="form-group col-lg-12 col-sm-12">\
                            <span style="margin-right: 100px;"><a href="javascript:void(0)" class="delet-btn float-end btn btn-danger add_row"><i class=" fas fa-minus"></i></a></span>\
                        </div>\
                            <div class="form-group col-lg-3 col-sm-12 ">\
                                <label for="type"> Medicine Type <span class="text-danger">*</span> </label>\
                                <select class="form-control form-select type" name="type[]" id="type'+ NewInputsCountIni +'">\
                                    <option value=""> Select Type </option> \
                                </select>\
                            </div>\
                            <div class="form-group col-lg-3 col-sm-12">\
                                <label for="drugName">  Medicine <span class="text-danger">*</span> </label>\
                                <select class="form-control form-select medicine"  name="drugName[]" id="drugName'+ NewInputsCountIni +'" >\
                                    <option value="">Select Medicine</option>\
                            </select>\
                            </div>\
                            <div class="form-group col-lg-3 col-sm-12 ">\
                            <label for="dose_d"> Unit  <span class="text-danger">*</span> </label>\
                            <select class="form-control form-select unit" name="unit[]" id="unit'+ NewInputsCountIni +'" >\
                                    <option value=""> Select Unit </option>\
                                </select>\
                            </div>\
                            <div class="form-group col-lg-3 col-sm-12">\
                                <label for="quantity"> Quantity <span class="text-danger">*</span> </label>\
                                <input class="form-control" name="quantity[]" id="quantity'+ NewInputsCountIni +'" value="">\
                                <span id="lblError2" style="color: gray"></span>\
                                </select>\
                            </div>\
                            <div class="form-group col-lg-6 col-sm-12 ">\
                            <label for="dosagetime"> Dosage and Time<span class="text-danger">*</span> </label>\
                            <select class="form-control form-select" name="dosagetime[]" id="dosagetime'+ NewInputsCountIni +'" >\
                            <option value=""> Select Dosage </option>\
                            </select>\
                            </div>\
                            <div class="form-group col-lg-3 col-sm-12">\
                                <label for="frequency1">  Frequency <span class="text-danger">*</span> </label>\
                                <select class="form-control form-select"  name="frequency[]" id="frequency'+ NewInputsCountIni +'" >\
                                    <option value="">Select Frequency</option>\
                                </select>\
                            </div>\
                            <div class="form-group col-lg-3 col-sm-12">\
                                <label for="duration">  Duration <span class="text-danger">*</span> </label>\
                                <input class="form-control" name="duration[]" id="duration'+ NewInputsCountIni +'" value="">\
                                <span id="lblError3" style="color: gray"></span>\
                                </select>\
                            </div>\
                            </div>');
                    $('#drugName' + NewInputsCountIni + ', #type' + NewInputsCountIni + ', #unit' + NewInputsCountIni + ', #dosagetime' + NewInputsCountIni + ', #time' + NewInputsCountIni + ', #frequency' + NewInputsCountIni).select2();
        getMedichines(NewInputsCountIni);
        getMedicineType(NewInputsCountIni);
        getDosages(NewInputsCountIni);
        getUnit(NewInputsCountIni);
        getTime(NewInputsCountIni);
        getInTakePeriod(NewInputsCountIni);
        getFrequencyTime(NewInputsCountIni);
        getDuration(NewInputsCountIni);
        getQuantity(NewInputsCountIni);
        // getNote(NewInputsCountIni);
        // NewInputsCountIni++;
            duration(NewInputsCountIni);      
            quantity(NewInputsCountIni);      
        NewInputsCountIni++;
        
    });



    function myFunction(prescription_id) {
        location.replace("patientPrescription.php?ItemId=" + prescription_id); 
    }

    // duration loop validation
    function duration(NewInputsCountIni) {
        $("#duration").keypress(function (e) {
            var keyCode = e.keyCode || e.which;
            $("#lblError").html("");
            var regex = /^[A-Za-z0-9 ]+$/;
            var isValid = regex.test(String.fromCharCode(keyCode));
            if (!isValid) {
                $("#lblError").html("Only Alphabets&Number allowed.");
            }
            return isValid;
        });
        if (typeof NewInputsCountIni == 'number') {
            $("#duration" + NewInputsCountIni).keypress(function (e) {
                var keyCode = e.keyCode || e.which;
                $("#lblError" + NewInputsCountIni).html("");
                var regex = /^[A-Za-z0-9 ]+$/;
                var isValid = regex.test(String.fromCharCode(keyCode));
                if (!isValid) {
                    $("#lblError" + NewInputsCountIni).html("Only Alphabets&Number allowed.");
                }
                return isValid;
            });
            $(function () {
                $("#duration"+ NewInputsCountIni).on("paste", function (e) {
                    var pastedData = e.originalEvent.clipboardData.getData("text/plain");
                    var cleanedValue = pastedData.replace(/[^\d\10/10]+/g, ""); // Remove non-alphabetic characters
                    document.execCommand("insertText", false, cleanedValue);
                    e.preventDefault();
                });
            });
        }
        $(function () {
            $("#duration").keyup(function () {
                var duration = $(this).val();
                if (!duration.trim()) {
                $(this).val('');
                }
            });
            $("#duration"+ NewInputsCountIni).keyup(function () {
                var duration = $(this).val();
                if (!duration.trim()) {
                $(this).val('');
               }
            });
            $(function () {
                $("#duration"+ NewInputsCountIni).on("paste", function (e) {
                    var pastedData = e.originalEvent.clipboardData.getData("text/plain");
                    var cleanedValue = pastedData.replace(/[^\d\10/10a-z]+/g, ""); // Remove non-alphabetic characters
                    document.execCommand("insertText", false, cleanedValue);
                    e.preventDefault();
                });
            });
        });
    }

    // quantity Loop Validation
    function quantity(NewInputsCountIni) {
        $("#quantity").keypress(function (e) {
            var keyCode = e.keyCode || e.which;
            $("#lblError").html("");
            var regex = /^[0-9]+$/;
            var isValid = regex.test(String.fromCharCode(keyCode));
            if (!isValid) {
                $("#lblError").html("Only Alphabets&Number allowed.");
            }
            return isValid;
        });

        if (typeof NewInputsCountIni == 'number') {
            $("#quantity" + NewInputsCountIni).keypress(function (e) {
            var keyCode = e.keyCode || e.which;
            $("#lblError" + NewInputsCountIni).html("");
            var regex = /^[0-9]+$/;
            var isValid = regex.test(String.fromCharCode(keyCode));
            if (!isValid) {
                $("#lblError" + NewInputsCountIni).html("Only Alphabets&Number allowed.");
            }
            return isValid;
        });
        $(function () {
            $("#quantity"+ NewInputsCountIni).on("paste", function (e) {
                var pastedData = e.originalEvent.clipboardData.getData("text/plain");
                var cleanedValue = pastedData.replace(/[^\d\10/10]+/g, ""); // Remove non-alphabetic characters
                document.execCommand("insertText", false, cleanedValue);
                e.preventDefault();
            });
        });
    }
    $(function () {

        $("#quantity").keyup(function () {
            var quantity = $(this).val();
            if (!quantity.trim()) {
            $(this).val('');
            }
        });


        $("#quantity"+ NewInputsCountIni).keyup(function () {
            var quantity = $(this).val();
            if (!quantity.trim()) {
            $(this).val('');
           }
        });
        $(function () {
            $("#quantity"+ NewInputsCountIni).on("paste", function (e) {
                var pastedData = e.originalEvent.clipboardData.getData("text/plain");
                var cleanedValue = pastedData.replace(/[^\d\10/10]+/g, ""); // Remove non-alphabetic characters
                document.execCommand("insertText", false, cleanedValue);
                e.preventDefault();
            });
        });
    });
    }


    // Quantity 
    $(function () {
        $("#quantity").keypress(function (e) {
            var keyCode = e.keyCode || e.which;
            $("#gstNumberId").html("");
            var regex = /^[0-9]+$/;
            var isValid = regex.test(String.fromCharCode(keyCode));
            if (!isValid) {
                $("#gstNumberId").html("Only Alphabets and Numbers Allowed.");
            }
            return isValid;
         });
        });
    $(function () {
        $("#quantity").on("paste", function (e) {
            var pastedData = e.originalEvent.clipboardData.getData("text/plain");
            var cleanedValue = pastedData.replace(/[^\d\10/10]+/g, ""); // Remove non-alphabetic characters
            document.execCommand("insertText", false, cleanedValue);
            e.preventDefault();
        });
    });



    // get tests
    function gettests(value=null) {
        $.ajax({
            url: 'ajax/Wprescripation/getTests.php',
            type: 'get',
            dataType: 'json',
            success: function(data) {
                // console.log(data);
                var optionData = '';
                $.each(data, function(key, val) {
                    optionData += '<option value="' + val.test_id + '"> ' + val.test_name + ' </option>';
                });
                $("#tests").html(optionData);
                if(value) {
                    value = value.split(',')
                    $("#tests").val(value);
                }
                    Timing = new Choices('#tests', {
                        removeItemButton: true,
                    }); 
            },
            error: function(err) {
                console.log(err);
            }
        });
    }

    function GetAutoTest() {
        var test_group_id = $('#test_group_id').val();
        if(Timing) {
            Timing.removeActiveItems();
        }
        if(test_group_id != "") {
            $.ajax({
                url: 'ajax/Wprescripation/getTestGroup.php',
                type: 'POST',
                data: { test_group_id: test_group_id },
                dataType: 'json',
                success: function(data) {
                    Timing.setChoiceByValue(data);
                },
                error: function(err) {
                console.log(err);
                }
            });

            $.ajax({
                url: 'ajax/Wprescripation/getTestDetails.php',
                type: 'POST',
                data: { test_group_id: test_group_id },
                dataType: 'json',
                success: function(data) {
                    // console.log(data);                    
                    if (data.text) {
                        $("#testdetails").html(data.text);
                    }
                },
                error: function(err) {
                console.log(err);
                }
            });
        }
    }


    // Patient Age 
    $(function () {
            $("#age").keypress(function (e) {
                var keyCode = e.keyCode || e.which;
                $("#ageID").html("");
                var regex = /^[0-9]+$/;
                var isValid = regex.test(String.fromCharCode(keyCode));
                if (!isValid) {
                    $("#ageID").html("Only Alphabets Allowed.");
                }
                return isValid;
         });
        });
    $(function () {
        $("#age").on("paste", function (e) {
            var pastedData = e.originalEvent.clipboardData.getData("text/plain");
            var cleanedValue = pastedData.replace(/[^\d\10/10]+/g, ""); // Remove non-alphabetic characters
            document.execCommand("insertText", false, cleanedValue);
            e.preventDefault();
        });
    });


// GetNameByAgeGender auto fill
function GetNameByAgeGender() {
    let selectElement = document.getElementById("patientId");
    if (!selectElement) {
        console.error("Select element not found.");
        return;
    }

    let selectedOption = selectElement.options[selectElement.selectedIndex];
    if (!selectedOption) {
        console.error("No option selected.");
        return;
    }

    let customValue = selectedOption.getAttribute("data-custom-value");
    if (!customValue) {
        console.log("Patient name is required.");
        return;
    }

    $.ajax({
        url: 'ajax/Wprescripation/GetNameByAgeGender.php',
        type: 'POST',
        data: { customValue: customValue },
        dataType: 'json',
        success: function(data) {
            // console.log(data);
            var AppointmentIdSelect = $("#appoint_register_id");
            var ageSelect = $("#age");
            var genderSelect = $("input[name='gender']");

            // Clear existing options
            AppointmentIdSelect.empty();
            ageSelect.empty();

            $.each(data, function(_, val) {
                AppointmentIdSelect.append($('<option>', {
                    value: val.appoint_register_id,
                    text: val.appoint_register_id
                }));
            });

            // Set the value of input field
            if (data.length > 0) {
                ageSelect.val(data[0].age);
                // Update the gender radio buttons based on data
                genderSelect.filter('[value="' + data[0].gender + '"]').prop('checked', true);
            } else {
                // Clear the gender radio buttons if no data is available
                genderSelect.prop('checked', false);
            }
        },
        error: function(err) {
            console.log(err);
        }
    });
}

// Org Id by Patient Names
function OrgIdByPatientNames(){
    var org_id = $('#organizations').val();
    $.ajax({
        url: 'ajax/Wprescripation/GetOrgIdByPatients.php',
        type: 'POST',
        data: { org_id: org_id },
        dataType: 'json',
        success: function(data) {
            var optionDataT = ''; 
            var optionDataPN = '<option value=""> Select Name </option>';
            var optionDataRX = '<option value=""> Select RX Group </option>';
            var optionDataTG = '<option value=""> Select Test Groups </option>';
            var optionDataMN = '<option value=""> Select Medicine Name </option>';
            $.each(data, function(key, val) {

                for(var i = 0; i < (val.patients).length; i++ ) {
                    optionDataPN +='<option value="'+ val.patients[i] +'">'+ val.patients[i] +'</option>';  
                }
                
                $.each(val.rx_groups, function(key1, val1){
                    optionDataRX +='<option value="'+ val1.rx_group_id +'">'+ val1.rx_group_name +'</option>';  
                })
                
                $.each(val.test_groups, function(key1, val1){
                    optionDataTG +='<option value="'+ val1.test_group_id +'">'+ val1.test_group_name +'</option>';  
                })
                
                $.each(val.tests, function(key1, val1){
                    optionDataT +='<option value="'+ val1.test_id +'">'+ val1.test_name +'</option>';  
                })
                
                $.each(val.medicines, function(key1, val1){
                    optionDataMN +='<option value="'+ val1.medicine_id +'">'+ val1.medicine_name +'</option>';  
                })
               
            });
            
            // console.log(data);

            $("#patientIdName").html(optionDataPN);
            $("#RX_Group_Id").html(optionDataRX);
            $("#test_group_id").html(optionDataTG);
            Timing.destroy();
            $("#tests").html(optionDataT);
            $(".medicine").html(optionDataMN);
            Timing = new Choices('#tests', {
                removeItemButton: true,
            }); 
            // GetNameByIds();
        },
        error: function(err) {
            console.log(err);
        }
    });
}

function GetNameByIds(){
    var patientIdName = $('#patientIdName').val();
    $.ajax({
        url: 'ajax/Wprescripation/GetPatientByApId.php',
        type: 'POST',
        data: { patientIdName: patientIdName },
        dataType: 'json',
        success: function(data) {
            // console.log(data);
            var optionData = '<option value=""> Select Id </option>';
            $.each(data, function(key, val) {
                optionData +='<option data-custom-value="'+ val.Keyvalue1 +'" value="'+ val.Keyvalue2 +'">'+ val.Keyvalue2 +'</option>';
            });
            $("#patientId").html(optionData);
        },
        error: function(err) {
            console.log(err);
        }
    });
}


</script>