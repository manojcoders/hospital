<?php
require_once("ajax/header.php");
session_start();
$SessionRoleId = $_SESSION['role_id'];
$showOrgColumn = ($SessionRoleId == "1"); 
?>

<head>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</head>

<div class="main-content">
    <section class="section">
        <ul class="breadcrumb breadcrumb-style ">
            <li class="breadcrumb-item">
                <h4 class="page-title m-b-0">Scheme Management</h4>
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
            <li class="breadcrumb-item">Services</li>
            <li class="breadcrumb-item">Add & Modify Services</li>
        </ul>

        <ul class="breadcrumb breadcrumb-style">
            <li class="breadcrumb-item" style="z-index: 1; position: absolute; left: 91%; top: 0;">
                <div class="form-group">

                </div>
            </li>
        </ul>

        <div class="col-12 col-md-12 col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h4>Scheme Management</h4>
                </div>

                <form method="POST" id="schemeFormId" action="">

                    <input type="hidden" name="scheme_id" id="scheme_id" value="">
                    <input type="hidden" name="deleteID" id="deleteID" value="">
                    <div class="card-body">
                        <div class="row">
                            <?php if ($_SESSION['security_id'] == "1") { ?>
                            <div class="form-group col-lg-4 col-sm-12">
                                <label>Organization Name <span id="name" class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="bi bi-buildings-fill"></i>
                                    </span>
                                    <!-- <input type="text" class="form-control" name="service_name" id="service_name" value="" > -->
                                    <select id="org_id" name="org_id" class="form-select" required>
                                        <option value="">Select Organization</option>
                                        <?php
                                        $GetOrganization = mysqli_query($conn, "SELECT org_id, organization_name FROM organization WHERE status='1' ORDER BY org_id ASC") or die(mysqli_error($conn));
                                        while ($ResOrganization = mysqli_fetch_object($GetOrganization)) {
                                            // echo "<option value='{$ResOrganization->org_id}'>{$ResOrganization->organization_name}</option>";
                                            ?>
                                            <?php
                                        }
                                        ?>
                                    </select>

                                </div>
                            </div>
                            <?php } else { ?>
    <!-- Admin: hidden org_id -->
    <input type="hidden" name="org_id" id="org_id" value="<?php echo $_SESSION['org_id']; ?>">
<?php } ?>
                            <div class="form-group col-lg-4 col-sm-12">
                                <label>Scheme Name<span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="bi bi-card-list"></i>
                                    </span>
                                    <input type="text" class="form-control" name="scheme_name" id="scheme_name"
                                        placeholder="e.g., Aarogyasri" value="" required />
                                </div>
                            </div>

                            <div class="form-group  col-lg-4 col-sm-12 ">
                                <label for="Percent">Scheme Type <span class="text-danger">*</span> </label>
                                <div class="input-group ">
                                    <span class="input-group-text">
                                        <i class="bi bi-diagram-3"></i>
                                    </span>
                                    <select class=" form-control form-select" name="scheme_type" id="scheme_type"
                                        required>
                                        <option value=""> Select Scheme Type </option>

                                        <?php
                                        $GetSchemeType = mysqli_query(
                                            $conn,
                                            "SELECT scheme_type_id, scheme_type_name 
                                                  FROM inp_scheme_type 
                                                  WHERE status = '1' 
                                                  ORDER BY scheme_type_name ASC"
                                        ) or die(mysqli_error($conn));

                                        while ($ResSchemeType = mysqli_fetch_object($GetSchemeType)) {
                                            echo "<option value='{$ResSchemeType->scheme_type_id}'>{$ResSchemeType->scheme_type_name}</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>



                            <div class="form-group col-lg-4 col-sm-12">
                                <label for="department" class="">Department <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="bi bi-buildings-fill"></i>
                                    </span>
                                    <select class="form-control form-select" name="dept_id" id="dept_id">
                                        <option value="">Select Department</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group col-lg-4 col-sm-12">
                                <label> Department Eligibility<span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="bi bi-check-circle"></i>
                                    </span>
                                    <select class="form-select" name="is_department_eligible"
                                        id="is_department_eligible">
                                        <option value="">-- Select --</option>
                                        <option value="Yes">Yes</option>
                                        <option value="No">No</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group col-lg-4 col-sm-12"> 
    <label>Room Type<span class="text-danger">*</span></label>
    <div class="input-group">
        <span class="input-group-text">
            <i class="bi bi-door-open"></i>
        </span>
        <select class="form-select" name="room_type" id="room_type">
            <option value="">-- Select --</option>
            <?php
            $GetRoomType = mysqli_query(
                $conn,
                "SELECT room_type_id, room_type_name 
                 FROM inp_room_types
                 WHERE status = '1' 
                 ORDER BY room_type_name ASC"
            ) or die(mysqli_error($conn));

            while ($ResRoomType = mysqli_fetch_object($GetRoomType)) {
                echo "<option value='{$ResRoomType->room_type_id}'>{$ResRoomType->room_type_name}</option>";
            }
            ?>
        </select>
    </div>
</div>

                            <div class="form-group col-lg-4 col-sm-12">
                                <label>Description<span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="bi bi-card-list"></i>
                                    </span>
                                    <input type="text" class="form-control" name="description"
                                        placeholder="Short description about the scheme" required>
                                </div>

                            </div>
                            <div class="form-group col-lg-4 col-sm-12">
                                <label class="form-label">Approved Amount (₹)</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-cash-coin"></i></span>
                                    <input type="number" class="form-control" name="approved_amount"
                                        placeholder="e.g., 50000" required>

                                </div>

                            </div>

                            <div class="form-group col-lg-4 col-sm-12">
                                <label class="form-label">Issue Date</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-calendar-date"></i></span>
                                    <input type="date" class="form-control" name="issue_date" required>

                                </div>

        </div>
                        </div>
                    </div>

                    <div class="card-footer text-center">
                        <button type="submit" class="btn btn-primary px-4" name="submit" id="submit">Submit</button>
                    </div>
                </form>
            </div>

            <div class="card">
                <div class="card-header">
                    <h4>Scheme List</h4>
                </div>
                <div class="card-body" id="showSchemeData">
                    <div class="col-12 col-md-12 table-responsive">
                        <table class="table" id="schemeTable" style="width:100%;">
                           <thead class="text-center">
    <tr id="schemeRow">
        <th>S.No</th>
          <th>Action</th>
        <?php if ($showOrgColumn) { ?>
            <th>Organization</th>
        <?php } ?>
        <th>Scheme Name</th>
        <th>Scheme Type</th>
        <th>Department</th>
        <th>Description</th>
        <th>is_department_eligible</th>
        <th>Room Type</th>
        <th>Approved Amount</th>
        <th>Issue Date</th>
    </tr>
</thead>
                            <tbody id="schemeTableBody">
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
    </section>
    <?php require_once("ajax/footer.php") ?>
</div>
<script>

    
$(document).ready(function () {
    const orgId = $('#org_id').val(); 
    loadDepartments(orgId);
});

    $(document).ready(function () {
        loadSchemes();
        const org_id = $('#organizations').val();
        loadDepartments(org_id);
        $('#organizations').on('change', function () {
            const newOrgId = $(this).val();
            loadDepartments(newOrgId);
        });

        $.ajax({
            url: 'ajax/medicines/getorganization.php',
            method: 'GET',
            dataType: 'json',
            success: function (data) {
                $('#org_id').append();
                data.forEach(function (org) {
                    $('#org_id').append(`<option value="${org.org_id}">${org.organization_name}</option>`);
                });
            },
            error: function () {
                console.error("Failed to load organization data");
            }
        });


        $.ajax({
            url: 'ajax/inp_scheme_management/getdepartment.php',
            method: 'GET',
            dataType: 'json',
            success: function (data) {
                data.forEach(function (dept) {
                    $('#dept_id').append(`<option value="${dept.dept_id}">${dept.departmentName}</option>`);
                });
            },
            error: function () {
                console.error("Failed to load department data");
            }
        });

    });


    $('#schemeFormId').on('submit', function (e) {
        e.preventDefault(); 

        var formData = new FormData(this);
        var formDataObj = {};
        formData.forEach(function (value, key) {
            formDataObj[key] = value;
        });
        console.log(formDataObj);

        $.ajax({
            url: 'ajax/inp_scheme_management/UpdateScheme.php', 
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            success: function (response) {
                console.log(response);
                $('#schemeFormId')[0].reset();
                $('#scheme_id').val('');

                 Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: 'Data submitted successfully.',
                confirmButtonColor: '#28a745',
                timer: 2000, 
                showConfirmButton: true
            });

                loadSchemes()
            },
            error: function (error) {
                console.log(error);

                 Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'Failed to submit data. Please try again.',
                confirmButtonColor: '#dc3545' 
            });
            }
        });
    });



    function loadSchemes() {
        $.ajax({
            url: 'ajax/inp_scheme_management/FetchScheme.php',
            type: 'GET',
            success: function (data) {
                if ($.fn.DataTable.isDataTable('#schemeTable')) {
                    $('#schemeTable').DataTable().destroy();
                }
                $('#schemeTableBody').html(data);
                $('#schemeTable').DataTable({
                    // dom: 'Bfrtip',
                    dom: '<"top"lB>frtip',
                    buttons: [
                        'copy',
                        'excel',
                        'csv',
                        {
                            extend: 'pdf',
                            text: 'PDF',
                            title: 'Scheme Data',
                            exportOptions: {
                                columns: ':visible'
                            },
                            orientation: 'landscape',
                            pageSize: 'A4'
                        },
                        'print'
                    ],
                    pageLength: 10,
                    ordering: true,
                    searching: true
                });
            },
            error: function (xhr, status, error) {
                console.error("Error fetching schemes:", error);
            }
        });

    }




    function deleteScheme(scheme_id) {
        $("#deleteID").val(scheme_id);
        Swal.fire({
            title: 'Are you sure?',
            text: 'You won’t be able to revert this!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',   
            cancelButtonColor: '#3085d6',  
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                var formData = new FormData();
                formData.append("scheme_id", scheme_id);
                $.ajax({
                    url: 'ajax/inp_scheme_management/DeleteScheme.php',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function (response) {
                        console.log(response);
                        if (response.trim() === "success") {
                            Swal.fire(
                                'Deleted!',
                                'Scheme has been deleted.',
                                'success'
                            );
                            loadSchemes();
                        } else {
                            Swal.fire(
                                'Error!',
                                'Error deleting scheme: ' + response,
                                'error'
                            );
                        }
                    },
                    error: function (xhr, status, error) {
                        console.log(error);
                        Swal.fire(
                            'Error!',
                            'Something went wrong. Please try again.',
                            'error'
                        );
                    }
                });
            }
        });
    }
  

    function updateScheme(
    scheme_id, org_id, scheme_name, scheme_type, room_type,
    dept_id, description, is_dept_eligible,
    approved_amount, issue_date
) {
    $("#scheme_id").val(scheme_id);
    $("#org_id").val(org_id);

    loadDepartments(org_id);
    setTimeout(() => {
        $("#dept_id").val(dept_id).trigger('change');
    }, 500);

    $("input[name='scheme_name']").val(scheme_name);
    $("#scheme_type").val(scheme_type).trigger('change');
    $("#room_type").val(room_type).trigger('change'); 

    $("input[name='description']").val(description);  
    $("#is_department_eligible").val(is_dept_eligible).trigger('change');  
    $("input[name='approved_amount']").val(approved_amount);
    $("input[name='issue_date']").val(issue_date);

    $('html, body').animate({
        scrollTop: 0
    }, 100);
}



$('#org_id').on('change', function () {
    let orgId = $(this).val();
    loadDepartments(orgId);
});
    function loadDepartments(org_id) {
        // const $deptSelect = $('#department');
        const $deptSelect = $('#dept_id');

         
        if (!org_id) {
        $deptSelect.html('<option value="">Select Department</option>');
        return;
    }

        $.ajax({
            url: 'ajax/inp_scheme_management/getdepartment.php',
            type: 'POST',
            data: { org_id: org_id },
            dataType: 'html',
            success: function (response) {
                console.log(response);
                $deptSelect.html(response);
            },
            
            error: function (error) {
                console.log(error);
                $deptSelect.html('');
            }
        });
    }
</script>