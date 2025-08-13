<?php
require_once("ajax/header.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];


// Get values from URL if they exist
$appointRegisterId = isset($_GET['appointRegisterId']) ? $_GET['appointRegisterId'] : '';
$patient_id = isset($_GET['patient_id']) ? $_GET['patient_id'] : '';
$orgId = isset($_GET['orgId']) ? $_GET['orgId'] : '';

// If orgId is provided in URL, override session orgId
if (!empty($orgId)) {
    $SessionOrgId = $orgId;
}
?>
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
        right: 5px;
        top: 12px;
        width: auto;
    }
    .input-wrapper {
    display: flex;
    align-items: center;
    }
    .table tbody tr td, 
    .table tbody tr th {
        height: 35px !important; 
    }
    .divider {
        margin: 0 5px;
        
    }
</style>
<!-- Main Content -->
<div class="main-content">
    <section class="section">
        <ul class="breadcrumb breadcrumb-style ">
            <li class="breadcrumb-item">
              <h4 class="page-title m-b-0">Procedures</h4>
            </li>
            <li class="breadcrumb-item">
                <a href="dashboard.php">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-home">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                        <polyline points="9 22 9 12 15 12 15 22"></polyline>
                    </svg>
                </a>
            </li>
            <li class="breadcrumb-item">IP Doctor Portal</li>
            <li class="breadcrumb-item">Add & Modify Procedures</li>
        </ul>

        <div class="col-12 col-md-12 col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h4>Procedures</h4>
                </div>
                <form method="POST" id="FormId" action="" enctype="multipart/form-data" class="">
                    <div class="card-body">
                        <div class="row">
                            <?php
                                if($SessionUserId == "1" && $SessionRoleId=="1"){
                            ?>
                            <div class="form-group col-lg-3 col-sm-12">
                                <label for="Organization" class="Organization"> Organization <span class="text-danger">*</span></label>
                                <select class="form-control form-select" name="organizations" id="organizations" onchange="getPatientIds();getProcedureAndDoctorNames()">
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
                            <?php
                            } else {
                            ?>
                            <input type="hidden" name="organizations" id="organizations" value="<?= $SessionOrgId ?>" />
                            <?php 
                            }
                            ?>
                            <div class="form-group col-lg-3 col-sm-12">
                                <label for="PatientID">Patient ID <span class="text-danger">*</span></label>
                                <select class="form-control form-select select2" name="PatientID" id="PatientID" style="width: 100%;" onchange="loadApplicationIds()">
                                    <option value="">Select Patient ID</option>
                                </select>
                            </div>

                            <div class="form-group col-lg-4 col-sm-12">
                                <label for="applicationID">Application Number <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="text" class="form-control" name="applicationID" id="applicationID" placeholder="Enter Application ID">
                                    <button type="button" class="btn btn-outline-secondary" onclick="enableAppIdEdit()" id="editAppIdBtn" ><i class="fa fa-edit"></i>
                                    </button>
                                    <button type="button" class="btn btn-primary" onclick="checkApplicationId()"><i class="bi bi-check2-circle"></i></button>
                                        
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-lg-3 col-sm-12">
                                <label for="procedure_name">
                                    <i class="fa-solid fa-stethoscope icon-color"></i> Procedure Name <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                     
                                    </div>
                                  <select class="form-control select2" name="procedure_name" id="procedure_name" onchange="gettypeandduration()">
                                        <option value="">Select Procedure Name</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group col-lg-3 col-sm-12">
                                <label for="procedure_type">
                                    Procedure Type <span class="text-danger">*</span>
                                </label>
                                <div class="input-wrapper">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text">
                                            <i class="fa-solid fa-sitemap icon-color" style="font-size: 15px !important;"></i>
                                        </div>
                                    </div>
                                    <input type="text" class="form-control" name="procedure_type" id="procedure_type" value="" readonly>
                                </div>
                            </div>
                            <input type="hidden" name="procedures_id" id="procedures_id" value="">
                           <div class="form-group col-lg-3 col-sm-12">
                                <label for="duration">Duration <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text">
                                            <i class="fa-solid fa-hourglass-half icon-color"></i>
                                        </div>
                                    </div>
                                    <input type="text" class="form-control" name="duration" id="duration" value="" readonly>
                                    <div class="input-group-append">
                                        <div class="input-group-text">Hours</div>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group col-lg-3 col-sm-12">
                                <label for="prescribed_by">
                                   <i class="bi-person-fill"></i>  Prescribed By <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <select class="form-control form-select select2" name="prescribed_by" id="prescribed_by">
                                       <option value="">Select Doctor Name</option>
                                        
                                    </select>
                                </div>
                            </div>
                            <div class="form-group col-lg-6 col-sm-12">
                                <label for="remarks">
                                    Remarks
                                </label>
                                <div class="input-group">
                                    <textarea class="form-control" name="remarks" id="remarks"></textarea>
                                </div>
                            </div>
                        </div>  
                        <div class="row mt-5">
                            <div class="form-group col-md-12 col-sm-12 text-center">
                                <button type="submit" class="btn btn-primary" id="submit_btn">Submit</button>
                            </div>
                        </div>
                    </div>
                </form>                
            </div>
        </div>
        <!-- Data Table -->
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4>Procedures List</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive" id="showVitalsData">
                        <div id="tableExport_wrapper" class="dataTables_wrapper container-fluid dt-bootstrap4 no-footer"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<?php require_once("ajax/footer.php") ?>

