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
   
/* Add to your CSS */
    .dataTables_wrapper .dt-buttons {
        margin-right: 20px;
    }

</style>

<div class="main-content">
    <section class="section">
        <ul class="breadcrumb breadcrumb-style ">
            <li class="breadcrumb-item">
                <h4 class="page-title m-b-0">Shift And Staff Details</h4>
            </li>
            <li class="breadcrumb-item">
                <a href="dashboard.php">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-home">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                        <polyline points="9 22 9 12 15 12 15 22"></polyline>
                    </svg>
                </a>
            <li class="breadcrumb-item active">Staff Menu</li>
            <li class="breadcrumb-item active">Add/Modify Staff Time Slots</li>
        </ul>

        <ul class="breadcrumb breadcrumb-style">
            <li class="breadcrumb-item" style="z-index: 1; position: absolute; left: 91%; top: 0;">
                <div class="form-group"></div>
            </li>
        </ul>

        <div class="col-12 col-md-12 col-lg-12">

            <div class="tabs">
                <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="pills-home-tab" data-bs-toggle="pill" data-bs-target="#pills-home"
                            type="button" role="tab" aria-controls="pills-home" aria-selected="true">Staff</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="pills-profile-tab" data-bs-toggle="pill" data-bs-target="#pills-profile"
                            type="button" role="tab" aria-controls="pills-profile" aria-selected="false">Shift</button>
                    </li>
                </ul>
            </div>

            <div class="tab-content" id="pills-tabContent">
                <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab" tabindex="0">
                    <div class="card">
                        <div class="card-header">
                            <h4>Staff Details</h4>
                        </div>
                        <div class="tab-pane active" id="Daily">
                            <ul style="margin-right: 30px;">
                                <form method="POST" id="StaffFormId" action="" enctype="multipart/form-data" class="">
                                    <div class="card-body">
                                        <input type="hidden" name="staff_id" id="staff_id" value="">
                                        <input type="hidden" name="multi_id" id="multi_id" value="">
                                        <div class="row">
                                            <?php
                                            $SessionUserId = $_SESSION['security_id'];
                                            $SessionRoleId = $_SESSION['role_id'];
                                            $SessionOrgId = $_SESSION['org_id'];

                                            if ($SessionUserId == "1" && $SessionRoleId == "1") {
                                            ?>
                                                <div class="form-group col-lg-4 col-sm-12">
                                                    <label for="organizations" class="Organization">Organization <span class="text-danger">*</span></label>
                                                    <div class="input-group">
                                                        <span class="input-group-text">
                                                            <i class="bi bi-buildings-fill"></i>
                                                        </span>
                                                        <select class="form-control form-select" name="organizations"
                                                            id="organizations">
                                                            <option value="">Select Organization</option>
                                                            <?php
                                                            $GetOrganization = mysqli_query($conn, "SELECT org_id, organization_name FROM organization WHERE status='1' ORDER BY org_id ASC") or die(mysqli_error($conn));
                                                            while ($ResOrganization = mysqli_fetch_object($GetOrganization)) {
                                                            ?>
                                                                <option value="<?= $ResOrganization->org_id ?>">
                                                                    <?= $ResOrganization->organization_name ?></option>
                                                            <?php
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>

                                            <?php
                                            } else {
                                            ?>
                                                <input type="hidden" name="organizations" id="organizations" value="<?= $SessionOrgId ?>" />
                                            <?php
                                            }
                                            ?>
                                        </div>

                                        <div class="row">

                                            <div class="form-group col-lg-4 col-sm-12">
                                                <label>Full Name <span id="name" class="text-danger">*</span></label>
                                                <div class="input-group">
                                                    <span class="input-group-text">
                                                        <i class="fas fa-user"></i>
                                                    </span>
                                                    <input type="text" class="form-control" name="service_name" id="service_name" value="">
                                                </div>
                                            </div>

                                            <div class="form-group col-lg-4 col-sm-12">
                                                <label for="patient_gender">Gender <span
                                                        class="text-danger">*</span></label>
                                                <div class="selectgroup w-100 d-flex">
                                                    <label>
                                                        <input type="radio" name="gender" id="male" value="Male"
                                                            class="selectgroup-input-radio" required />
                                                        <span
                                                            class="selectgroup-button d-flex align-items-center justify-content-center py-1">
                                                            <b> <i class="bi bi-gender-male"></i>&nbsp;Male</b>
                                                        </span>
                                                    </label>
                                                    <label>
                                                        <input type="radio" name="gender" id="female" value="Female"
                                                            class="selectgroup-input-radio" />
                                                        <span
                                                            class="selectgroup-button d-flex align-items-center justify-content-center py-1">
                                                            <b><i class="bi bi-gender-female"></i>&nbsp;Female</b>
                                                        </span>
                                                    </label>
                                                    <label>
                                                        <input type="radio" name="gender" id="others" value="Others"
                                                            class="selectgroup-input-radio" />
                                                        <span
                                                            class="selectgroup-button d-flex align-items-center justify-content-center py-1">
                                                            <b> <i class="bi bi-gender-ambiguous"></i>&nbsp;Others</b>
                                                        </span>
                                                    </label>
                                                </div>
                                            </div>

                                            <div class="form-group  col-lg-4 col-sm-12 ">
                                                <label for="Percent"> Contact <span class="text-danger">*</span>
                                                </label>
                                                <div class="input-group ">
                                                    <span class="input-group-text">
                                                        <i class="bi bi-telephone-fill"></i>
                                                    </span>
                                                    <input type="text" class="form-control" id="contact" name="contact">
                                                </div>
                                            </div>

                                            <div class="form-group col-lg-4 col-sm-12">
                                                <label>Email <span id="name" class="text-danger">*</span></label>
                                                <div class="input-group">
                                                    <span class="input-group-text">
                                                        <i class="bi bi-envelope-fill"></i>
                                                    </span>
                                                    <input type="text" class="form-control" name="email" id="email" value="">
                                                </div>
                                            </div>

                                            <div class="form-group col-lg-4 col-sm-12">
                                                <label>Role/ Desegnation <span class="text-danger">*</span></label>
                                                <div class="input-group">
                                                    <span class="input-group-text">
                                                        <i class="bi bi-briefcase-fill"></i>
                                                    </span>
                                                    <select class="form-select" id="role_id" name="role_id">
                                                        <option value="">Select Role</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="form-group col-lg-4 col-sm-12">
                                                <label for="department" class="">Department <span
                                                        class="text-danger">*</span></label>
                                                <div class="input-group">
                                                    <span class="input-group-text">
                                                        <i class="bi bi-buildings-fill"></i>
                                                    </span>
                                                    <select class="form-control form-select" name="department" id="department">
                                                        <option value="">Select Department</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="form-group col-lg-4 col-sm-12">
                                                <label>Qualification <span id="name"
                                                        class="text-danger">*</span></label>
                                                <div class="input-group">
                                                    <span class="input-group-text">
                                                        <i class="bi bi-mortarboard-fill"></i>
                                                    </span>
                                                    <input type="text" class="form-control" name="qualification" id="qualification" value="">
                                                </div>
                                            </div>

                                            <div class="form-group col-lg-4 col-sm-12">
                                                <label>Joining Date <span id="name" class="text-danger">*</span></label>
                                                <div class="input-group">
                                                    <span class="input-group-text">
                                                        <i class="bi bi-calendar-event-fill"></i>
                                                    </span>
                                                    <input type="date" class="form-control" name="joining_date" id="joining_date" value="">
                                                </div>
                                            </div>

                                            <div class="form-group col-lg-4 col-sm-12">
                                                <label>Profile Photo <span id="" class="text-danger">*</span></label>
                                                <div class="input-group">
                                                    <span class="input-group-text">
                                                        <i class="fas fa-user"></i>
                                                    </span>
                                                    <input type="file" class="form-control" name="profile_photo" id="profile_photo" value="">
                                                </div>
                                            </div>

                                            <div class="form-group col-lg-4 col-sm-12">
                                                <label>Note <span id="" class="text-danger">*</span></label>
                                                <div class="input-group">
                                                    <textarea class="form-control" id="notes" name="notes" rows="2"></textarea>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="card-footer text-center">
                                            <button type="Submit" class="btn btn-primary" name="saveData" id="saveData" value="">Submit</button>
                                            <button type="button" id="redSaveData" class="red-button btn btn-danger " style="display: none;">Submit</button>
                                        </div>
                                    </div>
                                </form>
                            </ul>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <h4>Staff Details</h4>
                        </div>

                        <div class="card-body" id="showData">
                            <div class="col-12 col-md-12 table-responsive">
                                <table class="table" id="tableExport1" style="width:100%;">
                                    <thead class="text-center">
                                        <tr id="staff">
                                            <th>S.No</th>
                                            <th>Organization</th>
                                            <th>Fullname</th>
                                            <th>Role</th>
                                            <th>Department</th>
                                            <th>Qualification</th>
                                            <th>Joining Date</th>
                                            <th>Note</th>
                                            <th>Action</th>

                                        </tr>
                                    </thead>
                                    <tbody id="staffTableBody">
                                    </tbody>
                                </table>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Range -->
                <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab" tabindex="0">
                    <div class="card">
                        <div class="card-header">
                            <h4>Staff Time Slot</h4>
                        </div>
                        <div class="tab-pane" id="Range">
                            <ul style="margin-right: 30px;">
                                <form method="POST" id="FormId1" action="" enctype="multipart/form-data" class="">
                                    <div class="card-body">
                                        <input type="hidden" name="Timeslot_id1" id="Timeslot_id1" value="">
                                        <div class="row">
                                            <?php
                                            $SessionUserId = $_SESSION['security_id'];
                                            $SessionRoleId = $_SESSION['role_id'];
                                            $SessionOrgId = $_SESSION['org_id'];

                                            if ($SessionUserId == "1" && $SessionRoleId == "1") {
                                            ?>
                                                <div class="form-group col-lg-4 col-sm-12">
                                                    <label for="organizations1" class="Organization">Organization <span class="text-danger">*</span></label>
                                                    <div class="input-group">
                                                        <span class="input-group-text">
                                                            <i class="bi bi-buildings-fill"></i>
                                                        </span>
                                                        <select class="form-control form-select" name="organizations1"
                                                            id="organizations1">
                                                            <option value="">Select Organization</option>
                                                            <?php
                                                            $GetOrganization = mysqli_query($conn, "SELECT org_id, organization_name FROM organization WHERE status='1' ORDER BY org_id ASC") or die(mysqli_error($conn));
                                                            while ($ResOrganization = mysqli_fetch_object($GetOrganization)) {
                                                            ?>
                                                                <option value="<?= $ResOrganization->org_id ?>">
                                                                    <?= $ResOrganization->organization_name ?></option>
                                                            <?php
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>

                                        </div>
                                    <?php
                                            } else {
                                    ?>
                                        <input type="hidden" name="organizations1" id="organizations1" value="<?= $SessionOrgId ?>" />
                                    <?php
                                            }
                                    ?>
                                    </div>

                                    <div class="row mb-2 ">

                                        <div class="form-group col-lg-4 col-sm-12">
                                            <label>Shift Name <span class="text-danger" id="name">*</span></label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="fa fa-clock"></i></span>
                                                <select class="form-select" id="shift_name" name="shift_name">
                                                    <option value="">Select</option>
                                                    <option>General Shift</option>
                                                    <option>Morning Shift</option>
                                                    <option>Afternoon Shift</option>
                                                    <option>Night Shift</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="form-group col-lg-4 col-sm-12">
                                            <label>Shift Type <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="fa fa-clock-rotate-left"></i></span>
                                                <select class="form-select" id="shift_type" name="shift_type">
                                                    <option value="">Select</option>
                                                    <option>Fixed</option>
                                                    <option>Rotational</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="form-group col-lg-4 col-sm-12">
                                            <label for="department1" class="">Department <span
                                                    class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <span class="input-group-text">
                                                    <i class="bi bi-buildings-fill"></i>
                                                </span>
                                                <select class="form-control form-select" name="department1"
                                                    id="department1">
                                                    <option value="">Select Department</option>
                                                </select>
                                            </div>
                                        </div>

                                    </div>

                                    <div class="adding-new-record1 card-body">
                                        <div class="row open-form1 mt-2">
                                            <div class="form-group col-lg-6 col-sm-12 timepicker-max-time"
                                                style="margin-top:-60px;">
                                                <label for="">Start Time<span class="text-danger">*</span></label>
                                                <input type="time" class="form-control available_start_time1"
                                                    name="available_start_time1[]" id="available_start_time1"
                                                    onchange=timeslots1() value="" />
                                            </div>
                                            <div class="form-group col-lg-6 col-sm-12" style="margin-top:-60px;">
                                                <label for=""> End Time <span class="text-danger">*</span> </label>
                                                <input type="time" class="form-control " name="available_ending_time1[]"
                                                    id="available_ending_time1" onchange=timeslots1() value="" />
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group col-lg-5 col-sm-12 p-2">
                                        <input type="hidden" id="weekdays" name="weekdays">
                                        <input type="hidden" id="avaliable_dates" name="avaliable_dates">
                                        <input type="hidden" id="selectedDaysIndex" name="selectedDaysIndex">
                                        <div class="weekDays-selector" onclick="getDays()" id="selectalect">
                                            <input type="checkbox" id="weekday-sun" class="weekday" value='sun' />
                                            <label for="weekday-sun">Sun</label>
                                            <input type="checkbox" id="weekday-mon" class="weekday" value='mon' />
                                            <label for="weekday-mon">Mon</label>
                                            <input type="checkbox" id="weekday-tue" class="weekday" value='tue' />
                                            <label for="weekday-tue">Tue</label>
                                            <input type="checkbox" id="weekday-wed" class="weekday" value='wed' />
                                            <label for="weekday-wed">Wed</label>
                                            <input type="checkbox" id="weekday-thu" class="weekday" value='thu' />
                                            <label for="weekday-thu">Thu</label>
                                            <input type="checkbox" id="weekday-fri" class="weekday" value='fri' />
                                            <label for="weekday-fri">Fri</label>
                                            <input type="checkbox" id="weekday-sat" class="weekday" value='sat' />
                                            <label for="weekday-sat">Sat</label>
                                        </div>
                                    </div>

                                    <div class="card-footer text-center">
                                        <button type="button" class="btn btn-primary" name="saveData1" id="saveData1"
                                            value="">Submit</button>
                                        <!-- <button type="button" id="redSaveData1" class="red-button btn btn-danger "
                                            style="display: none;">Submit</button> -->
                                    </div>
                                </form>
                            </ul>
                        </div>
                    </div>

                    <div class="card">
                    <div class="card-header">
                        <h4>Shift Time Slot</h4>
                    </div>

                    <div class="card-body" id="showData1">
                        <div class="col-12 col-md-12 table-responsive">
                            <table class="table" id="tableExport2" style="width: 100%;">
                                <thead class="text-center">
                                    <tr class="staff">
                                        <th>S.No</th>
                                        <th>Organization</th>
                                        <th>Shift Name</th>
                                        <th>Shift Type</th>
                                        <th>Department</th>
                                        <th>Start Time</th>
                                        <th>End Time</th>
                                        <th>Shift Day</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody id="shiftTableBody"></tbody>
                            </table>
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

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php require_once("ajax/footer.php") ?>

<script>
    $(document).ready(function() {
        loadStaffData();
        loadShiftData();
        let orgId = '';

    if ($('#organizations').length && $('#organizations').val()) {
        orgId = $('#organizations').val();
        loadDepartments(orgId);
        loadRoles(orgId);
    } else if ($('#organizations1').length && $('#organizations1').val()) {
        orgId = $('#organizations1').val();
        loadDept(orgId);
    }

    
    $('#organizations').change(function () {
        const orgId = $(this).val();
        loadDepartments(orgId);
        loadRoles(orgId);
    });

    $('#organizations1').change(function () {
        const orgId = $(this).val();
        loadDept(orgId);
    });

    $('a[data-bs-toggle="pill"], button[data-bs-toggle="pill"]').on('shown.bs.tab', function (e) {
        const target = $(e.target).attr('data-bs-target'); 

        console.log("Switched to tab:", target); 

        if (target === '#pills-profile') {
            const orgId = $('#organizations1').val();
            console.log("Org ID in organizations1:", orgId);
            if (orgId) {
                loadDept(orgId);
            }
        }
    });
});

    function loadStaffData() {
        $.ajax({
            url: 'ajax/inp_StaffandShift_details/GetStaff.php',
            type: 'GET',
            success: function(data) {
                if ($.fn.DataTable.isDataTable('#tableExport1')) {
                    $('#tableExport1').DataTable().destroy();
                }
                $('#staffTableBody').html(data);

                $('#tableExport1').DataTable({
                    scrollX: true,

                  dom: '<"top"lfB>rt<"bottom"ip><"clear">',


                    buttons: [{
                            extend: 'copy',
                            exportOptions: {
                                columns: ':visible'
                            }
                        },
                        {
                            extend: 'excel',
                            exportOptions: {
                                columns: ':visible'
                            }
                        },
                        {
                            extend: 'csv',
                            exportOptions: {
                                columns: ':visible'
                            }
                        },
                        {
                            extend: 'pdf',
                            exportOptions: {
                                columns: ':visible'
                            }
                        },
                        {
                            extend: 'print',
                            exportOptions: {
                                columns: ':visible'
                            }
                        }
                    ],
                });
            },
            error: function(xhr, status, error) {
                console.error("Error loading staff data:", error);
                Swal.fire('Error', 'Failed to load staff data', 'error');
            }
        });
    }

    function loadDepartments(orgId) {
        const $deptSelect = $('#department');

        if (!orgId) {
            $deptSelect.html('<option value="">Select Department</option>');
            return;
        }

        $.ajax({
            url: 'ajax/packages/getdept.php',
            type: 'POST',
            data: {
                org_id: orgId
            },
            dataType: 'html',
            success: function(response) {
                $deptSelect.html(response);
            },
            error: function(error) {
                console.log(error);
                $deptSelect.html('<option value="">Select Department</option>');
            }
        });
    }

    function loadRoles(orgId) {
        if (!orgId) {
            $('#role_id').html('<option value="">Select Role</option>');
            return;
        }

        $.ajax({
            url: 'ajax/inp_StaffandShift_details/getRoles.php',
            method: 'GET',
            data: {
                org_id: orgId
            },
            dataType: 'json',
            success: function(data) {
                $('#role_id').html('<option value="">Select Role</option>');
                data.forEach(function(role) {
                    $('#role_id').append(
                        `<option value="${role.roles_id}">${role.roles_name}</option>`);
                });
            },
            error: function() {
                console.error("Failed to load roles");
            }
        });
    }

    $('#saveData').click(function(event) {
        event.preventDefault();

        if (!validateForm()) {
            return;
        }
        if(contact && contact.length < 10) {
            swal('', 'Mobile number should not be less than 10 digits.', 'warning');
            return;
        }

        var formData = new FormData();
        formData.append('orgId', $('#organizations').val());
        formData.append('staff_id', $('#staff_id').val());
        formData.append('fullName', $('#service_name').val());
        formData.append('gender', $('input[name="gender"]:checked').val());
        formData.append('contact', $('#contact').val());
        formData.append('email', $('#email').val());
        formData.append('role', $('#role_id').val());
        formData.append('department', $('#department').val());
        formData.append('qualification', $('#qualification').val());
        formData.append('joiningDate', $('#joining_date').val());
        formData.append('notes', $('#notes').val());

        var profileFile = $('#profile_photo')[0].files[0];
        if (profileFile) {
            formData.append('profileFile', profileFile);
        }

        $.ajax({
            url: 'ajax/inp_StaffandShift_details/UpdateStaff.php',
            method: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            dataType: 'json',
            success: function(response) {
                console.log(response);
                if (response.success) {
                    loadStaffData();
                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: response.message,
                        showConfirmButton: true
                    }).then(() => {
                        resetStaffForm();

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
            error: function(xhr, status, error) {
                Swal.fire({
                    icon: 'error',
                    title: 'AJAX Error',
                    text: 'Failed to save staff: ' + error,
                    showConfirmButton: true
                });
            }
        });
    });

    function resetStaffForm() {
        $('#StaffFormId')[0].reset();
        $('#staff_id').val('');
        $('.selectgroup-input-radio').parent().removeClass('border border-danger');
        $('#profilePreview').attr('src', '').hide();
    }

    $(document).on('click', '.edit-staff', function() {
        const data = $(this).data('staff');
        console.log('data');

        $('html, body').animate({
            scrollTop: $("#StaffFormId").offset().top
        }, 100);

        $('#staff_id').val(data.staff_id);
        $('#organizations').val(data.org_id).trigger('change.select2');
        $('#service_name').val(data.fullname);
        $('#contact').val(data.contact);
        $('#email').val(data.email);
        loadRoles(data.org_id);
        loadDepartments(data.org_id);
        setTimeout(() => {
            $('#role_id').val(data.role).trigger('change.select2');
            $('#department').val(data.dept_id).trigger('change.select2');
        }, 1000);

        $('#qualification').val(data.qualification);
        $('#joining_date').val(data.joining_date);
        $('#notes').val(data.note);

        if (data.gender) {
            $(`input[name="gender"][value="${data.gender}"]`).prop('checked', true);
        }

        if (data.profile_photo) {
            const imagePath = 'path/to/uploads/' + data.profile_photo;
            $('#existingProfileImage').attr('src', imagePath).show(); 
        } else {
            $('#existingProfileImage').hide();
        }
    });

    $(document).on('click', '.delete-staff', function() {
        const staffId = $(this).data('id');

        Swal.fire({
            title: 'Are you sure?',
            text: "Do you really want to delete this staff member?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: 'ajax/inp_StaffandShift_details/delete_staff.php',
                    type: 'POST',
                    data: {
                        staff_id: staffId
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Deleted!',
                                text: 'Staff deleted successfully.',
                            });
                            loadStaffData(); 
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: response.message,
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Error deleting staff: ' + error,
                        });
                    }
                });
            }
        });
    });

    const contactInput = document.querySelector("#contact");

