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

                                        if($SessionUserId == "1" && $SessionRoleId=="1"){
                                        ?>
                                    <div class="form-group col-lg-3 col-sm-12">
                                        <label for="Organization" class="Organization"> Organization <span
                                                class="text-danger">*</span></label>
                                        <select class="form-control form-select" name="organizations" id="organizations">
                                            <option value="">Select Organization</option>
                                            <?php
                                                $GetOrganization=mysqli_query($conn, "SELECT org_id, organization_name FROM organization WHERE status='1' ORDER BY org_id ASC") or die(mysqli_error($conn));
                                                while($ResOrganization=mysqli_fetch_object($GetOrganization)){
                                                ?>
                                            <option value="<?= $ResOrganization->org_id?>">
                                                <?= $ResOrganization->organization_name?></option>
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
                                        <label for="application_id">Application ID <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <input type="text" class="form-control" name="application_id" id="application_id" placeholder="Enter Application ID">
                                            <button type="button" class="btn btn-outline-secondary" onclick="enableAppIdEdit()" id="editAppIdBtn" ><i class="fa fa-edit"></i>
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
                                        <label for="datetime">End Date <span class="text-danger">*</span> </label>
                                        <input type="datetime-local" class="form-control" name="end_date" id="end_date" />
                                    </div>
                                    <div class="form-group col-lg-4 col-sm-12">
                                        <label for="">Allocated Room <span class="text-danger">*</span>
                                        </label>
                                        <input type="text" class="form-control" name="previousroom" id="previousroom">
                                    
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-2 col-sm-12"> 
                                        <div class="btn btn-primary" onclick="showUpgradedModal()">Upgraded</div>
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
                                        <label for="room_name">Room Number <span class="text-danger">*</span></label>
                                        <select class="form-control form-select" name="room_name" id="room_name">
                                            <option value="">Select Room Number</option>
                                        </select>
                                    </div>
                                    <div class="form-group col-lg-2 col-sm-12">
                                        <label for="bed_type">Bed Type <span class="text-danger">*</span></label>
                                        <select class="form-control form-select" name="bed_type" id="bed_type">
                                            <option value="">Select Bed Type</option>
                                        </select>
                                    </div>
                                
                                    <div class="form-group col-lg-2 col-sm-12">
                                        
                                        <label for="bed_number">Bed Number <span class="text-danger">*</span></label>
                                        <select class="form-control form-select" name="bed_number" id="bed_number">
                                            <option value="">Select Bed Number</option>
                                        </select>
                                    </div>             
                                    <div class="form-group col-lg-2 col-sm-12">
                                        
                                        <label for="bed_price">Charge <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control " name="bed_price" id="bed_price" readonly>
                                            
                                    </div>
                                </div>
                            

                                <div class="row">
                                    
                                    <div class="form-group col-lg-3 col-sm-12">
                                        <label for="">Amount </label>
                                        <input type="text" class="form-control" name="final_charge" id="final_charge">
                                    </div>
                                    <div class="form-group col-lg-3 col-sm-12">
                                        <label for="">Extra Charge Amount </label>
                                        <input type="text" class="form-control" name="extra_charge" id="extra_charge">
                                    </div>
                                        <div class="form-group col-lg-3 col-sm-12">
                                        <label for="">final Charge Amount </label>
                                        <input type="text" class="form-control" name="total_charge" id="total_charge">
                                    </div>
                                    <div class="form-group col-lg-3 col-sm-12">
                                        <label for="">Note</label>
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
    </section>
</div>

 <div class="modal fade" id="upgradedModal" tabindex="-1" role="dialog" aria-labelledby="upgradedModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title" id="upgradedModalLabel">Upgraded Information</h5>
      </div>

      <div class="modal-body">
        <div class="row">
          <div class="form-group col-lg-3 col-sm-12">
            <label for="modal_ward_name">Ward Name <span class="text-danger">*</span></label>
            <select class="form-control form-select" id="modal_ward_name"></select>
          </div>
          <div class="form-group col-lg-3 col-sm-12">
            <label for="modal_room_name">Room Number <span class="text-danger">*</span></label>
            <select class="form-control form-select" id="modal_room_name"></select>
          </div>
          <div class="form-group col-lg-3 col-sm-12">
            <label for="modal_bed_type">Bed Type <span class="text-danger">*</span></label>
            <select class="form-control form-select" id="modal_bed_type"></select>
          </div>
          <div class="form-group col-lg-3 col-sm-12">
            <label for="modal_bed_number">Bed Number <span class="text-danger">*</span></label>
            <select class="form-control form-select" id="modal_bed_number"></select>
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
</div>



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
       <!-- No form needed if using AJAX. If you want to use a form fallback, keep this: -->
                    <form id="deleteFormId" method="POST" action="ajax/patientinve/patientdelete.php">
                        <input type="hidden" name="room_allocation_id" id="deleteID" value="">
                    </form>

</div>

<?php require_once("ajax/footer.php") ?>
<script>

$(document).ready(function() {
    $('#patient_id').select2({
        placeholder: "Select Patient ID",
        allowClear: true
    });

    fetchRoomData();
    fetchfloornumbers();
    GetRoomAllocation();

    $('#organizations').on('change', function () {
        fetchRoomData();
        fetchfloornumbers();
    });

    $('#floor_num').on('change', function () {
        fetchwardname();
    });

    $('#ward_name').on('change', function () {
        fetchroomnumber();
    });

    $('#room_name').on('change', function () {
        fetchbedtype();
    });



    $('#roomAllocationForm').on('submit', function(e) {
        e.preventDefault();
        
        $.ajax({
            url: 'ajax/patientinve/insertpatient.php',
            method: 'POST',
            data: $(this).serialize(),
            success: function(data) {
                console.log(data); // For debugging

                if (data == 1) {
                    Swal.fire({
                        title: '',
                        text: 'Room allocation record inserted successfully!',
                        icon: 'success',
                        confirmButtonText: 'OK'
                    }).then(function() {
                        $('#roomAllocationForm')[0].reset();
                        location.reload();
                    });
                } else if (data == 2) {
                    Swal.fire({
                        title: '',
                        text: 'Room allocation record updated successfully!',
                        icon: 'success',
                        confirmButtonText: 'OK'
                    }).then(function() {
                        $('#roomAllocationForm')[0].reset();
                        location.reload();
                    });
                } else if (data.startsWith('error')) {
                    Swal.fire('', data, 'error');
                } else {
                    Swal.fire('', 'Something went wrong!', 'error');
                }
            },
            error: function(xhr, status, error) {
                console.log(xhr.responseText);
                Swal.fire('Error', 'An error occurred during submission.', 'error');
            }
        });
    });
});

// { load application ids based on patient id}

function loadApplicationIds() {
    const patientId = $('#patient_id').val();

    if (patientId !== "") {
        $.ajax({
            url: 'ajax/inpvitalsinfo/get_application_ids.php',
            type: 'GET',
            data: { patient_id: patientId },
            dataType: 'json',
            success: function(data) {
                console.log("Application IDs:", data); // Debugging output
                $('#application_id').val(data.appointment_id);
                $('#application_id').prop('readonly', true);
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

// { load application ids based on patient id}

// Fetch floor numbers based on organization ID
function fetchfloornumbers () {
    var orgId = $("#organizations").val();
    if(orgId){
        $.ajax({
            url: "ajax/patientinve/roomfeteching.php",
            method: "GET",
            dataType: "json",
            data: { org_id: orgId , action : '1' },
            success: function (data) {
                const floorSelect = $("#floor_num");
                floorSelect.empty().append('<option value="">Select Floor Number</option>');
                
                data.forEach(function (floor) {
                    floorSelect.append(`<option value="${floor}">${floor}</option>`);
                });
            },
            error: function (xhr, status, error) {
                console.error("Error fetching floor numbers:", error);
            }
        });
    } else {
        $("#floor_num").empty().append('<option value="">Select Floor Number</option>');
    }
}

// Fetch ward names based on organization ID and floor number
function fetchwardname(){
    var orgId = $("#organizations").val();
    var floorNum = $("#floor_num").val();
    if (!floorNum) {
        Swal.fire('Error', 'Please select a floor number first.', 'error');
        $("#ward_name").empty().append('<option value="">Select Ward Name</option>');
        return; 
    }
    if(orgId && floorNum){
        $.ajax({
            url: "ajax/patientinve/roomfeteching.php",
            method: "GET",
            dataType: "json",
            data: { org_id: orgId , action : '2' , floor_number : floorNum },
            success: function (data) {
                console.log("Ward Data fetched:", data); // Debugging output
                const wardSelect = $("#ward_name");
                wardSelect.empty().append('<option value="">Select Ward Name</option>');
                
                data.forEach(function (ward) {
                    wardSelect.append(`<option value="${ward.ward_id}">${ward.ward_name}</option>`);
                });
            },
            error: function (xhr, status, error) {
                console.error("Error fetching floor numbers:", error);
            }
        });
    } else {
        $("#ward_name").empty().append('<option value="">Select Ward Name</option>');
    }
}

// Fetch room numbers based on organization ID and ward name
function fetchroomnumber (){
    var orgId = $("#organizations").val();
    var wardId = $("#ward_name").val();
    var floorNum = $("#floor_num").val();

    if (!wardId) {
        Swal.fire('Error', 'Please select a ward name first.', 'error');
        $("#room_name").empty().append('<option value="">Select Room Number</option>');
        return; 
    }

    if(wardId){
        $.ajax({
            url: "ajax/patientinve/roomfeteching.php",
            method: "GET",
            dataType: "json",
            data: { org_id: orgId, action : '3', ward_id : wardId, floor_number : floorNum },
            success: function (data) {
                const roomSelect = $("#room_name");
                roomSelect.empty().append('<option value="">Select Room Number</option>');
                
                data.forEach(function (room) {
                    roomSelect.append(`<option value="${room}">${room}</option>`);
                });
            },
            error: function (xhr, status, error) {
                console.error("Error fetching room numbers:", error);
            }
        });
    } else {
        $("#room_name").empty().append('<option value="">Select Room Number</option>');
    }

}
// Fetch bed types based on organization ID and room number
function fetchbedtype (){
    var orgId = $("#organizations").val();
    var wardId = $("#ward_name").val();
    var floorNum = $("#floor_num").val();
    var roomNumber = $("#room_name").val();


    if (!roomNumber) {
        Swal.fire('Error', 'Please select a room number first.', 'error');
        $("#bed_type").empty().append('<option value="">Select Bed Type</option>');
        return; 
    }

    if(orgId && roomNumber){
        $.ajax({
            url: "ajax/patientinve/roomfeteching.php",
            method: "GET",
            dataType: "json",
            data: { org_id: orgId, action : '4', ward_id : wardId, floor_number : floorNum, room_number : roomNumber },
            success: function (data) {
                
            },
            error: function (xhr, status, error) {
                console.error("Error fetching bed types:", error);
            }
        });
    } else {
        $("#bed_type").empty().append('<option value="">Select Bed Type</option>');
    }

}




















function showUpgradedModal() {
    fetchRoomData();
    $('#upgradedModal').modal('show');
}

// {data table feteching data table}
function editRoomAllocation (
    
    room_allocation_id,patient_id, application_id,patient_name, room_number,bed_number,room_type,bed_id,scheme_type,
    is_upgrade,extra_charge,final_room,previousroom,allocation_start,allocation_end,ward_name,note,
    
){
    $("#room_allocation_id").val(room_allocation_id);
    $("#patient_id").val(patient_id);
    $("#application_id").val(application_id);
    $("#patient_name").val(patient_name);
    $("#room_name").val(room_number).trigger("change");
    $("#bed_number").val(bed_number);
    $("#room_type").val(room_type).trigger("change");
    $("#bed_id").val(bed_id);
    $("#extra_charge").val(extra_charge);
    $("#final_room").val(final_room);
    $("#start_date").val(allocation_start);   // Correct ID
    $("#end_date").val(allocation_end);       // Correct ID
    $("#note").val(note);
    $("#previousroom").val(previousroom);

}



function GetRoomAllocation() {
    $.ajax({
        url: 'ajax/patientinve/getpatientinv.php',
        type: 'GET',
        success: function(data) {
            console.log(data);
            var org_id = '<?=$SessionOrgId ?>';
            if(data) {
                $("#showMenusData").html(data);
                document.getElementById("roomAllocationForm").reset();
                var buttons_array= [0, 1, 2, 3, 4, 5, 6,7, 8, 9];
                if(org_id == "0"){
                        buttons_array = [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10];
                    }
                
                $("#tableExport1").dataTable({
                    retrieve: true,
                    dom: 'lBrftip',
                    buttons: [
                    {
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
        error: function(err)  {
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
                data: { room_allocation_id: room_allocation_id , org_id : org_id},
                success: function(response) {
                    response = response.trim();
                    console.log("Server Response:", response);  // Debug

                    if (response === '1') {
                        Swal.fire('Deleted!', 'Room allocation has been deleted.', 'success')
                        .then(() => location.reload());  // Reload full page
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

// { feteching name and application id}
// function fetchPatientdId() {
//     var orgId = $("#organizations").val();

//     $.ajax({
//         url: "ajax/patientinve/bedfeteching.php",
//         method: "GET",
//         dataType: "json",
//         data: { org_id: orgId },
//         success: function (data) {
//             console.log(data);

//             const patientIdSelect = $("#patient_id");
//             const applicationIdInput = $("#application_id");

//             patientIdSelect.empty().append('<option value="">Select Patient ID</option>');
//             applicationIdInput.val('');

//             data.forEach(function (item) {
//                 patientIdSelect.append(
//                     `<option value="${item.patient_id}" data-appid="${item.appointment_id}">
//                         ${item.patient_id}
//                     </option>`
//                 );
//             });

//             patientIdSelect.off('change').on('change', function () {
//                 const selectedOption = $(this).find("option:selected");
//                 const appId = selectedOption.data("appid") || '';
//                 applicationIdInput.val(appId);
//             });
//         },
//         error: function (xhr, status, error) {
//             console.error("Error fetching patient data: ", error);
//         }
//     });
// }

// {  feteching data room and bed}
let roomDataCache = [];  // Global cache for room data

// Fetch room data based on organization ID and populate dropdowns (main + modal)
function fetchRoomData() {
    var orgId = $("#organizations").val();
    $.ajax({
        url: "ajax/patientinve/roomfeteching.php",
        method: "GET",
        dataType: "json",
        data: { org_id: orgId },
        success: function (data) {
            console.log("Room Data fetched:", data);
            roomDataCache = data;

            // Main form selects
            const wardSelect = $("#ward_name");
            const roomSelect = $("#room_name");
            const bedTypeSelect = $("#bed_type");
            const bedNumberSelect = $("#bed_number");
            const bedPriceInput = $("#bed_price");

            // Modal selects
            const modalWardSelect = $("#modal_ward_name");
            const modalRoomSelect = $("#modal_room_name");
            const modalBedTypeSelect = $("#modal_bed_type");
            const modalBedNumberSelect = $("#modal_bed_number");
            const modalChargeInput = $("#modal_charge");
            const modalExtraChargeInput = $("#modal_extra_charge");
            const modalFinalChargeInput = $("#modal_final_charge");

            // Clear dropdowns & add default option
            [wardSelect, roomSelect, bedTypeSelect, bedNumberSelect,
             modalWardSelect, modalRoomSelect, modalBedTypeSelect, modalBedNumberSelect].forEach($el => {
                $el.empty().append('<option value="">Select</option>');
            });

            // Sets for unique values
            const wards = new Set();
            const rooms = new Set();
            const bedTypes = new Set();
            const bedNumbers = new Set();

            data.forEach(item => {
                if (item.ward_name) wards.add(item.ward_name);
                if (item.room_name) rooms.add(item.room_name);
                if (item.bed_type) bedTypes.add(item.bed_type);
                if (item.bed_number) bedNumbers.add(item.bed_number);
            });

            // Populate dropdowns (main + modal)
            wards.forEach(w => {
                wardSelect.append(`<option value="${w}">${w}</option>`);
                modalWardSelect.append(`<option value="${w}">${w}</option>`);
            });
            rooms.forEach(r => {
                roomSelect.append(`<option value="${r}">${r}</option>`);
                modalRoomSelect.append(`<option value="${r}">${r}</option>`);
            });
            bedTypes.forEach(bt => {
                bedTypeSelect.append(`<option value="${bt}">${bt}</option>`);
                modalBedTypeSelect.append(`<option value="${bt}">${bt}</option>`);
            });
            bedNumbers.forEach(bn => {
                bedNumberSelect.append(`<option value="${bn}">${bn}</option>`);
                modalBedNumberSelect.append(`<option value="${bn}">${bn}</option>`);
            });

            // Clear price/charge inputs
            bedPriceInput.val('');
            $('#final_charge').val('');
            modalChargeInput.val('');
            modalExtraChargeInput.val('');
            modalFinalChargeInput.val('');
        },
        error: function (xhr, status, error) {
            console.error("Error fetching room data:", error);
        }
    });
}

// Calculate total bed charge for main form
function calculateTotalBedCharge() {
    var startDate = $('#start_date').val();
    var endDate = $('#end_date').val();
    var bedPrice = parseFloat($('#bed_price').val());

    if (startDate && endDate && !isNaN(bedPrice) && bedPrice > 0) {
        var start = new Date(startDate);
        var end = new Date(endDate);

        start.setHours(0, 0, 0, 0);
        end.setHours(0, 0, 0, 0);

        if (end >= start) {
            var dayCount = Math.floor((end - start) / (1000 * 60 * 60 * 24)) + 1;
            var total = dayCount * bedPrice;
            $('#final_charge').val(total.toFixed(2));
        } else {
            $('#final_charge').val('Invalid date range');
        }
    } else {
        $('#final_charge').val('');
    }
}

// Calculate final charge in modal (bed price + extra charge)
function calculateModalFinalCharge() {
    const charge = parseFloat($("#modal_charge").val()) || 0;
    const extra = parseFloat($("#modal_extra_charge").val()) || 0;
    const total = charge + extra;
    $("#modal_final_charge").val(total.toFixed(2));
}

$(document).ready(function () {
    // Initial fetch of room data on page load and org change
    

    // Update bed price and recalc total charge when main form bed number changes
    $('#bed_number').on('change', function () {
        const selectedBedNumber = $(this).val();
        const bed = roomDataCache.find(b => b.bed_number === selectedBedNumber);
        if (bed && bed.price !== undefined && bed.price !== null) {
            $('#bed_price').val(bed.price);
        } else {
            $('#bed_price').val('');
        }
        calculateTotalBedCharge();
    });

    // Calculate total charge when dates or bed price change in main form
    $('#start_date, #end_date, #bed_price').on('change keyup', function () {
        calculateTotalBedCharge();
    });

    // Update modal charge and final charge when modal bed number changes
    $('#modal_bed_number').on('change', function () {
        const selectedBedNumber = $(this).val();
        const bed = roomDataCache.find(b => b.bed_number === selectedBedNumber);
        if (bed && bed.price !== undefined && bed.price !== null) {
            $('#modal_charge').val(bed.price);
        } else {
            $('#modal_charge').val('');
        }
        calculateModalFinalCharge();
    });

    // Update modal final charge when extra charge changes
    $('#modal_extra_charge').on('input', function () {
        calculateModalFinalCharge();
    });
});










</script>