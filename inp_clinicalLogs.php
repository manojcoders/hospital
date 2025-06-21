<?php
require_once("ajax/header.php");


?>
<style>
    .btn-group,
    .btn-group-vertical {
        position: relative;
        display: -webkit-inline-box;
        display: -ms-inline-flexbox;
        display: inline-flex;
        vertical-align: middle;
        margin-top: 20px;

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
        right: 0;
        top: 15px;
        width: auto;
    }

    *

    /* input[type='time']::-webkit-calendar-picker-indicator { 
    background-position: right;
    background-size: auto;
    cursor: pointer;
    position: absolute;
    bottom: 0;
    left: 0;
    right: 10px;
    top: 10px;
    width: auto;
} */
    .pluse {
        cursor: pointer;
        /* border-radius: 10px 10px 10px 10px;    */
    }

    .add_row {
        cursor: pointer;
        /* border-radius: 10px 10px 10px 10px; */
    }

    .nav-tabs {
        border: 0px solid;
    }

    .weekDays-selector input {
        display: none !important;
    }

    .weekDays-selector input[type=checkbox]+label {
        display: inline-block;
        border-radius: 6px;
        background: #dddddd;
        height: 40px;
        width: 35px;
        margin-right: 3px;
        line-height: 40px;
        text-align: center;
        cursor: pointer;
    }

    .weekDays-selector input[type=checkbox]:checked+label {
        background: #2AD705;
        color: #ffffff;
    }

    .disabled-button {
        background-color: red;
        color: red;
        cursor: not-allowed;
    }

    .tabs {
        margin-left: 25px;
    }
</style>



