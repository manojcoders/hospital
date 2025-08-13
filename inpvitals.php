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
if (!empty($orgId)) {
    $SessionOrgId = $orgId;
}
?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/bbbootstrap/libraries@main/choices.min.css">

<style>
    .select2 {
        width:80%!important;
    }
    .btn-group, .btn-group-vertical {
        position: relative;
        display: -webkit-inline-box;
        display: -ms-inline-flexbox;
        display: inline-flex;
        vertical-align: middle;
        margin-top: 20px;
    }
    .tanNumber, .gstNumber{
        text-transform: uppercase;
    }
    .amount{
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
    }*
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
    .table tbody tr td, 
    .table tbody tr th {
        height: 35px !important; 
       
    }
    .divider {
        margin: 0 5px;
        
    }
    

</style>



<!-- Main Content -->
<div class="main-content">
    <section class="section">
        <ul class="breadcrumb breadcrumb-style ">
            <li class="breadcrumb-item">
              <h4 class="page-title m-b-0">Vitals</h4>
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
            <li class="breadcrumb-item">Add & Modify Vitals</li>
        </ul>

        <div class="col-12 col-md-12 col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h4>Vitals</h4>
                </div>
                <form method="POST" id="FormId" action="" enctype="multipart/form-data" class="">
                    
                    <div class="card-body">
                        <div class="row">
                            <?php
                            if($SessionUserId == "1" && $SessionRoleId=="1"){
                                        ?>
                                        <div class="form-group col-lg-3 col-sm-12">
                                            <label for="Organization" class="Organization"> Organization <span class="text-danger">*</span></label>
                                            <select class="form-control form-select" name="organizations" id="organizations" onchange="getPatientIds()">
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
                                            <label for="PatientID">Patient ID <span class="text-danger">*</span></label>
                                            <select class="form-control form-select" name="PatientID" id="PatientID" style="width: 100%;" onchange="loadApplicationIds()">
                                                <option value="">Select Patient ID</option>
                                            </select>
                                        </div>

                                        <div class="form-group col-lg-4 col-sm-12">
                                            <label for="applicationID">Application Number<span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <input type="text" class="form-control" name="applicationID" id="applicationID" placeholder="Enter Application ID">
                                                <button type="button" class="btn btn-outline-secondary" onclick="enableAppIdEdit()" id="editAppIdBtn" ><i class="fa fa-edit"></i>
                                                </button>
                                                <button type="button" class="btn btn-primary" onclick="checkApplicationId()"><i class="bi bi-check2-circle"></i></button>
                                                    
                                            </div>
                                        </div>


                                <div class="row">
                                    <div class="form-group col-lg-2 col-sm-12">
                                        <label for="patient_bp_sit" ><i class="material-icons bpicon icon-color" style="font-size: 15px !important;">airline_seat_recline_normal</i>BP/mmHg</label>
                                        <div class="input-wrapper">
                                            <input type="text" class="form-control" name="bpSit_systolic" id="bpSit_systolic" value="">
                                            <span class="divider">/</span>
                                            <input type="text" class="form-control" name="bpSit_diastolic" id="bpSit_diastolic" value="">
                                        </div>
                                    </div> 

                                    <div class="form-group col-lg-2 col-sm-12">
                                        <label for="patient_bp_stand" ><i class="fa-solid fa-person bpicon icon-color"></i>BP/mmHg</label>
                                        <div class="input-wrapper">
                                            <input type="text" class="form-control" name="bpStand_systolic" id="bpStand_systolic" value="">
                                            <span class="divider">/</span>
                                            <input type="text" class="form-control" name="bpStand_diastolic" id="bpStand_diastolic" value="">
                                        </div>
                                    </div>

                                    <div class="form-group col-lg-2 col-sm-12">
                                        <label for="weight">Weight (Kg)</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text">
                                                    <i class="fa-solid fa-weight-scale icon-color"></i>
                                                </div>
                                            </div>
                                            <input type="text" class="form-control" name="weight" id="weight" value="" onchange="calculateBMI();">
                                        </div>
                                    </div>

                                    <div class="form-group col-lg-2 col-sm-12">
                                        <label for="height">Height (cms)</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text">
                                                    <i class="fas fa-ruler-vertical icon-color"></i>
                                                </div>
                                            </div>
                                            <input type="text" class="form-control" name="height" id="height" value="" onchange="calculateBMI();">
                                        </div>
                                    </div>

                                    <div class="form-group col-lg-2 col-sm-12">
                                        <label for="bmi">BMI Value</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text">
                                                    <img src="assets/img/bmi.jpeg" alt="SpO2 Icon" width="18" height="18" classs = "fw-bold">
                                                </div>
                                            </div>
                                            <input type="text" class="form-control" name="bmi" id="bmi" value="" readonly>
                                        </div>
                                    </div>

                                    <div class="form-group col-lg-2 col-sm-12">
                                        <label for="grbs">GRBS (mg/dL)</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text">
                                                    <i class="fa-solid fa-droplet icon-color"></i>
                                                </div>
                                            </div>
                                            <input type="text" class="form-control" name="grbs" id="grbs" value="">
                                        </div>
                                    </div>

                                    <div class="form-group col-lg-2 col-sm-12">
                                        <label for="heart_rate">Heart Rate/min</label>
                                        <div class="input-group">
                                                <span class="input-group-text">
                                                    <i class="fa-solid fa-heart-pulse icon-color"></i>
                                                </span>
                                            <input type="text" class="form-control" name="heart_rate" id="heart_rate" value="">
                                        </div>
                                    </div>

                                    <div class="form-group col-lg-2 col-sm-12">
                                        <label for="temperature">Temp (°F)</label>
                                        <div class="input-group">
                                                <span class="input-group-text">
                                                    <i class="bi bi-thermometer-half icon-color"></i>
                                                </span>
                                            <input type="text" class="form-control" name="temperature" id="temperature" value="">
                                        </div>
                                    </div>

                                    <div class="form-group col-lg-2 col-sm-12">
                                        <label for="respiration_rate">Resp / min</label>
                                        <div class="input-group">
                                                <span class="input-group-text">
                                                    <i class="bi bi-lungs-fill icon-color"></i>
                                                </span>
                                            <input type="text" class="form-control" name="respiration_rate" id="respiration_rate" value="">
                                        </div>
                                    </div>

                                    <div class="form-group col-lg-2 col-sm-12">
                                        <label for="spO2">SPO2 (%) (on Room Air)</label>
                                        <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <div class="input-group-text">
                                                        <img src="assets/img/spo2.jpg" alt="SpO2 Icon" width="22" height="22" classs = "fw-bold">
                                                    </div>
                                                </div>
                                            <input type="tel" class="form-control" name="spO2" id="spO2" value="">
                                            <span class="input-group-text">%</span>
                                        </div>
                                    </div>
                                    <input type="hidden" id="vitals_id" value=""> 
                                    <div class="form-group col-lg-4 col-sm-12">
                                        <label for="respiration_rate">Over-View of Patient</label>
                                        <div class="input-group">
                                                <span class="input-group-text">
                                                    <i class="fa-solid fa-street-view icon-color"></i>
                                                </span>
                                            <textarea name="overview" id="overview" class="form-control" placeholder="Enter notes"></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group col-lg-3 col-sm-12">
                                        <label for="recorded_by">Recorded By</label>
                                        <div class="input-group">
                                            <span class="input-group-text">
                                                <i class="fa-solid fa-street-view icon-color"></i>
                                            </span>
                                            <select class="form-control form-select select2" name="recorded_by" id="recorded_by" style="width: 100%;">
                                                <option value="">Select Staff Name</option>
                                                <?php
                                                $GetStaffId = mysqli_query($conn, "SELECT staff_id, fullname FROM inp_staff_details WHERE status='1' ORDER BY staff_id ASC") or die(mysqli_error($conn));
                                                while ($ResStaffId = mysqli_fetch_object($GetStaffId)) {
                                                ?>
                                                    <option value="<?= $ResStaffId->fullname ?>"><?= $ResStaffId->fullname ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>


                                    <div class="form-group col-lg-3 col-sm-12">
                                        <label for="recorded_on">Recorded On</label>
                                        <div class="input-group">
                                            <span class="input-group-text">
                                                <i class="bi bi-calendar-event-fill icon-color"></i>    
                                            </span>
                                            <input type="datetime-local" class="form-control" name="recorded_on" id="recorded_on" value="">
                                        </div>
                                    </div>

                                   
                        <div class="row mt-5">
                        <div class="form-group col-md-12 col-sm-12 text-center">
                            <button type="submit" class="btn btn-primary" id="submit_btn">Submit</button>
                        </div>
                    </div>
                    </div>
                </form>                
            </div>
        </div>
     </div>
      
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4>Vitals List</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive" id="showVitalsData">
                        <div id="tableExport_wrapper" class="dataTables_wrapper container-fluid dt-bootstrap4 no-footer"></div>
                    </div>
                </div>
            </div>
        </div>

    </section>

</div>
                                            


                </div>
                
            </form>
            
        </div>
        </div>
    </div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/gh/bbbootstrap/libraries@main/choices.min.js"></script>

<?php require_once("ajax/footer.php") ?>

<script>
    $("document").ready(function() {
        $('#PatientID').select2({
            placeholder: "Select Patient ID",
            allowClear: true
        });
        getPatientIds();
        fetchvitals();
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
            $('#PatientID').html('<option value="">Select Patient ID</option>');

            if (response && Array.isArray(response)) {
                response.forEach(function(id) {
                    $('#PatientID').append('<option value="' + id.patientId + '">' + id.patientId + '</option>');
                });
            } else {
                $('#PatientID').append('<option value="">No patient IDs available</option>');
            }
        },
        error: function(error) {
            console.error('AJAX Error:', error);
        }
    });
}


    var org_id = '<?=$SessionOrgId ?>';

    function checkApplicationId() {
        const appId = $('#applicationID').val().trim();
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
                    $('#PatientID').val(response.patient_id).trigger('change');
                    $('#applicationID').prop('readonly', true);
                    $('#editAppIdBtn').show();
                    $('#PatientID').prop('disabled', false);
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
        $('#applicationID').prop('readonly', false).focus();
    }

    function fetchvitals() {
        var orgId = $("#organizations").val();
        var patientId = $("#PatientID").val();
        var applicationId = $("#applicationID").val();

        
            $.ajax({
                url: "ajax/inpvitalsinfo/getvitals.php",
                method: "GET",
                data: {
                    orgId: orgId,
                    PatientID: patientId,
                    applicationID: applicationId
                },
                success: function (response) {
                    console.log(response);
                    $("#tableExport_wrapper").html(response); 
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
                                        exportOptions: {
                                        columns: buttons_array
                                        },
                                    },
                                    {
                                        extend: 'excel',
                                        exportOptions: {
                                        columns: buttons_array
                                        },
                                    },
                                    {
                                        extend: 'csv',
                                        exportOptions: {
                                        columns: buttons_array
                                        },
                                    },
                                    {
                                        extend: 'pdf',
                                        exportOptions: {
                                        columns: buttons_array
                                        },
                                    },
                                    {
                                        extend: 'print',
                                        exportOptions: {
                                        columns: buttons_array
                                        },
                                    },
                                    ],
                    });
                },
                error: function (error) {
                    console.log(error);
                    $("#showVitalsData").html("<p class='text-danger'>Error loading vitals data.</p>");
                }
            });
        }
    

    document.getElementById("weight").addEventListener("input", calculateBMI);
    document.getElementById("height").addEventListener("input", calculateBMI);

    function calculateBMI() {
        let weight = parseFloat(document.getElementById("weight").value);
        let heightCm = parseFloat(document.getElementById("height").value);
        if (weight > 0 && heightCm > 0) {
            let heightM = heightCm / 100;
            let bmi = (weight / (heightM * heightM)).toFixed(2);
            document.getElementById("bmi").value = bmi;
        }
    }

    function loadApplicationIds() {
        const patientId = $('#PatientID').val();
        var orgId = $("#organizations").val();
        if (patientId !== "") {
            $.ajax({
                url: 'ajax/inpvitalsinfo/get_application_ids.php',
                type: 'GET',
                data: { patient_id: patientId,org_id:orgId },
                dataType: 'json',
                success: function(data) {
                    $('#applicationID').val(data.appointment_id);
                    $('#applicationID').prop('readonly', true);
                    fetchvitals();
                },
                error: function(xhr, status, error) {
                    console.error('Error:', error);
                }
            });
        }
    }

    function loadPatientIdFromApplication() {
        const appointmentId = $('#applicationID').val();

        if (appointmentId !== "") {
            $.ajax({
                url: 'ajax/inpvitalsinfo/get_patient_id.php',
                type: 'GET',
                data: { appointment_id: appointmentId },
                dataType: 'json',
                success: function(data) {
                    if (data.patient_id) {
                        $('#PatientID').val(data.patient_id);
                        fetchvitals();
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error:', error);
                }
            });
        }
    }

    $("#submit_btn").click(function (event) {
        event.preventDefault();

        var organizations = $("#organizations").val();
        var patientId = $("#PatientID").val();
        var applicationId = $("#applicationID").val();

        var bpSitSystolic = $("#bpSit_systolic").val();
        var bpSitDiastolic = $("#bpSit_diastolic").val();

        var bpStandSystolic = $("#bpStand_systolic").val();
        var bpStandDiastolic = $("#bpStand_diastolic").val();

        var weight = $("#weight").val();
        var height = $("#height").val();
        var bmi = $("#bmi").val();

        var grbs = $("#grbs").val();
        var heartRate = $("#heart_rate").val();
        var temperature = $("#temperature").val();
        var respirationRate = $("#respiration_rate").val();
        var spo2 = $("#spO2").val();
        var overview = $("#overview").val();
        var recordedby = $("#recorded_by").val();
        var recordedon = $("#recorded_on").val();

        var vitalsId = $("#vitals_id").val();
        $.ajax({
            url: 'ajax/inpvitalsinfo/insertvitals.php',
            type: 'POST',
            data: {
                vitals_id: vitalsId,
                organizations: organizations,
                PatientID: patientId,
                applicationID: applicationId,
                bpSit_systolic: bpSitSystolic,
                bpSit_diastolic: bpSitDiastolic,
                bpStand_systolic: bpStandSystolic,
                bpStand_diastolic: bpStandDiastolic,
                weight: weight,
                height: height,
                bmi: bmi,
                grbs: grbs,
                heart_rate: heartRate,
                temperature: temperature,
                respiration_rate: respirationRate,
                spO2: spo2,
                overview: overview,
                recordedby:recordedby,
                recordedon:recordedon
            },
            success: function (data) {
                if (data == "1") {
                    swal('', 'Vitals Inserted Successfully', 'success').then(() => {
                        $('#FormId')[0].reset();
                        $("#vitals_id").val('');
                        location.reload();
                    });
                } else if (data == "2") {
                    swal('', 'Vitals Updated Successfully', 'success').then(() => {
                        $('#FormId')[0].reset();
                        $("#vitals_id").val('');
                        location.reload();
                    });
                } else {
                    swal('', 'Error occurred. Please try again.', 'error');
                }
            },

        });
    });

function editVitals(id, org, patientId, appId, sitSys, sitDia, standSys, standDia, weight, height, bmi, grbs, heartRate, temperature, respRate, spo2, overview, recordedby, recordedon) {

     window.scrollTo(0, 0);

    $("#vitals_id").val(id);
    $("#organizations").val(org);
    $("#PatientID").val(patientId).trigger('change');
    $("#applicationID").val(appId);
    $("#bpSit_systolic").val(sitSys);
    $("#bpSit_diastolic").val(sitDia);
    $("#bpStand_systolic").val(standSys);
    $("#bpStand_diastolic").val(standDia);
    $("#weight").val(weight);
    $("#height").val(height);
    $("#bmi").val(bmi);
    $("#grbs").val(grbs);
    $("#heart_rate").val(heartRate);
    $("#temperature").val(temperature);
    $("#respiration_rate").val(respRate);
    $("#spO2").val(spo2);
    $("#overview").val(overview);
    $("#recorded_by").val(recordedby).trigger('change');
    $("#recorded_on").val(recordedon);
}


function deletevitals(vitals_id) {    
        swal({
            title: "Are you sure?",
            text: "Do you wish to delete the vitals!",
            icon: "warning",
            buttons: true,
            dangerMode: true,
        }).then((willDelete) => {
            if (willDelete) {
                $.ajax({
                    url: 'ajax/inpvitalsinfo/deletevitals.php',
                    type: 'POST',
                    data: {
                        'vitals_id': vitals_id
                    },
                    success: function(data) {
                        if(data == 1) {
                            swal("Vitals", "Deleted Successfully")
                            .then(() => location.reload());
                            Getroles();
                        } else {
                            swal("error", "Error occured. please try again");
                        }
                    },
                    error: function(err)  {
                        console.log(err);
                    }
                });

                
                $('#deleterolesid').val(role_id);
                swal('',' Deleted Successfully', 'success').then((result) => {
                    $('#deleterolesformid').submit();
                });
            }
        });
    }

</script>
