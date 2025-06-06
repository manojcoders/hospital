<?php
// clinical_supervision.php

require_once("ajax/header.php");

// Pull session info
$SessionUserId = $_SESSION['security_id'] ?? '';
$SessionRoleId = $_SESSION['role_id']   ?? '';
$SessionOrgId  = $_SESSION['org_id']    ?? '';

// If the super-admin has pre-selected an org via GET (optional), capture it here:
$selectedOrg = isset($_GET['OrgId']) ? intval($_GET['OrgId']) : '';
if ($SessionRoleId !== '1') {
    // force to session org if not super-admin
    $selectedOrg = $SessionOrgId;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Clinical Supervision</title>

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

  <!-- DataTables CSS -->
  <link
    rel="stylesheet"
    href="https://cdn.datatables.net/1.13.5/css/jquery.dataTables.min.css"
  >
  <link
    rel="stylesheet"
    href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.dataTables.min.css"
  >

  <style>
    .hidden { display: none; }
    .form-group { margin-bottom: 1rem; }
    .mt-4 { margin-top: 1.5rem; }
  </style>
</head>
<body>
<div class="main-content">
  <section class="section">
    <!-- Breadcrumb -->
    <ul class="breadcrumb breadcrumb-style">
      <li class="breadcrumb-item">
        <h4 class="page-title m-b-0">Clinical Supervision</h4>
      </li>
      <li class="breadcrumb-item"><a href="dashboard.php"><i class="bi bi-house-fill"></i></a></li>
      <li class="breadcrumb-item">Clinical</li>
      <li class="breadcrumb-item">Supervision</li>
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
                  class="form-control form-select"
                  name="organization_select"
                  id="organization_select"
                  required
                >
                  <option value="">Select Organization</option>
                  <?php
                  $orgQuery  = "SELECT org_id, organization_name 
                                FROM organization 
                                WHERE status='1' 
                                ORDER BY organization_name ASC";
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
            <div class="form-group col-lg-3 col-sm-12">
              <label for="patient_select">Patient ID / Name <span class="text-danger">*</span></label>
              <select
                id="patient_select"
                class="form-control"
                name="patient_select"
                required
              >
                <option value="">Select Patient</option>
                <?php
                $orgToQuery  = intval($selectedOrg);
                $patientSql  = "
                  SELECT DISTINCT patient_id, full_name
                  FROM inp_patient_registration
                  WHERE status1 = '1'
                    AND org_id = '{$orgToQuery}'
                  ORDER BY full_name ASC
                ";
                $patientRes = mysqli_query($conn, $patientSql) or die(mysqli_error($conn));
                while ($prow = mysqli_fetch_assoc($patientRes)) {
                    $pid   = htmlspecialchars($prow['patient_id'], ENT_QUOTES, 'UTF-8');
                    $pname = htmlspecialchars($prow['full_name'], ENT_QUOTES, 'UTF-8');
                    echo "<option value=\"{$pid}\">{$pid} — {$pname}</option>";
                }
                ?>
              </select>
            </div>

            <!-- 3) Application ID (auto-filled via AJAX) -->
            <div class="form-group col-lg-3 col-sm-12">
              <label for="application_id">Application ID <span class="text-danger">*</span></label>
              <input
                type="text"
                class="form-control"
                id="application_id"
                name="application_id"
                readonly
                required
              >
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
                class="form-control"
                name="prescribed_by"
                required
              >
                <option value="">Select Prescribing Doctor</option>
                <?php
                $docSql = "
                  SELECT doc_id, doctor_name
                  FROM doctors
                  WHERE status = '1'
                    AND org_id = '{$orgToQuery}'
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

            <!-- 10) Performed By (server‐populated with staff) -->
            <div class="form-group col-lg-3 col-sm-12">
              <label for="performed_by">Performed By <span class="text-danger">*</span></label>
              <select
                id="performed_by"
                class="form-control"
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
            <div class="form-group col-lg-3 col-sm-12">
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
            <button type="button" class="btn btn-secondary hidden" id="cancelEditBtn">Cancel Edit</button>
          </div>
        </form>
      </div>
    </div>

    <!-- ==========================
         Clinical Supervision List
         ========================== -->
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
                <!-- The AJAX call will inject a <table id="tableExport1">…</table> here -->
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

<!-- jQuery (needed for DataTables, AJAX, etc.) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- DataTables JS + Buttons extension -->
<script src="https://cdn.datatables.net/1.13.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>

