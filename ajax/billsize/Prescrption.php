<?php
  require_once("../../config/functions.php");


  $SessionUserId = $_SESSION['security_id'];
  $SessionRoleId = $_SESSION['role_id'];
  $SessionOrgId = $_SESSION['org_id'];
  

  $organizations1 = $_REQUEST['organizations1'];

  $getSizes=mysqli_query($conn,"SELECT sizes FROM bill_sizes WHERE status='1' AND pagetype='1' AND org_id='$SessionOrgId'");
  $resData=mysqli_fetch_object($getSizes);

  $getSingleSize=mysqli_query($conn,"SELECT w_size, h_size FROM pagessize WHERE size_id='$resData->sizes' AND status='1'");
  $resSingleData=mysqli_fetch_object($getSingleSize); 

    $width = '21cm';
    $height = '29.7cm';

?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <title>HealthHub360</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel='shortcut icon' type='image/x-icon' href="../../assets/img/health.png" />

    <style>

@media print {
      .button-class {
        display: none;
      }
    }
    
      body {
        background: white; 
      }
      page {
        background: white;
        display: block;
        margin: 0 auto;
        margin-bottom: 0.5cm;
        /* box-shadow: 0 0 0.5cm rgba(0,0,0,0.5); */
        position: relative; 
        font-family: Arial, sans-serif; 
        font-size: 12px; 
        font-family: Arial;
            }
      page[size="A4"] {  
        width: <?= $width ?>;
        height: <?= $height ?>; 
      }



      .clearfix:after {
        content: "";
        display: table;
        clear: both;
      }

      a {
        color: #5D6975;
        text-decoration: underline;
      }


      header {
        padding: 10px 0;
        margin-bottom: 30px;
      }

      #logo {
        text-align: center;
        margin-bottom: 10px;
      }

      #logo img {
        width: 90px;
      }

      h1 {
        border-top: 1px solid  #5D6975;
        border-bottom: 1px solid  #5D6975;
        color: #5D6975;
        font-size: 2.4em;
        line-height: 1.4em;
        font-weight: normal;
        text-align: center;
        margin: 0 0 20px 0;
        background: url(dimension.png);
      }

      #project {
        float: left;
      }

      #project span {
        color: #5D6975;
        text-align: right;
        width: 52px;
        margin-right: 10px;
        display: inline-block;
        font-size: 0.8em;
      }

      #company {
        float: right;
        text-align: right;
      }

      #project div,
      #company div {
        white-space: nowrap;        
      }

      table {
        width: 100%;
        border-collapse: collapse;
        border-spacing: 0;
        margin-bottom: 20px;
      }



      table th,
      table td {
        text-align: center;
      }

      table th {
        padding: 5px 20px;
        color: #5D6975;
        border-bottom: 1px solid #C1CED9;
        white-space: nowrap;        
        font-weight: normal;
      }

      table .service,
      table .desc {
        text-align: left;
      }

      table td {
        padding: 20px;
        text-align: right;
      }

      table td.service,
      table td.desc {
        vertical-align: top;
      }

      table td.unit,
      table td.qty,
      table td.total {
        font-size: 1.2em;
      }

      table td.grand {
        border-top: 1px solid #5D6975;;
      }

      #notices .notice {
        color: #5D6975;
        font-size: 1.2em;
      }

      footer {
        color: #5D6975;
        width: 100%;
        height: 30px;
        position: absolute;
        bottom: 0;
        border-top: 1px solid #C1CED9;
        padding: 8px 0;
        text-align: center;
      }
    </style>

  </head>
  <body>
  <form method="POST" id="FormId" action="" enctype="multipart/form-data" class="needs-validation" novalidate="">

  <input type="hidden" name="organizations1" id="organizations1" value="<?php echo $organizations1 ?>">

  <?php
$addorgid= "AND org_id='$SessionOrgId'";

if($SessionUserId == "1"){
$addorgid="";
}

$Getpages1=mysqli_query($conn, "SELECT * FROM bill_sizes WHERE status='1' AND pagetype='2' $addorgid ORDER BY bill_size_id ASC") or die(mysqli_error($conn));
$resSize=mysqli_fetch_object($Getpages1);

?>
    <?php

// $getorg=mysqli_query($conn,"SELECT * FROM bill_sizes WHERE status='1' ");
// while ($row = mysqli_fetch_object($getorg)) { 
// $org_id=$row->org_id;
// }
   ?>
    <!-- <input type="hidden" name="org_id" id="org_id" value="<?php echo $org_id ?>"> -->

