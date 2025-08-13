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

  

  <!-- Bootstrap Icons -->
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css"
    rel="stylesheet"
  >


  <!-- Choices.js CSS for searchable multi-select -->
  <link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/gh/bbbootstrap/libraries@main/choices.min.css"
  >

  <!-- SweetAlert2 CSS -->
  <link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css"
  />

  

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
              <h4 class="page-title m-b-0">Clinical Supervision</h4>
            </li>
            <li class="breadcrumb-item">
                <a href="dashboard.php">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-home">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                        <polyline points="9 22 9 12 15 12 15 22"></polyline>
                    </svg>
                </a>
            </li>
            <li class="breadcrumb-item">Doctor Portal</li>
            <li class="breadcrumb-item">Clinical Supervision</li>
    </ul>

    <!-- Form Card -->
    <div class="col-12">
      <div class="card">
        <div class="card-header"><h4>Clinical Supervision Form</h4></div>

        <form method="POST" id="clinicalForm" action="" class="card-body">
          <!-- Hidden fields to track “edit” vs “add new” -->
          <input type="hidden" id="edit_record_type" name="edit_record_type" value="">
          <input type="hidden" id="edit_record_id"   name="edit_record_id"   value="">

          <div class="row">

            <!-- 1) Organization Dropdown (Super‐Admin only) -->
            <?php if ($SessionRoleId === '1'): ?>
              <div class="form-group col-lg-3 col-sm-12">
                <label for="organization_select">Organization <span class="text-danger">*</span></label>
                <select
                  class="form-control form-select select2"
                  name="organization_select"
                  id="organization_select" 
                  required
                >
                  <option value="">Select Organization</option>
                  <?php
                  $orgQuery  = "SELECT org_id, organization_name 
                                FROM organization 
                                WHERE status='1' 
                                ORDER BY org_id ASC";
                  $orgResult = mysqli_query($conn, $orgQuery) or die(mysqli_error($conn));
                  while ($orgRow = mysqli_fetch_assoc($orgResult)) {
                      $oid   = $orgRow['org_id'];
                      $oname = htmlspecialchars($orgRow['organization_name'], ENT_QUOTES, 'UTF-8');
                      $sel   = ($selectedOrg == $oid) ? 'selected' : '';
                      echo "<option value=\"{$oid}\" {$sel}>{$oname}</option>";
                  }
                  ?>
                </select>
              </div>
            <?php else: ?>
              <!-- For non-super-admin, carry session org in a hidden field -->
              <input
                type="hidden"
                id="organization_select"
                name="organization_select"
                value="<?= htmlspecialchars($SessionOrgId, ENT_QUOTES, 'UTF-8') ?>"
              >
            <?php endif; ?>

            <!-- 2) Patient ID / Name (server-populated) -->
             <div class="row">
              <div class="form-group col-lg-3 col-sm-12">
                <label for="patient_select">Patient ID <span class="text-danger">*</span></label>
                <select class="form-control form-select select2" name="patient_select" id="patient_select" style="width: 100%;" >
                    <option value="">Select Patient ID</option>
                </select>
            </div>

            <div class="form-group col-lg-4 col-sm-12">
                <label for="application_id">Application ID <span class="text-danger">*</span></label>
                <div class="input-group">
                    <input type="text" class="form-control" name="application_id" id="application_id" placeholder="Enter Application ID">
                    <button type="button" class="btn btn-outline-secondary" onclick="enableAppIdEdit()" id="editAppIdBtn"><i class="fa fa-edit"></i>
                    </button>
                    <button type="button" class="btn btn-primary" onclick="checkApplicationId()"><i class="bi bi-check2-circle"></i></button>

                </div>
            </div>
            
              </div>
            <!-- 4) Treatment Type -->
            <div class="form-group col-lg-3 col-sm-12">
              <label for="treatment_type">Treatment Type <span class="text-danger">*</span></label>
              <select
                class="form-select"
                id="treatment_type"
                name="treatment_type"
                required
              >
                <option value="">Select Treatment Type</option>
                <option value="medicines">Medicines</option>
                <option value="investigations">Investigations</option>
                <option value="procedures">Procedures</option>
              </select>
            </div>
            <div
              class="form-group col-lg-3 col-sm-12 hidden"
              id="invnum_div"
            >
              <label for="invnum">Investigation Number<span class="text-danger">*</span></label>
              <select
                class="form-select"
                id="invnum"
                name="invnum"
                required
              >
                <option value="">Select Investigation Number</option>
              </select>

            </div>

            <!-- 5) Details (searchable multi-select) -->
            <div class="form-group col-lg-3 col-sm-12">
              <label for="procedure_details">Details <span class="text-danger">*</span></label>
              <select
                id="procedure_details"
                class="form-control choices-search"
                name="procedure_details[]"
                multiple
                required
              >
                <!-- placeholder until dynamic load -->
                <option disabled>— Select a patient & “Medicines” —</option>
              </select>
            </div>

            <!-- 6) Performed On (for Medicines/Investigations) -->
            <div
              class="form-group col-lg-3 col-sm-12"
              id="prescribed_date_div"
            >
              <label for="performed_on">Performed On <span class="text-danger">*</span></label>
              <input
                type="datetime-local"
                class="form-control"
                id="performed_on"
                name="performed_on"
                value="<?php echo date('Y-m-d\TH:i'); ?>"
              >
            </div>

            <!-- 7) Start & 8) End Date/Time (Procedures only) -->
            <div
              class="form-group col-lg-3 col-sm-12 hidden"
              id="start_datetime_div"
            >
              <label for="start_datetime">Start Date & Time <span class="text-danger">*</span></label>
              <input
                type="datetime-local"
                class="form-control"
                id="start_datetime"
                name="start_datetime"
              >
            </div>
            <div
              class="form-group col-lg-3 col-sm-12 hidden"
              id="end_datetime_div"
            >
              <label for="end_datetime">End Date & Time <span class="text-danger">*</span></label>
              <input
                type="datetime-local"
                class="form-control"
                id="end_datetime"
                name="end_datetime"
              >
            </div>

           <!-- 9) Prescribed By (server-populated) -->
            <div class="form-group col-lg-3 col-sm-12">
              <label for="prescribed_by">Prescribed By <span class="text-danger">*</span></label>
              <select
                id="prescribed_by"
                class="form-control form-select select2"
                name="prescribed_by"
                required
              >
                <option value="">Select Prescribing Doctor</option>
                <?php
                $docSql = "
                  SELECT doc_id, doctor_name
                  FROM doctors
                  WHERE status = '1'
                    AND org_id = '{$orgToQuery}' AND doctor_type='in'
                  ORDER BY doctor_name ASC
                ";
                $docRes = mysqli_query($conn, $docSql) or die(mysqli_error($conn));
                while ($docRow = mysqli_fetch_assoc($docRes)) {
                    $did   = htmlspecialchars($docRow['doc_id'], ENT_QUOTES, 'UTF-8');
                    $dname = htmlspecialchars($docRow['doctor_name'], ENT_QUOTES, 'UTF-8');
                    echo "<option value=\"{$did}\">{$dname}</option>";
                }
                ?>
              </select>
            </div>

            <div class="form-group col-lg-3 col-sm-12">
              <label for="performed_by">Performed By <span class="text-danger">*</span></label>
              <select
                id="performed_by"
                class="form-control form-select select2"
                name="performed_by"
                required
              >
                <option value="">Select Performer</option>
                <?php
                $staffSql = "
                    SELECT staff_id, fullname
                    FROM inp_staff_details
                    WHERE status = '1'
                      AND org_id = '{$orgToQuery}'
                    ORDER BY fullname ASC
                ";
                $staffRes = mysqli_query($conn, $staffSql) or die(mysqli_error($conn));
                while ($staffRow = mysqli_fetch_assoc($staffRes)) {
                    $sid   = htmlspecialchars($staffRow['staff_id'], ENT_QUOTES, 'UTF-8');
                    $sname = htmlspecialchars($staffRow['fullname'], ENT_QUOTES, 'UTF-8');
                    echo "<option value=\"{$sid}\">{$sname}</option>";
                }
                ?>
              </select>
            </div>

            <!-- 11) Status -->
            <div class="form-group col-lg-3 col-sm-12">
              <label for="treatment_status">Status <span class="text-danger">*</span></label>
              <select
                id="treatment_status"
                class="form-control"
                name="treatment_status"
                required
              >
                <option value="">Select Status</option>
                <option value="Pending">Pending</option>
                <option value="In Progress">In Progress</option>
                <option value="Completed">Completed</option>
                <option value="Cancelled">Cancelled</option>
              </select>
            </div>

            <!-- 12) Remarks / Observations -->
            <div class="form-group col-lg-6 col-sm-12">
              <label for="observations">Remarks</label>
              <textarea
                id="observations"
                class="form-control"
                name="observations"
                rows="3"
              ></textarea>
            </div>

          </div> <!-- /.row -->

          <div class="card-footer text-center">

            <button type="submit" class="btn btn-primary" id="submitBtn">Submit</button>
            <button type="button" class="btn btn-secondary hidden" id="cancelEditBtn">Cancel</button>
          </div>
        </form>
      </div>
    </div>

    <div class="row mt-4">
      <div class="col-12">
        <div class="card">
          <div class="card-header">
            <h4>Clinical Supervision List</h4>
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
    <!-- End Clinical Supervision List -->

  </section>
