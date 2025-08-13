<?php
require_once("ajax/header.php");

    $SessionUserId = $_SESSION['security_id'];
    $SessionRoleId = $_SESSION['role_id'];
    $SessionOrgId = $_SESSION['org_id'];

?>

<div class="main-content">
    <section class="section">
        <ul class="breadcrumb breadcrumb-style ">
            <li class="breadcrumb-item">
              <h4 class="page-title m-b-0">Inp-Schemes</h4>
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
            <li class="breadcrumb-item">IP Schemes</li>
            <!-- <li class="breadcrumb-item">Billing</li>
            <li class="breadcrumb-item">Add & Modify Appointment</li> -->
        </ul>

        <div class="col-12 col-md-12 col-lg-12">
                <!-- nav tabs  -->
                <!-- <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                    <li class="nav-item" role="presentation" id="open">
                        <button class="nav-link active" id="pills-home-tab" data-bs-toggle="pill" data-bs-target="#pills-home" type="button" role="tab" aria-controls="pills-home" aria-selected="true">New Patient</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="pills-profile-tab" data-bs-toggle="pill" data-bs-target="#pills-profile" type="button" role="tab" aria-controls="pills-profile" aria-selected="false">Existing Patient</button>
                    </li>
                </ul> -->

                <div class="tab-content" id="pills-tabContent">
                    <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab" tabindex="0">
                        <div class="card">
                            <div class="card-header">
                                <h4> In-Patient Scheme Process </h4>
                            </div>
                            <form method="POST" id="schemeForm" action="" enctype="multipart/form-data" class="" >
                                <input type="hidden" name="id" id="id" value="" >
                                <!-- <input type="hidden" name="appoint_id" id="appoint_id" value="" >
                                <input type="hidden" name="bill_id" id="bill_id" value="" >
                                <input type="hidden" name="validto" id="validto">
                                <input type="hidden" name="appstatus" id="appstatus">
                                <input type="hidden" name="doc" id="doc"> -->
                                <div class="card-body">
                                    <div class="row">
                                        <?php 

                                        if($SessionUserId == "1" && $SessionRoleId=="1"){
                                        ?>
                                        <div class="form-group col-lg-3 col-sm-12">
                                            <label for="Organization" class="Organization"> Organization <span class="text-danger">*</span></label>
                                            <select class="form-control form-select" name="organizations" id="organizations" onchange="fetchPatientdId();">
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
                                        <?php
                                        } else {
                                        ?>
                                        <input type="hidden" name="organizations" id="organizations" value="<?= $SessionOrgId ?>" />
                                        <?php 
                                        }
                                        ?>

                                       <div class="form-group col-lg-3 col-sm-12">
                                        <label for="patient_id">Patient ID <span class="text-danger">*</span></label>
                                        <select class="form-control form-select" name="patient_id" id="patient_id" style="width: 100%;" onchange="loadApplicationIds()">
                                            <option value="">Select Patient ID</option>
                                        </select>
                                    </div>

                                    <div class="form-group col-lg-4 col-sm-12">
                                        <label for="application_id">Application Number<span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <input type="text" class="form-control" name="application_id" id="application_id" placeholder="Enter Application ID">
                                            <button type="button" class="btn btn-outline-secondary" onclick="enableAppIdEdit()" id="editAppIdBtn" ><i class="fa fa-edit"></i>
                                            </button>
                                            <button type="button" class="btn btn-primary" onclick="checkApplicationId()"><i class="bi bi-check2-circle"></i></button>
                                                
                                        </div>
                                    </div>

                                        <div class="form-group col-lg-3 col-sm-12">
                                            <!-- <label for="scheme_id"> Scheme ID <span class="text-danger">*</span> </label> -->
                                            <input type="hidden" class="form-control"  name="scheme_id" id="scheme_id"  value="">
                                        </div>

                                    </div>

                                    <div class="row"> 

                                        <div class="form-group col-lg-4 col-sm-12">
                                            <label for="scheme_name">
                                                Scheme Name <span class="text-danger">*</span>
                                            </label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text">
                                                        <i class="fas fa-tag"></i> 
                                                    </span>
                                                </div>
                                                <select class="form-control form-select" id="scheme_name" name="scheme_name" onchange="fetchschemetypes(this.value);">
                                                </select>
                                            </div>
                                        </div>

                                        <div class="form-group col-lg-4 col-sm-12">
                                            <label for="scheme_type">
                                                Scheme Type <span class="text-danger">*</span>
                                            </label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text">
                                                        <i class="fas fa-sitemap"></i> 
                                                    </span>
                                                </div>
                                                <select class="form-control" id="scheme_type" name="scheme_type" readOnly>
                                                    <option value="">-- Select Type --</option>
                                            </select>
                                            </div>
                                        </div>

                                        <div class="form-group col-lg-4 col-sm-12">
                                            <label for="policy_no">
                                                Policy Number <span class="text-danger">*</span>
                                            </label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text">
                                                        <i class="fas fa-file-contract"></i>
                                                    </span>
                                                </div>
                                                <input type="text" class="form-control" id="policy_no" name="policy_no" placeholder="Enter Policy Number" >
                                            </div>
                                        </div>

                                    </div>

                                    <div class="row">

                                        <div class="form-group col-lg-4 col-sm-12">
                                            <label for="valid_from">
                                                Valid From <span class="text-danger">*</span>
                                            </label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text">
                                                        <i class="fas fa-calendar-alt"></i>
                                                    </span>
                                                </div>
                                                <input type="date" class="form-control" id="valid_from" name="valid_from" >
                                            </div>
                                        </div>

                                        <div class="form-group col-lg-4 col-sm-12">
                                            <label for="valid_to">
                                                Valid To <span class="text-danger">*</span>
                                            </label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text">
                                                        <i class="fas fa-calendar-day"></i>
                                                    </span>
                                                </div>
                                                <input type="date" class="form-control" id="valid_to" name="valid_to" >
                                            </div>
                                        </div>

                                        <div class="form-group col-lg-4 col-sm-12">
                                            <label for="scheme_status">
                                                Scheme Status <span class="text-danger">*</span>
                                            </label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text">
                                                        <i class="fas fa-toggle-on"></i> 
                                                    </span>
                                                </div>
                                                <select class="form-control" id="scheme_status" name="scheme_status" >
                                                    <option value="">-- Select Status --</option>
                                                    <option value="Active">Active</option>
                                                    <option value="Inactive">Inactive</option>
                                                    <option value="Expired">Expired</option>
                                                    <option value="Pending">Pending</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">

                                        <div class="form-group col-lg-4 col-sm-12">
                                            <label for="approved_status">Approval Status <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text">
                                                        <i class="fas fa-check-circle"></i>
                                                    </span>
                                                </div>
                                                <select class="form-control" id="approved_status" name="approved_status">
                                                    <option value="">-- Select Status --</option>
                                                    <option value="Hold">Hold</option>
                                                    <option value="Approved">Approved</option>
                                                    <option value="Rejected">Rejected</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="form-group col-lg-6 col-sm-12" id="remarkDiv" style="display: none;">
                                            <label for="remarks">
                                                Remarks
                                            </label>
                                                <textarea class="form-control" id="remarks" name="remarks" rows="3" placeholder="Enter reason for rejection..."></textarea>
                                        </div>

                                    </div>

                                </div>

                                <div class="card-footer text-center">
                                    <button class="btn btn-primary" type="submit" name="saveData" id="saveData" value=""> Submit</button>
                                </div>
                            </form>  
                        </div>  
                        
                    </div> 
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h4>In-Patient Schemes List</h4>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive" id="showMenusData">
                                    <div id="tableExport_wrapper" class="dataTables_wrapper container-fluid dt-bootstrap4 no-footer"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
        
            <form action="" method="POST" id="deleteFormId">
                <input type="hidden" name="deleteID" id="deleteID" value="" />
            </form>
            <!-- <form action="" method="POST" id="deleteFormId1"> -->
                <!-- <input type="hidden" name="deleteID1" id="deleteID1" value="" /> -->
            <!-- </form> -->
        </div>

    </section>
