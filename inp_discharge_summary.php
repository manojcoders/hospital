<?php
require_once("ajax/header.php");

?>

<style>

  @media print {
    .custom-print-style {
        width: 100% ;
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
                <h4 class="page-title m-b-0">Discharge</h4>
            </li>
            <li class="breadcrumb-item">
                <a href="dashboard.php">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-home">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                        <polyline points="9 22 9 12 15 12 15 22"></polyline>
                    </svg>
                </a>
            <li class="breadcrumb-item active">Discharge</li>
            <li class="breadcrumb-item active">Summary</li>
        </ul> 
        <div class="card">
            <div class="card-header">
                <h4> Discharge Summary</h4>
            </div>

            <div class="col-12 col-md-12 col-lg-12">                
                <form method="POST" id="FormId" action="" enctype="multipart/form-data" class="needs-validation" novalidate="">
                    <input type="hidden" name="patient_code" id="patient_code" value="" >
                    <div class="card-body">
                        <?php
                            if($SessionUserId == "1" && $SessionRoleId=="1"){
                        ?>

                        <div class="row">
                            <div class="row mb-lg-5 mb-sm-3">
                                <div class="form-group col-lg-4 col-sm-12">
                                    <label for="Organization" class="Organization"> Organization <span class="text-danger">*</span></label>
                                    <select class="form-control form-select organizations" name="organizations" id="organizations" onchange="fetchpatientdetails()">
                                        <option value="">Select Organization</option>
                                        <?php
                                        $GetOrganization=mysqli_query($conn, "SELECT org_id, organization_name FROM organization WHERE status='1' ORDER BY org_id ASC") or die(mysqli_error($conn));
                                        while($ResOrganization=mysqli_fetch_object($GetOrganization)){
                                        ?>
                                            <option value="<?= $ResOrganization->org_id?>"><?= $ResOrganization->organization_name?></option>
                                        <?php
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <?php
                            } else{
                        ?>
                            <input type="hidden" name="organizations" id="organizations" value="<?= $SessionOrgId ?>" />
                        <?php
                            }
                        ?>
                        <div class="row">
                            <div class="form-group col-lg-3 col-sm-12">
                                <label for="patient_id">Patient ID <span class="text-danger">*</span></label>
                                <select class="form-control form-select" name="patient_id" id="patient_id" style="width: 100%;" onchange="loadApplicationIds()">
                                    <option value="">Select Patient ID</option>
                                    
                                </select>
                            </div>

                            <div class="form-group col-lg-4 col-sm-12">
                                <label for=""> Application Number <span class="text-danger">*</span> </label>
                                <div class="input-group">
                                    <input type="text" class="form-control" name="appointment_id" id="appointment_id" placeholder="Enter Application ID">
                                    <button type="button" class="btn btn-outline-secondary" onclick="enableAppIdEdit()" id="editAppIdBtn" ><i class="fa fa-edit"></i>
                                    </button>
                                    <button type="button" class="btn btn-primary" onclick="checkApplicationId()"><i class="bi bi-check2-circle"></i></button>
                                </div>   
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
                <h4> Discharge Summary</h4>
                <button class="btn btn-primary" onclick="openReportInNewTab()">Print</button>
            </div>

            <div class="card-body" id="showData">
                <div class="col-12 col-md-12 table-responsive"></div>
            </div>   
        </div>

</div>

<?php require_once("ajax/footer.php") ?>

<script>

    $(document).ready(function () {
        fetchpatientdetails();
        $('#patient_id').select2(); 
        loadApplicationIds();
    });

    

   function fetchpatientdetails() {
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
    }

    function myFunction() {
        var patient_id = $('#patient_id').val();

        var appointment_id = $('#appointment_id').val();
        var org_id = $("#organizations").val();

        if (!appointment_id ) {
                swal('', 'Submission is empty. Please fill out the mandatory fields.', 'warning');
                return;
            }

        $.ajax({
            url: 'ajax/medreports/GetAppointmentID.php',
            type: 'POST',
            data: {
            patient_id: patient_id,
            appointment_id: appointment_id,
            org_id: org_id
            },
            success: function (data) {
            if (data) {
                $("#showData").html(data);

                $("#showData").show();
            }
            }
        });
    }

    function loadApplicationIds() {
        const patientId = $('#patient_id').val();
        var orgId = $("#organizations").val();
        if (patientId !== "") {
            $.ajax({
                url: 'ajax/inpvitalsinfo/reportsbasedappids.php',
                type: 'GET',
                data: {
                    patient_id: patientId,org_id:orgId
                },
                dataType: 'json',
                success: function(data) {
                    var appointid=data.appointment_id;
                    $('#appointment_id').val(data.appointment_id);
                    $('#appointment_id').prop('readonly', true);
                    // fetchschemedetails(patientId,appointid);
                },
                error: function(xhr, status, error) {
                    console.error('Error:', error);
                }
            });
        }
    }

    function enableAppIdEdit() {
        $('#appointment_id').prop('readonly', false).focus();
    }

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
            data: { appointment_id: appId,org_id:orgId },
            success: function (response) {
                if (response.status === 'success') {
                    $('#patient_id').val(response.patient_id).trigger('change');
                    $('#appointment_id').prop('readonly', true);
                    $('#editAppIdBtn').show();
                    $('#patient_id').prop('disabled', false);
                } else {
                    alert("No matching patient found for this Application ID.");
                }
            },
            error: function () {
                alert("Error while fetching patient data.");
            }
        });
    }
   function openReportInNewTab() {
        var patId = $("#patient_id").val();
        var appId = $("#appointment_id").val();
        var orgId = $("#organizations").val();
        var ward = $
        
        
        // var invNum = $("#inv_num").val();

        if (patId =="" || appId == "") {
            swal('', 'Please fill out all fields before printing.', 'warning');
            return;
        }

        var url = `ajax/inpdischarge/print_discharge_details_new.php?orgId=${encodeURIComponent(orgId)}&patId=${encodeURIComponent(patId)}&appId=${encodeURIComponent(appId)}`;

        window.open(url, '_blank');
    }
</script>