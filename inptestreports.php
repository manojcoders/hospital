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
// if (!empty($orgId)) {
//     $SessionOrgId = $orgId;
// }

// If patient_id is provided, fetch registration data
if (!empty($patient_id)) {
    $query = "SELECT appointment_id, patient_id, org_id 
              FROM inp_patient_registration
              WHERE org_id = $SessionOrgId AND status1 = '1'";
    $result = mysqli_query($conn, $query);
    $registrationData = mysqli_fetch_assoc($result);
} else {
    $registrationData = [];
}
?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

<style>
    .readonly-field {
        background-color: #e9ecef;
        cursor: not-allowed;
    }
</style>

<div class="main-content">
    <section class="section">
        <ul class="breadcrumb breadcrumb-style ">
            <li class="breadcrumb-item">
                <h4 class="page-title m-b-0">IP Test Reports</h4>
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
            <li class="breadcrumb-item active">IP Doctor Portal</li>
            <li class="breadcrumb-item active">IP Test Reports</li>
        </ul>

        <div class="card">
            <div class="card-header">
                <h4>Patient Test Reports</h4>
            </div>
            <div class="card-body">
                <form>
                    <?php
                    if ($SessionUserId == "1" && $SessionRoleId == "1") {
                        ?>
                        <div class="row">
                            <div class="row mb-lg-5 mb-sm-3">
                                <div class="form-group col-lg-4 col-sm-12">
                                    <label for="Organization" class="Organization">Organization <span
                                            class="text-danger">*</span></label>
                                    <select class="form-control form-select organizations" name="organizations"
                                        id="organizations" onchange="fetchpatientdetails();loadRoles();" <?= !empty($orgId) ? 'disabled' : '' ?>>
                                        <option value="">Select Organization</option>
                                        <?php
                                        $GetOrganization = mysqli_query($conn, "SELECT org_id, organization_name FROM organization WHERE status='1' ORDER BY org_id ASC") or die(mysqli_error($conn));
                                        while ($ResOrganization = mysqli_fetch_object($GetOrganization)) {
                                            $selectedOrgId = !empty($orgId) ? $orgId : $SessionOrgId;
                                            $selected = ($selectedOrgId == $ResOrganization->org_id) ? 'selected' : '';
                                            ?>
                                            <option value="<?= $ResOrganization->org_id ?>" <?= $selected ?>>
                                                <?= $ResOrganization->organization_name ?>
                                            </option>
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
                        <input type="hidden" name="organizations" id="organizations" value="<?= $SessionOrgId ?>" />
                        <?php
                    }
                    ?>

                    <div class="row">
                        <div class="form-group col-lg-3 col-sm-12">
                            <input type="hidden" name="id" id="id">
                            <label for=""> Patient ID <span class="text-danger">*</span> </label>
                            <select class="form-control form-select" name="patient_id" id="patient_id"
                                onchange="loadApplicationIds()" required>
                                <option value="">Select Patient ID</option>
                            </select>
                        </div>

                        <div class="form-group col-lg-4 col-sm-12">
                            <label for=""> Application Number <span class="text-danger">*</span> </label>
                            <div class="input-group">
                                <input type="text" class="form-control" name="appointment_id" id="appointment_id"
                                    placeholder="Enter Application ID">
                                <button type="button" class="btn btn-outline-secondary" onclick="enableAppIdEdit()"
                                    id="editAppIdBtn"><i class="fa fa-edit"></i>
                                </button>
                                <button type="button" class="btn btn-primary" onclick="checkApplicationId()"><i
                                        class="bi bi-check2-circle"></i></button>
                            </div>
                        </div>
                        <div class="form-group col-lg-3 col-sm-12">
                            <label for="inv_num">Investigation Number</label>
                            <select class="form-control form-select" name="inv_num" id="inv_num" onchange="getTestNames()" >
                                <option value="">Select Investigation Number</option>
                            </select>
                        </div>

                        <div class="row">
                            <div class="form-group col-lg-4 col-sm-12">
                                <label for="test_name"><i class="bi bi-prescription2"></i> Test Name <span
                                        class="text-danger">*</span> </label>
                                <!-- <select class="form-control form-select tests" name="test_name" id="test_name" > -->
                                    <!-- <?php
                                    if ($SessionUserId == "1" && $SessionRoleId == "1") {
                                        $getTestGroup = mysqli_query($conn, "SELECT test_id, test_name FROM tests WHERE status='1' ORDER BY test_id DESC") or die(mysqli_error($conn));
                                    } else {
                                        $getTestGroup = mysqli_query($conn, "SELECT test_id, test_name FROM tests WHERE status='1' AND org_id='$SessionOrgId' ORDER BY test_id DESC") or die(mysqli_error($conn));
                                    }
                                    while ($row = mysqli_fetch_object($getTestGroup)) {
                                        ?>
                                        <option value="<?= $row->test_id ?>"> <?= $row->test_name ?> </option>
                                        <?php
                                    }
                                    ?> -->
                                <!-- </select> -->
                                 <select class="form-control form-select tests" name="tests" id="tests" onchange="getnormalrange(this.value);">
                                    <option value="">Select Test</option>
                                </select>
                            </div>


                            <div class="form-group col-md-3 col-sm-12">
                                <label for="test_date" class="d-flex justify-content-between align-items-center">
                                    <span>
                                        <i class="fa-solid fa-calendar-days"></i> Test Date
                                    </span>
                                </label>
                                <input type="date" class="form-control" name="test_date" id="test_date">
                            </div>


                            <div class="form-group col-md-2 col-sm-12">
                                <label for="result" class="d-flex justify-content-between align-items-center">
                                    <span>
                                        <i class="bi bi-clipboard-check"></i> Result
                                    </span>
                                </label>
                                <input type="text" class="form-control" name="result" id="result">

                            </div>

                            <div class="form-group col-md-3 col-sm-12">
                                <label for="normal_range" class="d-flex justify-content-between align-items-center">
                                    <span>
                                        <i class="bi bi-bar-chart"></i> Normal Range
                                    </span>
                                </label>
                                <input type="text" class="form-control" name="normal_range" id="normal_range">
                            </div>
                        </div>


                        <div class="form-group col-md-3 col-sm-12">
                            <label for="unit" class="d-flex justify-content-between align-items-center">
                                <span>
                                    <i class="fa-solid fa-flask-vial"></i> Roles
                                </span>
                            </label>
                            <select class="form-control form-select" name="role_id" id="role_id"
                                onchange="loadLabTechniciansByDept(this.value)">
                                <option value="">Select Role</option>

                            </select>

                        </div>

                        <div class="form-group col-md-3 col-sm-12">
                            <label for="lab_technician" class="d-flex justify-content-between align-items-center">
                                <span>
                                    <i class="bi bi-person-fill"></i> Lab Technician
                                </span>
                            </label>
                            <select class="form-control" name="lab_technician" id="lab_technician">
                                <option value="">Select Lab Technician</option>
                            </select>
                        </div>


                        <div class="form-group col-lg-3 col-sm-12">
                            <label for="file_upload"><i class="bi bi-upload"></i> Upload File </label>
                            <input type="file" class="form-control" name="file_upload[]" id="file_upload"
                                accept="image/*, .pdf, .doc, .docx, .txt, .jpg, .jpeg, .png" multiple>
                        </div>


                        <div class="form-group col-md-4 col-sm-12">
                            <label for="remarks" class="d-flex justify-content-between align-items-center">
                                <span>
                                    <i class="bi bi-journal-text"></i> Observations
                                </span>
                            </label>
                            <textarea class="form-control" name="remarks" id="remarks"></textarea>
                        </div>

                    </div>

                    <div class="row">
                        <div class="card-footer text-center">
                            <button type="button" class="btn btn-primary" id="saveData"
                                onclick="savedata()">Submit</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h4>Preview</h4>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-12">
                        <div id="previewContainer"></div>
                        <p>Total Files: <span id="fileCount">0</span></p>
                    </div>
                </div>

            </div>
        </div>
        <div class="card">
                <div class="card-header">
                    <h4>In Patient Test Reports List</h4>
                </div>

                <div id="tableData"></div>

                <!-- <div class="card-body" id="showMenusData">
                    <div class="col-12 col-md-12 table-responsive">
                          <!-- show Table data  -->
            </div>
    </section>
</div>

<!-- Prescription Modal -->



<?php require_once("ajax/footer.php") ?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/bbbootstrap/libraries@main/choices.min.css">
<script src="https://cdn.jsdelivr.net/gh/bbbootstrap/libraries@main/choices.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(document).ready(function () {
        // Log to confirm jQuery is loaded and ready
        console.log("jQuery document ready fired at", new Date().toISOString());

        // Initialize Select2
        $('#patient_id').select2();
        $('#role_id').select2();
        $('#lab_technician').select2();
        fetchpatientdetails();
        loadRoles();
        getInpTestReportsData();
    });
    function loadRoles() {
        var orgId = $('#organizations').val();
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
            success: function (data) {
                $('#role_id').html('<option value="">Select Role</option>');
                data.forEach(function (role) {
                    $('#role_id').append(
                        `<option value="${role.roles_id}">${role.roles_name}</option>`);
                });
            },
            error: function () {
                console.error("Failed to load roles");
            }
        });
    }

    function getInpTestReportsData() {

        $.ajax({
            url: 'ajax/inptestreports/getInpTestReports.php',
            method: 'GET',  
            success: function(response) {
                // console.log(response);
                $('#tableData').html(response);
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
            error : function(xhr, status, error) {
                console.error("Error fetching appointment list:", error);
                $('#tableData').html('<p class="text-danger">Failed to load appointment data.</p>');
            }
        });
    }

function getnormalrange(test) {
    $.ajax({
        url: 'ajax/inptestreports/getnormalrange.php',
        method: 'POST',
        data: { test_id: test },
        dataType: 'json',
        success: function(response) {
            console.log(response);                   
            if (response.normal_range) {
                $('#normal_range').val(response.normal_range).prop('disabled', true);  // Set and disable
            } else {
                console.error(response.error);
            }
        },
        error: function(error) {
            console.log(error);  
            alert("Failed to fetch normal range.");              
        }
    });
}


    function savedata() {
        // console.log("Upload button clicked at", new Date().toISOString());

        // Client-side validation
        var files = $('#file_upload')[0].files;
        var organization_id = $('#organizations').val();
        var application_id = $('#appointment_id').val();
        var patient_id = $('#patient_id').val();
        var invNum = $('#inv_num').val();
        var tests = $("#tests").val();

        if (!organization_id || !application_id || !patient_id) {
            Swal.fire('', 'Please fill out all mandatory fields (Organization, Application ID, Patient ID, and File Upload).', 'warning');
            console.log("Validation failed: Missing fields", {
                files: files.length,
                organization_id,
                application_id,
                patient_id
            });
            return;
        }

        var formData = new FormData();
        
        formData.append('organizations', organization_id);
        formData.append('application_id', application_id);
        formData.append('appoint_unicode', patient_id);
        // formData.append('test_name', $('#test_name').val());
        formData.append('tests', $('#tests').val());
        formData.append('test_date', $('#test_date').val());
        formData.append('result', $('#result').val());
        formData.append('normal_range', $('#normal_range').val());
        formData.append('Lab_unit', $('#role_id').val());
        formData.append('lab_technician', $('#lab_technician').val());
        formData.append('remarks', $('#remarks').val());
        formData.append('inv_num', $('#inv_num').val());
        formData.append('role_id', $('#role_id').val());
        formData.append('id', $('#id').val());

        for (var i = 0; i < files.length; i++) {
            formData.append('file_upload[]', files[i]);
        }
        
        //console.log('Form data:', Array.from(formData.entries()));

        $.ajax({
            // url: 'ajax/inptestreports/save_test_report.php',
            url: 'ajax/inptestreports/saveTestReports.php',
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            dataType: 'json',
            success: function (response) {
                console.log("AJAX success response:", response);
                if (response.status === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: response.message,
                        showConfirmButton: true
                    }).then(() => {
                        window.location.href = 'inptestreports.php';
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
                console.error("AJAX error:", status, err);
                console.log("Response text:", xhr.responseText);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'An error occurred while saving the data: ' + err,
                    showConfirmButton: true
                });

            }

        });

    };

    function editTestReports(id, orgId, patientId, applicationId, testName, testDate, result, normalRange, invNum, role, technician, remarks) {
        window.scrollTo(0, 0);
        $("#id").val(id);
        $("#organizations").val(orgId);
        $("#patient_id").val(patientId).trigger('change');
        $("#appointment_id").val(applicationId);
        setTimeout(function() {
            $("#inv_num").val(invNum).trigger('change');
        }, 100);
        setTimeout(function() {
            $("#tests").val(testName);
        }, 200);
        $("#test_date").val(testDate);
        $("#result").val(result);
        $("#normal_range").val(normalRange);
        $("#role_id").val(role).trigger('change');
        setTimeout(function() {
            $("#lab_technician").val(technician).trigger('change');
        }, 200);
        $("#remarks").val(remarks);


        // If you use a modal, open it here, e.g. Bootstrap:
        // $("#editTestReportModal").modal("show");
    }

    function deleteTestReport(id) {
        Swal.fire({
            title: 'Are you sure?',
            text: 'This will delete the test report.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                var callType = 'del';
                $.ajax({
                    url: 'ajax/inptestreports/saveTestReports.php',
                    type: 'POST',
                    data: {
                        id: id,
                        callType: callType,
                    },
                    dataType: 'json',
                    success: function (response) {
                        console.log("AJAX success response:", response);
                        if (response.status === 'success') {
                            Swal.fire({
                                icon: 'success',
                                title: 'Deleted',
                                text: response.message,
                                showConfirmButton: true
                            }).then(() => {
                                window.location.href = 'inptestreports.php';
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
                    error: function (xhr, status, error) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Request Failed',
                            text: 'An error occurred: ' + error,
                            showConfirmButton: true
                        });
                    }
                });
            }
        });
    }



    function loadApplicationIds() {
        const patientId = $('#patient_id').val();
        var orgId = $("#organizations").val();
        // const appSelect = $('#applicationID');
        // appSelect.html('<option value="">Select Application ID</option>');

        if (patientId !== "") {
            $.ajax({
                url: 'ajax/inpvitalsinfo/get_application_ids.php',
                type: 'GET',
                data: { patient_id: patientId ,org_id:orgId },
                dataType: 'json',
                success: function (data) {
                    $('#appointment_id').val(data.appointment_id);
                    $('#appointment_id').prop('readonly', true);
                    // fetchpatientprocedures();
                    getInvestigationNumber();
                },
                error: function (xhr, status, error) {
                    console.error('Error:', error);
                }
            });
        }
    }

    function getInvestigationNumber() {
        var patId = $("#patient_id").val();
        var orgId = $("#organizations").val();
        var appointId = $("#appointment_id").val();

        if(!patId || !orgId || !appointId) {
            alert("Please select Patient ID, Organization, and Application ID first.");
            return;
        }

        $.ajax({
            url: 'ajax/inpvitalsinfo/getInvestigationNumber.php',
            method: 'POST',
            data: {action : '1',  patId: patId, appointId: appointId, orgId: orgId },
            dataType: 'json',
            success: function(response) {                  
                // console.log(response);
                $("#inv_num").find('option:not(:first)').remove();
                if (response.length > 0) {                    
                    response.forEach(function(item) {
                        $("#inv_num").append(
                            `<option value="${item.number}">${item.number}</option>`
                        );
                    });
                } else {                    
                    $("#inv_num").append(
                        `<option value="">No investigation numbers found</option>`
                    );
                }
            },
            error: function(error) {
                console.log("AJAX Error:", error);
            }
        });
    }

    function getTestNames() {
        var investigationNum = $("#inv_num").val();
        var patId = $("#patient_id").val();
        var orgId = $("#organizations").val();
        var appointId = $("#appointment_id").val();

        if(!patId || !orgId || !appointId || !investigationNum) {
            alert("Please select Patient ID, Organization, and Application ID first.");
            return;
        }

        $.ajax({
            url: 'ajax/inpvitalsinfo/getInvestigationNumber.php',
            method: 'POST',
            data: { action : '2', investigationNum: investigationNum, patId: patId, orgId: orgId, appointId: appointId },
            dataType: 'json',
            success: function(response) {
                console.log(response);                   
                var $dropdown = $("#tests");                
                $dropdown.empty();                
                $dropdown.append('<option value="">Select Test</option>');
                
                if (Array.isArray(response)) {
                    response.forEach(function(test) {
                        if (!test.error) { // Make sure it's not an error message
                            $dropdown.append(
                                $('<option></option>')
                                    .attr('value', test.test_id)
                                    .text(test.test_name)
                            );
                        }
                    });
                } else {
                    // Optional: handle case where response is not an array
                    alert("Invalid response received from server.");
                }
            },
            error: function(error) {
                console.log(error);  
                alert("Failed to fetch test names.");              
            }
        });
    }



    var org_id = '<?= $SessionOrgId ?>';

    function checkApplicationId() {
        const appId = $('#appointment_id').val().trim();
        var orgId = $("#organizations").val();
        if (appId === "") {
            alert("Please enter Application ID");
            return;
        }
        $.ajax({
            url: 'ajax/inpvitalsinfo/get_patient_id.php',
            type: 'GET',
            data: { appointment_id: appId,org_id:orgId  },
            success: function (response) {
                if (response.status === 'success') {
                    $('#patient_id').val(response.patient_id).trigger('change');
                    $('#appointment_id').prop('readonly', true);
                    $('#editAppIdBtn').show();
                    $('#patient_id').prop('disabled', false);
                    getInvestigationNumber();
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
        $('#appointment_id').prop('readonly', false).focus();
    }



    var Tests = new Choices('#test_name', {
        removeItemButton: true,
    });

    function loadLabTechniciansByDept(deptId) {
        if (!deptId) {
            return;
        }

        $.ajax({
            url: 'ajax/inptestreports/fetch_lab_technitians.php',
            type: 'POST',
            data: { dept_id: deptId },
            dataType: 'json',
            success: function (response) {
                console.log(response);
                
                $('#lab_technician').empty().append('<option value="">Select Lab Technician</option>');

                if (response.length > 0) {
                    response.forEach(function (staff) {
                        $('#lab_technician').append('<option value="' + staff.staff_id + '">' + staff.fullname + '</option>');
                    });
                } else {
                    $('#lab_technician').append('<option value="">No technicians found</option>');
                }
            },
            error: function (xhr, status, error) {
                console.error("Error loading lab technicians:", error);
            }
        });
    }



    function fetchpatientdetails() {
        var orgId = $("#organizations").val();

        if (orgId) {
            $.ajax({
                url: "ajax/inptestreports/fetchpatientdetails.php",
                method: "GET",
                dataType: "json",
                data: { org_id: orgId },
                success: function (data) {
                    // console.log(data);

                    // Patient ID handling
                    const $patientField = $('#patient_id');
                    if ($patientField.prop('tagName').toLowerCase() === 'select') {
                        $patientField.empty().append('<option value="">Select Patient ID</option>');
                        data.patient_ids.forEach(item => {
                            if (item.patient_id) {
                                $patientField.append(`<option value="${item.patient_id}">${item.patient_id}</option>`);
                            }
                        });
                    }

                    // // Appointment ID handling
                    // const $appointmentField = $('#appointment_id');
                    // if ($appointmentField.prop('tagName').toLowerCase() === 'select') {
                    //     $appointmentField.empty().append('<option value="">Select Application ID</option>');
                    //     data.appointment_ids.forEach(item => {
                    //         if (item.appointment_id) {
                    //             $appointmentField.append(`<option value="${item.appointment_id}">${item.appointment_id}</option>`);
                    //         }
                    //     });
                    // }
                },
                error: function (error) {
                    console.log("AJAX error:", error);
                }
            });
        }
    }

    document.getElementById('file_upload').addEventListener('change', function (event) {
        const files = event.target.files;
        const previewContainer = document.getElementById('previewContainer');
        const fileCountDisplay = document.getElementById('fileCount');

        event.preventDefault();

        // Style the preview container
        Object.assign(previewContainer.style, {
            display: 'flex',
            flexWrap: 'nowrap',
            overflowX: 'auto',
            overflowY: 'hidden',
            width: '70vw',
            boxSizing: 'border-box'
        });

        previewContainer.innerHTML = '';
        fileCountDisplay.textContent = files.length;

        Array.from(files).forEach((file, index) => {
            const reader = new FileReader();
            const fileType = file.type;

            const filePreview = document.createElement('div');
            Object.assign(filePreview.style, {
                flex: '0 0 auto',
                width: '200px',
                boxSizing: 'border-box',
                marginRight: '10px',
                padding: '10px',
                border: '1px solid #ccc',
                borderRadius: '10px',
                textAlign: 'center',
                backgroundColor: '#f9f9f9'
            });

            const label = document.createElement('p');
            label.textContent = `File ${index + 1}: ${file.name}`;
            Object.assign(label.style, {
                fontSize: '12px',
                fontWeight: 'bold'
            });
            filePreview.appendChild(label);

            reader.onload = function (e) {
                if (fileType.startsWith('image/')) {
                    const img = document.createElement('img');
                    img.src = e.target.result;
                    img.style.maxWidth = '180px';
                    img.style.height = 'auto';
                    filePreview.appendChild(img);
                } else if (fileType === 'application/pdf') {
                    const iframe = document.createElement('iframe');
                    iframe.src = e.target.result;
                    iframe.style.width = '180px';
                    iframe.style.height = '250px';
                    iframe.style.border = 'none';
                    filePreview.appendChild(iframe);
                } else if (fileType.startsWith('text/')) {
                    const pre = document.createElement('pre');
                    pre.textContent = e.target.result;
                    Object.assign(pre.style, {
                        maxHeight: '200px',
                        overflowY: 'auto',
                        textAlign: 'left',
                        backgroundColor: '#f4f4f4',
                        padding: '5px',
                        fontSize: '12px'
                    });
                    filePreview.appendChild(pre);
                } else {
                    const info = document.createElement('p');
                    info.innerHTML = `No preview available for this file.<br/>Name: ${file.name}`;
                    filePreview.appendChild(info);
                }
            };

            if (fileType.startsWith('text/')) {
                reader.readAsText(file);
            } else {
                reader.readAsDataURL(file);
            }

            previewContainer.appendChild(filePreview);
        });
    });
</script>