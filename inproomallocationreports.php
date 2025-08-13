<?php
require_once("ajax/header.php");

$SessionUserId = $_SESSION['security_id'] ?? '';
$SessionRoleId = $_SESSION['role_id']   ?? '';
$SessionOrgId  = $_SESSION['org_id']    ?? '';

$selectedOrg = isset($_GET['OrgId']) ? intval($_GET['OrgId']) : '';
if ($SessionRoleId !== '1') {
    $selectedOrg = $SessionOrgId;
    $orgToQuery  = intval($selectedOrg);
}
?>
<style>
    .hidden { display: none; }
    .form-group { margin-bottom: 1rem; }
    .mt-4 { margin-top: 1.5rem; }
    .dataTables_wrapper .dataTables_length {
          float: none !important;
      }

      .no-edit {
  background-color: #e9ecef;
  cursor: not-allowed;
      }

  /* For Choices.js wrapper */
.choices.no-edit .choices__inner {
  background-color: #e9ecef;
  cursor: not-allowed;
}

      
  </style>
  <div class="main-content">
  <section class="section">
    <!-- Breadcrumb -->
    <ul class="breadcrumb breadcrumb-style ">
            <li class="breadcrumb-item">
              <h4 class="page-title m-b-0">Room Allocation Reports</h4>
            </li>
            <li class="breadcrumb-item">
                <a href="dashboard.php">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-home">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                        <polyline points="9 22 9 12 15 12 15 22"></polyline>
                    </svg>
                </a>
            </li>
            <li class="breadcrumb-item">IP Reports</li>
            <li class="breadcrumb-item">Room Allocation Reports</li>
    </ul>
