<?php
require_once("ajax/header.php");
$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];
?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/bbbootstrap/libraries@main/choices.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"> -->
<!-- Required for Bootstrap Modal functionality -->


<div class="main-content">
    <section class="section">
        <ul class="breadcrumb breadcrumb-style">
            <li class="breadcrumb-item">
                <h4 class="page-title m-b-0">Doctor Allocation</h4>
            </li>
        </ul>

        <div class="col-12">
            <div class="tab-content" id="pills-tabContent">
                <!-- new patient -->
                <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab" tabindex="0">
                    <div class="card">
                        <div class="card-header">
                            <!-- <h4>Appointment New Patient</h4> -->
                        </div>

                        <form method="POST" id="Myform" action="" enctype="multipart/form-data">
                            <input type="hidden" name="appoint_id" id="appoint_id" value="">
                           

                            <div class="card-body">
                                <div class="row">
                                    <?php if ($SessionUserId == "1" && $SessionRoleId == "1") { ?>
                                        <div class="form-group col-lg-4 col-sm-12">
                                            <label for="Organization">Organization <span class="text-danger">*</span></label>
                                            <select class="form-control form-select" name="organizations" id="organizations" onchange="fetchPatientdId(); GetDateByDoctorName() ">
                                                <option value="">Select Organization</option>
                                                <?php
                                                $GetOrganization = mysqli_query($conn, "SELECT org_id, organization_name FROM organization WHERE status='1' ORDER BY org_id ASC") or die(mysqli_error($conn));
                                                while ($ResOrganization = mysqli_fetch_object($GetOrganization)) {
                                                    ?>
                                                    <option value="<?= $ResOrganization->org_id ?>"><?= $ResOrganization->organization_name ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    <?php } else { ?>
                                        <input type="hidden" name="organizations" id="organizations" value="<?= $SessionOrgId ?>" />
                                    <?php } ?>

                                    <div class="form-group col-lg-3 col-sm-12">
                                        <label for="appoint_unicode">Patient ID <span class="text-danger">*</span></label>
                                        <select class="form-control form-select" name="appoint_unicode" id="appoint_unicode" style="width: 100%;" onchange="loadApplicationIds()">
                                            <option value="">Select Patient ID</option>
                                            <?php
                                            $GetPatientId = mysqli_query($conn, "SELECT patient_id FROM inp_patient_registration WHERE status1='1' ORDER BY patient_registration_id ASC") or die(mysqli_error($conn));
                                            while ($ResPatientId = mysqli_fetch_object($GetPatientId)) {
                                            ?>
                                                <option value="<?= $ResPatientId->patient_id ?>"><?= $ResPatientId->patient_id ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>

                                    <div class="form-group col-lg-4 col-sm-12">
                                        <label for="appointID">Application ID <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <input type="text" class="form-control" name="appointID" id="appointID" placeholder="Enter Application ID">
                                            <button type="button" class="btn btn-outline-secondary" onclick="enableAppIdEdit()" id="editAppIdBtn" ><i class="fa fa-edit"></i>
                                            </button>
                                            <button type="button" class="btn btn-primary" onclick="checkApplicationId()"><i class="bi bi-check2-circle"></i></button>
                                                
                                        </div>
                                    </div>
<!-- 
                                    <div class="form-group col-lg-4 col-sm-12">
                                        <label for=""> Patient ID <span class="text-danger">*</span> </label>
                                        <select class="form-control form-select" name="appoint_unicode" id="appoint_unicode" required>
                                            <option value="">Select Patient ID</option>
                                        </select>
                                    </div>

                                    <div class="form-group col-lg-4 col-sm-12">
                                        <label for=""> Application ID <span class="text-danger">*</span> </label>
                                        <input type="text" class="form-control" name="appointID" id="appointID" readonly required>
                                    </div>
                                    -->
                                </div>

                                <div class="row mt-3">
                                     <!-- <div class="form-group col-lg-3 col-sm-12">
                                        <label for="patient_name">Patient Name <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">
                                                    <i class="bi bi-person-fill"></i>
                                                </span>
                                            </div>
                                            <input type="text" list="patient_nameDatalist" id="patient_name" name="patient_name" class="form-control" required>
                                            <datalist id="patient_nameDatalist"></datalist>
                                        </div>
                                    </div> -->
                                    <div class="form-group col-lg-4 col-sm-12">
                                        <label for="reviewCalculatedDate">Assign Date <span class="text-danger med">*</span></label>
                                        <input type="date" class="form-control" name="reviewCalculatedDate" id="reviewCalculatedDate">
                                    </div>

                                    <!-- <div class="form-group col-lg-4 col-sm-12">
                                        <label for="Patient Name"></i> Department Name <span class="text-danger">*</span> </label>
                                        <select type="text" class="form-control form-select department_name"  name="department_name" id="department_name"  placeholder="Select Department Name" >
                                            <option value="" >Select Department Name</option>
                                            <option value="Cardiology" >Cardiology</option>
                                            <option value="Ent" >Ent</option>
                                        </select>
                                    </div> -->
                                    <div class="form-group col-lg-4 col-sm-12">
                                        <label for="department_name">Departments <span class="text-danger">*</span></label>
                                           <div class="input-group">
                                                <span class="input-group-text">
                                                <i class="material-icons">local_hospital</i>
                                                </span>
                                                <select class="form-control form-select" name="department_name" id="department_name" onchange="GetDateByDoctorName()">
                                                    <option value=""> Select Departments</option>
                                                    <?php
                                                    if($SessionUserId == "1" && $SessionRoleId == "1"){
                                                        $getMenus = mysqli_query($conn,"SELECT * FROM department WHERE status='1' ORDER BY dept_id DESC") or die(mysqli_error($conn));
                                                    } else {
                                                        $getMenus = mysqli_query($conn,"SELECT * FROM department WHERE status='1' AND org_id='$SessionOrgId' ORDER BY dept_id DESC") or die(mysqli_error($conn));
                                                    }
                                                    while ($resMenus = mysqli_fetch_object($getMenus)) {
                                                    ?>
                                                        <option value="<?=$resMenus->dept_id?>"><?=$resMenus->departmentName?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                     </div>

                                    <!-- <div class="form-group col-lg-4 col-sm-12">
                                        <label for="Patient Name"><i class="bi bi-person-fill"></i> Doctor Name <span class="text-danger">*</span> </label>
                                        <select type="text" class="form-control form-select doctor_name"  name="doctor_name" id="doctor_name"  placeholder="Select Doctor Name" >
                                            <option value="" >Select Doctor Name</option>
                                            <option value="Praveen" >Praveen</option>
                                            <option value="Venkatesh" >Venkatesh</option>
                                        </select>
                                    </div> -->
                                    <div class="form-group col-lg-4 col-sm-12">
                                        <label for="doctor_name">Doctor Name <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <!-- <div class="input-group-prepend">
                                                <div class="input-group-text">
                                                <i class="fa fa-stethoscope"></i>
                                                </div>
                                            </div> -->
                                            <select class="form-control form-select" name="doctor_name" id="doctor_name" onchange="GetDoctorTime();GetDoctorFee();" onclick="checkDoctorTime();"  >
                                            </select>
                                        </div>
                                    </div>

                                    
                                      
                                </div>
                                

                                <div class="row mt-3">
                                    <div class="form-group col-lg-4 col-sm-12">
                                        <label for="start_date">Start Date <span class="text-danger med">*</span></label>
                                        <input type="date" class="form-control" name="start_date" id="start_date">
                                    </div>

                                     <div class="form-group col-lg-4 col-sm-12">
                                        <label for="end_date">End Date <span class="text-danger med">*</span></label>
                                        <input type="date" class="form-control" name="end_date" id="end_date">
                                    </div>

                                     <div class="form-group col-lg-4 col-sm-12">
                                        <label for="testnotes">Remarks</label>
                                        <textarea class="form-control" name="testnotes" id="testnotes"></textarea>
                                     </div>

                                  
                                </div>
                                <div class="card-footer text-center">
                                    <button class="btn btn-primary" name="saveData" id="saveData" value="" >Assign</button>
                                </div>
                                <button type="button" class="btn btn-outline-primary" onclick="openOutDoctorModal()">
                                    Assign Out Doctor
                                </button>

                            </form>
                                
                                 
                                 
                        
                    </div> 
                    
               
        </div>         
               
                 <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h4>Appointment List</h4>
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive" id="showMenusData">
                                            <div id="tableExport_wrapper" class="dataTables_wrapper container-fluid dt-bootstrap4 no-footer"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
            </div> 
        
    </section>
</div>


<div class="modal fade" id="outDoctorModal" tabindex="-1" aria-labelledby="outDoctorModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="outDoctorModalLabel">Assign Out Doctor</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="outDoctorForm">
                <div class="modal-body row">
                    <!-- Add these hidden fields to match main form -->
                     <input type="hidden" name="organizations" id="modal_organizations">
                <input type="hidden" name="appointID" id="modal_appointID">
                <input type="hidden" name="appoint_unicode" id="modal_appoint_unicode">
                    
                    <div class="form-group col-lg-4 col-sm-12">
                        <label for="out_reviewCalculatedDate">Assign Date <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" name="reviewCalculatedDate" id="out_reviewCalculatedDate" required>
                    </div>
                    <div class="form-group col-lg-4 col-sm-12">
                        <label for="out_department_name">Departments <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="material-icons">local_hospital</i></span>
                            <select class="form-control form-select" name="department_name" id="out_department_name" onchange="GetOutDoctors()" required>
                                <option value="">Select Departments</option>
                                <?php
                                if ($SessionUserId == "1" && $SessionRoleId == "1") {
                                    $getMenus = mysqli_query($conn, "SELECT * FROM department WHERE status='1' ORDER BY dept_id DESC");
                                } else {
                                    $getMenus = mysqli_query($conn, "SELECT * FROM department WHERE status='1' AND org_id='$SessionOrgId' ORDER BY dept_id DESC");
                                }
                                while ($resMenus = mysqli_fetch_object($getMenus)) {
                                ?>
                                    <option value="<?= $resMenus->dept_id ?>"><?= $resMenus->departmentName ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>

                    <div class="form-group col-lg-4 col-sm-12">
                        <label for="out_doctor_name">Doctor Name <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <select class="form-control form-select" name="doctor_name" id="out_doctor_name" required></select>
                        </div>
                    </div>

                    <div class="form-group col-lg-6 col-sm-12 mt-3">
                        <label for="start_date">Start Date <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" name="start_date" id="modal_start_date" required>
                    </div>

                    <div class="form-group col-lg-6 col-sm-12 mt-3">
                        <label for="end_date">End Date <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" name="end_date" id="modal_end_date" required>
                    </div>

                    <div class="form-group col-lg-12 col-sm-12 mt-3">
                        <label for="out_testnotes">Remarks</label>
                        <textarea class="form-control" name="testnotes" id="out_testnotes"></textarea>
                    </div>

                    <input type="hidden" name="doctor_allocation_id" id="modal_doctor_allocation_id">


                    <!-- Rest of your modal form fields... -->
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">Assign</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/gh/bbbootstrap/libraries@main/choices.min.js"></script>
Bootstrap JS for modal functionality
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script> -->
<?php require_once("ajax/footer.php"); ?>

<script>
    $(document).ready(function() {
        // fetchPatientdId();
        GetAppointment() ;
        // GetDateByDoctorName();
         $('#outDoctorModal').modal({
        backdrop: 'static',
        keyboard: false
    });
    
    // Test modal show
    $('.btn-outline-primary').click(function() {
        $('#outDoctorModal').modal('show');
    });
   
});

let DoctorNames;

    function loadApplicationIds() {
        const patientId = $('#appoint_unicode').val();
        // const appSelect = $('#applicationID');
        // appSelect.html('<option value="">Select Application ID</option>');

        if (patientId !== "") {
            $.ajax({
                url: 'ajax/inpvitalsinfo/get_application_ids.php',
                type: 'GET',
                data: { patient_id: patientId },
                dataType: 'json',
                success: function(data) {
                    $('#appointID').val(data.appointment_id);
                    $('#appointID').prop('readonly', true);
                    fetchpatientprocedures();
                },
                error: function(xhr, status, error) {
                    console.error('Error:', error);
                }
            });
        }
    }


    // function loadPatientIdFromApplication() {
    //     const appointmentId = $('#appointID').val();

    //     if (appointmentId !== "") {
    //         $.ajax({
    //             url: 'ajax/inpvitalsinfo/get_patient_id.php',
    //             type: 'GET',
    //             data: { appointment_id: appointmentId },
    //             dataType: 'json',
    //             success: function(data) {
    //                 if (data.patient_id) {
    //                     $('#PatientID').val(data.patient_id);
    //                     fetchpatientprocedures();
    //                 }
    //             },
    //             error: function(xhr, status, error) {
    //                 console.error('Error:', error);
    //             }
    //         });
    //     }
    // }
    var org_id = '<?=$SessionOrgId ?>';

    function checkApplicationId() {
        const appId = $('#appointID').val().trim();
        if (appId === "") {
            alert("Please enter Application ID");
            return;
        }
        $.ajax({
            url: 'ajax/inpvitalsinfo/get_patient_id.php',
            type: 'GET',
            data: { appointment_id: appId },
            success: function (response) {
                if (response.status === 'success') {
                    $('#appoint_unicode').val(response.patient_id).trigger('change');
                    $('#appointID').prop('readonly', true);
                    $('#editAppIdBtn').show();
                    $('#appoint_unicode').prop('disabled', false);
                } else {
                    alert("No matching patient found for this Application ID.");
                }
            },
            error: function () {
                alert("Error while fetching patient data.");
            }
        });
    }

    function enableAppIdEdit() {
        $('#applicationID').prop('readonly', false).focus();
    }


 // Set current date as default for assign date
    $('#reviewCalculatedDate').val(new Date().toISOString().split('T')[0]);

    // Form submission
    $('#saveData').on('click', function(e) {
    e.preventDefault();
    
    var isUpdate = $(this).data('action') === 'update';
    var doctor_allocation_id = $("#appoint_id").val();
    
    // Client-side validation
    var organization_id = $('#organizations').val();
    var application_id = $('#appointID').val();
    var patient_id = $('#appoint_unicode').val();
    var department_name = $('#department_name').val();
    var doctor_name = $('#doctor_name').val();
    var role = $('#start_date').val();
    var shift = $('#end_date').val();

    if (!organization_id || !application_id || !patient_id || !department_name || 
        !doctor_name || !role || !shift) {
        Swal.fire('Error', 'Please fill out all mandatory fields', 'warning');
        return;
    }

    // Collect form data
    var formData = new FormData();
    formData.append('organizations', organization_id);
    formData.append('appointID', application_id);
    formData.append('appoint_unicode', patient_id);
    formData.append('department_name', department_name);
    formData.append('doctor_name', doctor_name);
    formData.append('reviewCalculatedDate', $('#reviewCalculatedDate').val());
    formData.append('start_date', $('#start_date').val());
    formData.append('end_date', $('#end_date').val());

    formData.append('testnotes', $('#testnotes').val());
    formData.append('doctor_allocation_id', doctor_allocation_id);
    
   

    // Show loading state
    var $btn = $(this).prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Processing...');

    // Determine the correct endpoint
    var url = isUpdate ? 'ajax/inpatient/inp_doctorallocation/doctor_allocation_update.php' : 'ajax/inpatient/inp_doctorallocation/doctor_allocation_submit.php';
//  for (var pair of formData.entries()) {
//     console.log(pair[0] + ': ' + pair[1]);
// }
// return; // If you want to stop the form submission here for testing

    // Submit via AJAX
    $.ajax({
        url: url,
        type: 'POST',
        data: formData,
        contentType: false,
        processData: false,
        dataType: 'json',
        success: function(response) {
            console.log(response);
            if (response.status === 'success') {
                Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: response.message,
                    showConfirmButton: true
                }).then(() => {
                    window.location.reload();
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: response.message,
                    showConfirmButton: true
                });
            }
        },
        error: function(xhr, status, err) {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'An error occurred: ' + xhr.status + ' ' + err,
                showConfirmButton: true
            });
        },
        complete: function() {
            $btn.prop('disabled', false).html(isUpdate ? 'Update' : 'Assign');
        }
    });
});

