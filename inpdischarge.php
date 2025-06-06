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
                <li class="breadcrumb-item active">IN-Patient Menu</li>
            <li class="breadcrumb-item active">IP Discharge</li>
        </ul>

        <div class="card">
            <div class="card-header">
                <h4>Patient Discharge</h4>
            </div>
            <div class="card-body">
                <form id = "FormId">
    <?php 
        if($SessionUserId == "1" && $SessionRoleId=="1"){
    ?>
        <div class="row">
            <div class="row mb-lg-5 mb-sm-3">
                <div class="form-group col-lg-4 col-sm-12">
                    <label for="Organization" class="Organization"> Organization <span class="text-danger">*</span></label>
                    <select class="form-control form-select organizations" name="organizations" onchange="fetchPatientdId()" id="organizations"  <?= !empty($orgId) ? 'disabled' : '' ?>>
                        <option value="">Select Organization</option>
                        <?php
                        $GetOrganization=mysqli_query($conn, "SELECT org_id, organization_name FROM organization WHERE status='1' ORDER BY org_id ASC") or die(mysqli_error($conn));
                        while($ResOrganization=mysqli_fetch_object($GetOrganization)){
                        ?>
                            <option value="<?= $ResOrganization->org_id?>" <?= ($SessionOrgId == $ResOrganization->org_id) ? 'selected' : '' ?>><?= $ResOrganization->organization_name?></option>
                        <?php
                        }
                        ?>
                    </select>
                    <?php if (!empty($orgId)): ?>
                        <input type="hidden" name="organizations" id="organizations" value="<?= $orgId ?>" >

                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php
        } else {
    ?>
        <input type="hidden" name="organizations" id="organizations" value="<?= $SessionOrgId ?>" >

    <?php
        }

       
    ?>

    <div class="row">
        <input type="hidden" name="id" id="id" value="" >
                                        <div class="form-group col-lg-3 col-sm-12">
                                            <label for=""> Application ID <span class="text-danger">*</span> </label>
                                           <select class="form-control form-select" name="application_id" id="application_id" required>
                                                <option value="">Select Application ID</option>
                                            </select>
                                        </div>

                                        <div class="form-group col-lg-3 col-sm-12">
                                            <label for=""> PatientID <span class="text-danger">*</span> </label>
                                            <input type="text" class="form-control" name="patient_id" id="patient_id" readonly required>
                                        </div>


        <div class="form-group col-md-3 col-sm-12 text-center">
            <label class="d-block mb-2">
                <span>Refer to Another Hospital</span>
            </label>
            <button type="button" class="btn btn-primary" id="referHospitalBtn">Refer</button>
            <input type="hidden" name="refer_to_another_hospital" id="refer_to_another_hospital" value="false">
        </div>

        <div class="form-group col-md-3 col-sm-12" id="refered_hospital_name_container">
            <label for="refered_hospital_name">
                <span>Referred Hospital Name</span>
            </label>
            <input type="text" class="form-control" name="refered_hospital_name" id="refered_hospital_name">
        </div>

        <!-- Discharge Date -->
       <div class="form-group col-md-4 col-sm-12">
    <label for="discharge_date" class="d-flex justify-content-between align-items-center">
        <span><i class="fa-solid fa-calendar-days"></i> Discharge Date & Time</span>
    </label>
    <input type="datetime-local" class="form-control" name="discharge_date" id="discharge_date">