<!-- Choices.js library for searchable selects -->
<script src="https://cdn.jsdelivr.net/gh/bbbootstrap/libraries@main/choices.min.js"></script>
<!-- SweetAlert2 JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(function() {
  // Initialize Choices.js on #procedure_details
  let choicesProcedure = new Choices('#procedure_details', {
    searchEnabled: true,
    removeItemButton: true,
    shouldSort: false
  });

  // When “Patient” is selected, fetch its application_id via AJAX
  $('#patient_select').on('change', function() {
    const pid = $(this).val();
    if (!pid) {
      $('#application_id').val('');
      choicesProcedure.clearStore();
      choicesProcedure.setChoices(
        [{ id:'', label:'— Select a patient & “Medicines” —', disabled: true }],
        'id','label', true
      );
      return;
    }

    const orgId = $('#organization_select').val() || '<?= $SessionOrgId ?>';

    $.getJSON('ajax/Inp_Clinical_Supervision/get_app_id.php', {
      patient_id: pid,
      org_id: orgId
    })
    .done(function(data) {
      $('#application_id').val(data.appointment_id);

      // If a treatment type is already selected, reload its items
      const treatment = $('#treatment_type').val();
      if (
        treatment === 'medicines' ||
        treatment === 'investigations' ||
        treatment === 'procedures'
      ) {
        // No callback needed here, since this is just a manual reload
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

  // When “Treatment Type” changes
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
        return;
      }
      // Load the appropriate items
      loadItems(appId, orgId, treatment);
    } else {
      const placeholder2 = '— Select “Medicines”, “Investigations”, or “Procedures” to load —';
      choicesProcedure.clearStore();
      choicesProcedure.setChoices(
        [{ id:'', label: placeholder2, disabled: true }],
        'id','label', true
      );
    }
  });

  // ————————————————————————————————————————————————————————————————————————
  // loadItems(appId, orgId, treatmentType, doneCallback)
  //
  // This replaces your previous loadItems(…) so that we can invoke a callback
  // immediately after the <option> tags arrive and Choices.js has been re-initialized.
  // doneCallback() is optional; if provided, it is called once the new
  // <option> elements are present in the DOM.
  // ————————————————————————————————————————————————————————————————————————
  function loadItems(appId, orgId, treatmentType, doneCallback) {
    const url = 'ajax/Inp_Clinical_Supervision/get_prescription_options.php'
              + '?application_id=' + encodeURIComponent(appId)
              + '&org_id=' + encodeURIComponent(orgId)
              + '&treatment_type=' + encodeURIComponent(treatmentType);

    // We use jQuery .load() into a dummy <div> just like before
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

  // Intercept form submission for Add vs. Update
  $('#clinicalForm').on('submit', function(e) {
    e.preventDefault();

    const recordType   = $('#edit_record_type').val();   // "", "medicines", "investigations" or "procedures"
    const recordId     = $('#edit_record_id').val();     // if >0, we’re editing
    const treatment    = $('#treatment_type').val();
    const patientId    = $('#patient_select').val();
    const appId        = $('#application_id').val().trim();
    const orgId        = $('#organization_select').val().trim();
    const prescribedBy = $('#prescribed_by').val().trim();
    const performedBy  = $('#performed_by').val().trim();
    const status       = $('#treatment_status').val().trim();
    const remarks      = $('#observations').val().trim();
    const selectedItems= $('#procedure_details').val() || [];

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
        procedure_ids:  selectedItems,
        prescribed_by:  prescribedBy,
        performed_by:   performedBy,
        performed_from: performedFrom,
        performed_to:   performedTo,
        remarks:        remarks,
        org_id:         orgId
      };
      

      $.post(endpoint, payload, function(resp) {
        resp = resp + '';
        // console.log(resp);
        alert();
        switch (resp.trim()) {
          case '1':
            Swal.fire({
              icon:'success',
              title:'Success',
              text: recordId ? 'Procedure updated.' : 'Procedure added.'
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
          default:
            Swal.fire({ icon:'error', title:'Unexpected', text:'Server replied: ' + resp });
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


      let payload = {
        mode:           treatment,
        record_name:  recordType,
        record_id:      recordId,
        patient_id:     patientId,
        application_id: appId,
        prescribed_by:  prescribedBy,
        performed_by:   performedBy,
        status:         status,
        remarks:        remarks,
        org_id:         orgId,
        items:          selectedItems
      };
      console.log(payload);
exit();

      $.post(endpoint, payload, function(resp) {
        console.log(resp);
        resp = resp + ''; // ensure string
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
          default:
            Swal.fire({ icon:'error', title:'Unexpected', text:'Server replied: ' + resp });
        }
      });
      return;
    }

    Swal.fire({ icon:'error', title:'Error', text:'Unknown treatment type selected.' });
  });

  // Cancel Edit button resets form
  $('#cancelEditBtn').on('click', function() {
    resetForm();
  });

  // Immediately load the Clinical Supervision List on page load
  $(document).ready(GetAppointment);

  // ============================
  // get Show Data
  // ============================
  function GetAppointment() {
    $.ajax({
      url: 'ajax/Inp_Clinical_Supervision/getClinicalSupervisionData.php',
      type: 'GET',
      success: function(data) {
        var org_id = '<?= $SessionOrgId ?>';
        if (data) {
          $("#showMenusData").html(data);
          document.getElementById("clinicalForm").reset();
          $('#cancelEditBtn').addClass('hidden');
          $('#submitBtn').text('Submit');

          // Reset Choices placeholder
          choicesProcedure.clearStore();
          choicesProcedure.setChoices(
            [{ id:'', label:'— Select a patient & “Medicines” —', disabled: true }],
            'id','label', true
          );

          var buttons_array = [0,1,2,3,4,5,6,7,8];
          if (org_id === "0") {
            buttons_array = [0,1,2,3,4,5,6,7,8,9];
          }
          $("#tableExport1").DataTable({
            retrieve: true,
            dom: 'lBrftip',
            buttons: [
              { extend: 'copy',  exportOptions:{ columns: buttons_array } },
              { extend: 'excel', exportOptions:{ columns: buttons_array } },
              { extend: 'csv',   exportOptions:{ columns: buttons_array } },
              { extend: 'pdf',   exportOptions:{ columns: buttons_array } },
              { extend: 'print', exportOptions:{ columns: buttons_array } },
            ]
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
    }).done(function(rec) {
      $('#edit_record_type').val(type);
      $('#edit_record_id').val(id);

      $("#organization_select").val(rec.org_id);

      $("#patient_select").val(rec.patient_id).trigger('change');
          setTimeout(function() {
        $("#treatment_type").val(rec.mode).trigger('change');

      }, 1000);
        const origLoadItems = loadItems;
        loadItems = function(appId, orgId, treatmentType) {
          origLoadItems(appId, orgId, treatmentType, function() {
            let arr = rec.items;
            // choicesProcedure.clearStore();
            choicesProcedure.setChoiceByValue(arr);


            loadItems = origLoadItems;
          });
        };
        // alert(rec.status);

            $("#treatment_status").val(rec.status);


      $("#prescribed_by").val(rec.prescribed_by_id);
      $("#performed_by").val(rec.performed_by_id);

      if (type === 'procedures') {
        $('#prescribed_date_div').hide();
        $('#start_datetime_div, #end_datetime_div').show();
        $("#start_datetime").val(rec.performed_from);
        $("#end_datetime").val(rec.performed_to);
      } else {
        $('#prescribed_date_div').show();
        $('#start_datetime_div, #end_datetime_div').hide();
        if (rec.performed_on) {
          $("#performed_on").val(rec.performed_on.replace(' ', 'T').substring(0, 16));
        }
      }

      // 8) Swap the buttons to “Update” mode
      $('#submitBtn').text('Update');
      $('#cancelEditBtn').removeClass('hidden');

      // 9) Scroll up so the user sees the form
      window.scrollTo({ top: 0, behavior: 'smooth' });
    }).fail(function() {
      Swal.fire({ icon:'error', title:'Error', text:'Failed to fetch record details for editing.' });
    });
  };

  // ============================
  // Delete one record:
  // ============================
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

  // Reset everything back to “Add New” mode
  function resetForm() {
    $('#edit_record_type').val('');
    $('#edit_record_id').val('');
    $('#clinicalForm')[0].reset();
    $('#cancelEditBtn').addClass('hidden');
    $('#submitBtn').text('Submit');

    // Reset “Details” placeholder in Choices.js
    choicesProcedure.clearStore();
    choicesProcedure.setChoices(
      [{ id:'', label:'— Select a patient & “Medicines” —', disabled: true }],
      'id','label', true
    );

    // Show “performed_on” by default, hide “from/to”
    $('#prescribed_date_div').show().find('input').prop('required', true);
    $('#start_datetime_div, #end_datetime_div').hide().find('input').prop('required', false);
  }

});
</script>
</body>
</html>