<div class="card">
            <div class="card-header">
                <h4>Patient Room Allocation Reports</h4>
            </div>
            <div class="col-12 col-md-12 col-lg-12">
                <form method="POST" id="FormId" action="" enctype="multipart/form-data" class="needs-validation"
                    novalidate>
                    <input type="hidden" name="patient_code" id="patient_code" value="">

                    <div class="card-body">
                        <?php if ($SessionUserId == "1" && $SessionRoleId == "1") { ?>
                            <div class="row mb-4">
                                <div class="form-group col-lg-4 col-sm-12">
                                    <label>Organization <span class="text-danger">*</span></label>
                                    <select class="form-control form-select" name="organizations" id="organizations">
                                        <option value="">Select Organization</option>
                                        <?php
                                        $orgQuery = mysqli_query($conn, "SELECT org_id, organization_name FROM organization WHERE status='1' ORDER BY org_id ASC");
                                        while ($org = mysqli_fetch_object($orgQuery)) {
                                            echo "<option value='$org->org_id'>$org->organization_name</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                        <?php } else { ?>
                            <input type="hidden" name="organizations" id="organizations" value="<?= $SessionOrgId ?>" />
                        <?php } ?>

                        <div class="row">
                            <div class="form-group col-lg-3 col-sm-12">
                                <label for="patient_id">Patient ID <span class="text-danger">*</span></label>
                                <select class="form-control form-select" name="patient_id" id="patient_id"
                                    onchange="loadApplicationIds();">
                                    <option value="">Select Patient ID</option>
                                    <?php
                                    $getPatients = mysqli_query($conn, "SELECT patient_id FROM inp_patient_registration WHERE status1='1' ORDER BY patient_registration_id ASC");
                                    while ($res = mysqli_fetch_object($getPatients)) {
                                        echo "<option value='$res->patient_id'>$res->patient_id</option>";
                                    }
                                    ?>
                                </select>
                            </div>

                            <div class="form-group col-lg-3 col-sm-12">
                                <label for="application_id">Application Number <span
                                        class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="text" class="form-control" name="application_id" id="application_id"
                                        placeholder="Enter Application ID">
                                    <button type="button" class="btn btn-outline-secondary" onclick="enableAppIdEdit()"
                                        id="editAppIdBtn"><i class="fa fa-edit"></i></button>
                                    <button type="button" class="btn btn-primary" onclick="checkApplicationId()"><i
                                            class="bi bi-check2-circle"></i></button>
                                </div>
                            </div>
                            <div class="form-group col-lg-3 col-sm-12">
                                <label for="startdate">Start Date </label>
                                <div class="input-group">
                                    <input type="date" class="form-control" name="startdate" id="startdate" value=""/>
                                </div>
                            </div>

                            <div class="form-group col-lg-3 col-sm-12">
                                <label for="enddate">End Date </label>
                                <div class="input-group">
                                    <input type="date" class="form-control" name="enddate" id="enddate" value=""/>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="card-footer text-center">
                                <button type="button" class="btn btn-primary" id="saveData"
                                    onclick="myFunction()">Submit</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>

     <div class="row mt-4">
      <div class="col-12">
        <div class="card">
          <div class="card-header">
            <h4>Patient Room Allocation List</h4>
          </div>
          <div class="card-body">
            <div class="table-responsive" id="showMenusData">
              <div
                id="tableExport_wrapper"
                class="dataTables_wrapper container-fluid dt-bootstrap4 no-footer"
              >
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
</div>

<?php require_once("ajax/footer.php"); ?>
<script>
$("document").ready(function() {
    $('#patient_id').select2();
        const orgSelect = $('#organizations');
        if (orgSelect.is('select')) {
            orgSelect.on('change', function () {
                let orgId = $(this).val();
                fetchPatients(orgId);
            });
        } else {
            fetchPatients(orgSelect.val());
        }
  GetAppointment();
});
function fetchPatients(orgId) {
            var orgId = $("#organizations").val();

        $.ajax({
            url: "ajax/inpvitalsinfo/reportsbasedpatientids.php",
            method: "GET",
            dataType: "json",
            data: { orgId: orgId },
            success: function (data) {
                
                const patientIdSelect = $("#patient_id");
                const applicationIdInput = $("#appointment_id");
                

                patientIdSelect.empty().append('<option value="">Select Patient ID</option>');
                applicationIdInput.val('');

                data.forEach(function (item) {
                    patientIdSelect.append(
                        `<option value="${item.patient_id}" data-appid="${item.appointment_id}">
                            ${item.patient_id}
                        </option>`
                    );
                });

            },
            error: function (xhr, status, error) {
                console.error("Error fetching patient data: ", error);
            }
        });
    }
    function loadApplicationIds() {
        const patientId = $('#patient_id').val();
        if (patientId !== "") {
            $.ajax({
                url: 'ajax/inpvitalsinfo/reportsbasedappids.php',
                type: 'GET',
                data: { patient_id: patientId },
                dataType: 'json',
                success: function (data) {
                    $('#application_id').val(data.appointment_id).prop('readonly', true);
                },
                error: function (xhr, status, error) {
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
            url: 'ajax/inpvitalsinfo/reportsbasedpatidbasedonappid.php',
            type: 'GET',
            data: { appointment_id: appId },
            dataType: 'json',
            success: function (response) {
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
            error: function () {
                alert("Error while fetching patient data.");
            }
        });
    }

function GetAppointment() {
    $.ajax({
      url: 'ajax/inproomallocationreports/getpatientinv.php',
      type: 'GET',
      success: function(data) {
        var org_id = '<?= $SessionOrgId ?>';
        if(data) {
                    $("#tableExport_wrapper").html(data);
                    $('[id^=bed-detail-]').each(function() {
                        const bedId = $(this).data('bed-id');
                        const targetCell = $(this);
                        getroomdetails(bedId, targetCell);
                    });
                    var buttons_array= [0, 1, 2, 3, 4 , 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17];
                        if(org_id == "0"){
                                buttons_array = [0, 1, 2, 3, 4 , 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18];
                        }
                    $("#tableExport1").dataTable({
                        retrieve: true,
                        dom: 'lBrftip',
                        buttons: [
                        {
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

  function getroomdetails(currentbed_id, targetCell) {
        fetchBedTypeName(currentbed_id, function(bedTypeName) {
            //console.log(bedTypeName);
            if (bedTypeName) {
                const beddetails = `${bedTypeName.floor_name}/${bedTypeName.ward_name}/${bedTypeName.room_type_name}/${bedTypeName.room_no_name}/${bedTypeName.bed_type_name}/${bedTypeName.bed_no_name}`;
                targetCell.text(beddetails);
            } else {
                targetCell.text('N/A');
            }
        });
    }

    function fetchBedTypeName(bedId, callback) {
        $.ajax({
            url: 'ajax/patientinve/get_bed_type_name.php',
            type: 'POST', 
            dataType: 'json',
            data: { bed_id: bedId },
            success: function(response) {
                //console.log(response);
                if (response) {
                    callback(response);
                } else {
                    callback(null); 
                }
            },
            error: function() {
                console.error("Failed to fetch bed type name.");
                callback(null); 
            }
        });
    }
  function myFunction() {
    var patientId = $('#patient_id').val();
    var appointmentId = $('#application_id').val();
    var orgId = $("#organizations").val();
    var startdate = $('#startdate').val();
    var enddate =$('#enddate').val();

    if (!appointmentId || !patientId) {
        swal('', 'Submission is empty. Please fill out the mandatory fields.', 'warning');
        return;
    }

    $.ajax({
        url: 'ajax/inproomallocationreports/getpatientinv.php',
        type: 'POST',
        data: {
            appoint_unicode: patientId,
            appoint_register_id: appointmentId,
            org_id: orgId,
            start_date: startdate,
            end_date:enddate
        },
        success: function (data) {
            if (data) {
                // ✅ Replace content in #tableExport_wrapper
                $("#tableExport_wrapper").html(data);
                $('[id^=bed-detail-]').each(function() {
                        const bedId = $(this).data('bed-id');
                        const targetCell = $(this);
                        getroomdetails(bedId, targetCell);
                    });
                // ✅ Reinitialize DataTable
                $("#tableExport1").DataTable({
                    destroy: true, // needed to reset previous instance
                    retrieve: true,
                    dom: 'lBrftip',
                    buttons: ['copy', 'excel', 'csv', 'pdf', 'print']
                });
            }
        },
        error: function (xhr, status, error) {
            console.error("AJAX Error:", error);
        }
    });
}


  </script>