</div>

        <div class="form-group col-md-4 col-sm-12" id="followUpDate">
            <label for="follow_up_date" class="d-flex justify-content-between align-items-center">
                <span><i class="fa-solid fa-calendar-days"></i> Follow-Up Date</span>
            </label>
            <input type="date" class="form-control" name="follow_up_date" id="follow_up_date">
        </div>

        <div class="form-group col-lg-3 col-sm-12">
            <label for="doctor_name">Approved By <span class="text-danger">*</span></label>
            <div class="input-group">
                <div class="input-group-prepend">
                    <div class="input-group-text">
                        <i class="fa fa-stethoscope"></i>
                    </div>
                </div>
                <select class="form-control form-select" name="doctor_name" id="doctor_name"></select>
            </div>
        </div>

        <!-- Final Diagnosis -->
        <div class="form-group col-md-4 col-sm-12" id="finalDiagnosis">
            <label for="final_diagnosis" class="d-flex justify-content-between align-items-center">
                <span><i class="fa-solid fa-syringe"></i> Final Diagnosis</span>
            </label>
            <textarea class="form-control" name="final_diagnosis" id="final_diagnosis"></textarea>
        </div>

        <!-- Treatment Summary -->
        <div class="form-group col-md-4 col-sm-12" id="treatmentSummary">
            <label for="treatment_summary" class="d-flex justify-content-between align-items-center">
                <span><i class="fa-solid fa-notes-medical"></i> Treatment Summary</span>
            </label>
            <textarea class="form-control" name="treatment_summary" id="treatment_summary"></textarea>
        </div>

        <!-- Medications on Discharge -->
        <div class="form-group col-md-4 col-sm-12" id="medicationOnDischarge">
            <label for="medications_on_discharge" class="d-flex justify-content-between align-items-center">
                <span><i class="fa-solid fa-capsules"></i> Medications on Discharge</span>
            </label>
            <textarea class="form-control" name="medications_on_discharge" id="medications_on_discharge"></textarea>
        </div>

        <div class="form-group col-md-4 col-sm-12 text-center">
            <div class="row">
                <!-- Doctor Approval -->
                <div class="col-6">
                    <label class="d-block mb-2">
                        <span class="text-dark"><strong>Doctor Approval</strong></span>
                    </label>
                    <button type="button" class="btn btn-warning btn-sm" id="doctor_approval_btn">Pending</button>
                    <input type="hidden" name="doctor_approval" id="doctor_approval" value="false">
                </div>

                <!-- Insurance Approval -->
                <div class="col-6">
                    <label class="d-block mb-2">
                        <span class="text-dark"><strong>Insurance Team Approval</strong></span>
                    </label>
                    <button type="button" class="btn btn-warning btn-sm" id="insurance_approval_btn">Pending</button>
                    <input type="hidden" name="insurance_team_approval" id="insurance_team_approval" value="false">
                </div>
            </div>
        </div>

        <div class="form-group col-md-4 col-sm-12">
            <label for="remarks" class="d-flex justify-content-between align-items-center">
                <span>Remarks</span>
            </label>
            <textarea class="form-control" name="remarks" id="remarks"></textarea>
        </div>
    </div>

    <!-- Submit Button -->
    <div class="row mt-5">
        <div class="form-group col-md-12 col-sm-12 text-center">
            <button type="submit" class="btn btn-primary" id="submit_btn">Submit</button>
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
    setDefaultDischargeDate();
    
    initializeToggleButtons();
    setupReferButton();
    setupFormSubmission();
    fetchPatientdId();
    getDischargeData()
});
  

//    fetchPatientdId(); 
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

// Refer button functionality
function setupReferButton() {
    $('#referHospitalBtn').click(function() {
        const isRefer = $(this).hasClass('btn-success');
        
        if (isRefer) {
            // Toggle OFF - show all fields except referred hospital
            $(this).removeClass('btn-success').addClass('btn-primary').text('Refer');
            $('#refer_to_another_hospital').val('false');
            $('#refered_hospital_name_container').hide();
            $('.non-refer-field').show();
            $('#finalDiagnosis').closest('.form-group').show();
            $('#treatmentSummary').closest('.form-group').show();
            $('#followUpDate').closest('.form-group').show();
            $('#medicationOnDischarge').closest('.form-group').show();
        } else {
            // Toggle ON - hide non-refer fields, show refer fields
            $(this).removeClass('btn-primary').addClass('btn-success').text('Referred');
            $('#refer_to_another_hospital').val('true');
            $('#refered_hospital_name_container').show();
            $('#finalDiagnosis').closest('.form-group').hide();
            $('#treatmentSummary').closest('.form-group').hide();
            $('#followUpDate').closest('.form-group').hide();
            $('#medicationOnDischarge').closest('.form-group').hide();
        }
    });
}

