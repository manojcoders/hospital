<?php
require_once("ajax/header.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];

?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/bbbootstrap/libraries@main/choices.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Main Content -->
<div class="main-content">
    <section class="section">
        <ul class="breadcrumb breadcrumb-style ">
            <li class="breadcrumb-item">
                <h4 class="page-title m-b-0">Registration Reports</h4>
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
            <li class="breadcrumb-item">IP Reports</li>
            <li class="breadcrumb-item">Registration Reports</li>
        </ul>
        <div class="col-12 col-md-12 col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h4>Registration Status</h4>
                </div>
                <div class="card-body">

                    <div class="row">
                        <?php 
                            if($SessionUserId == "1" && $SessionRoleId=="1"){
                        ?>
                        <div class="form-group col-lg-3 col-sm-12">
                            <label for="Organization" class="Organization"> Organization <span
                                    class="text-danger">*</span></label>
                            <select class="form-control form-select" name="organizations" id="organizations" onchange="getTableData()">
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
                            <input type="hidden" name="organizations" id="organizations" value="<?= $SessionOrgId ?>" />
                        <?php 
                            }
                            ?>
                        <div class="form-group col-lg-3 col-sm-12">
                            <label for="admissionStatus">Admission Status</label>
                            <select name="admissionStatus" id="admissionStatus" class="form-control">
                                <option value="">All</option>
                                <option value="Admitted">Admitted</option>
                                <option value="Discharged">	Discharged</option>
                                <option value="Cancelled">Cancelled</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-center">
                    <button type="button" class="btn btn-primary" onclick="getTableData()">Submit</button>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h4>Registration Reports</h4>
                </div>

                <div id="tableData"></div>
            </div>
        </div>
    </section>
</div> 

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/gh/bbbootstrap/libraries@main/choices.min.js"></script>

<?php require_once("ajax/footer.php") ?>


<script>

$(document).ready(function() {
    getTableData();
});


function getTableData() {

    var orgId = $('#organizations').val();
    var admissionStatus = $('#admissionStatus').val();

    $.ajax({
        url: 'ajax/inpreports/getAppointmentList.php',
        method: 'GET',  
        data: {
            orgId: orgId,
            admissionStatus: admissionStatus
        },
        success: function(response) {
            $('#tableData').html(response);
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
        },
        error : function(xhr, status, error) {
            console.error("Error fetching appointment list:", error);
            $('#tableData').html('<p class="text-danger">Failed to load appointment data.</p>');
        }
    });
}


</script>