<input type="hidden" name="size_id1" id="size_id1" value="<?php echo $resSize->bill_size_id ?>">
    <page size="A4" id="A4">
      <header class="clearfix">
        <div id="logo">
          <!-- <img src="logo.png"> -->
        </div>
        <!-- <h1>INVOICE 3-2-1</h1> -->
        <div id="company" class="clearfix">
          <!-- <div>Company Name</div>
          <div>455 Foggy Heights,<br /> AZ 85004, US</div>
          <div>(602) 519-0450</div>
          <div><a href="mailto:company@example.com">company@example.com</a></div> -->
          <div class="col-10"></div>
          <div class="col-2">
              <button id="increase-top-margin" class="btn btn-primary button-class" onclick="insertmargine1()">
                <i class="fas fa-plus-square"></i>+
              </button>
              <button id="decrease-top-margin" class="btn btn-primary button-class" onclick="insertmargine1()">
                <i class="bi bi-dash-square"></i>-
              </button>
          </div>
        </div>
        <div id="project">
          <!-- <div><span>PROJECT</span> Website development</div>
          <div><span>CLIENT</span> John Doe</div>
          <div><span>ADDRESS</span> 796 Silver Harbour, TX 79273, US</div>
          <div><span>EMAIL</span> <a href="mailto:john@example.com">john@example.com</a></div>
          <div><span>DATE</span> August 17, 2015</div>
          <div><span>DUE DATE</span> September 17, 2015</div> -->

        </div>
      </header>
      <main>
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
                                                        <div class="form-group col-lg-9">
                                                            <div class="row" style="margin-left: 2px;">
                                                                <div class="form-group col-lg-4 col-sm-12">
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
                                                                <div class="form-group col-lg-4 col-sm-12">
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
                                                                <div class="form-group col-lg-4 col-sm-12">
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
                                                                
                                                            </div>
                                                            <div class="row mt-3" style="margin-left: 0px;">
                                                            <div class="form-group col-lg-4 col-sm-12">
                                                                    <label for="age"> Age <span id="patient" class="text-danger">*</span> </label>
                                                                    <input class="form-control" name="age" id="age" value="">
                                                                </div>
                                                                <div class="form-group col-lg-4 col-sm-12">
                                                                    <label for="menu_web_url" style="margin: 4px; margin-left: 20px;"> Gender <span class="text-danger">*</span></label>
                                                                    <br> 
                                                                    <div class="" style="margin: 5px; margin-left: 20px;">
                                                                        <input  type="radio" name="gender" id="male" value="Male" /> 
                                                                        <span style="margin-top: -100px;">Male</span>
                                                                        <input type="radio" name="gender" id="female" value="Female"  /> Female
                                                                        <input type="radio" name="gender" id="others"  value="Others"  /> Others 
                                                                    </div>
                                                                </div>
                                                                <div class="form-group col-lg-4 col-sm-12">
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
                                                            </div>
                                                            <div class="row mt-3" style="margin-left: 0px;">
                                                              <div class="form-group col-lg-4 col-sm-12">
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
                                                                <div class="form-group col-lg-8 col-sm-12">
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
                                                        <div class="form-group col-lg-2">
                                                            <label>Patient Vitals</label>
                                                            <textarea name="patientvitals" id="patientvitals" class="form-control"  placeholder="Enter Vitals" style="min-width:160px !important;min-height: 200px !important;"></textarea>
                                                        </div>
                                                    </div>
                                                    <!-- Add Button 
                                                    <div class="d-flex justify-content-end">
                                                        <a href="javascript:void(0)" class="adding-form float-end btn btn-primary Pule">
                                                            <i class="fas fa-plus"></i>
                                                        </a>
                                                    </div>-->
                                                    <div class="row align-items-start g-3 mt-3">
                                                        <!-- Left Side: Textarea -->
                                                        <div class="col-lg-4">
                                                            <div class="form-group mt-4">
                                                                <label>Notes</label>
                                                                <textarea name="note" id="note" class="form-control" placeholder="Enter notes" style="height:120px !important;"></textarea>
                                                                <div class="mt-3" name="testdetails" id="testdetails" ></div> 
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-8">
                                                            <div class="adding-new-record card-body">
                                                                <div class="row g-3">
                                                                    <div class="col-lg-4">
                                                                        <label for="type">Medicine Type</label>
                                                                        <select class="form-control form-select type" name="type[]" id="type">
                                                                            <option value="">Select Type</option>
                                                                        </select>
                                                                    </div>

                                                                    <div class="col-lg-4">
                                                                        <label for="drugName">Medicine</label>
                                                                        <select class="form-control form-select medicine" name="drugName[]" id="drugName">
                                                                            <option value="">Select Medicine</option>
                                                                        </select>
                                                                    </div>

                                                                    <div class="col-lg-4">
                                                                        <label for="unit">Unit</label>
                                                                        <select class="form-control form-select unit" name="unit[]" id="unit">
                                                                            <option value="">Select Unit</option>
                                                                        </select>
                                                                    </div>

                                                                    <div class="col-lg-4">
                                                                        <label for="quantity">Quantity</label>
                                                                        <input class="form-control" name="quantity[]" id="quantity">
                                                                        <span id="lblError2" style="color: gray"></span>
                                                                    </div>

                                                                    <div class="col-lg-8">
                                                                        <label for="dosagetime">Dosage and Time</label>
                                                                        <select class="form-control form-select dosagetime" name="dosagetime[]" id="dosagetime">
                                                                            <option value="">Select Dosage Time</option>
                                                                        </select>
                                                                    </div>

                                                                    <div class="col-lg-4">
                                                                        <label for="frequency">Frequency <span class="text-danger">*</span></label>
                                                                        <select class="form-control form-select frequency" name="frequency[]" id="frequency">
                                                                            <option value="">Select Frequency</option>
                                                                        </select>
                                                                    </div>

                                                                    <div class="col-lg-4">
                                                                        <label for="duration">Duration <span class="text-danger">*</span></label>
                                                                        <input class="form-control" name="duration[]" id="duration">
                                                                        <span id="lblError3" style="color: gray"></span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div> <!-- Row Ends -->
                                                    </div>
                                                    <div class="row">
                                                        <label>Additional Notes</label>
                                                        <textarea name="additionalnote" id="additionalnote" class="form-control" placeholder="Enter notes"></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
        <!--<table>
          <thead>
            <tr>
              <th class="service"><?= $prescriptionData; ?></th>
              <th class="desc"><?= $PatientName; ?></th>
              <th></th>
              <th></th>
              <th></th>
              <th><?= $resUid->gender; ?>/<?= $resUid->age; ?></th>
            </tr>
            <tr>
              <th class="service"><b>Medicine Name</b></th>
              <th class="desc"><b>Dosage</b></th>
              <th><b>In Take Period</b></th>
              <th><b>Frequency</b></th>
              <th><b>Quantity</b></th>
              <th><b>Duration</b></th>
            </tr>
          </thead>
          <tbody>-->
          
        <!-- <div id="notices">
          <div><b>ADVICE:</b></div>
           <div class="notice">A finance charge of 1.5% will be made on unpaid balances after 30 days.</div> 
        </div>
      </main>
      <footer id="hai"></footer> 
      <div class="row">
        <div class="col-10" ></div>
        <div class="col-2" >
          <button id="increase-bottom-margin" class="btn btn-primary button-class" onclick="insertmargine1()">
            <i class="fas fa-plus-square"></i>+
          </button>
          <button id="decrease-bottom-margin" class="btn btn-primary button-class" onclick="insertmargine1()">
            <i class="bi bi-dash-square"></i>-
          </button>
        </div>
        <div class="card-footer text-center">
           <button type="button" class="btn btn-primary button-class" name="saveData" id="saveData" value="" >Submit</button>
        </div>
      </div> -->
    </page>
    
  </form>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js" integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.0/jquery.min.js"></script>
  <script src="https://cdn.rawgit.com/davidshimjs/qrcodejs/gh-pages/qrcode.min.js"></script>
    <script>
      const mainContent = document.querySelector('#A4');
      let topMargin = parseInt(getURLParam('topMargin')) || 100;
      let bottomMargin = parseInt(getURLParam('bottomMargin')) || 0;

      mainContent.style.marginTop = topMargin + 'px';
      mainContent.style.marginBottom = bottomMargin + 'px';

      // Button events for top margin adjustment
      const increaseTopMarginButton = document.getElementById('increase-top-margin');
      const decreaseTopMarginButton = document.getElementById('decrease-top-margin');

      increaseTopMarginButton.addEventListener('click', function() {
        topMargin += 10;
        mainContent.style.marginTop = topMargin + 'px';
        updateURLParams();
      });

      decreaseTopMarginButton.addEventListener('click', function() {
        if (topMargin > 100) {
          topMargin -= 10;
          mainContent.style.marginTop = topMargin + 'px';
          updateURLParams();
        }
      });

      // Button events for bottom margin adjustment
      const increaseBottomMarginButton = document.getElementById('increase-bottom-margin');
      const decreaseBottomMarginButton = document.getElementById('decrease-bottom-margin');

      increaseBottomMarginButton.addEventListener('click', function() {
        bottomMargin += 10;
        mainContent.style.marginBottom = bottomMargin + 'px';
        updateURLParams();
      });

      decreaseBottomMarginButton.addEventListener('click', function() {
        if (bottomMargin > 0) {
          bottomMargin -= 10;
          mainContent.style.marginBottom = bottomMargin + 'px';
          updateURLParams();
        }
      });

      function getURLParam(paramName) {
        const urlParams = new URLSearchParams(window.location.search);
        return urlParams.get(paramName);
      }

      function updateURLParams() {
        const url = new URL(window.location.href);
        url.searchParams.set('topMargin', topMargin);
        url.searchParams.set('bottomMargin', bottomMargin);
        history.pushState({}, '', url);
      }


function insertmargine1() {

var size_id=$('#size_id1').val();
var organizations1=$('#organizations1').val();
  $.ajax({
  url: 'insertmargin2.php',
  type: 'POST',
  data: {
      'size_id':size_id,
      'topMargin':topMargin,
      'bottomMargin':bottomMargin,
      'organizations1':organizations1
  },
  success: function(data) {
      console.log(data);
      if (data == 1) {
          // swal('', 'Added Successfully', 'success');
      }
  },
  error: function(err) {
      console.log(err);
  }
});
}

</script>
  </body>
</html>
