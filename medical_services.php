<?php require_once("ajax/header.php");?>
<!-- CSS Libraries -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.dataTables.min.css">
<!-- JS Libraries -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- Custom Styles -->
<style>  
    .btn-group, .btn-group-vertical { margin-top: 20px; }
    .card-body .row > .form-group { margin-bottom: 1.25rem; }
    label { font-weight: 600; }
    .dt-button {
        font-size: 1.1rem;
        padding: 10px 18px;
        margin-right: 8px;
 } 
    div.top {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 5px;
    }
.editBtn, .deleteBtn {
    background: none;
    border: none;
    padding: 0;
    box-shadow: none;
    outline: none;
    cursor: pointer;
}
.editBtn i {
    color: #4a5cff; 
}

.deleteBtn i {
    color: #ff5e57; 
}
</style>
<div class="main-content">
    <section class="section">
        <ul class="breadcrumb breadcrumb-style">
            <li class="breadcrumb-item">
                <h4 class="page-title m-b-0">Medical Services</h4>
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
            <li class="breadcrumb-item">Medical Services</li>
            <li class="breadcrumb-item">Add & Modify Medical Services</li>
        </ul>
        <div class="col-12">
            <div class="card">
                <div class="card-header"><h4>Medical Services</h4></div>
             <form method="POST" id="ServiceFormId" autocomplete="off">
    <input type="hidden" name="medical_service_id" id="medical_service_id" value="">
    <div class="card-body">
        <div class="row">
          <?php if ($SessionUserId == "1" && $SessionRoleId == "1") { ?>
    <!-- Show org_id select for super admin -->
     <div class="form-group col-lg-4 col-sm-12">
        <label for="org_id">Organization <span class="text-danger">*</span></label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-buildings-fill"></i></span>
            <select id="org_id" name="org_id" class="form-control">
                <option value="">Select Organization</option>
                <?php
                $GetOrganization = mysqli_query($conn, "SELECT org_id, organization_name FROM organization WHERE status='1' ORDER BY org_id ASC");
                while ($ResOrganization = mysqli_fetch_object($GetOrganization)) {
                    echo "<option value='{$ResOrganization->org_id}'>{$ResOrganization->organization_name}</option>";
                }
                ?>
            </select>
        </div>
    </div>
<?php } else { ?>
    <!-- Hidden input for non-super admins -->
    <input type="hidden" id="org_id" name="org_id" value="<?= htmlspecialchars($SessionOrgId) ?>">
<?php } ?>
       <div class="form-group col-lg-4 col-sm-12">
                <label for="med_service_name">Medical Service Name <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="med_service_name" id="med_service_name" required>
            </div>
         <div class="form-group col-lg-4 col-sm-12">
                <label for="med_service_code">Medical Service Code <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="med_service_code" id="med_service_code" required>
            </div>
          <div class="form-group col-lg-4 col-sm-12">
                <label for="med_service_category">Medical Service Category <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="med_service_category" id="med_service_category" required>
            </div>
          <div class="form-group col-lg-4 col-sm-12">
                <label for="dept_id">Department <span class="text-danger">*</span></label>
                <select class="form-control" name="dept_id" id="dept_id" required>
                    <option value="">Select Department</option>
                    <?php
                    $deptQuery = ($SessionUserId == "1" && $SessionRoleId == "1") ?
                        "SELECT * FROM department WHERE status='1'" :
                        "SELECT * FROM department WHERE status='1' AND org_id='$SessionOrgId'";
                    $getDepartments = mysqli_query($conn, $deptQuery);
                    while ($dept = mysqli_fetch_object($getDepartments)) {
                        echo "<option value='{$dept->dept_id}'>{$dept->departmentName}</option>";
                    }
                    ?>
                </select>
            </div>

           <div class="form-group col-lg-4 col-sm-12">
                <label for="charges">Charges <span class="text-danger">*</span></label>
                <input type="number" class="form-control" name="charges" id="charges" step="0.01" required oninput="calculatetotalprice()">
            </div>
