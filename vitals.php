<?php
require_once("ajax/header.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];

?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/bbbootstrap/libraries@main/choices.min.css">

<style>
    .select2 {
        width:100%!important;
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
            <li class="breadcrumb-item">Billing</li>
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
                                if ($SessionUserId == "1" && $SessionRoleId == "1") {
                            ?>

                            <div class="form-group col-lg-3 col-sm-12">
                                <label for="Organization" class="Organization"> Organization <span class="text-danger">*</span></label>
                                <select class="form-control form-select organizations" name="organizations" id="organizations">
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
                            } else{
                                $GetUserOrganization = mysqli_query($conn, "SELECT org_id FROM organization WHERE org_id='$SessionOrgId' AND status='1'") or die(mysqli_error($conn));
                                $ResUserOrg = mysqli_fetch_object($GetUserOrganization);
                            ?>

                            <input class="form-control" type="hidden" name="organizations" id="organizations" value="<?= $ResUserOrg->org_id ?>">

                            <?php
                            }
                            ?>

                            <div class="form-group col-lg-3 col-sm-12">
                                <label for="appointID"> Appointment ID <span class="text-danger">*</span> </label>
                                <select class="form-control form-select appointID " name="appointID" id="appointID">
                                    <option value="">Select Appointment Id</option>
                                    <?php
                                        if ($SessionUserId == "1" && $SessionRoleId == "1") {
                                            $sql1 = "SELECT appoint_id, appoint_unicode, appoint_register_id FROM appointment_online WHERE appoint_status='1'";
                                            $sql2 = "SELECT appoint_id, appoint_unicode, appoint_register_id FROM appointment_existing WHERE appoint_status='1'";
                                        } else {
                                            $sql1 = "SELECT appoint_id, appoint_unicode, appoint_register_id FROM appointment_online WHERE appoint_status='1' AND org_id='$SessionOrgId'";
                                            $sql2 = "SELECT appoint_id, appoint_unicode, appoint_register_id FROM appointment_existing WHERE appoint_status='1' AND org_id='$SessionOrgId'";
                                        }
                                        $sqlres1 = mysqli_query($conn, $sql1) or die(mysqli_error($conn));
                                        $sqlres2 = mysqli_query($conn, $sql2) or die(mysqli_error($conn));
                                
                                        while ($row = mysqli_fetch_assoc($sqlres1)) {
                                            echo "<option value='" . $row['appoint_id'] . "'>" . $row['appoint_register_id'] . "</option>";
                                        }
                                
                                        while ($row = mysqli_fetch_assoc($sqlres2)) {
                                            echo "<option value='" . $row['appoint_id'] . "'>" . $row['appoint_register_id'] . "</option>";
                                        }
                                    ?>
                                </select>
                            </div>
                        </div>
                        <div class="row"></div>
                        
                    </div>
                </form>                
            </div>
        </div>
        
        <!--  Showing Patient Details -->
        <div class="col-12" id="patientDetails"></div>
        <!--  Showing Patient Details -->

        <!-- Data Table -->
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
        <!-- Data Modal -->
    </section>

</div>


    <!-- Add & Modify Modal -->
    <div class="modal fade" id="addVitalsModal" tabindex="-1" role="dialog"
        aria-labelledby="addVitalsModalTitle">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
            <h5 class="modal-title" id="addVitalsModalTitle">Add Vitals</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            </div>
            <form id="vitalsForm">
                <div class="modal-body">
                    <input type="hidden" name="modalAppointId" id="modalAppointId">
                    <input type="hidden" name="vital_id" id="vital_id" value="" >
                    <div class="row">
                        <div class="form-group col-lg-3 col-sm-12">
                            <label for="bpSit">BP <i class="fa-solid fa-wheelchair"></i> (mmHg)</label>
                            <div class="d-flex align-items-center">
                                <input type="text" id="bpSitpre" name="bpSitpre" class="form-control " >
                                <span style="font-size:20px;font-weight:bold;" class="mx-2">/</span>
                                <input type="text" id="bpSitpost" name="bpSitpost" class="form-control ">
                            </div>
                        </div>

                        <div class="form-group col-lg-3 col-sm-12">
                            <label for="bpStand">BP <i class="fa-solid fa-person"></i>(Pediatric) (mmHg)</label>
                            <div class="d-flex align-items-center">
                                <input type="text" id="bpStandpre" name="bpStandpre" class="form-control " >
                                <span style="font-size:20px;font-weight:bold;" class="mx-2">/</span>
                                <input type="text" id="bpStandpost" name="bpStandpost" class="form-control " >
                            </div>
                        </div>

                        <div class="form-group col-lg-3 col-sm-12">
                            <label for="weight">Weight (Kg)</label>
                            <input type="text" id="weight" name="weight" class="form-control" >
                        </div>

                        <div class="form-group col-lg-3 col-sm-12">
                            <label for="height">Height (cm)</label>
                            <input type="text" id="height" name="height" class="form-control" >
                        </div>
                    </div>

                    <div class="row">
                        <div class="form-group col-lg-2 col-sm-12">
                            <label for="grbs">GRBS (mg/dL)</label>
                            <input type="text" id="grbs" name="grbs" class="form-control">
                        </div>

                        <div class="form-group col-lg-3 col-sm-12">
                            <label for="heartRate">Heart Rate (min)</label>
                            <input type="text" id="heartRate" name="heartRate" class="form-control">
                        </div>

                        <div class="form-group col-lg-2 col-sm-12">
                            <label for="temperature">Temp (°F)</label>
                            <input type="text" id="temperature" name="temperature" class="form-control" >
                        </div>

                        <div class="form-group col-lg-2 col-sm-12">
                            <label for="respiration">Resp (min)</label>
                            <input type="text" id="respiration" name="respiration" class="form-control">
                        </div>
                        <div class="form-group col-lg-3 col-sm-12">
                            <label for="spo2">SP02 (%) (on Room Air)</label>
                            <input type="text" id="spo2" name="spo2" class="form-control" >
                        </div>
                    </div>

                    <div class="row">
                        <div class="form-group col-lg-3 col-sm-12">
                            <label for="bloodGroup">Blood Group</label>
                            <select id="bloodGroup" name="bloodGroup" class="form-control">
                                <option value="" disabled selected>Select Blood Group</option>
                                <option value="A+">A+</option>
                                <option value="A-">A-</option>
                                <option value="B+">B+</option>
                                <option value="B-">B-</option>
                                <option value="O+">O+</option>
                                <option value="O-">O-</option>
                                <option value="AB+">AB+</option>
                                <option value="AB-">AB-</option>
                            </select>
                        </div>
                        <div class="form-group col-lg-2 col-sm-12">
                            <label for="cpap">CPAP</label>
                            <input type="text" id="cpap" name="cpap" class="form-control">
                        </div>

                        <div class="form-group col-lg-2 col-sm-12">
                            <label for="hfnc">HFNC</label>
                            <input type="text" id="hfnc" name="hfnc" class="form-control" >
                        </div>
                        <div class="form-group col-lg-2 col-sm-12">
                            <label for="vo2" >VO2</label>
                            <input type="text" id="vo2" name="vo2" class="form-control" >
                        </div>

                        <div class="form-group col-lg-3 col-sm-12">
                            <label for="bmi" >BMI Value</label>
                            <div class="d-flex align-items-center">
                                <input type="text" id="bmi" name="bmi" class="form-control" >
                                <span class="mx-1" style="font-size:30px;font weight:bold;">-</span>
                                <input type="text" id="bmi1" name="bmi1" class="form-control" >
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="form-group col-lg-12 col-sm-12">
                            <label for="overview" >Over-View of Patient</label></br>
                            <textarea name="overview" id="overview" class="form-control" placeholder="Enter notes"></textarea>
                        </div>

                    </div>
                </div>
                <div class="modal-footer br">
                    <button type="button" class="btn btn-primary" id="saveVitals">Add</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </form>
            
        </div>
        </div>
    </div>
    <!-- Add & Modify Modal -->

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/gh/bbbootstrap/libraries@main/choices.min.js"></script>

<?php require_once("ajax/footer.php") ?>

<script>
$(document).ready(function() {
    $("#appointID").select2();
    

    $("#appointID").change(function() {
        var appointID = $(this).val();
        $("#patientDetails").html('');
        if (appointID) {
            $.ajax({
                url: "ajax/vitals/fetchpatientdetails.php", 
                type: "POST",
                data: { appointID: appointID },
                success: function(response) {
                    $("#patientDetails").html(response);
                }
            });
        }
    });
    
    $("#organizations").change(function() {
        var orgId = $(this).val();
        
        if(orgId){
            $.ajax({
                url: "ajax/vitals/getappointmentsdata.php", 
                type: "POST",
                data: { org_id: orgId }, 
                success: function(response) {
                    console.log(response);
                    $("#appointID").html(response); 
                },
                error: function(error) {
                    console.log(error);
                }
            });
        }

    });
    $(document).on("click", ".add-vitals-btn", function() {
        $('#saveVitals').text('Add');
        $("#vitalsForm")[0].reset(); 
        let appointId = $(this).data("appointid");
        $("#modalAppointId").val(appointId);
    });

    $("#saveVitals").click(function (e) {
        e.preventDefault();

        var org_id = $("#organizations").val();
        if (org_id === "") {
            alert("Please select an organization.");
            return;
        }

        var isValid = false;
        $("#vitalsForm input[type='text'], #vitalsForm textarea, #vitalsForm select").each(function () {
            var value = $(this).val();
            var fieldId = $(this).attr("id");

            if (value !== null) { 
                value = value.trim(); 

                if (fieldId !== "modalAppointId" && value !== "") {
                    isValid = true;
                    return false; 
                }
            }
        });

        if (!isValid) {
            swal('', "Please fill at least one input field before submitting.", 'warning');
            return;
        }

        var formData = $("#vitalsForm").serialize() + "&" + $.param({ organizations: org_id });

        $.ajax({
            type: "POST",
            url: "ajax/vitals/insertvitals.php",  
            data: formData,
            success: function (data) {
                console.log(data);
                if (data === "1") {
                    swal({
                        title: '',
                        text: 'Vitals Added Successfully',
                        icon: 'success',
                        buttons: {
                            ok: {
                                text: 'OK',
                                value: true,
                                visible: true,
                                className: 'btn btn-primary'
                            }
                        },
                        closeOnClickOutside: false 
                    }).then(function() {
                        $("#addVitalsModal").modal("hide"); 
                        $("#vitalsForm")[0].reset(); 
                        GetVitalsDetails()
                    });
                } else if (data === "2") {
                    swal({
                        title: '',
                        text: 'Vitals Updated Successfully',
                        icon: 'success',
                        buttons: {
                            ok: {
                                text: 'OK',
                                value: true,
                                visible: true,
                                className: 'btn btn-primary'
                            }
                        },
                        closeOnClickOutside: false
                    }).then(function() {
                        $("#addVitalsModal").modal("hide"); 
                        $('#saveVitals').text('Add');
                        $("#appointID").trigger('change');
                        $("#vitalsForm")[0].reset();      
                        GetVitalsDetails()                   
                    });
                } else if (data === "4") {
                    swal('', "Something went wrong", 'warning');
                } else if (data === "3") {
                    swal('', 'Vitals already Exsits !', 'warning');
                } else {
                    swal('', "Something went wrong", 'warning');
                }
            },
            error: function () {
                alert("Error in submitting form!");
            }
        });
    });


    $(document).on("click", ".edit-vital", function () {
        var vitalData = $(this).data("vital");
        // console.log("Editing Vital:", vitalData); 

        $('#modalAppointId').val(vitalData.appointment_id);
        $('#vital_id').val(vitalData.vital_id);

        if (vitalData.BPsit) {
            let bpSitValues = vitalData.BPsit.split('/');
            $('#bpSitpre').val(bpSitValues[0] || '');
            $('#bpSitpost').val(bpSitValues[1] || '');
        }

        if (vitalData.BPstand) {
            let bpStandValues = vitalData.BPstand.split('/');
            $('#bpStandpre').val(bpStandValues[0] || '');
            $('#bpStandpost').val(bpStandValues[1] || '');
        }

        $('#weight').val(vitalData.weight);
        $('#height').val(vitalData.height);
        $('#grbs').val(vitalData.GRBS);
        $('#heartRate').val(vitalData.heartrate);
        $('#temperature').val(vitalData.temperature);
        $('#respiration').val(vitalData.resp);
        $('#spo2').val(vitalData.sp02percent);
        $('#bloodGroup').val(vitalData.bloodgroup);
        $('#cpap').val(vitalData.CPAP);
        $('#hfnc').val(vitalData.HFNC);
        $('#vo2').val(vitalData.VO2);
        $('#overview').val(vitalData.Overviewofpatient);

        if (vitalData.BMIvalue) {
            let bmiValues = vitalData.BMIvalue.split('-');
            $('#bmi').val(bmiValues[0] || '');
            $('#bmi1').val(bmiValues[1] || '');
        }

        $('#saveVitals').text('Update');
        $("#addVitalsModal").modal("show"); 
    });

    $(document).on("click", ".delete-vital", function () {
        var deleteVitalId = $(this).data("deletevitalid");
        var patient_name = $(this).data("patientname");
        
        swal({
            title: "Are you sure?",
            text: "Do you wish to delete \"" + patient_name + "\" vitals!",
            icon: "warning",
            buttons: true,
            dangerMode: true,
        }).then((willDelete) => {
            if (willDelete) {
                $.ajax({
                    url: 'ajax/vitals/deleteVitals.php',
                    type: 'POST',
                    data: {
                        'vital_id': deleteVitalId
                    },
                    success: function(data) {
                        if(data == 1) {
                            swal('', patient_name + ' Deleted Successfully', 'success');
                            GetVitalsDetails();
                        } else {
                            swal('','Error occured. Please try again', 'error')
                        }
                    },
                    error: function(err)  {
                        console.log(err);
                    }
                });
            }
        });
    });


    function GetVitalsDetails() {
        $.ajax({
            url: 'ajax/vitals/getvitalsdata.php',
            type: 'GET',
            success: function(data) {
                var org_id = '<?=$SessionOrgId?>';
                if(data) {
                    $("#showVitalsData").html(data);
                    var buttons_array= [0, 1, 2, 3, 4 , 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17];
                        if(org_id == "0"){
                                buttons_array = [0, 1, 2, 3, 4 , 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18];
                        }
                    $("#tableExport2").dataTable({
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
                }
            },
            error: function(err)  {
                console.log(err);
            }
        });
    }
    GetVitalsDetails();
});

</script>