</div>

<?php require_once("ajax/footer.php") ?>

<script>

    $("document").ready(function() {
        $('#remarkDiv').hide(); 
        $('#patient_id').select2();
        fetchPatientdId();
        GetScheme();
        handleApprovalStatus();
    });

    function fetchPatientdId() {
        var orgId = $("#organizations").val();

        $.ajax({
            url: 'ajax/inpvitalsinfo/fetchpatientids.php',
            method: 'POST',
            data: {
                orgId: orgId
            },
            success: function(response) {
                $('#patient_id').html('<option value="">Select Patient ID</option>');

                if (response && Array.isArray(response)) {
                    response.forEach(function(id) {
                        $('#patient_id').append('<option value="' + id.patientId + '">' + id.patientId + '</option>');
                    });
                } else {
                    $('#patient_id').append('<option value="">No patient IDs available</option>');
                }
            },
            error: function(error) {
                console.error('AJAX Error:', error);
            }
        });
    }

    function fetchschemenames(){
        var orgId = $("#organizations").val();        

        $.ajax({
            url: "ajax/In-Patient/getschemenames.php",
            method: "POST",
            // dataType: "json",
            data: {
                orgId: orgId,
            },
            success: function (response) {
                console.log(response);

                const schemenameSelect = $("#scheme_name");

                schemenameSelect.empty().append('<option value="">Select Scheme Name</option>');

                response.forEach(function (item) {
                    schemenameSelect.append(
                        `<option value="${item.scheme_management_id}" >
                            ${item.scheme_name}
                        </option>`
                    );
                });
            },
            error: function (xhr, status, error) {
                console.error("Error fetching patient data: ", error);
            }
        });

    }

   function fetchschemetypes(schemename) {
        var orgId = $("#organizations").val();

        $.ajax({
            url: "ajax/In-Patient/getschemetype.php",
            method: "GET",
            dataType: "json",
            data: {
                org_id: orgId,
                scheme_name: schemename
            },
            success: function (data) {
                console.log(data);
                const schemetypeSelect = $("#scheme_type");
                schemetypeSelect.empty(); // Clear previous options

                if (data.scheme_type_id && data.scheme_type_name) {
                    schemetypeSelect.append(
                        `<option value="${data.scheme_type_id}" selected>
                            ${data.scheme_type_name}
                        </option>`
                    );
                } else {
                    schemetypeSelect.append('<option value="">-- Select Type --</option>');
                }
            },
            error: function (xhr, status, error) {
                console.error("Error fetching scheme type: ", error);
            }
        });
    }


    function GetScheme() {
        $.ajax({
            url: 'ajax/In-Patient/getScheme.php',
            type: 'GET',
            success: function(data) {
                var org_id = '<?=$SessionOrgId ?>';
                if(data) {
                    $("#tableExport_wrapper").html(data);
                    // document.getElementById("schemeForm").reset();
                    // fetchschemenames();
                    // document.getElementById('scheme_type').value = '';

                    $('#remarkDiv').hide();  
                    $('#remarks').val('');

                    var buttons_array =  [0, 1, 2, 3]; 
                    if(org_id == "0"){
                        buttons_array = [0, 1, 2, 3, 4];
                    }
                    $("#tableExport1").dataTable({
                        retrieve: true,
                        dom: 'lBrftip',
                        buttons: [
                            {
                                extend: 'copy',
                                exportOptions: { columns: buttons_array }
                            },
                            {
                                extend: 'excel',
                                exportOptions: { columns: buttons_array }
                            },
                            {
                                extend: 'csv',
                                exportOptions: { columns: buttons_array }
                            },
                            {
                                extend: 'pdf',
                                exportOptions: { columns: buttons_array }
                            },
                            {
                                extend: 'print',
                                exportOptions: { columns: buttons_array }
                            }
                        ],
                    });
                }
            },
            error: function(err)  {
                console.log(err);
            }
        });
    }

    $("#schemeForm").submit(function(event) {
        event.preventDefault();

        var id              = $("#id").val();
        var organizations   = $("#organizations").val();
        var patient_id      = $("#patient_id").val();
        var application_id  = $("#application_id").val();
        var scheme_name     = $("#scheme_name").val().trim();
        var scheme_type     = $("#scheme_type").val();
        var policy_no       = $("#policy_no").val();
        var valid_from      = $("#valid_from").val();
        var valid_to        = $("#valid_to").val();
        var scheme_status   = $("#scheme_status").val();
        var approved_status = $("#approved_status").val();
        var remarks         = $("#remarks").val();

        if (!organizations) { swal('', 'Please select an Organization!', 'warning'); return; }
        if (!patient_id) { swal('', 'Please enter Patient ID!', 'warning'); return; }
        if (!application_id) { swal('', 'Please enter Application ID!', 'warning'); return; }
        if (!scheme_name) { swal('', 'Please enter Scheme Name!', 'warning'); return; }
        if (!scheme_type) { swal('', 'Please select Scheme Type!', 'warning'); return; }
        if (!policy_no) { swal('', 'Please enter Policy Number!', 'warning'); return; }
        if (!valid_from) { swal('', 'Please select Valid From date!', 'warning'); return; }
        if (!valid_to) { swal('', 'Please select Valid To date!', 'warning'); return; }
        if (!scheme_status) { swal('', 'Please select Scheme Status!', 'warning'); return; }
        if (!approved_status) { swal('', 'Please select Approved Status!', 'warning'); return; }

        $.ajax({
            // url: 'ajax/In-Patient/inp_insert_scheme.php',
            url: 'ajax/In-Patient/inpInsertAndUpdateSchemes.php',
            type: 'POST',
            data: {
                id: id,
                organizations: organizations,
                patient_id: patient_id,
                application_id: application_id,
                scheme_name: scheme_name,
                scheme_type: scheme_type,
                policy_no: policy_no,
                valid_from: valid_from,
                valid_to: valid_to,
                scheme_status: scheme_status,
                approved_status: approved_status, 
                remarks: remarks
            },
            dataType: 'json',
            success: function(response) {
                // console.log(response);
                if (response.msg.toLowerCase().includes('duplicate')) {
                    swal('', response.msg, 'warning');
                } else if (response.msg.toLowerCase().includes('successfully')) {
                    swal('', response.msg, 'success');
                    clearForm();
                    GetScheme();

                    // Reset form or update UI as needed
                    // Example:
                    // $("#id").val('');
                    // $('#remarkDiv').hide();
                    // $('#remarks').val('');
                } else {
                    // For any other message or error
                    swal('', response.msg, 'info');
                }
            },
            error: function(err)  {
                console.log(err);
            }
        });
    });

    function editSchemes(id, application_id, patient_id, scheme_name, scheme_type, policy_no, valid_from, valid_to, scheme_status, approved_status, remarks, orgId) {
        window.scrollTo(0, 0);
        
        $("#organizations").val(orgId).trigger('change');
        $("#id").val(id);
        $("#application_id").val(application_id);
        setTimeout(function() {
            $("#patient_id").val(patient_id).trigger('change.select2');
        }, 500);
        fetchschemenames();
        setTimeout(function() {
            $("#scheme_name").val(scheme_name).trigger('change');
        }, 600);

         setTimeout(function() {
            $("#scheme_type").val(scheme_type);
        }, 700);
        
        $("#policy_no").val(policy_no);
        $("#valid_from").val(valid_from);
        $("#valid_to").val(valid_to);
        $("#scheme_status").val(scheme_status);
        $("#approved_status").val(approved_status);

        if (approved_status === 'Rejected') {
            $('#remarkDiv').show();
            $("#remarks").val(remarks);
        } else {
            $('#remarkDiv').hide();
            $('#remarks').val('');
        }
    }

    function deleteSchemes(id, scheme_name) {
        swal({
            title: "Are you sure?",
            text: "Do you want to delete \"" + scheme_name + "\" Record in Departments!",
            icon: "warning",
            buttons: true,
            dangerMode: true,
        }).then((willDelete) => {
            if (willDelete) {
                $.ajax({
                    url: 'ajax/In-Patient/DeleteSchemes.php',
                    type: 'POST',
                    data: { 'id': id },
                    success: function(data) {
                        if(data == 1) {
                            swal('', ' Record Deleted Successfully', 'success');
                            GetScheme();
                        } else {
                            swal('', 'Error occurred. Please try again', 'error');
                        }
                    },
                    error: function(err)  {
                        console.log(err);
                    }
                });

                $('#deleteID').val(id);
                swal('', ' Record Deleted Successfully', 'success').then((result) => {
                    $('#deleteFormId').submit();
                });
            }
        });
    }

    document.addEventListener("DOMContentLoaded", function () {
        const today = new Date().toISOString().split("T")[0];
        // document.getElementById("valid_from").setAttribute("min", today);
        // document.getElementById("valid_to").setAttribute("min", today);
    });