<div class="main-content">
    <section class="section">
        <ul class="breadcrumb breadcrumb-style ">
            <li class="breadcrumb-item">
                <h4 class="page-title m-b-0">Clinical Logs</h4>
            </li>
            <li class="breadcrumb-item">
                <a href="dashboard.php">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-home">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                        <polyline points="9 22 9 12 15 12 15 22"></polyline>
                    </svg>
                </a>
            <li class="breadcrumb-item active">IP Doctor Portal</li>
            <li class="breadcrumb-item active">Add/Modify Clinical Logs</li>
        </ul>

        <ul class="breadcrumb breadcrumb-style">
            <li class="breadcrumb-item" style="z-index: 1; position: absolute; left: 91%; top: 0;">
                <div class="form-group">

                </div>
            </li>
        </ul>

        <div class="col-12 col-md-12 col-lg-12">

            <div class="tabs">
                <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <!-- <button class="nav-link active " id="pills-home-tab" data-bs-toggle="pill" data-bs-target="#pills-home" type="button" role="tab" aria-controls="pills-home" aria-selected="true">Daily</button> -->
                        <input class="nav-link active " id="pills-home-tab" data-bs-toggle="pill" data-bs-target="#pills-home" name="Daily" type="button" role="tab" aria-controls="pills-home" aria-selected="true" value="Staff Logs">
                    </li>
                    <li class="nav-item" role="presentation">
                        <input class="nav-link" id="pills-profile-tab" data-bs-toggle="pill" data-bs-target="#pills-profile" name="Range" type="button" role="tab" aria-controls="pills-profile" aria-selected="false" value="Doctor Logs">
                        <!-- <button class="nav-link" id="pills-profile-tab" data-bs-toggle="pill" data-bs-target="#pills-profile" type="button" role="tab" aria-controls="pills-profile" aria-selected="false">Range</button> -->
                    </li>
                </ul>
            </div>
            <div class="tab-content" id="pills-tabContent">
                <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab" tabindex="0">
                    <div class="card">
                        <div class="card-header">
                            <h4>Staff Logs</h4>
                        </div>
                        <div class="tab-pane active" id="Daily">
                            <ul style="margin-right: 30px;">
                                <form id="staffForm">
                                    <input type="hidden" name="staff_id" id="staff_id" />
                                    <div class="row">
                                        <?php if (
                                            $SessionUserId == "1" &&
                                            $SessionRoleId == "1"
                                        ) { ?>
                                            <div class="form-group col-lg-3 col-sm-12">
                                                <label for="Organization" class="Organization"> Organization <span
                                                        class="text-danger">*</span></label>
                                                <select class="form-control form-select" name="organizations" id="staff_organizations"
                                                    onchange="getPatientIds()">
                                                    <option value="">Select Organization</option>
                                                    <?php
                                                    ($GetOrganization = mysqli_query(
                                                        $conn,
                                                        "SELECT org_id, organization_name FROM organization WHERE status='1' ORDER BY org_id ASC"
                                                    )) or die(mysqli_error($conn));
                                                    while (
                                                        $ResOrganization = mysqli_fetch_object(
                                                            $GetOrganization
                                                        )
                                                    ) { ?>
                                                        <option value="<?= $ResOrganization->org_id ?>">
                                                            <?= $ResOrganization->organization_name ?></option>
                                                    <?php }
                                                    ?>
                                                </select>
                                            </div>
                                        <?php } else { ?>
                                            <input type="hidden" name="organizations" id="staff_organizations" value="<?= $SessionOrgId ?>" />
                                        <?php } ?>
                                        <div class="row">
                                            <div class="form-group col-lg-3 col-sm-12">
                                                <label for="patientId">Patient ID <span class="text-danger">*</span></label>
                                                <select class="form-control form-select" name="patientId" id="patientId" style="width: 100%;" onchange="getAppointmentId()">
                                                    <option value="">Select Patient ID</option>
                                                    <?php
                                                    $GetPatientId = mysqli_query($conn, "
                                                    SELECT DISTINCT patient_id 
                                                    FROM inp_patient_registration 
                                                    WHERE status1 = '1' 
                                                    ORDER BY patient_id ASC
                                                ") or die(mysqli_error($conn));
                                                    while ($ResPatientId = mysqli_fetch_object($GetPatientId)) {

                                                    ?>
                                                        <option value="<?= $ResPatientId->patient_id ?>"><?= $ResPatientId->patient_id ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>

                                            <div class="form-group col-lg-4 col-sm-12">
                                                <label for="applicationId">Application ID <span class="text-danger">*</span></label>
                                                <div class="input-group">
                                                    <input type="text" class="form-control" name="applicationId" id="applicationId" placeholder="Enter Application ID">
                                                    <button type="button" class="btn btn-outline-secondary" onclick="enableAppIdEdit()" id="editAppIdBtn"><i class="fa fa-edit"></i>
                                                    </button>
                                                    <button type="button" class="btn btn-primary" onclick="checkApplicationId()"><i class="bi bi-check2-circle"></i></button>

                                                </div>
                                            </div>
                                            <!-- <div class="form-group col-lg-3 col-sm-12">
                                            <label for="staff_patient_id">Patient ID <span class="text-danger">*</span></label>
                                            <select name="patientId" id="patientId" class="form-select" onchange="getAppointmentId()">
                                                <option value="">Select Patient ID</option>
                                            </select>
                                        </div>
                                        <div class="form-group col-lg-3 col-sm-12">
                                            <label for="staff_application_id">Application ID <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="applicationId" name="applicationId" readOnly>
                                            <select name="applicationId" id="applicationId" class="form-select">Select Application ID</select>
                                        </div> -->
                                        </div>
                                        <div class="form-group col-lg-6 col-sm-12">
                                            <label for="staff_bed_number">Bed Number <span class="text-danger">*</span></label>
                                            <!-- <input type="text" class="form-control" id="staff_bed_id" name="bed_id" required> -->
                                            <select name="bedNumber" id="bedNumber" class="form-control" readOnly>
                                                <option value=""></option>
                                            </select>
                                        </div>
                                        <div class="form-group col-lg-3 col-sm-12">
                                            <label for="staff_shift">Shift <span class="text-danger">*</span></label>
                                            <select class="form-select" id="staff_shift" name="shift" required>
                                                <option value="">Select Shift</option>
                                                <option>Morning</option>
                                                <option>Afternoon</option>
                                                <option>Night</option>
                                            </select>
                                        </div>
                                        <div class="form-group col-lg-3 col-sm-12">
                                            <label for="staff_role">Staff Role <span class="text-danger">*</span></label>
                                            <select class="form-select" id="staff_role" name="staff_role">
                                                <option value="">Select Role</option>
                                            </select>
                                        </div>
                                        <div class="form-group col-lg-3 col-sm-12">
                                            <label for="staff_name">Staff Name <span class="text-danger">*</span></label>
                                            <!-- <input type="text" class="form-control" id="staff_name" name="staff_name" required> -->
                                            <select class="form-select" id="staff_name" name="staff_name">
                                                <option value="">Select Name</option>
                                            </select>
                                        </div>
                                        <div class="form-group col-lg-3 col-sm-12">
                                            <label for="staff_visit_datetime">Visit Date &amp; Time <span class="text-danger">*</span></label>
                                            <input type="datetime-local" class="form-control" id="staff_visit_datetime" name="visit_datetime" required>
                                        </div>
                                        <div class="form-group col-lg-12 col-sm-12">
                                            <label for="staff_notes">Notes</label>
                                            <textarea class="form-control" id="staff_notes" name="notes" rows="3"></textarea>
                                        </div>
                                    </div>
                                    <div class="card-footer text-center">
                                        <!-- <button type="reset" class="btn btn-secondary me-2">Reset</button> -->
                                        <button type="submit" class="btn btn-primary">Submit</button>
                                    </div>
                                </form>
                            </ul>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-header">
                            <h4>Staff Logs List</h4>
                        </div>

                        <div class="card-body" id="showStaffLogData">
                            <div class="col-12 col-md-12 table-responsive">

                            </div>
                        </div>
                    </div>
                </div>
                <!-- Range -->
                <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab" tabindex="0">
                    <div class="card">
                        <div class="card-header">
                            <h4>Doctor Logs</h4>
                        </div>
                        <div class="tab-pane" id="Range">
                            <ul style="margin-right: 30px;">
                                <form id="doctorForm">
                                    <input type="hidden" name="doctor_log_id" id="doctor_log_id" />
                                    <div class="row">
                                        <?php if (
                                            $SessionUserId == "1" &&
                                            $SessionRoleId == "1"
                                        ) { ?>
                                            <div class="form-group col-lg-3 col-sm-12">
                                                <label for="Organization" class="Organization"> Organization <span
                                                        class="text-danger">*</span></label>
                                                <select class="form-control form-select" name="organizations" id="doctor_organizations"
                                                    onchange="getDoctorPatientIds()">
                                                    <option value="">Select Organization</option>
                                                    <?php
                                                    ($GetOrganization = mysqli_query(
                                                        $conn,
                                                        "SELECT org_id, organization_name FROM organization WHERE status='1' ORDER BY org_id ASC"
                                                    )) or die(mysqli_error($conn));
                                                    while (
                                                        $ResOrganization = mysqli_fetch_object(
                                                            $GetOrganization
                                                        )
                                                    ) { ?>
                                                        <option value="<?= $ResOrganization->org_id ?>">
                                                            <?= $ResOrganization->organization_name ?></option>
                                                    <?php }
                                                    ?>
                                                </select>
                                            </div>
                                        <?php } else { ?>
                                            <input type="hidden" name="organizations" id="doctor_organizations" value="<?= $SessionOrgId ?>" />
                                        <?php } ?>
                                        <div class="row">
                                            <div class="form-group col-lg-3 col-sm-12">
                                                <label for="doc_patient_id">Patient ID <span class="text-danger">*</span></label>
                                                <select class="form-control form-select" name="doc_patient_id" id="doc_patient_id" style="width: 100%;" onchange="getDoctorPatientDetails()">
                                                    <option value="">Select Patient ID</option>
                                                    <?php
                                                    $GetPatientId = mysqli_query($conn, "
                                                    SELECT DISTINCT patient_id 
                                                    FROM inp_patient_registration 
                                                    WHERE status1 = '1' 
                                                    ORDER BY patient_id ASC
                                                ") or die(mysqli_error($conn));
                                                    while ($ResPatientId = mysqli_fetch_object($GetPatientId)) {

                                                    ?>
                                                        <option value="<?= $ResPatientId->patient_id ?>"><?= $ResPatientId->patient_id ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>

                                            <div class="form-group col-lg-4 col-sm-12">
                                                <label for="doc_application_id">Application ID <span class="text-danger">*</span></label>
                                                <div class="input-group">
                                                    <input type="text" class="form-control" name="application_id" id="doc_application_id" placeholder="Enter Application ID">
                                                    <button type="button" class="btn btn-outline-secondary" onclick="enableAppIdEditdoc()" id="editAppIdBtndoc"><i class="fa fa-edit"></i>
                                                    </button>
                                                    <button type="button" class="btn btn-primary" onclick="checkApplicationIddoc()"><i class="bi bi-check2-circle"></i></button>

                                                </div>
                                            </div>
                                        </div>
                                        <!-- <div class="form-group col-lg-3 col-sm-12">
                                            <label for="doc_patient_id">Patient ID <span class="text-danger">*</span></label>
                                            <select name="doc_patient_id" id="doc_patient_id" class="form-select" onchange="getDoctorPatientDetails()">
                                                <option value="">Select Patient ID</option>
                                            </select>
                                        </div>
                                        <div class="form-group col-lg-3 col-sm-12">
                                            <label for="doc_application_id">Application ID <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="doc_application_id" name="application_id" readonly>
                                        </div> -->
                                        <div class="form-group col-lg-6 col-sm-12">
                                            <label for="doc_bed_id">Bed Number <span class="text-danger">*</span></label>
                                            <!-- <input type="text" class="form-control" id="doc_bed_id" name="bed_id" readonly> -->
                                            <select name="doc_bed_id" id="doc_bed_id" class="form-control" readOnly>
                                                <option value=""></option>
                                            </select>
                                        </div>
                                        <div class="form-group col-lg-3 col-sm-12">
                                            <label for="dept_id">Department <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <select class="form-control form-select" id="dept_id" name="dept_id" style="width: 100%;" required>
                                                    <option value="">Select Department</option>
                                                    <!-- Populated via AJAX -->
                                                </select>
                                            </div>
                                        </div>

                                        <!-- Doctor Name Dropdown -->
                                        <div class="form-group col-lg-3 col-sm-12">
                                            <label for="doctor_name">Doctor Name <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <select class="form-control form-select" id="doctor_name" name="doctor_name" style="width: 100%;" required>
                                                    <option value="">Select Doctor</option>
                                                    <!-- Populated via AJAX -->
                                                </select>
                                            </div>
                                        </div>
                                        <input type="hidden" name="fee" id="fee" value="">
                                        <div class="form-group col-lg-3 col-sm-12">
                                            <label for="doc_visit_datetime">Visit Date &amp; Time <span class="text-danger">*</span></label>
                                            <input type="datetime-local" class="form-control" id="doc_visit_datetime" name="visit_datetime" required>
                                        </div>
                                        <div class="form-group col-lg-12 col-sm-12">
                                            <label for="doc_notes">Notes</label>
                                            <textarea class="form-control" id="doc_notes" name="notes" rows="3"></textarea>
                                        </div>
                                    </div>
                                    <div class="card-footer text-center">
                                        <button type="submit" class="btn btn-primary">Submit</button>
                                    </div>
                                </form>
                            </ul>
                        </div>
                    </div>

                    <div class="card mt-4">
                        <div class="card-header">
                            <h4>Doctor Logs List</h4>
                        </div>
                        <div class="card-body" id="showDoctorLogData">
                            <div class="col-12 col-md-12 table-responsive">

                            </div>
                        </div>
                    </div>
                </div>



            </div>
            <!-- </div>   -->
            <form action="" method="POST" id="deleteFormId">
                <input type="hidden" name="deleteID" id="deleteID" value="" />
            </form>
            <form action="" method="POST" id="deleteFormId1">
                <input type="hidden" name="deleteID1" id="deleteID1" value="" />
            </form>
    </section>
</div>

<?php require_once("ajax/footer.php") ?>
<script src="https://cdn.jsdelivr.net/gh/bbbootstrap/libraries@main/choices.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var selectors = document.querySelectorAll('.choices-search');
        selectors.forEach(function(el) {
            new Choices(el, {
                searchEnabled: true,
                removeItemButton: el.multiple
            });
        });
    });
</script>
<script>
    $(document).ready(function() {
        $('.form-select').select2();
        // getPatientIds();
        getStaffRole();
        GetStaffLogs();
        getDoctorPatientIds();
        GetDoctorLogs();
        loadDepartments();

        $('#dept_id').change(function() {

            var deptId = $(this).val();

            if (deptId) {
                loadDoctorsByDepartment(deptId);
            } else {
                $('#doctor_name').html('<option value="">Select Doctor</option>');
            }
        });
    })


    function getPatientIds() {
        var orgId = $("#staff_organizations").val();
        $.ajax({
            url: 'ajax/inPatientClinicalLogs/getInPatientIds.php',
            method: 'POST',
            data: {
                orgId: orgId,
            },
            success: function(response) {
                $('#patientId').html('<option value="">Select Patient ID</option>');

                if (response) {
                    var patientIds = JSON.parse(response);
                    patientIds.forEach(function(id) {
                        $('#patientId').append('<option value="' + id.patientId + '">' +
                            id.patientId + '</option>');
                    });
                } else {
                    $('#patientId').append('<option value="">No patient IDs available</option>');
                }
            },
            error: function(error) {
                console.log(error);
            }
        });
    }



    function enableAppIdEdit() {
        $('#applicationId').prop('readonly', false).focus();
    }

    function checkApplicationId() {
        const appId = $('#applicationId').val().trim();
        if (appId === "") {
            alert("Please enter Application ID");
            return;
        }
        $.ajax({
            url: 'ajax/inpvitalsinfo/get_patient_id.php',
            type: 'GET',
            data: {
                appointment_id: appId
            },
            success: function(response) {
                console.log("Response:", response);
                if (response.status === 'success') {
                    $('#patientId').val(response.patient_id).trigger('change');
                    $('#applicationId').prop('readonly', true);
                    $('#editAppIdBtn').show();
                    $('#patientId').prop('disabled', false);

                } else {
                    $('#patientId').val('').trigger('change.select2');
                    alert("No matching patient found for this Application ID.");
                }
            },
            error: function() {
                alert("Error while fetching patient data.");
            }
        });
    }

    function enableAppIdEditdoc() {
        $('#doc_application_id').prop('readonly', false).focus();
    }

    function checkApplicationIddoc() {
        const appId = $('#doc_application_id').val().trim();
        if (appId === "") {
            alert("Please enter Application ID");
            return;
        }
        $.ajax({
            url: 'ajax/inpvitalsinfo/get_patient_id.php',
            type: 'GET',
            data: {
                appointment_id: appId
            },
            success: function(response) {
                console.log("Response:", response);
                if (response.status === 'success') {
                    $('#doc_patient_id').val(response.patient_id).trigger('change');
                    $('#doc_application_id').prop('readonly', true);
                    $('#editAppIdBtndoc').show();
                    $('#doc_patient_id').prop('disabled', false);

                } else {
                    $('#doc_patient_id').val('').trigger('change.select2');
                    alert("No matching patient found for this Application ID.");
                }
            },
            error: function() {
                alert("Error while fetching patient data.");
            }
        });
    }

    function getStaffRole() {
        var orgId = $("#staff_organizations").val();

        $.ajax({
            url: 'ajax/inPatientClinicalLogs/getStaffRole.php',
            method: 'POST',
            data: {
                orgId: orgId,
            },
            success: function(response) {
                $('#staff_role').html('<option value="">Select Staff Role</option>');

                if (response) {
                    var staffRole = JSON.parse(response);
                    staffRole.forEach(function(role) {
                        $('#staff_role').append('<option value="' + role.staffRoleId + '">' +
                            role.staffRoleName + '</option>');
                    });
                } else {
                    $('#staff_role').append('<option value="">No Staff Roles Available</option>');
                }
            },
            error: function(error) {
                console.log(error);
            }
        });
    }

    $('#staff_role').on('change', function() {
        getStaffName();
    });

    function getStaffName() {
        var orgId = $("#staff_organizations").val();
        var staffRole = $("#staff_role").val();

        console.log("OrgID:", orgId);
        console.log("StaffRole:", staffRole);

        $.ajax({
            url: 'ajax/inPatientClinicalLogs/getStaffName.php',
            method: 'POST',
            data: {
                orgId: orgId,
                staffRole: staffRole,
            },
            success: function(response) {
                console.log("Response:", response);
                $('#staff_name').html('<option value="">Select Staff Name</option>');

                if (response) {
                    var staffName = JSON.parse(response);
                    staffName.forEach(function(name) {
                        $('#staff_name').append('<option value="' + name.staffId + '">' +
                            name.staffName + '</option>');
                    });
                } else {
                    $('#staff_name').append('<option value="">No Staff Names Available</option>');
                }
            },
            error: function(error) {
                console.log("AJAX Error:", error);
            }
        });
    }

    function getAppointmentId() {
        var orgId = $("#staff_organizations").val();
        var patId = $("#patientId").val();
        $.ajax({
            url: 'ajax/inPatientClinicalLogs/getInPatientIds.php',
            method: 'POST',
            data: {
                patId: patId,
                orgId: orgId,
            },
            success: function(response) {
                console.log(response);
                var applicationId = JSON.parse(response);
                console.log(applicationId);

                if (applicationId.length > 0 && applicationId[0].appId) {
                    $('#applicationId').val(applicationId[0].appId);
                    $('#applicationId').prop('readonly', true);
                    // $('#staff_bed_number').val(applicationId[0].bedId);
                    // $("#bedNumber").html('<option>123456</option');
                    $('#bedNumber').append(
                        $('<option>', {
                            value: applicationId[0].bedId,
                            text: applicationId[0].bedLabel,
                            selected: true
                        }),
                    )
                } else {
                    $('#applicationId').val('No ID found');
                }
            },
            error: function(error) {
                console.log(error);
            }
        });
    }

    $("#staffForm").submit(function(event) {
        event.preventDefault();

        var org_id = $("#staff_organizations").val().trim();
        var patient_id = $("#patientId").val().trim();
        var shift = $("#staff_shift").val().trim();
        var staff_role = $("#staff_role").val().trim();
        var staff_name = $("#staff_name").val().trim();
        var visit_datetime = $("#staff_visit_datetime").val().trim();
        var notes = $("#staff_notes").val().trim();

        if (!org_id) {
            swal('', 'Please select Organization!', 'warning');
            return;
        }
        if (!patient_id) {
            swal('', 'Please select Patient ID!', 'warning');
            return;
        }
        if (!shift) {
            swal('', 'Please select Shift!', 'warning');
            return;
        }
        if (!staff_role) {
            swal('', 'Please select Staff Role!', 'warning');
            return;
        }
        if (!staff_name) {
            swal('', 'Please select Staff Name!', 'warning');
            return;
        }
        if (!visit_datetime) {
            swal('', 'Please select Visit Date & Time!', 'warning');
            return;
        }

        var formData = new FormData(this);

        $.ajax({
            url: 'ajax/inPatientClinicalLogs/saveStaffLog.php',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(data) {
                if (data.status == 1) {
                    swal('', 'Staff Log Added Successfully', 'success');
                    $('.form-select').val('').trigger('change');
                    $('#staffForm')[0].reset();
                    $('#bedNumber').html('<option value=""></option>');
                    GetStaffLogs();
                } else if (data.status == 2) {
                    swal('', 'Staff Log Updated Successfully', 'success').then(() => {
                        $('.form-select').val('').trigger('change');
                        $('#staffForm')[0].reset();

                        $('#bedNumber').html('<option value=""></option>');
                        GetStaffLogs();
                    });
                } else if (data.status == 0) {
                    swal('', 'All fields are required!', 'warning');
                } else if (data.status === "ORG_MISSING") {
                    swal('', 'Please select Organization!', 'warning');
                } else if (data.status === "DUPLICATE") {
                    swal('', 'Duplicate entry found. Please edit existing record.', 'warning');
                    $('#staffForm')[0].reset();
                } else {
                    swal('', 'An error occurred. Please try again.', 'error');
                }
            },
            error: function(xhr, status, error) {
                console.log("AJAX error:", error);
                console.log("Status:", status);
                console.log("XHR Response:", xhr.responseText);
            }
        });
    });

    function GetStaffLogs() {
        var org_id = '<?= $SessionOrgId ?>';

        $.ajax({
            url: 'ajax/inPatientClinicalLogs/getStaffLogs.php',
            type: 'GET',
            success: function(data) {
                if (data) {
                    $("#showStaffLogData").html(data);


                    var buttons_array = [0, 1, 2, 3, 4, 5, 6];
                    if (org_id !== "0") {
                        buttons_array = [0, 1, 2, 3, 4, 5];
                    }

                    $("#staffLogsTable").dataTable({
                        retrieve: true,
                        dom: 'lBrftip',
                        buttons: [{
                                extend: 'copy',
                                exportOptions: {
                                    columns: buttons_array
                                }
                            },
                            {
                                extend: 'excel',
                                exportOptions: {
                                    columns: buttons_array
                                }
                            },
                            {
                                extend: 'csv',
                                exportOptions: {
                                    columns: buttons_array
                                }
                            },
                            {
                                extend: 'pdf',
                                exportOptions: {
                                    columns: buttons_array
                                }
                            },
                            {
                                extend: 'print',
                                exportOptions: {
                                    columns: buttons_array
                                }
                            }
                        ],
                    });
                }
            },
            error: function(err) {
                console.log("GetStaffLogs AJAX Error:", err);
            }
        });
    }

    function editStaffLog(id, org_id, patient_id, app_id, bed_label, shift, role, staff_id, visit_time, notes) {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });

        $('#staffForm')[0].reset();
        $('#staff_id').val(id);

        $('#staff_organizations').val(org_id).trigger('change');
        setTimeout(() => {
            $('#patientId').val(patient_id).trigger('change');
            $('#applicationId').val(app_id);
            $('#bedNumber').html(`<option selected>${bed_label}</option>`);
            $('#staff_shift').val(shift).trigger('change');
            $('#staff_role').val(role).trigger('change');
            setTimeout(() => {
                $('#staff_name').val(staff_id).trigger('change');
            }, 300);
            $('#staff_visit_datetime').val(visit_time);
            $('#staff_notes').val(notes);
        }, 300);
    }

    function deleteStaffLog(id) {
        swal({
            title: "Are you sure?",
            text: "Do you want to delete this Staff Log?",
            icon: "warning",
            buttons: true,
            dangerMode: true,
        }).then((willDelete) => {
            if (willDelete) {
                $.ajax({
                    url: 'ajax/inPatientClinicalLogs/deleteStaffLog.php',
                    type: 'POST',
                    data: {
                        staff_log_id: id
                    },
                    success: function(data) {
                        if (data == 1) {
                            swal('', 'Deleted Successfully', 'success').then(() => {
                                $('#staffForm')[0].reset();
                                GetStaffLogs();
                            });
                        } else {
                            swal('', 'Error occurred. Please try again.', 'error');
                        }
                    },
                    error: function(err) {
                        console.log(err);
                    }
                });
            }
        });
    }


    function getDoctorPatientIds() {
        var orgId = $("#doctor_organizations").val();
        $.ajax({
            url: 'ajax/inPatientClinicalLogs/getdocIds.php',
            method: 'POST',
            data: {
                orgId: orgId
            },
            success: function(response) {
                $('#doc_patient_id').html('<option value="">Select Patient ID</option>');
                if (response) {
                    var patientIds = JSON.parse(response);
                    patientIds.forEach(function(id) {
                        $('#doc_patient_id').append('<option value="' + id.patientId + '">' + id.patientId + '</option>');
                    });
                } else {
                    $('#doc_patient_id').append('<option value="">No patient IDs available</option>');
                }
            },
            error: function(err) {
                console.log("Error loading doctor patient IDs:", err);
            }
        });
    }

    function getDoctorPatientDetails() {
        var orgId = $("#doctor_organizations").val();
        var patId = $("#doc_patient_id").val();
        $.ajax({
            url: 'ajax/inPatientClinicalLogs/getdocIds.php',
            method: 'POST',
            data: {
                orgId: orgId,
                patId: patId
            },
            success: function(response) {
                console.log(response);
                var result = JSON.parse(response);
                if (result.length > 0) {
                    $('#doc_application_id').val(result[0].appId);
                    $('#doc_application_id').prop('readonly', true);
                    // $('#doc_bed_id').val(result[0].bedLabel);
                    $('#doc_bed_id').append(
                        $('<option>', {
                            value: result[0].bedId,
                            text: result[0].bedLabel,
                            selected: true
                        }),
                    )

                } else {
                    $('#doc_application_id').val('');
                    $('#doc_bed_id').val('');

                }
            },
            error: function(err) {
                console.log("Error:", err);
            }
        });
    }

    $("#doctorForm").submit(function(event) {
        event.preventDefault();

        var org_id = $("#doctor_organizations").val().trim();
        var patient_id = $("#doc_patient_id").val().trim();
        var deb_id = $("#doc_bed_id").val().trim();
        var visit_datetime = $("#doc_visit_datetime").val().trim();
        var dept_id = $("#dept_id").val().trim();
        var doctor_name = $("#doctor_name").val().trim();
        var fee = $("#fee").val().trim();
        var app_id = $("#doc_application_id").val().trim();


        if (!org_id) {
            swal('', 'Please select Organization!', 'warning');
            return;
        }
        if (!patient_id) {
            swal('', 'Please select Patient ID!', 'warning');
            return;
        }
        if (!visit_datetime) {
            swal('', 'Please select Visit Date & Time!', 'warning');
            return;
        }

        var formData = new FormData(this);

        $.ajax({
            url: 'ajax/inPatientClinicalLogs/saveDoctorLog.php',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(data) {
                console.log(data);
                if (data.status == 1) {
                    swal('', 'Doctor Log Added Successfully', 'success');
                    $('.form-select').val('').trigger('change');
                    $('#doctorForm')[0].reset();
                    $('#doc_bed_id').empty().append('<option value="">Select Bed</option>');

                    GetDoctorLogs();
                } else if (data.status == 2) {
                    swal('', 'Doctor Log Updated Successfully', 'success');
                    $('.form-select').val('').trigger('change');
                    $('#doctorForm')[0].reset();
                    $('#doc_bed_id').empty().append('<option value="">Select Bed</option>');

                    GetDoctorLogs();
                } else if (data.status === "DUPLICATE") {
                    swal('', 'Duplicate entry found. Please edit existing record.', 'warning');
                } else {
                    swal('', 'An error occurred. Please try again.', 'error');
                }
            },
            error: function(xhr, status, error) {
                console.log("AJAX Error:", error);
            }
        });
    });

    function GetDoctorLogs() {
        var org_id = '<?= $SessionOrgId ?>';

        $.ajax({
            url: 'ajax/inPatientClinicalLogs/getDoctorLogs.php',
            type: 'GET',
            success: function(data) {
                if (data) {
                    $("#showDoctorLogData").html(data);

                    var buttons_array = [0, 1, 2, 3, 4, 5];
                    if (org_id !== "0") {
                        buttons_array = [0, 1, 2, 3, 4];
                    }

                    $("#doctorLogTable").dataTable({
                        retrieve: true,
                        dom: 'lBrftip',
                        buttons: [{
                                extend: 'copy',
                                exportOptions: {
                                    columns: buttons_array
                                }
                            },
                            {
                                extend: 'excel',
                                exportOptions: {
                                    columns: buttons_array
                                }
                            },
                            {
                                extend: 'csv',
                                exportOptions: {
                                    columns: buttons_array
                                }
                            },
                            {
                                extend: 'pdf',
                                exportOptions: {
                                    columns: buttons_array
                                }
                            },
                            {
                                extend: 'print',
                                exportOptions: {
                                    columns: buttons_array
                                }
                            }
                        ],
                    });
                }
            },
            error: function(err) {
                console.log("GetDoctorLogs AJAX Error:", err);
            }
        });
    }

    function editDoctorLog(id, org_id, patient_id, app_id, bed_id, dept_id, doc_id, visit_date, notes) {

        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });


        $('#doctorForm')[0].reset();
        $('#doctor_log_id').val(id);


        $('#doctor_organizations').val(org_id).trigger('change');

        setTimeout(() => {
            $('#doc_patient_id').val(patient_id).trigger('change');
            $('#doc_application_id').val(app_id);
            $('#doc_bed_id').val(bed_id);
        }, 300);



        setTimeout(() => {
            $('#dept_id').val(dept_id).trigger('change');


            setTimeout(() => {
                $('#doctor_name').val(doc_id).trigger('change');
                $('#doc_visit_datetime').val(visit_date);
                $('#doc_notes').val(notes);
            }, 500);
        }, 800);
    }



    function deleteDoctorLog(id) {
        swal({
            title: "Are you sure?",
            text: "Do you want to delete this Doctor Log?",
            icon: "warning",
            buttons: true,
            dangerMode: true,
        }).then((willDelete) => {
            if (willDelete) {
                $.ajax({
                    url: 'ajax/inPatientClinicalLogs/deleteDoctorLog.php',
                    type: 'POST',
                    data: {
                        doctor_log_id: id
                    },
                    success: function(data) {
                        if (data == 1) {
                            swal('', 'Deleted Successfully', 'success').then(() => {
                                $('#doctorForm')[0].reset();
                                GetDoctorLogs();
                            });
                        } else {
                            swal('', 'Error occurred. Please try again.', 'error');
                        }
                    },
                    error: function(err) {
                        console.log(err);
                    }
                });
            }
        });
    }



    function loadDepartments() {
        $.ajax({
            url: 'ajax/inPatientClinicalLogs/get_dept.php',
            type: 'POST',
            success: function(response) {
                $('#dept_id').html(response);


                const deptId = $('#dept_id').val();
                if (deptId) {
                    loadDoctorsByDepartment(deptId);
                }
            },
            error: function() {
                $('#dept_id').html('<option value="">Select Department</option>');
            }
        });
    }


    function loadDoctorsByDepartment(deptId) {

        $.ajax({
            url: 'ajax/inPatientClinicalLogs/getDoctorName.php',
            method: 'POST',
            data: {
                department_id: deptId
            },
            success: function(response) {
                $('#doctor_name').html(response);
            },
            error: function(err) {
                console.log("Error loading doctors:", err);
            }
        });

    }
    $(document).on('change', '#doctor_name', function() {
        const selectedOption = $(this).find('option:selected');
        const doctorFee = selectedOption.data('fee') || '';
        console.log("Selected Doctor Fee: ", doctorFee);
        $('#fee').val(doctorFee);
    });
</script>