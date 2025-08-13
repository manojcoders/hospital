<?php
require_once("ajax/header.php");

?>

<!-- Main Content -->
<div class="main-content">
    <section class="section">
        <ul class="breadcrumb breadcrumb-style ">
            <li class="breadcrumb-item">
                <h4 class="page-title m-b-0">Patients</h4>
            </li>
            <li class="breadcrumb-item active">Add/Modify 
                Patients
            </li>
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
                    <h4>Patients</h4>
                </div>
                
                <form method="POST" id="FormId" action="" enctype="multipart/form-data" class="">
                    <input type="hidden" name="patient_id" id="patient_id" value="" >
                    <div class="card-body">
                        <div class="row">
                            <div class="form-group col-lg-4 col-sm-12">
                                <label for="patient_name"> Patient Name <span class="text-danger">*</span> </label>
                                <input class="form-control" name="patient_name" id="patient_name" placeholder="Name" pattern="^([a-zA-Z]{0,}\s[a-zA-Z]{1,}'?-?[a-zA-Z]{0,}\s?([a-zA-Z]{1,})?)" title=" English letters, spaces and the following symbols ' - . are not allowed Max length determined by ng-maxlength for better error messaging" value="" required>
                            </div>
                            
                            <div class="form-group col-lg-4 col-sm-12">
                                <label for="gender_type"> Gender <span class="text-danger">*</span> </label>
                                <select class="form-control form-select" name="gender_type" id="gender_type" required>
                                    <option value=""> Select Option </option>
                                    <option value="Male"> Male </option>
                                    <option value="Female"> Female </option>
                                    <option value="Other"> Other </option>
                                </select>
                            </div>

                            <div class="form-group col-lg-4 col-sm-12">
                                <label for="age_type"> Age/Dob <span class="text-danger">*</span> </label>
                                <input type="date" class="form-control" name="age_type" id="age_type" value="" required>
                            </div>
                            
                            <div class="form-group col-lg-4 col-sm-12">
                                <label for="mobile_type"> Mobile <span class="text-danger">*</span> </label>
                                <!-- <input type="text" class="form-control" name="mobile_type" id="mobile_type" maxlength="10" pattern="[7-9]{1}[0-9]{9}" value="" required> -->
                                <input type ="text" class="form-control" name="mobile_type" id="mobile_type" pattern="[7-9]{1}[0-9]{9}" title="Please use a 10 digit telephone number with no dashes or dots" maxlength="10" required>
                            </div>

                            <div class="form-group col-lg-4 col-sm-12">
                                <label for="email_type"> Email </label><span class="text-danger">*</span>
                                <input type="email" class="form-control" name="email_type" id="email_type" aria-describedby="inputGroupPrepend" value="" required>
                            </div>

                            <div class="form-group col-lg-2 col-sm-12">
                                <label for="height_type"> Height </label><span class="text-danger">*</span>
                                <input class="form-control" name="height_type" id="height_type" pattern="[0-9]{3}" title="Phone number with 0-3 and remaing 3 digit with 0-3" value="" required placeholder="Only centimeters ">
                            </div>

                            <div class="form-group col-lg-2 col-sm-12">
                                <label for="weight_type"> Weight </label><span class="text-danger">*</span>
                                <input class="form-control" name="weight_type" id="weight_type" value="" required placeholder="Only Kgs ">
                            </div>

                            <div class="form-group col-lg-2 col-sm-12">
                                <label for="existing_type"> Existing ID </label>
                                <input class="form-control" name="existing_type" id="existing_type" value="" required>
                            </div>

                            <div class="form-group col-lg-2 col-sm-12">
                                <label for="bloodGroup_type"> Blood Group </label><span class="text-danger">*</span>
                                <select class="form-control form-select" name="bloodGroup_type" id="bloodGroup_type" required>
                                    <option value=""> Select Option </option>
                                    <option value="Ab+"> Ab+ </option>
                                    <option value="ab-"> Ab- </option>
                                    <option value="b+"> B+ </option>
                                    <option value="b-"> B- </option>
                                    <option value="o+"> O+ </option>
                                    <option value="o-"> O- </option>
                                    <option value="bombayBloodGroup"> bombay Blood Group </option>
                                </select>
                            </div>

                            <div class="form-group col-lg-2 col-sm-12">
                                <label for="referred_type"> Referred By </label>
                                <input class="form-control" name="referred_type" id="referred_type" value="" required placeholder="Dr.">
                            </div>

                            <div class="form-group col-lg-2 col-sm-12">
                                <label for="channel_type"> Channel </label>
                                <input class="form-control" name="channel_type" id="channel_type" value="" required>
                            </div>

                            <div class="form-group col-lg-4 col-sm-12">
                                <label for="address_type"> Address </label>
                                <textarea class="form-control" name="address_type" id="address_type" value="" required></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer text-center">
                        <button class="btn btn-primary" name="saveData" id="saveData" value="">Submit</button>
                    </div>
                </form>
            </div>

            <div class="card">
                <div class="card-header">
                    <h4>Patient List</h4>
                </div>

                <div class="card-body">
                    <div class="col-12 col-md-12 table-responsive">
                        <table class="table" id="tableExportPatient" style="width:100%;">
                            <thead class="text-center">
                                <tr>
                                    <th> S.No </th>
                                    <th> Patient Name </th>
                                    <th> Gender </th>
                                    <th> Age/DOB </th>
                                    <th> Mobile </th>
                                    <th> Email </th>
                                    <th> Height </th>
                                    <th> Weight </th>
                                    <th> Existing ID </th>
                                    <th> BloodGroup </th>
                                    <th> Referred By </th>
                                    <th> Channel </th>
                                    <th> Address </th>
                                    <th> Action </th>
                                    <!-- <th> Action </th> -->
                                </tr>
                            </thead>
                            <tbody id="showPatientData">
                            </tbody>                            
                        </table>
                        
                    </div>
                </div>
            </div>

        </div>
        

        <form action="" method="POST" id="deletePatientFormId">
            <input type="hidden" name="deletePatientID" id="deletePatientID" value="" />
        </form>

    </section>

