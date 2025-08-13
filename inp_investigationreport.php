<?php require_once("ajax/header.php"); ?>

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
 <!-- <script src="https://cdn.sheetjs.com/xlsx-latest/package/dist/xlsx.full.min.js"></script> -->


<div class="main-content">
    <section class="section">
        <ul class="breadcrumb breadcrumb-style">
            <li class="breadcrumb-item">
                <h4 class="page-title m-b-0">IP Investigation Reports</h4>
            </li>
            <li class="breadcrumb-item"><a href="dashboard.php"><i class="feather feather-home"></i></a></li>
            <li class="breadcrumb-item active">Reports</li>
            <li class="breadcrumb-item active">IP Investigation Reports</li>
        </ul>

        <div class="card">
            <div class="card-header">
                <h4>Patient Test Reports</h4>
            </div>
            <div class="col-12 col-md-12 col-lg-12">
                <form method="POST" id="FormId" action="" enctype="multipart/form-data" class="needs-validation"
                    novalidate>
                    <input type="hidden" name="patient_code" id="patient_code" value="">

                    <div class="card-body">
                        <?php if ($SessionUserId == "1" && $SessionRoleId == "1") { ?>
                            <div class="row mb-4">
                                <div class="form-group col-lg-4 col-sm-12">
                                    <label>Organization <span class="text-danger">*</span></label>
                                    <select class="form-control form-select" name="organizations" id="organizations">
                                        <option value="">Select Organization</option>
                                        <?php
                                        $orgQuery = mysqli_query($conn, "SELECT org_id, organization_name FROM organization WHERE status='1' ORDER BY org_id ASC");
                                        while ($org = mysqli_fetch_object($orgQuery)) {
                                            echo "<option value='$org->org_id'>$org->organization_name</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                        <?php } else { ?>
                            <input type="hidden" name="organizations" id="organizations" value="<?= $SessionOrgId ?>" />
                        <?php } ?>

                        <div class="row">
                            <div class="form-group col-lg-3 col-sm-12">
                                <label for="patient_id">Patient ID <span class="text-danger">*</span></label>
                                <select class="form-control form-select" name="patient_id" id="patient_id"
                                    onchange="loadApplicationIds();">
                                    <option value="">Select Patient ID</option>
                                    <?php
                                    $getPatients = mysqli_query($conn, "SELECT patient_id FROM inp_patient_registration WHERE status1='1' ORDER BY patient_registration_id ASC");
                                    while ($res = mysqli_fetch_object($getPatients)) {
                                        echo "<option value='$res->patient_id'>$res->patient_id</option>";
                                    }
                                    ?>
                                </select>
                            </div>

                            <div class="form-group col-lg-4 col-sm-12">
                                <label for="application_id">Application Number <span
                                        class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="text" class="form-control" name="application_id" id="application_id"
                                        placeholder="Enter Application ID">
                                    <button type="button" class="btn btn-outline-secondary" onclick="enableAppIdEdit()"
                                        id="editAppIdBtn"><i class="fa fa-edit"></i></button>
                                    <button type="button" class="btn btn-primary" onclick="checkApplicationId()"><i
                                            class="bi bi-check2-circle"></i></button>
                                </div>
                            </div>
                            <div class="form-group col-lg-4 col-sm-12">
                                <label for="inv_num">Investigation Number</label>
                                <select class="form-control form-select" name="inv_num" id="inv_num">
                                    <option value="">Select Investigation Number</option>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="card-footer text-center">
                                <button type="button" class="btn btn-primary" id="saveData"
                                    onclick="myFunction()">Submit</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>

     <div class="card">
        <div class="card-header">
            <h4>Patient Clinical Supervision Reports</h4>    
            <button class="btn btn-primary" type="button" onclick="openReportInNewTab()">Download</button>

        </div>
        <div class="card-body" id="showData">
            <div class="col-12 col-md-12 table-responsive"></div>
        </div>
    </div>
</div>

<?php require_once("ajax/footer.php"); ?>

<script>
    $(document).ready(function () {
        $('#patient_id').select2();
        const orgSelect = $('#organizations');
        if (orgSelect.is('select')) {
            orgSelect.on('change', function () {
                let orgId = $(this).val();
                fetchPatients(orgId);
            });
        } else {
            fetchPatients(orgSelect.val());
        }

        function fetchPatients(orgId) {
            var orgId = $("#organizations").val();

        $.ajax({
            url: "ajax/inpvitalsinfo/reportsbasedpatientids.php",
            method: "GET",
            dataType: "json",
            data: { orgId: orgId },
            success: function (data) {
                
                const patientIdSelect = $("#patient_id");
                const applicationIdInput = $("#appointment_id");
                

                patientIdSelect.empty().append('<option value="">Select Patient ID</option>');
                applicationIdInput.val('');

                data.forEach(function (item) {
                    patientIdSelect.append(
                        `<option value="${item.patient_id}" data-appid="${item.appointment_id}">
                            ${item.patient_id}
                        </option>`
                    );
                });

            },
            error: function (xhr, status, error) {
                console.error("Error fetching patient data: ", error);
            }
        });
        //     if (orgId !== '') {
        //         $.post('ajax/inpvitalsinfo/reportsbasedpatientids.php', { orgId: orgId }, function (res) {
        //             $('#patient_id').html(res);
        //         });
        //     } else {
        //         $('#patient_id').html('<option value="">Select Patient ID</option>');
        //     }
    }
    });

    function loadApplicationIds() {
        const patientId = $('#patient_id').val();
        if (patientId !== "") {
            $.ajax({
                url: 'ajax/inpvitalsinfo/reportsbasedappids.php',
                type: 'GET',
                data: { patient_id: patientId },
                dataType: 'json',
                success: function (data) {
                    $('#application_id').val(data.appointment_id).prop('readonly', true);
                    getInvestigationNumber();
                },
                error: function (xhr, status, error) {
                    console.error('Error:', error);
                }
            });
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
            dataType: 'json',
            success: function (response) {
                if (response.status === 'success') {
                    $('#patient_id').val(response.patient_id).trigger('change');
                    $('#application_id').prop('readonly', true);
                    $('#editAppIdBtn').show();
                    $('#patient_id').prop('disabled', false);
                    getInvestigationNumber();
                } else {
                    $('#patient_id').val('').trigger('change.select2');
                    alert("No matching patient found for this Application ID.");
                }
            },
            error: function () {
                alert("Error while fetching patient data.");
            }
        });
    }

    function myFunction() {
        var patientId = $('#patient_id').val();
        var appointmentId = $('#application_id').val();
        var investigationNumber = $('#inv_num').val();
        var orgId = $("#organizations").val();

        if (!appointmentId || !patientId) {
            swal('', 'Submission is empty. Please fill out the mandatory fields.', 'warning');
            return;
        }
        if (!investigationNumber) {
            swal('', 'Please select an Investigation Number.', 'warning');
            return;
        }

        $.ajax({
            url: 'ajax/inp_test/getdatabyappointmentid.php',
            type: 'POST',
            data: {
                appoint_unicode: patientId,
                appoint_register_id: appointmentId,
                investigationNumber: investigationNumber,
                org_id: orgId
            },
            success: function (data) {
                if (data) {
                    $("#showData").html(data).show();
                }
            }
        });
    }

    function getInvestigationNumber() {
        var patId = $("#patient_id").val();
        var orgId = $("#organizations").val();
        var appointId = $("#application_id").val();

        if(!patId || !orgId  || !appointId) {
            alert("Please select Patient ID, Organization, and Application ID first.");
            return;
        }
        $.ajax({
            url: 'ajax/inpvitalsinfo/getInvestigationNumber.php',
            method: 'POST',
            data: {action : '1', patId: patId, orgId: orgId, appointId: appointId },
            dataType: 'json',
            success: function (response) {
                console.log("Response:", response);
                $("#inv_num").find('option:not(:first)').remove();
                if (response.length > 0) {
                    response.forEach(function (item) {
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
            error: function (error) {
                console.log("AJAX Error:", error);
            }
        });
    }

    function openReportInNewTab() {
        var orgId = $("#organizations").val();
        var patId = $("#patient_id").val();
        var appId = $("#application_id").val();
        var invNum = $("#inv_num").val();

        if (!orgId || !patId || !appId || !invNum) {
            swal('', 'Please fill out all fields before printing.', 'warning');
            return;
        }

        var url = `ajax/inp_test/print_test_details.php?orgId=${encodeURIComponent(orgId)}&patId=${encodeURIComponent(patId)}&appId=${encodeURIComponent(appId)}&invNum=${encodeURIComponent(invNum)}`;

        window.open(url, '_blank');
    }
</script>