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
        /* A4 width is 210mm, so half of it is 105mm */
        height: 210mm;
        /* A4 height is 297mm */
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
                <h4 class="page-title m-b-0">IP Investigation Reports</h4>
            </li>
            <li class="breadcrumb-item">
                <a href="dashboard.php">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-home">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                        <polyline points="9 22 9 12 15 12 15 22"></polyline>
                    </svg>
                </a>
            <li class="breadcrumb-item active">Reports</li>
            <li class="breadcrumb-item active">IP Investigation Reports</li>
        </ul>
        <div class="card">
            <div class="card-header">
                <h4> Patient Test Reports</h4>
            </div>
            <div class="col-12 col-md-12 col-lg-12">
                <form method="POST" id="FormId" action="" enctype="multipart/form-data" class="needs-validation" novalidate="">
                    <input type="hidden" name="patient_code" id="patient_code" value="">
                    <div class="card-body">
                        <?php
                        if ($SessionUserId == "1" && $SessionRoleId == "1") {
                        ?>

                            <div class="row">
                                <div class="row mb-lg-5 mb-sm-3">
                                    <div class="form-group col-lg-4 col-sm-12">
                                        <label for="Organization" class="Organization"> Organization <span class="text-danger">*</span></label>
                                        <select class="form-control form-select organizations" name="organizations" id="organizations">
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
                                <label for="appoint_unicode"><i class="bi bi-person-vcard"></i> Patient ID <span class="text-danger">*</span> </label>
                                <select type="text" class="form-control form-select appoint_unicode" name="appoint_unicode" id="appoint_unicode">
                                    <option value="">Select Patient ID</option>
                                </select>
                            </div>

                            <div class="form-group col-lg-3 col-sm-12">
                                <label for="appoint_unicode"><i class="bi bi-postcard-fill"></i> Application Number <span class="text-danger">*</span> </label>
                                <select type="text" class="form-control form-select appoint_register_id" name="appoint_register_id" id="appoint_register_id">
                                    <option value="">Select Appointment ID</option>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="card-footer text-center">
                                <button type="button" class="btn btn-primary" name="saveData" id="saveData" value="" onclick="myFunction()">Submit</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>
    <div class="card">
        <div class="card-header">
            <h4> Patient Test Reports</h4>
        </div>

        <div class="card-body" id="showData">
            <div class="col-12 col-md-12 table-responsive">


            </div>
        </div>

    </div>
</div>





<?php require_once("ajax/footer.php") ?>

<script>
    $(document).ready(function() {
        var orgSelect = $('#organizations');

        // If org dropdown exists (superadmin), trigger on change
        if (orgSelect.is('select')) {
            orgSelect.on('change', function() {
                let orgId = $(this).val();
                fetchPatients(orgId);
            });
        } else {
            // Hidden input, get its value directly (non-superadmin)
            let orgId = orgSelect.val();
            fetchPatients(orgId);
        }

        function fetchPatients(orgId) {
            if (orgId !== '') {
                $.ajax({
                    url: 'ajax/inp_test/get_patients_by_org.php',
                    type: 'POST',
                    data: {
                        org_id: orgId
                    },
                    success: function(response) {
                        $('#appoint_unicode').html(response);
                        $('#appoint_register_id').html('<option value="">Select Appointment ID</option>');
                    }
                });
            } else {
                $('#appoint_unicode').html('<option value="">Select Patient ID</option>');
                $('#appoint_register_id').html('<option value="">Select Appointment ID</option>');
            }
        }

        // Optional: Load appointments based on patient selection
        $('#appoint_unicode').on('change', function() {
    var patientId = $(this).val();

    if (patientId !== '') {
        $.ajax({
            url: 'ajax/inp_test/get_appointments_by_patient.php',
            type: 'POST',
            data: { patient_id: patientId },
            success: function(response) {
                $('#appoint_register_id').html(response);

                // Optional: Trigger change if you want to load something based on selected appointment
                $('#appoint_register_id').trigger('change');
            }
        });
    } else {
        $('#appoint_register_id').html('<option value="">Select Appointment ID</option>');
    }
});

    });
    function myFunction() {
    var appoint_unicode = $('#appoint_unicode').val();
    var appoint_register_id = $('#appoint_register_id').val();
    var org_id = $("#organizations").val();

      if (!appoint_register_id) {
            swal('', 'Submission is empty. Please fill out the mandatory fields.', 'warning');
            return;
        }

      $.ajax({
        url: 'ajax/inp_test/getdatabyappointmentid.php',
        type: 'POST',
        data: {
         
          appoint_unicode: appoint_unicode,
          appoint_register_id: appoint_register_id,
          org_id: org_id
        },
        success: function (data) {
          // console.log(data);
          if (data) {
            $("#showData").html(data);
            

            $("#showData").show();
          }
        }
      });
    }
</script>