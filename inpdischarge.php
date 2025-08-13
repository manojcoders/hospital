<?php
require_once("ajax/header.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];

// Get values from URL if they exist
$appointRegisterId = isset($_GET['appointRegisterId']) ? $_GET['appointRegisterId'] : '';
$patient_id = isset($_GET['patient_id']) ? $_GET['patient_id'] : '';
// $orgId = isset($_GET['orgId']) ? $_GET['orgId'] : '';

// If orgId is provided in URL, override session orgId
if (!empty($orgId)) {
    $SessionOrgId = $orgId;
}

$query = "SELECT appointment_id, patient_id 
          FROM inp_patient_registration
          WHERE org_id = $SessionOrgId AND status1 = '1'";

$result = mysqli_query($conn, $query);
$registrationData = mysqli_fetch_assoc($result);

// Fetch all appointment IDs and patient IDs for dropdowns
$appointmentList = [];
$patientList = [];

    
    //     $getAppointments = mysqli_query($conn, "SELECT DISTINCT appointment_id FROM inp_patient_registration WHERE org_id = $SessionOrgId AND status1 = '1'");
    //     while ($row = mysqli_fetch_assoc($getAppointments)) {
    //         $appointmentList[] = $row;
    // }
  
    //     $getPatients = mysqli_query($conn, "SELECT DISTINCT patient_id FROM inp_patient_registration WHERE org_id = $SessionOrgId AND status1 = '1'");
    // while ($row = mysqli_fetch_assoc($getPatients)) {
    //     $patientList[] = $row;
    // }
    
?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/bbbootstrap/libraries@main/choices.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<style>
    #refered_hospital_name_container {
        display: none;
    }
    .non-refer-field {
    }
    .readonly-field {
        background-color: #e9ecef;
        cursor: not-allowed;
    }
</style>

