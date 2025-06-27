<?php
require_once("ajax/header.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];

$appointRegisterId = $_GET['appointRegisterId'] ?? '';
$patient_id = $_GET['patient_id'] ?? '';
$orgId = $_GET['orgId'] ?? '';

if (!empty($orgId)) {
    $SessionOrgId = $orgId;
}
?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/bbbootstrap/libraries@main/choices.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- Main Content -->
<div class="main-content">
    <section class="section">
        <ul class="breadcrumb breadcrumb-style ">
            <li class="breadcrumb-item">
                <h4 class="page-title m-b-0">Doctor And Staff Logs</h4>
            </li>
            <li class="breadcrumb-item">
                <a href="dashboard.php">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        class="feather feather-home">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                        <polyline points="9 22 9 12 15 12 15 22"></polyline>
                    </svg>
                </a>
            </li>
            <li class="breadcrumb-item">IP Reports</li>
            <li class="breadcrumb-item">Doctor And Staff Logs</li>
        </ul>
        <div class="col-12 col-md-12 col-lg-12">
            <div class="tabs">
                <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <input class="nav-link active " id="pills-home-tab" data-bs-toggle="pill" data-bs-target="#pills-home" name="Daily" type="button" role="tab" aria-controls="pills-home" aria-selected="true" value="Staff Logs">
                    </li>
                    <li class="nav-item" role="presentation">
                        <input class="nav-link" id="pills-profile-tab" data-bs-toggle="pill" data-bs-target="#pills-profile" name="Range" type="button" role="tab" aria-controls="pills-profile" aria-selected="false" value="Doctor Logs">
                    </li>
                </ul>
            </div>
        </div>

        <div class="col-12 col-md-12 col-lg-12">
            <div class="tab-content" id="pills-tabContent">
                <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab" tabindex="0">
                    <div class="card">
                        <div class="card-header">
                            <h4>Schemes</h4>
                        </div>

                        <form method="POST" id="FormId" action="" enctype="multipart/form-data">
                            <div class="card-body">
                                <div class="row">
                                    <?php if($SessionUserId == "1" && $SessionRoleId=="1") { ?>
                                        <div class="form-group col-lg-3 col-sm-12">
                                            <label for="Organization">Organization <span class="text-danger">*</span></label>
                                            <select class="form-control" name="organizations" id="organizations" onchange="getPatientIds()">
                                                <option value="">Select Organization</option>
                                                <?php
                                                $GetOrganization = mysqli_query($conn, "SELECT org_id, organization_name FROM organization WHERE status='1' ORDER BY org_id ASC") or die(mysqli_error($conn));
                                                while($ResOrganization = mysqli_fetch_object($GetOrganization)) {
                                                ?>
                                                    <option value="<?= $ResOrganization->org_id ?>"><?= $ResOrganization->organization_name ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    <?php } else { ?>
                                        <input type="hidden" name="organizations" id="organizations" value="<?= $SessionOrgId ?>" />
                                    <?php } ?>
                                </div>

                                <div class="row">
                                    <div class="form-group col-lg-3 col-sm-12">
                                        <label for="PatientID">Patient ID <span class="text-danger">*</span></label>
                                        <select class="form-control" name="PatientID" id="PatientID" onchange="loadApplicationIds()">
                                            <option value="">Select Patient ID</option>
                                        </select>
                                    </div>

                                    <div class="form-group col-lg-3 col-sm-12">
                                        <label for="applicationID">Application Number<span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <input type="text" class="form-control" name="applicationID" id="applicationID" placeholder="Enter Application ID">
                                            <button type="button" class="btn btn-outline-secondary" onclick="enableAppIdEdit()" id="editAppIdBtn">
                                                <i class="fa fa-edit"></i>
                                            </button>
                                            <button type="button" class="btn btn-primary" onclick="checkApplicationId()">
                                                <i class="bi bi-check2-circle"></i>
                                            </button>
                                        </div>
                                    </div>

                                    <div class="form-group col-lg-3 col-sm-12">
                                        <label for="startdate">Start Date</label>
                                        <input type="date" class="form-control" name="startdate" id="startdate" value="" />
                                    </div>

                                    <div class="form-group col-lg-3 col-sm-12">
                                        <label for="enddate">End Date</label>
                                        <input type="date" class="form-control" name="enddate" id="enddate" value="" />
                                    </div>
                                </div>

                                <div class="row mt-5">
                                    <div class="form-group col-md-12 text-center">
                                        <button type="submit" class="btn btn-primary" id="submit_btn">Submit</button>
                                    </div>
                                </div>
                            </div>
                        </form> 
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <h4>Vitals List</h4>
                        </div>
                        <div id="tableExport_wrapper"></div>
                    </div>
                </div>

                <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab" tabindex="0">
                    <div class="card">
                        <div class="card-header">
                            <h4>Schemes</h4>
                        </div>

                        <form method="POST" id="FormId" action="" enctype="multipart/form-data">
                            <div class="card-body">
                                <div class="row">
                                    <?php if($SessionUserId == "1" && $SessionRoleId=="1") { ?>
                                        <div class="form-group col-lg-3 col-sm-12">
                                            <label for="Organization">Organization <span class="text-danger">*</span></label>
                                            <select class="form-control" name="organizations" id="organizations" onchange="getPatientIds()">
                                                <option value="">Select Organization</option>
                                                <?php
                                                $GetOrganization = mysqli_query($conn, "SELECT org_id, organization_name FROM organization WHERE status='1' ORDER BY org_id ASC") or die(mysqli_error($conn));
                                                while($ResOrganization = mysqli_fetch_object($GetOrganization)) {
                                                ?>
                                                    <option value="<?= $ResOrganization->org_id ?>"><?= $ResOrganization->organization_name ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    <?php } else { ?>
                                        <input type="hidden" name="organizations" id="organizations" value="<?= $SessionOrgId ?>" />
                                    <?php } ?>
                                </div>

                                <div class="row">
                                    <div class="form-group col-lg-3 col-sm-12">
                                        <label for="PatientID">Patient ID <span class="text-danger">*</span></label>
                                        <select class="form-control" name="PatientID" id="PatientID" onchange="loadApplicationIds()">
                                            <option value="">Select Patient ID</option>
                                        </select>
                                    </div>

                                    <div class="form-group col-lg-3 col-sm-12">
                                        <label for="applicationID">Application Number<span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <input type="text" class="form-control" name="applicationID" id="applicationID" placeholder="Enter Application ID">
                                            <button type="button" class="btn btn-outline-secondary" onclick="enableAppIdEdit()" id="editAppIdBtn">
                                                <i class="fa fa-edit"></i>
                                            </button>
                                            <button type="button" class="btn btn-primary" onclick="checkApplicationId()">
                                                <i class="bi bi-check2-circle"></i>
                                            </button>
                                        </div>
                                    </div>

                                    <div class="form-group col-lg-3 col-sm-12">
                                        <label for="startdate">Start Date</label>
                                        <input type="date" class="form-control" name="startdate" id="startdate" value="" />
                                    </div>

                                    <div class="form-group col-lg-3 col-sm-12">
                                        <label for="enddate">End Date</label>
                                        <input type="date" class="form-control" name="enddate" id="enddate" value="" />
                                    </div>
                                </div>

                                <div class="row mt-5">
                                    <div class="form-group col-md-12 text-center">
                                        <button type="submit" class="btn btn-primary" id="submit_btn">Submit</button>
                                    </div>
                                </div>
                            </div>
                        </form> 
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <h4>Vitals List</h4>
                        </div>
                        <div id="tableExport_wrapper"></div>
                    </div>
                </div>
            </div>
            
        </div>

    </section>
</div>


<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/gh/bbbootstrap/libraries@main/choices.min.js"></script>

<?php require_once("ajax/footer.php") ?>

<script>
    $("document").ready(function() {
        $('#PatientID').select2({
            placeholder: "Select Patient ID",
            allowClear: true
        });
        getPatientIds();
        GetScheme();
    });
    $("#FormId").submit(function (e) {
        e.preventDefault(); 
        GetScheme(); 
    });

    function getPatientIds() {
        var orgId = $("#organizations").val();

        $.ajax({
            url: 'ajax/inpreports/fetchpatientids.php',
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


    function checkApplicationId() {
        const appId = $('#applicationID').val().trim();
        var orgId = $("#organizations").val();
        if (appId === "") {
            alert("Please enter Application ID");
            return;
        }
        $.ajax({
            url: 'ajax/inpreports/get_patient_id.php',
            type: 'GET',
            data: { appointment_id: appId,org_id:orgId },
            success: function (response) {
                console.log(response);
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

    function GetScheme() {
        var orgId = $("#organizations").val();
        var patientId = $("#PatientID").val();
        var applicationId = $("#applicationID").val();
        var startDate = $("#startdate").val();
        var endDate = $("#enddate").val();

        
            $.ajax({
                url: "ajax/inpreports/getScheme.php",
                method: "GET",
                data: {
                    orgId: orgId,
                    PatientID: patientId,
                    applicationID: applicationId,
                    startDate: startDate,
                    endDate: endDate
                },
                success: function (response) {
                    $("#tableExport_wrapper").html(response); 
                    if ($.fn.dataTable.isDataTable('#tableExport1')) {
                        $('#tableExport1').DataTable().destroy();
                    }

                    $('#tableExport1').DataTable({
                        retrieve: true,
                        dom: 'lBrftip',
                        buttons: [{
                                extend: 'copy',
                                exportOptions: {
                                    columns: [0, 1, 2, 3]
                                },
                            },
                            {
                                extend: 'excel',
                                exportOptions: {
                                    columns: [0, 1, 2, 3]
                                },
                            },
                            {
                                extend: 'csv',
                                exportOptions: {
                                    columns: [0, 1, 2, 3]
                                },
                            },
                            {
                                extend: 'pdf',
                                exportOptions: {
                                    columns: [0, 1, 2, 3]
                                },
                            },
                            {
                                extend: 'print',
                                exportOptions: {
                                    columns: [0, 1, 2, 3]
                                },
                            },
                        ]
                    });
                },
                error: function (error) {
                    console.log(error);
                    $("#showVitalsData").html("<p class='text-danger'>Error loading vitals data.</p>");
                }
            });
        }


    function loadApplicationIds() {
        const patientId = $('#PatientID').val();
        var orgId = $("#organizations").val();
        if (patientId !== "") {
            $.ajax({
                url: 'ajax/inpreports/get_application_ids.php',
                type: 'GET',
                data: { patient_id: patientId,org_id:orgId },
                dataType: 'json',
                success: function(data) {
                    $('#applicationID').val(data.appointment_id);
                    $('#applicationID').prop('readonly', true);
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
                url: 'ajax/inpreports/get_patient_id.php',
                type: 'GET',
                data: { appointment_id: appointmentId },
                dataType: 'json',
                success: function(data) {
                    if (data.patient_id) {
                        $('#PatientID').val(data.patient_id);
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error:', error);
                }
            });
        }
    }


</script>
