<?php
require_once("ajax/header.php");
function calculatePercentage($diff, $prev, $decimalPlaces = 2) {
    if ($prev == 0) {
      return 0; 
    }
    $percentage = ($diff/$prev) * 100;
    $roundedPercentage = round($percentage, $decimalPlaces);
    return $roundedPercentage;
}

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];

$currentDate = date('Y-m');
$previousDate = date('Y-m', strtotime(date('Y-m')." -1 month"));

$currentMonthArray = explode('-', $currentDate);
$PreviousMonthArray = explode('-', $previousDate);

?>
  <style>
    .shadow{
      box-shadow:none;
      }

    input {
        position: relative;
    }
    input[type="date"]::-webkit-calendar-picker-indicator {
        background-position: right;
        background-size: auto;
        cursor: pointer;
        position: absolute;
        bottom: 0;
        left: 0;
        right: 10px;
        top: 7px;
        width: auto;
    }

.table-responsive.collapse1 {
    width: 100%;
    height: 400px;
}

.table-scroll {
    overflow-y: hidden;
    padding-right: 10px;
}

    .custom-file, .custom-file-label, .custom-select, .custom-file-label:after, .form-control[type=color], select.form-control:not([size]):not([multiple]) {
        height: calc(28px + 3px);
    }

    .input-group-text, select.form-control:not([size]):not([multiple]), .form-control:not(.form-control-sm):not(.form-control-lg) {
        font-size: 14px;
        padding: 0px 14px;
    }
    
  #tabledischarge td,
  #tabledischarge th,
  #tableadmited td,
  #tableadmited th,
  #tabledata td,
  #tabledata th {
    font-size: 12px; /* Adjust to desired size */
  }
  
    /* Limit organization select width */
    #organizations {
        max-width: 300px; /* adjust px as you want */
        width: 100%; /* keep responsive inside container */
    }


    
  </style>
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<!-- Main Content --> 
<div class="main-content">
    <section class="section">

        <ul class="breadcrumb breadcrumb-style" >
            <li class="breadcrumb-item">
                <h4 class="page-title m-b-0">In-Patient Dashboard</h4>
            </li>
        </ul>

        <ul class="breadcrumb breadcrumb-style" >
            <li class="breadcrumb-item" style="z-index: 1; position: absolute; left: 91%; top: 0;">
                <div class="form-group">
                    
                </div>
            </li>
        </ul>       

        <div class="row ">
            <div class="col-xl-3 col-lg-6">
              <div class="card l-bg-style1">
                <div class="card-statistic-3" style="height: 132px;">
                  <div class="card-icon card-icon-large"><i class="fa fa-calendar-check"></i></div>
                  <div class="card-content" style="margin-top: 4px;">
                    <h4 class="card-title">APPOINTMENTS</h4>
                    <?php
                        // count of status 1 and current date.
                          
                        $totalCount = 0;
                        if($SessionUserId == "1"){
                            $getAppointCount1 = mysqli_query($conn, "SELECT COUNT(*) AS count FROM inp_patient_registration WHERE status1='1' AND MONTH(admission_date)='$currentMonthArray[1]' AND YEAR(admission_date)='$currentMonthArray[0]'" ) or die(mysqli_error($conn));
                        }else{
                            $getAppointCount1 = mysqli_query($conn, "SELECT COUNT(*) AS count FROM inp_patient_registration WHERE status1='1' AND MONTH(admission_date)='$currentMonthArray[1]' AND YEAR(admission_date)='$currentMonthArray[0]' AND org_id='$SessionOrgId'" ) or die(mysqli_error($conn));
                        }
                        $row1 = mysqli_fetch_assoc($getAppointCount1);
                        $count1 = $row1['count'];
                        $totalCount += $count1;
                        // if($SessionUserId == "1"){
                        //     $getAppointCount2 = mysqli_query($conn, "SELECT COUNT(*) AS count FROM inp_patient_registration WHERE status1='1' AND MONTH(admission_date)='$currentMonthArray[1]' AND YEAR(admission_date)='$currentMonthArray[0]'") or die(mysqli_error($conn));
                        // }else{
                        //     $getAppointCount2 = mysqli_query($conn, "SELECT COUNT(*) AS count FROM inp_patient_registration WHERE status1='1' AND MONTH(admission_date)='$currentMonthArray[1]' AND YEAR(admission_date)='$currentMonthArray[0]' AND org_id='$SessionOrgId'") or die(mysqli_error($conn));
                        // }
                        // $row2 = mysqli_fetch_assoc($getAppointCount2);
                        // $count2 = $row2['count'];
                        // $totalCount += $count2;
                        
                        //   // previews month count of status 1.
                        $totalCountTwo = 0;
                        if($SessionUserId == "1"){
                            $getAppointCount5 = mysqli_query($conn, "SELECT COUNT(*) AS count FROM inp_patient_registration WHERE status1='1' AND MONTH(admission_date)='$PreviousMonthArray[1]' AND YEAR(admission_date)='$PreviousMonthArray[0]'") or die(mysqli_error($conn));
                        }else{
                            $getAppointCount5 = mysqli_query($conn, "SELECT COUNT(*) AS count FROM inp_patient_registration WHERE status1='1' AND MONTH(admission_date)='$PreviousMonthArray[1]' AND YEAR(admission_date)='$PreviousMonthArray[0]' AND org_id='$SessionOrgId'") or die(mysqli_error($conn));
                        }
                        $row5 = mysqli_fetch_assoc($getAppointCount5);
                        $count5 = $row5['count'];
                        $totalCountTwo += $count5;
                        // if($SessionUserId == "1"){
                        //     $getAppointCount6 = mysqli_query($conn, "SELECT COUNT(*) AS count FROM inp_patient_registration WHERE status1='1' AND MONTH(admission_date)='$PreviousMonthArray[1]' AND YEAR(admission_date)='$PreviousMonthArray[0]'") or die(mysqli_error($conn));
                        // }else{
                        //     $getAppointCount6 = mysqli_query($conn, "SELECT COUNT(*) AS count FROM inp_patient_registration WHERE status1='1' AND MONTH(admission_date)='$PreviousMonthArray[1]' AND YEAR(admission_date)='$PreviousMonthArray[0]' AND org_id='$SessionOrgId' ") or die(mysqli_error($conn));
                        // }
                        // $row6 = mysqli_fetch_assoc($getAppointCount6);
                        // $count6 = $row6['count'];
                        // $totalCountTwo += $count6;


                    
                        $CurrentMonthAD = $totalCount;   
                        $PreviousMonthAD = $totalCountTwo;
                        $diff = $CurrentMonthAD - $PreviousMonthAD;
                        
                        $percentage = calculatePercentage($diff, $PreviousMonthAD);

                    ?>
                    <span><?php   echo $totalCount; ?></span>    
                    <div class="progress mt-2 mb-1" data-height="8">
                      <div class="progress-bar l-bg-purple" role="progressbar" data-width="<?=$percentage?>%" aria-valuenow="25"
                        aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    <p class="mb-0 text-sm">

                      <?php
                         $iconClass = "fa-arrow-up";
                         $PerText = "Increment";
                      if($diff < 0){
                          $iconClass = "fa-arrow-down";
                          $PerText = "Decrement";
                      }
                      ?>
                      <span class="mr-2"><i class="fa <?=$iconClass?>"></i> <?=$percentage?>% </span>
                      <span class="text-nowrap"><?=$PerText?></span>

                    </p>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-xl-3 col-lg-6">
              <div class="card l-bg-style2">
                <div class="card-statistic-3" style="height: 131px;">
                  <div class="card-icon card-icon-large"><i class="fa fa-briefcase"></i></div>
                  <div class="card-content">
                    <h4 class="card-title">SERVICES</h4>
                    
                    <?php
                        if($SessionUserId == "1"){
                      $getservice=mysqli_query($conn,"SELECT COUNT(1) FROM services WHERE status='1'");
                        }else{
                          $getservice=mysqli_query($conn,"SELECT COUNT(1) FROM services WHERE status='1' AND org_id='$SessionOrgId'");
                        }
                      $resservice=mysqli_fetch_array($getservice);
                      $countservice=$resservice[0];                      
                    ?>

                    <span><?php   echo $countservice; ?></span>
                    <!-- <div class="progress mt-1 mb-1" data-height="8">
                      <div class="progress-bar l-bg-orange" role="progressbar" data-width="<?php   echo $countservice; ?>%" aria-valuenow="25"
                        aria-valuemin="0" aria-valuemax="100">
                      </div>
                    </div> -->
                    <!-- <p class="mb-0 text-sm">
                      <span class="mr-2"><i class="fa fa-arrow-up"></i> <?php   echo $countservice; ?>%</span>
                      <span class="text-nowrap">Services</span>
                    </p> -->
                  </div>
                </div>
              </div>
            </div>
            <div class="col-xl-3 col-lg-6">
              <div class="card l-bg-style3">
                <div class="card-statistic-3" style="height: 131px;">
                  <div class="card-icon card-icon-large"><i class="fa fa-user-md"></i></div>
                  <div class="card-content" >
                    <h4 class="card-title" > DOCTORS</h4>
                    <?php
                             if($SessionUserId == "1"){
                      $getdoctor=mysqli_query($conn,"SELECT COUNT(1) FROM doctors WHERE status='1'");
                             }else{
                              $getdoctor=mysqli_query($conn,"SELECT COUNT(1) FROM doctors WHERE status='1' AND org_id='$SessionOrgId'");
                             }
                      $resdoctor=mysqli_fetch_array($getdoctor);
                      $countdocters=$resdoctor[0];                      
                    ?>
                    <span><?php   echo $countdocters; ?></span>
                    <!-- <div class="progress mt-1 mb-1" data-height="8">
                      <div class="progress-bar l-bg-cyan" role="progressbar" data-width="<?php   echo $countdocters; ?>%" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                    </div> -->
                    <!-- <p class="mb-0 text-sm">
                      <span class="mr-2"><i class="fa fa-arrow-up"></i> <?php   echo $countdocters; ?>%</span>
                      <span class="text-nowrap">Doctors</span>
                    </p> -->
                  </div>
                </div>
              </div>
            </div>

            <div class="col-xl-3 col-lg-6">
              <div class="card l-bg-style4">
                <div class="card-statistic-3" style="height: 131px;">
                  <div class="card-icon card-icon-large"><i class="fa fa-id-card-alt"></i></div>
                  <div class="card-content">
                    <h4 class="card-title"> DEPARTMENTS</h4>
                    <?php
                      if($SessionUserId == "1"){
                      $getdepartment=mysqli_query($conn,"SELECT COUNT(1) FROM department WHERE status='1'");
                      }else{
                        $getdepartment=mysqli_query($conn,"SELECT COUNT(1) FROM department WHERE status='1' AND org_id='$SessionOrgId'"); 
                      }
                      $resdepartment=mysqli_fetch_array($getdepartment);
                      $countdepartments=$resdepartment[0];                      
                    ?>
                    <span><?php   echo $countdepartments; ?></span>
                    <!-- <div class="progress mt-1 mb-1" data-height="8">
                      <div class="progress-bar l-bg-green" role="progressbar" data-width="<?php   echo $countdepartments; ?>%" aria-valuenow="25"
                        aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    <p class="mb-0 text-sm">
                      <span class="mr-2"><i class="fa fa-arrow-up"></i> <?php   echo $countdepartments; ?>%</span>
                      <span class="text-nowrap">Departments</span>
                    </p> -->
                  </div>
                </div>
              </div>
            </div>
          </div>