</div>

<?php require_once("ajax/footer.php"); ?>

<script src="https://cdn.jsdelivr.net/gh/bbbootstrap/libraries@main/choices.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
   
$(function() {

  let choicesProcedure = new Choices('#procedure_details', {
    searchEnabled: true,
    removeItemButton: true,
    shouldSort: false
  });

  $('#patient_select').on('change', function() {
    const pid = $(this).val();
    if (!pid) {
      // $('#application_id').val('');
      choicesProcedure.clearStore();
      choicesProcedure.setChoices(
        [{ id:'', label:'— Select a patient & “Medicines” —', disabled: true }],
        'id','label', true
      );
      return;
    }

    const orgId = $('#organization_select').val() || '<?= $SessionOrgId ?>';

    // loadApplicationIds();

    $.getJSON('ajax/Inp_Clinical_Supervision/get_app_id.php', {
      patient_id: pid,
      org_id: orgId
    })
    .done(function(data) {
      $('#application_id').val(data.appointment_id);
      $('#application_id').prop('readonly', true);


      const treatment = $('#treatment_type').val();
      if (
        treatment === 'medicines' ||
        treatment === 'investigations' ||
        treatment === 'procedures'
      ) {
        loadItems(data.appointment_id, orgId, treatment);
      }
    })
    .fail(function() {
      $('#application_id').val('');
      choicesProcedure.clearStore();
      choicesProcedure.setChoices(
        [{ id:'', label:'— Error fetching application ID —', disabled: true }],
        'id','label', true
      );
      Swal.fire({
        icon: 'error',
        title: 'Error',
        text: 'Failed to fetch Application ID for selected patient.'
      });
    });
  });

  function getPatientIds() {
    var orgId = $("#organization_select").val();

    $.ajax({
        url: 'ajax/inpvitalsinfo/fetchpatientids.php',
        method: 'POST',
        data: {
            orgId: orgId
        },
        success: function(response) {
            $('#patient_select').html('<option value="">Select Patient ID</option>');

            if (response && Array.isArray(response)) {
                response.forEach(function(id) {
                    $('#patient_select').append('<option value="' + id.patientId + '">' + id.patientId + '</option>');
                });
            } else {
                $('#patient_select').append('<option value="">No patient IDs available</option>');
            }
        },
        error: function(error) {
            console.error('AJAX Error:', error);
        }
    });
}

$('#patient_select').on('change', function() {
  $('#treatment_type').trigger('change');
});
  
  $('#treatment_type').on('change', function() {
    const treatment = $(this).val();
    const appId     = $('#application_id').val().trim();
    const orgId     = $('#organization_select').val() || '<?= $SessionOrgId ?>';

    if (treatment === 'procedures') {
      $('#prescribed_date_div').hide().find('input').prop('required', false);
      $('#start_datetime_div, #end_datetime_div').show().find('input').prop('required', true);
    } else {
      $('#prescribed_date_div').show().find('input').prop('required', true);
      $('#start_datetime_div, #end_datetime_div').hide().find('input').prop('required', false);
    }
if (choicesProcedure) {
  choicesProcedure.destroy();
}

// Toggle 'multiple' attribute
const isMulti = (treatment === 'medicines');
$('#procedure_details')
  .prop('multiple', isMulti)  // ensure proper jQuery usage
  .val('')                    // clear previous selection
  .trigger('change');         // trigger UI update for select

// Rebuild Choices with correct config
choicesProcedure = new Choices('#procedure_details', {
  searchEnabled: true,
  removeItemButton: true,
  shouldSort: false,
  maxItemCount: isMulti ? -1 : 1
});

// Force form revalidation (optional)
const selectEl = document.getElementById('procedure_details');
if (selectEl) {
  selectEl.setCustomValidity(''); // clear any stale validity state
  selectEl.reportValidity();      // force the browser to re-check
}

    if (
      treatment === 'medicines' ||
      treatment === 'investigations' ||
      treatment === 'procedures'
    ) {
      if (!appId) {
        const placeholder = '— Select a patient first —';
        choicesProcedure.clearStore();
        choicesProcedure.setChoices(
          [{ id:'', label: placeholder, disabled: true }],
          'id','label', true
        );
        Swal.fire({
          icon: 'warning',
          title: 'Incomplete',
          text: 'Please select a patient to load items.'
        });
        $('#treatment_type').val('');
        return;
      }
      // Load the appropriate items
      if (treatment !== 'investigations'){
          loadItems(appId, orgId, treatment);
           $('#invnum_div').hide().find('select').prop('required', false);
      } else {

        choicesProcedure.clearStore();
        $('#invnum_div').show().find('select').prop('required', true);
        getInvestigationNumber();

      }
      
    } else {
      const placeholder2 = '— Select “Medicines”, “Investigations”, or “Procedures” to load —';
      choicesProcedure.clearStore();
      choicesProcedure.setChoices(
        [{ id:'', label: placeholder2, disabled: true }],
        'id','label', true
      );
    }
  });

   


    function getInvestigationNumber() {
        var patId = $("#patient_select").val();
        var orgId = $("#organization_select").val();
        var appointId = $("#application_id").val();

        if(!patId || !orgId || !appointId) {
            alert("Please select Patient ID, Organization, and Application ID first.");
            return;
        }

        $.ajax({
            url: 'ajax/inpvitalsinfo/getInvestigationNumber.php',
            method: 'POST',
            data: {action : '1',  patId: patId, appointId: appointId, orgId: orgId },
            dataType: 'json',
            success: function(response) {                  
                // console.log(response);
                $("#invnum").find('option:not(:first)').remove();
                if (response.length > 0) {                    
                    response.forEach(function(item) {
                        $("#invnum").append(
                            `<option value="${item.number}">${item.number}</option>`
                        );
                    });
                } else {                    
                    $("#invnum").append(
                        `<option value="">No investigation numbers found</option>`
                    );
                }
            },
            error: function(error) {
                console.log("AJAX Error:", error);
            }
        });
    }

      window.enableAppIdEdit = function() {
        $('#application_id').prop('readonly', false).focus();
      };
      

        // function enableAppIdEdit() {
        //     $('#application_id').prop('readonly', false).focus();
        // }

      window.checkApplicationId = function() {
      const appId = $('#application_id').val().trim();
        var orgId = $("#organization_select").val();
      if (appId === "") {
        Swal.fire({
          icon: 'warning',
          title: 'Missing Application ID',
          text: 'Please enter an Application ID.'
        });
        return;
      }

      $.ajax({
        url: 'ajax/inpvitalsinfo/get_patient_id.php',
        type: 'GET',
        data: { appointment_id: appId,org_id: orgId },
        success: function(response) {
          console.log("Response:", response);

          if (response.status === 'success') {
            $('#patient_select').val(response.patient_id).trigger('change');
            $('#application_id').prop('readonly', true);
            $('#editAppIdBtn').show();
            $('#patient_select').prop('disabled', false);
          } else {
            $('#patient_select').val('').trigger('change.select2');
            Swal.fire({
              icon: 'error',
              title: 'Not Found',
              text: 'No matching patient found for this Application ID.'
            });
          }
        },
        error: function() {
          Swal.fire({
            icon: 'error',
            title: 'Request Failed',
            text: 'Error while fetching patient data.'
          });
        }
      });
    };


    
    $('#invnum').on('change', function() {
      
        var investigationNum = $("#invnum").val();
        var patId = $("#patient_select").val();
        var orgId = $("#organization_select").val();
        var appointId = $("#application_id").val();

        if (!patId || !orgId || !appointId || !investigationNum) {
            alert("Please select Patient ID, Organization, and Application ID first.");
            return;
        }

        $.ajax({
            url: 'ajax/inpvitalsinfo/getInvestigationNumber.php',
            method: 'POST',
            data: {
                action: '3',
                investigationNum: investigationNum,
                patId: patId,
                orgId: orgId,
                appointId: appointId
            },
            dataType: 'json',
            success: function (response) {
                console.log(response);

                if (Array.isArray(response)) {
                    const newChoices = response.map(function (test) {
                        return {
                            value: test.test_id,
                            label: test.test_name,
                            selected: false,
                            disabled: false
                        };
                    });

                    // Append new options without clearing existing ones
                    choicesProcedure.setChoices(newChoices, 'value', 'label', false); // addItems=false means append
                } else {
                    alert("Invalid response received from server.");
                }
            },
            error: function (error) {
                console.log(error);
                alert("Failed to fetch test names.");
            }
        });
     });

  function loadItems(appId, orgId, treatmentType, doneCallback) {
    const url = 'ajax/Inp_Clinical_Supervision/get_prescription_options.php'
              + '?application_id=' + encodeURIComponent(appId)
              + '&org_id=' + encodeURIComponent(orgId)
              + '&treatment_type=' + encodeURIComponent(treatmentType);

    $('<div>').load(url, function(response, status) {
      if (status === 'error') {
        const msg = (treatmentType === 'medicines')
          ? '— Error loading medicines —'
          : (treatmentType === 'investigations')
            ? '— Error loading investigations —'
            : '— Error loading procedures —';
        choicesProcedure.clearStore();
        choicesProcedure.setChoices(
          [{ id:'', label: msg, disabled: true }],
          'id','label', true
        );
        Swal.fire({
          icon: 'error',
          title: 'Error',
          text: 'Failed to load ' + treatmentType + '.'
        });
        return;
      }

      // 1) Grab the returned <option>…</option> HTML
      const htmlOptions = $(this).html();

      // 2) Clear the old Choices store
      choicesProcedure.clearStore();
      // 3) Destroy the old Choices instance
      choicesProcedure.destroy();
      // 4) Inject the new <option> tags into #procedure_details
      $('#procedure_details').html(htmlOptions);
      // 5) Re-initialize Choices.js on that <select>
      choicesProcedure = new Choices('#procedure_details', {
        searchEnabled: true,
        removeItemButton: true,
        shouldSort: false
      });

      // 6) If a doneCallback was provided, invoke it now.
      if (typeof doneCallback === 'function') {
        doneCallback();
      }
    });
  }

  

  $('#clinicalForm').on('submit', function(e) {
    e.preventDefault();

    const recordType   = $('#edit_record_type').val();  
    const recordId     = $('#edit_record_id').val();    
    const treatment    = $('#treatment_type').val();
    const patientId    = $('#patient_select').val();
    const appId        = $('#application_id').val().trim();
    const orgId        = $('#organization_select').val().trim();
    const prescribedBy = $('#prescribed_by').val().trim();
    const performedBy  = $('#performed_by').val().trim();
    const status       = $('#treatment_status').val().trim();
    const remarks      = $('#observations').val().trim();
    const selectedItems= $('#procedure_details').val() || [];
    const performed_on = $('#performed_on').val() || '';
    const invnum = $('#invnum').val() || '';

    // Basic validation
    if (!patientId) {
      Swal.fire({ icon:'warning', title:'Missing Field', text:'Please select a patient.' });
      return;
    }
    if (!appId) {
      Swal.fire({ icon:'warning', title:'Missing Field', text:'Application ID is missing.' });
      return;
    }
    if (!treatment) {
      Swal.fire({ icon:'warning', title:'Missing Field', text:'Please select a treatment type.' });
      return;
    }

    // PROCEDURES
    if (treatment === 'procedures') {
      
      if (selectedItems.length === 0) {
        Swal.fire({ icon:'warning', title:'Missing Field', text:'Please select at least one procedure.' });
        return;
      }
      if (!prescribedBy) {
        Swal.fire({ icon:'warning', title:'Missing Field', text:'Please select “Prescribed By”.' });
        return;
      }
      if (!performedBy) {
        Swal.fire({ icon:'warning', title:'Missing Field', text:'Please select “Performed By”.' });
        return;
      }
      const performedFrom = $('#start_datetime').val();
      const performedTo   = $('#end_datetime').val();
      if (!performedFrom || !performedTo) {
        Swal.fire({ icon:'warning', title:'Missing Field', text:'Please fill both “From” and “To” date/time for procedures.' });
        return;
      }

      let endpoint = recordId
                     ? 'ajax/Inp_Clinical_Supervision/updateClinicalSupervision.php'
                     : 'ajax/Inp_Clinical_Supervision/add_patient_procedure.php';

      let payload  = {
        mode:           'procedures',
        record_name: recordType,
        record_id:      recordId,
        patient_id:     patientId,
        application_id: appId,
        items:  selectedItems,
        prescribed_by:  prescribedBy,
        performed_by:   performedBy,
        performed_from: performedFrom,
        performed_to:   performedTo,
        remarks:        remarks,
        treatsment_status: status,
        org_id:         orgId,
        performed_on:   performed_on
      };

      

      $.post(endpoint, payload, function(resp) {
        resp = resp + '';
        // console.log(resp);
        switch (resp.trim()) {
          case '1': Swal.fire({ icon: 'success', title: 'Success', text: recordId ? 'Procedure updated.' : 'Procedure added.' }).then(() => { resetForm(); GetAppointment(); }); break;
          case '2': Swal.fire({ icon: 'error', title: 'Error', text: 'Invalid request method.' }); break;
          case '3': Swal.fire({ icon: 'error', title: 'Error', text: 'Missing required fields on server-side.' }); break;
          case '4': Swal.fire({ icon: 'error', title: 'Error', text: 'Procedure is not available.' }); break;
          case '56': Swal.fire({ icon: 'error', title: 'Error', text: 'This procedure has already been provided. To modify please use edit option in the list.' }); break;
          case '57': Swal.fire({ icon: 'error', title: 'Error', text: 'Failed to update procedure.' }); break;
          case '58': Swal.fire({ icon: 'error', title: 'Error', text: 'Failed to add charge.' }); break;
          case '99': Swal.fire({ icon: 'error', title: 'Unexpected', text: 'An unknown error occurred.' }); break;
          default: Swal.fire({ icon: 'error', title: 'Unexpected', text: 'An unknown error occurred.' }); console.log('Server replied:', resp);
        }
      });
      return;
    }

    // MEDICINES or INVESTIGATIONS
    if (treatment === 'medicines' || treatment === 'investigations') {
     

      if (selectedItems.length === 0) {
        Swal.fire({
          icon:'warning',
          title:'Missing Field',
          text:`Please select at least one ${treatment === 'medicines' ? 'medicine' : 'test'}.`
        });
        return;
      }
      if (!prescribedBy) {
        Swal.fire({ icon:'warning', title:'Missing Field', text:'Please select “Prescribed By”.' });
        return;
      }
      if (!performedBy) {
        Swal.fire({ icon:'warning', title:'Missing Field', text:'Please select “Performed By”.' });
        return;
      }
      if (!status) {
        Swal.fire({ icon:'warning', title:'Missing Field', text:'Please select status.' });
        return;
      }

      let endpoint;
      if (recordId) {
        endpoint = 'ajax/Inp_Clinical_Supervision/updateClinicalSupervision.php';
      } else {
        endpoint = (treatment === 'medicines')
                     ? 'ajax/Inp_Clinical_Supervision/add_medication.php'
                     : 'ajax/Inp_Clinical_Supervision/add_investigation.php';
      }
      console.log('Endpoint:', endpoint);

      let payload = {
        mode:           treatment,
        record_name:  recordType,
        record_id:      recordId,
        patient_id:     patientId,
        application_id: appId,
        prescribed_by:  prescribedBy,
        performed_by:   performedBy,
        treatsment_status: status,
        remarks:        remarks,
        org_id:         orgId,
        items:          selectedItems,
        performed_on:   performed_on,
        original_mode: treatment,
        invnum: invnum
      };
      // console.log('Payload:', payload);

      $.post(endpoint, payload, function(resp) {
        resp = resp + '';
        switch (resp.trim()) {
          case '1':
            Swal.fire({
              icon:'success',
              title:'Success',
              text: treatment === 'medicines'
                    ? (recordId ? 'Medication updated.' : 'Medication added.')
                    : (recordId ? 'Investigation updated.' : 'Investigation added.')
            }).then(() => {
              resetForm();
              GetAppointment();
            });
            break;
          case '2':
            Swal.fire({ icon:'error', title:'Error', text:'Invalid request method.' });
            break;
          case '3':
            Swal.fire({ icon:'error', title:'Error', text:'Missing required fields on server-side.' });
            break;
          case '56':
            Swal.fire({ icon:'error', title:'Error', text:'This investigation has already been provided. To modify please use edit option in the list.' });
            break;
          case '57':
            Swal.fire({ icon:'error', title:'Error', text:'Failed to update investigation.' });
            break;
          case '58':
            Swal.fire({ icon:'error', title:'Error', text:'Failed to add charge.' });
            break;
          case '4':
            Swal.fire({ icon:'error', title:'Error', text:'Investigation is not available.' });
            break;
          case '99':
            Swal.fire({ icon:'error', title:'Unexpected', text:'An unknown error occurred.' });
            break;
          default:
            Swal.fire({ icon:'error', title:'Unexpected', text:'An unknown error occurred.' });
            console.log('Server replied:', resp);
        }
      });
      return;
    }

    Swal.fire({ icon:'error', title:'Error', text:'Unknown treatment type selected.' });
  });

  $('#cancelEditBtn').on('click', function() {
    resetForm();
  });                   
$("document").ready(function() {
  getPatientIds();
  GetAppointment();
});
  // $(document).ready(GetAppointment, getPatientIds);

//   function getPatientIds() {
//     var orgId = $("#organization_select").val();

//     $.ajax({
//         url: 'ajax/inpvitalsinfo/fetchpatientids.php',
//         method: 'POST',
//         data: {
//             orgId: orgId
//         },
//         success: function(response) {
//             $('#patient_select').html('<option value="">Select Patient ID</option>');

//             if (response && Array.isArray(response)) {
//                 response.forEach(function(id) {
//                     $('#patient_select').append('<option value="' + id.patientId + '">' + id.patientId + '</option>');
//                 });
//             } else {
//                 $('#patient_select').append('<option value="">No patient IDs available</option>');
//             }
//         },
//         error: function(error) {
//             console.error('AJAX Error:', error);
//         }
//     });
// }

  // Organization change handler: load patients, doctors, and staff
$('#organization_select').on('change', function() {
  const orgId = $(this).val();

  // Reset downstream fields
  $('#patient_select').empty().append('<option value="">Select Patient</option>');
  $('#prescribed_by').empty().append('<option value="">Select Prescriber</option>');
  $('#performed_by').empty().append('<option value="">Select Performer</option>');
  $('#application_id').val('').prop('readonly', false);
  const $staff = $('#staff_select');
  if ($staff.length) {
    $staff.empty().append('<option value="">Select Staff</option>');
  }
  if (typeof choicesProcedure !== 'undefined') {
    choicesProcedure.clearStore();
    choicesProcedure.setChoices(
      [{ id:'', label:'— Select a patient first —', disabled: true }],
      'id','label', true
    );
  }

  if (!orgId) return;

  // Load patients
  $.getJSON('ajax/Inp_Clinical_Supervision/getPatientsByOrg.php', { org_id: orgId })
    .done(function(list) {
      list.forEach(item => {
        $('#patient_select').append(
          `<option value="${item.patient_id}" data-app-id="${item.application_id}">
             ${item.patient_id} 
           </option>`
        );
      });
    })
    .fail(function() {
      Swal.fire({ icon: 'error', title: 'Error', text: 'Could not load patients.' });
    });

  // Load doctors for prescribed_by and performed_by
  $.getJSON('ajax/Inp_Clinical_Supervision/getDoctorsByOrg.php', { org_id: orgId })
    .done(function(doctors) {
      doctors.forEach(d => {
        $('#prescribed_by').append(`<option value="${d.id}">${d.name}</option>`);
        $('#performed_by').append(`<option value="${d.id}">${d.name}</option>`);
      });
    })
    .fail(function() {
      console.error('Failed to load doctors.');
    });
    

  if ($staff.length) {
    $.getJSON('ajax/Inp_Clinical_Supervision/getStaffByOrg.php', { org_id: orgId })
      .done(function(staffList) {
        staffList.forEach(s => {
          $staff.append(`<option value="${s.id}">${s.name}</option>`);
        });
      })
      .fail(function() {
        console.error('Failed to load staff.');
      });
  }
});


  function GetAppointment() {
    $.ajax({
      url: 'ajax/Inp_Clinical_Supervision/getClinicalSupervisionData.php',
      type: 'GET',
      success: function(data) {
        var org_id = '<?= $SessionOrgId ?>';
        if(data) {
                    $("#tableExport_wrapper").html(data);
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

  




 window.editClinical = function(type, id) {
  $.getJSON('ajax/Inp_Clinical_Supervision/getSingleClinicalRecord.php', {
    mode: type,
    record_id: id
  })
  .done(function(rec) {
    $('#edit_record_type').val(type);
    $('#edit_record_id').val(id);

    // 1) Organization: set, disable, trigger change to populate patient/prescriber/etc.
    $('#organization_select')
      .val(rec.org_id)
      .prop('disabled', true)
      .addClass('no-edit')
      .trigger('change');

    // 2) Override loadItems now so any subsequent trigger uses rec.items
    if (typeof loadItems === 'function' && typeof choicesProcedure !== 'undefined') {
      const origLoad = loadItems;
      loadItems = function(appId, orgId, treatmentType, callback) {
        origLoad(appId, orgId, treatmentType, function() {
          choicesProcedure.setChoiceByValue(rec.items || []);
          choicesProcedure.disable();
          $('#procedure_details').siblings('.choices').addClass('no-edit');
          loadItems = origLoad;  // restore
          if (callback) callback();
        });
      };
    }

    // 3) Load & set patient
    $.getJSON('ajax/Inp_Clinical_Supervision/getPatientsByOrg.php', { org_id: rec.org_id })
      .done(function(patients) {
        const $pat = $('#patient_select').empty().append('<option value="">Select Patient</option>');
        patients.forEach(item => {
          $pat.append(
            `<option value="${item.patient_id}" data-app-id="${item.application_id}">
               ${item.patient_id} 
             </option>`
          );
        });
        $pat.val(rec.patient_id).prop('disabled', true).addClass('no-edit');
        // 4) Application ID
        $('#application_id').val(rec.application_id || '').prop('readonly', false);

        // 5) Treatment Type: set and trigger change (which will call our overridden loadItems)
        setTimeout(function() {
          $('#treatment_type')
            .val(rec.mode)
            .prop('disabled', true)
            .addClass('no-edit')
            .trigger('change');
        }, 50);

        // 6) Load prescriber (doctors) and performer (staff)
        $.getJSON('ajax/Inp_Clinical_Supervision/getDoctorsByOrg.php', { org_id: rec.org_id })
          .done(function(doctors) {
            const $pres = $('#prescribed_by').empty().append('<option value="">Select Prescriber</option>');
            doctors.forEach(d => $pres.append(`<option value="${d.id}">${d.name}</option>`));
            $pres.val(rec.prescribed_by_id || '');
          });
        $.getJSON('ajax/Inp_Clinical_Supervision/getStaffByOrg.php', { org_id: rec.org_id })
          .done(function(staffList) {
            const $perf = $('#performed_by').empty().append('<option value="">Select Performer</option>');
            staffList.forEach(s => $perf.append(`<option value="${s.id}">${s.name}</option>`));
            $perf.val(rec.performed_by_id || '');
          });

        // 7) Status, remarks, dates
        $('#treatment_status').val(rec.status);
        $('#observations').val(rec.remarks);
        if (type === 'procedures') {
          $('#prescribed_date_div').hide().find('input').prop('required', false);
          $('#start_datetime_div, #end_datetime_div').show().find('input').prop('required', true);
          $('#start_datetime').val(rec.performed_from || '');
          $('#end_datetime').val(rec.performed_to || '');
        } else {
          $('#prescribed_date_div').show().find('input').prop('required', true);
          $('#start_datetime_div, #end_datetime_div').hide().find('input').prop('required', false);
          if (rec.performed_on) {
            $('#performed_on').val(rec.performed_on.replace(' ', 'T').substr(0,16));
          }
        }

        // 8) Finalize
        $('#submitBtn').text('Update');
        $('#cancelEditBtn').removeClass('hidden');
        window.scrollTo({ top: 0, behavior: 'smooth' });
      })
      .fail(function() {
        Swal.fire({ icon: 'error', title: 'Error', text: 'Could not load patients.' });
      });
  })
  .fail(function() {
    Swal.fire({ icon: 'error', title: 'Error', text: 'Failed to fetch record details.' });
  });
};



 $(document).on('mousedown', '.no-edit, .choices.no-edit .choices__inner', function(e) {
    e.preventDefault();
    Swal.fire({
      icon: 'warning',
      title: 'Cannot Edit',
      text: 'You cannot update this field directly. To change it you must delete the record and add a new one.'
    });
  });

  window.deleteClinical = function(type, id) {
    Swal.fire({
      title: 'Confirm Delete?',
      text: "This cannot be undone.",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
      if (result.isConfirmed) {
        $.post('ajax/Inp_Clinical_Supervision/deleteClinicalSupervision.php', {
          mode: type,
          record_id: id
        }, function(resp) {
          resp = resp + '';
          if (resp.trim() === '1') {
            Swal.fire({ icon:'success', title:'Deleted', text:'Record deleted.' })
              .then(() => { GetAppointment(); });
          } else {
            Swal.fire({ icon:'error', title:'Error', text:'Could not delete record.' });
          }
        });
      }
    });
  };

   function resetForm() {
  // 1. Reset hidden values and form
  $('#edit_record_type').val('');
  $('#edit_record_id').val('');
  $('#clinicalForm')[0].reset();

  // 2. Reset buttons
  $('#cancelEditBtn').addClass('hidden');
  $('#submitBtn').text('Submit');

  // 3. Re-enable and remove .no-edit on all dropdowns
  $('#organization_select').prop('disabled', false).removeClass('no-edit');
  $('#patient_select').prop('disabled', false).removeClass('no-edit');
  $('#treatment_type').prop('disabled', false).removeClass('no-edit');
  $('#prescribed_by').prop('disabled', false).removeClass('no-edit');
  $('#performed_by').prop('disabled', false).removeClass('no-edit');
  $('#treatment_status').prop('disabled', false).removeClass('no-edit');

  // 4. Reset Choices.js for procedure_details
  choicesProcedure.enable();
  choicesProcedure.clearStore();
  choicesProcedure.setChoices(
    [{ id: '', label: '— Select a patient & “Medicines” —', disabled: true }],
    'id', 'label', true
  );
  $('#procedure_details')
    .siblings('.choices')
    .removeClass('no-edit');

  // 5. Reset date fields visibility to default (optional)
  $('#prescribed_date_div').show().find('input').prop('required', true);
  $('#start_datetime_div, #end_datetime_div').hide().find('input').prop('required', false);

  //Explicitly reset select fields
  $('#patient_select').val('').trigger('change');
  $('#prescribed_by').val('').trigger('change');
  $('#performed_by').val('').trigger('change');
}

});
</script>
</body>
</html>