// { load application ids based on patient id}

function loadApplicationIds() {
    const patientId = $('#patient_id').val();
    var orgId = $("#organizations").val();
    if (patientId !== "") {
        $.ajax({
            url: 'ajax/inpvitalsinfo/get_application_ids.php',
            type: 'GET',
            data: { patient_id: patientId ,org_id:orgId},
            dataType: 'json',
            success: function(data) {
                console.log("Application IDs:", data); // Debugging output
                $('#application_id').val(data.appointment_id);
                $('#application_id').prop('readonly', true);
                 fetchschemenames(); 
            },
            error: function(xhr, status, error) {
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
            console.log("Response:", response); 
            if (response.status === 'success') {
                $('#patient_id').val(response.patient_id).trigger('change');
                $('application_id').prop('readonly', true);
                $('#editAppIdBtn').show();
                $('#patient_id').prop('disabled', false);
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
function loadPatientIdFromApplication() {
    const appointmentId = $('#application_id').val();

    if (appointmentId !== "") {
        $.ajax({
            url: 'ajax/inpvitalsinfo/get_patient_id.php',
            type: 'GET',
            data: { appointment_id: appointmentId },
            dataType: 'json',
            success: function(data) {
                if (data.patient_id) {
                    $('#patient_id').val(data.patient_id);
                }
            },
            error: function(xhr, status, error) {
                console.error('Error:', error);
            }
        });
    }
}

    function handleApprovalStatus() {
        $('#approved_status').on('change', function () {
            if ($(this).val() === 'Rejected') {
                $('#remarkDiv').show(); 
            } else {
                $('#remarkDiv').hide(); 
                $('#remarks').val(''); 
            }
        });
    }

    function clearForm() {
        // document.getElementById("schemeForm").reset();
        var orgId = $("#organizations").val();
        if(orgId != "") {
            $("#organizations").val('').trigger('change');
        }
        $('#remarkDiv').hide();
        $('#remarks').val('');
        $("#id").val('');
        $("#application_id").val('');
        $("#patient_id").val('');
        $("#scheme_name").val('').trigger('change');
        $("#scheme_type").val('');
        $("#policy_no").val('');
        $("#valid_from").val('');
        $("#valid_to").val('');
        $("#scheme_status").val('');
        $("#approved_status").val('');
    }
    
</script>