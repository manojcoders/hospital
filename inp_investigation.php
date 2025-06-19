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



</style>

<!-- Main Content -->
<div class="main-content">
    <section class="section">
        <ul class="breadcrumb breadcrumb-style ">
            <li class="breadcrumb-item">
                <h4 class="page-title m-b-0">Patient Investigation</h4>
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
            <li class="breadcrumb-item">IP Doctor Portal</li>
            <li class="breadcrumb-item">Add & Modify Investigation</li>
        </ul>
        <!-- {   body  } -->
        <div class="col-12 col-md-12 col-lg-12">
            <div class="tab-content" id="pills-tabContent">
                <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab" tabindex="0">
                    <div class="card">
                        <div class="card-header">
                            <h4>Patient Investigation </h4>
                        </div>
                        <form method="POST" id="investagiationFrom" enctype="multipart/form-data" class="">
                            <input type="hidden" id="investigation_id" name="investigation_id">
                            <div class="card-body">
                                <div class="row">
                                    <?php

                                    if ($SessionUserId == "1" && $SessionRoleId == "1") {
                                    ?>
                                        <div class="form-group col-lg-3 col-sm-12">
                                            <label for="Organization" class="Organization"> Organization <span
                                                    class="text-danger">*</span></label>
                                            <select class="form-control form-select" name="organizations" id="organizations" onchange="fetchPatientdId(); gettests();loadDepartments();">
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
                                    <?php
                                    } else {
                                    ?>
                                        <input type="hidden" name="organizations" id="organizations" value="<?php echo $_SESSION['org_id']; ?>" />

                                    <?php
                                    }
                                    ?>
                                    <div class="form-group col-lg-3 col-sm-12">
                                        <label for="patient_id">Patient ID <span class="text-danger">*</span></label>
                                        <select class="form-control form-select select2" name="patient_id" id="patient_id" style="width: 100%;" onchange="loadApplicationIds()">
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
                                        <label for="application_id">Application Number <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <input type="text" class="form-control" name="application_id" id="application_id" placeholder="Enter Application ID">
                                            <button type="button" class="btn btn-outline-secondary" onclick="enableAppIdEdit()" id="editAppIdBtn"><i class="fa fa-edit"></i>
                                            </button>
                                            <button type="button" class="btn btn-primary" onclick="checkApplicationId()"><i class="bi bi-check2-circle"></i></button>

                                        </div>
                                    </div>
                                    <div class="form-group col-lg-3 col-sm-12">
                                        <label for="inv_id">Investigation ID<span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="inv_id" name="inv_id" placeholder="" readonly>
                                        <input type="hidden" name="inv_id_val" id="inv_id_val"> <!-- Add this line -->
                                    </div>
                                    <div class="row">

                                        <!-- <div class="form-group col-lg-4 col-sm-12">
                                        <label for="patient_name">Department Name<span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <div class="input-group">
                                                <select id="department_name" name="department_name" class="form-control">
                                                    <option value="">Select Department</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div> -->
                                        <div class="form-group col-lg-4 col-sm-12">
                                            <label for="">Test Name <span class="text-danger">*</span></label>
                                            <select class="form-control form-select select2" name="test_id" id="test_name">
                                                <option value="">Select Test Name</option>
                                                
                                            </select>
                                        </div>
                                        <div class="form-group col-lg-3 col-sm-12">
                                            <label for="">Charges <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="charge" id="charge" readonly>
                                        </div>
                                        <div class="form-group col-lg-1 col-sm-12 mt-4">
                                            <a href="javascript:void(0)" id="addButton" class="adding-medicine float-end btn btn-primary Pule"><i class=" fas fa-plus"></i></a>
                                        </div>
                                        <div class="row">
                                            <div class="form-group col-lg-12 col-sm-12">

                                                <div class="" id="medicineTableWrapper"></div>

                                            </div>

                                        </div>
                                        <div class="row">
                                            <div class="form-group col-lg-4 col-sm-12">
                                                <label for="patient_name">Department Name<span class="text-danger">*</span></label>
                                                <div class="input-group">
                                                    <div class="input-group">
                                                        <select id="department_name" name="department_name" class="form-control form-select select2">
                                                            <option value="">Select Department</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group col-lg-4 col-sm-12">
                                                <label for="">Prescribed By <span class="text-danger">*</span></label>
                                                <select class="form-control form-select select2" name="prescribed_by" id="prescribed_by">
                                                    <option value="">Select Doctor</option>
                                                </select>
                                            </div>

                                            <div class="form-group col-lg-4 col-sm-12">
                                                <label for="">Remarks</label>
                                                <textarea class="form-control" name="remarks" id="remarks"></textarea>
                                            </div>
                                            <div class="card-footer text-center">
                                                <button class="btn btn-primary" name="submitBtn" id="submitBtn" value="">Submit</button>
                                            </div>
                        </form>
                    </div>
                </div>
            </div>
    </section>
    <div class="card">
        <div class="card-header">
            <h4>Patient Investigation List</h4>
        </div>
        <div class="card-body" id="showMenusData">
            <div class="col-12 col-md-12 table-responsive">

            </div>
        </div>
    </div>
