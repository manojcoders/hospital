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
                <h4 class="page-title m-b-0">Room</h4>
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
            <li class="breadcrumb-item">Bed</li>
            <li class="breadcrumb-item">Allocation</li>
        </ul>
        <!-- {   body  } -->
        <div class="col-12 col-md-12 col-lg-12">
            <div class="tab-content" id="pills-tabContent">
                <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab" tabindex="0">
                    <div class="card">
                        <div class="card-header">
                            <h4>Room Allocation </h4>
                        </div>
                        <form method="POST" id="roomAllocationForm" action="" enctype="multipart/form-data" class="">
                            <input type="hidden" id="room_allocation_id" name="room_allocation_id">
                            <div class="card-body">
                                <div class="row">
                                    <?php

                                    if ($SessionUserId == "1" && $SessionRoleId == "1") {
                                    ?>
                                        <div class="form-group col-lg-3 col-sm-12">
                                            <label for="Organization" class="Organization"> Organization <span
                                                    class="text-danger">*</span></label>
                                            <select class="form-control form-select" name="organizations" id="organizations">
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
                                        <select class="form-control form-select" name="patient_id" id="patient_id" style="width: 100%;" onchange="loadApplicationIds()">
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
                                </div>

                                <div class="row">
                                    <div class="form-group col-lg-4 col-sm-12">
                                        <label for="datetime">Start Date <span class="text-danger">*</span> </label>
                                        <input type="datetime-local" class="form-control" name="start_date" id="start_date" />
                                    </div>
                                    <div class="form-group col-lg-4 col-sm-12">
                                        <label for="datetime">End Date </label>
                                        <input type="datetime-local" class="form-control" name="end_date" id="end_date" />
                                    </div>
                                    <div class="form-group col-lg-4 col-sm-12">
                                        <label for="">Under Scheme</label>
                                        <input type="text" class="form-control" name="underscheme" id="underscheme" disabled>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-2 col-sm-12">
                                        <div class="btn btn-primary" onclick="fetchpatientallocatedroom();">Upgrade</div>
                                    </div>
                                    <div id="prbedinfo" class="col-lg-8 col-sm-12" style="display:none;">
                                        <div class="row">
                                        <div class="col-lg-6 col-sm-12">
                                            <label for="previousbed">Previously Allocated Bed<span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="previousbed" id="previousbed" value="" readonly>
                                        </div>
                                        <div class="col-lg-6 col-sm-12">
                                            <label for="previousbed_charge">Previous Bed Charge <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="previousbed_charge" id="previousbed_charge" value="" disabled>
                                        </div>
                                            </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-lg-3 col-sm-12">
                                        <label for="floor_num">Floor Number <span class="text-danger">*</span></label>
                                        <select class="form-control form-select" name="floor_num" id="floor_num">
                                            <option value="">Select Floor Number</option>
                                        </select>
                                    </div>
                                    <div class="form-group col-lg-3 col-sm-12">
                                        <label for="ward_name">Ward Name <span class="text-danger">*</span></label>
                                        <select class="form-control form-select" name="ward_name" id="ward_name">
                                            <option value="">Select Ward Name</option>
                                        </select>
                                    </div>
                                    <div class="form-group col-lg-3 col-sm-12">
                                        <label for="room_type">Room Type <span class="text-danger">*</span></label>
                                        <select class="form-control form-select" name="room_type" id="room_type">
                                            <option value="">Select Room Type</option>
                                        </select>
                                    </div>
                                    <div class="form-group col-lg-3 col-sm-12">
                                        <label for="room_name">Room Number <span class="text-danger">*</span></label>
                                        <select class="form-control form-select" name="room_name" id="room_name">
                                            <option value="">Select Room Number</option>
                                        </select>
                                    </div>
                                    <div class="form-group col-lg-3 col-sm-12">
                                        <label for="bed_type">Bed Type <span class="text-danger">*</span></label>
                                        <select class="form-control form-select" name="bed_type" id="bed_type">
                                            <option value="">Select Bed Type</option>
                                        </select>
                                    </div>

                                    <div class="form-group col-lg-3 col-sm-12">

                                        <label for="bed_number">Bed Number <span class="text-danger">*</span></label>
                                        <select class="form-control form-select" name="bed_number" id="bed_number">
                                            <option value="">Select Bed Number</option>
                                        </select>
                                    </div>
                                    <div class="form-group col-lg-3 col-sm-12">

                                        <label for="bed_price">Charge <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control " name="bed_price" id="bed_price" value="0" readonly>

                                    </div>
                                    <input type="hidden" class="form-control " name="bed_id" id="bed_id" value="" readonly>
                                </div>


                                <div class="row">

                                    <div class="form-group col-lg-3 col-sm-12">
                                        <label for="amount">Amount </label>
                                        <input type="text" class="form-control" name="amount" id="amount" value="0" readonly>
                                    </div>
                                    <div id="extrachargediv" style="display:none" class="form-group col-lg-3 col-sm-12">
                                        <label for="extra_charge">Extra Charge Amount </label>
                                        <input type="text" class="form-control" name="extra_charge" id="extra_charge" value="0" readonly>
                                    </div>
                                    <!-- <div style="display:none;" class="form-group col-lg-3 col-sm-12">
                                        <label for="total_charge">final Charge Amount </label>
                                        <input type="text" class="form-control" name="total_charge" id="total_charge" value="0">
                                    </div> -->
                                    <div class="form-group col-lg-6 col-sm-12">
                                        <label for="note">Note</label>
                                        <textarea class="form-control" name="note" id="note"></textarea>
                                    </div>

                                    <div class="card-footer text-center">
                                        <button class="btn btn-primary" name="submitBtn" id="submitBtn" value="">Submit</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-12 col-lg-12">
            <div class="tab-content" id="pills-tabContent">
                <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab" tabindex="0">
                    <div class="card">
                        <div class="card-header">
                            <h4>Room Allocation List</h4>
                        </div>
                        <div class="card-body" id="showMenusData">
                            <div class="col-12 col-md-12 table-responsive">
                                <!-- Injected table will appear here -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </section>
</div>

<!-- No form needed if using AJAX. If you want to use a form fallback, keep this: -->
<form id="deleteFormId" method="POST" action="ajax/patientinve/patientdelete.php">
    <input type="hidden" name="room_allocation_id" id="deleteID" value="">
</form>


<!-- <div class="modal fade" id="upgradedModal" tabindex="-1" role="dialog" aria-labelledby="upgradedModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="upgradedModalLabel">Upgraded Information</h5>
            </div>

            <div class="modal-body">
                <div class="row">
                    <div class="form-group col-lg-3 col-sm-12">
                        <label for="modal_ward_name">Ward Name <span class="text-danger">*</span></label>
                        <select class="form-control form-select" id="modal_ward_name" name="modal_ward_name"></select>
                    </div>
                    <div class="form-group col-lg-3 col-sm-12">
                        <label for="modal_room_name">Room Number <span class="text-danger">*</span></label>
                        <select class="form-control form-select" id="modal_room_name" name="modal_room_name"></select>
                    </div>
                    <div class="form-group col-lg-3 col-sm-12">
                        <label for="modal_bed_type">Bed Type <span class="text-danger">*</span></label>
                        <select class="form-control form-select" id="modal_bed_type" name="modal_bed_type"></select>
                    </div>
                    <div class="form-group col-lg-3 col-sm-12">
                        <label for="modal_bed_number">Bed Number <span class="text-danger">*</span></label>
                        <select class="form-control form-select" id="modal_bed_number" name="modal_bed_number"></select>
                    </div>
                </div>

                <div class="row">
                    <div class="form-group col-lg-4 col-sm-12">
                        <label for="modal_charge">Charge</label>
                        <input type="number" class="form-control" id="modal_charge" readonly>
                    </div>
                    <div class="form-group col-lg-4 col-sm-12">
                        <label for="modal_extra_charge">Extra Charge</label>
                        <input type="number" class="form-control" id="modal_extra_charge">
                    </div>
                    <div class="form-group col-lg-4 col-sm-12">
                        <label for="modal_final_charge">Final Charge</label>
                        <input type="number" class="form-control" id="modal_final_charge" readonly>
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-primary" id="submitUpgrade">Submit</button>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>

        </div>
    </div>
</div> -->

<?php require_once("ajax/footer.php") ?>
<script>
    $(document).ready(function() {
        $('#patient_id').select2();
        
        fetchfloornumbers();
        GetRoomAllocation();

        });

        $('#organizations').on('change', function() {
            fetchfloornumbers();
        });

        $('#floor_num').on('change', function() {
            fetchwardname();
            
        });

        $('#ward_name').on('change', function() {
            fetchroomtype();
            
        });
         $('#room_type').on('change', function() {
            fetchroomnumber();
            
        });
        

        $('#room_name').on('change', function() {
            fetchbedtype();
        });

        $('#bed_type').on('change', function() {
            fetchbednumbers(this.value);
        });

        $("#bed_number").on("change", function() {
            const selectedPrice = $(this).find(':selected').data('price') || '0';
            const selectedBedId = $(this).find(':selected').data('bedid') || '';
            $("#bed_price").val(selectedPrice);
            $("#bed_id").val(selectedBedId);
            calculateTotalBedCharge();
        });

        // Calculate total charge when dates or bed price change in main form
        $('#start_date, #end_date, #bed_price').on('change keyup', function() {
            calculateTotalBedCharge();
        });

        $('#extra_charge, #amount').on('change keyup', function() {
            calculateFinalBedCharge();
        });
    

    // { load application ids based on patient id}

    function loadApplicationIds() {
        const patientId = $('#patient_id').val();

        if (patientId !== "") {
            $.ajax({
                url: 'ajax/inpvitalsinfo/get_application_ids.php',
                type: 'GET',
                data: {
                    patient_id: patientId
                },
                dataType: 'json',
                success: function(data) {
                    var appointid=data.appointment_id;
                    $('#application_id').val(data.appointment_id);
                    $('#application_id').prop('readonly', true);
                    // fetchpatientallocatedroom();
                    fetchschemedetails(patientId,appointid);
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
                console.log("Response:", response);
                if (response.status === 'success') {
                    $('#patient_id').val(response.patient_id).trigger('change');
                    $('#application_id').prop('readonly', true);
                    $('#editAppIdBtn').show();
                    $('#patient_id').prop('disabled', false);
                    
                } else {
                    $('#patient_id').val('').trigger('change.select2');
                    alert("No matching patient found for this Application ID.");
                }
            },
            error: function() {
                alert("Error while fetching patient data.");
            }
        });
    }

    function getroomdetails(currentbed_id, targetCell) {
        fetchBedTypeName(currentbed_id, function(bedTypeName) {
            if (bedTypeName) {
                const beddetails = `Floor-${bedTypeName.floor_number}/${bedTypeName.ward_name}/Room-${bedTypeName.room_number}/${bedTypeName.bed_type_name}/Bed-${bedTypeName.bed_number}`;
                targetCell.text(beddetails);
            } else {
                targetCell.text('N/A');
            }
        });
    }


    // function loadPatientIdFromApplication() {
    //     const appointmentId = $('#application_id').val();

    //     if (appointmentId !== "") {
    //         $.ajax({
    //             url: 'ajax/inpvitalsinfo/get_patient_id.php',
    //             type: 'GET',
    //             data: {
    //                 appointment_id: appointmentId
    //             },
    //             dataType: 'json',
    //             success: function(data) {
    //                 if (data.patient_id) {
    //                     $('#patient_id').val(data.patient_id);
    //                 }
    //                 fetchpatientallocatedroom();
    //             },
    //             error: function(xhr, status, error) {
    //                 console.error('Error:', error);
    //             }
    //         });
    //     }
    // }

   
    function fetchschemedetails(patientId,appointid){
        var orgId = $("#organizations").val();

         $.ajax({
            url: 'ajax/patientinve/get_scheme_details.php',
            type: 'POST', // use POST to match PHP
            dataType: 'json',
            data: { patient_id: patientId,appoint_id:appointid, org_id:orgId},
            success: function(response) {
               console.log(response);
                $('#underscheme').val(response.scheme_name);

            },
            error: function() {
                console.error("Failed to fetch bed type name.");
                callback(null); // On error
            }
        });

    }


    function fetchBedTypeName(bedId, callback) {
        $.ajax({
            url: 'ajax/patientinve/get_bed_type_name.php',
            type: 'POST', // use POST to match PHP
            dataType: 'json',
            data: { bed_id: bedId },
            success: function(response) {
                if (response) {
                    callback(response); // Pass result to callback
                } else {
                    callback(null); // If no name found
                }
            },
            error: function() {
                console.error("Failed to fetch bed type name.");
                callback(null); // On error
            }
        });
    }
    function fetchpatientallocatedroom() {
     document.getElementById("prbedinfo").style.display = "block";
     var schemename= $('#underscheme').val();
     if(schemename){
        document.getElementById("extrachargediv").style.display = "block";
     }
        
    var appointmentId = $('#application_id').val();
    var patientId = $('#patient_id').val();
    var orgId = $("#organizations").val();
       
    if (appointmentId && patientId && orgId) {
        //  alert(appointmentId);
        $.ajax({
            url: "ajax/patientinve/roomfeteching.php",
            method: "GET",
            dataType: "json",
            data: {
                action: '6',
                appointment_id: appointmentId,
                patient_id: patientId,
                org_id: orgId
            },
            success: function(data) {
                console.log(data);
                if (data) {
                    // $('#application_id').val(data.application_id);
                    // $('#start_date').val(data.allocation_start);
                    // $('#end_date').val(data.allocation_end);

                    // $('#floor_num').val(data.floor_number).trigger('change');
                    // setTimeout(() => {
                    //     $("#ward_name").val(data.ward_name).trigger('change');
                    // }, 100);
                    // setTimeout(() => {
                    //     $("#room_name").val(data.room_number).trigger('change');
                    // }, 200);
                    // setTimeout(() => {
                    //     $("#bed_type").val(data.bed_type).trigger('change');

                    //     // ✅ Fetch bed type name and then compose beddetails string
                        fetchBedTypeName(data.bed_id, function(bedTypeName) {
                            if (bedTypeName) {
                                const beddetails = "Floor-"+`${bedTypeName.floor_number}/${bedTypeName.ward_name}/Room-${bedTypeName.room_number}/${bedTypeName.bed_type_name}/Bed-${bedTypeName.bed_number}`;
                                $('#previousbed').val(beddetails);
                                 $('#previousbed_charge').val(`${bedTypeName.bed_price}`);
                            } else {
                                // $('#bed_type_name_display').text('N/A');
                               
                            }
                        });

                    };

                    // $('#amount').val(data.amount);
                    // $('#total_charge').val(data.final_charge);
                    // $('#extra_charge').val(data.extra_charge);
                },
            error: function(xhr, status, error) {
                console.error("Error fetching allocated room details:", error);
            }
        });
    }
}






    // { END load application ids based on patient id}

    //

    // Fetch floor numbers based on organization ID
    function fetchfloornumbers() {
        var orgId = $("#organizations").val();
        if (orgId) {
            $.ajax({
                url: "ajax/patientinve/roomfeteching.php",
                method: "GET",
                dataType: "json",
                data: {
                    org_id: orgId,
                    action: '1'
                },
                success: function(data) {
                    const floorSelect = $("#floor_num");
                    floorSelect.empty().append('<option value="">Select Floor Number</option>');

                    data.forEach(function(floor) {
                        floorSelect.append(`<option value="${floor.floor_id}">${floor.floor_name}</option>`);
                    });
                },
                error: function(xhr, status, error) {
                    console.error("Error fetching floor numbers:", error);
                }
            });
        } else {
            $("#floor_num").empty().append('<option value="">Select Floor Number</option>');
        }
    }

    // Fetch ward names based on organization ID and floor number
    function fetchwardname() {
        var orgId = $("#organizations").val();
        var floorNum = $("#floor_num").val();
        if (!floorNum) {
            Swal.fire('Error', 'Please select a floor number first.', 'error');
            $("#ward_name").empty().append('<option value="">Select Ward Name</option>');
            return;
        }
        if (orgId && floorNum) {
            $.ajax({
                url: "ajax/patientinve/roomfeteching.php",
                method: "GET",
                dataType: "json",
                data: {
                    org_id: orgId,
                    action: '2',
                    floor_id: floorNum
                },
                success: function(data) {
                    const wardSelect = $("#ward_name");
                    wardSelect.empty().append('<option value="">Select Ward Name</option>');

                    data.forEach(function(ward) {
                        wardSelect.append(`<option value="${ward.ward_id}">${ward.ward_name}</option>`);
                    });
                },
                error: function(xhr, status, error) {
                    console.error("Error fetching floor numbers:", error);
                }
            });
        } else {
            $("#ward_name").empty().append('<option value="">Select Ward Name</option>');
        }
    }

    function fetchroomtype() {
        var orgId = $("#organizations").val();
        var floorNum = $("#floor_num").val();
        var wardId = $("#ward_name").val();
        var schemename = $("#underscheme").val();
        if (!floorNum) {
            Swal.fire('Error', 'Please select a floor number first.', 'error');
            $("#room_type").empty().append('<option value="">Select Room Type</option>');
            return;
        }
        if (orgId && floorNum) {
            $.ajax({
                url: "ajax/patientinve/roomfeteching.php",
                method: "GET",
                dataType: "json",
                data: {
                    org_id: orgId,
                    action: '7',
                    floor_id: floorNum,
                    ward_id:wardId,
                    scheme_name:schemename
                },
                success: function(data) {
                    console.log(data);
                    const roomtypeSelect = $("#room_type");
                    roomtypeSelect.empty().append('<option value="">Select Room Type</option>');

                    data.forEach(function(roomtype) {
                        roomtypeSelect.append(`<option value="${roomtype.room_type_id}">${roomtype.room_type_name}</option>`);
                    });
                },
                error: function(xhr, status, error) {
                    console.error("Error fetching floor numbers:", error);
                }
            });
        } else {
            $("#ward_name").empty().append('<option value="">Select Ward Name</option>');
        }
    }

    // Fetch room numbers based on organization ID and ward name
    function fetchroomnumber() {
        var orgId = $("#organizations").val();
        var wardId = $("#ward_name").val();
        var floorNum = $("#floor_num").val();
        var roomtype = $("#room_type").val();

        if (!wardId) {
            Swal.fire('Error', 'Please select a ward name first.', 'error');
            $("#room_name").empty().append('<option value="">Select Room Number</option>');
            return;
        }

        if (wardId) {
            $.ajax({
                url: "ajax/patientinve/roomfeteching.php",
                method: "GET",
                dataType: "json",
                data: {
                    org_id: orgId,
                    action: '3',
                    ward_id: wardId,
                    floor_id: floorNum,
                    room_type_id:roomtype

                },
                success: function(data) {
                    const roomSelect = $("#room_name");
                    roomSelect.empty().append('<option value="">Select Room Number</option>');

                    data.forEach(function(room) {
                        roomSelect.append(`<option value="${room.room_no_id}">${room.room_no_name}</option>`);
                    });
                },
                error: function(xhr, status, error) {
                    console.error("Error fetching room numbers:", error);
                }
            });
        } else {
            $("#room_name").empty().append('<option value="">Select Room Number</option>');
        }

    }
    // Fetch bed types based on organization ID and room number
   function fetchbedtype() {
    var orgId = $("#organizations").val();
    var wardId = $("#ward_name").val();
    var floorNum = $("#floor_num").val();
    var roomtype = $("#room_type").val();
    var roomNumber = $("#room_name").val();

    if (!roomNumber) {
        Swal.fire('Error', 'Please select a room number first.', 'error');
        $("#bed_type").empty().append('<option value="">Select Bed Type</option>');
        return;
    }

    if (orgId && wardId && floorNum && roomtype && roomNumber) {
        $.ajax({
            url: "ajax/patientinve/roomfeteching.php",
            method: "GET",
            dataType: "json",
            data: {
                org_id: orgId,
                action: '4',
                ward_id: wardId,
                floor_id: floorNum,
                room_type_id: roomtype,
                room_id: roomNumber
            },
            success: function(data) {
                const bedTypeSelect = $("#bed_type");
                bedTypeSelect.empty().append('<option value="">Select Bed Type</option>');

                if (Array.isArray(data)) {
                    data.forEach(function(item) {
                        bedTypeSelect.append(`<option value="${item.bed_type_id}">${item.bed_type_name}</option>`);
                    });
                } else {
                    console.error("Unexpected response:", data);
                    Swal.fire('Error', 'Failed to fetch bed types.', 'error');
                }
            },
            error: function(xhr, status, error) {
                console.error("Error fetching bed types:", error);
            }
        });
    } else {
        $("#bed_type").empty().append('<option value="">Select Bed Type</option>');
    }
}


    // Fetch bed numbers based on organization ID and bed type
    function fetchbednumbers(bed_type) {
        var orgId = $("#organizations").val();
        var wardId = $("#ward_name").val();
        var floorNum = $("#floor_num").val();
        var roomtype = $("#room_type").val();
        var roomNumber = $("#room_name").val();
        var bed_type = $("#bed_type").val();

        if (!bed_type) {
            Swal.fire('Error', 'Please select a bed type first.', 'error');
            $("#bed_number").empty().append('<option value="">Select Bed Number</option>');
            return;
        }

        if (orgId && bed_type) {
            $.ajax({
                url: "ajax/patientinve/roomfeteching.php",
                method: "GET",
                dataType: "json",
                data: {
                    org_id: orgId,
                    action: '5',
                    ward_id: wardId,
                    floor_id: floorNum,
                    room_type_id: roomtype,
                    room_id: roomNumber,
                    bed_type_id: bed_type
                },
                success: function(data) {
                    console.log(data);
                    const bedNumberSelect = $("#bed_number");
                    bedNumberSelect.empty().append('<option value="">Select Bed Number</option>');

                    if (data.length > 0) {
                        data.forEach(function(item) {
                            bedNumberSelect.append(`<option value="${item.bed_number}" data-bedid="${item.bed_id}" data-price="${item.bed_price}">${item.bed_number}</option>`);
                        });
                    } else {
                        bedNumberSelect.append('<option value="">No beds available</option>');
                    }

                    $("#bed_price").val('0');
                },
                error: function(xhr, status, error) {
                    console.error("Error fetching bed numbers:", error);
                    Swal.fire('Error', 'Failed to fetch bed numbers.', 'error');
                }
            });
        } else {
            $("#bed_number").empty().append('<option value="">Select Bed Number</option>');
        }
    }


    //

    // Submit Function
    let roomAllocationForm = $('#roomAllocationForm');

    $('#submitBtn').on('click', function(e) {
        e.preventDefault();
        
        let orgId = $("#organizations").val();
        let patientId = $("#patient_id").val();
        let applicationId = $("#application_id").val();
        let startDate = $("#start_date").val();
        let endDate = $("#end_date").val();
        let floorNum = $("#floor_num").val();
        let wardName = $("#ward_name").val();
        let roomName = $("#room_name").val();
        let bedType = $("#bed_type").val();
        let bedNumber = $("#bed_number").val();

        if (!orgId || !patientId || !applicationId || !startDate || !floorNum || !wardName || !roomName || !bedType || !bedNumber) {
            Swal.fire('Error', 'Please fill in all required fields.', 'error');
            return;
        }

        let formData = new FormData(roomAllocationForm[0]);

        $.ajax({
            url: 'ajax/patientinve/insertpatient.php',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(data) {
                console.log(data);

                if (data == 1) {
                    Swal.fire({
                        title: '',
                        text: 'Room allocation record inserted successfully!',
                        icon: 'success',
                        confirmButtonText: 'OK'
                    }).then(function() {
                        roomAllocationForm[0].reset();
                        location.reload();
                    });
                } else if (data == 2) {
                    Swal.fire({
                        title: '',
                        text: 'Room allocation record updated successfully!',
                        icon: 'success',
                        confirmButtonText: 'OK'
                    }).then(function() {
                        roomAllocationForm[0].reset();
                        location.reload();
                    });
                } else if (data.startsWith('error')) {
                    Swal.fire('', data, 'error');
                } else {
                    Swal.fire('', 'Something went wrong!', 'error');
                }
            },
            error: function(xhr, status, error) {
                console.log(error);
                Swal.fire('Error', 'An error occurred during submission.', 'error');
            }
        });
    });

    // function updatebedstatus(bed_id,orgId) {
    //     alert();
    //         $.ajax({
    //             url: "ajax/patientinve/update_bed_status.php",
    //             method: "POST",
    //             dataType: "json",
    //             data: {
    //                 org_id: orgId,
    //                 bed_id: bed_id
    //             },
    //             success: function(data) {
    //                 console.log();
    //             },
    //             error: function(xhr, status, error) {
    //                 console.error("Error fetching floor numbers:", error);
    //             }
    //         });
    // }

    function updatebedstatus(bed_id, org_id, callback) {
        $.ajax({
            url: 'ajax/patientinve/update_bed_status.php',
            type: 'POST',
            data: { bed_id: bed_id, org_id: org_id },
            success: function(response) {
                console.log('Bed status updated:', response);
                if (typeof callback === "function") callback(); // Proceed after success
            },
            error: function(error) {
                console.error('Error updating bed status:', error);
                if (typeof callback === "function") callback(); // Still call to avoid block
            }
        });
    }



    // function calculateTotalBedCharge() {
    //     var startDate = $('#start_date').val();
    //     var endDate = $('#end_date').val();
    //     var bedPrice = parseFloat($('#bed_price').val());
    //     var previousbed_charge = null;

    //     // Check if the previous bed charge section is visible and valid
    //     if ($('#prbedinfo').is(':visible')) {
    //         var previousbed_charge_val = $('#previousbed_charge').val();
    //         if (previousbed_charge_val && !isNaN(parseFloat(previousbed_charge_val))) {
    //             previousbed_charge = parseFloat(previousbed_charge_val);
    //             console.log("Previous Bed Charge:", previousbed_charge);
    //         } else {
    //             console.log("Previous Bed Charge field is visible but has no valid value.");
    //         }
    //     } else {
    //         console.log("Previous Bed Charge section is hidden, skipping value.");
    //     }

    //     if (startDate && endDate && !isNaN(bedPrice) && bedPrice > 0) {
    //         var start = new Date(startDate);
    //         var end = new Date(endDate);

    //         start.setHours(0, 0, 0, 0);
    //         end.setHours(0, 0, 0, 0);

    //         if (end >= start) {
    //             var dayCount = Math.floor((end - start) / (1000 * 60 * 60 * 24)) + 1;
    //             var prevtotal=dayCount * previousbed_charge;
    //             var total = dayCount * bedPrice;

    //             $('#amount').val(prevtotal.toFixed(2));
    //             $('#total_charge').val(total.toFixed(2));

    //             // Calculate extra charge if applicable
    //             if (previousbed_charge !== null && previousbed_charge < bedPrice) {
    //                 var difference = bedPrice - previousbed_charge;
    //                 var extraCharge = difference * dayCount;
    //                 $('#extra_charge').val(extraCharge.toFixed(2));
    //                 console.log("Extra Charge:", extraCharge);
    //             } else {
    //                 $('#extra_charge').val('0');
    //             }

    //         } else {
    //             $('#amount').val(bedPrice);
    //             $('#total_charge').val(bedPrice);
    //             $('#extra_charge').val('0');
    //             console.log('Invalid date range');
    //         }
    //     } else {
    //         $('#amount').val(bedPrice);
    //         $('#total_charge').val(bedPrice);
    //         $('#extra_charge').val('0');
    //     }
    // }

    function calculateTotalBedCharge() {
        // var startDate = $('#start_date').val();
        // var endDate = $('#end_date').val();
        var bedPrice = parseFloat($('#bed_price').val());
        var previousbed_charge = null;
        var schemename= $('#underscheme').val();

        // Check if the previous bed charge section is visible and valid
        if ($('#prbedinfo').is(':visible')) {
            var previousbed_charge_val = $('#previousbed_charge').val();
            if (previousbed_charge_val && !isNaN(parseFloat(previousbed_charge_val))) {
                previousbed_charge = parseFloat(previousbed_charge_val);
                console.log("Previous Bed Charge:", previousbed_charge);
            } else {
                console.log("Previous Bed Charge field is visible but has no valid value.");
            }
        } else {
            console.log("Previous Bed Charge section is hidden, skipping value.");
        }

        if (schemename!='') {
            if (previousbed_charge !== null && previousbed_charge < bedPrice) {
                    var difference = bedPrice - previousbed_charge;
                    var extraCharge = difference;
                    $('#amount').val(previousbed_charge.toFixed(2));
                    $('#extra_charge').val(extraCharge.toFixed(2));
                    console.log("Extra Charge:", extraCharge);
                } else {
                    $('#amount').val(bedPrice.toFixed(2));
                    $('#extra_charge').val('0');
                }
        } else {
            $('#amount').val(bedPrice);
            $('#extra_charge').val('0');
        }
    }


    // function calculateFinalBedCharge (){
    //      var finalCharge = parseFloat($('#amount').val());
    //      var extraCharge = parseFloat($('#extra_charge').val());

    //      var totalCharge = finalCharge + extraCharge;

    //     $('#total_charge').val(totalCharge);

    // }


    // function showUpgradedModal() {
    //     // fetchRoomData();
    //     $('#upgradedModal').modal('show');
    // }

    // {data table feteching data table}
    function editRoomAllocation(
            room_allocation_id, patient_id, application_id, patient_name,
            floor_number, room_number, bed_number, room_type, bed_id, scheme_type,
            is_upgrade, extra_charge, final_room, previousroom, 
            allocation_start, allocation_end, ward_name, note
        ) {
            console.log(ward_name);
            let orgId = $("#organizations").val();

            updatebedstatus(bed_id, orgId, function () {
                // This code runs ONLY after updatebedstatus finishes

                $("#room_allocation_id").val(room_allocation_id);
                $("#patient_id").val(patient_id).trigger("change");
                $("#application_id").val(application_id);
                $("#patient_name").val(patient_name);
                $("#floor_num").val(floor_number).trigger("change");

                setTimeout(function () {
                    $("#ward_name").val(ward_name).trigger("change");
                }, 1000);

                setTimeout(function () {
                    $("#room_name").val(room_number).trigger("change");
                }, 2000);

                setTimeout(function () {
                    $("#bed_type").val(room_type).trigger("change");
                }, 3000);

                setTimeout(function () {
                    $("#bed_number").val(bed_number).trigger("change");
                }, 4000);

                $("#bed_id").val(bed_id);
                $("#extra_charge").val(extra_charge);
                $("#final_room").val(final_room);
                $("#start_date").val(allocation_start);
                $("#end_date").val(allocation_end);
                $("#note").val(note);
                $("#previousroom").val(previousroom);
            });
        }



    function GetRoomAllocation() {
        $.ajax({
            url: 'ajax/patientinve/getpatientinv.php',
            type: 'GET',
            success: function(data) {
                console.log(data);
                var org_id = '<?= $SessionOrgId ?>';
                if (data) {
                    $("#showMenusData").html(data);
                        $('[id^=bed-detail-]').each(function() {
                        const bedId = $(this).data('bed-id');
                        const targetCell = $(this);
                        getroomdetails(bedId, targetCell);
                    });
                    document.getElementById("roomAllocationForm").reset();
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
    function deleteRoomAllocation(room_allocation_id, patient_id, org_id) {
        if (!room_allocation_id) {
            Swal.fire('Error', 'Invalid Room ID.', 'error');
            return;
        }

        Swal.fire({
            title: 'Are you sure?',
            text: `Do you want to delete room allocation: "${room_allocation_id}"?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: 'ajax/patientinve/patientdelete.php',
                    type: 'POST',
                    data: {
                        room_allocation_id: room_allocation_id,
                        org_id: org_id
                    },
                    success: function(response) {
                        response = response.trim();
                        console.log("Server Response:", response); // Debug

                        if (response === '1') {
                            Swal.fire('Deleted!', 'Room allocation has been deleted.', 'success')
                                .then(() => location.reload()); // Reload full page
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
    

    // // Calculate final charge in modal (bed price + extra charge)
    // function calculateModalFinalCharge() {
    //     const charge = parseFloat($("#modal_charge").val()) || 0;
    //     const extra = parseFloat($("#modal_extra_charge").val()) || 0;
    //     const total = charge + extra;
    //     $("#modal_final_charge").val(total.toFixed(2));
    // }

    // $(document).ready(function() {

    //     // Update modal charge and final charge when modal bed number changes
    //     $('#modal_bed_number').on('change', function() {
    //         const selectedBedNumber = $(this).val();
    //         const bed = roomDataCache.find(b => b.bed_number === selectedBedNumber);
    //         if (bed && bed.price !== undefined && bed.price !== null) {
    //             $('#modal_charge').val(bed.price);
    //         } else {
    //             $('#modal_charge').val('');
    //         }
    //         calculateModalFinalCharge();
    //     });

    //     // Update modal final charge when extra charge changes
    //     $('#modal_extra_charge').on('input', function() {
    //         calculateModalFinalCharge();
    //     });
    // });
</script>