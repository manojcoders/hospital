<?php
require_once("ajax/header.php");


$SessionUserId = $_SESSION['security_id'];
    $SessionRoleId = $_SESSION['role_id'];
    $SessionOrgId = $_SESSION['org_id'];

?>


<head>
  <meta charset="UTF-8">
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
  <title>Gati - Admin Dashboard Template</title>
  <!-- General CSS Files -->
  <link rel="stylesheet" href="assets/css/app.min.css">
  <!-- Template CSS -->
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="assets/css/components.css">
  <link rel="stylesheet" href="assets/bundles/jqvmap/dist/jqvmap.min.css">
  <!-- Custom style CSS -->
  <link rel="stylesheet" href="assets/css/custom.css">
  <link rel='shortcut icon' type='image/x-icon' href='assets/img/favicon.ico' />
</head>
<style>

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
.collapse1{
overflow-y:scroll;
height:300px;
}
</style>

<!-- Main Content -->
<div class="main-content">
    <section class="section">

        <!-- <ul class="breadcrumb breadcrumb-style" >
            <li class="breadcrumb-item">
                <h4 class="page-title m-b-0">Dashboard</h4>
            </li>
        </ul>

        <ul class="breadcrumb breadcrumb-style" >
            <li class="breadcrumb-item" style="z-index: 1; position: absolute; left: 91%; top: 0;">
                <div class="form-group">
                    
                </div>
            </li>
        </ul>        -->

        <ul class="breadcrumb breadcrumb-style ">
            <li class="breadcrumb-item">
              <h4 class="page-title m-b-0">Dashboard</h4>
            </li>
            <li class="breadcrumb-item">
              <a href="dashboard.php">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-home"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg></a>
            </li>
            <li class="breadcrumb-item active">Dashboard</li>
          </ul>

        <div class="row ">
          <div class="col-xl-3 col-lg-6">
            <div class="card l-bg-style1">
              <div class="card-statistic-3">
                <div class="card-icon card-icon-large"><i class="fa fa-calendar-check"></i></div>
                <div class="card-content">
                  <h4 class="card-title">Appointments</h4>
                  <?php
                  if($SessionUserId ='1' && $SessionRoleId='1'){
                    $getapointcount=mysqli_query($conn,"SELECT COUNT(1) FROM appointment_online WHERE appoint_status='1' ");

                  }else{
                    $getapointcount=mysqli_query($conn,"SELECT COUNT(1) FROM appointment_online WHERE appoint_status='1' AND org_id='$SessionOrgId' ");
                  }
                    $rescount=mysqli_fetch_array($getapointcount);
                    $count=$rescount[0];
                  ?>
                  <span><?php   echo $count; ?></span>    
                  <div class="progress mt-1 mb-1" data-height="8">
                    <div class="progress-bar l-bg-purple" role="progressbar" data-width="<?php   echo $count; ?>%" aria-valuenow="25"
                      aria-valuemin="0" aria-valuemax="100"></div>
                  </div>
                  <p class="mb-0 text-sm" style="height:31px">
                    <span class="mr-2"><i class="fa fa-arrow-up"></i> <?php   echo $count; ?>%</span>
                    <span class="text-nowrap">Appointments</span>
                  </p>
                </div>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-lg-6">
            <div class="card l-bg-style2">
              <div class="card-statistic-3">
                <div class="card-icon card-icon-large"><i class="fas fa-burn" style="font-size:120px"></i></div>
                <div class="card-content">
                  <h4 class="card-title">Blood Pressure</h4>
                  <?php
                    if($SessionUserId ='1' && $SessionRoleId='1'){
                    $getappoit=mysqli_query($conn,"SELECT systolic,diastolic FROM appointment_online WHERE appoint_status='1' ");

                    }else{
                    $getappoit=mysqli_query($conn,"SELECT systolic,diastolic FROM appointment_online WHERE appoint_status='1' AND org_id='$SessionOrgId'");

                    }
                        $resblood=mysqli_fetch_object($getappoit);
                  //   $countservice=$resservice->blood_pressure;
                  ?>
                  <div class="" data-height="40">
                    <h3><p><?=$resblood->systolic?>/<?=$resblood->diastolic?></p></h3>
                  </div>
                  <p class="mb-0 text-sm">
                    <span class="text-nowrap">Medium Blood Pressure</span>
                  </p>
                </div>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-lg-6">
            <div class="card l-bg-style3">
              <div class="card-statistic-3">
                <div class="card-icon card-icon-large"><img src="img/glucose-meter2.svg" alt="" style="width:130px"></div>
                <div class="card-content">
                  <h4 class="card-title"> Glucose Level</h4>
                  <?php
                    $getglucoselevel=mysqli_query($conn,"SELECT glucose_level FROM appointment_online WHERE org_id='$SessionOrgId'");
                    $resglucoselevel=mysqli_fetch_object($getglucoselevel);             
                  ?>
                  <div class="" data-height="40">
                    <h5 ><p><?=$resglucoselevel->glucose_level?></p></h5>
                  </div>
                  <p class="mb-0 text-sm">
                    <span class="text-nowrap">Normal Glucose level </span>
                  </p>
                </div>
              </div>
            </div>
          </div>
          
          <div class="col-xl-3 col-lg-6">
            <div class="card l-bg-style4">
              <div class="card-statistic-3">
                <div class="card-icon card-icon-large"><svg xmlns="http://www.w3.org/2000/svg" height="1em" viewBox="0 0 320 512"><path d="M160 64c-26.5 0-48 21.5-48 48V276.5c0 17.3-7.1 31.9-15.3 42.5C86.2 332.6 80 349.5 80 368c0 44.2 35.8 80 80 80s80-35.8 80-80c0-18.5-6.2-35.4-16.7-48.9c-8.2-10.6-15.3-25.2-15.3-42.5V112c0-26.5-21.5-48-48-48zM48 112C48 50.2 98.1 0 160 0s112 50.1 112 112V276.5c0 .1 .1 .3 .2 .6c.2 .6 .8 1.6 1.7 2.8c18.9 24.4 30.1 55 30.1 88.1c0 79.5-64.5 144-144 144S16 447.5 16 368c0-33.2 11.2-63.8 30.1-88.1c.9-1.2 1.5-2.2 1.7-2.8c.1-.3 .2-.5 .2-.6V112zM208 368c0 26.5-21.5 48-48 48s-48-21.5-48-48c0-20.9 13.4-38.7 32-45.3V208c0-8.8 7.2-16 16-16s16 7.2 16 16V322.7c18.6 6.6 32 24.4 32 45.3z"/></svg></div>
                <div class="card-content">
                  <h4 class="card-title"> Temperature </h4>
                  <?php
                      $gettemperature=mysqli_query($conn,"SELECT temperature FROM appointment_online WHERE org_id='$SessionOrgId' ");
                      $restemperature=mysqli_fetch_object($gettemperature);                      
                  ?>
                    <div class="" data-height="40">
                    <h3><p><?=$restemperature->temperature?></p></h3>
                  </div>
                  <p class="mb-0 text-sm">
                    <span class="text-nowrap">Normal Temperature</span>
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="row">
          <div class="col-12 col-sm-12 col-md-12 col-lg-8 col-xl-8">
            <div class="card">
              <div class="card-header">
                <h4>Patients</h4>
                <div class="card-header-form">
                  <form>
                    <div class="input-group">
                    <!-- <input type="date" class="form-control" name="date" id="date" onchange="GetAppointDate()" value="<?php echo $currentDate ?>"> -->
                      <!-- <input type="date" class="form-control" id="date" value="" onchange="GetAppointDate()"> -->
                    </div>
                  </form>
                </div>
              </div>
              <div class="card-body">
                <div class="table-responsive" id="proTeamScroll">
                  <table class="table table">
                    <thead>
                      <tr>  
                        <th><b>Patient Id</b></th>
                        <th><b>Doctor Name</b></th>
                        <th><b>Doctor Specialization</b></th>
                        <th><b>Appointment Date</b></th>
                      </tr>
                    </thead>
                    <tbody id="tabledata">

                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>

          <div class="col-12 col-sm-12 col-md-12 col-lg-4 col-xl-4">
            <div class="card">
              <div class="card-header">
                <h4>Medicines</h4>
              </div>
              <div class="card-body">
                <div class="table-responsive" id="project-team-scroll">
                  <table class="table table">
                    <thead>
                    <tr>
                        <th><b>Medicine Name</b></th>
                        <th><b>Medicine Type</b></th>
                        <th><b>Dosage</b></th>
                      </tr>
                    </thead>
                    <tbody id="tabledata1">

                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>

        </div> 
        <div class="row">
          <div class="col-12 col-sm-12 col-md-12 col-lg-8 col-xl-6">
            <div class="card">
              <div class="card-header">
                <h4>Tests</h4>
                <div class="card-header-form">
                  <form>
                    <div class="input-group">
                    <!-- <input type="date" class="form-control" name="date" id="date" onchange="GetAppointDate()" value="<?php echo $currentDate ?>"> -->
                      <!-- <input type="date" class="form-control" id="date" value="" onchange="GetAppointDate()"> -->
                    </div>
                  </form>
                </div>
              </div>
              <div class="card-body" >
                <div class="table-responsive " id="top-5-scroll"  >
                  <table class="table table">
                    <thead>
                      <tr>
                      <th><b>Tast Groups</b></th>
                        <th><b>Tast Name</b></th>
                      </tr>
                    </thead>
                    <tbody id="tabledata2">

                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>
    </section>
</div>

<?php require_once("ajax/footer.php")?>

<script>
   $("document").ready(function() {
    GetAppointDate();
    Getmedicine();
    Gettests();
    });

function GetAppointDate(){
    $.ajax({
            url: 'ajax/dashbord2/getpatienthistory.php',
            type: 'GET',
            success: function(data) {
            // alert(data);
                // console.log(data);
                    $("#tabledata").html(data);
                
            },
            error: function(err)  {
                console.log(err); 
            }
        });
}

function Getmedicine(){
    $.ajax({
            url: 'ajax/dashbord2/getpatientmedicines.php',
            type: 'GET',
            success: function(data) {
            // alert(data);
                console.log(data);
                    $("#tabledata1").html(data);
            },
            error: function(err)  {
                console.log(err); 
            }
        });
}

function Gettests(){
    $.ajax({
            url: 'ajax/dashbord2/getpatienttests.php',
            type: 'GET',
            success: function(data) {
            // alert(data);
                console.log(data);
                    $("#tabledata2").html(data);
            },
            error: function(err)  {
                console.log(err); 
            }
        });
}

</script>
            