// Form submission handler
function setupFormSubmission() {
    $('#submit_btn').on('click', function(e) {
        e.preventDefault(); // Prevent default form submission
        console.log("Submit button clicked at", new Date().toISOString());

        // Client-side validation
        var organization_id = $('#organizations').val();
        var discharge_id = $('#id').val();
        var application_id = $('#application_id').val();
        var patient_id = $('#patient_id').val();
        var discharged_by = "NEWDOC";
        var refer_to_another_hospital = $('#refer_to_another_hospital').val();
        var refered_hospital_name = $('#refered_hospital_name').val();
        var doctor_approval = $('#doctor_approval').val();
        var insurance_team_approval = $('#insurance_team_approval').val();

        // Validate required fields
        if (!organization_id || !application_id || !patient_id || !discharged_by) {

            Swal.fire('', 'Please fill out all mandatory fields (Organization, Application ID, Patient ID, Approved By).', 'warning');
            console.log("Validation failed: Missing fields", {
                organization_id,
                application_id,
                patient_id,
                discharged_by
            });
            return;
        }

        // If referred to another hospital, validate referred hospital name
        if (refer_to_another_hospital === 'true' && !refered_hospital_name) {
            Swal.fire('', 'Please provide the referred hospital name.', 'warning');
            console.log("Validation failed: Missing referred hospital name");
            return;
        }

        // Validate both doctor and scheme approvals
        if (doctor_approval !== 'true' || insurance_team_approval !== 'true') {
            Swal.fire('', 'Both Doctor Approval and Insurance Team Approval are required.', 'warning');
            console.log("Validation failed: Approvals missing", {
                doctor_approval,
                insurance_team_approval
            });
            return;
        }

        // Collect form data
        var formData = new FormData();
        formData.append('organizations', organization_id);
        formData.append('id',discharge_id);
        formData.append('application_id', application_id);
        formData.append('appoint_unicode', patient_id);
        formData.append('discharge_date', $('#discharge_date').val());
        formData.append('final_diagnosis', $('#final_diagnosis').val());
        formData.append('treatment_summary', $('#treatment_summary').val());
        formData.append('medications_on_discharge', $('#medications_on_discharge').val());
        formData.append('follow_up_date', $('#follow_up_date').val());
        formData.append('doctor_name', discharged_by);
        formData.append('refer_to_another_hospital', refer_to_another_hospital);
        formData.append('refered_hospital_name', refered_hospital_name);
        formData.append('doctor_approval', doctor_approval);
        formData.append('insurance_team_approval', insurance_team_approval);
        formData.append('remarks', $('#remarks').val());

        // Log form data for debugging
        console.log('Form data:', Array.from(formData.entries()));

        // Show loading state
        $('#submit_btn').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Processing...');

        // Submit via AJAX
        $.ajax({
            url: 'ajax/Allpatientreports/ip_discharge_submit.php', // Verify this path
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            dataType: 'json',
            success: function(response) {
                console.log("AJAX success response:", response);
                if (response.status === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: response.message,
                        showConfirmButton: true
                    }).then(() => {
                        window.location.reload(); // Reload page or redirect as needed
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
            error: function(xhr, status, err) {
                console.error("AJAX error:", status, err);
                console.log("Response text:", xhr.responseText);
                console.log("Status code:", xhr.status);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'An error occurred while saving the data: ' + xhr.status + ' ' + err,
                    showConfirmButton: true
                });
            },
            complete: function() {
                $('#submit_btn').prop('disabled', false).html('Submit');
            }
        });
    });
}

// Fetch patient IDs based on organization
function fetchPatientdId() {
    var orgId = $("#organizations").val();

    $.ajax({
        url: "ajax/fetch_registration_details.php",
        method: "GET",
        dataType: "json",
        data: { org_id: orgId },
        success: function (data) {
            if (data.error) {
                console.error("Server error:", data.error);
                // alert("Server error: " + data.error);
                return;
            }

            const applicationIdSelect = $("#application_id");
            const patientIdInput = $("#patient_id");

            applicationIdSelect.empty().append('<option value="">Select Application ID</option>');

            data.forEach(function (patient) {
                const patientId = patient.patient_id;
                const appointmentId = patient.appointment_id;

                applicationIdSelect.append(
                    `<option value="${appointmentId}" data-patientid="${patientId}">${appointmentId}</option>`
                );
            });

            applicationIdSelect.off('change').on('change', function () {
                const selectedOption = $(this).find("option:selected");
                const selectedPatientId = selectedOption.data("patientid") || '';
                patientIdInput.val(selectedPatientId);
            });
        },
        error: function (xhr, status, error) {
            console.error("XHR:", xhr.responseText);
            // alert("Something went wrong while fetching patient details.");
        }
    });
}