<script>
    $("document").ready(function() {
        getPatientIds();
        getProcedureAndDoctorNames();
        fetchpatientprocedures();
    });

    function getPatientIds() {
    var orgId = $("#organizations").val();

    $.ajax({
        url: 'ajax/inpvitalsinfo/fetchpatientids.php',
        method: 'POST',
        data: {
            orgId: orgId
        },
        success: function(response) {
            $('#PatientID').html('<option value="">Select Patient ID</option>');

            if (response && Array.isArray(response)) {
                response.forEach(function(id) {
                    $('#PatientID').append('<option value="' + id.patientId + '">' + id.patientId + '</option>');
                });
            } else {
                $('#PatientID').append('<option value="">No patient IDs available</option>');
            }
        },
        error: function(error) {
            console.error('AJAX Error:', error);
        }
    });
}
    
    var org_id = '<?=$SessionOrgId ?>';

    function checkApplicationId() {
        const appId = $('#applicationID').val().trim();
        var orgId = $("#organizations").val();
        if (appId === "") {
            alert("Please enter Application ID");
            return;
        }
        $.ajax({
            url: 'ajax/inpvitalsinfo/get_patient_id.php',
            type: 'GET',
            data: { appointment_id: appId,org_id:orgId },
            success: function (response) {
                if (response.status === 'success') {
                    $('#PatientID').val(response.patient_id).trigger('change');
                    $('#applicationID').prop('readonly', true);
                    $('#editAppIdBtn').show();
                    $('#PatientID').prop('disabled', false);
                    // DO NOT auto-filter here - just populate the field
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

    function getProcedureAndDoctorNames() {
        var orgId = $("#organizations").val();
        console.log(orgId);
        $.ajax({
            url: 'ajax/inpproceduresinfo/getprocedurenames.php',
            method: 'POST',
            dataType: 'json',
            data: { org_id: orgId },
            success: function (response) {
                let procedureOptions = '<option value="">Select Procedure Name</option>';
                response.procedures.forEach(function (item) {
                    procedureOptions += `<option value="${item.procedure_id}">${item.procedure_name}</option>`;
                });
                $('#procedure_name').html(procedureOptions);
                let doctorOptions = '<option value="">Select Doctor Name</option>';
                response.doctors.forEach(function (item) {
                    doctorOptions += `<option value="${item.doc_id}">${item.doctor_name}</option>`;
                });
                $('#prescribed_by').html(doctorOptions); 
            },
            error: function () {
                alert('Failed to fetch procedures and doctors.');
            }
        });
    }

    function gettypeandduration() {
        $.ajax({
            url: 'ajax/inpproceduresinfo/getprocedurenames.php',
            method: 'POST',
            dataType: 'json',
            data: {
                org_id: $("#organizations").val(),
                procedure_id: $("#procedure_name").val()
            },
            success: function (response) {
                $('#procedure_type').val(response.procedure_type);
                $('#duration').val(response.procedure_duration);
            },
            error: function () {
                alert('Failed to fetch procedure details.');
            }
        });
    }

    // Modified to always load all procedures unless explicitly filtering
    function fetchpatientprocedures(applyFilter = false) {
        var orgId = $("#organizations").val();
        var patientId = $("#PatientID").val();
        var applicationId = $("#applicationID").val();

        var requestData = {
            orgId: orgId || '',
        };

        // Only add filter parameters if explicitly requested
        if (applyFilter && patientId && applicationId) {
            requestData.PatientID = patientId;
            requestData.applicationID = applicationId;
            requestData.applyFilter = 'true';
        }

        $.ajax({
            url: "ajax/inpproceduresinfo/getprocedures.php",
            method: "GET",
            data: requestData,
            success: function (response) {
                console.log(response);
                $("#tableExport_wrapper").html(response); 
                
                var buttons_array = [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10]; 
                if(org_id == "0"){
                    buttons_array = [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11];
                }
                
                // Destroy existing DataTable if it exists
                if ($.fn.DataTable.isDataTable('#tableExport1')) {
                    $('#tableExport1').DataTable().destroy();
                }
                
                $("#tableExport1").dataTable({
                    retrieve: true,
                    dom: 'lBrftip',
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
            },
            error: function (error) {
                console.log(error);
                $("#showVitalsData").html("<p class='text-danger'>Error loading procedures data.</p>");
            }
        });
    }

    // Modified to NOT auto-filter
    function loadApplicationIds() {
        const patientId = $('#PatientID').val();
        var orgId = $("#organizations").val();
        if (patientId !== "") {
            $.ajax({
                url: 'ajax/inpvitalsinfo/get_application_ids.php',
                type: 'GET',
                data: { patient_id: patientId ,org_id:orgId},
                dataType: 'json',
                success: function(data) {
                    $('#applicationID').val(data.appointment_id);
                    $('#applicationID').prop('readonly', true);
                    // DO NOT auto-filter - just populate the application ID
                },
                error: function(xhr, status, error) {
                    console.error('Error:', error);
                }
            });
        } else {
            // Clear application ID if no patient selected
            $('#applicationID').val('');
        }
    }

    function loadPatientIdFromApplication() {
        const appointmentId = $('#applicationID').val();

        if (appointmentId !== "") {
            $.ajax({
                url: 'ajax/inpvitalsinfo/get_patient_id.php',
                type: 'GET',
                data: { appointment_id: appointmentId },
                dataType: 'json',
                success: function(data) {
                    if (data.patient_id) {
                        $('#PatientID').val(data.patient_id);
                        // DO NOT auto-filter
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error:', error);
                }
            });
        }
    }

    // Add explicit filter function
    function applyTableFilter() {
        const patientId = $('#PatientID').val();
        const applicationId = $('#applicationID').val();
        
        if (!patientId || !applicationId) {
            alert('Please select both Patient ID and Application ID to filter');
            return;
        }
        
        fetchpatientprocedures(true); // true = apply filter
    }

    // Add function to clear filter and show all
    function clearTableFilter() {
        fetchpatientprocedures(false); // false = show all
    }

 // Updated submit function with better debugging
$("#submit_btn").click(function (event) {
    event.preventDefault();

    // Get field values
    var organizations = $("#organizations").val();
    var patientId = $("#PatientID").val();
    var applicationId = $("#applicationID").val();
    var procedurename = $("#procedure_name").val();
    var proceduretype = $("#procedure_type").val(); // Add this in your HTML if not already
    var duration = $("#duration").val();
    var prescribedby = $("#prescribed_by").val();
    var remarks = $("#remarks").val();
    var proceduresId = $("#procedures_id").val();

    // Check for empty required fields
    if (!patientId || !applicationId || !procedurename || !proceduretype || !duration || !prescribedby) {
        swal('', 'Please fill all required fields.', 'warning');
        return;
    }

    // Debug log
    // console.log("Submitting data:", {
    //     procedures_id: proceduresId,
    //     organizations: organizations,
    //     PatientID: patientId,
    //     applicationID: applicationId,
    //     procedure_name: procedurename,
    //     procedure_type: proceduretype,
    //     duration: duration,
    //     prescribed_by: prescribedby,
    //     remarks: remarks
    // });

    // AJAX call
    $.ajax({
        url: 'ajax/inpproceduresinfo/insertupdateprocedures.php',
        type: 'POST',
        data: {
            procedures_id: proceduresId,
            organizations: organizations,
            PatientID: patientId,
            applicationID: applicationId,
            procedure_name: procedurename,
            procedure_type: proceduretype,
            duration: duration,
            prescribed_by: prescribedby,
            remarks: remarks
        },
        success: function (data) {
            console.log("Server response:", data);
            data = data.toString().trim();

            if (data == "1") {
                swal('', 'Procedures Added Successfully', 'success').then(() => {
                    location.reload();
                });
            } else if (data == "2") {
                swal('', 'Procedures Updated Successfully', 'success').then(() => {
                    location.reload();
                });
            } else {
                swal('', 'Error occurred. Please try again. Server response: ' + data, 'error');
            }
        },
        error: function (err) {
            console.error(err);
            swal('', 'Server error. Please try again.', 'error');
        }
    });
});


// FIXED Edit function - Proper procedure selection and form population
function editProcedures(id, org, patientId, appId, procedurename, proceduretype, duration, prescribedby, remarks) {
    window.scrollTo(0, 0);

    // Clear form first
    $('#FormId')[0].reset();
    
    // Set all form values
    $("#procedures_id").val(id);
    $("#organizations").val(org);
    
    // For Select2 dropdown, use trigger('change') to properly set the value
    $("#PatientID").val(patientId).trigger('change');
    
    $("#applicationID").val(appId);
    $("#duration").val(duration);
    $("#prescribed_by").val(prescribedby);
    $("#remarks").val(remarks);

    // IMPORTANT: First load procedures for the organization, then select the procedure
    if (org) {
        // If it's not the super admin, set org value
        if ($("#organizations").length) {
            $("#organizations").val(org).trigger('change');
        }
        
        // Load procedures and doctors for this organization
        $.ajax({
            url: 'ajax/inpproceduresinfo/getprocedurenames.php',
            method: 'POST',
            dataType: 'json',
            data: { org_id: org },
            success: function (response) {
                // Populate procedure dropdown
                let procedureOptions = '<option value="">Select Procedure Name</option>';
                response.procedures.forEach(function (item) {
                    procedureOptions += `<option value="${item.procedure_id}">${item.procedure_name}</option>`;
                });
                $('#procedure_name').html(procedureOptions);
                
                // Populate doctor dropdown
                let doctorOptions = '<option value="">Select Doctor Name</option>';
                response.doctors.forEach(function (item) {
                    doctorOptions += `<option value="${item.doc_id}">${item.doctor_name}</option>`;
                });
                $('#prescribed_by').html(doctorOptions);
                
                // NOW set the selected procedure and trigger change to load type and duration
                $("#procedure_name").val(procedurename).trigger('change');
                $("#prescribed_by").val(prescribedby);
            },
            error: function () {
                alert('Failed to fetch procedures and doctors.');
            }
        });
    } else {
        // If no org, just set the procedure directly
        $("#procedure_name").val(procedurename).trigger('change');
        $("#prescribed_by").val(prescribedby);
    }

    $.ajax({
        url: 'ajax/inpproceduresinfo/get_procedure_type_name.php',
        type: 'POST',
        data: {
            procedure_type_id: proceduretype,
            org_id: org
        },
        dataType: 'json',
        success: function(response) {
            if (response && response.procedure_type_name) {
                $('#procedure_type').val(response.procedure_type_name);
            } else {
                $('#procedure_type').val('');
            }
        }
    });
}
    function deleteProcedures(procedures_id) {    
        swal({
            title: "Are you sure?",
            text: "Do you wish to delete the Patient Procedure!",
            icon: "warning",
            buttons: true,
            dangerMode: true,
        }).then((willDelete) => {
            if (willDelete) {
                $.ajax({
                    url: 'ajax/inpproceduresinfo/deleteprocedures.php',
                    type: 'POST',
                    data: {
                        'procedures_id': procedures_id
                    },
                    success: function(data) {
                        if(data == 1) {
                            swal("Success", "Procedure Deleted Successfully", "success").then(() => {
                                location.reload();
                            });
                        } else {
                            swal("Error", "Error occurred. Please try again", "error").then(() => {
                                location.reload();
                            });
                        }
                    },
                    error: function(err) {
                        console.error(err);
                        swal("Error", "Server error. Please try again", "error").then(() => {
                            location.reload();
                        });
                    }
                });
            }
        });
    }
</script>