</div>

<?php require_once("ajax/footer.php") ?>


<script>
// function validateMyForm() {
//       const phoneNumber = document.getElementById("mobile_type").value;
//       const regex = /^\d{10}$/;
      
//       if (!regex.test(phoneNumber)) {
//         alert("Please enter a valid Contact.");
//         return false;
//       }
//       return true;
//     }

// number key press
const $input = document.querySelector("#mobile_type");
const PHONENUMBER_ALLOWED_CHARS_REGEXP = /[0-9\/10]+/;
$input.addEventListener("keypress", e => {
  console.log(e);
  if (!PHONENUMBER_ALLOWED_CHARS_REGEXP.test(e.key)) {
    e.preventDefault();
  }
});



    $("document").ready(function() {
        GetPatients();
    });

    function GetPatients() {
        $.ajax({
            url: 'ajax/patients/GetPatients.php',
            type: 'GET',
            success: function(data) {
                if(data) {
                    $("#showPatientData").html(data);
                    document.getElementById("FormId").reset();
                    
                    $("#tableExportPatient").dataTable().destroy();
                    $("#tableExportPatient").dataTable({
                        dom: 'Bfrtip',
                        buttons: [
                            'copy', 'csv', 'excel', 'pdf', 'print'
                        ]
                    });
                }
            },
            error: function(err)  {
                console.log(err);
            }
        });
    }

    $("#FormId").submit(function() {
        var patient_id = $("#patient_id").val();
        // alert(patient_id);
        var patient_name = $("#patient_name").val();
        var gender_type = $("#gender_type").val();
        var age_type = $("#age_type").val();
        var mobile_type = $("#mobile_type").val();
        var email_type = $("#email_type").val();
        var height_type = $("#height_type").val();
        var weight_type = $("#weight_type").val();
        var existing_type = $("#existing_type").val();
        var bloodGroup_type = $("#bloodGroup_type").val();
        var referred_type = $("#referred_type").val();
        var channel_type = $("#channel_type").val();
        var address_type = $("#address_type").val();

        if(patient_name != "" && gender_type != "" && age_type != "") {
            event.preventDefault();
            $.ajax({
                url: 'ajax/patients/ModifyPatients.php',
                type: 'POST',
                data: {
                    'patient_id': patient_id,
                    'patient_name': patient_name,
                    'gender_type': gender_type,
                    'age_type': age_type,
                    'mobile_type': mobile_type,
                    'email_type': email_type,
                    'height_type': height_type,
                    'weight_type': weight_type,
                    'existing_type': existing_type,
                    'bloodGroup_type': bloodGroup_type,
                    'referred_type': referred_type,
                    'channel_type': channel_type,
                    'address_type': address_type
                },
                success: function(data) {
                    if(data == 1) {
                        swal('', 'Added Successfully', 'success');
                        GetPatients();
                    } else if(data == 2) {
                        swal('', 'Updated Successfully', 'success');
                        GetPatients();
                    } else {
                        swal('','Error occured. Please try again', 'error')
                    }
                },
                error: function(err)  {
                    console.log(err);
                }
            });
        }

    })

    function editPatients(patient_id, patient_name, gender_type, age_type, mobile_type, email_type, height_type, weight_type, existing_type, bloodGroup_type, referred_type, channel_type, address_type) {
        $("#patient_id").val(patient_id);
        $("#patient_name").val(patient_name);
        $("#gender_type").val(gender_type);
        $("#age_type").val(age_type);
        $("#mobile_type").val(mobile_type);
        $("#email_type").val(email_type);
        $("#height_type").val(height_type);
        $("#weight_type").val(weight_type);
        $("#existing_type").val(existing_type);
        $("#bloodGroup_type").val(bloodGroup_type);
        $("#referred_type").val(referred_type);
        $("#channel_type").val(channel_type);
        $("#address_type").val(address_type);
    }



    function deletePatient(patient_id, patient_name) {
        swal({
            title: "Are you sure?",
            text: "Do you want to delete " + patient_name + "Patient Record!",
            icon: "warning",
            buttons: true,
            dangerMode: true,
        }).then((willDelete) => {
            if (willDelete) {
                $.ajax({
                    url: 'ajax/patients/DeletePatient.php',
                    type: 'POST',
                    data: {
                        'patient_id': patient_id
                    },
                    success: function(data) {
                        if(data == 1) {
                            swal('', patient_name + 'Record Deleted Successfully', 'success');
                            GetPatients();
                        } else {
                            swal('','Error occured. Please try again', 'error')
                        }
                    },
                    error: function(err)  {
                        console.log(err);
                    }
                });
                
                $('#deletePatientID').val(patient_id);
                swal('', patient_name + ' Deleted Successfully', 'success').then((result) => {
                    $('#deletePatientFormId').submit();
                });
            }
        });
    }
</script>

