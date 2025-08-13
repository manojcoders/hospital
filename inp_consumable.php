<?php
require_once("ajax/header.php");
?>

<style>
    .btn-group,
    .btn-group-vertical {
        position: relative;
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
        <!-- Breadcrumb -->
        <ul class="breadcrumb breadcrumb-style">
            <li class="breadcrumb-item">
                <h4 class="page-title m-b-0">Consumables IP Menus</h4>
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
            <div class="tabs">
                <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                    <li class="nav-item">
                        <input class="nav-link active" id="pills-package-tab" data-bs-toggle="pill"
                            data-bs-target="#pills-package" type="button" role="tab"
                            value="Add Consumables Type ">
                    </li>
                    <li class="nav-item">
                        <input class="nav-link" id="pills-scheme-tab" data-bs-toggle="pill"
                            data-bs-target="#pills-scheme" type="button" role="tab"
                            value="Add Consumables Name ">
                    </li>
                    <li class="nav-item">
                        <input class="nav-link" id="pills-facilities-tab" data-bs-toggle="pill"
                            data-bs-target="#pills-facilities" type="button" role="tab"
                            value="Add Consumables Stock ">
                    </li>
                </ul>
            </div>

            <div class="tab-content" id="pills-tabContent">
                <!-- TAB 1: Stock Entry -->
                <div class="tab-pane fade show active" id="pills-package" role="tabpanel">
                    <div class="card">
                        <div class="card-header">
                            <h4>Consumables Type Entry</h4>
                        </div>
                        <form method="POST" id="consumblesform" action="" enctype="multipart/form-data">
                            <input type="hidden" name="item_type_id" id="item_type_id">
                            <div class="card-body">
                                <div class="row">
                                   <?php if ($SessionUserId == "1" && $SessionRoleId == "1") { ?>
                                            <div class="form-group col-lg-6 col-sm-12">
                                                <label for="org_id">Organization <span class="text-danger">*</span></label>
                                                <select class="form-control form-select" name="org_id" id="org_id" required>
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
                                            <input type="hidden" name="org_id" id="org_id" value="<?= $SessionOrgId ?>">
                                        <?php } ?>
                                    <div class="form-group col-lg-6 col-sm-12">
                                        <label>Consumables Type <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="item_type" id="item_type" placeholder="Type">
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer text-center">
                                <button type="submit" class="btn btn-primary">Submit</button>
                            </div>
                        </form>
                    </div>

                    <div class="card">
                        <div class="card-header"><h4>Consumables Types</h4></div>
                        <div class="card-body" id="showType">
                            <div class="table-responsive">
                                <!-- Table loaded via AJAX -->
                            </div>
                        </div>
                    </div>
                </div>

                <!-- TAB 2: Used Entry -->
                <div class="tab-pane fade" id="pills-scheme" role="tabpanel">
                    <div class="card">
                        <div class="card-header">
                            <h4>Consumables Used Entry</h4>
                        </div>
                        <form method="POST" action=""id="Nameid" enctype="multipart/form-data">
                             <input type="hidden" name="item_name_id" id="item_name_id">
                            <div class="card-body">
                                <div class="row">
                                    <?php if ($SessionUserId == "1" && $SessionRoleId == "1") { ?>
                                            <div class="form-group col-lg-6 col-sm-12">
                                                <label for="org_id">Organization <span class="text-danger">*</span></label>
                                                <select class="form-control form-select" name="org_id" id="org_id" required>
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
                                            <input type="hidden" name="org_id" id="org_id" value="<?= $SessionOrgId ?>">
                                        <?php } ?>
                                        <div class="form-group col-lg-6 col-sm-12">
                                            <label>Consumables Type <span class="text-danger">*</span></label>
                                            <select name="item_type_id_name" id="item_type_id_name" class="form-control form-select" required>
                                                <!-- Options will be loaded via AJAX -->
                                            </select>
                                        </div>

                                    <div class="form-group col-lg-6 col-sm-12">
                                        <label>Item Name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="item_name" id="item_name" placeholder="Name">
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer text-center">
                                <button type="submit" class="btn btn-primary">Submit</button>
                            </div>
                        </form>
                    </div>

                    <div class="card">
                        <div class="card-header"><h4>Used Consumables</h4></div>
                        <div class="card-body"id="datashow">
                            <div class="table-responsive">
                                <!-- Table loaded via AJAX -->
                            </div>
                        </div>
                    </div>
                </div>

                <!-- TAB 3: Reports -->
                <div class="tab-pane fade" id="pills-facilities" role="tabpanel">
                    <div class="card">
                        <div class="card-header">
                            <h4>Consumables Stock Reports</h4>
                        </div>
                        <form method="POST" id="ProcedureTypeForm" action="" enctype="multipart/form-data">
                            <input type="hidden" name="id" id="id">
                            <div class="card-body">
                                <div class="row">
                                    <?php if ($SessionUserId == "1" && $SessionRoleId == "1") { ?>
                                            <div class="form-group col-lg-6 col-sm-12">
                                                <label for="org_id">Organization <span class="text-danger">*</span></label>
                                                <select class="form-control form-select" name="org_id" id="org_id" required>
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
                                            <input type="hidden" name="org_id" id="org_id" value="<?= $SessionOrgId ?>">
                                        <?php } ?>

                                     <div class="form-group col-lg-4 col-sm-12">
                                        <label>Item Type <span class="text-danger">*</span></label>
                                        <select class="form-control" name="item_type_value" id="item_type_value">
                                            <option value="">Select Type</option>
                                        </select>
                                    </div>

                                    <div class="form-group col-lg-4 col-sm-12">
                                        <label>Item Name <span class="text-danger">*</span></label>
                                        <select class="form-control" name="item_type_name" id="item_type_name">
                                            <option value="">Select Procedure Name</option>
                                        </select>
                                    </div>


                                    <div class="form-group col-lg-4 col-sm-12">
                                        <label>Quantity Inducted <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="inducted_quatity" id="inducted_quatity" placeholder="Enter Quantity Used">
                                    </div>

                                  
                                    
                                </div>
                            </div>

                            <div class="card-footer text-center">
                                <button type="submit" class="btn btn-primary">Submit</button>
                            </div>
                        </form>
                    </div>

                    <div class="card">
                        <div class="card-header"><h4>Consumables Stock</h4></div>
                        <div class="card-body"id="Stock">
                            <div class="table-responsive">
                                <!-- Table loaded via AJAX -->
                            </div>
                        </div>
                    </div>
                </div>
                <!-- End tab-content -->
                
        
        </div>
        
    </section>
</div>

<?php require_once("ajax/footer.php"); ?>

<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.17.1/moment.min.js"></script>
<script>

  $(document).ready(function() {
        GetType();
        GetNameType();
         loadItemTypesDropdown();
        loadItemTypesDropdowns();
          
         loadItemTypesNamesDropdown();
         GetStock();
    }); 

 $("#consumblesform").on("submit", function(e) {
    e.preventDefault();

    var formData = new FormData(this);
    console.log("item_type_id:", formData.get("item_type_id"));

    $.ajax({
        url: 'ajax/consumables/insert.php',
        type: 'POST',
        data: formData,
        contentType: false,
        processData: false,
        success: function(response) {
            console.log("Server response:", response); // Log here

            if (response == 1) {
                swal('', 'Item Type added successfully.', 'success');
                $('#consumblesform')[0].reset();
                 GetType();
              loadItemTypesDropdown() ;

                // GetPackageType();
            } else if (response == 2) {
                swal('', 'Item Type updated successfully.', 'success');
                $('#consumblesform')[0].reset();
                GetType()
                // GetPackageType();
            } else if (response == 3) {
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
function editItemType (item_type_id , item_type,org_id){
     window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });

      $('#item_type_id').val(item_type_id);
        $('#item_type').val(item_type);
        if ($("#organizations_scheme").length > 0) {
            $("#organizations_scheme").val(org_id);
        } else {
            $("#organizations").val(org_id);
        }    
}
function editItemNames(item_name_id, item_type_id, item_name, org_id) {
    // Smooth scroll to top
    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });

    // Set values
    $('#item_name_id').val(item_name_id);
    console.log(item_type_id);
    $('#item_type_id_name').val(item_type_id).trigger('change');
    $('#item_name').val(item_name);

    // Set org_id based on available input ID
    if ($("#organizations_scheme").length > 0) {
        $("#organizations_scheme").val(org_id);
    } else if ($("#organizations").length > 0) {
        $("#organizations").val(org_id);
    }
}
 function editItemNamesType (id,item_type_id,item_name_id,inducted_quatity) {

    window.scroll({
        top:0,
        behavior:'smooth'
    });

    $('#id').val(id);
    $('#item_type_value').val(item_type_id).trigger('change');
    $('#item_type_name').val(item_name_id).trigger('change');

    $('#inducted_quatity').val(inducted_quatity);
        // Set org_id based on available input ID
    if ($("#organizations_scheme").length > 0) {
        $("#organizations_scheme").val(org_id);
    } else if ($("#organizations").length > 0) {
        $("#organizations").val(org_id);
    }
 }


 function GetType() {
        var org_id = '<?= $SessionOrgId ?>';

        $.ajax({
            url: 'ajax/consumables/gettype.php',
            type: 'GET',
            success: function(data) {
                $("#showType").html(data);
                document.getElementById("consumblesform").reset();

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

   function deleteItemType(item_type_id, item_type) {
        swal({
            title: `Are you sure you want to delete`,
            icon: "warning",
            buttons: true,
            dangerMode: true,
        }).then((willDelete) => {
            if (willDelete) {
                $.ajax({
                    url: 'ajax/consumables/deletetype.php',
                    type: 'POST',
                    data: {
                        item_type_id: item_type_id
                    },
                    success: function(response) {
                        swal('', ' Type deleted successfully', 'success');
                         GetType()
                      
                    },
                    error: function() {
                        swal('', 'Error deleting  type.', 'error');
                    }
                });
            }
        });
    }
    function loadItemTypesDropdown() {
    $.ajax({
        url: 'ajax/consumables/gettypedata.php',
        type: 'GET',
        success: function (data) {
            $("#item_type_id_name").html(data);
              
        },
        error: function () {
            $("#item_type_id_name").html('<option value="">Failed to load types</option>');
           
          
        }
    });
}

 $("#Nameid").on("submit", function(e) {
    e.preventDefault();

    var formData = new FormData(this);
   

    $.ajax({
        url: 'ajax/consumables/insertname.php',
        type: 'POST',
        data: formData,
        contentType: false,
        processData: false,
        success: function(response) {
            console.log("Server response:", response); // Log here

            if (response == 1) {
                swal('', 'Item Type added successfully.', 'success');
                $('#Nameid')[0].reset();
                 GetNameType();
                 loadItemTypesDropdowns();
                 loadItemTypesNamesDropdown();
                 
                // GetPackageType();
            } else if (response == 2) {
                swal('', 'Item Type updated successfully.', 'success');
                $('#Nameid')[0].reset();
                GetNameType()
                // GetPackageType();
            } else if (response == 3) {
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


function GetNameType() {
        var org_id = '<?= $SessionOrgId ?>';

        $.ajax({
            url: 'ajax/consumables/getname.php',
            type: 'GET',
            success: function(data) {
                $("#datashow").html(data);
                document.getElementById("Nameid").reset();

                var buttons_array = [0, 1, 2];
                if (org_id == "0") buttons_array = [0, 1, 2, 3];

                $("#tableexport2").dataTable({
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
function deleteItemNames(item_name_id, item_name) {
        swal({
            title: `Are you sure you want to delete`,
            icon: "warning",
            buttons: true,
            dangerMode: true,
        }).then((willDelete) => {
            if (willDelete) {
                $.ajax({
                    url: 'ajax/consumables/deletename.php',
                    type: 'POST',
                    data: {
                        item_name_id: item_name_id
                    },
                    success: function(response) {
                        swal('', ' Type deleted successfully', 'success');
                      GetNameType()
                    },
                    error: function() {
                        swal('', 'Error deleting  type.', 'error');
                    }
                });
            }
        });
    }
   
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
$("#ProcedureTypeForm").on("submit", function(e) {
    e.preventDefault();

    var formData = new FormData(this);
   

    $.ajax({
        url: 'ajax/consumables/insertstock.php',
        type: 'POST',
        data: formData,
        contentType: false,
        processData: false,
        success: function(response) {
            console.log("Server response:", response); // Log here

            if (response == 1) {
                swal('', 'Item Type added successfully.', 'success');
                $('#ProcedureTypeForm')[0].reset();
                 
              GetStock()
                // GetPackageType();
            } else if (response == 2) {
                swal('', 'Item Type updated successfully.', 'success');
                $('#ProcedureTypeForm')[0].reset();
                 GetStock()
                // GetPackageType();
            } else if (response == 3) {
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


function GetStock() {
        var org_id = '<?= $SessionOrgId ?>';

        $.ajax({
            url: 'ajax/consumables/getstock.php',
            type: 'GET',
            success: function(data) {
                $("#Stock").html(data);
                document.getElementById("ProcedureTypeForm").reset();

                var buttons_array = [0, 1, 2];
                if (org_id == "0") buttons_array = [0, 1, 2, 3];

                $("#tableexport3").dataTable({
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
    function deleteItemNamesType(id, item_type_value) {
        swal({
            title: `Are you sure you want to delete`,
            icon: "warning",
            buttons: true,
            dangerMode: true,
        }).then((willDelete) => {
            if (willDelete) {
                $.ajax({
                    url: 'ajax/consumables/deletestock.php',
                    type: 'POST',
                    data: {
                        id: id
                    },
                    success: function(response) {
                        swal('', ' Type deleted successfully', 'success');
                         GetStock() 
                        
                    },
                    error: function() {
                        swal('', 'Error deleting  type.', 'error');
                    }
                });
            }
        });
    }

</script>