<div class="main-content">
    <section class="section">
        <ul class="breadcrumb breadcrumb-style ">
            <li class="breadcrumb-item">
                <h4 class="page-title m-b-0">IP Discharge</h4>
            </li>
            <li class="breadcrumb-item">
                <a href="dashboard.php">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-home">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                        <polyline points="9 22 9 12 15 12 15 22"></polyline>
                    </svg>
                </a>
            </li>
            <li class="breadcrumb-item active">IP Doctor Portal</li>
            <li class="breadcrumb-item active">Patient Discharge</li>
        </ul>

        <div class="card">
            <div class="card-header">
                <h4>Patient Discharge</h4>
            </div>
            <div class="card-body">
                <form id="FormId" class="needs-validation" novalidate>
                    <!-- Organization Section (for admin only) -->
                    <?php if($SessionUserId == "1" && $SessionRoleId=="1"): ?>
                        <div class="row mb-4">
                            <div class="col-4">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="form-group">
                                            <label for="organizations" class="form-label">Organization <span class="text-danger">*</span></label>
                                            <select class="form-select organizations" name="organizations" onchange="loadPatientIds()" id="organizations" <?= !empty($orgId) ? 'disabled' : '' ?>>
                                                <option value="">Select Organization</option>
                                                <?php
                                                $GetOrganization=mysqli_query($conn, "SELECT org_id, organization_name FROM organization WHERE status='1' ORDER BY org_id ASC") or die(mysqli_error($conn));
                                                while($ResOrganization=mysqli_fetch_object($GetOrganization)){
                                                ?>
                                                    <option value="<?= $ResOrganization->org_id?>" <?= ($SessionOrgId == $ResOrganization->org_id) ? 'selected' : '' ?>><?= $ResOrganization->organization_name?></option>
                                                <?php } ?>
                                            </select>
                                            <?php if (!empty($orgId)): ?>
                                                <input type="hidden" name="organizations" id="organizations" value="<?= $orgId ?>">
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php else: ?>
                        <input type="hidden" name="organizations" id="organizations" value="<?= $SessionOrgId ?>">
                    <?php endif; ?>

                    <!-- Patient Information Section -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="card h-100">
                                <div class="card-body">
                                    <h5 class="card-title">Patient Information</h5>
                                    <input type="hidden" name="id" id="id" value="">
                                    
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label for="PatientID" class="form-label">Patient ID <span class="text-danger">*</span></label>
                                            <select class="form-control form-select select2" name="patient_id" id="patient_id" style="width: 100%;" onchange="loadApplicationIds()">
                                                <option value="">Select Patient ID</option>
                                                <!-- <?php
                                                $GetPatientId = mysqli_query($conn, "
                                                    SELECT DISTINCT patient_id 
                                                    FROM inp_patient_registration 
                                                    WHERE status1 = '1' 
                                                    ORDER BY patient_registration_id DESC
                                                ") or die(mysqli_error($conn));
                                                while ($ResPatientId = mysqli_fetch_object($GetPatientId)) {
                                                ?>
                                                    <option value="<?= $ResPatientId->patient_id ?>"><?= $ResPatientId->patient_id ?></option>
                                                <?php } ?> -->
                                            </select>
                                        </div>
                                        
                                        <div class="col-md-6">
                                            <label for="applicationID" class="form-label">Application Number <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <input type="text" class="form-control" name="application_id" id="application_id" placeholder="Enter Application ID">
                                                <button type="button" class="btn btn-outline-secondary" onclick="enableAppIdEdit()" id="editAppIdBtn">
                                                    <i class="fa fa-edit"></i>
                                                </button>
                                                <button type="button" class="btn btn-primary" onclick="checkApplicationId()">
                                                    <i class="bi bi-check2-circle"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="card h-100">
                                <div class="card-body">
                                    <h5 class="card-title">Referral Information</h5>
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label d-block">Refer to Another Hospital</label>
                                            <div class="btn-group w-100" role="group">
                                                <button type="button" class="btn btn-primary" id="referHospitalBtn">Refer</button>
                                            </div>
                                            <input type="hidden" name="refer_to_another_hospital" id="refer_to_another_hospital" value="false">
                                        </div>
                                        
                                        <div class="col-md-6" id="refered_hospital_name_container">
                                            <label for="refered_hospital_name" class="form-label">Referred Hospital Name</label>
                                            <input type="text" class="form-control" name="refered_hospital_name" id="refered_hospital_name">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Dates Section -->
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title">Dates</h5>
                                    <div class="row g-3">
                                        <div class="col-md-3 col-sm-6">
                                            <label for="discharge_date" class="form-label">
                                                <i class="fas fa-calendar-days me-2"></i>Discharge Date & Time <span class="text-danger">*</span>
                                            </label>
                                            <input type="datetime-local" class="form-control" name="discharge_date" id="discharge_date" 
                                                onchange="validateFollowUpDate()"required>
                                        </div>
                                        <input type="hidden"  id="underscheme" name="underscheme" value="">
                                        <div class="col-md-3 col-sm-6">
                                            <label for="follow_up_date" class="form-label">
                                                <i class="fas fa-calendar-days me-2"></i>Follow-Up Date
                                            </label>
                                            <input type="date" class="form-control" name="follow_up_date" id="follow_up_date" 
                                                onchange="validateFollowUpDate()">
                                        </div>
                                        <div id="schemebaseddiv1" class="col-md-6"> 
                                            <div class="row">                                        
                                                <div class="col-md-6 col-sm-12">
                                                    <label for="scheme_processed_date" class="form-label">
                                                        <i class="fas fa-calendar-check me-2"></i>Scheme Approval Date
                                                    </label>
                                                    <input type="date" class="form-control" name="scheme_processed_date" id="scheme_processed_date">
                                                </div>
                                                
                                                <div class="col-md-6 col-sm-12">
                                                    <label for="scheme_bill_status" class="form-label">
                                                        <i class="fas fa-check-circle me-2"></i>Scheme Approval Status
                                                    </label>
                                                    <select class="form-select" name="scheme_bill_status" id="scheme_bill_status" required>
                                                        <option value="">Select Status</option>
                                                        <option value="yes">Yes</option>
                                                        <option value="no">No</option>
                                                        <option value="No Scheme">No Scheme</option>
                                                    </select>
                                                </div>
                                            </div> 
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Medical Information Section -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="card h-100">
                                <div class="card-body">
                                    <h5 class="card-title">Medical Information</h5>
                                    <div class="form-group col-lg-12 col-sm-12">
                                      <!-- <i class="material-icons">local_hospital</i>   -->
                                       <label for="department_name" > 
                                               
                                            Departments <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                           
                                            <select class="form-control form-select select2" name="department_name" id="department_name" onchange="GetDateByDoctorName()">
                                                <option value=""> Select Departments</option>
                                                <?php
                                                if($SessionUserId == "1" && $SessionRoleId == "1"){
                                                    $getMenus = mysqli_query($conn,"SELECT * FROM department WHERE status='1' ORDER BY dept_id DESC") or die(mysqli_error($conn));
                                                } else {
                                                    $getMenus = mysqli_query($conn,"SELECT * FROM department WHERE status='1' AND org_id='$SessionOrgId' ORDER BY dept_id DESC") or die(mysqli_error($conn));
                                                }
                                                while ($resMenus = mysqli_fetch_object($getMenus)) {
                                                ?>
                                                    <option value="<?=$resMenus->dept_id?>"><?=$resMenus->departmentName?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="form-group col-lg-12 col-sm-12">
                                        <label for="doctor_name">Doctor Name <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <select class="form-control form-select select2 " name="doctor_name" id="doctor_name">
                                            </select>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="treatment_summary" class="form-label">
                                            <i class="fas fa-notes-medical me-2"></i>Treatment Summary
                                        </label>
                                        <textarea class="form-control" name="treatment_summary" id="treatment_summary" rows="4"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="card h-100">
                                <div class="card-body">
                                    <h5 class="card-title">Approvals & Remarks</h5>
                                    
                                    <div class="row mb-3">
                                        <div class="col-md-6 mb-3 mb-md-0">
                                            <label class="form-label d-block">Doctor Approval</label>
                                            <div class="btn-group w-100" role="group">
                                                <button type="button" class="btn btn-warning" id="doctor_approval_btn">Pending</button>
                                            </div>
                                            <input type="hidden" name="doctor_approval" id="doctor_approval" value="false">
                                        </div>
                                        
                                        <div id="schemebaseddiv2" class="col-md-6">
                                            <label class="form-label d-block">Insurance Team Approval</label>
                                            <div class="btn-group w-100" role="group">
                                                <button type="button" class="btn btn-warning" id="insurance_approval_btn">Pending</button>
                                            </div>
                                            <input type="hidden" name="insurance_team_approval" id="insurance_team_approval" value="false">
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="remarks" class="form-label">Follow-up Instructions</label>
                                        <textarea class="form-control" name="follow_up_instructions" id="follow_up_instructions" rows="4"></textarea>
                                    </div>

                                    <div class="mb-3">
                                        <label for="remarks" class="form-label">Remarks</label>
                                        <textarea class="form-control" name="remarks" id="remarks" rows="1"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="row justify-content-center">
                        <div class="col-auto">
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-lg" id="submit_btn">
                                    Discharge
                                </button>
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
                        <h4>In-Patient Scehemes List</h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive" id="showMenusData">
                            <div id="tableExport_wrapper" class="dataTables_wrapper container-fluid dt-bootstrap4 no-footer"></div>
                        </div>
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
  
  $(document).ready(function() {
    initializeToggleButtons();
    setupReferButton();
    setupFormSubmission();
    getDischargeData();
    const orgId = $('#organizations').val();
    if (orgId && orgId !== "0") {
        loadPatientIds();
    }
});
  

// Set current date as default for discharge date
function setDefaultDischargeDate() {
    $('#discharge_date').val(new Date().toISOString().split('T')[0]);
}

// Setup toggle buttons for approvals
function setupToggleButton(buttonId, hiddenInputId, labelOn = "Approved", labelOff = "Pending") {
    const btn = document.getElementById(buttonId);
    const input = document.getElementById(hiddenInputId);

    // Store original class only once
    if (!btn.dataset.originalClass) {
        btn.dataset.originalClass = [...btn.classList].find(c => c.startsWith("btn-") && c !== "btn-success") || "btn-warning";
    }

    // Set initial state based on input value
    if (input.value === "true") {
        btn.classList.remove(btn.dataset.originalClass);
        btn.classList.add("btn-success");
        btn.textContent = labelOn;
    } else {
        btn.classList.remove("btn-success");
        btn.classList.add(btn.dataset.originalClass);
        btn.textContent = labelOff;
    }

    btn.addEventListener("click", function () {
        const isApproved = btn.classList.contains("btn-success");

        if (isApproved) {
            // Revert to original color
            btn.classList.remove("btn-success");
            btn.classList.add(btn.dataset.originalClass);
            btn.textContent = labelOff;
            input.value = "false";
        } else {
            // Change to approved (green)
            btn.classList.remove(btn.dataset.originalClass);
            btn.classList.add("btn-success");
            btn.textContent = labelOn;
            input.value = "true";
        }
    });
}
// Initialize all toggle buttons
function initializeToggleButtons() {
    setupToggleButton("doctor_approval_btn", "doctor_approval");
    setupToggleButton("insurance_approval_btn", "insurance_team_approval");
}


function validateFollowUpDate() {
    const dischargeDateInput = document.getElementById('discharge_date');
    const followUpDateInput = document.getElementById('follow_up_date');
    let isValid = true;
    
    // If both dates have values
    if (dischargeDateInput.value && followUpDateInput.value) {
        const dischargeDate = new Date(dischargeDateInput.value);
        const followUpDate = new Date(followUpDateInput.value);
        
        // Clear time portion for accurate date comparison
        dischargeDate.setHours(0, 0, 0, 0);
        followUpDate.setHours(0, 0, 0, 0);
        
        if (followUpDate < dischargeDate) {
            Swal.fire({
                icon: 'error',
                title: 'Invalid Date Selection',
                html: '<div style="color:#ff6b6b;font-weight:bold">Follow-up date must be after discharge date</div>',
                showConfirmButton: true,
                confirmButtonColor: '#3085d6',
                confirmButtonText: 'Got it!'
            }).then(() => {
                followUpDateInput.value = '';
                followUpDateInput.focus();
            });
            isValid = false;
        }
    }
    
    // Set minimum follow-up date based on discharge date
    if (dischargeDateInput.value) {
        const dischargeDate = new Date(dischargeDateInput.value);
        // Add one day to discharge date for minimum follow-up
        const minFollowUpDate = new Date(dischargeDate);
        minFollowUpDate.setDate(dischargeDate.getDate() + 1);
        
        // Format as YYYY-MM-DD for date input min attribute
        const minDateStr = minFollowUpDate.toISOString().split('T')[0];
        followUpDateInput.min = minDateStr;
        
        // Clear if current value is invalid
        if (followUpDateInput.value && new Date(followUpDateInput.value) < minFollowUpDate) {
            followUpDateInput.value = '';
        }
    }
    
    return isValid;
}

// Add this to your form submission handler
document.getElementById('FormId').addEventListener('submit', function(e) {
    if (!validateFollowUpDate()) {
        e.preventDefault();
    }
});
// Refer button functionality
function setupReferButton() {
    $('#referHospitalBtn').click(function() {
        const isRefer = $(this).hasClass('btn-success');
        
        if (isRefer) {
            // Toggle OFF - show all fields except referred hospital
            $(this).removeClass('btn-success').addClass('btn-primary').text('Refer');
            $('#refer_to_another_hospital').val('false');
            $('#refered_hospital_name_container').hide();
           
        } else {
            // Toggle ON - hide non-refer fields, show refer fields
            $(this).removeClass('btn-primary').addClass('btn-success').text('Referred');
            $('#refer_to_another_hospital').val('true');
            $('#refered_hospital_name_container').show();
           
        }
    });
}
//  $('#insurance_approval_btn').on('click', function () {
//         const current = $('#insurance_team_approval').val();
//         if (current === 'true') {
//             $('#insurance_team_approval').val('false');
//             $(this).removeClass('btn-success').addClass('btn-warning').text('Pending');
//         } else {
//             $('#insurance_team_approval').val('true');
//             $(this).removeClass('btn-warning').addClass('btn-success').text('Approved');
//         }
//     });
// Form submission handler
function setupFormSubmission() {
   
    // Insurance team approval toggle
   

    // Form submission
    $('#submit_btn').on('click', function (e) {
        e.preventDefault();
        console.log("Submit button clicked at", new Date().toISOString());

        // Get all values
        var underscheme = $('#underscheme').val().trim();

        var organization_id = $('#organizations').val();
        var discharge_id = $('#id').val();
        var application_id = $('#application_id').val();
        var patient_id = $('#patient_id').val();
        var department_name = $('#department_name').val();
        var discharged_by = $('#doctor_name').val();
        var refer_to_another_hospital = $('#refer_to_another_hospital').val();
        var refered_hospital_name = $('#refered_hospital_name').val();
        var doctor_approval = $('#doctor_approval').val();

        var insurance_team_approval = 'No Scheme';
        var scheme_processed_date = '';
        var scheme_bill_status = 'No Scheme';

        // Only read from DOM if the div is visible
        if (underscheme && $('#schemebaseddiv1').is(':visible') && $('#schemebaseddiv2').is(':visible')) {
            insurance_team_approval = $('#insurance_team_approval').val() || 'false';
            scheme_processed_date = $('#scheme_processed_date').val() || '';
            scheme_bill_status = $('#scheme_bill_status').val() || 'No';
        }
        // console.log(underscheme);
        // console.log(insurance_team_approval);
        // console.log(scheme_processed_date);
        // console.log(scheme_bill_status);

        var discharge_date = $('#discharge_date').val();

        // Mandatory field validation
        if (!organization_id || !application_id || !patient_id || !discharged_by || !discharge_date) {
            Swal.fire('', 'Please fill out all mandatory fields (Application ID, Patient ID, Discharge Date, Approved By).', 'warning');
            console.log("Validation failed: Missing fields", {
                organization_id,
                application_id,
                patient_id,
                discharged_by,
                discharge_date
            });
            return;
        }

        // Validate referred hospital name
        if (refer_to_another_hospital === 'true' && !refered_hospital_name) {
            Swal.fire('', 'Please provide the referred hospital name.', 'warning');
            return;
        }

        // Doctor & Insurance Approval validation
        if (doctor_approval !== 'true') {
            Swal.fire('', 'Doctor Approval is required.', 'warning');
            return;
        }

        // Scheme-based validation
        if (underscheme.trim()) {
            if (!scheme_processed_date || !scheme_bill_status) {
                Swal.fire('', 'Please complete Scheme Approval Date and Scheme Approval Status.', 'warning');
                return;
            }

            if (insurance_team_approval !== 'true') {
                Swal.fire('', 'Insurance Team Approval is required.', 'warning');
                return;
            }
        }

        // Prepare form data
        var formData = new FormData();
        formData.append('organizations', organization_id);
        formData.append('id', discharge_id);
        formData.append('application_id', application_id);
        formData.append('appoint_unicode', patient_id);
        formData.append('discharge_date', discharge_date);
        formData.append('treatment_summary', $('#treatment_summary').val());
        formData.append('follow_up_date', $('#follow_up_date').val());
        formData.append('department_name', department_name);
        formData.append('doctor_name', discharged_by);
        formData.append('refer_to_another_hospital', refer_to_another_hospital);
        formData.append('refered_hospital_name', refered_hospital_name);
        formData.append('doctor_approval', doctor_approval);
        formData.append('insurance_team_approval', insurance_team_approval);
        formData.append('follow_up_instructions', $('#follow_up_instructions').val());
        formData.append('remarks', $('#remarks').val());
        formData.append('scheme_processed_date', scheme_processed_date);
        formData.append('scheme_bill_status', scheme_bill_status);

        // Disable button and show loading
        $('#submit_btn').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Processing...');

        // AJAX submission
        $.ajax({
            url: 'ajax/inpdischarge/ip_discharge_submit.php',
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            dataType: 'json',
            success: function (response) {
                console.log("AJAX success:", response);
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
                    }).then(() => {
                        window.location.reload();
                    });
                }
            },
            error: function (xhr, status, err) {
                console.error("AJAX error:", status, err);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'An error occurred while saving the data: ' + xhr.status + ' ' + err,
                    showConfirmButton: true
                });
            },
            complete: function () {
                $('#submit_btn').prop('disabled', false).html('Submit');
            }
        });
    });
}