<!-- Patient Info Card -->
<div class="row mt-3">
    <div class="col-12">
        <div class="card shadow-sm">
            <div class="card-body">

                <?php if ($SessionUserId == "1" && $SessionRoleId == "1") { ?>
                    <!-- Organization Selector for Super Admin -->
                    <div class="row mb-3">
                        <div class="col-12">
                            <label for="organizations">Organization <span class="text-danger">*</span></label>
                            <select class="form-control form-select" name="organizations" id="organizations" onchange="fetchpatientdetails()" <?= !empty($orgId) ? 'disabled' : '' ?>>
                                <option value="">Select Organization</option>
                                <?php
                                $GetOrganization = mysqli_query($conn, "SELECT org_id, organization_name FROM organization WHERE status='1' ORDER BY org_id ASC");
                                while ($ResOrganization = mysqli_fetch_object($GetOrganization)) {
                                    $selectedOrgId = !empty($orgId) ? $orgId : $SessionOrgId;
                                    $selected = ($selectedOrgId == $ResOrganization->org_id) ? 'selected' : '';
                                    echo '<option value="'.$ResOrganization->org_id.'" '.$selected.'>'.$ResOrganization->organization_name.'</option>';
                                }
                                ?>
                            </select>
                        </div>
                    </div>

                    <!-- Patient fields in one row -->
                    <div class="row">
                        <div class="col-lg-3 col-md-6 mb-3">
                            <label for="patient_name"><i class="fa fa-user"></i> Patient Name <span class="text-danger">*</span></label>
                            <select class="form-control form-select" name="patient_name" id="patient_name">
                                <option value="">Select Patient Name</option>
                            </select>
                        </div>
                        <div class="col-lg-3 col-md-6 mb-3">
                            <label for="mobile_number"><i class="fa fa-phone"></i> Mobile <span class="text-danger">*</span></label>
                            <select class="form-control form-select" name="mobile_number" id="mobile_number">
                                <option value="">Select Mobile Number</option>
                            </select>
                        </div>
                        <div class="col-lg-3 col-md-6 mb-3">
                            <label for="patient_id"><i class="fa fa-id-card"></i> Patient ID <span class="text-danger">*</span></label>
                            <select class="form-control form-select" name="patient_id" id="patient_id">
                                <option value="">Select Patient ID</option>
                            </select>
                        </div>
                        <div class="col-lg-3 col-md-6 mb-3">
                            <label for="appointment_id"><i class="fa fa-calendar-check"></i> Appointment ID <span class="text-danger">*</span></label>
                            <select class="form-control form-select" name="appointment_id" id="appointment_id">
                                <option value="">Select Appointment ID</option>
                            </select>
                        </div>
                    </div>

                <?php } else { ?>

                    <!-- For non-super admins: hidden org input -->
                    <input type="hidden" name="organizations" id="organizations" value="<?= $SessionOrgId ?>" />

                    <!-- All patient fields in one row -->
                    <div class="row">
                        <div class="col-lg-3 col-md-6 mb-3">
                            <label for="patient_name"><i class="fa fa-user"></i> Patient Name <span class="text-danger">*</span></label>
                            <select class="form-control form-select" name="patient_name" id="patient_name">
                                <option value="">Select Patient Name</option>
                            </select>
                        </div>
                        <div class="col-lg-3 col-md-6 mb-3">
                            <label for="mobile_number"><i class="fa fa-phone"></i> Mobile <span class="text-danger">*</span></label>
                            <select class="form-control form-select" name="mobile_number" id="mobile_number">
                                <option value="">Select Mobile Number</option>
                            </select>
                        </div>
                        <div class="col-lg-3 col-md-6 mb-3">
                            <label for="patient_id"><i class="fa fa-id-card"></i> Patient ID <span class="text-danger">*</span></label>
                            <select class="form-control form-select" name="patient_id" id="patient_id">
                                <option value="">Select Patient ID</option>
                            </select>
                        </div>
                        <div class="col-lg-3 col-md-6 mb-3">
                            <label for="appointment_id"><i class="fa fa-calendar-check"></i> Appointment ID <span class="text-danger">*</span></label>
                            <select class="form-control form-select" name="appointment_id" id="appointment_id">
                                <option value="">Select Appointment ID</option>
                            </select>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>
</div>


          <div class="row">
            <div class="col-12 col-sm-12 col-md-12 col-lg-6 col-xl-6">
              <div class="card">
                <div class="card-header">
                  <h4>Newly Admitted Patients</h4>
                  <div class="card-header-form">
                    <form>
                      <div class="input-group" >
                      <input type="date" class="form-control" name="date" id="date" onchange="GetAppointDate()" value="<?php echo date("Y-m-d"); ?>"> 
                      </div>
                    </form>
                  </div>
                </div>
                <div class="card-body" >
                  <div class="table-responsive collapse1" >
                    <table class="table table">
                      <thead>
                        <tr>
                          <th><b>S.NO</b></th>
                           <th><b>Patient ID</b></th>
                           <th><b>Application ID</b></th>
                           <th><b>Patient Name</b></th>
                           <th><b>Category</b></th>
                          <th><b>Admitted Ward</b></th>
                        </tr>
                      </thead> 
                      <tbody id="tabledata" >
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-12 col-sm-12 col-md-12 col-lg-6 col-xl-6">
              <div class="card">
                <div class="card-header">
                  <h4>Admitted Patients</h4>
                  <div class="card-header-form">
                    <form>
                     <div class="input-group" >
                      <input type="date" class="form-control" name="date3" id="date3" onchange="GetAdmit()" value="<?php echo date("Y-m-d"); ?>"> 
                      </div>
                    </form>
                  </div>
                </div>
                <div class="card-body" >
                  <div class="table-responsive collapse1" id="proTeamScroll" >
                    <table class="table table">
                      <thead>
                         <tr>
                          <th><b>S.NO</b></th>
                           <th><b>Patient ID</b></th>
                           <th><b>Application ID</b></th>
                           <th><b>Patient Name</b></th>
                           <th><b>Category</b></th>
                          <th><b>Admitted Ward</b></th>
                        </tr>
                      </thead>
                      <tbody id="tableadmited">
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="row">
          <div class="col-12 col-sm-12 col-md-12 col-lg-6 col-xl-6">
              <div class="card">
                <div class="card-header ">
                  <h4>Discharged Patients
                  </h4>
                  <div class="card-header-form">
                    <form>
                      <div class="input-group" >
                      <input type="date" class="form-control" name="date1" id="date1" onchange="GetDischarge()" value="<?php echo date("Y-m-d"); ?>"> 
                      </div>
                    </form>
                  </div>
                </div>
                <div class="card-body" >
                  <div class="table-responsive collapse1 " id="proTeamScroll"  >
                    <table class="table table">
                      <thead>
                        <tr>
                          <th><b>S.No</b></th>
                            <th><b>Application ID</b></th>
                            <th><b>Patient Name</b></th>                 
                          <th><b>Patient Category</b></th>
                          <th><b>Admited Ward</b></th>
                          <th><b>LOS</b></th>
                        </tr>
                      </thead>
                      <tbody id="tabledischarge">
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-md-12 col-lg-6 col-xl-6 ">
              <div class="card">
                <div class="card-header " >
                  <h4>All In-Patients</h4>

                  <div class="card-header-action">
                    <ul class="nav nav-pills" role="tablist" id="chart-tabs">
                      <li class="nav-item" role="presentation">
                      <?php
                            $currentYear = date("Y");
                            $yearsToShow = 2;
                            $startYear = $currentYear - $yearsToShow;
                            $endYear = $currentYear + $yearsToShow;
                            ?>

                            <select class="form-select shadow" name="year" id="year" >
                                <?php
                                for ($year = $startYear; $year <= $endYear; $year++) {
                                    $selected = ($year == $currentYear) ? 'selected' : '';
                                    echo "<option value='$year' $selected>$year</option>";
                                }
                                ?>
                            </select>
                      </li>
                    </ul>
                  </div>
                </div>
                <div class="card-body">
                  <div id="chart"></div>
                </div>
              </div>
            </div>
          </div>
    </section>
</div>
<?php
function getAppointmentsByYear($conn, $year) {
  $appointments = array(); 
  $getAppoint1 = mysqli_query($conn, "SELECT admission_date FROM inp_patient_registration WHERE  YEAR(admission_date) = '$year' AND status1='1'");
  while ($resAppoint1 = mysqli_fetch_object($getAppoint1)) {
      $shortMonth = date("M", strtotime($resAppoint1->admission_date));
      $appointments[] = $shortMonth; 
  }

  $getAppoint2 = mysqli_query($conn, "SELECT admission_date FROM inp_patient_registration WHERE  YEAR(admission_date) = '$year' AND org_id='$SessionOrgId' AND status1='1'");
  while ($resAppoint2 = mysqli_fetch_object($getAppoint2)) {
      $shortMonth = date("M", strtotime($resAppoint2->admission_date));
      $appointments[] = $shortMonth;
  }

  $allShortMonths = array('Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec');

  $monthYearCountArray = array_count_values($appointments);

  foreach ($allShortMonths as $shortMonth) {
      if (!isset($monthYearCountArray[$shortMonth])) {
          $monthYearCountArray[$shortMonth] = 0;
      }
  }

  $sortedMonthYearCountArray = array();
  foreach ($allShortMonths as $shortMonth) {
      $sortedMonthYearCountArray[$shortMonth] = $monthYearCountArray[$shortMonth];
  }

  $shortMonths = array_keys($sortedMonthYearCountArray);
  $countData = array_values($sortedMonthYearCountArray);

  return array('shortMonths' => $shortMonths, 'countData' => $countData);
}
$year = isset($_POST['year']) ? intval($_POST['year']) : date('Y'); 
$dataForYear = getAppointmentsByYear($conn, $year);
$jsonShortMonths = json_encode($dataForYear['shortMonths']);
$jsonCountData = json_encode($dataForYear['countData']);
?>
<?php require_once("ajax/footer.php")?>
<script>

$(document).ready(function() {
    
    function debounce(fn, delay) {
        let timer = null;
        return function() {
            let context = this, args = arguments;
            clearTimeout(timer);
            timer = setTimeout(() => fn.apply(context, args), delay);
        };
    }
    function initPatientSelect(selector, fieldKey) {
        $(selector).select2({
            placeholder: 'Select',
            allowClear: true,
            width: '100%',
            ajax: {
                url: 'ajax/ipdashbord/get_patient_data.php',
                type: 'POST',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    return {
                        search: params.term || '',
                        org_id: $('#organizations').val() || '',
                        field: fieldKey
                    };
                },
                processResults: function(data) {
                    return {
                        results: data[fieldKey] || []
                    };
                },
                cache: true
            }
        });
    }
    initPatientSelect('#patient_name', 'patient_name');
    initPatientSelect('#mobile_number', 'mobile_number');
    initPatientSelect('#patient_id', 'patient_id');
    initPatientSelect('#appointment_id', 'appointment_id');
    $('#organizations').on('change', function() {
        $('#patient_name, #mobile_number, #patient_id, #appointment_id').val(null).trigger('change');
    });
    $('#patient_name, #mobile_number, #patient_id, #appointment_id').on('select2:select', function(e) {
        let patient_registration_id = e.params.data.id;
        if (!patient_registration_id) return;
        let changedField = e.target.id;
        $.ajax({
            url: 'ajax/ipdashbord/patientinfo.php',
            type: 'POST',
            dataType: 'json',
            data: { patient_registration_id: patient_registration_id },
            success: function(data) {
                if (data.error) {
                    console.error(data.error);
                    return;
                }
                function updateSelect(selector, text) {
                    if (selector !== changedField) {
                        let $select = $('#' + selector);
                        let option = new Option(text, data.patient_registration_id, true, true);
                        $select.empty().append(option).trigger('change');
                    }
                }
                updateSelect('patient_name', data.patient_name);
                updateSelect('mobile_number', data.mobile_number);
                updateSelect('patient_id', data.patient_id);
                updateSelect('appointment_id', data.appointment_id);
            },
            error: function(xhr, status, error) {
                console.error('Failed to fetch patient full info:', error);
            }
        });
    });
});


  var jsonMonthsYears = <?php echo $jsonShortMonths; ?>;
  var jsonCountData = <?php echo $jsonCountData; ?>;

  $("document").ready(function() {
    GetAppointDate();
   GetAdmit();
    GetDischarge();
    renderChart();
  });

  function renderChart() {
    var options = {
      series: [
        {
          name: "Appointments",
          data: jsonCountData,
        },
      ],
      chart: {
        height: 380,
        type: "area",
        dropShadow: {
          enabled: true,
          opacity: 0.3,
          blur: 5,
          left: -7,
          top: 22,
        },
        toolbar: {
          show: false,
        },
      },
      colors: ["#8b31d0", "#757575"],
      dataLabels: {
        enabled: false,
      },
      stroke: {
        show: true,
        curve: "smooth",
        width: 3,
        lineCap: "square",
      },
      xaxis: {
        categories: jsonMonthsYears,
        style: {
          colors: "#8e8da4",
        },
      },
      yaxis: {
        labels: {
          offsetX: 0,
          offsetY: 0,
          style: {
            color: "#8e8da4",
          },
        },
      },
      legend: {
        position: "top",
        horizontalAlign: "right",
        markers: {
          width: 10,
          height: 10,
        },
        itemMargin: {
          horizontal: 0,
          vertical: 20,
        },
        labels: {
          colors: "#8e8da4",
          useSeriesColors: false,
        },
      },
      tooltip: {
        theme: "dark",
        marker: {
          show: true,
        },
        x: {
          show: true,
        },
      },
      fill: {
        type: "gradient",
        gradient: {
          type: "vertical",
          shadeIntensity: 1,
          inverseColors: !1,
          opacityFrom: 0.28,
          opacityTo: 0.05,
          stops: [45, 100],
        },
      },
    };

    var chart = new ApexCharts(document.querySelector("#chart"), options);
    chart.render();

    $('#year').change(function (e) {
      var id = this.value;
      if(id) {
        $.ajax({
          url: 'ajax/dashbord/getmonthyear.php',
          type: 'post',
          data: {
            year: id
          },
          success: function(data) {
            var response = JSON.parse(data);
            
            var year = JSON.parse(response.year);

            chart.updateSeries([
              {
                name: "Appointments",
                data: year
              }
            ]);
          },
        });
        
      }
    });
  }

  function renderChart1(val) {
            // alert(val)

            var id = val; 
        // $('#year').on("#chart", function (e) {     
        if(id) {
          
          chart.updateSeries([
            {
              name: "income",
              data: [1, 8, 6, 0, 0, 0, 5, 0]
            }
            ]);
      }       
  }