</div>
<form action="" method="POST" id="deleteFormId">
    <input type="hidden" name="deleteID" id="deleteID" value="" />
</form>
</div>

<!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/gh/bbbootstrap/libraries@main/choices.min.js"></script> -->

<?php require_once("ajax/footer.php") ?>
<script>
    $(document).ready(function() {
        $('.form-select').val('').trigger('change');

        //  fetchPatientdId();
        GetRoomAllocation();
        //  editPatientAllocation();
        loadDoctorsByDepartment();
        gettests();

        loadDepartments();

    });

    // Generate new investigation ID with date prefix
function getInvestigationUnicode() {
    var orgId = $("#organizations").val();
    $.ajax({
        url: 'ajax/investigation/getInvestigationId.php',
        method: 'POST',
        data: { orgId: orgId },
        success: function(response) {
            try {
                var data = typeof response === 'string' ? JSON.parse(response) : response;
                if(data.status === 'success') {
                    $("#inv_id").val(data.inv_id);
                    $("#inv_id_val").val(data.inv_id_val);
                } else {
                    console.error(data.message);
                    generateLocalInvestigationId();
                }
            } catch (e) {
                console.error("Error parsing response:", e);
                generateLocalInvestigationId();
            }
        },
        error: function(error) {
            console.log("AJAX error:", error);
            generateLocalInvestigationId();
        }
    });
}

// Fallback local ID generation with date
function generateLocalInvestigationId() {
    var now = new Date();
    var day = String(now.getDate()).padStart(2, '0');
    var month = String(now.getMonth() + 1).padStart(2, '0');
    var year = String(now.getFullYear()).slice(-2);
    var datePrefix = day + month + year;
    var randomNum = Math.floor(1 + Math.random() * 9999);
    
    $("#inv_id").val("INV" + datePrefix + String(randomNum).padStart(4, '0'));
    $("#inv_id_val").val(randomNum);
    console.warn("Using locally generated investigation ID");
}

// Check for existing investigation when patient/application changes
function checkExistingInvestigation() {
    var patientId = $("#patient_id").val();
    var applicationId = $("#application_id").val();
    var orgId = $("#organizations").val();
    
    if(!patientId || !applicationId) return;

    $.ajax({
        url: 'ajax/investigation/getExistingInvestigationId.php',
        method: 'POST',
        data: { 
            orgId: orgId,
            patientId: patientId,
            applicationId: applicationId
        },
        dataType: 'json',
        success: function(response) {
            if(response.status === 'success') {
                $("#inv_id").val(response.inv_id);
                $("#inv_id_val").val(response.inv_id_val);
            } else {
                getInvestigationUnicode();
            }
        },
        error: function(error) {
            console.log(error);
            getInvestigationUnicode();
        }
    });
}

