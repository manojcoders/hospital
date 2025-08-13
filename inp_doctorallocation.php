<?php
require_once("ajax/header.php");
$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];
?>
<style>
    .select2 {
        /* width: 80% !important; */
    }
</style>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/bbbootstrap/libraries@main/choices.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>



<div class="main-content">
    <section class="section">
        <ul class="breadcrumb breadcrumb-style ">
            <li class="breadcrumb-item">
                <h4 class="page-title m-b-0">Doctor Allocation</h4>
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
            <li class="breadcrumb-item">Doctor Portal</li>
            <li class="breadcrumb-item">Add & Modify Doctor Portal</li>
        </ul>


        <div class="col-12">
            <div class="tab-content" id="pills-tabContent">
                <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab"
                    tabindex="0">
                    <div class="card">
                        <div class="card-header">
                        </div>

                        <form method="POST" id="Myform" action="" enctype="multipart/form-data">
                            <input type="hidden" name="appoint_id" id="appoint_id" value="">
                            <input type="hidden" name="doctor_charge" id="doctor_charge" class="form-control" readonly>
                            <input type="hidden" name="appointId" value="<?php echo $appointment_id; ?>">


                            <div class="card-body">
                                <div class="row mt-3">
                                    <?php if ($SessionUserId == "1" && $SessionRoleId == "1") { ?>
                                        <div class="form-group col-lg-4 col-sm-12">
                                            <label for="Organization">Organization <span
                                                    class="text-danger">*</span></label>
                                            <select class="form-control form-select" name="organizations" id="organizations"
                                                onchange="fetchPatientdId(); GetDateByDoctorName() ">
                                                <option value="">Select Organization</option>
                                                <?php
                                                $GetOrganization = mysqli_query($conn, "SELECT org_id, organization_name FROM organization WHERE status='1' ORDER BY org_id ASC") or die(mysqli_error($conn));
                                                while ($ResOrganization = mysqli_fetch_object($GetOrganization)) {
                                                    ?>
                                                    <option value="<?= $ResOrganization->org_id ?>">
                                                        <?= $ResOrganization->organization_name ?>
                                                    </option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    <?php } else { ?>
                                        <input type="hidden" name="organizations" id="organizations"
                                            value="<?= $SessionOrgId ?>" />
                                    <?php } ?>

                                    <div class="form-group col-lg-4 col-sm-12">
                                        <label for=""> Patient ID <span class="text-danger">*</span> </label>
                                        <select class="form-select appoint_unicode" name="appoint_unicode"
                                            id="appoint_unicode">
                                            <option value="">Select Patient ID</option>
                                        </select>
                                    </div>

                                    <div class="form-group col-lg-4 col-sm-12">
                                        <label for=""> Application Number <span class="text-danger">*</span> </label>
                                        <div class="input-group">
                                            <input type="text" class="form-control" name="appointID" id="appointID"
                                                placeholder="Enter Application ID">
                                            <button type="button" class="btn btn-outline-secondary"
                                                onclick="enableAppIdEdit()" id="editAppIdBtn"><i class="fa fa-edit"></i>
                                            </button>
                                            <button type="button" class="btn btn-primary"
                                                onclick="checkApplicationId()"><i
                                                    class="bi bi-check2-circle"></i></button>
                                        </div>

                                    </div>
                                    <div class="form-group col-lg-4">
                                        <div class="d-flex text-center justify-content-center pt-4">
                                            <button type="button" class="btn btn-outline-primary"
                                                onclick="openOutDoctorModal()">Assign Out Doctor</button>
                                        </div>
                                    </div>
                                </div>



                                <div class="row mt-3">

                                    <div class="form-group col-lg-4 col-sm-12">
                                        <label for="reviewCalculatedDate">Assign Date <span
                                                class="text-danger med">*</span></label>
                                        <input type="date" class="form-control" name="reviewCalculatedDate"
                                            id="reviewCalculatedDate">
                                    </div>

                                    <!-- Department Dropdown -->
                                    <div class="form-group col-lg-4 col-sm-12">
                                        <label for="department_name">Departments <span
                                                class="text-danger">*</span></label>
                                        <div class="input-group">

                                            <select class=" form-select " name="department_name" id="department_name"
                                                onchange="GetDateByDoctorName()">
                                                <option value=""> Select Departments</option>
                                                <?php
                                                if ($SessionUserId == "1" && $SessionRoleId == "1") {
                                                    $getMenus = mysqli_query($conn, "SELECT * FROM department WHERE status='1' ORDER BY dept_id DESC") or die(mysqli_error($conn));
                                                } else {
                                                    $getMenus = mysqli_query($conn, "SELECT * FROM department WHERE status='1' AND org_id='$SessionOrgId' ORDER BY dept_id DESC") or die(mysqli_error($conn));
                                                }
                                                while ($resMenus = mysqli_fetch_object($getMenus)) {
                                                    ?>
                                                    <option value="<?= $resMenus->dept_id ?>">
                                                        <?= $resMenus->departmentName ?>
                                                    </option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="form-group col-lg-4 col-sm-12">
                                        <label for="doctor_name">Doctor Name <span class="text-danger">*</span></label>
                                        <div class="input-group">

                                            <select class=" form-select" name="doctor_name" id="doctor_name">
                                                <option value=""> Select Doctor</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row mt-3">

                                        <div class="form-group col-lg-4 col-sm-12">
                                            <label for="start_date">Start Date <span
                                                    class="text-danger med">*</span></label>
                                            <input type="date" class="form-control" name="start_date" id="start_date">
                                        </div>

                                        <div class="form-group col-lg-4 col-sm-12">
                                            <label for="end_date">End Date <span
                                                    class="text-danger med">*</span></label>
                                            <input type="date" class="form-control" name="end_date" id="end_date">
                                        </div>

                                        <div class="form-group col-lg-4 col-sm-12">
                                            <label for="testnotes">Remarks</label>
                                            <textarea class="form-control" name="testnotes" id="testnotes"></textarea>
                                        </div>

                                    </div>

                                    <div class="card-footer text-center">
                                        <button class="btn btn-primary" name="saveData" id="saveData"
                                            value="">Assign</button>
                                    </div>
                                </div>
                            </div>
                        </form>

                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h4>Allocated Doctors List</h4>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive" id="showMenusData">
                                    <div id="tableExport_wrapper"
                                        class="dataTables_wrapper container-fluid dt-bootstrap4 no-footer"></div>
                                </div>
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

                    <input type="hidden" name="organizations" id="modal_organizations">
                    <input type="hidden" name="appointID" id="modal_appointID">
                    <input type="hidden" name="appoint_unicode" id="modal_appoint_unicode">


                    <div class="form-group col-lg-4 col-sm-12">
                        <label for="out_reviewCalculatedDate">Assign Date <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" name="reviewCalculatedDate"
                            id="out_reviewCalculatedDate" required>
                    </div>
                    <div class="form-group col-lg-4 col-sm-12">
                        <label for="out_department_name">Departments <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <!-- <span class="input-group-text"><i class="material-icons">local_hospital</i></span> -->
                            <select class="form-control " name="department_name" id="out_department_name"
                                onchange="GetOutDoctors()" required>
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

                    <div class="form-group col-lg-3 col-sm-12">
                        <label for="doctor_name">Doctor Name <span class="text-danger">*</span></label>
                        <div class="input-group">

                            <select class="form-control" name="doctor_name" id="out_doctor_name">
                            </select>
                        </div>
                    </div>

                    <!-- <div class="form-group col-lg-6 col-sm-12 mt-3">
                        <label for="start_date">Start Date <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" name="start_date" id="modal_start_date" required>
                    </div>

                    <div class="form-group col-lg-6 col-sm-12 mt-3">
                        <label for="end_date">End Date <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" name="end_date" id="modal_end_date" required>
                    </div> -->

                    <div class="form-group col-lg-12 col-sm-12 mt-3">
                        <label for="out_testnotes">Remarks</label>
                        <textarea class="form-control" name="testnotes" id="out_testnotes"></textarea>
                    </div>

                    <input type="hidden" name="doctor_allocation_id" id="modal_doctor_allocation_id">

                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">Assign</button>


                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once("ajax/footer.php"); ?>
<script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js"></script>

<script>
    $(document).ready(function () {





        fetchPatientdId();


        // $('.form-select').select2({
        //     width: 'resolve'
        // });

        $('#department_name').select2();
        $('#doctor_name').select2();


        GetAppointment();


        // $('#appoint_unicode').select2();
        $('#appoint_unicode').on('change', function () {
            loadApplicationIds();
        });

        $('#outDoctorModal').modal({
            backdrop: 'static',
            keyboard: false
        });

        $('.btn-outline-primary').click(function () {
            $('#outDoctorModal').modal('show');
        });

    });

    let DoctorNames;

    $('#reviewCalculatedDate').val(new Date().toISOString().split('T')[0]);

    $('#saveData').on('click', function (e) {
        e.preventDefault();

        var isUpdate = $(this).data('action') === 'update';
        var doctor_allocation_id = $("#appoint_id").val();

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

        var $btn = $(this).prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Processing...');

        var url = isUpdate ? 'ajax/inpatient/inp_doctorallocation/doctor_allocation_update.php' : 'ajax/inpatient/inp_doctorallocation/doctor_allocation_submit.php';

        $.ajax({
            url: url,
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            dataType: 'json',
            success: function (response) {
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
            error: function (xhr, status, err) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'An error occurred: ' + xhr.status + ' ' + err,
                    showConfirmButton: true
                });
            },
            complete: function () {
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
                    success: function (response) {
                        var data = JSON.parse(response);
                        if (data.status === "success") {
                            Swal.fire('Deleted!', data.message, 'success').then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire('Error!', data.message, 'error');
                        }
                    },
                    error: function () {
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
            success: function (data) {
                var org_id = '<?= $SessionOrgId ?>';
                if (data) {
                    $("#showMenusData").html(data);
                    var buttons_array = [0, 1, 2, 3, 4, 5, 6, 7, 8, 9];
                    if (org_id == "0") {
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
            error: function (err) {
                console.log(err);
            }
        });
    }

    function editAppointment(
        doctor_allocation_id, application_id, patient_id, department_name,
        doctor_name, assign_date, start_date, end_date, remarks, org_id
    ) {
        window.scrollTo(0, 0);

        $.ajax({
            url: 'ajax/inpatient/inp_doctorallocation/get_doctor_type.php',
            type: 'POST',
            data: { doctor_id: doctor_name },
            dataType: 'json',
            success: function (response) {
                const isOutDoctor = (response.doctor_type === 'Out');

                if (isOutDoctor) {
                    $('#outDoctorModal').modal('show');

                    $("#modal_doctor_allocation_id").val(doctor_allocation_id);
                    $("#modal_appointID").val(application_id);
                    $("#modal_appoint_unicode").val(patient_id).trigger("change.select2");
                    $("#modal_organizations").val(org_id);
                    $("#out_department_name").val(department_name).trigger("change");

                    setTimeout(() => {
                        $("#out_doctor_name").val(doctor_name);
                    }, 500);

                    $("#out_reviewCalculatedDate").val(assign_date?.split(" ")[0]);
                    $("#modal_start_date").val(start_date);
                    $("#modal_end_date").val(end_date);
                    $("#out_testnotes").val(remarks);
                } else {
                    $("#appoint_id").val(doctor_allocation_id);
                    $("#appointID").val(application_id);
                    $("#appoint_unicode").val(patient_id).trigger('change.select2');
                    $("#organizations").val(org_id);
                    $("#department_name").val(department_name).trigger('change.select2');

                    setTimeout(() => {
                        $("#doctor_name").val(doctor_name).trigger('change.select2');
                    }, 500);

                    const date = assign_date?.toString().trim().split(" ")[0] || "";
                    $("#reviewCalculatedDate").val(date);
                    $("#start_date").val(start_date);
                    $("#end_date").val(end_date);
                    $("#testnotes").val(remarks);
                    $("#saveData").html("Update");
                }
            },
            error: function () {
                Swal.fire('Error', 'Could not determine doctor type', 'error');
            }
        });
    }

    // $("#outDoctorForm").submit(function(e) {
    //     e.preventDefault();

    //     var formData = $(this).serialize();

    //     $.ajax({
    //         url: 'ajax/inpatient/inp_doctorallocation/save_INP_doctor_allocation.php', 
    //         type: 'POST',
    //         data: formData,
    //         dataType: 'json',
    //         processData: false,
    //         contentType: false,
    //         success: function(response) {
    //             if (response.status === 'success') {
    //                 $('#outDoctorModal').modal('hide');
    //                 alert(response.message); 
    //                 location.reload(); 
    //             } else {
    //                 alert("Error: " + response.message);
    //             }
    //         },
    //         error: function() {
    //         }
    //     });
    // });

    $("#outDoctorForm").submit(function (e) {
        e.preventDefault();

        var formData = new FormData(this); // use FormData, not serialize()

        $.ajax({
            url: 'ajax/inpatient/inp_doctorallocation/save_INP_doctor_allocation.php',
            type: 'POST',
            data: formData,
            dataType: 'json',
            processData: false,
            contentType: false,
            success: function (response) {
                if (response.status === 'success') {
                    $('#outDoctorModal').modal('hide');
                    Swal.fire('Success!', response.message, 'success');
                    setTimeout(() => location.reload(), 1500);
                } else {
                    Swal.fire('Error', response.message, 'error');
                }
            },
            error: function (xhr, status, error) {
                Swal.fire('Error', 'Something went wrong!', 'error');
                console.log(error);
            }
        });
    });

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
            success: function (data) {
                console.log(data);
                const $doctorSelect = $('#doctor_name');
                let optionHTML = '<option value="">Select In Doctor</option>';

                data.forEach(val => {
                    optionHTML += `<option value="${val.doc_id}" data-doctor_charge="${val.charge}">${val.doctor_name}</option>`;
                });

                $doctorSelect.html(optionHTML);

                if (selectedDoctorId) {
                    $doctorSelect.val(selectedDoctorId);
                    $('#doctor_charge').val($doctorSelect.find('option:selected').data('doctor_charge') || '');
                }
            }
        });
    }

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
            success: function (data) {
                const $doctorSelect = $('#doctor_name');
                let optionHTML = '<option value="">Select In Doctor</option>';

                data.forEach(val => {
                    optionHTML += `<option value="${val.doc_id}" data-doctor_charge="${val.charge}">${val.doctor_name}</option>`;
                });

                $doctorSelect.html(optionHTML);

                if (selectedDoctorId) {
                    $doctorSelect.val(selectedDoctorId);
                    $('#doctor_charge').val($doctorSelect.find('option:selected').data('doctor_charge') || '');
                }
            }
        });
    }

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

        $('#modal_organizations').val(organizations);
        $('#modal_appoint_unicode').val(appointUnicode);
        $('#modal_appointID').val(appointID);

        const today = new Date().toISOString().split('T')[0];
        $('#out_reviewCalculatedDate').val(today);
        // $('#modal_start_date').val(today);
        // $('#modal_end_date').val(today);

        $('#out_department_name').val('');
        $('#out_doctor_name').empty().append('<option value="">Select Doctor</option>');

        $('#outDoctorModal').modal('show');
    }

    $('#outDoctorForm').on('submit', function (e) {
        e.preventDefault();

        if (!$('#out_department_name').val() || !$('#out_doctor_name').val()) {
            Swal.fire('Error', 'Please select department and doctor', 'warning');
            return;
        }

        const formData = new FormData(this);

        formData.append('action', 'out_doctor');

        const $btn = $('#outDoctorForm button[type="submit"]');
        $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Processing...');

        $.ajax({
            url: 'ajax/inpatient/inp_doctorallocation/doctor_allocation_submit.php',
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            dataType: 'json',
            success: function (response) {
                if (response.status === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: response.message,
                    }).then(() => {
                        $('#outDoctorModal').modal('hide');
                        GetAppointment();
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: response.message || 'Operation failed',
                    });
                }
            },
            error: function (xhr) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Request failed: ' + xhr.statusText,
                });
            },
            complete: function () {
                $btn.prop('disabled', false).html('Assign');
            }
        });
    });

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
            success: function (data) {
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

    $('#outDoctorModal').on('show.bs.modal', function () {
        $('#modal_organizations').val($('#organizations').val());
        $('#modal_appointID').val($('#appointID').val());
        $('#modal_appoint_unicode').val($('#appoint_unicode').val());

        const today = new Date().toISOString().split('T')[0];
        $('#out_reviewCalculatedDate').val(today);
        // $('#modal_start_date').val(today);
        // $('#modal_end_date').val(today);

        $('#out_department_name').val('');
        $('#out_doctor_name').empty().append('<option value="">Select Doctor</option>');
    });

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

                if ($.fn.select2) {
                    patientIdSelect.select2();
                }

                // patientIdSelect.off('change').on('change', function () {
                //     loadApplicationIds
                // });
            },
            error: function (xhr, status, error) {
                console.error("Error fetching patient data: ", error);
            }
        });
    }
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
                success: function (data) {
                    $('#appointID').val(data.appointment_id);
                    $('#appointID').prop('readonly', true);
                    // fetchpatientprocedures();
                },
                error: function (xhr, status, error) {
                    console.error('Error:', error);
                }
            });
        }
    }


    // function fetchPatientdId() {
    //     var orgId = $("#organizations").val();

    //     $.ajax({
    //         url: "ajax/inpatient/inp_doctorallocation/fetchpatientid.php",
    //         method: "GET",
    //         dataType: "json",
    //         data: { org_id: orgId },
    //         success: function (data) {
    //             const patientIdSelect = $("#appoint_unicode");
    //             const applicationIdInput = $("#appointID");

    //             patientIdSelect.empty().append('<option value="">Select Patient ID</option>');
    //             applicationIdInput.val('');


    //             data.forEach(function (item) {
    //                 patientIdSelect.append(
    //                     `<option value="${item.patient_id}" data-appid="${item.appointment_id}">
    //                         ${item.patient_id}
    //                     </option>`
    //                 );
    //             });

    //             // If using Select2 or similar plugin
    //             if (patientIdSelect.hasClass("select2-hidden-accessible")) {
    //                 patientIdSelect.trigger("change.select2");
    //             }

    //             patientIdSelect.off('change').on('change', function () {
    //                 const selectedOption = $(this).find("option:selected");
    //                 const appId = selectedOption.data("appid") || '';
    //                 applicationIdInput.val(appId);
    //                 console.log("Selected patient:", $(this).val(), " App ID:", appId);
    //             });
    //         },
    //         error: function (xhr, status, error) {
    //             console.error("Error fetching patient data: ", error);
    //         }
    //     });
    // }


    function enableAppIdEdit() {
        $('#appointID').prop('readonly', false).focus();
    }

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
                console.log("Response:", response);
                if (response.status === 'success') {
                    $('#appoint_unicode').val(response.patient_id).trigger('change.select2');
                    $('#appointID').prop('readonly', true);
                    $('#editAppIdBtn').show();
                    $('#appoint_unicode').prop('disabled', false);
                } else {
                    $('#appoint_unicode').val('').trigger('change.select2');
                    Swal.fire({
                        icon: 'warning',
                        title: 'Patient Not Found',
                        text: 'No matching patient found for this Application ID.',
                        confirmButtonColor: '#3085d6'
                    });
                }
            },
            error: function () {
                Swal.fire({
                    icon: 'error',
                    title: 'Fetch Error',
                    text: 'Error while fetching patient data.',
                    confirmButtonColor: '#d33'
                });
            }
        });
    }

</script>