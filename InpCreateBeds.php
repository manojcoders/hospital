<?php require_once "ajax/header.php"; ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<style>
    .btn-group, .btn-group-vertical {
        position: relative;
        display: -webkit-inline-box;
        display: -ms-inline-flexbox;
        display: inline-flex;
        vertical-align: middle;
        margin-top: 20px;
    }
</style>

<!-- Main Content -->
<div class="main-content">
    <section class="section">
        <ul class="breadcrumb breadcrumb-style ">
            <li class="breadcrumb-item">
                <h4 class="page-title m-b-0">Assign Beds</h4>
            </li>
            <li class="breadcrumb-item">
                <a href="dashboard.php">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-home">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                        <polyline points="9 22 9 12 15 12 15 22"></polyline>
                    </svg>
                </a>
            </li>
            <li class="breadcrumb-item">Assign Beds</li>
            <li class="breadcrumb-item">Add & Modify Beds</li>
        </ul>
        
        <ul class="breadcrumb breadcrumb-style" >
            <li class="breadcrumb-item" style="z-index: 1; position: absolute; left: 91%; top: 0;">
                <div class="form-group">
                    <!-- You can add any content here if needed -->
                </div>
            </li>
        </ul>

        <div class="col-12 col-md-12 col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h4>Services</h4>
                </div>
                
                <form method="POST" id="bedsForm" >
                    <input type="hidden" name="service_id" id="service_id" value="" >
                    <div class="card-body">
                        <div class="row">
                            <?php
                            $SessionUserId = $_SESSION["security_id"];
                            $SessionRoleId = $_SESSION["role_id"];
                            $SessionOrgId = $_SESSION["org_id"];

                            if ($SessionUserId == "1" && $SessionRoleId == "1") { ?>
                                <div class="form-group col-lg-4 col-sm-12">
                                    <label for="organization_1" class="Organization">Organization <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="bi bi-buildings-fill"></i>
                                        </span>
                                        <select class="form-control form-select" name="organization_1" id="organization_1" onchange="getFloors(1); getBedType(1);">
                                            <option value="">Select Organization</option>
                                            <?php
                                            ($GetOrganization = mysqli_query($conn, "SELECT org_id, organization_name FROM organization WHERE status='1' ORDER BY org_id ASC")) or die(mysqli_error($conn));
                                            while ($ResOrganization = mysqli_fetch_object($GetOrganization)) { ?>
                                                <option value="<?= $ResOrganization->org_id ?>"><?= $ResOrganization->organization_name ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>
                            <?php } ?>
                            <div class="form-group col-lg-4 col-sm-12">
                                <label for="floor_1">Floor Number <span id="name" class="text-danger" >*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="bi bi-briefcase-fill"></i>
                                    </span>
                                    <select name="floor_1" id="floor_1" class="form-select" onchange="getWards(1)">
                                        <option value="">Select Floor</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group col-lg-4 col-sm-12">
                                <label for="ward_1">Ward Number <span id="name" class="text-danger" >*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="bi bi-briefcase-fill"></i>
                                    </span>
                                    <select name="ward_1" id="ward_1" class="form-select" onchange="loadRoomTypes(1)">
                                        <option value="">Select Ward Number</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group col-lg-4 col-sm-12">
                                <label for="room_type_1">Room Type<span id="name" class="text-danger" >*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="bi bi-briefcase-fill"></i>
                                    </span>
                                    <select name="room_type_1" id="room_type_1" class="form-select" onchange="getRooms(1)">
                                        <option value="">Select Room Type</option>
                                    </select>
                                </div>
                            </div>
                            
                        </div>
                        <div id="bedContainer">
                            <div class="row bed-entry">
                                <div class="form-group col-lg-3 col-sm-12">
                                    <label>Room Number <span class="text-danger">*</span></label>
                                    <select name="room[]" id="room" class="form-select room-select">
                                        <option value="">Select Room Number</option>
                                    </select>
                                </div>
                                <div class="form-group col-lg-3 col-sm-12">
                                    <label>Bed Number <span class="text-danger">*</span></label>
                                    <select name="bedNumber[]" id="bedNumber" class="form-select bednumber-select">
                                        <option value="">Select Bed Type</option>
                                    </select>
                                </div>
                                <div class="form-group col-lg-3 col-sm-12">
                                    <label>Bed Type <span class="text-danger">*</span></label>
                                    <select name="bedType[]" id="bedType" class="form-select bedtype-select">
                                        <option value="">Select Bed Type</option>
                                    </select>
                                </div>
                                <div class="form-group col-lg-2 col-sm-12">
                                    <label>Price <span class="text-danger">*</span></label>
                                    <input type="text" name="price[]" id="price" class="form-control" />
                                </div>
                                <div class="form-group col-lg-1 col-sm-12 d-flex align-items-end">
                                    <button type="button" class="btn btn-danger removeBedBtn">X</button>
                                </div>
                            </div>
                        </div>
                        <div class="text-right mb-3">
                            <button type="button" class="btn btn-success" id="addBedBtn">Add Bed</button>
                        </div>
                    </div>

                    <div class="card-footer text-center">
                        <button type="button" class="btn btn-primary" name="saveData" id="saveData" onclick="saveBeds(1)">Submit</button>
                    </div>
                </form>
            </div>

            <!-- Services List Card -->
            <div class="card">
                <div class="card-header">
                    <h4>Beds List</h4>
                </div>

                <div id="tableData"></div>

                <div class="card-body" id="showMenusData">
                    <div class="col-12 col-md-12 table-responsive">
                        <!-- You can add the table or content here -->
                    </div>
                </div>
            </div>
            <!-- End of Services List Card -->

        </div> <!-- End of col-12 col-md-12 col-lg-12 -->

        <!-- Form for Deleting Data -->
        <form action="" method="POST" id="deleteFormId">
            <input type="hidden" name="deleteID" id="deleteID" value="" />
        </form>

    </section> <!-- End of section -->
    
    <!-- Modal -->
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Update Bed</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="container">
                    <form method="POST" id="updateForm">
                        <div class="row">
                            <?php
                            $SessionUserId = $_SESSION["security_id"];
                            $SessionRoleId = $_SESSION["role_id"];
                            $SessionOrgId = $_SESSION["org_id"];

                            if ($SessionUserId == "1" && $SessionRoleId == "1") { ?>
                                <div class="form-group col-lg-4 col-sm-12">
                                    <label for="organizations" class="organization_2">Organization <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="bi bi-buildings-fill"></i>
                                        </span>
                                        <select class="form-control form-select" name="organization_2" id="organization_2" onchange="getFloors(2); getBedType(2);loadRoomTypes(2);">
                                            <option value="">Select Organization</option>
                                            <?php
                                            ($GetOrganization = mysqli_query($conn, "SELECT org_id, organization_name FROM organization WHERE status='1' ORDER BY org_id ASC")) or die(mysqli_error($conn));
                                            while ($ResOrganization = mysqli_fetch_object($GetOrganization)) { ?>
                                                <option value="<?= $ResOrganization->org_id ?>"><?= $ResOrganization->organization_name ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>
                            <?php } ?>
                            <div class="form-group col-lg-4 col-sm-12">
                                <input type="hidden" name="bedId" id="bedId" value="">
                                <label for="floor_2" class="form-label">Floor Number</label>
                                <select name="floor_2" id="floor_2" class="form-select" onchange="getWards(2)">
                                    <option value="">Select Floor</option>
                                </select>
                            </div>
                            <div class="form-group col-lg-4 col-sm-12">
                                <label for="ward_2" class="form-label">Ward Number</label>
                                <select name="ward_2" id="ward_2" class="form-select" onchange="loadRoomTypes(2)">
                                    <option value="">Select Ward Number</option>
                                </select>
                            </div>
                            <div class="form-group col-lg-4 col-sm-12">
                                <label for="room_type_2" class="form-label">Ward Number</label>
                                <select name="room_type_2" id="room_type_2" class="form-select" onchange="getRooms(2)">
                                    <option value="">Select Room Type</option>
                                </select>
                            </div>
                            <div class="form-group col-lg-4 col-sm-12">
                                <label for="room_2" class="form-label">Room Number</label>
                                <select name="room_2" id="room_2" class="form-select">
                                    <option value="">Select Room Number</option>
                                </select>
                            </div>
                            <div class="form-group col-lg-4 col-sm-12">
                                <label for="bedNum" class="form-label">Bed Number</label>
                                <select name="bedNum" id="bedNum" class="form-select" >
                                    <option value="">Select Bed Number</option>
                                </select>
                            </div>
                            <div class="form-group col-lg-4 col-sm-12">
                                <label for="types" class="form-label">Bed Type</label>
                                <select name="types" id="types" class="form-select" >
                                    <option value="">Select Bed Type</option>
                                </select>
                            </div>
                            <div class="form-group col-lg-4 col-sm-12">
                                <label for="bprice" class="form-label">Price</label>
                                <input type="text" name="bprice" id="bprice" class="form-control">
                            </div>
                        </div>
                </form>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" id="closeBtn" data-bs-dismiss="modal">Close</button>
                <button type="button" onclick="updateBeds(2)" class="btn btn-primary">Save changes</button>
            </div>
            </div>
        </div>
    </div>
</div> <!-- End of main-content -->

<?php require_once "ajax/footer.php"; ?>

<!-- External Stylesheets and Scripts -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/bbbootstrap/libraries@main/choices.min.css">
<script src="https://cdn.jsdelivr.net/gh/bbbootstrap/libraries@main/choices.min.js"></script>
<script>
    $(document).ready(function() {
        getBedsTable();
        
        $("#addBedBtn").click(function () {
            const newBedEntry = $(".bed-entry").first().clone();
            
            newBedEntry.find("input").val("");
            newBedEntry.find("select").val("");
            newBedEntry.find("select").removeData('allOptions'); // Clear stored options

            $("#bedContainer").append(newBedEntry);
            
            // Update remove button visibility
            updateRemoveButtonVisibility();
            
            // Update bed number options for all entries after adding new one
            updateBedNumberOptions();
        });

        $(document).on("click", ".removeBedBtn", function () {
            if ($(".bed-entry").length > 1) {
                $(this).closest(".bed-entry").remove();
                // Update remove button visibility after removal
                updateRemoveButtonVisibility();
                // Update options after removal
                setTimeout(updateBedNumberOptions, 100);
            } else {                
                Swal.fire({
                    text: 'At least one bed entry is required.',
                    icon: 'warning'
                });
            }
        });

        // Update bed number options when selection changes
    $(document).on('change', '.bednumber-select', function() {
            updateBedNumberOptions();
        });

        const orgId = <?php echo $SessionOrgId; ?>;
        getFloors(1);
        getBedType();
        getBedNumber();
        
        // Initialize remove button visibility
        updateRemoveButtonVisibility();

        $("#closeBtn").click(function () {
            setTimeout(function () {
                clearBedsForm();
            }, 300); 
        });
    });

    // Function to update remove button visibility
    function updateRemoveButtonVisibility() {
        const bedEntries = $(".bed-entry");
        bedEntries.each(function(index) {
            const removeBtn = $(this).find(".removeBedBtn");
            if (index === 0) {
                // Hide remove button for first entry
                removeBtn.hide();
            } else {
                // Show remove button for other entries
                removeBtn.show();
            }
        });
    }

    // Function to update bed number options excluding already selected ones
    function updateBedNumberOptions() {
        // Get all currently selected bed numbers
        const selectedBedNumbers = [];
        $(".bednumber-select").each(function() {
            const selectedValue = $(this).val();
            if (selectedValue && selectedValue !== "") {
                selectedBedNumbers.push(selectedValue);
            }
        });
        
        // Update each bed number dropdown
        $(".bednumber-select").each(function() {
            const currentSelect = $(this);
            const currentValue = currentSelect.val();
            
            // Store all options first time (excluding the default option)
            if (!currentSelect.data('allOptions')) {
                const allOptions = [];
                currentSelect.find('option').each(function() {
                    const optionValue = $(this).val();
                    const optionText = $(this).text();
                    // Only store non-empty options (exclude default "Select..." option)
                    if (optionValue && optionValue !== "") {
                        allOptions.push({
                            value: optionValue,
                            text: optionText
                        });
                    }
                });
                currentSelect.data('allOptions', allOptions);
            }
            
            // Clear current options
            currentSelect.empty();
            currentSelect.append('<option value="">Select Bed Number</option>');
            
            // Add back options that aren't selected elsewhere
            const allOptions = currentSelect.data('allOptions');
            $.each(allOptions, function(index, option) {
                if (option.value === currentValue || !selectedBedNumbers.includes(option.value)) {
                    currentSelect.append($('<option>', {
                        value: option.value,
                        text: option.text
                    }));
                }
            });
            
            // Restore the current value
            currentSelect.val(currentValue);
        });
    }

    function getBedsTable() {
        $("#tableData").load('ajax/inpBeds/bedsTable.php', function(response, status, xhr) {
            if (status == "error") {
                console.log("Error: " + xhr.status + ": " + xhr.statusText);
            } else {
                if ($.fn.dataTable.isDataTable('#tableExport1')) {
                    $('#tableExport1').DataTable().destroy();
                }
                $('#tableExport1').DataTable({
                    retrieve: true,
                    dom: 'lBrftip',
                    buttons: [{
                            extend: 'copy',
                            exportOptions: {
                                columns: [0, 1, 2, 3]
                            },
                        },
                        {
                            extend: 'excel',
                            exportOptions: {
                                columns: [0, 1, 2, 3]
                            },
                        },
                        {
                            extend: 'csv',
                            exportOptions: {
                                columns: [0, 1, 2, 3]
                            },
                        },
                        {
                            extend: 'pdf',
                            exportOptions: {
                                columns: [0, 1, 2, 3]
                            },
                        },
                        {
                            extend: 'print',
                            exportOptions: {
                                columns: [0, 1, 2, 3]
                            },
                        },
                    ]
                });
            }
        });
    }

    function getFloors(id) {    
        var orgId = $("#organization_" + id).val();
        if (!orgId || orgId.trim() === "") {
            orgId = "<?php echo $SessionOrgId; ?>"; 
        }
        
        if($("#floor_1").val() == "" ) {
            $("#ward_1").val('');
        }
        
        $.ajax({
            url: 'ajax/inpBeds/getFloorNumbers.php',
            method: 'POST',
            data: { orgId: orgId, floor: '', action: '1' },
            dataType: 'json',
            success: function(response) {
                $('#floor_' + id).html('<option value="">Select Floor</option>');
                
                $.each(response.data, function(index, floorData) {
                    $('#floor_' + id).append(
                        $('<option>', {
                            value: floorData.floor_id,
                            text: floorData.floor_name
                        })
                    );
                });
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', error);
            }
        });
    }

    function getWards(id) {
        var orgId = $("#organization_" + id).val();
        if (!orgId || orgId.trim() === "") {
            orgId = "<?php echo $SessionOrgId; ?>"; 
        }
        
        if(id == 2) {
            $("#room_2").empty();
            $("#room_2").html('<option value="">Select Room Number</option>');
        }
        var floor = $("#floor_" + id).val();

        $.ajax({
            url: 'ajax/inpBeds/getFloorNumbers.php',
            method: 'POST',
            data: { 
                floor: floor,
                orgId: orgId,
                action: '2'
             },
            dataType: 'json',
            success: function(response) {
                $('#ward_' + id).html('<option value="">Select Ward Number</option>');

                $.each(response.data, function(index, wardData) {
                    $('#ward_' + id).append(
                        $('<option>', {
                            value: wardData.ward,
                            text: wardData.wardName
                        })
                    );
                });
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', error);
            }
        });
    }

    function loadRoomTypes(id) {
        var orgId = $("#organization_" + id).val();
        if (!orgId || orgId.trim() === "") {
            orgId = "<?php echo $SessionOrgId; ?>"; 
        }

        var floor = $("#floor_" + id).val();
        var ward = $('#ward_' + id).val();

        if (!orgId) {
            $('#room_type_' + id).html('<option value="">Select Room Type</option>');
            return;
        }

        $.ajax({
            url: 'ajax/inpBeds/getFloorNumbers.php',
            type: 'POST',
            data: {
                orgId: orgId,
                floor: floor,
                ward: ward,
                action: '3',
                roomtype: ''
            },
            dataType: 'json',
            success: function(response) {
                $('#room_type_' + id).html('<option value="">Select Room Type</option>');
                
                $.each(response.data, function(index, roomTypeData) {
                    $('#room_type_' + id).append(
                        $('<option>', {
                            value: roomTypeData.roomTypeId,
                            text: roomTypeData.roomType
                        })
                    );
                });
            },
            error: function() {
                $('#room_type_' + id).html('<option value="">Select Room Type</option>');
            }
        });
    }

    function getRooms(id) {    
        var orgId = $("#organization_" + id).val();
        if (!orgId || orgId.trim() === "") {
            orgId = "<?php echo $SessionOrgId; ?>"; 
        }

        var floor = $("#floor_" + id).val();
        var ward = $("#ward_" + id).val();
        var roomtype = $("#room_type_" + id).val();
        
        var $roomSelect;
        if (id == 2) {
            $roomSelect = $("#room_2");
        } else {
            $roomSelect = $(".room-select");
        }

        $.ajax({
            url: 'ajax/inpBeds/getFloorNumbers.php',
            method: 'POST',
            data: { 
                floor: floor,
                ward: ward,
                roomtype: roomtype,
                action: '4',
                orgId: orgId
            },
            dataType: 'json',
            success: function(response) {                    
                $roomSelect.empty();
                $roomSelect.html('<option value="">Select Room Number</option>');
                $.each(response.data, function(index, roomData) {
                    $roomSelect.append(
                        $('<option>', {
                            value: roomData.roomId,
                            text: roomData.roomName
                        })
                    );
                });
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', error);
            }
        });
    }

    function getBedType(id) {
        var orgId = $("#organization_" + id).val();
        if (!orgId || orgId.trim() === "") {
            orgId = "<?php echo $SessionOrgId; ?>"; 
        }

        $.ajax({
            url: 'ajax/inpBeds/getBedTypes.php',
            method: 'POST',
            data: { 
                orgId: orgId,   
                action: '1'             
             },
            dataType: 'json',
            success: function(response) {
                $('#types').html('<option value="">Select Bed Type</option>');
                $('.bedtype-select').html('<option value="">Select Bed Type</option>');
                
                $.each(response.data, function(index, bedTypeData) {
                    $('.bedtype-select').append(
                        $('<option>', {
                            value: bedTypeData.bedTypeId,
                            text: bedTypeData.bedType,
                        })
                    );
                    $('#types').append(
                        $('<option>', {
                            value: bedTypeData.bedTypeId,
                            text: bedTypeData.bedType,
                        })
                    );
                });
            },
            error: function(xhr, status, error) {                
                console.error('AJAX Error:', error);
            }
        });
    }

    function getBedNumber(id) {
        var orgId = $("#organization_" + id).val();
        if (!orgId || orgId.trim() === "") {
            orgId = "<?php echo $SessionOrgId; ?>"; 
        }

        $.ajax({
            url: 'ajax/inpBeds/getBedTypes.php',
            method: 'POST',
            data: { 
                orgId: orgId,  
                action: '2'              
             },
            dataType: 'json',
            success: function(response) {
                $('#bedNum').html('<option value="">Select Bed Number</option>');
                $('.bednumber-select').html('<option value="">Select Bed Number</option>');
                
                // Clear stored options data
                $('.bednumber-select').removeData('allOptions');
                
                $.each(response.data, function(index, bedNumData) {
                    $('.bednumber-select').append(
                        $('<option>', {
                            value: bedNumData.bedNumId,
                            text: bedNumData.bedNum,
                        })
                    );
                    $('#bedNum').append(
                        $('<option>', {
                            value: bedNumData.bedNumId,
                            text: bedNumData.bedNum,
                        })
                    );
                });
                
                // Update options after loading new data
                updateBedNumberOptions();
            },
            error: function(xhr, status, error) {                
                console.error('AJAX Error:', error);
            }
        });
    }

    function saveBeds(id) {
        const orgId = $("#organization_" + id).val() || "<?php echo $SessionOrgId; ?>";
        const floor = $("#floor_" + id).val();
        const ward = $("#ward_" + id).val();
        const roomType = $("#room_type_" + id).val();

        const rooms = $("select[name='room[]']").map(function () {
            return $(this).val();
        }).get();

        const bedNumbers = $("select[name='bedNumber[]']").map(function () {
            return $(this).val();
        }).get();

        const bedTypes = $("select[name='bedType[]']").map(function () {
            return $(this).val();
        }).get();

        const prices = $("input[name='price[]']").map(function () {
            return $(this).val();
        }).get();

        if (orgId === "") {
            Swal.fire({
                title: 'Error',
                text: 'Please select an organization.',
                icon: 'error'
            });
            return;
        }

        if (floor === "") {
            Swal.fire({
                title: 'Error',
                text: 'Please select the floor.',
                icon: 'error'
            });
            return;
        }

        if (ward === "") {
            Swal.fire({
                title: 'Error',
                text: 'Please select the ward.',
                icon: 'error'
            });
            return;
        }

        if (rooms.includes("")) {
            Swal.fire({
                title: 'Error',
                text: 'Please select room number.',
                icon: 'error'
            });
            return;
        }

        if (bedNumbers.includes("")) {
            Swal.fire({
                title: 'Error',
                text: 'Please enter bed number',
                icon: 'error'
            });
            return;
        }

        if (bedTypes.includes("")) {
            Swal.fire({
                title: 'Error',
                text: 'Please select bed type.',
                icon: 'error'
            });
            return;
        }

        if (prices.includes("")) {
            Swal.fire({
                title: 'Error',
                text: 'Please enter price.',
                icon: 'error'
            });
            return;
        }

        $.ajax({
            url: 'ajax/inpBeds/saveBeds.php',
            method: 'POST',
            data: {
                orgId,
                floor,
                ward,
                roomType,
                room: rooms,
                bedNumber: bedNumbers,
                bedType: bedTypes,
                price: prices
            },
            dataType: 'json',
            success: function (response) {
                const errors = response.filter(r => r.status === 'error');
                const successes = response.filter(r => r.status === 'success');

                if (errors.length > 0) {
                    const msg = errors.map(e => e.message).join('\n');
                    Swal.fire({
                        title: 'Error',
                        text: msg,
                        icon: 'error'
                    }).then(() => {
                             location.reload();
                        });
                } else {
                    getBedsTable();
                    $('#bedsForm')[0].reset();
                    $('#bedContainer .bed-entry').not(':first').remove();            
                    var $firstBedEntry = $('#bedContainer .bed-entry').first();
                    $firstBedEntry.find('input').val('');
                    $firstBedEntry.find('select').val('');
                    $firstBedEntry.find('select').removeData('allOptions');
                    
                    // Update remove button visibility after reset
                    updateRemoveButtonVisibility();

                    Swal.fire({
                        title: 'Success',
                        text: 'All beds inserted successfully.',
                        icon: 'success'
                    }).then(() => {
                             location.reload(); // Refresh the page after OK is clicked
                        });
                }
            },
            error: function (xhr, status, error) {
                console.error('Save error:', error);
            }
        });
    }

    function editBeds(bedId, orgId, floor, ward, roomType, room, bedNo, bedName, type, price, id) {
        $("#bedId").val(bedId);
        
        // Set organization first
        $("#organization_" + id).val(orgId);
        
        // Load floors for the organization
        getFloors(id);
        getBedType(id);
        getBedNumber(id);

        // Chain the selections with proper delays
        setTimeout(function () {
            $("#floor_" + id).val(floor);
            getWards(id);

            setTimeout(function () {
                $("#ward_" + id).val(ward);
                loadRoomTypes(id);

                setTimeout(function () {
                    $("#room_type_" + id).val(roomType);
                    getRooms(id);

                    setTimeout(function () {
                        $("#room_" + id).val(room);

                        setTimeout(function () {
                            // Handle bed number selection
                            const $bedSelect = $("#bedNum");
                            
                            // Check if the bed number option exists
                            let bedExists = $bedSelect.find("option[value='" + bedNo + "']").length > 0;
                            
                            if (!bedExists) {
                                // Add the bed number temporarily
                                $bedSelect.append(new Option(bedName, bedNo));
                            }
                            
                            $bedSelect.val(bedNo);

                            setTimeout(function () {
                                $("#types").val(type);
                                $("#bprice").val(price);
                            }, 200);

                        }, 300);

                    }, 300);
                    
                }, 300);

            }, 300);

        }, 300);
    }

    function updateBeds(id) {
        var bedId = $("#bedId").val();
        var orgId = $("#organization_" + id).val() || "<?php echo $SessionOrgId; ?>";
        var floor = $("#floor_"  + id).val();
        var ward = $("#ward_" + id).val();
        var roomType = $("#room_type_" + id).val();
        var room = $("#room_" + id).val();
        var bed = $("#bedNum").val();
        var type = $("#types").val();
        var price = $("#bprice").val();
        
        if (orgId === "") {
            Swal.fire({
                title: 'Error',
                text: 'Please select an organization.',
                icon: 'error'
            });
            return;
        }
        if (floor === "") {
            Swal.fire({
                title: 'Error',
                text: 'Please select the floor.',
                icon: 'error'
            });
            return;
        }
        if (ward === "") {
            Swal.fire({
                title: 'Error',
                text: 'Please select the ward.',
                icon: 'error'
            });
            return;
        }
        if (roomType === "") {
            Swal.fire({
                title: 'Error',
                text: 'Please select the room type.',
                icon: 'error'
            });
            return;
        }
        if (room === "") {
            Swal.fire({
                title: 'Error',
                text: 'Please select room number.',
                icon: 'error'
            });
            return;
        }
        if (bed === "") {
            Swal.fire({
                title: 'Error',
                text: 'Please enter bed number.',
                icon: 'error'
            });
            return;
        }
        if (type === "") {
            Swal.fire({
                title: 'Error',
                text: 'Please select bed type.',
                icon: 'error'
            });
            return;
        }
        if (price === "") {
            Swal.fire({
                title: 'Error',
                text: 'Please enter price.',
                icon: 'error'
            });
            return;
        }

        $.ajax({
            url: 'ajax/inpBeds/updateBeds.php',
            method: 'POST',
            data: {
                bedId: bedId,
                orgId: orgId,
                floor: floor,
                ward: ward,
                room: room,
                roomType: roomType,
                bed: bed,
                type: type,
                price: price,
            },
            dataType: 'json',
            success: function(response) {
                Swal.fire({
                    title: 'Success',
                    text: response.message,
                    icon: 'success'
                }).then(() => {
                             location.reload(); // Refresh the page after OK is clicked
                        });
                getBedsTable();
                $('#updateForm')[0].reset();                
                $('#exampleModal').modal('hide');
                clearBedsForm();
            },
            error: function(xhr, status, error) {
                Swal.fire({
                    title: 'Error',
                    text: 'Something went wrong. Please try again later.',
                    icon: 'error'
                });
            }
        })
    }

    function deleteBed(bedId) {
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {                
                var callType = 'del';
                $.ajax({
                    url: 'ajax/inpBeds/updateBeds.php',
                    method: 'POST',
                    data: {
                        bedId: bedId,
                        callType: callType,
                    },
                    dataType: 'json',
                    success: function(response) {
                        Swal.fire({
                            title: 'Deleted!',
                            text: response.message,
                            icon: 'success'
                        }).then(() => {
                             location.reload(); // Refresh the page after OK is clicked
                        });
                        getBedsTable();
                    },
                    error: function(xhr, status, error) {                        
                        Swal.fire({
                            title: 'Error!',
                            text: 'Something went wrong. Please try again later.',
                            icon: 'error'
                        });
                    }
                });
            }
        });
    }

    function clearBedsForm() {        
        $("#organization_2").val('');
        $("#floor_2").html('<option value="">Select Floor</option>');
        $("#ward_2").html('<option value="">Select Ward Number</option>');
        $("#room_type_2").html('<option value="">Select Room Type</option>');
        $("#room_2").html('<option value="">Select Room Number</option>');
        $("#bedNum").html('<option value="">Select Bed Number</option>');
        $("#types").html('<option value="">Select Bed Type</option>');
        $("#bprice").val('');
        $("#bedId").val('');
    }
</script>
