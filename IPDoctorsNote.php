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

    .btn-group,
    .btn-group-vertical {
        position: relative;
        display: -webkit-inline-box;
        display: -ms-inline-flexbox;
        display: inline-flex;
        vertical-align: middle;
        margin-top: 20px;
    }

    .tanNumber,
    .gstNumber {
        text-transform: uppercase;
    }

    .amount {
        text-transform: uppercase;
    }

    .TimeSlot {
        /* border: 1px solid rgba(51, 208, 161, 0.8); */
        border-radius: 5px 5px 5px 5px;
        margin: 8px;
        text-align: center;
        width: 82px;
        height: 38px;
        color: #fff;
        cursor: pointer;
        font-size: 13px;
        font-weight: bold;
        font-family: 'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif;
        background-color: rgba(51, 208, 161, 0.8);
        padding-top: 5px;
        text-decoration: none;
    }


    .theme-white .nav-pills .nav-link.active {
        margin-left: 27px;
        color: #fff;
        background-color: #6777ef;
    }

    /* element.style {
    } */
    .nav-pills .nav-item .nav-link {
        color: #6777ef;
        padding-left: 15px !important;
        padding-right: 15px !important;
    }

    .nav-pills .nav-link {
        margin-left: 27px;
        background: 0;
        border: 0;
        border-radius: 0.25rem;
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
        right: 5px;
        top: 12px;
        width: auto;
    }

    /* .table>:not(:last-child)>:last-child>* {
        border-bottom-color: currentColor;
    }
    table.dataTable thead>tr>th.sorting_asc, table.dataTable thead>tr>th.sorting_desc, table.dataTable thead>tr>th.sorting, table.dataTable thead>tr>td.sorting_asc, table.dataTable thead>tr>td.sorting_desc, table.dataTable thead>tr>td.sorting {
        padding-right: 14px;
    } */

    .input-wrapper {
        display: flex;
        align-items: center;
    }

    .divider {
        margin: 0 5px;

    }



    .swal2-actions {
        display: flex;
        justify-content: space-between;
        gap: 0px;
    }

    .swal2-confirm,
    .swal2-cancel {
        margin-left: 7px;
        /* margin-right: 10px;  */
    }
</style>