// Only allow numbers and limit to 10 digits
contactInput.addEventListener("input", function(e) {
    // Remove any non-digit characters
    this.value = this.value.replace(/\D/g, '');
    
    // Limit to 10 digits
    if (this.value.length > 10) {
        this.value = this.value.slice(0, 10);
    }
}); 
    function validateForm() {
        let isValid = true;

        $('.is-invalid').removeClass('is-invalid');
        $('.invalid-feedback').hide();

        const requiredFields = [
            '#organizations', '#service_name', '#contact', '#email',
            '#role_id', '#department', '#qualification', '#joining_date'
        ];

        requiredFields.forEach(field => {
            if (!$(field).val()) {
                $(field).addClass('is-invalid');
                isValid = false;
            }
        });

        if (!$('input[name="gender"]:checked').val()) {
            $('.selectgroup-input-radio').parent().addClass('border border-danger');
            isValid = false;
        }

        const email = $('#email').val();
        if (email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
            $('#email').addClass('is-invalid');
            isValid = false;
        }

        const contact = $('#contact').val();
    if (!contact) {
        $('#contact').addClass('is-invalid');
        isValid = false;
    } else if (!/^\d{10}$/.test(contact)) {
        Swal.fire('Invalid Contact', 'Please enter exactly 10 digits', 'warning');
        $('#contact').addClass('is-invalid');
        isValid = false;
    } 
        if (!isValid) {
            Swal.fire('Validation Error', 'Please fill all required fields correctly', 'warning');
        }

        return isValid;
    }

    function loadDept(orgId) {
        const $deptSelect = $('#department1');

        if (!orgId) {
            $deptSelect.html('<option value="">Select Department</option>');
            return;
        }

        $.ajax({
            url: 'ajax/packages/getdept.php',
            type: 'POST',
            data: {
                org_id: orgId
            },
            dataType: 'html',
            success: function(response) {
                $deptSelect.html(response);
            },
            error: function(error) {
                console.log(error);
                $deptSelect.html('<option value="">Select Department</option>');
            }
        });
    }

    function loadShiftData() {
        $.ajax({
            url: 'ajax/inp_StaffandShift_details/GetShift.php',
            type: 'GET',
            success: function(data) {
                if ($.fn.DataTable.isDataTable('#tableExport2')) {
                    $('#tableExport2').DataTable().destroy();
                }
                $('#shiftTableBody').html(data);

                $('#tableExport2').DataTable({
                    //  scrollX: true,

                  dom: '<"top"lfB>rt<"bottom"ip><"clear">',


                    buttons: [{
                            extend: 'copy',
                            exportOptions: {
                                columns: ':visible'
                            }
                        },
                        {
                            extend: 'excel',
                            exportOptions: {
                                columns: ':visible'
                            }
                        },
                        {
                            extend: 'csv',
                            exportOptions: {
                                columns: ':visible'
                            }
                        },
                        {
                            extend: 'pdf',
                            exportOptions: {
                                columns: ':visible'
                            }
                        },
                        {
                            extend: 'print',
                            exportOptions: {
                                columns: ':visible'
                            }
                        }
                    ],
                    language: {
                        paginate: {
                            previous: 'Previous',
                            next: 'Next'
                        }
                    }
                });
            },
            error: function(xhr, status, error) {
                console.error("Error loading staff data:", error);
                Swal.fire('Error', 'Failed to load shift data', 'error');
            }
        });
    }

    $('#saveData1').click(function(event) {
        event.preventDefault();

        const selectedDays = [];
        $('.weekday:checked').each(function() {
            selectedDays.push($(this).val());
        });

        if (selectedDays.length === 0) {
            Swal.fire({
                icon: 'warning',
                title: 'Validation Error',
                text: 'Please select at least one day',
                showConfirmButton: true
            });
            return;
        }

        const formData = {
            Timeslot_id1: $('#Timeslot_id1').val(),
            orgId: $('#organizations1').val(),
            shift_name: $('#shift_name').val(),
            shift_type: $('#shift_type').val(),
            department: $('#department1').val(),
            available_start_time: $('#available_start_time1').val(),
            available_ending_time: $('#available_ending_time1').val(),
            weekdays: selectedDays.join(','),
            selectedDaysIndex: selectedDays.join(',')
        };

        const isEdit = $('#Timeslot_id1').val() !== '';
        const url = 'ajax/inp_StaffandShift_details/' + (isEdit ? 'saveShift.php' : 'SaveShift.php');

        $.ajax({
            url: url,
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: isEdit ? 'Shift updated successfully' : 'Shift created successfully',
                        showConfirmButton: true
                    }).then(() => {

                        $('#FormId1')[0].reset();
                        $('#Timeslot_id1').val('');
                        $('.weekday').prop('checked', false);
                        loadShiftData();
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: response.message || 'An error occurred',
                        showConfirmButton: true
                    });
                }
            },
            error: function(xhr, status, error) {
                Swal.fire({
                    icon: 'error',
                    title: 'AJAX Error',
                    text: 'Failed to save shift: ' + error,
                    showConfirmButton: true
                });
            }
        });
    });

    $(document).on('click', '.edit-shift', function() {
        const data = $(this).data('shift');
        console.log(data); 

        $('html, body').animate({
            scrollTop: $("#FormId1").offset().top
        }, 100);

        $('#Timeslot_id1').val(data.shift_id); 
        $('#organizations1').val(data.org_id).trigger('change.select2');
        $('#shift_name').val(data.shift_name);
        $('#shift_type').val(data.shift_type);
        loadDept(data.org_id);

        setTimeout(() => {
            $('#department1').val(data.dept_id).trigger('change.select2');
        }, 1000);

        $('#available_start_time1').val(data.start_time);
        $('#available_ending_time1').val(data.end_time);

        $('.weekday').prop('checked', false); 

        if (data.shift_days) {
            const selectedDays = data.shift_days.split(',');
            selectedDays.forEach(day => {
                $(`.weekday[value="${day}"]`).prop('checked', true);
            });
        }
    });

    $(document).on('click', '.delete-shift', function() {
        const shiftId = $(this).data('id'); 

        Swal.fire({
            title: 'Are you sure?',
            text: "Do you really want to delete this shift?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: 'ajax/inp_StaffandShift_details/delectshift.php',
                    type: 'POST',
                    data: {
                        shift_id: shiftId
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Deleted!',
                                text: 'Shift deleted successfully.',
                            });
                            loadShiftData();
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: response.message,
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Error deleting shift: ' + error,
                        });
                    }
                });
            }
        });
    });

</script>