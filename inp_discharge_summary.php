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
              <h4 class="page-title m-b-0">Discharge</h4>
            </li>
            <li class="breadcrumb-item">
                <a href="dashboard.php">
                   <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"stroke="currentColor"stroke-width="2"stroke-linecap="round"stroke-linejoin="round"class="feather discharge-icon">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                    <polyline points="16 17 21 12 16 7"></polyline>
                     <line x1="21" y1="12" x2="9" y2="12"></line>
               </svg>
                </a>
                <li class="breadcrumb-item active">Discharge</li>
            <li class="breadcrumb-item active">Summary</li>
        </ul> 
         <div class="card">
            <div class="card-header">
            <h4> Discharge Summary</h4>
            </div>

            <div class="col-12 col-md-12 col-lg-12">                
            <form method="POST" id="FormId" action="" enctype="multipart/form-data" class="needs-validation" novalidate="">
                <input type="hidden" name="patient_code" id="patient_code" value="" >
                <div class="card-body">
                <?php
                            if($SessionUserId == "1" && $SessionRoleId=="1"){
                        ?>

                            <div class="row">
                                <div class="row mb-lg-5 mb-sm-3">
                                    <div class="form-group col-lg-4 col-sm-12">
                                        <label for="Organization" class="Organization"> Organization <span class="text-danger">*</span></label>
                                        <select class="form-control form-select organizations" name="organizations" id="organizations" onchange="fetchpatientdetails()">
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
                                </div>
                            </div>

                        <?php
                            } else{
                        ?>
                            <input type="hidden" name="organizations" id="organizations" value="<?= $SessionOrgId ?>" />
                        <?php
                            }
                        ?>
                          <div class="row">
                             <div class="form-group col-lg-3 col-sm-12">
                               <label for="Patient Id"><i class="bi bi-person-fill"></i> Patient Id <span class="text-danger">*</span> </label>
                                  <select type="text" class="form-control form-select patient_id"  name="patient_id" id="patient_id"  placeholder="Select Patient Name" >
                                <option value="" >Select Patient Id</option>
                            </select>
                        </div>
                             <div class="form-group col-lg-3 col-sm-12">
                               <label for="Appointment Id"><i class="bi bi-person-fill"></i> application Id <span class="text-danger">*</span> </label>
                                  <select type="text" class="form-control form-select application_id"  name="appointment_id" id="appointment_id"  placeholder="Select Patient Name" >
                                <option value="" >Select Appointment Id</option>
                            </select>
                        </div>
                        </div>
                <div class="row">
                    <div class="card-footer text-center">
                    <button type="button" class="btn btn-primary" name="saveData" id="saveData" value="" onclick="myFunction()">Submit</button>
                    </div>
                </div>
                </div>
            </form>
          </div>
          </section>
         <div class="card">
        <div class="card-header">
            <h4> Discharge Summary</h4>
        </div>

        <div class="card-body" id="showData">
            <div class="col-12 col-md-12 table-responsive">
                

            </div>
        </div>   

    </div>
   </div>
 </div>



<?php require_once("ajax/footer.php") ?>

<script>
 
 fetchpatientdetails()

$(document).on('change', '#patient_id, #appointment_id', function() {
            const fieldName = $(this).attr('id');
            const fieldValue = $(this).val();
            patientinfo(fieldName, fieldValue);
        });

        

        function patientinfo(fieldName, fieldValue){
            const organization_id = $('#organizations').val(); 

            $.ajax({
                url: 'ajax/medreports/patientinfo.php',
                type: 'POST',
                data: {
                    organization_id,
                    fieldName,
                    fieldValue
                },
                dataType: 'json',
                success: function(response) {
                    console.log(response);
                    if (response.success) {
                        updateSelect2('#patient_id', response.data.patient_id, response.data.patient_registration_id);
                        updateSelect2('#appointment_id', response.data.appointment_id, response.data.patient_registration_id );
                    } else {
                        console.log("No matching patient found.");
                    }
                },
                error: function(error) {
                    console.log("Error fetching patient data.", error);
                }
            });
        }
        function updateSelect2(selector, value, id) {
            const $select = $(selector);

            if ($select.find("option[value='" + id + "']").length === 0) {
                const newOption = new Option(value, id, true, true);
                $select.append(newOption).trigger('change.select2');
                console.log('1');
            } else {
                $select.val(id).trigger('change.select2');
                console.log('2');
            }
        } 

    // 1. Load patients when organization is selected
   function fetchpatientdetails() {
    const orgId = $("#organizations").val();

    if (orgId) {
        $.ajax({
            url: "ajax/medreports/fetchpatient.php",
            method: "GET",
            dataType: "json",
            data: { org_id: orgId },
            success: function (data) {
                // console.log(data);
                $('#patient_id').empty().append('<option value="">Select Patient Id</option>');
                $('#appointment_id').empty().append('<option value="">Select Appointment Id</option>');

                $.each(data, function(index, patient) {
                    $('#patient_id').append(
                        $('<option>', {
                            value: patient.id,
                            text: patient.name
                        })
                    );
                });
            },
            error: function(error) {
                console.log("Error fetching patients:", error);
            }
        });
    } else {
        $('#patient_id').empty().append('<option value="">Select Patient Id</option>');
        $('#appointment_id').empty().append('<option value="">Select Appointment Id</option>');
    }
}

function myFunction() {
    var patient_id = $('#patient_id').val();

    var appointment_id = $('#appointment_id').val();
    // var patient_registration_id  = $('#patient_registration_id ').val();
    var org_id = $("#organizations").val();

      if (!appointment_id ) {
            swal('', 'Submission is empty. Please fill out the mandatory fields.', 'warning');
            return;
        }

      $.ajax({
        url: 'ajax/medreports/GetAppointmentID.php',
        type: 'POST',
        data: {
          patient_id: patient_id,
          appointment_id: appointment_id,
        //   patient_registration_id : patient_registration_id ,
          org_id: org_id
        },
        success: function (data) {
          // console.log(data);
          if (data) {
            $("#showData").html(data);
            // $("#FormId")[0].reset();
            // $('.patient_name').select2();
            // $('.mobile_number').select2();
            // $('.appoint_unicode').select2();
            // $('.appoint_register_id').select2();
            // $('.Organization_id').select2();


            // $('#patient_name').select2();
            // $('#patient_name').on('change', function() {
            // $('#mobile_number').val(null).trigger('change');
            // $('#appoint_unicode').val(null).trigger('change');
            // $('#appoint_register_id').val(null).trigger('change');
            // $('#Organization_id').val(null).trigger('change');
            // });

            $("#showData").show();
          }
        }
      });
    }

   
</script>