function editDischargeData(
    discharge_id, application_id, patient_id, discharge_date, follow_up_date,
    discharged_by, final_diagnosis, treatment_summary, medications_on_discharge,
    refered_hospital, scheme_approval, doctor_approval, org_id, remarks
) {
    console.log("editDischargeData called");
    window.scrollTo(0, 0);

    // Normalize approvals to "true" or "false"
    var normalizedDoctorApproval = (doctor_approval && doctor_approval.toLowerCase() === 'approved') ? 'true' : 'false';
    var normalizedSchemeApproval = (scheme_approval && scheme_approval.toLowerCase() === 'approved') ? 'true' : 'false';

    // Fill form fields
    $("#id").val(discharge_id);
    $("#organizations").val(org_id);
    var superAdmin = "<?= $SessionRoleId ?>"
    if (superAdmin == '1') {
        fetchPatientdId();
        setTimeout(() => {
            $("#application_id").val(application_id);
            $("#patient_id").val(patient_id);
        }, 1000);  
    } else {
        $("#application_id").val(application_id);
        $("#patient_id").val(patient_id);
    }
      
    $("#discharge_date").val(discharge_date);
    $("#follow_up_date").val(follow_up_date);
    $("#doctor_name").val(discharged_by);
    $("#final_diagnosis").val(final_diagnosis);
    $("#treatment_summary").val(treatment_summary);
    $("#medications_on_discharge").val(medications_on_discharge);
    $("#refered_hospital_name").val(refered_hospital);
    $("#insurance_team_approval").val(normalizedSchemeApproval);
    $("#doctor_approval").val(normalizedDoctorApproval);
    $("#remarks").val(remarks);

    // Set approval buttons to correct state
    if (normalizedDoctorApproval === 'true') {
        $('#doctor_approval_btn').removeClass('btn-warning').addClass('btn-success').text('Approved');
    } else {
        $('#doctor_approval_btn').removeClass('btn-success').addClass('btn-warning').text('Pending');
    }

    if (normalizedSchemeApproval === 'true') {
        $('#insurance_approval_btn').removeClass('btn-warning').addClass('btn-success').text('Approved');
    } else {
        $('#insurance_approval_btn').removeClass('btn-success').addClass('btn-warning').text('Pending');
    }

    // Handle referral layout
    if (refered_hospital && refered_hospital.trim() !== '') {
        // Activate referral mode
        $('#referHospitalBtn').removeClass('btn-primary').addClass('btn-success').text('Referred');
        $('#refer_to_another_hospital').val('true');
        $('#refered_hospital_name_container').show();
        
        // Hide non-refer fields
        $('.non-refer-field').hide();
        $('#finalDiagnosis').closest('.form-group').hide();
        $('#treatmentSummary').closest('.form-group').hide();
        $('#followUpDate').closest('.form-group').hide();
        $('#medicationOnDischarge').closest('.form-group').hide();
    } else {
        // Deactivate referral mode
        $('#referHospitalBtn').removeClass('btn-success').addClass('btn-primary').text('Refer');
        $('#refer_to_another_hospital').val('false');
        $('#refered_hospital_name_container').hide();
        
        // Show non-refer fields
        $('.non-refer-field').show();
        $('#finalDiagnosis').closest('.form-group').show();
        $('#treatmentSummary').closest('.form-group').show();
        $('#followUpDate').closest('.form-group').show();
        $('#medicationOnDischarge').closest('.form-group').show();
    }
    
    // Trigger any organization change events if needed
    // $("#organizations").trigger('change');
    
    // Fetch patient data if needed
    // fetchPatientdId();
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
                url: 'ajax/Allpatientreports/ip_discharge_submit.php',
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
        url: "ajax/inpGetDischargeData.php",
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
</script>