function deleteAppointment(appoint_id, patient_name) {
    Swal.fire({
        title: 'Are you sure?',
        text: `You are about to delete appointment for ${patient_name}`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: 'ajax/inpatient/inp_doctorallocation/delete_doctor_allocation.php',
                type: 'POST',
                data: { appoint_id: appoint_id },
                success: function(response) {
                    var data = JSON.parse(response);
                    if (data.status === "success") {
                        Swal.fire('Deleted!', data.message, 'success').then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire('Error!', data.message, 'error');
                    }
                },
                error: function() {
                    Swal.fire('Error!', 'Something went wrong.', 'error');
                }
            });
        }
    });
}


function GetAppointment() {
            $.ajax({
                url: 'ajax/inpatient/inp_doctorallocation/fetch_INP_doctor_allocation(ajax).php',
                type: 'GET',
                success: function(data) {
                    var org_id = '<?=$SessionOrgId ?>';
                    if(data) {
                        $("#showMenusData").html(data);
                        // document.getElementById("FormId").reset();
                        var buttons_array= [0, 1, 2, 3, 4, 5, 6,7, 8, 9];
                        if(org_id == "0"){
                                buttons_array = [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10];
                            }
                        
                        $("#tableExport1").dataTable({
                            retrieve: true,
                            dom: 'lBrftip',
                            buttons: [
                            {
                                extend: 'copy',
                                exportOptions: {
                                columns: buttons_array,
                                },
                            },
                            {
                                extend: 'excel',
                                exportOptions: {
                                columns: buttons_array,
                                },
                            },
                            {
                                extend: 'csv',
                                exportOptions: {
                                columns: buttons_array,
                                },
                            },
                            {
                                extend: 'pdf',
                                exportOptions: {
                                columns: buttons_array,
                                },
                            },
                            {
                                extend: 'print',
                                exportOptions: {
                                columns: buttons_array,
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
 function editAppointment(
    doctor_allocation_id, application_id, patient_id, department_name,
    doctor_name, assign_date, start_date, end_date, remarks, org_id
) {
    window.scrollTo(0, 0);
    
    // First get the doctor type from the server
    $.ajax({
        url: 'ajax/inpatient/inp_doctorallocation/get_doctor_type.php',
        type: 'POST',
        data: { doctor_id: doctor_name },
        dataType: 'json',
        success: function(response) {
            const isOutDoctor = (response.doctor_type === 'Out');
            
            if (isOutDoctor) {
                // Handle Out Doctor - show modal
                $('#outDoctorModal').modal('show');
                
                // Set values in modal
                $("#modal_doctor_allocation_id").val(doctor_allocation_id);
                $("#modal_appointID").val(application_id);
                $("#modal_appoint_unicode").val(patient_id);
                $("#modal_organizations").val(org_id);
                $("#out_department_name").val(department_name).trigger("change");
                
                // After department loads, set the doctor
                setTimeout(() => {
                    $("#out_doctor_name").val(doctor_name);
                }, 500);
                
                $("#out_reviewCalculatedDate").val(assign_date?.split(" ")[0]);
                $("#modal_start_date").val(start_date);
                $("#modal_end_date").val(end_date);
                $("#out_testnotes").val(remarks);
            } else {
                // Handle In Doctor - populate main form
                $("#appoint_id").val(doctor_allocation_id);
                $("#appointID").val(application_id);
                $("#appoint_unicode").val(patient_id);
                $("#organizations").val(org_id);
                $("#department_name").val(department_name).trigger("change");
                
                setTimeout(() => {
                    $("#doctor_name").val(doctor_name);
                }, 500);
                
                const date = assign_date?.toString().trim().split(" ")[0] || "";
                $("#reviewCalculatedDate").val(date);
                $("#start_date").val(start_date);
                $("#end_date").val(end_date);
                $("#testnotes").val(remarks);
                $("#saveData").html("Update");
            }
        },
        error: function() {
            Swal.fire('Error', 'Could not determine doctor type', 'error');
        }
    });
}


$("#outDoctorForm").submit(function(e) {
    e.preventDefault();

    var formData = $(this).serialize();

    $.ajax({
        url: 'ajax/inpatient/inp_doctorallocation/save_INP_doctor_allocation.php', // <-- update to your actual query file path
        type: 'POST',
        data: formData,
        dataType: 'json',
        success: function(response) {
            if (response.status === 'success') {
                $('#outDoctorModal').modal('hide');
                alert(response.message); // or nicer notification
                location.reload(); // reload page or re-fetch data dynamically
            } else {
                alert("Error: " + response.message);
            }
        },
        error: function() {
            // alert('Unexpected error occurred.');
        }
    });
});




    //     function deleteRecord(application_id) {
    //     // alert(appoint_id);
    //     swal({
    //         title: "Are you sure?",
    //         text: "Do you wish to \"" + "\" Cancel Your Appointment !",
    //         icon: "warning",
    //         buttons: true,
    //         dangerMode: true,
    //     }).then((willDelete) => {
    //         if (willDelete) {
    //             $.ajax({
    //                 url: 'ajax/AppointmentBooking/AppointmentDelete.php',
    //                 type: 'POST',
    //                 data: {
    //                     'appoint_id': appoint_id
    //                 },
    //                 success: function(data) {
    //                     if(data == 1) {
    //                         swal('', patient_name + ' Deleted Successfully', 'success');
    //                         GetAppointment();
    //                     } else {
    //                         swal('','Error occured. Please try again', 'error')
    //                     }
    //                 },
    //                 error: function(err)  {
    //                     console.log(err);
    //                 }
    //             });
                
    //             $('#deleteID').val(appoint_id);
    //             swal('', patient_name + ' Deleted Successfully', 'success').then((result) => {
    //                 $('#deleteFormId').submit();
    //             });
    //         }
    //     });
    // }

// $("#department_name").on("change", function() {
//     GetDateByDoctorName(); // no args means auto-select first doctor
// });

function GetDateByDoctorName(selectedDoctorId = null) {
    const department_id = $('#department_name').val();
    const org_id = $('#organizations').val();
    
    $.ajax({
        url: 'ajax/inpatient/inp_doctorallocation/getdoctorname.php',
        type: 'POST',
        data: {
            department_name: department_id,
            org_id: org_id,
            doctor_type: 'In' 
        },
        dataType: 'json',
        success: function(data) {
            const $doctorSelect = $('#doctor_name');
            let optionHTML = '<option value="">Select In Doctor</option>';
            
            data.forEach(val => {
                //  const doctorName = `${val.doctor_name} - ${val.doctor_type}`;
                optionHTML += `<option value="${val.doc_id}">${val.doctor_name}</option>`;
            });
            
            $doctorSelect.html(optionHTML);
            
            if (selectedDoctorId) {
                $doctorSelect.val(selectedDoctorId);
            }
        }
    });
}



// function GetOutDoctors() {
//     const department_name = $('#out_department_name').val();
//     const org_id = $('#organizations').val();

//     $.ajax({
//         url: 'ajax/inpatient/inp_doctorallocation/getdoctorname.php',
//         type: 'POST',
//         data: {
//             department_name: department_name,
//             org_id: org_id,
//             doctor_type: 'Out' // extra filter
//         },
//         dataType: 'json',
//         success: function (data) {
//             const $doctorSelect = $('#out_doctor_name');
//             let optionHTML = '';

//             data.forEach(val => {
//                 const doctorName = `${val.doctor_name} - ${val.doctor_type}`;
//                 optionHTML += `<option value="${val.doc_id}">${doctorName}</option>`;
//             });

//             $doctorSelect.html(optionHTML);

//             if (data.length > 0) {
//                 $doctorSelect.val(data[0].doc_id); // auto select first
//             }
//         },
//         error: function (err) {
//             console.error("Error loading out doctors:", err);
//         }
//     });
// }
// When opening the modal, populate the hidden fields
// Updated openOutDoctorModal function


function openOutDoctorModal() {
    const organizations = $('#organizations').val();
    const appointUnicode = $('#appoint_unicode').val();
    const appointID = $('#appointID').val();

    if (!organizations || !appointUnicode || !appointID) {
        Swal.fire({
            icon: 'warning',
            title: 'Missing Information',
            text: 'Please select a patient and application before assigning an Out doctor.',
        });
        return;
    }

    // Set values from main form to modal hidden fields
    $('#modal_organizations').val(organizations);
    $('#modal_appoint_unicode').val(appointUnicode);
    $('#modal_appointID').val(appointID);

    // Set current date as default
    const today = new Date().toISOString().split('T')[0];
    $('#out_reviewCalculatedDate').val(today);
    $('#modal_start_date').val(today);
    $('#modal_end_date').val(today);

    // Reset department and doctor dropdowns
    $('#out_department_name').val('');
    $('#out_doctor_name').empty().append('<option value="">Select Doctor</option>');

    // Show modal
    $('#outDoctorModal').modal('show');
}

// Updated modal form submission handler
$('#outDoctorForm').on('submit', function(e) {
    e.preventDefault();
    
    // Validate required fields
    if (!$('#out_department_name').val() || !$('#out_doctor_name').val()) {
        Swal.fire('Error', 'Please select department and doctor', 'warning');
        return;
    }

    // Create FormData object from the form
    const formData = new FormData(this);
    
    // Add any additional fields
    formData.append('action', 'out_doctor');
    
    // Submit via AJAX
    const $btn = $('#outDoctorForm button[type="submit"]');
    $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Processing...');

    $.ajax({
        url: 'ajax/inpatient/inp_doctorallocation/doctor_allocation_submit.php',
        type: 'POST',
        data: formData,
        contentType: false,
        processData: false,
        dataType: 'json',
        success: function(response) {
            if (response.status === 'success') {
                Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: response.message,
                }).then(() => {
                    $('#outDoctorModal').modal('hide');
                    GetAppointment(); // Refresh the list
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: response.message || 'Operation failed',
                });
            }
        },
        error: function(xhr) {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Request failed: ' + xhr.statusText,
            });
        },
        complete: function() {
            $btn.prop('disabled', false).html('Assign');
        }
    });
});

// Function to load out doctors when department changes
function GetOutDoctors(selectedDoctorId = null) {
    const department_id = $('#out_department_name').val();
    const org_id = $('#modal_organizations').val() || $('#organizations').val();

    $.ajax({
        url: 'ajax/inpatient/inp_doctorallocation/getdoctorname.php',
        type: 'POST',
        data: {
            department_name: department_id,
            org_id: org_id,
            doctor_type: 'Out' 
        },
        dataType: 'json',
        success: function(data) {
            const $doctorSelect = $('#out_doctor_name');
            let optionHTML = '<option value="">Select Out Doctor</option>';
            
            data.forEach(val => {
                optionHTML += `<option value="${val.doc_id}">${val.doctor_name}</option>`;
            });
            
            $doctorSelect.html(optionHTML);
            
            if (selectedDoctorId) {
                $doctorSelect.val(selectedDoctorId);
            }
        }
    });
}


// Update modal show event
$('#outDoctorModal').on('show.bs.modal', function() {
    // Set values from main form
    $('#modal_organizations').val($('#organizations').val());
    $('#modal_appointID').val($('#appointID').val());
    $('#modal_appoint_unicode').val($('#appoint_unicode').val());
    
    // Set default dates
    const today = new Date().toISOString().split('T')[0];
    $('#out_reviewCalculatedDate').val(today);
    $('#modal_start_date').val(today);
    $('#modal_end_date').val(today);
    
    // Reset department and doctor dropdowns
    $('#out_department_name').val('');
    $('#out_doctor_name').empty().append('<option value="">Select Doctor</option>');
});

// Load doctors when department changes in modal
$('#out_department_name').on('change', GetOutDoctors);

function fetchPatientdId() {
        var orgId = $("#organizations").val();

        $.ajax({
            url: "ajax/inpatient/inp_doctorallocation/fetchpatientid.php",
            method: "GET",
            dataType: "json",
            data: { org_id: orgId },
            success: function (data) {
                console.log(data);

                const patientIdSelect = $("#appoint_unicode");
                const applicationIdInput = $("#appointID");

                patientIdSelect.empty().append('<option value="">Select Patient ID</option>');
                applicationIdInput.val('');

                data.forEach(function (item) {
                    patientIdSelect.append(
                        `<option value="${item.patient_id}" data-appid="${item.appointment_id}">
                            ${item.patient_id}
                        </option>`
                    );
                });

                patientIdSelect.off('change').on('change', function () {
                    const selectedOption = $(this).find("option:selected");
                    const appId = selectedOption.data("appid") || '';
                    applicationIdInput.val(appId);
                });
            },
            error: function (xhr, status, error) {
                console.error("Error fetching patient data: ", error);
            }
     });
    }
</script>