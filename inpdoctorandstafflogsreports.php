<?php
require_once("ajax/header.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];

?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/bbbootstrap/libraries@main/choices.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<style>
    .select2 {
        width: 100% !important;
    }
</style>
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
                <!-- Staff Logs Tab -->
                <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab" tabindex="0">
                    <div class="card">
                        <div class="card-header">
                            <h4>Staff Logs</h4>
                        </div>

                        <form method="POST" id="FormStaffLogs" action="" enctype="multipart/form-data">
                            <div class="card-body">
                                <div class="row">
                                    <?php if ($SessionUserId == "1" && $SessionRoleId == "1") { ?>
                                        <div class="form-group col-lg-3 col-sm-12">
                                            <label for="organizations_staff">Organization <span class="text-danger">*</span></label>
                                            <select class="form-control" name="organizations_staff" id="organizations_staff" onchange="getPatientIdsStaff()">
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
                                        <input type="hidden" name="organizations_staff" id="organizations_staff" value="<?= $SessionOrgId ?>" />
                                    <?php } ?>
                                </div>

                                <div class="row">
                                    <div class="form-group col-lg-3 col-sm-12">
                                        <label for="PatientID_staff">Patient ID</label>
                                        <select class="form-control" name="PatientID_staff" id="PatientID_staff" onchange="loadApplicationIdsStaff()">
                                            <option value="">Select Patient ID</option>
                                        </select>
                                    </div>

                                    <div class="form-group col-lg-3 col-sm-12">
                                        <label for="applicationID_staff">Application Number</label>
                                        <div class="input-group">
                                            <input type="text" class="form-control" name="applicationID_staff" id="applicationID_staff" placeholder="Enter Application ID">
                                            <button type="button" class="btn btn-outline-secondary" onclick="enableAppIdEditStaff()" id="editAppIdBtnStaff">
                                                <i class="fa fa-edit"></i>
                                            </button>
                                            <button type="button" class="btn btn-primary" onclick="checkApplicationIdStaff()">
                                                <i class="bi bi-check2-circle"></i>
                                            </button>
                                        </div>
                                    </div>

                                    <div class="form-group col-lg-3 col-sm-12">
                                        <label for="startdate_staff">Start Date</label>
                                        <input type="date" class="form-control" name="startdate_staff" id="startdate_staff" />
                                    </div>

                                    <div class="form-group col-lg-3 col-sm-12">
                                        <label for="enddate_staff">End Date</label>
                                        <input type="date" class="form-control" name="enddate_staff" id="enddate_staff" />
                                    </div>
                                </div>

                                <div class="row mt-5">
                                    <div class="form-group col-md-12 text-center">
                                        <button type="submit" class="btn btn-primary" id="submit_btn_staff">Submit</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <h4>Staff Logs List</h4>
                        </div>
                        <div id="tableExport_wrapper1"></div>
                    </div>
                </div>

                <!-- Doctor Logs Tab -->
                <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab" tabindex="0">
                    <div class="card">
                        <div class="card-header">
                            <h4>Doctor Logs</h4>
                        </div>

                        <form method="POST" id="FormDoctorLogs" action="" enctype="multipart/form-data">
                            <div class="card-body">
                                <div class="row">
                                    <?php if ($SessionUserId == "1" && $SessionRoleId == "1") { ?>
                                        <div class="form-group col-lg-3 col-sm-12">
                                            <label for="organizations_doctor">Organization <span class="text-danger">*</span></label>
                                            <select class="form-control" name="organizations_doctor" id="organizations_doctor" onchange="getPatientIdsDoctor()">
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
                                        <input type="hidden" name="organizations_doctor" id="organizations_doctor" value="<?= $SessionOrgId ?>" />
                                    <?php } ?>
                                </div>

                                <div class="row">
                                    <div class="form-group col-lg-3 col-sm-12">
                                        <label for="PatientID_doctor">Patient ID</label>
                                        <select class="form-control" name="PatientID_doctor" id="PatientID_doctor" onchange="loadApplicationIdsDoctor()">
                                            <option value="">Select Patient ID</option>
                                        </select>
                                    </div>

                                    <div class="form-group col-lg-3 col-sm-12">
                                        <label for="applicationID_doctor">Application Number</label>
                                        <div class="input-group">
                                            <input type="text" class="form-control" name="applicationID_doctor" id="applicationID_doctor" placeholder="Enter Application ID">
                                            <button type="button" class="btn btn-outline-secondary" onclick="enableAppIdEditDoctor()" id="editAppIdBtnDoctor">
                                                <i class="fa fa-edit"></i>
                                            </button>
                                            <button type="button" class="btn btn-primary" onclick="checkApplicationIdDoctor()">
                                                <i class="bi bi-check2-circle"></i>
                                            </button>
                                        </div>
                                    </div>

                                    <div class="form-group col-lg-3 col-sm-12">
                                        <label for="startdate_doctor">Start Date</label>
                                        <input type="date" class="form-control" name="startdate_doctor" id="startdate_doctor" />
                                    </div>

                                    <div class="form-group col-lg-3 col-sm-12">
                                        <label for="enddate_doctor">End Date</label>
                                        <input type="date" class="form-control" name="enddate_doctor" id="enddate_doctor" />
                                    </div>
                                </div>

                                <div class="row mt-5">
                                    <div class="form-group col-md-12 text-center">
                                        <button type="submit" class="btn btn-primary" id="submit_btn_doctor">Submit</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <h4>Doctor Logs List</h4>
                        </div>
                        <div id="tableExport_wrapper2"></div>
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
$(document).ready(function () {
    // Staff Logs
    $('#PatientID_staff').select2({
        placeholder: "Select Patient ID",
        allowClear: true
    });
    $('#PatientID_doctor').select2({
        placeholder: "Select Patient ID",
        allowClear: true
    });

    getPatientIdsStaff();
    getPatientIdsDoctor();

    GetStaffLogs();
    GetDoctorLogs();

    $("#FormStaffLogs").submit(function (e) {
        e.preventDefault();
        GetStaffLogs();
    });

    $("#FormDoctorLogs").submit(function (e) {
        e.preventDefault();
        GetDoctorLogs();
    });
});

// ========== STAFF LOGS FUNCTIONS ==========

function getPatientIdsStaff() {
    var orgId = $("#organizations_staff").val();

    $.ajax({
        url: 'ajax/inpreports/fetchpatientids.php',
        method: 'POST',
        data: { orgId: orgId },
        dataType: 'json',
        success: function (response) {
            $('#PatientID_staff').html('<option value="">Select Patient ID</option>');
            if (Array.isArray(response)) {
                response.forEach(function (id) {
                    $('#PatientID_staff').append('<option value="' + id.patientId + '">' + id.patientId + '</option>');
                });
            } else {
                $('#PatientID_staff').append('<option value="">No patient IDs available</option>');
            }
        },
        error: function (err) {
            console.error('Error fetching Patient IDs (Staff):', err);
        }
    });
}

function loadApplicationIdsStaff() {
    const patientId = $('#PatientID_staff').val();
    const orgId = $('#organizations_staff').val();

    if (patientId !== "") {
        $.ajax({
            url: 'ajax/inpreports/get_application_ids.php',
            method: 'GET',
            data: { patient_id: patientId, org_id: orgId },
            dataType: 'json',
            success: function (data) {
                $('#applicationID_staff').val(data.appointment_id).prop('readonly', true);
            },
            error: function (err) {
                console.error('Error fetching application ID (Staff):', err);
            }
        });
    }
}

function enableAppIdEditStaff() {
    $('#applicationID_staff').prop('readonly', false).focus();
}

function checkApplicationIdStaff() {
    const appId = $('#applicationID_staff').val().trim();
    const orgId = $('#organizations_staff').val();

    if (appId === "") {
        alert("Please enter Application ID");
        return;
    }

    $.ajax({
        url: 'ajax/inpreports/get_patient_id.php',
        type: 'GET',
        data: { appointment_id: appId, org_id: orgId },
        dataType: 'json',
        success: function (response) {
            if (response.status === 'success') {
                $('#PatientID_staff').val(response.patient_id).trigger('change');
                $('#applicationID_staff').prop('readonly', true);
                $('#editAppIdBtnStaff').show();
                $('#PatientID_staff').prop('disabled', false);
            } else {
                alert("No matching patient found.");
            }
        },
        error: function () {
            alert("Error while fetching patient data (Staff).");
        }
    });
}

function GetStaffLogs() {
    const data = {
        orgId: $('#organizations_staff').val(),
        PatientID: $('#PatientID_staff').val(),
        applicationID: $('#applicationID_staff').val(),
        startDate: $('#startdate_staff').val(),
        endDate: $('#enddate_staff').val()
    };

    $.ajax({
        url: 'ajax/inpreports/getStaffLogs.php',
        method: 'GET',
        data: data,
        success: function (response) {
            $('#tableExport_wrapper1').html(response);

            if ($.fn.dataTable.isDataTable('#tableExport1')) {
                $('#tableExport1').DataTable().destroy();
            }

            $('#tableExport1').DataTable({
                retrieve: true,
                dom: 'lBrftip',
                buttons: ['copy', 'excel', 'csv', 'pdf', 'print']
            });
        },
        error: function (err) {
            console.log('Error loading Staff Logs:', err);
        }
    });
}

function loadPatientIdFromApplicationStaff() {
    const appointmentId = $('#applicationID_staff').val();

    if (appointmentId !== "") {
        $.ajax({
            url: 'ajax/inpreports/get_patient_id.php',
            type: 'GET',
            data: { appointment_id: appointmentId },
            dataType: 'json',
            success: function(data) {
                if (data.patient_id) {
                    $('#PatientID_staff').val(data.patient_id).trigger('change');
                }
            },
            error: function(xhr, status, error) {
                console.error('Error (Staff):', error);
            }
        });
    }
}


// ========== DOCTOR LOGS FUNCTIONS ==========

function loadPatientIdFromApplicationDoctor() {
    const appointmentId = $('#applicationID_doctor').val();

    if (appointmentId !== "") {
        $.ajax({
            url: 'ajax/inpreports/get_patient_id.php',
            type: 'GET',
            data: { appointment_id: appointmentId },
            dataType: 'json',
            success: function(data) {
                if (data.patient_id) {
                    $('#PatientID_doctor').val(data.patient_id).trigger('change');
                }
            },
            error: function(xhr, status, error) {
                console.error('Error (Doctor):', error);
            }
        });
    }
}

function getPatientIdsDoctor() {
    var orgId = $("#organizations_doctor").val();

    $.ajax({
        url: 'ajax/inpreports/fetchpatientids.php',
        method: 'POST',
        data: { orgId: orgId },
        dataType: 'json',
        success: function (response) {
            $('#PatientID_doctor').html('<option value="">Select Patient ID</option>');
            if (Array.isArray(response)) {
                response.forEach(function (id) {
                    $('#PatientID_doctor').append('<option value="' + id.patientId + '">' + id.patientId + '</option>');
                });
            } else {
                $('#PatientID_doctor').append('<option value="">No patient IDs available</option>');
            }
        },
        error: function (err) {
            console.error('Error fetching Patient IDs (Doctor):', err);
        }
    });
}

function loadApplicationIdsDoctor() {
    const patientId = $('#PatientID_doctor').val();
    const orgId = $('#organizations_doctor').val();

    if (patientId !== "") {
        $.ajax({
            url: 'ajax/inpreports/get_application_ids.php',
            method: 'GET',
            data: { patient_id: patientId, org_id: orgId },
            dataType: 'json',
            success: function (data) {
                $('#applicationID_doctor').val(data.appointment_id).prop('readonly', true);
            },
            error: function (err) {
                console.error('Error fetching application ID (Doctor):', err);
            }
        });
    }
}

function enableAppIdEditDoctor() {
    $('#applicationID_doctor').prop('readonly', false).focus();
}

function checkApplicationIdDoctor() {
    const appId = $('#applicationID_doctor').val().trim();
    const orgId = $('#organizations_doctor').val();

    if (appId === "") {
        alert("Please enter Application ID");
        return;
    }

    $.ajax({
        url: 'ajax/inpreports/get_patient_id.php',
        type: 'GET',
        data: { appointment_id: appId, org_id: orgId },
        dataType: 'json',
        success: function (response) {
            if (response.status === 'success') {
                $('#PatientID_doctor').val(response.patient_id).trigger('change');
                $('#applicationID_doctor').prop('readonly', true);
                $('#editAppIdBtnDoctor').show();
                $('#PatientID_doctor').prop('disabled', false);
            } else {
                alert("No matching patient found.");
            }
        },
        error: function () {
            alert("Error while fetching patient data (Doctor).");
        }
    });
}

function GetDoctorLogs() {
    const data = {
        orgId: $('#organizations_doctor').val(),
        PatientID: $('#PatientID_doctor').val(),
        applicationID: $('#applicationID_doctor').val(),
        startDate: $('#startdate_doctor').val(),
        endDate: $('#enddate_doctor').val()
    };

    $.ajax({
        url: 'ajax/inpreports/getDoctorLogs.php',
        method: 'GET',
        data: data,
        success: function (response) {
            $('#tableExport_wrapper2').html(response);

            if ($.fn.dataTable.isDataTable('#tableExport2')) {
                $('#tableExport2').DataTable().destroy();
            }

            $('#tableExport2').DataTable({
                retrieve: true,
                dom: 'lBrftip',
                buttons: ['copy', 'excel', 'csv', 'pdf', 'print']
            });
        },
        error: function (err) {
            console.log('Error loading Doctor Logs:', err);
        }
    });
}
</script>
