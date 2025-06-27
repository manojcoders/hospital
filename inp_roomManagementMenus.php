<?php
require_once("ajax/header.php");


?>
<style>
    .btn-group,
    .btn-group-vertical {
        position: relative;
        display: -webkit-inline-box;
        display: -ms-inline-flexbox;
        display: inline-flex;
        vertical-align: middle;
        margin-top: 20px;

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
        right: 0;
        top: 15px;
        width: auto;
    }

    .add_row {
        cursor: pointer;
        /* border-radius: 10px 10px 10px 10px; */
    }

    .nav-tabs {
        border: 0px solid;
    }

    .disabled-button {
        background-color: red;
        color: red;
        cursor: not-allowed;
    }

    .tabs {
        margin-left: 25px;
    }
</style>



<div class="main-content">
    <section class="section">
        <ul class="breadcrumb breadcrumb-style ">
            <li class="breadcrumb-item">
                <h4 class="page-title m-b-0">Room Management Menus</h4>
            </li>
            <li class="breadcrumb-item">
                <a href="dashboard.php">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-home">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                        <polyline points="9 22 9 12 15 12 15 22"></polyline>
                    </svg>
                </a>
            <li class="breadcrumb-item active">Room Menu</li>
            <li class="breadcrumb-item active">Add/Modify Room Management</li>
        </ul>

        <ul class="breadcrumb breadcrumb-style">
            <li class="breadcrumb-item" style="z-index: 1; position: absolute; left: 91%; top: 0;">
                <div class="form-group">

                </div>
            </li>
        </ul>

        <div class="col-12 col-md-12 col-lg-12">

            <div class="tabs">
                <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="pills-floor-tab" data-bs-toggle="pill" data-bs-target="#pills-floor" type="button" role="tab">Add Floor Number</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <input class="nav-link" id="pills-ward-tab" data-bs-toggle="pill" data-bs-target="#pills-ward" name="add_ward_name" type="button" role="tab" aria-controls="pills-ward" aria-selected="true" value="Add Ward Name">
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="pills-roomnumber-tab" data-bs-toggle="pill" data-bs-target="#pills-roomnumber" type="button" role="tab">Add Room Number</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <input class="nav-link" id="pills-room-tab" data-bs-toggle="pill" data-bs-target="#pills-room" name="add_room_type" type="button" role="tab" aria-controls="pills-room" aria-selected="false" value="Add Room Type">
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="pills-bednumber-tab" data-bs-toggle="pill" data-bs-target="#pills-bednumber" type="button" role="tab">Add Bed Number</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <input class="nav-link" id="pills-bed-tab" data-bs-toggle="pill" data-bs-target="#pills-bed" name="add_bed_type" type="button" role="tab" aria-controls="pills-bed" aria-selected="false" value="Add Bed Type">
                    </li>
                </ul>
            </div>
            <div class="tab-content" id="pills-tabContent">
                <!-- Floor Number Tab -->
                <div class="tab-pane fade show active" id="pills-floor" role="tabpanel" aria-labelledby="pills-floor-tab" tabindex="0">
                    <div class="card">
                        <div class="card-header">
                            <h4>Add Floor Number</h4>
                        </div>

                        <div class="tab-pane active" id="add_floor_number">
                            <form method="POST" id="FloorNumberForm" action="" enctype="multipart/form-data">
                                <input type="hidden" id="floor_id" name="floor_id">
                                <div class="card-body">
                                    <div class="row">
                                        <?php
                                        if ($SessionUserId == "1" && $SessionRoleId == "1") {
                                        ?>
                                            <div class="form-group col-lg-6 col-sm-12">
                                                <label for="organizations">Organization <span class="text-danger">*</span></label>
                                                <select class="form-control form-select" name="organizations_floor" id="organizations_floor">
                                                    <option value="">Select Organization</option>
                                                    <?php
                                                    $GetOrganization = mysqli_query($conn, "SELECT org_id, organization_name FROM organization WHERE status='1' ORDER BY org_id ASC") or die(mysqli_error($conn));
                                                    while ($ResOrganization = mysqli_fetch_object($GetOrganization)) {
                                                    ?>
                                                        <option value="<?= $ResOrganization->org_id ?>"><?= $ResOrganization->organization_name ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        <?php
                                        } else {
                                        ?>
                                            <input type="hidden" name="organizations_floor" id="organizations_floor" value="<?= $SessionOrgId ?>">
                                        <?php
                                        }
                                        ?>

                                        <div class="form-group col-lg-6 col-sm-12">
                                            <label for="floor_number">Floor Number <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="floor_number" id="floor_number" placeholder="Enter Floor Number" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="card-footer text-center">
                                    <button type="submit" class="btn btn-primary" name="saveFloorData" id="saveFloorData">Submit</button>
                                    <button type="button" id="redSaveFloorData" class="btn btn-danger" style="display: none;">Submit</button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <h4>Floor Number List</h4>
                        </div>

                        <div class="card-body" id="showFloorNumberData">
                            <div class="col-12 col-md-12 table-responsive">
                                <!-- Floor list will be populated here via AJAX -->
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Ward Name Tab -->
                <div class="tab-pane fade" id="pills-ward" role="tabpanel" aria-labelledby="pills-ward-tab" tabindex="0">
                    <div class="card">
                        <div class="card-header">
                            <h4>Add Ward Name</h4>
                        </div>

                        <div class="tab-pane active" id="add_ward_name">
                            <form method="POST" id="WardNameForm" action="" enctype="multipart/form-data">
                                <input type="hidden" id="ward_id" name="ward_id">
                                <div class="card-body">
                                    <div class="row">
                                        <?php
                                        if ($SessionUserId == "1" && $SessionRoleId == "1") {
                                        ?>
                                            <div class="form-group col-lg-6 col-sm-12">
                                                <label for="organizations">Organization <span class="text-danger">*</span></label>
                                                <select class="form-control form-select" name="organizations_ward" id="organizations_ward">
                                                    <option value="">Select Organization</option>
                                                    <?php
                                                    $GetOrganization = mysqli_query($conn, "SELECT org_id, organization_name FROM organization WHERE status='1' ORDER BY org_id ASC") or die(mysqli_error($conn));
                                                    while ($ResOrganization = mysqli_fetch_object($GetOrganization)) {
                                                    ?>
                                                        <option value="<?= $ResOrganization->org_id ?>"><?= $ResOrganization->organization_name ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        <?php
                                        } else {
                                        ?>
                                            <input type="hidden" name="organizations" id="organizations_ward" value="<?= $SessionOrgId ?>">
                                        <?php
                                        }
                                        ?>

                                        <div class="form-group col-lg-6 col-sm-12">
                                            <label for="ward_name">Ward Name <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="ward_name" id="ward_name" placeholder="Enter Ward Name" required>
                                        </div>
                                        <div class="form-group col-lg-6 col-sm-12">
                                            <label for="ward_type">Ward Type <span class="text-danger">*</span></label>
                                            <select class="form-control" name="ward_type" id="ward_type" required>
                                                <option value=""> Select Ward Type </option>
                                                <option value="Emergency">Emergency</option>
                                                <option value="Non Emergency">Non Emergency</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="card-footer text-center">
                                    <button type="submit" class="btn btn-primary" name="saveData" id="saveData">Submit</button>
                                    <button type="button" id="redSaveData" class="btn btn-danger" style="display: none;">Submit</button>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-header">
                            <h4>Ward Name List</h4>
                        </div>

                        <div class="card-body" id="showWardNameData">
                            <div class="col-12 col-md-12 table-responsive">
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Add Room Number -->
                <div class="tab-pane fade" id="pills-roomnumber" role="tabpanel" aria-labelledby="pills-roomnumber-tab" tabindex="0">
                    <div class="card">
                        <div class="card-header">
                            <h4>Add Room Number</h4>
                        </div>

                        <div class="tab-pane active" id="add_room_number">
                            <form method="POST" id="RoomNumberForm" action="" enctype="multipart/form-data">
                                <input type="hidden" id="room_no_id" name="room_no_id">
                                <div class="card-body">
                                    <div class="row">
                                        <?php
                                        if ($SessionUserId == "1" && $SessionRoleId == "1") {
                                        ?>
                                            <div class="form-group col-lg-6 col-sm-12">
                                                <label for="organizations">Organization <span class="text-danger">*</span></label>
                                                <select class="form-control form-select" name="organizations_room_no" id="organizations_room_no">
                                                    <option value="">Select Organization</option>
                                                    <?php
                                                    $GetOrganization = mysqli_query($conn, "SELECT org_id, organization_name FROM organization WHERE status='1' ORDER BY org_id ASC") or die(mysqli_error($conn));
                                                    while ($ResOrganization = mysqli_fetch_object($GetOrganization)) {
                                                    ?>
                                                        <option value="<?= $ResOrganization->org_id ?>"><?= $ResOrganization->organization_name ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        <?php
                                        } else {
                                        ?>
                                            <input type="hidden" name="organizations_room_no" id="organizations_room_no" value="<?= $SessionOrgId ?>">
                                        <?php
                                        }
                                        ?>

                                        <div class="form-group col-lg-6 col-sm-12">
                                            <label for="room_number">Room Number <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="room_number" id="room_number" placeholder="Enter Room Number" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="card-footer text-center">
                                    <button type="submit" class="btn btn-primary" name="saveRoomData" id="saveRoomData">Submit</button>
                                    <button type="button" id="redSaveRoomData" class="btn btn-danger" style="display: none;">Submit</button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <h4>Room Number List</h4>
                        </div>

                        <div class="card-body" id="showRoomNumberData">
                            <div class="col-12 col-md-12 table-responsive">
                                <!-- Room list will be shown here dynamically -->
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Add Room Type -->
                <div class="tab-pane fade" id="pills-room" role="tabpanel" aria-labelledby="pills-room-tab" tabindex="0">
                    <div class="card">
                        <div class="card-header">
                            <h4>Add Room Type</h4>
                        </div>

                        <div class="tab-pane active" id="add_room_type">
                            <form method="POST" id="RoomTypeForm" action="" enctype="multipart/form-data">
                                <input type="hidden" id="room_type_id" name="room_type_id">
                                <div class="card-body">
                                    <div class="row">
                                        <?php if ($SessionUserId == "1" && $SessionRoleId == "1") { ?>
                                            <div class="form-group col-lg-6 col-sm-12">
                                                <label for="organizations_room">Organization <span class="text-danger">*</span></label>
                                                <select class="form-control form-select" name="organizations_room" id="organizations_room">
                                                    <option value="">Select Organization</option>
                                                    <?php
                                                    $GetOrganization = mysqli_query($conn, "SELECT org_id, organization_name FROM organization WHERE status='1' ORDER BY org_id ASC") or die(mysqli_error($conn));
                                                    while ($ResOrganization = mysqli_fetch_object($GetOrganization)) {
                                                    ?>
                                                        <option value="<?= $ResOrganization->org_id ?>"><?= $ResOrganization->organization_name ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        <?php } else { ?>
                                            <input type="hidden" name="organizations" id="organizations_room" value="<?= $SessionOrgId ?>">
                                        <?php } ?>

                                        <div class="form-group col-lg-6 col-sm-12">
                                            <label for="room_type">Room Type <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="room_type" id="room_type" placeholder="Enter Room Type" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="card-footer text-center">
                                    <button type="submit" class="btn btn-primary" name="saveRoomType" id="saveRoomType">Submit</button>
                                    <button type="button" id="redSaveRoomType" class="btn btn-danger" style="display: none;">Submit</button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="card mt-3">
                        <div class="card-header">
                            <h4>Room Type List</h4>
                        </div>

                        <div class="card-body" id="showRoomTypeData">
                            <div class="col-12 col-md-12 table-responsive">
                                <!-- Room Type table will be shown here via AJAX -->
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Bed Number Tab -->
                <div class="tab-pane fade" id="pills-bednumber" role="tabpanel" aria-labelledby="pills-bednumber-tab" tabindex="0">
                    <div class="card">
                        <div class="card-header">
                            <h4>Add Bed Number</h4>
                        </div>

                        <div class="tab-pane active" id="add_bed_number">
                            <form method="POST" id="BedNumberForm" action="" enctype="multipart/form-data">
                                <input type="hidden" id="bed_id" name="bed_id">
                                <div class="card-body">
                                    <div class="row">
                                        <?php
                                        if ($SessionUserId == "1" && $SessionRoleId == "1") {
                                        ?>
                                            <div class="form-group col-lg-6 col-sm-12">
                                                <label for="organizations">Organization <span class="text-danger">*</span></label>
                                                <select class="form-control form-select" name="organizations_bed_no" id="organizations_bed_no">
                                                    <option value="">Select Organization</option>
                                                    <?php
                                                    $GetOrganization = mysqli_query($conn, "SELECT org_id, organization_name FROM organization WHERE status='1' ORDER BY org_id ASC") or die(mysqli_error($conn));
                                                    while ($ResOrganization = mysqli_fetch_object($GetOrganization)) {
                                                    ?>
                                                        <option value="<?= $ResOrganization->org_id ?>"><?= $ResOrganization->organization_name ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        <?php
                                        } else {
                                        ?>
                                            <input type="hidden" name="organizations_bed_no" id="organizations_bed_no" value="<?= $SessionOrgId ?>">
                                        <?php
                                        }
                                        ?>

                                        <div class="form-group col-lg-6 col-sm-12">
                                            <label for="bed_number">Bed Number <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="bed_number" id="bed_number" placeholder="Enter Bed Number" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="card-footer text-center">
                                    <button type="submit" class="btn btn-primary" name="saveBedData" id="saveBedData">Submit</button>
                                    <button type="button" id="redSaveBedData" class="btn btn-danger" style="display: none;">Submit</button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <h4>Bed Number List</h4>
                        </div>

                        <div class="card-body" id="showBedNumberData">
                            <div class="col-12 col-md-12 table-responsive">
                                <!-- Bed list will be dynamically loaded here -->
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Bed Type Tab -->
                <div class="tab-pane fade" id="pills-bed" role="tabpanel" aria-labelledby="pills-bed-tab" tabindex="0">
                    <div class="card">
                        <div class="card-header">
                            <h4>Add Bed Type</h4>
                        </div>

                        <div class="tab-pane active" id="add_bed_type">
                            <form method="POST" id="BedTypeForm" action="" enctype="multipart/form-data">
                                <input type="hidden" id="bed_type_id" name="bed_type_id">
                                <div class="card-body">
                                    <div class="row">
                                        <?php
                                        if ($SessionUserId == "1" && $SessionRoleId == "1") {
                                        ?>
                                            <div class="form-group col-lg-6 col-sm-12">
                                                <label for="organizations">Organization <span class="text-danger">*</span></label>
                                                <select class="form-control form-select" name="organizations_bed" id="organizations_bed">
                                                    <option value="">Select Organization</option>
                                                    <?php
                                                    $GetOrganization = mysqli_query($conn, "SELECT org_id, organization_name FROM organization WHERE status='1' ORDER BY org_id ASC") or die(mysqli_error($conn));
                                                    while ($ResOrganization = mysqli_fetch_object($GetOrganization)) {
                                                    ?>
                                                        <option value="<?= $ResOrganization->org_id ?>"><?= $ResOrganization->organization_name ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        <?php
                                        } else {
                                        ?>
                                            <input type="hidden" name="organizations" id="organizations_bed" value="<?= $SessionOrgId ?>">
                                        <?php
                                        }
                                        ?>

                                        <div class="form-group col-lg-6 col-sm-12">
                                            <label for="bed_type">Bed Type <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="bed_type" id="bed_type" placeholder="Enter Bed Type" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="card-footer text-center">
                                    <button type="submit" class="btn btn-primary" name="saveBedType" id="saveBedType">Submit</button>
                                    <button type="button" id="redSaveBedType" class="btn btn-danger" style="display: none;">Submit</button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <h4>Bed Type List</h4>
                        </div>

                        <div class="card-body" id="showBedTypeData">
                            <div class="col-12 col-md-12 table-responsive">
                                <!-- Bed Type table will be shown here via AJAX -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>




            <!-- </div>   -->
            <form action="" method="POST" id="deleteFloorNumberForm">
                <input type="hidden" name="deleteFloorNumberForm" id="deleteFloorNumberForm" value="" />
            </form>
            <form action="" method="POST" id="deleteWardNameForm">
                <input type="hidden" name="deleteWardNameForm" id="deleteWardNameForm" value="" />
            </form>
            <form action="" method="POST" id="deleteRoomNumberForm">
                <input type="hidden" name="deleteRoomNumberForm" id="deleteRoomNumberForm" value="" />
            </form>
            <form action="" method="POST" id="deleteRoomTypeForm">
                <input type="hidden" name="deleteRoomTypeForm" id="deleteRoomTypeForm" value="" />
            </form>
            <form action="" method="POST" id="deleteBedNumberForm">
                <input type="hidden" name="deleteBedNumberForm" id="deleteBedNumberForm" value="" />
            </form>
            <form action="" method="POST" id="deleteBedTypeForm">
                <input type="hidden" name="deleteBedTypeForm" id="deleteBedTypeForm" value="" />
            </form>
    </section>
</div>

<?php require_once("ajax/footer.php") ?>

<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.17.1/moment.min.js"></script>
<!-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script> -->
<script>
    // Floor number
    function GetFloorNumber() {
        var org_id = '<?= $SessionOrgId ?>';

        $.ajax({
            url: 'ajax/inp_roomManagementMenus/GetFloorno.php',
            type: 'GET',
            success: function(data) {
                console.log(data);
                if (data) {
                    $("#showFloorNumberData").html(data);
                    document.getElementById("FloorNumberForm").reset();

                    var buttons_array = [0, 1, 2];
                    if (org_id == "0") {
                        buttons_array = [0, 1, 2, 3];
                    }

                    $("#tableExport9").DataTable({
                        retrieve: true,
                        dom: 'lBrftip',
                        buttons: [{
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
                console.log("Fetch Error: ", err);
            }
        });
    }
    $(document).ready(function() {
        GetFloorNumber();

        // Save Floor Number
        $(document).on('click', '#saveFloorData', function(e) {
            e.preventDefault();

            var floor_id = $("#floor_id").val();
            var floor_number = $("#floor_number").val().trim();
            var org_id = ($("#organizations_floor").length > 0) ?
                $("#organizations_floor").val() :
                $("#organizations").val();

            console.log({
                floor_id,
                floor_number,
                org_id
            });

            if (floor_number == "") {
                swal('', "Please Enter Floor Number", 'warning');
                return false;
            }

            if (org_id == "") {
                swal('', "Please Select Organization", 'warning');
                return false;
            }

            $.ajax({
                url: 'ajax/inp_roomManagementMenus/UpdateFloorno.php',
                type: 'POST',
                data: {
                    floor_id: floor_id,
                    floor_number: floor_number,
                    org_id: org_id
                },
                success: function(data) {
                    console.log("AJAX response:", data);

                    if (data == 1) {
                        swal('', "Added Successfully", 'success');
                        $("#FloorNumberForm")[0].reset();
                        GetFloorNumber();
                    } else if (data == 2) {
                        swal('', "Updated Successfully", 'success');
                        $("#FloorNumberForm")[0].reset();
                        GetFloorNumber();
                    } else if (data == 3) {
                        swal('', "Already Exists", 'warning');
                    } else {
                        swal('', 'Error. Please try again', 'error');
                    }
                },
                error: function(xhr, status, error) {
                    console.log("AJAX error:", status, error);
                    console.log("Response:", xhr.responseText);
                }
            });
        });
    });

    function editFloorNumber(id, number, orgId) {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
        $('#floor_id').val(id);
        $('#floor_number').val(number);

        if ($("#organizations_floor").length > 0) {
            $("#organizations_floor").val(orgId);
        } else {
            $("#organizations").val(orgId); // fallback
        }
    }

    function deleteFloorNumber(id, number) {
        swal({
            title: `Are you sure you want to delete floor: ${number}?`,
            icon: "warning",
            buttons: true,
            dangerMode: true,
        }).then((willDelete) => {
            if (willDelete) {
                $.ajax({
                    url: 'ajax/inp_roomManagementMenus/DeleteFloorno.php',
                    type: 'POST',
                    data: {
                        floor_id: id
                    },
                    success: function(response) {
                        swal('', 'Floor deleted successfully', 'success');
                        GetFloorNumber(); // refresh floor list
                    },
                    error: function() {
                        swal('', 'Error deleting floor.', 'error');
                    }
                });
            }
        });
    }
    // Ward Name
    function GetWardName() {
        var org_id = '<?= $SessionOrgId ?>';

        $.ajax({
            url: 'ajax/inp_roomManagementMenus/GetWardName.php',
            type: 'GET',
            success: function(data) {
                if (data) {
                    $("#showWardNameData").html(data);
                    document.getElementById("WardNameForm").reset();
                    var buttons_array = [0, 1, 2];
                    if (org_id == "0") {
                        buttons_array = [0, 1, 2, 3];
                    }
                    $("#tableExport1").dataTable({

                        retrieve: true,

                        dom: 'lBrftip',
                        buttons: [{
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
            error: function(err) {
                console.log(err);
            }
        });
    }

    $(document).ready(function() {
        GetWardName();

        // Always use delegated event for dynamic content
        $(document).on('click', '#saveData', function(e) {
            e.preventDefault();

            var ward_id = $("#ward_id").val();
            var ward_name = $("#ward_name").val().trim();
            var ward_type = $("#ward_type").val(); 
            var org_id = ($("#organizations_ward").length > 0) ?
                $("#organizations_ward").val() :
                $("#organizations").val();
            if (ward_name == "") {
                swal('', "Please Enter Ward Name", 'warning');
                return false;
            }

            if (org_id == "") {
                swal('', "Please Select Organization", 'warning');
                return false;
            }

            $.ajax({
                url: 'ajax/inp_roomManagementMenus/UpdateWardName.php',
                type: 'POST',
                data: {
                    ward_id: ward_id,
                    ward_name: ward_name,
                    ward_type: ward_type,
                    org_id: org_id
                },
                success: function(data) {
                    console.log("AJAX response:", data); // <-- add this to debug

                    if (data == 1) {
                        swal('', "Added Successfully", 'success');
                        $("#WardNameForm")[0].reset();
                        GetWardName();
                    } else if (data == 2) {
                        swal('', "Updated Successfully", 'success');
                        $("#WardNameForm")[0].reset();
                        GetWardName();
                    } else if (data == 3) {
                        swal('', "Already Exists", 'warning');
                    } else {
                        swal('', 'Error. Please try again', 'error');
                    }
                },
                error: function(xhr, status, error) {
                    console.log("AJAX error:", status, error);
                    console.log("Response:", xhr.responseText);
                }
            });
        });
    });

    function editWard(id, name, orgId, type) {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
        $('#ward_id').val(id);
        $('#ward_name').val(name);
        $('#ward_type').val(type); 
        if ($("#organizations_ward").length > 0) {
            $("#organizations_ward").val(orgId);
        } else {
            $("#organizations").val(orgId);
        }
    }

    function deleteWard(id, name) {
        swal({
            title: `Are you sure you want to delete ward: ${name}?`,
            icon: "warning",
            buttons: true,
            dangerMode: true,
        }).then((willDelete) => {
            if (willDelete) {
                $.ajax({
                    url: 'ajax/inp_roomManagementMenus/DeleteWardName.php',
                    type: 'POST',
                    data: {
                        ward_id: id
                    },
                    success: function(response) {
                        swal('', 'Ward deleted successfully', 'success');
                        GetWardName();
                    },
                    error: function() {
                        swal('', 'Error deleting ward.', 'error');
                    }
                });
            }
        });
    }

    // Room Number

    function GetRoomNumber() {
        var org_id = '<?= $SessionOrgId ?>';

        $.ajax({
            url: 'ajax/inp_roomManagementMenus/GetRoomno.php',
            type: 'GET',
            success: function(data) {
                console.log(data);
                if (data) {
                    $("#showRoomNumberData").html(data);
                    document.getElementById("RoomNumberForm").reset();

                    var buttons_array = [0, 1, 2];
                    if (org_id == "0") {
                        buttons_array = [0, 1, 2, 3];
                    }

                    $("#tableExport10").DataTable({
                        retrieve: true,
                        dom: 'lBrftip',
                        buttons: [{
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
                console.log("Fetch Error: ", err);
            }
        });
    }

    $(document).ready(function() {
        GetRoomNumber();

        $(document).on('click', '#saveRoomData', function(e) {
            e.preventDefault();

            var room_id = $("#room_no_id").val();
            var room_name = $("#room_number").val().trim();
            var org_id = $("#organizations_room_no").val();
            var org_id = ($("#organizations_room_no").length > 0) ?
                $("#organizations_room_no").val() :
                $("#organizations").val();

            if (room_name == "") {
                swal('', "Please Enter Room Number", 'warning');
                return false;
            }

            if (org_id == "") {
                swal('', "Please Select Organization", 'warning');
                return false;
            }

            $.ajax({
                url: 'ajax/inp_roomManagementMenus/UpdateRoomno.php',
                type: 'POST',
                data: {
                    room_no_id: room_id,
                    room_name: room_name,
                    org_id: org_id
                },
                success: function(data) {
                    console.log("Room AJAX Response:", data);

                    if (data == 1) {
                        swal('', "Added Successfully", 'success');
                        $("#RoomNumberForm")[0].reset();
                        GetRoomNumber();
                    } else if (data == 2) {
                        swal('', "Updated Successfully", 'success');
                        $("#RoomNumberForm")[0].reset();
                        GetRoomNumber();
                    } else if (data == 3) {
                        swal('', "Already Exists", 'warning');
                    } else {
                        swal('', 'Error. Please try again', 'error');
                    }
                },
                error: function(xhr, status, error) {
                    console.log("AJAX error:", status, error);
                    console.log("Response:", xhr.responseText);
                }
            });
        });
    });

    function editRoomNo(id, name, orgId) {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });

        $('#room_no_id').val(id); // Corrected ID
        $('#room_number').val(name); // You used id 'room_number' in the form

        if ($("#organizations_room_no").length > 0) {
            $("#organizations_room_no").val(orgId);
        } else {
            $("#organizations").val(orgId);
        }
    }

    function deleteRoomNo(id, name) {
        swal({
            title: `Are you sure you want to delete room: ${name}?`,
            icon: "warning",
            buttons: true,
            dangerMode: true,
        }).then((willDelete) => {
            if (willDelete) {
                $.ajax({
                    url: 'ajax/inp_roomManagementMenus/DeleteRoomno.php',
                    type: 'POST',
                    data: {
                        room_no_id: id
                    },
                    success: function(response) {
                        swal('', 'Room deleted successfully', 'success');
                        GetRoomNumber();
                    },
                    error: function() {
                        swal('', 'Error deleting room.', 'error');
                    }
                });
            }
        });
    }
    // Room Type
    $(document).ready(function() {
        GetRoomType(); // Load room types initially
    });

    function GetRoomType() {
        var org_id = '<?= $SessionOrgId ?>';

        $.ajax({
            url: 'ajax/inp_roomManagementMenus/GetRoomType.php',
            type: 'GET',
            success: function(data) {
                console.log(data);
                if (data) {
                    $("#showRoomTypeData").html(data);
                    document.getElementById("RoomTypeForm").reset();

                    var buttons_array = [0, 1, 2];
                    if (org_id == "0") {
                        buttons_array = [0, 1, 2, 3];
                    }

                    $("#tableExport8").DataTable({
                        retrieve: true,
                        dom: 'lBrftip',
                        buttons: [{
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
                console.log("Fetch Error: ", err);
            }
        });
    }

    $('#RoomTypeForm').on('submit', function(e) {
        e.preventDefault();
        console.log("Room Type:", $('#room_type').val());
        console.log("Org ID:", $('#organizations_room').val());

        $.ajax({
            url: 'ajax/inp_roomManagementMenus/UpdateRoomType.php',
            type: 'POST',
            data: {
                room_type: $('#room_type').val(), // ✅ required
                room_type_id: $('#room_type_id').val(), // optional
                organizations_room: $('#organizations_room').val() // ✅ required
            },
            success: function(response) {
                console.log(response);
                if (response == 1) {
                    swal('', 'Room Type added successfully!', 'success');
                } else if (response == 2) {
                    swal('', 'Room Type updated successfully!', 'success');
                } else if (response == 3) {
                    swal('', 'Room Type already exists!', 'warning');
                } else {
                    swal('', 'Error saving data.', 'error');
                }
                GetRoomType();
            },
            error: function() {
                swal('', 'AJAX error.', 'error');
            }
        });
    });

    function editRoomType(id, name, org_id) {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
        $('#room_type_id').val(id);
        $('#room_type').val(name);
        $('#organizations_room').val(org_id).change();
    }

    function deleteRoomType(id, name) {
        swal({
            title: `Are you sure you want to delete the room type: ${name}?`,
            icon: "warning",
            buttons: true,
            dangerMode: true,
        }).then((willDelete) => {
            if (willDelete) {
                $.ajax({
                    url: 'ajax/inp_roomManagementMenus/DeleteRoomType.php',
                    type: 'POST',
                    data: {
                        room_type_id: id
                    },
                    success: function(response) {
                        if (response === 'success') {
                            GetRoomType();
                            swal('', 'Room Type deleted successfully.', 'success');
                        } else {
                            swal('', 'Deletion failed.', 'error');
                        }
                    },
                    error: function() {
                        swal('', 'AJAX error.', 'error');
                    }
                });
            }
        });
    }
    // Bed Number

    function GetBedNumber() {
        var org_id = '<?= $SessionOrgId ?>';

        $.ajax({
            url: 'ajax/inp_roomManagementMenus/GetBedno.php',
            type: 'GET',
            success: function(data) {
                console.log(data);
                if (data) {
                    $("#showBedNumberData").html(data);
                    document.getElementById("BedNumberForm").reset();

                    var buttons_array = [0, 1, 2];
                    if (org_id == "0") {
                        buttons_array = [0, 1, 2, 3];
                    }

                    $("#tableExport11").DataTable({
                        retrieve: true,
                        dom: 'lBrftip',
                        buttons: [{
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
                console.log("Fetch Error: ", err);
            }
        });
    }

    $(document).ready(function() {
        GetBedNumber(); // Load existing data on page load

        $('#BedNumberForm').on('submit', function(e) {
            e.preventDefault();

            var bed_id = $("#bed_id").val();
            var bed_number = $("#bed_number").val().trim();
            var org_id = ($("#organizations_bed_no").length > 0) ?
                $("#organizations_bed_no").val() :
                '<?= $SessionOrgId ?>';

            if (bed_number == "") {
                swal('', "Please Enter Bed Number", 'warning');
                return false;
            }

            if (org_id == "") {
                swal('', "Please Select Organization", 'warning');
                return false;
            }
            $.ajax({
                url: 'ajax/inp_roomManagementMenus/UpdateBedno.php',
                type: 'POST',
                data: {
                    bed_id: bed_id,
                    bed_number: bed_number,
                    organizations_bed_no: org_id
                },
                success: function(data) {
                    console.log("AJAX response:", data);

                    if (data == 1) {
                        swal('', "Added Successfully", 'success');
                        $("#BedNumberForm")[0].reset();
                        $("#bed_id").val('');
                        GetBedNumber();
                    } else if (data == 2) {
                        swal('', "Updated Successfully", 'success');
                        $("#BedNumberForm")[0].reset();
                        $("#bed_id").val('');
                        GetBedNumber();
                    } else if (data == 3) {
                        swal('', "Bed Number Already Exists", 'warning');
                    } else {
                        swal('', 'Error. Please try again', 'error');
                    }
                },
                error: function(xhr, status, error) {
                    console.log("AJAX error:", status, error);
                    console.log("Response:", xhr.responseText);
                }
            });
        });
    });

    function editBedNo(id, bedNumber, orgId) {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });

        $('#bed_id').val(id);
        $('#bed_number').val(bedNumber);

        if ($("#organizations_bed_no").length > 0) {
            $("#organizations_bed_no").val(orgId);
        }
    }

    function deleteBedNo(id, name) {
        swal({
            title: `Are you sure you want to delete bed number: ${name}?`,
            icon: "warning",
            buttons: true,
            dangerMode: true,
        }).then((willDelete) => {
            if (willDelete) {
                $.ajax({
                    url: 'ajax/inp_roomManagementMenus/DeleteBedno.php',
                    type: 'POST',
                    data: {
                        bed_no_id: id
                    },
                    success: function(response) {
                        swal('', 'Bed number deleted successfully', 'success');
                        GetBedNumber(); // Make sure this function reloads the bed list
                    },
                    error: function() {
                        swal('', 'Error deleting bed number.', 'error');
                    }
                });
            }
        });
    }
    // Bed Type
    $(document).ready(function() {
        GetBedType(); // Load the table initially
    });

    function GetBedType() {
        var org_id = '<?= $SessionOrgId ?>';

        $.ajax({
            url: 'ajax/inp_roomManagementMenus/GetBedType.php',
            type: 'GET',
            success: function(data) {
                console.log(data);
                if (data) {
                    $("#showBedTypeData").html(data);
                    document.getElementById("BedTypeForm").reset();

                    var buttons_array = [0, 1, 2];
                    if (org_id == "0") {
                        buttons_array = [0, 1, 2, 3];
                    }

                    $("#tableExport2").DataTable({ // make sure "DataTable" is capitalized properly
                        retrieve: true,
                        dom: 'lBrftip',
                        buttons: [{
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
    }

    function editBedType(id, name, org_id) {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
        $('#bed_type_id').val(id);
        $('#bed_type').val(name);
        $('#organizations_bed').val(org_id).change();
    }

    function deleteBedType(id, name) {
        swal({
            title: `Are you sure you want to delete the bed type: ${name}?`,
            icon: "warning",
            buttons: true,
            dangerMode: true,
        }).then((willDelete) => {
            if (willDelete) {
                $.ajax({
                    url: 'ajax/inp_roomManagementMenus/DeleteBedType.php',
                    type: 'POST',
                    data: {
                        bed_type_id: id
                    },
                    success: function(response) {
                        if (response === 'success') {
                            GetBedType();
                            swal('', 'Bed Type deleted successfully.', 'success');
                        } else {
                            swal('', 'Deletion failed.', 'error');
                        }
                    },
                    error: function() {
                        swal('', 'AJAX error.', 'error');
                    }
                });
            }
        });
    }

    $('#BedTypeForm').on('submit', function(e) {
        e.preventDefault();

        $.ajax({
            url: 'ajax/inp_roomManagementMenus/UpdateBedType.php',
            type: 'POST',
            data: $(this).serialize(),
            success: function(response) {
                if (response == 1) {
                    swal('', 'Bed Type added successfully!', 'success');
                } else if (response == 2) {
                    swal('', 'Bed Type updated successfully!', 'success');
                } else if (response == 3) {
                    swal('', 'Bed Type already exists!', 'warning');
                } else {
                    swal('', 'Error saving data.', 'error');
                }
                GetBedType();
            },
            error: function() {
                swal('', 'AJAX error.', 'error');
            }
        });
    });
</script>