<div class="form-group col-lg-4 col-sm-12">
                <label for="gst">GST (%) <span class="text-danger">*</span></label>
                <input type="number" class="form-control" name="gst" id="gst" step="0.01" value="0" required oninput="calculatetotalprice()">
            </div>
<div class="form-group col-lg-4 col-sm-12">
                <label for="final_charges">Final Charges <span class="text-danger">*</span></label>
                <input type="number" class="form-control" name="final_charges" id="final_charges" step="0.01" readonly required>
            </div>
<div class="form-group col-lg-4 col-sm-12">
                <label for="description">Description</label>
                <textarea class="form-control" name="description" id="description" rows="4" placeholder="Enter description here..."></textarea>
            </div>
        </div>
        <div class="card-footer text-center">
            <button type="submit" class="btn btn-primary" id="saveData">Submit</button>
        </div>
    </div>
</form>
 </div>
 </div>
 <div class="card">
            <div class="card-header">
                <h4>Medical Services List</h4>
            </div>
            <div class="card-body" id="showMenusData">
                <div class="col-12 col-md-12 table-responsive">
                    <table id="medServiceTable" class="table" width="100%">
                        <thead>
    <tr>
        <th>S.No</th>
        <?php if ($SessionUserId == "1" && $SessionRoleId == "1") { ?>
            <th>Organization</th>
        <?php } ?>
        <th>Medical Service Name</th>
        <th>Charges</th>
        <th>GST</th>
        <th>Final Charges</th>
        <th>Actions</th>
    </tr>
</thead>
<tbody></tbody>
</table>
</div>
</div>
</div>
<form action="" method="POST" id="deleteFormId">
<input type="hidden" name="deleteID" id="deleteID" value="">
</form>
</section>
</div>
<?php require_once("ajax/footer.php") ?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/bbbootstrap/libraries@main/choices.min.css">
<script src="https://cdn.jsdelivr.net/gh/bbbootstrap/libraries@main/choices.min.js"></script>
<script>

function calculatetotalprice() {
    var charges = parseFloat($('#charges').val()) || 0;
    var gst = parseFloat($('#gst').val()) || 0;

    if (charges <= 0) {
        Swal.fire({
            icon: 'warning',
            title: 'Invalid Charges',
            text: 'Charges must be greater than 0.',
        });
        $('#final_charges').val('');
        return;
    }

    var final = charges + (charges * gst / 100);
    $('#final_charges').val(final.toFixed(2));
}

