<?php
require_once("ajax/header.php");

?>

<style>
  @media print {
  .custom-print-style {
    width: 100% ;
  }
}

.print-div {
      width: 148mm; /* A4 width is 210mm, so half of it is 105mm */
      height: 210mm; /* A4 height is 297mm */
      border: 1px solid black;
      padding: 10px;
      box-sizing: border-box;
    }
</style>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<!-- Main Content -->
<div class="main-content">
  <section class="section">                     
  <ul class="breadcrumb breadcrumb-style ">
        <li class="breadcrumb-item">
              <h4 class="page-title m-b-0">All Patient</h4>
            </li>
            <li class="breadcrumb-item">
                <a href="dashboard.php">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-home">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                        <polyline points="9 22 9 12 15 12 15 22"></polyline>
                    </svg>
                </a>
                <li class="breadcrumb-item active">Reports</li>
            <li class="breadcrumb-item active">All Patient</li>
        </ul>  
    <div class="card">
        <div class="card-header">
           <h4>All Patient Reports</h4>
        </div>
        <div class="col-12 col-md-12 col-lg-12">                
            <form method="POST" id="FormId" action="" enctype="multipart/form-data" class="needs-validation" novalidate="">
                <input type="hidden" name="patient_code" id="patient_code" value="" >
                <div class="card-body">

                <?php
                if($SessionUserId =="1"){
                    ?>
                    <div class="row">
                        <div class="form-group col-lg-3 col-sm-12">
                            <label for="Patient Name"><i class="bi bi-person-fill"></i> Patient Name <span class="text-danger">*</span> </label>
                            <select type="text" class="form-control form-select patient_name"  name="patient_name" id="patient_name"  placeholder="Select Patient Name" onchange="GetNameByNumber()">
                            <option value="" >Select Patient Name</option>
                            <?php
                            // if($SessionUserId == "1"){
                                $getPrescriptionData=mysqli_query($conn, "SELECT DISTINCT(patient_uid), appoint_register_id, create_date_time FROM prescripition WHERE status='1' ORDER BY prescription_id DESC") or die(mysqli_error($conn));
                            // }else{
                            //     $getPrescriptionData=mysqli_query($conn, "SELECT DISTINCT(patient_uid), appoint_register_id, create_date_time FROM prescripition WHERE status='1' AND org_id='$SessionOrgId' ORDER BY create_date_time DESC") or die(mysqli_error($conn));
                            // }
                            $PatientNamesArray =[];
                                while($resPrescriptionData=mysqli_fetch_object($getPrescriptionData)){
                                    $id=$resPrescriptionData->patient_uid;
                                    $Aid=$resPrescriptionData->appoint_register_id;
                                    $DateTime=$resPrescriptionData->create_date_time;

                                    if($SessionUserId == "1"){
                                        $getTest = mysqli_query($conn, "SELECT DISTINCT patient_name FROM appointment_online WHERE appoint_status='1' AND appoint_unicode='$id' AND appoint_register_id='$Aid' ORDER BY appoint_id DESC") or die(mysqli_error($conn));
                                    } else{
                                        $getTest = mysqli_query($conn, "SELECT DISTINCT patient_name FROM appointment_online WHERE appoint_status='1' AND org_id='$SessionOrgId' AND appoint_unicode='$id' AND appoint_register_id='$Aid' ORDER BY appoint_id DESC") or die(mysqli_error($conn));
                                    }  
                                    while($row=mysqli_fetch_object($getTest)) {
                                        $PatientNamesArray[] = $row->patient_name;
                                    }
                                }
                                $PatientNamesArray = array_unique($PatientNamesArray);
                                // echo "==================";
                                // echo json_encode($PatientNamesArray);
                                for($i = 0; $i < count($PatientNamesArray); $i++) {
                            ?>
                                <option value="<?=$PatientNamesArray[$i] ?>" > <?= $PatientNamesArray[$i] ?></option>
                            <?php 
                                }
                            ?>
                            </select>
                        </div>

                        <div class="form-group col-lg-3 col-sm-12">
                            <label for="mobileNumber"><i class="fas fa-phone"></i> Mobile <span class="text-danger">*</span> </label>
                            <select type="tel" class="form-control form-select mobile_number"  name="mobile_number" id="mobile_number" placeholder="Select Mobile Number" onchange="GetPatientNameAndNumberByID()">
                                <option value="" >Select Mobile Number</option>
                                <?php
                            if($SessionUserId == "1"){
                                $getTest = mysqli_query($conn, "SELECT DISTINCT mobile_number FROM appointment_online WHERE appoint_status='1' ORDER BY appoint_id DESC") or die(mysqli_error($conn));
                            }else{
                                $getTest = mysqli_query($conn, "SELECT DISTINCT mobile_number FROM appointment_online WHERE appoint_status='1' AND org_id='$SessionOrgId' ORDER BY appoint_id DESC") or die(mysqli_error($conn));
                            }
                                    while($row=mysqli_fetch_object($getTest)) {
                                ?>
                                <option value="<?=$row->mobile_number ?>" > <?= $row->mobile_number ?> </option>
                                <?php } ?>
                            </select>
                        </div>

                        <div class="form-group col-lg-3 col-sm-12">
                                <label for="appoint_unicode"><i class="bi bi-person-vcard"></i> Patient ID <span class="text-danger">*</span> </label>
                                <select type="text" class="form-control form-select appoint_unicode"  name="appoint_unicode" id="appoint_unicode" onchange="GetNameAndNumberAndIDByID()">
                                    <option value="" >Select Patient ID</option>
                                    <?php
                                    if($SessionUserId == "1"){
                                    $getTest = mysqli_query($conn, "SELECT DISTINCT appoint_unicode FROM appointment_online WHERE appoint_status='1' ORDER BY appoint_id DESC") or die(mysqli_error($conn));
                                    }else{
                                        $getTest = mysqli_query($conn, "SELECT DISTINCT appoint_unicode FROM appointment_online WHERE appoint_status='1' AND org_id='$SessionOrgId' ORDER BY appoint_id DESC") or die(mysqli_error($conn));
                                    }
                                        while($row=mysqli_fetch_object($getTest)) {
                                    ?>
                                    <option value="<?=$row->appoint_unicode ?>" > <?= $row->appoint_unicode ?> </option>
                                    <?php } ?>
                                </select>
                        </div>
                        
                        <div class="form-group col-lg-3 col-sm-12">
                            <label for="appoint_unicode"><i class="bi bi-postcard-fill"></i> Appointment ID <span class="text-danger">*</span> </label>
                            <select type="text" class="form-control form-select appoint_register_id"  name="appoint_register_id" id="appoint_register_id">
                                <option value="" >Select Appointment ID</option>
                                <?php
                                if($SessionUserId == "1"){
                                $getTest = mysqli_query($conn, "SELECT DISTINCT appoint_register_id FROM prescripition WHERE status='1'  ORDER BY prescription_id DESC") or die(mysqli_error($conn));
                                }else{
                                    $getTest = mysqli_query($conn, "SELECT DISTINCT appoint_register_id FROM prescripition WHERE status='1'  AND org_id='$SessionOrgId' AND prescription_id ") or die(mysqli_error($conn));
                                }
                                    while($row=mysqli_fetch_object($getTest)) {
                                ?>
                                <option value="<?=$row->appoint_register_id ?>"> <?= $row->appoint_register_id ?> </option>
                                <?php } ?>
                            </select>
                        </div>

                        <div class="form-group col-lg-3 col-sm-12">
                            <label for="appoint_unicode"><i class="bi bi-buildings-fill"></i> Organization <span class="text-danger">*</span> </label>
                            <select type="text" class="form-control form-select Organization_id"  name="Organization_id" id="Organization_id">
                                <option value="" >Select Organization</option>
                                <?php
                                if($SessionUserId == "1"){
                                $getTest = mysqli_query($conn, "SELECT DISTINCT org_id FROM organization WHERE status='1'  ORDER BY org_id DESC") or die(mysqli_error($conn));
                                }else{
                                    $getTest = mysqli_query($conn, "SELECT DISTINCT org_id FROM organization WHERE status='1'  AND org_id='$SessionOrgId' AND org_id ") or die(mysqli_error($conn));
                                }
                                    while($row=mysqli_fetch_object($getTest)) {

                                    $OrgName=getUserNameByOrgId($conn, $row->org_id );
                                ?>
                                    <option value="<?=$OrgName ?>"> <?= $OrgName ?> </option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>


                    <?php

                } else{
                    ?>
                    <div class="row">
                        <div class="form-group col-lg-3 col-sm-12">
                            <label for="Patient Name"><i class="bi bi-person-fill"></i> Patient Name <span class="text-danger">*</span> </label>
                            <select type="text" class="form-control form-select patient_name"  name="patient_name" id="patient_name"  placeholder="Select Patient Name" onchange="GetNameByNumber()">
                            <option value="" >Select Patient Name</option>
                            <?php
                            // if($SessionUserId == "1"){
                            //     $getPrescriptionData=mysqli_query($conn, "SELECT DISTINCT(patient_uid), appoint_register_id, create_date_time FROM prescripition WHERE status='1' ORDER BY prescription_id DESC") or die(mysqli_error($conn));
                            // }else{
                                $getPrescriptionData=mysqli_query($conn, "SELECT DISTINCT(patient_uid), appoint_register_id, create_date_time FROM prescripition WHERE status='1' AND org_id='$SessionOrgId' ORDER BY create_date_time DESC") or die(mysqli_error($conn));
                            // }
                                $PatientNamesArray =[];
                                while($resPrescriptionData=mysqli_fetch_object($getPrescriptionData)){
                                    $id=$resPrescriptionData->patient_uid;
                                    $Aid=$resPrescriptionData->appoint_register_id;
                                    $DateTime=$resPrescriptionData->create_date_time;

                                    // if($SessionUserId == "1"){
                                    //     $getTest = mysqli_query($conn, "SELECT DISTINCT patient_name FROM appointment_online WHERE appoint_status='1' AND appoint_unicode='$id' AND appoint_register_id='$Aid' ORDER BY appoint_id DESC") or die(mysqli_error($conn));
                                    // } else{
                                        $getTest = mysqli_query($conn, "SELECT DISTINCT patient_name FROM appointment_online WHERE appoint_status='1' AND org_id='$SessionOrgId' AND appoint_unicode='$id' AND appoint_register_id='$Aid' ORDER BY appoint_id DESC") or die(mysqli_error($conn));
                                    // }
                                    while($row=mysqli_fetch_object($getTest)) {
                                        $PatientNamesArray[] = $row->patient_name;
                                    }
                                }
                                $PatientNamesArray = array_unique($PatientNamesArray);
                                // echo "==================";
                                // echo json_encode($PatientNamesArray);
                                for($i = 0; $i < count($PatientNamesArray); $i++) {
                            ?>
                                <option value="<?=$PatientNamesArray[$i] ?>" > <?= $PatientNamesArray[$i] ?></option>
                            <?php 
                                }
                            ?>
                            </select>
                        </div>

                        <div class="form-group col-lg-3 col-sm-12">
                            <label for="mobileNumber"><i class="fas fa-phone"></i> Mobile <span class="text-danger">*</span> </label>
                            <select type="tel" class="form-control form-select mobile_number"  name="mobile_number" id="mobile_number" placeholder="Select Mobile Number" onchange="GetPatientNameAndNumberByID()">
                                <option value="" >Select Mobile Number</option>
                                <?php
                            if($SessionUserId == "1"){
                                $getTest = mysqli_query($conn, "SELECT DISTINCT mobile_number FROM appointment_online WHERE appoint_status='1' ORDER BY appoint_id DESC") or die(mysqli_error($conn));
                            }else{
                                $getTest = mysqli_query($conn, "SELECT DISTINCT mobile_number FROM appointment_online WHERE appoint_status='1' AND org_id='$SessionOrgId' ORDER BY appoint_id DESC") or die(mysqli_error($conn));
                            }
                                    while($row=mysqli_fetch_object($getTest)) {
                                ?>
                                <option value="<?=$row->mobile_number ?>" > <?= $row->mobile_number ?> </option>
                                <?php } ?>
                            </select>
                        </div>

                        <div class="form-group col-lg-3 col-sm-12">
                                <label for="appoint_unicode"><i class="bi bi-person-vcard"></i> Patient ID <span class="text-danger">*</span> </label>
                                <select type="text" class="form-control form-select appoint_unicode"  name="appoint_unicode" id="appoint_unicode" onchange="GetNameAndNumberAndIDByID()">
                                    <option value="" >Select Patient ID</option>
                                    <?php
                                    if($SessionUserId == "1"){
                                    $getTest = mysqli_query($conn, "SELECT DISTINCT appoint_unicode FROM appointment_online WHERE appoint_status='1' ORDER BY appoint_id DESC") or die(mysqli_error($conn));
                                    }else{
                                        $getTest = mysqli_query($conn, "SELECT DISTINCT appoint_unicode FROM appointment_online WHERE appoint_status='1' AND org_id='$SessionOrgId' ORDER BY appoint_id DESC") or die(mysqli_error($conn));
                                    }
                                        while($row=mysqli_fetch_object($getTest)) {
                                    ?>
                                    <option value="<?=$row->appoint_unicode ?>" > <?= $row->appoint_unicode ?> </option>
                                    <?php } ?>
                                </select>
                        </div>
                        
                        <div class="form-group col-lg-3 col-sm-12">
                            <label for="appoint_unicode"><i class="bi bi-postcard-fill"></i> Appointment ID <span class="text-danger">*</span> </label>
                            <select type="text" class="form-control form-select appoint_register_id"  name="appoint_register_id" id="appoint_register_id">
                                <option value="" >Select Appointment ID</option>
                                <?php
                                if($SessionUserId == "1"){
                                $getTest = mysqli_query($conn, "SELECT DISTINCT appoint_register_id FROM prescripition WHERE status='1'  ORDER BY prescription_id DESC") or die(mysqli_error($conn));
                                }else{
                                    $getTest = mysqli_query($conn, "SELECT DISTINCT appoint_register_id FROM prescripition WHERE status='1'  AND org_id='$SessionOrgId' AND prescription_id ") or die(mysqli_error($conn));
                                }
                                    while($row=mysqli_fetch_object($getTest)) {
                                ?>
                                <option value="<?=$row->appoint_register_id ?>"> <?= $row->appoint_register_id ?> </option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                <?php
                }
                ?>

                    <div class="row">
                        <div class="card-footer text-center">
                        <button type="button" class="btn btn-primary" name="saveData" id="saveData" value="" onclick="myFunction()">Submit</button>
                        </div>
                    </div>
                </div>
            </form> 
            </div>
    </div>
  </section>
  <div class="card">
    <div class="card-header">
     <h4>All Patient Reports</h4>
    </div>

    <div class="card-body" id="showData">
      <div class="col-12 col-md-12 table-responsive">
            <!-- View Data -->
      </div>
  </div>   
</div>



<?php require_once("ajax/footer.php") ?>


<script src="https://cdn.rawgit.com/davidshimjs/qrcodejs/gh-pages/qrcode.min.js"></script>

<script>
$("document").ready(function() {
    GetNameByNumber();
    GetPatientNameAndNumberByID();
    GetNameAndNumberAndIDByID();

    $('.patient_name').select2();
    $('.mobile_number').select2();
    $('.appoint_unicode').select2();
    $('.appoint_register_id').select2();
    $('.Organization_id').select2();


    $('#patient_name').select2();
    $('#patient_name').on('change', function() {
      $('#mobile_number').val(null).trigger('change');
      $('#appoint_unicode').val(null).trigger('change');
      $('#appoint_register_id').val(null).trigger('change');
      $('#Organization_id').val(null).trigger('change');
    });
});

function GetNameByNumber() {
    var patient_name = $('#patient_name').val();

    if (!patient_name) {
        console.log("Patient name is required.");
        return;
    }
    $.ajax({
        url: 'ajax/Allpatientreports/getPatientName.php',
        type: 'POST',
        data: { patient_name: patient_name },
        dataType: 'json',
        success: function(data) {
            var mobileNumberSelect = $("#mobile_number");
            // var appointUnicodeSelect = $("#appoint_unicode");   
            // var appointRegisterIdSelect = $("#appoint_register_id");
            // var OrganizationIdSelect = $("#Organization_id");

            // Clear existing options
            mobileNumberSelect.empty();
            // appointUnicodeSelect.empty();
            // appointRegisterIdSelect.empty();
            // OrganizationIdSelect.empty();

            // console.log(data);

            $.each(data, function(_, val) {
                mobileNumberSelect.append($('<option>', {
                    value: val.mobile_number,
                    text: val.mobile_number
                }));

                // appointUnicodeSelect.append($('<option>', {
                //     value: val.appoint_unicode,
                //     text: val.appoint_unicode
                // }));

                // appointRegisterIdSelect.append($('<option>', {
                //     value: val.appoint_register_id,
                //     text: val.appoint_register_id
                // }));

                // OrganizationIdSelect.append($('<option>', {
                //     value: val.org_id, 
                //     text: val.org_name
                // }));
            });

            // Select the first option by default
            mobileNumberSelect.prop('selectedIndex', 0);
            // appointUnicodeSelect.prop('selectedIndex', 0);
            // appointRegisterIdSelect.prop('selectedIndex', 0);
            // OrganizationIdSelect.prop('selectedIndex', 0);

            GetPatientNameAndNumberByID();
        },
        error: function(err) {
            console.log(err);
        }
    });
}





function GetPatientNameAndNumberByID() {
    var patient_name = $('#patient_name').val();
    var patient_number = $('#mobile_number').val();

    if (!patient_name || !patient_number) {
        console.log("Both patient name and number are required.");
        return;
    }

    $.ajax({
        url: 'ajax/Allpatientreports/getPatientNameAndNumberById.php',
        type: 'POST',
        data: {
            patient_name: patient_name,
            patient_number: patient_number
        },
        dataType: 'json',
        success: function(data) {
            var appointUnicodeSelect = $("#appoint_unicode");
            // var appointRegisterIdSelect = $("#appoint_register_id");
            // var OrganizationIdSelect = $("#Organization_id");

            appointUnicodeSelect.empty();
            // appointRegisterIdSelect.empty();
            // OrganizationIdSelect.empty();

            $.each(data, function(_, val) {
                appointUnicodeSelect.append($('<option>', {
                    value: val.appoint_unicode,
                    text: val.appoint_unicode
                }));

                // appointRegisterIdSelect.append($('<option>', {
                //     value: val.appoint_register_id,
                //     text: val.appoint_register_id
                // }));

                
                // OrganizationIdSelect.append($('<option>', {
                //     value: val.org_id, 
                //     text: val.org_name
                // }));
            });

            // Select the first option by default
            appointUnicodeSelect.prop('selectedIndex', 0);
            // appointRegisterIdSelect.prop('selectedIndex', 0);
            // OrganizationIdSelect.prop('selectedIndex', 0);

            GetNameAndNumberAndIDByID();
        },
        error: function(xhr, status, error) {
            console.log("AJAX Error:", error);
        }
    });
}




function GetNameAndNumberAndIDByID() {
    var patient_name = $('#patient_name').val();
    var patient_number = $('#mobile_number').val();
    var appoint_unicode = $('#appoint_unicode').val();

    if (!patient_name || !patient_number || !appoint_unicode) {
        console.log("All fields are required.");
        return;
    }

    $.ajax({
        url: 'ajax/Allpatientreports/GetNameAndNumberAndIDByID.php',
        type: 'POST',
        data: {
            patient_name: patient_name,
            patient_number: patient_number,
            appoint_unicode: appoint_unicode
        },
        dataType: 'json',
        success: function(data) {
            var appointRegisterIdSelect = $("#appoint_register_id");
            var OrganizationIdSelect = $("#Organization_id");

            appointRegisterIdSelect.empty();
            OrganizationIdSelect.empty();

            $.each(data, function(_, val) {
                appointRegisterIdSelect.append($('<option>', {
                    value: val.appoint_register_id,
                    text: val.appoint_register_id
                }));
                OrganizationIdSelect.append($('<option>', {
                    value: val.org_id, 
                    text: val.org_name
                }));
            });

            // Select the first option by default
            appointRegisterIdSelect.prop('selectedIndex', 0);
            OrganizationIdSelect.prop('selectedIndex', 0);
        },
        error: function(xhr, status, error) {
            console.log("AJAX Error:", error);
        }
    });
}




function myFunction() {
      var patient_name = $('#patient_name').val();
      var patient_number = $('#mobile_number').val();
      var appoint_register_id = $('#appoint_register_id').val();
      var patient_uid = $('#appoint_unicode').val();
      var org_id = $('#Organization_id').val();
      

      if (!patient_uid) {
          $("#appoint_unicode").hide();
          return; 
        }

      if (!appoint_register_id) {
            swal('', 'Submission is empty. Please fill out the mandatory fields.', 'warning');
            return;
        }

      $.ajax({
        url: 'ajax/Allpatientreports/allreport.php',
        type: 'POST',
        data: {
          patient_name : patient_name,  
          patient_number : patient_number,
          appoint_register_id: appoint_register_id,
          patient_uid:patient_uid,
          org_id:org_id
        },
        success: function (data) {
          console.log(data);
          if (data) {
            $("#showData").html(data);
            // $("#FormId")[0].reset();
            $('.patient_name').select2();
            $('.mobile_number').select2();
            $('.appoint_unicode').select2();
            $('.appoint_register_id').select2();
            $('.Organization_id').select2();


            $('#patient_name').select2();
            $('#patient_name').on('change', function() {
            $('#mobile_number').val(null).trigger('change');
            $('#appoint_unicode').val(null).trigger('change');
            $('#appoint_register_id').val(null).trigger('change');
            $('#Organization_id').val(null).trigger('change');
            });

            $("#showData").show();
          }
        },
        error: function(err) {
            console.log(err);
        }
      });
    }


  // function myFunction(patient) {
    
  //   var patient=  $('#existing_appoint_unicode').val();
  //   if (!patient) {
      
  //     $("#showData").hide();
  //     return; 
  //   }

  //   $.ajax({
  //       url:'ajax/Allpatientreports/allreport.php',
  //       type: 'POST',
  //       data: {
  //         patient: patient
  //       },
  //       success: function (data) {
  //       console.log(data);
  //       if (data) {
  //         $("#showData").html(data);
  //         $("#FormId")[0].reset();
  //         $('.existing_patient_name').select2();
  //         $('.existing_mobile_number').select2();
  //         $('#existing_patient_name').select2();
  //         $('#existing_patient_name').on('change', function () {
  //           $('#existing_mobile_number').val(null).trigger('change');
  //           $('#existing_appoint_unicode').val('');
  //         });

  //         $("#showData").show();
  //       }
  //     }
  //  });
  // }




</script>