// Initialize on page load
$(document).ready(function() {
    // Generate ID on page load
    getInvestigationUnicode();
    
    // Check for existing when organization changes
    $("#organizations").change(function() {
        getInvestigationUnicode();
    });
    
    // Check for existing when patient/application changes
    $("#patient_id, #application_id").change(function() {
        checkExistingInvestigation();
    });
});
    let medicineArray = [];
    let tableCreated = false;
    let editingIndex = null;







    $(document).on('click', '.adding-medicine', function() {
    let testId = $('#test_name').val().trim(); // Get the test ID
    let testName = $('#test_name option:selected').text().trim(); // Get the test name from selected option
    let charge = $('#charge').val().trim();

    if (!testId || !charge) {
        Swal.fire({
            text: 'Please fill all fields before adding.',
            confirmButtonText: 'OK'
        });
        return;
    }

    if (isNaN(charge) || Number(charge) <= 0) {
        Swal.fire({
            text: 'Charge must be a positive number.',
            confirmButtonText: 'OK'
        });
        return;
    }

    // Check for duplicate test ID in medicineArray except current editingIndex
    let duplicateCheck = medicineArray.some((med, idx) => med.test_id === testId && idx !== editingIndex);
    if (duplicateCheck) {
        Swal.fire({
            text: 'This test is already added.',
            confirmButtonText: 'OK'
        });
        return;
    }

    const medData = {
        test_id: testId,      // Store the test ID
        test_name: testName,  // Store the test name
        charge: charge
    };

    // Rest of the function remains the same...
    if (editingIndex !== null) {
        if (medicineArray[editingIndex] && medicineArray[editingIndex].investigation_id) {
            medData.investigation_id = medicineArray[editingIndex].investigation_id;
        }
        medicineArray[editingIndex] = medData;
        editingIndex = null;
    } else {
        medicineArray.push(medData);
        rebuildTable();
        $('#test_name').val('').trigger('change'); // reset test dropdown
    }
        if (!tableCreated) {
            let table = $('<div id="investigationTableDiv"><table id="medicineTable"></table></div>').css({
                'font-size': '12px',
                'width': '100%',
                'border-collapse': 'collapse',
                'border': '1px solid #ccc',
                'margin-top': '10px'
            });

            let thead = $('<thead></thead>').append(
                $('<tr></tr>').append(
                    $('<th>S.No</th>'),
                    $('<th>Test Name</th>'),
                    $('<th>Charge</th>'),
                    $('<th>Action</th>')
                )
            );

            thead.find('th').css({
                'padding': '8px',
                'border': '1px solid #ddd',
                'background': 'lightblue',
                'text-align': 'center',
                'font-weight': 'bold'
            });

            let tbody = $('<tbody></tbody>').css({
                'padding': '2px',
                'margin': '0'
            });

            table.append(thead).append(tbody);
            $('#medicineTableWrapper').append(table);
            tableCreated = true;
        }

        rebuildTable();

        $('#test_name, #charge').val('');
        toggleMedSpans();
    });

    function loadApplicationIds() {
        const patientId = $('#patient_id').val();
        // const appSelect = $('#applicationID');
        // appSelect.html('<option value="">Select Application ID</option>');

        if (patientId !== "") {
            $.ajax({
                url: 'ajax/inpvitalsinfo/get_application_ids.php',
                type: 'GET',
                data: {
                    patient_id: patientId
                },
                dataType: 'json',
                success: function(data) {
                    $('#application_id').val(data.appointment_id);
                    $('#application_id').prop('readonly', true);
                    // fetchpatientprocedures();
                },
                error: function(xhr, status, error) {
                    console.error('Error:', error);
                }
            });
        }
    }
    var org_id = '<?= $SessionOrgId ?>';

    function checkApplicationId() {
        const appId = $('#application_id').val().trim();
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
                if (response.status === 'success') {
                    $('#patient_id').val(response.patient_id).trigger('change');
                    $('#application_id').prop('readonly', true);
                    $('#editAppIdBtn').show();
                    $('#patient_id').prop('disabled', false);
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
        $('#application_id').prop('readonly', false).focus();
    }

    function rebuildTable() {
        // Remove table if no data
        if (medicineArray.length === 0) {
            $('#medicineTable').remove();
            tableCreated = false;
            return;
        }

        // If not created, make full table with headers
        if (!tableCreated) {
            let table = $('<table id="medicineTable"></table>').css({
                'width': '100%',
                'border-collapse': 'collapse',
                'margin-top': '10px',
                'font-size': '13px'
            });

            let thead = $('<thead></thead>').append(
                $('<tr></tr>').append(
                    $('<th>S.No</th>'),
                    $('<th>Test Name</th>'),
                    $('<th>Charge</th>'),
                    $('<th>Action</th>')
                )
            );

            thead.find('th').css({
                'padding': '8px',
                'border': '1px solid #ccc',
                'background': 'lightblue',
                'text-align': 'center',
                'font-weight': 'bold'
            });

            let tbody = $('<tbody></tbody>');

            table.append(thead).append(tbody);
            $('#medicineTableWrapper').html(table);
            tableCreated = true;
        }

        // Build rows
        let tbody = $('#medicineTable tbody');
        tbody.empty();

        medicineArray.forEach((data, index) => {
            let row = $('<tr></tr>');

            row.append($('<td></td>').text(index + 1));
            row.append($('<td></td>').text(data.test_name));
            row.append($('<td></td>').text(data.charge));

            row.children('td').css({
                'padding': '6px 8px',
                'border': '1px solid #ccc',
                'text-align': 'center'
            });

            const actionTd = $('<td></td>').css({
                'text-align': 'center',
                'border': '1px solid #ccc',
                'padding': '6px 8px'
            });

            const editIcon = $('<i class="fas fa-edit edit-btn" title="Edit"></i>').css({
                'cursor': 'pointer',
                'margin-right': '10px',
                'color': '#007bff',
                'font-size': '14px'
            }).data('index', index);

            const deleteIcon = $('<i class="fas fa-trash delete-btn" title="Delete"></i>').css({
                'cursor': 'pointer',
                'color': '#dc3545',
                'font-size': '14px'
            }).data('index', index);

            actionTd.append(editIcon).append(deleteIcon);
            row.append(actionTd);

            tbody.append(row);
        });
    }
    $(document).on('click', '.delete-btn', function() {

        const index = $(this).data('index');
        medicineArray.splice(index, 1);
        rebuildTable();
        toggleMedSpans();

        if (medicineArray.length === 0) {
            $('#medicineTable').remove();
            tableCreated = false;
        }
    });

    $(document).on('click', '.edit-btn', function() {
        const index = $(this).data('index');
        const data = medicineArray[index];

        $('#test_name').val(data.test_name); // Updated to match new key
        $('#charge').val(data.charge);

        editingIndex = index; // Set editing index for update
    });

    function toggleMedSpans() {
        // Add your optional logic here if needed
    }



    // {   sumit data insert }


    $(document).on('submit', '#investagiationFrom', function(e) {
    e.preventDefault();

    // Mandatory Fields Validation
    let organization = $('#organizations').val();
    let patientId = $('#patient_id').val();
    let applicationId = $('#application_id').val();
    let invId = $('#inv_id').val();
    let department = $('#department_name').val();
    let prescribedBy = $('#prescribed_by').val();

    let investigationId = $('#investigation_id').val(); // If present => Update Mode
    let testName = $('#test_name').val();

    // Validate mandatory fields
    if (!organization || !patientId || !applicationId || !invId || !department || !prescribedBy) {
        Swal.fire('Warning', 'Please fill all the mandatory fields.', 'warning');
        return;
    }

    if (investigationId) {
        // Update mode – validate single test selection
        if (!testName) {
            Swal.fire('Warning', 'Please select a test.', 'warning');
            return;
        }
    } else {
        // Insert mode – validate test array
        if (!medicineArray.length) {
            Swal.fire('Warning', 'Please add at least one test.', 'warning');
            return;
        }
    }

    let formData = new FormData(this);

    if (investigationId) {
        // Update mode – only one test
        formData.append('test_name', testName); // Store test ID
    } else {
        // Insert mode – multiple tests
        const testIds = medicineArray.map(med => med.test_id).join(',');
        formData.append('test_name', testIds); // Send IDs in field named 'test_name'
    }

    $.ajax({
        url: 'ajax/investigation/invinsert.php',
        type: 'POST',
        data: formData,
        contentType: false,
        processData: false,
        dataType: 'json',
        success: function(response) {
            if (response.status === 'success') {
                Swal.fire('Success', response.message, 'success').then(() => {
            resetInvestigationForm();
        });
            } else {
                Swal.fire('Error', response.message, 'error');
            }
        },
        error: function(xhr, status, error) {
            Swal.fire('Error', 'AJAX failed: ' + error, 'error');
        }
    });
});
    // { feteching for application id and patient id}
    function fetchPatientdId() {
        var orgId = $("#organizations").val(); // Get organization ID

        $.ajax({
            url: "ajax/patientinve/bedfeteching.php",
            method: "GET",
            dataType: "json",
            data: {
                org_id: orgId
            },
            success: function(data) {
                // console.log(data);
                const patientIdSelect = $("#patient_id");
                const applicationIdInput = $("#application_id");

                patientIdSelect.empty().append('<option value="">Select Patient ID</option>');
                applicationIdInput.val('');

                data.forEach(function(item) {
                    patientIdSelect.append(
                        `<option value="${item.patient_id}" data-appid="${item.appointment_id}">
                            ${item.patient_id}
                        </option>`
                    );
                });

                patientIdSelect.off('change').on('change', function() {
                    const selectedOption = $(this).find("option:selected");
                    const appId = selectedOption.data("appid") || '';
                    applicationIdInput.val(appId);
                });
            },
            error: function(xhr, status, error) {
                console.error("Error fetching patient data: ", error);
            }
        });
    }


    function GetRoomAllocation() {
        $.ajax({
            url: 'ajax/investigation/getdata.php',
            type: 'GET',
            success: function(data) {
                // console.log(data);
                var org_id = '<?= $SessionOrgId ?>';
                if (data) {
                    $("#showMenusData").html(data);
                    document.getElementById("investagiationFrom").reset();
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
    // { delete functionality}
    function deleteRoomAllocation(investigation_id, patient_id, org_id) {
        if (!investigation_id) {
            Swal.fire('Error', 'Invalid Room ID.', 'error');
            return;
        }

        Swal.fire({
            title: 'Are you sure?',
            text: `Do you want to delete room allocation: "${investigation_id}"?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: 'ajax/investigation/invdelete.php',
                    type: 'POST',
                    data: {
                        investigation_id: investigation_id,
                        org_id: org_id
                    },
                    success: function(response) {
                        response = response.trim();
                        // console.log("Server Response:", response);  

                        if (response === '1') {
                            Swal.fire('Deleted!', 'Room allocation has been deleted.', 'success')
                                .then(() => location.reload());
                        } else if (response === 'NO_ROWS_AFFECTED') {
                            Swal.fire('Warning', 'No matching record found or already deleted.', 'warning');
                        } else if (response.startsWith("SQL_ERROR")) {
                            Swal.fire('Error', 'Database error: ' + response, 'error');
                        } else if (response === 'DB_CONN_ERROR') {
                            Swal.fire('Error', 'Database connection failed.', 'error');
                        } else {
                            Swal.fire('Error', 'Unexpected response: ' + response, 'error');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error("AJAX Error:", status, error);
                        Swal.fire('Error', 'AJAX request failed.', 'error');
                    }
                });
            }
        });
    }


    var allTests = [];

    function gettests() {
        $.ajax({
            url: 'ajax/investigation/getTests.php',
            type: 'GET',
            dataType: 'json',
            success: function(data) {
                console.log("Fetched test list:", data); 
                allTests = data;
                var options = '<option value="">Select Test Name</option>';
                data.forEach(function(test) {
                    options += `<option value="${test.test_id}">${test.test_name}</option>`;
                });
                $('#test_name').html(options).trigger('change'); // Important to trigger change for select2
            },
            error: function(err) {
                console.error("Error fetching tests:", err);
            }
        });
    }

    $(document).ready(function() {
        gettests(); // ✅ Load tests when page is ready

        // ✅ Charges auto-fill on change
        $('#test_name').on('change', function() {
            var selectedTestName = $(this).val();
            var selectedTest = allTests.find(t => t.test_id == selectedTestName);
            if (selectedTest) {
                $('#charge').val(selectedTest.test_price);
            } else {
                $('#charge').val('');
            }
        });
    });
    $(document).ready(function() {
        $('#department_name').on('change', function() {
            const selectedDept = $(this).val();
            console.log("Selected Dept:", selectedDept);

            if (selectedDept) {
                loadDoctorsByDepartment(); // ✅ only call when selected
            } else {
                $('#prescribed_by').html('<option value="">Select Doctor</option>');
            }
        });
    });

    function loadDepartments(selectedDeptName = null) {
        var orgId = $("#organizations").val();

        $.ajax({
            url: 'ajax/investigation/departmentfetechingdata.php',
            type: 'GET',
            dataType: 'json',
            data: {
                orgId: orgId
            },
            success: function(data) {
                console.log("Departments loaded:", data);

                let options = '<option value="">Select Department</option>';

                if (data.error) {
                    options += `<option disabled>Error loading departments</option>`;
                } else if (data.length === 0) {
                    options += `<option disabled>No departments found</option>`;
                } else {
                    $.each(data, function(index, dept) {
                        let selected = (dept.departmentName === selectedDeptName) ? 'selected' : '';
                        options += `<option value="${dept.dept_id}" ${selected}>${dept.departmentName}</option>`;
                    });
                }

                $('#department_name').html(options);
            },
            error: function(xhr, status, error) {
                console.error("AJAX error loading departments:", error);
                $('#department_name').html('<option disabled>Error loading departments</option>');
            }
        });
    }

    function loadDoctorsByDepartment(selectedDoctor = null) {
        var orgId = $("#organizations").val();
        var department = $("#department_name").val();

        $.ajax({
            url: 'ajax/investigation/doctorfeteching.php',
            type: 'POST',
            dataType: 'json',
            data: {
                orgId: orgId,
                departments: department
            },
            success: function(data) {
                console.log("Sending to PHP → orgId:", orgId, "department:", department); // <== Add this
                console.log("Doctors loaded:", data);

                let options = '<option value="">Select Doctor</option>';

                if (data.error) {
                    options += `<option disabled>Error loading doctors</option>`;
                } else if (data.length === 0) {
                    options += `<option disabled>No doctors found</option>`;
                } else {
                    $.each(data, function(index, doc) {
                        options += `<option value="${doc.doc_id}">${doc.doctor_name}</option>`;
                    });
                }

                $('#prescribed_by').html(options);
                if (selectedDoctor) {
                    $('#prescribed_by').val(selectedDoctor).trigger('change');
                }
            },
            error: function(xhr, status, error) {
                console.error("AJAX error loading doctors:", error);
                $('#prescribed_by').html('<option disabled>Error loading doctors</option>');
            }
        });
    }
</script>
<script>
    function editPatientInvestigation(
    investigation_id, patient_id, application_id, department_name,
    test_name, charge, prescribed_by, remarks, inv_id, inv_id_val
) {
    $('#investigation_id').val(investigation_id);
    $('#patient_id').val(patient_id).trigger("change"); // ✅ fix
    $('#application_id').val(application_id);
    $('#department_name').val(department_name).trigger("change");
    $('#test_name').val(test_name).trigger("change");
    $('#charge').val(charge);
   
    $('#remarks').val(remarks);
    $('#inv_id').val(inv_id);
    $('#inv_id_val').val(inv_id_val);

    // loadPrescribedBy(orgId); 
    loadDoctorsByDepartment(prescribed_by);
    setTimeout(() => {
        $('#prescribed_by').val(prescribed_by).trigger('change');
    }, 500); 
}
    function resetInvestigationForm() {
        $('#investagiationFrom')[0].reset();
        $('#test_name, #prescribed_by').val('').trigger('change');
        medicineArray = [];
        rebuildTable();
        $('#addButton').show();
        $('#investigation_id').val('');
    }

    
</script>