function editDischargeData(
    discharge_id, application_id, patient_id, discharge_date, follow_up_date, scheme_processed_date,
    scheme_bill_status, department_id, discharged_by, treatment_summary, refered_hospital,
    scheme_approval, doctor_approval, org_id, follow_up_instructions, remarks
) {
    window.scrollTo(0, 0);
    $("#submit_btn").text("Update");

    // Normalize approvals to "true" or "false"
    var normalizedDoctorApproval = (doctor_approval && doctor_approval.toLowerCase() === 'approved') ? 'true' : 'false';
    var normalizedSchemeApproval = (scheme_approval && scheme_approval.toLowerCase() === 'approved') ? 'true'
                                 : (scheme_approval && scheme_approval.toLowerCase() === 'no scheme') ? 'No Scheme'
                                 : 'false';

    var normalizedSchemeBillStatus = '';
    if (scheme_bill_status) {
        if (scheme_bill_status.toLowerCase() === 'yes' || scheme_bill_status.toLowerCase() === 'true') {
            normalizedSchemeBillStatus = 'yes';
        } else if (scheme_bill_status.toLowerCase() === 'no' || scheme_bill_status.toLowerCase() === 'false') {
            normalizedSchemeBillStatus = 'no';
        }
    }

    // Fill form fields
    $("#id").val(discharge_id);
    $("#organizations").val(org_id);
    var superAdmin = "<?= $SessionRoleId ?>";

    if (superAdmin == '1') {
        setTimeout(() => {
            $("#application_id").val(application_id);
            $("#patient_id").append(`<option value="${patient_id}" selected>${patient_id}</option>`);
        }, 250);
    } else {
        $("#application_id").val(application_id);
        $("#patient_id").append(`<option value="${patient_id}" selected>${patient_id}</option>`);
    }

    $("#discharge_date").val(discharge_date);
    $("#follow_up_date").val(follow_up_date);
    $("#department_name").val(department_id).trigger("change");

    // Call the function to populate doctors and then set the selected value
    GetDateByDoctorName(discharged_by);

    $("#treatment_summary").val(treatment_summary);
    $("#refered_hospital_name").val(refered_hospital);
    $("#doctor_approval").val(normalizedDoctorApproval);
    $("#follow_up_instructions").val(follow_up_instructions);
    $("#remarks").val(remarks);

    // Set doctor approval button
    if (normalizedDoctorApproval === 'true') {
        $('#doctor_approval_btn').removeClass('btn-warning').addClass('btn-success').text('Approved');
    } else {
        $('#doctor_approval_btn').removeClass('btn-success').addClass('btn-warning').text('Pending');
    }

    // Handle scheme-related fields
    if (normalizedSchemeApproval !== 'No Scheme') {
        // Show and populate scheme-related divs
        document.getElementById("schemebaseddiv1").style.display = "block";
        document.getElementById("schemebaseddiv2").style.display = "block";

        $("#scheme_processed_date").val(scheme_processed_date);
        $("#scheme_bill_status").val(normalizedSchemeBillStatus);
        $("#insurance_team_approval").val(normalizedSchemeApproval);

        if (normalizedSchemeApproval === 'true') {
            $('#insurance_approval_btn').removeClass('btn-warning').addClass('btn-success').text('Approved');
        } else {
            $('#insurance_approval_btn').removeClass('btn-success').addClass('btn-warning').text('Pending');
        }
    } else {
        // Hide and clear scheme-related fields
        document.getElementById("schemebaseddiv1").style.display = "none";
        document.getElementById("schemebaseddiv2").style.display = "none";

        $("#scheme_processed_date").val('');
        $("#scheme_bill_status").val('');
        $("#insurance_team_approval").val('No Scheme');
        $('#insurance_approval_btn').removeClass('btn-success').addClass('btn-warning').text('Pending');
    }

    // Handle referral layout
    if (refered_hospital && refered_hospital.trim() !== '') {
        $('#referHospitalBtn').removeClass('btn-primary').addClass('btn-success').text('Referred');
        $('#refer_to_another_hospital').val('true');
        $('#refered_hospital_name_container').show();
    } else {
        $('#referHospitalBtn').removeClass('btn-success').addClass('btn-primary').text('Refer');
        $('#refer_to_another_hospital').val('false');
        $('#refered_hospital_name_container').hide();
    }
}


   function deleteDischargeData(discharge_id, patient_id) {
    Swal.fire({
        title: "Are you sure?",
        text: `Do you want to delete discharge record for patient ID "${patient_id}"?`,
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#d33",
        cancelButtonColor: "#3085d6",
        confirmButtonText: "Yes, delete it!"
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: 'ajax/inpdischarge/ip_discharge_submit.php',
                method: 'POST',
                data: { 
                    action: 'delete',
                    discharge_id: discharge_id  // Changed from 'id' to 'discharge_id'
                },
                dataType: 'json',
                success: function(response) {
                    if (response && response.status === "success") {
                        Swal.fire("Deleted!", response.message, "success")
                           .then(() => window.location.reload());
                    } else {
                        const errorMsg = response && response.message 
                                      ? response.message 
                                      : "Unknown error occurred";
                        Swal.fire("Error!", errorMsg, "error");
                    }
                },
                error: function(xhr) {
                    console.error("Delete error:", xhr.responseText);
                    Swal.fire(
                        "Error!", 
                        "Failed to delete record. Please check console for details.", 
                        "error"
                    );
                }
            });
        }
    });
}

 function getDischargeData() {
    $.ajax({
        url: "ajax/inpdischarge/inpGetDischargeData.php",
        type: 'GET',
        success: function(data) {
            var org_id = '<?=$SessionOrgId ?>';
            if(data) {
                $("#showMenusData").html(data);
                document.getElementById("FormId").reset();
                var buttons_array = [0, 1, 2, 3, 4, 5, 6, 7, 8, 9];
                if(org_id == "0") {
                    buttons_array = [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10];
                }
                
                $("#tableExport1").dataTable({
                    retrieve: true,
                    dom: 'lBrftip',
                    buttons: [
                        {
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
                    ]
                });
            }
        },
        error: function(err) {
            console.log(err);
        }
    });
};
 function loadApplicationIds() {
    const patientId = $('#patient_id').val();
    const orgId = $('#organizations').val(); // Get organization ID from the form
    
    if (patientId !== "" && orgId !== "") {
        $.ajax({
            url: 'ajax/inpvitalsinfo/get_application_ids.php',
            type: 'GET',
            data: { 
                patient_id: patientId,
                org_id: orgId // Include organization ID in the request
            },
            dataType: 'json',
            success: function(data) {
                var appointid=data.appointment_id;
                $('#application_id').val(data.appointment_id);
                $('#application_id').prop('readonly', true);
                 fetchschemedetails(patientId,appointid);
            },
            error: function(xhr, status, error) {
                console.error('Error:', error);
            }
        });
    } else {
        if (!orgId) {
            alert("Please select an organization first");
        }
    }
}

function fetchschemedetails(patientId,appointid){
        var orgId = $("#organizations").val();
         $.ajax({
            url: 'ajax/patientinve/get_scheme_details.php',
            type: 'POST', 
            dataType: 'json',
            data: { patient_id: patientId,appoint_id:appointid, org_id:orgId},
            success: function(response) {
                if (response && response.scheme_id) {
                    $('#underscheme').val(response.scheme_id);
                    document.getElementById("schemebaseddiv1").style.display = "block";
                    document.getElementById("schemebaseddiv2").style.display = "block";
                } else {
                    console.warn("Invalid or empty scheme response", response);
                    $('#underscheme').val('');
                    document.getElementById("schemebaseddiv1").style.display = "none";
                    document.getElementById("schemebaseddiv2").style.display = "none";
                }
            },
            error: function() {
                console.error("Failed to fetch bed type name.");
                callback(null); 
            }
        });

    }

function loadPatientIds() {
    const orgId = $('#organizations').val(); // Get organization ID from the form

    if (orgId !== "") {
        $.ajax({
            url: 'ajax/inpdischarge/get_patient_ids.php',
            type: 'GET',
            data: {
                org_id: orgId
            },
            dataType: 'json',
            success: function(data) {
                const $patientSelect = $('#patient_id');
                $patientSelect.empty(); // Clear previous options
                $patientSelect.append('<option value="">Select Patient ID</option>');

                if (Array.isArray(data) && data.length > 0) {
                    data.forEach(item => {
                        $patientSelect.append(`<option value="${item.patient_id}">${item.patient_id}</option>`);
                    });
                } else {
                    alert('No patients found for the selected organization.');
                }
            },
            error: function(xhr, status, error) {
                console.error('Error:', error);
                alert("Failed to load patient IDs.");
            }
        });
    } else {
        alert("Please select an organization first.");
    }
}


function enableAppIdEdit() {
    $('#application_id').prop('readonly', false).focus();
}
function checkApplicationId() {
    const appId = $('#application_id').val().trim();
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
                $('#patient_id').val(response.patient_id).trigger('change');
                $('application_id').prop('readonly', true);
                $('#editAppIdBtn').show();
                $('#patient_id').prop('disabled', false);
            } else {
                $('#patient_id').val('').trigger('change.select2');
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

   function GetDateByDoctorName(selectedDoctorId = null) {
    const department_id = $('#department_name').val();
    const org_id = $('#organizations').val();
    
    // Validate required fields
    if (!department_id) {
        console.warn('Department ID is required');
        return;
    }
    
    if (!org_id) {
        console.warn('Organization ID is required');
        return;
    }
    
    $.ajax({
        url: 'ajax/inpatient/inp_doctorallocation/getdoctorname.php',
        type: 'POST',
        data: {
            department_name: department_id,
            org_id: org_id,
            doctor_type: 'In' 
        },
        dataType: 'json',
        success: function(data) {
            const $doctorSelect = $('#doctor_name');
            let optionHTML = '<option value="">Select In Doctor</option>';
            
            // Check if data exists and is array
            if (data && Array.isArray(data) && data.length > 0) {
                data.forEach(val => {
                    optionHTML += `<option value="${val.doc_id}">${val.doctor_name}</option>`;
                });
            } else {
                optionHTML += '<option value="">No doctors available</option>';
            }
            
            $doctorSelect.html(optionHTML);
            
            // Set selected doctor if provided
            if (selectedDoctorId) {
                $doctorSelect.val(selectedDoctorId);
            }
        },
        error: function(xhr, status, error) {
            console.error('Error fetching doctors:', error);
            const $doctorSelect = $('#doctor_name');
            $doctorSelect.html('<option value="">Error loading doctors</option>');
        }
    });
}
</script>