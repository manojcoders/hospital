<?php
require_once("ajax/header.php");
?>

<style>
    @media print {
        .custom-print-style {
            width: 100%;
        }
    }

    .print-div {
        width: 148mm;
        height: 210mm;
        border: 1px solid black;
        padding: 10px;
        box-sizing: border-box;
    }
</style>

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<!-- Main Content -->
<div class="main-content">
    <section class="section">
        <ul class="breadcrumb breadcrumb-style ">
            <li class="breadcrumb-item">
                <h4 class="page-title m-b-0">Billing Reports</h4>
            </li>
            <li class="breadcrumb-item">
                <a href="dashboard.php">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-home">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                        <polyline points="9 22 9 12 15 12 15 22"></polyline>
                    </svg>
                </a>
            <li class="breadcrumb-item active">Reports</li>
            <li class="breadcrumb-item active">Billing Reports</li>
        </ul>

        <div class="card">
            <div class="card-header">
                <h4>Patient Billing Reports</h4>
            </div>
            <div class="col-12">
                <form method="POST" id="FormId" enctype="multipart/form-data" class="needs-validation" novalidate>
                    <input type="hidden" name="patient_code" id="patient_code" value="">
                    <div class="card-body">
                        <?php if ($SessionUserId == "1" && $SessionRoleId == "1"): ?>
                            <div class="row mb-4">
                                <div class="form-group col-lg-4">
                                    <label for="organizations">Organization <span class="text-danger">*</span></label>
                                    <select class="form-control organizations" name="organizations" id="organizations" onchange="getPatientIds();">
                                        <option value="">Select Organization</option>
                                        <?php
                                        $GetOrganization = mysqli_query($conn, "SELECT org_id, organization_name FROM organization WHERE status='1' ORDER BY org_id ASC") or die(mysqli_error($conn));
                                        while ($ResOrganization = mysqli_fetch_object($GetOrganization)) {
                                            echo "<option value='{$ResOrganization->org_id}'>{$ResOrganization->organization_name}</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                        <?php else: ?>
                            <input type="hidden" name="organizations" id="organizations" value="<?= $SessionOrgId ?>">
                        <?php endif; ?>

                        <div class="row">
                            <div class="form-group col-lg-3">
                                <label for="appoint_unicode">
                                    <i class="bi bi-person-vcard"></i> Patient ID <span class="text-danger">*</span>
                                </label>
                                <select class="form-control appoint_unicode" name="appoint_unicode" id="appoint_unicode" onchange="loadApplicationIds()">
                                    <option value="">Select Patient ID</option>
                                </select>
                            </div>
                            <div class="form-group col-lg-4">
                                <label for="appoint_register_id">
                                    <i class="bi bi-postcard-fill"></i> Appointment Number <span class="text-danger">*</span>
                                </label>
                                <!-- <select class="form-control appoint_register_id" name="appoint_register_id" id="appoint_register_id">
                                    <option value="">Select Appointment ID</option>
                                </select> -->
                                <div class="input-group">
                                    <input type="text" class="form-control" name="appoint_register_id" id="appoint_register_id" placeholder="Enter Application ID">
                                    <button type="button" class="btn btn-outline-secondary" onclick="enableAppIdEdit()" id="editAppIdBtn" ><i class="fa fa-edit"></i>
                                    </button>
                                    <button type="button" class="btn btn-primary" onclick="checkApplicationId()"><i class="bi bi-check2-circle"></i></button>
                                        
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="card-footer text-center">
                                <button type="button" class="btn btn-primary" id="saveData" onclick="fetchAllData()">Submit</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <div class="card">
        <div class="card-header">
            <h4>Patient Billing Reports</h4>
            <button class="btn btn-primary" onclick="openReportInNewTab()">Print</button>
        </div>
        <div class="card-body" id="invoice-table">
            <div class="col-12 table-responsive">
                <!-- Dynamic Table Will Load Here -->
            </div>
        </div>
    </div>
</div>

<?php require_once("ajax/footer.php"); ?>

<script>
$(document).ready(function() {
    const orgSelect = $('#organizations');
    $('#appoint_unicode').select2({
            placeholder: "Select Patient ID",
            allowClear: true
        });
    getPatientIds();
    // if (orgSelect.is('select')) {
    //     orgSelect.on('change', function() {
    //         fetchPatients();
    //     });
    // } else {
    //     fetchPatients(orgSelect.val());
    // }

//     function fetchPatients(orgId) {
//         if (orgId) {
//             $.post('ajax/inp_patientinvoice/getpatientid.php', { org_id: orgId }, function(response) {
//                 $('#appoint_unicode').html(response);
//                 $('#appoint_register_id').html('<option value="">Select Appointment ID</option>');
//             });
//         } else {
//             $('#appoint_unicode').html('<option value="">Select Patient ID</option>');
//             $('#appoint_register_id').html('<option value="">Select Appointment ID</option>');
//         }
//     }

//     $('#appoint_unicode').on('change', function() {
//         const patientId = $(this).val();
//         if (patientId) {
//             $.post('ajax/inp_patientinvoice/get_appointmentid.php', { patient_id: patientId }, function(response) {
//                 $('#appoint_register_id').html(response).trigger('change');
//             });
//         } else {
//             $('#appoint_register_id').html('<option value="">Select Appointment ID</option>');
//         }
//     });
});

function openReportInNewTab() {
        var patId = $("#appoint_unicode").val();
        var appId = $("#appoint_register_id").val();
        var orgId = $("#organizations").val();
        var ward = $
        
        
        // var invNum = $("#inv_num").val();

        if (patId =="" || appId == "") {
            swal('', 'Please fill out all fields before printing.', 'warning');
            return;
        }

        var url = `ajax/inp_patientinvoice/print_billing_details.php?orgId=${encodeURIComponent(orgId)}&patId=${encodeURIComponent(patId)}&appId=${encodeURIComponent(appId)}`;

        window.open(url, '_blank');
    }
function getPatientIds() {
    var orgId = $("#organizations").val();

    $.ajax({
        url: 'ajax/inpvitalsinfo/reportsbasedpatientids.php',
        method: 'POST',
        data: {
            orgId: orgId
        },
        success: function(response) {
            $('#appoint_unicode').html('<option value="">Select Patient ID</option>');

            if (response && Array.isArray(response)) {
                response.forEach(function(id) {
                    $('#appoint_unicode').append('<option value="' + id.patient_id + '">' + id.patient_id + '</option>');
                });
            } else {
                $('#appoint_unicode').append('<option value="">No patient IDs available</option>');
            }
        },
        error: function(error) {
            console.error('AJAX Error:', error);
        }
    });
}

 function loadApplicationIds() {
        const patientId = $('#appoint_unicode').val();
        var orgId = $("#organizations").val();
        if (patientId !== "") {
            $.ajax({
                url: 'ajax/inpvitalsinfo/reportsbasedappids.php',
                type: 'GET',
                data: { patient_id: patientId,org_id:orgId },
                dataType: 'json',
                success: function(data) {
                    $('#appoint_register_id').val(data.appointment_id);
                    $('#appoint_register_id').prop('readonly', true);
                    // fetchvitals();
                },
                error: function(xhr, status, error) {
                    console.error('Error:', error);
                }
            });
        }
    }


    var org_id = '<?=$SessionOrgId ?>';

    function checkApplicationId() {
        const appId = $('#appoint_register_id').val().trim();
        var orgId = $("#organizations").val();
        if (appId === "") {
            alert("Please enter Application ID");
            return;
        }
        $.ajax({
            url: 'ajax/inpvitalsinfo/get_patient_id.php',
            type: 'GET',
            data: { appointment_id: appId,org_id:orgId },
            success: function (response) {
                if (response.status === 'success') {
                    $('#appoint_unicode').val(response.patient_id).trigger('change');
                    $('#appoint_register_id').prop('readonly', true);
                    $('#editAppIdBtn').show();
                    $('#appoint_unicode').prop('disabled', false);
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
        $('#appoint_register_id').prop('readonly', false).focus();
    }

// 🟢 Combined Fetch Function
function fetchAllData() {
    const appoint_unicode = $('#appoint_unicode').val();
    const appoint_register_id = $('#appoint_register_id').val();
    const org_id = $("#organizations").val();

    if (!appoint_register_id) {
        swal('', 'Submission is empty. Please fill out the mandatory fields.', 'warning');
        return;
    }

    // 1️⃣ Fetch Report Data
   $.ajax({
    url: 'ajax/inp_patientinvoice/fetchdata.php',
    type: 'POST',
    data: { appoint_unicode, appoint_register_id, org_id },
    success: function(data) {
        if (data) {
            $("#invoice-table .table-responsive").html(data);

            // 🔁 Now run the second one
            $.ajax({
                url: 'ajax/inp_patientinvoice/fetchtable.php',
                type: 'POST',
                data: { appoint_unicode, appoint_register_id, org_id },
                dataType: 'html',
                success: function(tableHtml) {
                    console.log("Success loading table");
                    $("#invoice-table .table-responsive").append(tableHtml);
                },
                error: function(xhr, status, error) {
                    console.error("FetchTable Error: ", xhr.responseText);
                }
            });
        }
    },
    error: function(xhr, status, error) {
        console.error("FetchData Error: " + error);
    }
});




}
</script>