<div class="main-content">
    <section class="section">
        <ul class="breadcrumb breadcrumb-style ">
            <li class="breadcrumb-item">
                <h4 class="page-title m-b-0">Doctor's Note</h4>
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
            <li class="breadcrumb-item">Add & Modify Doctor's Note</li>
        </ul>

        <div class="col-12 col-md-12 col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h4>Doctor's Note</h4>
                    <!-- <button class="btn btn-primary"><i class="fas fa-plus"></i> Add Investigations</button> -->
                </div>

                <form method="POST" id="regisformid" action="" enctype="multipart/form-data">
                    <input type="hidden" name="doctor_note_id" id="doctor_note_id" value="">
                    <div class="card-body">
                        <div class="row">
                            <?php

                            if ($SessionUserId == "1" && $SessionRoleId == "1") {
                            ?>
                                <div class="form-group col-lg-3 col-sm-12">
                                    <label for="Organization" class="Organization"> Organization <span class="text-danger">*</span></label>
                                    <select class="form-control form-select" name="organizations" id="organizations" onchange="getPatientIds();">
                                        <option value="">Select Organization</option>
                                        <?php
                                        $GetOrganization = mysqli_query($conn, "SELECT org_id, organization_name FROM organization WHERE status='1' ORDER BY org_id ASC") or die(mysqli_error($conn));
                                        while ($ResOrganization = mysqli_fetch_object($GetOrganization)) {
                                        ?>
                                            <option value="<?= $ResOrganization->org_id ?>"><?= $ResOrganization->organization_name ?></option>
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
                            $org = isset($_GET['organizations']) ? $_GET['organizations'] : $SessionOrgId;

                            $query = mysqli_query($conn, "SELECT * FROM inp_patient_registration WHERE org_id='$org' ORDER BY appointment_id DESC");
                            ?>
                            <div class="form-group col-lg-3 col-sm-12">
                                <label for="patientId">Patient ID <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <select class="form-control form-select" name="patientId" id="patientId" style="width: 100%;" onchange="loadApplicationIds()">
                                        <option value="">Select Patient ID</option>
                                    </select>

                                    <!-- <select class="form-control form-select" name="patientId" id="patientId" onchange="fetchPatientNameMobile()">
                                            <option value="">Select Patient Id</option>
                                        <input type="text" list="patientIdDatalist" id="patientId" name="patientId" class="form-control" required>
                                        <datalist id="patientIdDatalist"></datalist>
                                        </select> -->
                                </div>

                            </div>
                            <!-- <div class="form-group col-lg-3 col-sm-12">
                                <label for="patientId"> Patient ID <span class="text-danger">*</span> </label>
                                <input type="text" class="form-control"  name="patientId" id="patientId"  value="">
                            </div> -->

                            <div class="form-group col-lg-4 col-sm-12">
                                <label for="applicationId"> Application Number <span class="text-danger">*</span> </label>
                                <div class="input-group">
                                    <input type="text" id="applicationId" name="applicationId" class="form-control">
                                    <button type="button" class="btn btn-outline-secondary" onclick="enableAppIdEdit()" id="editAppIdBtn"><i class="fa fa-edit"></i>
                                    </button>
                                    <button type="button" class="btn btn-primary" onclick="checkApplicationId()"><i class="bi bi-check2-circle"></i></button>
                                    <!-- <select class="form-control form-select" name="applicationId" id="applicationId">
                                        <option value="">Select Application Id</option>
                                        <option value="normal">normal</option>
                                        
                                    </select> -->
                                </div>
                            </div>
                        </div>
                        <div class="row">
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
                            <div class="form-group col-lg-3 col-sm-12">
                                <label for="date"> Date Of Note <span class="text-danger">*</span> </label>
                                <input type="date" class="form-control" name="date_of_note" id="date_of_note" value="<?php echo $currentDate; ?>" />
                            </div>

                            <div class="form-group col-lg-3 col-sm-12">
                                <label for="doctor_type" class="doctor_type">Doctor Type <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">
                                            <i class="bi bi-cash"></i>
                                        </span>
                                    </div>
                                    <select class="form-control" name="doctor_type" id="doctor_type" onchange="loadDoctorsByTypeAndSetSelected('');">
                                        <option value="">Select Visit Type</option>
                                        <option value="General Doctor">General Doctor</option>
                                        <option value="Visit Doctor">Visit Doctor</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group col-lg-3 col-sm-12">
                                <label for="doctor_name">Doctor Name <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        
                                    </div>
                                    <select class="form-control form-select" name="doctor_name" id="doctor_name">
                                        <option value="">Select Doctor Name</option>
                                        <!-- <option value="venky">Venky</option> -->
                                    </select>
                                </div>
                            </div>

                            <div class="form-group col-lg-3 col-sm-12">
                                <label for="patient_status">Patient Status <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text">
                                            <i class="bi bi-cash"></i>
                                        </div>
                                    </div>
                                    <input type="text" name="patient_status" id="patient_status" class="form-control" readonly>

                                    <!-- <select class="form-control form-select" name="patient_status" id="patient_status">
                                        <option value="">Select patient Status</option>
                                        <option value="N/A">N/A</option>
                                        
                                    </select> -->
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-lg-12 col-sm-12">
                                <label for="clinical_note">Clinical Note</label>
                                <textarea class="form-control" name="clinical_note" id="clinical_note"></textarea>
                            </div>
                        </div>

                        <div class="card-footer text-center">
                            <button class="btn btn-primary" name="regisdata" id="regisdata" value="">Submit</button>
                        </div>

                    </div>

                </form>
            </div>
        </div>
    </section>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4>Patient List</h4>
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
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/gh/bbbootstrap/libraries@main/choices.min.js"></script>

<?php require_once("ajax/footer.php") ?>
<script>
    $(document).ready(function() {
        $('.form-select').select2();
        GetAppointment();
        getPatientIds();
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
            $('#patientId').html('<option value="">Select Patient ID</option>');

            if (response && Array.isArray(response)) {
                response.forEach(function(id) {
                    $('#patientId').append('<option value="' + id.patientId + '">' + id.patientId + '</option>');
                });
            } else {
                $('#patientId').append('<option value="">No patient IDs available</option>');
            }
        },
        error: function(error) {
            console.error('AJAX Error:', error);
        }
    });
    }

    $("#regisformid").on("submit", function(e) {
        e.preventDefault();

        let formData = new FormData(this);

        // Debug print all form data entries
        for (var pair of formData.entries()) {
            console.log(pair[0] + ": " + pair[1]);
        }

        $.ajax({
            url: "ajax/inpatient/DoctorsNote/insertdoctorsnote.php",
            type: "POST",
            data: formData,
            dataType: "json",
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.status === "success") {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: response.message,
                        confirmButtonText: 'OK'
                    }).then(() => {
                        $('#regisformid')[0].reset();
                        $('.form-select').val('').trigger('change');
                        GetAppointment();
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: response.message,
                        confirmButtonText: 'OK'
                    });
                }
            },
            error: function(xhr, status, error) {
                Swal.fire({
                    icon: 'error',
                    title: 'AJAX Error!',
                    text: 'Something went wrong while submitting the form.',
                    footer: error
                });
            }
        });
    });

    function editbutton(doctor_note_id, patient_id, application_id, date_of_note, doctor_type, doctor_name, patient_status, clinical_note) {

        date_of_note = date_of_note?.toString().trim().split(" ")[0] || "";

        $("#doctor_note_id").val(doctor_note_id);
        $("#patientId").val(patient_id).trigger('change');
        $("#applicationId").val(application_id);
        $("#date_of_note").val(date_of_note);
        $("#doctor_type").val(doctor_type).trigger('change');
        loadDoctorsByTypeAndSetSelected(doctor_name);
        $("#patient_status").val(patient_status);
        $("#clinical_note").val(clinical_note);
        $("#regisdata").text("Update");
    }

    function fetchPatientNameMobile() {
        var orgId = $("#organizations").val();
        var patientID = $("#patientId").val();
        $.ajax({
            url: "ajax/inpatient/DoctorsNote/InPatientdata.php",
            method: "GET",
            dataType: "json",
            data: {
                org_id: orgId,
                patient_id: patientID
            },
            success: function(data) {
                patientList = data;
                // console.log(patientList);

                const nameList = $("#patientId");
                const applicationIdSelect = $("#applicationId");
                const patient_status = $("#patient_status");

                // nameList.empty();
                // applicationIdSelect.empty();

                data.forEach(function(patient) {
                    const nameMobile = `${patient.patient_id}`;
                    const appointmentIdValue = `${patient.appointment_id}`;
                    const patientID = `${patient.admission_status}`;

                    nameList.append(`<option value="${nameMobile}">${nameMobile}</option>`);
                    $('#applicationId').val(appointmentIdValue);
                    $('#patient_status').val(patientID);
                    // applicationIdSelect.append(`<option value="${appointmentIdValue}">${appointmentIdValue}</option>`);
                    // patient_status.append(`<option value="${patientID}">${patientID}</option>`);
                });

            }
        });
    }

    function loadApplicationIds() {
        const patientId = $('#patientId').val();
        var orgId = $("#organizations").val();
        // const appSelect = $('#applicationID');
        // appSelect.html('<option value="">Select Application ID</option>');

        if (patientId !== "") {
            $.ajax({
                url: 'ajax/inpvitalsinfo/get_application_ids.php',
                type: 'GET',
                data: {
                    patient_id: patientId,org_id:orgId
                },
                dataType: 'json',
                success: function(data) {
                    $('#applicationId').val(data.appointment_id);
                    $('#applicationId').prop('readonly', true);
                    $('#patient_status').val(data.admission_status || 'N/A');
                    // fetchpatientprocedures();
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
    var org_id = '<?= $SessionOrgId ?>';

    function checkApplicationId() {
        const appId = $('#applicationId').val().trim();
        var orgId = $("#organizations").val();
        if (appId === "") {
            alert("Please enter Application ID");
            return;
        }
        $.ajax({
            url: 'ajax/inpvitalsinfo/get_patient_id.php',
            type: 'GET',
            data: {
                appointment_id: appId,org_id:orgId
            },
            success: function(response) {
                if (response.status === 'success') {
                    $('#patientId').val(response.patient_id).trigger('change');
                    $('#applicationId').prop('readonly', true);
                    $('#editAppIdBtn').show();
                    $('#patientId').prop('disabled', false);
                } else {
                    alert("No matching patient found for this Application ID.");
                }
            },
            error: function() {
                alert("Error while fetching patient data.");
            }
        });
    }

    function enableAppIdEdit() {
        $('#applicationId').prop('readonly', false).focus();
    }


    function GetAppointment() {
        $.ajax({
            url: 'ajax/inpatient/DoctorsNote/getDoctorsNoteData.php',
            type: 'GET',
            success: function(data) {

                var org_id = '<?= $SessionOrgId ?>';
                if (data) {
                    $("#showMenusData").html(data);
                    // document.getElementById("FormId").reset();
                    var buttons_array = [0, 1, 2, 3, 4, 5, 6, 7, 8, 9];
                    if (org_id == "0") {
                        buttons_array = [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10];
                    }

                    $("#tableExport1").dataTable({
                        retrieve: true,
                        dom: 'lBrftip',
                        buttons: [{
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
            error: function(err) {
                console.log(err);
            }
        });
    }

    function loadDoctorsByTypeAndSetSelected(selectedDoctorId) {
        var patientId = $('#patientId').val();
        var selectedType = $('#doctor_type').val();
        var orgId = $("#organizations").val();

        if (!patientId || !selectedType) {
            Swal.fire({
                icon: 'warning',
                title: 'Missing Information',
                text: 'Please select both Patient ID and Doctor Type before proceeding.',
            });
            // Optionally reset doctor dropdown
            $('#doctor_name').empty().append('<option value="">Select Doctor Name</option>');
            return; // Stop further execution
        }

        if (selectedType !== "") {
            $.ajax({
                url: 'ajax/inpatient/DoctorsNote/fetch_doctors_by_type.php',
                type: 'POST',
                data: {
                    doctor_type: selectedType,
                    patientId: patientId,
                    org_id:orgId
                },
                dataType: 'json',
                success: function(response) {
                    console.log(response);
                    $('#doctor_name').empty().append('<option value="">Select Doctor Name</option>');

                    if (response.length > 0) {
                        response.forEach(function(doctor) {
                            $('#doctor_name').append('<option value="' + doctor.id + '">' + doctor.name + '</option>');

                        });
                        $('#doctor_name').val(response[0].id);
                        if (selectedDoctorId) {
                            $('#doctor_name').val(selectedDoctorId);
                        }

                    } else {
                        $('#doctor_name').append('<option value="">No doctors found</option>');
                    }
                },
                error: function(xhr, status, error) {
                    console.error("Error fetching doctors:", error);
                }
            });
        } else {
            $('#doctor_name').empty().append('<option value="">Select Doctor Name</option>');
        }
    }


    function deleteNote(doctor_note_id) {
        swal({
            title: "Are you sure?",
            text: "Do you wish to Delete Record \"" + doctor_note_id + "\" !",
            icon: "warning",
            buttons: true,
            dangerMode: true,
        }).then((willDelete) => {
            if (willDelete) {
                $.ajax({
                    url: "ajax/inpatient/DoctorsNote/delete_doctor_note.php",
                    type: "POST",
                    data: {
                        doctor_note_id: doctor_note_id
                    },
                    success: function(response) {
                        if (response.status === "success") {
                            swal('', doctor_note_id + ' Record Deleted Successfully', 'success')
                                .then(() => {
                                    location.reload();
                                });

                        } else {
                            swal('', 'Error occured. Please try again', 'error')
                        }
                    },
                    error: function() {
                        alert("Server error while trying to delete the note.");
                    }
                    //   $('#deleteID').val(doctor_note_id);
                    // swal('', patient_name + ' Deleted Successfully', 'success').then((result) => {
                    //     $('#deleteFormId').submit();
                    // });
                });
            }
        });
    }
</script>