const isSuperAdmin = <?= ($SessionUserId == "1" && $SessionRoleId == "1") ? 'true' : 'false' ?>;
function loadTable() {
    $.getJSON('ajax/inpmedservices/load_medical_services.php', function (response) {
        console.log("Medical Services Loaded:", response);
        if (Array.isArray(response.data)) {
            response.data.reverse();
        }
        let hasOrg = response.data.length > 0 && response.data[0].organization !== undefined;
        if ($.fn.DataTable.isDataTable('#medServiceTable')) {
            $('#medServiceTable').DataTable().destroy();
        }
        const columns = [
            { data: 'serial', title: "S.No" }
        ];
        if (isSuperAdmin && hasOrg) {
            columns.push({ data: 'organization', title: "Organization" });
        }
        columns.push(
            { data: 'name', title: "Medical Service Name" },
            { data: 'charges', title: "Charges" },
            { data: 'gst', title: "GST" },
            { data: 'final_charges', title: "Final Charges" },
            {
                data: 'actions',
                title: "Actions",
                orderable: false,
                searchable: false
            }
        );
        $('#medServiceTable').DataTable({
            data: response.data,
            columns: columns,
            // dom: '<"top"lB>rt<"bottom"ip><"clear">',
            dom:'<"row"<"col-md-6"l><"col-md-6 text-end">>Bfrtip',
            buttons: [
                { extend: 'copy', exportOptions: { columns: [0, 1, 2, 3, 4] } },
                { extend: 'excel', exportOptions: { columns: [0, 1, 2, 3, 4] } },
                { extend: 'csv', exportOptions: { columns: [0, 1, 2, 3, 4] } },
                { extend: 'pdf', exportOptions: { columns: [0, 1, 2, 3, 4] } },
                { extend: 'print', exportOptions: { columns: [0, 1, 2, 3, 4] } }
            ],
            language: {
                paginate: {
                    previous: 'Previous',
                    next: 'Next'
                }
            }
        });
    });
}
$(document).ready(function () {
    loadTable();
$('body').on('click', '.editBtn', function () {
    var id = $(this).data('id');
    console.log("Clicked edit for ID:", id);
    $.ajax({
        url: 'ajax/inpmedservices/get_med_service.php',
        type: 'GET',
        data: { id: id },
        dataType: 'json',
        success: function (data) {
            if (data.error) {
                Swal.fire('Error', data.error, 'error');
                return;
            }
            $('#medical_service_id').val(data.medical_service_id);
            $('#med_service_name').val(data.med_service_name);
            $('#med_service_code').val(data.med_service_code);
            $('#med_service_category').val(data.med_service_category);
            $('#charges').val(data.charges);
            $('#gst').val(data.gst);
            $('#final_charges').val(data.final_charges);
            $('#description').val(data.description);  
            window.editDeptId = data.dept_id;
           $('#org_id').val(data.org_id).trigger('change');
           $('html, body').animate({ scrollTop: 0 }, 'smooth');
        },
        error: function (xhr) {
            console.error(xhr.responseText);
            Swal.fire('Error', 'Failed to load record for editing.', 'error');
        }
    });
});
$('body').on('click', '.deleteBtn', function () {
        var id = $(this).data('id');
        Swal.fire({
            icon: 'warning',
            title: 'Confirm Delete?',
            text: "This action cannot be undone.",
            showCancelButton: true,
            confirmButtonText: 'Delete',
            cancelButtonText: 'Cancel'
        }).then(function (result) {
            if (result.isConfirmed) {
                $.ajax({
                    url: 'ajax/inpmedservices/delete_med_service.php',
                    type: 'POST',
                    data: { id: id },
                    dataType: 'json',
                    success: function (data) {
                        Swal.fire({
                            icon: data.status === 'success' ? 'success' : 'error',
                            title: data.status === 'success' ? 'Deleted!' : 'Error',
                            text: data.message
                        });
                        if (data.status === 'success') {
                            loadTable();
                        }
                    },
                    error: function () {
                        Swal.fire('Error', 'Failed to delete record.', 'error');
                    }
                });
            }
        });
    });
$('#ServiceFormId').on('submit', function (e) {
        e.preventDefault();
        var formData = new FormData(this);
        $.ajax({
            url: 'ajax/inpmedservices/medical_services_action.php',
            type: 'POST',
            data: formData,
            dataType: 'json',
            processData: false,
            contentType: false,
            success: function (data) {
                if (data.status === "success") {
                    Swal.fire('Success', data.message, 'success');
                    $('#ServiceFormId')[0].reset();
                    $('#medical_service_id').val('');
                    loadTable();
                } else {
                    Swal.fire('Error', data.message, 'error');
                }
            },
            error: function () {
                Swal.fire('Error', 'Failed to save medical service.', 'error');
            }
        });
    });
});
$('#org_id').on('change', function () {
    var orgId = $(this).val();
    if (orgId) {
        $.ajax({
            url: 'ajax/inpmedservices/get_departments_by_org.php',
            type: 'GET',
            data: { org_id: orgId },
            dataType: 'json',
            success: function (response) {
                $('#dept_id').empty().append('<option value="">Select Department</option>');
                $.each(response.departments, function (key, dept) {
                    $('#dept_id').append('<option value="' + dept.dept_id + '">' + dept.departmentName + '</option>');
                });

                if (window.editDeptId) {
                    $('#dept_id').val(window.editDeptId);
                    window.editDeptId = null;
                }
            }
        });
    } else {
        $('#dept_id').html('<option value="">Select Department</option>');
    }
});

</script>