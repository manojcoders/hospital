
<?php
require_once("ajax/header.php");
?>
<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.dataTables.min.css">
<!-- jQuery and DataTables JS -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.flash.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>

<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>
<style>
    .btn-group, .btn-group-vertical {
    position: relative;
    display: -webkit-inline-box;
    display: -ms-inline-flexbox;
    display: inline-flex;
    vertical-align: middle;
    margin-top:20px; 
};
</style>
<div class="main-content">
    <section class="section">
        <ul class="breadcrumb breadcrumb-style ">
            <li class="breadcrumb-item">
              <h4 class="page-title m-b-0">Procedures</h4>
            </li>
            <li class="breadcrumb-item">
                <a href="dashboard.php">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-home">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                        <polyline points="9 22 9 12 15 12 15 22"></polyline>
                    </svg>
                </a>
            </li>
            <li class="breadcrumb-item">Service Management</li>
            <li class="breadcrumb-item">Add & Modify Procedures</li>
        </ul>
        <div class="col-12 col-md-12 col-lg-12">
            <div class="card">
                <div class="card-header"><h4>Procedures</h4></div>
                <form method="POST" id="ProcedureFormId" action="">
                 <input type="hidden" name="procedure_id" id="procedure_id" value="">
 <div class="card-body">
                        <div class="row">
                            <?php
                            $SessionUserId = $_SESSION['security_id'];
                            $SessionRoleId = $_SESSION['role_id'];
                            $SessionOrgId = $_SESSION['org_id'];
                            if ($SessionUserId == "1" && $SessionRoleId == "1") {
                            ?>
                            <div class="form-group col-lg-4 col-sm-12">
                                <label>Organization <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-buildings-fill"></i></span>
                                    <select class="form-control form-select" name="organization_id" id="organization_id" required>
                                        <option value="">Select Organization</option>
                                        <?php
                                        $orgQuery = mysqli_query($conn, "SELECT org_id, organization_name FROM organization WHERE status='1' ORDER BY organization_name ASC");
                                        while ($org = mysqli_fetch_object($orgQuery)) {
                                            echo "<option value='{$org->org_id}'>{$org->organization_name}</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <?php } else { ?>
                                <input type="hidden" name="organization_id" id="organization_id" value="<?= $SessionOrgId ?>">
                            <?php } ?>
                            <div class="form-group col-lg-4 col-sm-12">
                                <label>Procedure Name <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-briefcase-fill"></i></span>
                                    <input type="text" class="form-control" name="procedure_name" id="procedure_name" required >
                                </div>
                            </div>
                            <div class="form-group col-lg-4 col-sm-12">
                                <label>Procedure Type <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-card-list"></i></span>
                                    <select class="form-control form-select" name="procedure_type" id="procedure_type" required>
                                    <option value="">Select Type</option>
                                        <?php
                                        $typeQuery = mysqli_query($conn, "SELECT procedure_type_id, procedure_type_name FROM inp_procedure_type WHERE status = 1");
                                        while ($type = mysqli_fetch_assoc($typeQuery)) {
                                            echo "<option value='{$type['procedure_type_id']}'>{$type['procedure_type_name']}</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group col-lg-4 col-sm-12">
                                <label>Duration Per Day <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-clock-fill"></i></span>
                                    <input type="text" class="form-control" name="procedure_duration" id="procedure_duration" required>
                                    <span class="input-group-text">Hours</span>
                                </div>
                            </div>

                            <div class="form-group col-lg-4 col-sm-12">
                                <label>Procedure Cost <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-currency-rupee"></i></span>
                                    <input type="number" class="form-control" name="procedure_cost" id="procedure_cost" required step="0.001" min="0">
                                </div>
                            </div>
                            <div class="form-group col-lg-8 col-sm-12">
                                <label>Description</label>
                                <textarea class="form-control" name="description" id="description" rows="3"></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer text-center">
                        <button class="btn btn-primary" type="submit" id="saveProcedure">Submit</button>
                    </div>
                </form>
            </div>

            <div class="card">
                <div class="card-header"><h4>Procedure List</h4></div>
                <div class="card-body">
                    <div class="table-responsive" id="procedureListContainer">
                    <div id="showProceduresData"></div>
                    </div>
                </div>
            </div>
        </div>

        <form action="" method="POST" id="deleteProcedureForm">
            <input type="hidden" name="delete_procedure_id" id="delete_procedure_id">
        </form>
    </section>
</div>

<?php require_once("ajax/footer.php") ?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/bbbootstrap/libraries@main/choices.min.css">
<script src="https://cdn.jsdelivr.net/gh/bbbootstrap/libraries@main/choices.min.js"></script>
<script>
    
$(function () {
    // $("#procedure_name").keypress(function (e) {
    //     var keyCode = e.keyCode || e.which;
    //     $("#nameId").html("");
    //     var regex = /^[A-Za-z ]+$/;
    //     var isValid = regex.test(String.fromCharCode(keyCode));
    //     if (!isValid) {
    //         $("#nameId").html("Only Alphabets Allowed.");
    //     }
    //     return isValid;
    // });
    // $("#procedure_name").keyup(function () {
    //     var name = $(this).val();
    //     if (!name.trim()) {
    //         $(this).val('');
    //     }
    // });
    // $("#procedure_name").on("paste", function (e) {
    //     var pasted = e.originalEvent.clipboardData.getData("text/plain");
    //     var cleaned = pasted.replace(/[^A-Za-z ]/g, "");
    //     document.execCommand("insertText", false, cleaned);
    //     e.preventDefault();
    // });

    $("#procedure_duration").on("input", function () {
        this.value = this.value.replace(/[^0-9]/g, '');
    });

    $("#procedure_duration").on("paste", function (e) {
        var pasted = e.originalEvent.clipboardData.getData("text/plain");
        var cleaned = pasted.replace(/[^0-9]/g, "");
        document.execCommand("insertText", false, cleaned);
        e.preventDefault();
    });


    $(document).ready(function () {
        GetProcedures();
        getprocedureTypes();
        $("#organization_id").on("change", function () {
           getprocedureTypes();
        });
    });
    var org_id = '<?= $SessionOrgId ?>';

    function getprocedureTypes() {
        var org_id = $("#organization_id").val();
        if (org_id) {
            $.ajax({   
                url: 'ajax/inpprocedures/get_procedure_types_by_org.php',
                type: 'POST',
                data: { org_id: org_id },       
                success: function (data) {
                    $("#procedure_type").html(data);
                },
                error: function (err) {
                    console.log(err);   
                }
            });
        } else {
            $("#procedure_type").html('<option value="">Select Type</option>');
        }
    }
    function GetProcedures() {
        $.ajax({
            url: 'ajax/inpprocedures/getprocedures.php',
            type: 'GET',
            success: function (data) {
                if (data) {
                    $("#showProceduresData").html(data);
                    document.getElementById("ProcedureFormId").reset();

                    var buttons_array = [0, 1, 2, 3];
                    if (org_id == "0") {
                        buttons_array = [0, 1, 2, 3, 4];
                    }
                    var table = $("#tableExportProcedure").DataTable({
                        retrieve: true,
                    dom: '<"row"<"col-md-6"l><"col-md-6 text-end">>Bfrtip',
                        buttons: [
                            {
                                extend: 'copy',
                                exportOptions: { columns: buttons_array },
                            },
                            {
                                extend: 'excel',
                                exportOptions: { columns: buttons_array },
                            },
                            {
                                extend: 'csv',
                                exportOptions: { columns: buttons_array },
                            },
                            {
                                extend: 'pdf',
                                exportOptions: { columns: buttons_array },
                            },
                            {
                                extend: 'print',
                                exportOptions: { columns: buttons_array },
                            },
                        ],
                    });
                    table.buttons().container().appendTo('#procedureExportButtons');
                }
            },
            error: function (err) {
                console.log(err);
            }
        });
    }



    $("#ProcedureFormId").submit(function (event) {
        event.preventDefault();
        let procedure_id = $("#procedure_id").val();
        let procedure_name = $("#procedure_name").val();
        let procedure_type = $("#procedure_type").val();
        let procedure_duration = $("#procedure_duration").val();
        let procedure_cost = $("#procedure_cost").val();
        let description = $("#description").val();
        let organization_id = $("#organization_id").val();
        if (!procedure_name || !procedure_duration || !procedure_type) {
                    swal('', "Please fill in all required fields", 'warning');
                    return false;
                }
        $.ajax({
            url: 'ajax/inpprocedures/addprocedure.php',
            type: 'POST',
            data: {
                'procedure_id': procedure_id,
                'procedure_name': procedure_name,
                'procedure_duration': procedure_duration,
                'procedure_type': procedure_type,
                'procedure_cost': procedure_cost,
                'description': description,
                'organization_id': organization_id,

            },
            success: function (data) {
                if (data == 1) {
                    swal('', "Procedure Added Successfully", 'success');
                    $("#procedure_id").val('');
                    GetProcedures();
                } else if (data == 2) {
                    swal('', "Procedure Updated Successfully", 'success');
                    $("#procedure_id").val('');
                    GetProcedures();
                } else if (data == 3) {
                    swal('', "Procedure Name Already Exists!", 'warning');
                } else {
                    swal('', 'Error. Please try again', 'error');
                }
            },
            error: function (err) {
                console.log(err);
            }
        });
    });


//    console.log("Procedure Type:", procedure_type);
   window.editProcedure = function (
        procedure_id,
        procedure_name,
        procedure_duration,
        procedure_type,
        organization_id,
        procedure_cost,        
        description            
    ) {
            $("#procedure_id").val(procedure_id);
            $("#procedure_name").val(procedure_name);
            $("#procedure_duration").val(procedure_duration);
            $("#organization_id").val(organization_id);
            $("#procedure_cost").val(procedure_cost);     
            $("#description").val(description);             

            getprocedureTypes();
            setTimeout(function () {
                $("#procedure_type").val(procedure_type);
            }, 100);
    };

window.deleteProcedure = function(procedure_id, procedure_name) {
    console.log("Attempting to delete ID:", procedure_id);
    swal({
        title: "Are you sure?",
        text: `Do you want to delete record?`,
        icon: "warning",
        buttons: true,
        dangerMode: true,
    }).then((willDelete) => {
        if (willDelete) {
            $.ajax({
                url: 'ajax/inpprocedures/deleteprocedure.php',
                type: 'POST',
                data: { 'procedure_id': procedure_id },
               success: function (data) {
    console.log("Delete AJAX response:", data); 
    if (data == 1) {
        swal('', "Procedure Deleted Successfully", 'success');
        GetProcedures();
    } else {
        swal('', data, 'error');
    }
},
error: function (err) {
     console.log(err);
                }
            });
        }
    });
};
});

</script>