function GetAppointDate(){
    var add_date = $('#date').val();
    console.log("Selected date:", add_date);
    // alert(add_date) // Check the format
    
    if (!add_date) {
        alert("Please select a date.");
        return;
    }
    
    $.ajax({
        url: 'ajax/ipdashbord/getdate.php',
        type: 'POST',
        data: { 'add_date': add_date },
        success: function(data) {
            console.log("Full response:", data);
            $("#tabledata").html(data);
        },
        error: function(xhr, status, error) {
            console.log("AJAX Error:", status, error);
            console.log("Response text:", xhr.responseText);
        }
    });
}




function GetAdmit() {
    var add_date = $('#date3').val(); 
    console.log("Selected date:", add_date);

    if (!add_date) {
        alert("Please select a date.");
        return;
    }

    $.ajax({
        url: 'ajax/ipdashbord/getadmit.php',
        type: 'POST',
        data: { 'add_date': add_date },
        success: function(data) {
            console.log("Full response:", data);
            $('#tableadmited').html(data);
        },
        error: function(xhr, status, error) {
            console.error("AJAX Error:", status, error);
            console.error("Response text:", xhr.responseText);
        }
    });
}


// $(document).on("click" ,".clickable-row" ,function() {
//     var appointmentId = $(this).data("appoint-register-id");
//     var orgid=$(this).data("org-id");
//     var appointid=$(this).data("appoint-id");
//     if (appointmentId) {
//         window.location.href = "prescription.php?appointRegisterId=" + appointmentId+"&OrgId=" + orgid+"&AppointId=" + appointid+"";
//     }
// });


function GetDischarge() {
    var add_date = $('#date1').val(); 
    console.log("Selected date:", add_date);

    if (!add_date) {
        alert("Please select a date.");
        return;
    }

    $.ajax({
        url: 'ajax/ipdashbord/getdischarge.php',
        type: 'POST',
        data: { 'add_date': add_date },
        success: function(data) {
            console.log("Full response:", data);
            $('#tabledischarge').html(data);
        },
        error: function(xhr, status, error) {
            console.error("AJAX Error:", status, error);
            console.error("Response text:", xhr.responseText);
        }
    });
}
</script>           