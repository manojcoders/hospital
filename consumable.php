<?php
require_once("ajax/header.php");
?>

<div class="main-content">
    <section class="section">
        <!-- Breadcrumb -->
        <ul class="breadcrumb breadcrumb-style">
            <li class="breadcrumb-item">
                <h4 class="page-title m-b-0">Consumables IP</h4>
            </li>
            <li class="breadcrumb-item">
                <a href="dashboard.php">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        class="feather feather-home">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                        <polyline points="9 22 9 12 15 12 15 22"></polyline>
                    </svg>
                </a>
            </li>
            <li class="breadcrumb-item active">Consumables Menus</li>
            <li class="breadcrumb-item active">Add/Modify Consumables IP Menus</li>
        </ul>


         <div class="col-12 col-md-12 col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h4>Consumables Used</h4>
                </div>
                
                <form method="POST" id="stockinsert" action="" >
                    <input type="hidden" name="id" id="id" value="" >
                    <div class="card-body">
                        <?php
                        if ($SessionUserId == "1" && $SessionRoleId == "1") {
                        ?>

                            <div class="row">
                                <div class="row mb-lg-5 mb-sm-3">
                                    <div class="form-group col-lg-4 col-sm-12">
                                        <label for="Organization" class="Organization"> Organization <span class="text-danger">*</span></label>
                                        <select class="form-control form-select organizations " name="organizations" id="organizations">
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
                                        <label>Item Type <span class="text-danger">*</span></label>
                                        <select class="form-control" name="item_type_value" id="item_type_value">
                                            <option value="">Select Type</option>
                                        </select>
                                    </div>

                                    <div class="form-group col-lg-3 col-sm-12">
                                        <label>Item Name <span class="text-danger">*</span></label>
                                        <select class="form-control" name="item_type_name" id="item_type_name">
                                            <option value="">Select Procedure Name</option>
                                        </select>
                                    </div>
                              
                            <div class="form-group col-lg-3 col-sm-12">
                                <label for="quantity">Quantity<span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="quantity" id="quantity" placeholder="Quantity">
                            </div>
                            <!-- <input type="hidden" id="available_quantity" name="available_quantity" value="0"> -->

                             <div class="form-group col-lg-3 col-sm-12">
                                <label for="Ward">Ward <span class="text-danger">*</span></label>
                                <select class="form-control" name="ward" id="ward" required>
                                    <option value="">Select Ward Number</option>
                                    <!-- Options will be loaded dynamically via AJAX or server-side -->
                                </select>
                            </div>


                            <div class="form-group col-lg-3 col-sm-12">
                                <label for="date">Date<span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="date" name="date">
                           </div>
                             <div class="card-footer text-center">
                                <button type="submit" class="btn btn-primary">Submit</button>
                            </div>

                        </div>
                      </div>
                    </form>
                </div>
                    <div class="card">
                        <div class="card-header"><h4>Consumables Stock</h4></div>
                        <div class="card-body"id="showType">
                            <div class="table-responsive">
                                <!-- Table loaded via AJAX -->
                            </div>
                        </div>
                    </div>
                </div>
              </div>
           </section>
         </div>
                            

<?php require_once("ajax/footer.php"); ?>      
  
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.17.1/moment.min.js"></script>          
<script>

    $(document).ready(function() {
        loadItemTypesDropdowns();
        loadItemTypesNamesDropdown();
        loadWardDropdown();
        GetType();
    }); 

   function fetchAvailableQuantity() {
    const itemTypeId = $("#item_type_value").val();
    const itemNameId = $("#item_type_name").val();
    const orgId = $("#organizations").val();

    if (itemTypeId && itemNameId) {
        $.ajax({
            url: 'ajax/consumable_stock/fetech.php',
            type: 'POST',
            data: {
                item_type_id: itemTypeId,
                item_name_id: itemNameId,
                org_id: orgId
            },
            success: function(response) {
                // Expect numeric value like "100"
                $("#available_quantity").val(response);
                console.log("Available quantity:", response);
            },
            error: function(err) {
                console.log("Error fetching stock quantity", err);
                $("#available_quantity").val(0);
            }
        });
    }
}
function editConsumableUsed (item_used_id,used_on,ward_id,item_type_id,item_name_id,quantity_used) {

    window.scroll({
        top:0,
        behavior:'smooth'
    });

    $('#id').val(item_used_id);
    $('#item_type_value').val(item_type_id).trigger('change');
    $('#item_type_name').val(item_name_id).trigger('change');
    $('#date').val(used_on);
    $('#ward').val(ward_id);
    $('#quantity').val(quantity_used);

    
        // Set org_id based on available input ID
    if ($("#organizations_scheme").length > 0) {
        $("#organizations_scheme").val(org_id);
    } else if ($("#organizations").length > 0) {
        $("#organizations").val(org_id);
    }
 }
// Trigger it when either dropdown changes
$("#item_type_value, #item_type_name").on("change", fetchAvailableQuantity);

$("#stockinsert").on("submit", function(e) {
    e.preventDefault();

    // var availableQty = parseFloat($("#available_quantity").val()) || 0;
    // var enteredQty = parseFloat($("#quantity").val()) || 0;

    // if (enteredQty > availableQty) {
    //     swal('Quantity Exceeded', `You only have ${availableQty} available.`, 'warning');
    //     return false; // Stop submission
    // }

    var formData = new FormData(this);

    $.ajax({
        url: 'ajax/consumable_stock/insert.php',
        type: 'POST',
        data: formData,
        contentType: false,
        processData: false,
        success: function(response) {
            console.log("Server response:", response);

               if (response.startsWith("77|")) {
                    const parts = response.split("|");
                    swal('', parts[1] || 'Quantity Exceeded.', 'warning');
                    return;
                }

                if (response == "1") {
                    swal('', 'Item Type added successfully.', 'success');
                    $('#stockinsert')[0].reset();
                    GetType();
                    $("#available_quantity").val(0);
                } else if (response == "2") {
                    swal('', 'Item Type updated successfully.', 'success');
                    $('#stockinsert')[0].reset();
                    GetType();
                    $("#available_quantity").val(0);
                } else if (response == "3") {
                    swal('', 'Item Type already exists.', 'warning');
                } else {
                    swal('', 'Error occurred.', 'error');
                }


        },
        error: function(err) {
            console.log("AJAX error:", err);
            swal('', 'Something went wrong!', 'error');
        }
    });
});

function loadItemTypesDropdowns() {
    $.ajax({
        url: 'ajax/consumables/gettypedata.php',
        type: 'GET',
        success: function (data) {
            $("#item_type_value").html(data);
        },
        error: function () {
            $("#item_type_value").html('<option value="">Select Type</option>');
        }
    });
}

 function loadItemTypesNamesDropdown() {
    $.ajax({
        url: 'ajax/consumables/gettypename.php',
        type: 'GET',
        success: function (data) {
            $("#item_type_name").html(data);
        },
        error: function () {
            $("#item_type_name").html('<option value="">Select Procedure Name</option>');
        }
    });
}

function loadWardDropdown() {
    $.ajax({
        url: 'ajax/consumable_stock/ward.php',
        type: 'GET',
        success: function (data) {
            $("#ward").html(data);
        },
        error: function () {
            $("#ward").html('<option value="">Select Ward Number</option>');
        }
    });
}


function GetType() {
        var org_id = '<?= $SessionOrgId ?>';

        $.ajax({
            url: 'ajax/consumable_stock/getstock.php',
            type: 'GET',
            success: function(data) {
                $("#showType").html(data);
                document.getElementById("stockinsert").reset();

                var buttons_array = [0, 1, 2];
                if (org_id == "0") buttons_array = [0, 1, 2, 3];

                $("#tableexport1").dataTable({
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
            },
            error: function(err) {
                console.log(err);
            }
        });
    }
function deleteConsumableUsed(item_used_id) {
    swal({
        title: `Are you sure you want to delete?`,
        icon: "warning",
        buttons: true,
        dangerMode: true,
    }).then((willDelete) => {
        if (willDelete) {
            $.ajax({
                url: 'ajax/consumable_stock/delete.php',
                type: 'POST',
                data: {
                    item_used_id: item_used_id
                },
                success: function(response) {
                    if (response.trim() === 'success') {
                        swal('', 'Type deleted successfully.', 'success');
                        GetType(); // Call your refresh function
                    } else {
                        swal('', 'Deletion failed.', 'error');
                    }
                },
                error: function() {
                    swal('', 'Error deleting type.', 'error');
                }
            });
        }
    });
}



</script>

