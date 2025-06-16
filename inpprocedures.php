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
                                <select class="form-control form-select" name="organizations" id="organizations" onchange="getProcedureAndDoctorNames()">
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
                                <select class="form-control form-select" name="PatientID" id="PatientID" style="width: 100%;" onchange="loadApplicationIds()">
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
                                    <i class="fa-solid fa-stethoscope icon-color"></i> Procedure Name
                                </label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text">
                                            <i class="fa-solid fa-stethoscope icon-color"></i>
                                        </div>
                                    </div>
                                    <select class="form-control form-select" name="procedure_name" id="procedure_name" onchange="gettypeandduration()">
                                        <option value="">Select Procedure Name</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group col-lg-3 col-sm-12">
                                <label for="procedure_type">
                                    Procedure Type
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
                                <label for="duration">
                                    Duration
                                </label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text">
                                            <i class="fa-solid fa-hourglass-half icon-color"></i>
                                        </div>
                                    </div>
                                    <input type="text" class="form-control" name="duration" id="duration" value="" readonly>
                                    <span class="input-group-text">Hours</span>
                                </div>
                            </div>
                            <div class="form-group col-lg-3 col-sm-12">
                                <label for="prescribed_by">
                                    Prescribed By
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="fa-solid fa-user-doctor icon-color"></i>
                                    </span>
                                    <select class="form-control form-select" name="prescribed_by" id="prescribed_by">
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
        $('#PatientID').select2({
            placeholder: "Select Patient ID",
            allowClear: true
        });
        getProcedureAndDoctorNames();
        fetchpatientprocedures();
    });
    var org_id = '<?=$SessionOrgId ?>';

    function checkApplicationId() {
        const appId = $('#applicationID').val().trim();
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
                    $('#PatientID').val(response.patient_id).trigger('change');
                    $('#applicationID').prop('readonly', true);
                    $('#editAppIdBtn').show();
                    $('#PatientID').prop('disabled', false);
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




    function fetchpatientprocedures() {
        var orgId = $("#organizations").val();
        var patientId = $("#PatientID").val();
        var applicationId = $("#applicationID").val();

        if (orgId && patientId && applicationId) {
            $.ajax({
                url: "ajax/inpproceduresinfo/getprocedures.php",
                method: "GET",
                data: {
                    orgId: orgId,
                    PatientID: patientId,
                    applicationID: applicationId
                },
                success: function (response) {
                    console.log(response);
                    $("#tableExport_wrapper").html(response); 
                    var buttons_array =  [0, 1, 2, 3]; 
                    if(org_id == "0"){
                                buttons_array = [0, 1, 2, 3, 4];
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
                    $("#showVitalsData").html("<p class='text-danger'>Error loading vitals data.</p>");
                }
            });
        }
    }
    
function loadApplicationIds() {
        const patientId = $('#PatientID').val();
        // const appSelect = $('#applicationID');
        // appSelect.html('<option value="">Select Application ID</option>');

        if (patientId !== "") {
            $.ajax({
                url: 'ajax/inpvitalsinfo/get_application_ids.php',
                type: 'GET',
                data: { patient_id: patientId },
                dataType: 'json',
                success: function(data) {
                    $('#applicationID').val(data.appointment_id);
                    $('#applicationID').prop('readonly', true);
                    fetchpatientprocedures();
                },
                error: function(xhr, status, error) {
                    console.error('Error:', error);
                }
            });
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
                        fetchpatientprocedures();
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error:', error);
                }
            });
        }
    }

    $("#submit_btn").click(function (event) {
        event.preventDefault();
        var organizations = $("#organizations").val();
        var patientId = $("#PatientID").val();
        var applicationId = $("#applicationID").val();
        var procedurename = $("#procedure_name").val();
        var prescribedby = $("#prescribed_by").val();
        var remarks = $("#remarks").val();
        var proceduresId=$("#procedures_id").val();
        $.ajax({
            url: 'ajax/inpproceduresinfo/insertupdateprocedures.php',
            type: 'POST',
            data: {
                procedures_id: proceduresId,
                organizations: organizations,
                PatientID: patientId,
                applicationID: applicationId,
                procedure_name: procedurename,
                prescribed_by: prescribedby,
                remarks: remarks
            },
            success: function (data) {
                // console.log(data);
                if (data == "1") {
                    swal('', 'Procedures Added Successfully', 'success');
                } else if (data == "2") {
                    swal('', 'Procedures Updated Successfully', 'success');
                } else {
                    swal('', 'Error occurred. Please try again.', 'error');
                }
                $('#FormId')[0].reset();
                $("#procedures_id").val('');
            },
            error: function (err) {
                console.error(err);
                swal('', 'Server error. Please try again.', 'error');
            }
        });
    });

    // edit ajax start

    function editProcedures(id, org, patientId, appId, procedurename, proceduretype, duration, prescribedby, remarks) {
        $("#procedures_id").val(id);
        $("#organizations").val(org);
        $("#PatientID").val(patientId);
        $("#applicationID").val(appId);
        $("#procedure_name").val(procedurename);
        $("#duration").val(duration);
        $("#prescribed_by").val(prescribedby);
        $("#remarks").val(remarks);

        // Fetch procedure_type_name from procedure_type_id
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


    // delete ajax start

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
                            swal("Procedure", "Deleted Successfully");
                            Getroles();
                        } else {
                            swal("error", "Error occured. please try again");
                        }
                    },
                    error: function(err)  {
                        console.log(err);
                    }
                });
                $('#deleterolesid').val(role_id);
                swal('',' Deleted Successfully', 'success').then((result) => {
                    $('#deleterolesformid').submit();
                });
            }
        });
    }
</script>