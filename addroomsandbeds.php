<?php
require_once("ajax/header.php");
?>

<style>
  .btn-group,
  .btn-group-vertical {
    position: relative;
    display: -webkit-inline-box;
    display: -ms-inline-flexbox;
    display: inline-flex;
    vertical-align: middle;
    margin-top: 20px;

  }
</style>
<div class="main-content">
  <section class="section">
    <ul class="breadcrumb breadcrumb-style">
      <li class="breadcrumb-item">
        <h4 class="page-title m-b-0">Room and Bed Allocation</h4>
      </li>
      <li class="breadcrumb-item">
        <a href="dashboard.php">
          <i class="feather icon-home"></i>
        </a>
      </li>
      <li class="breadcrumb-item">Services</li>
      <li class="breadcrumb-item">Add & Modify Allocation</li>
    </ul>


    <form method="POST" id="RoomFormId" action="">
      <input type="hidden" name="room_bed_id" id="room_bed_id" value="">
      <input type="hidden" name="org_id" id="org_id" value="<?= $SessionOrgId ?>">

      <div class="card mb-4">
        <div class="card-header">
          <h4>Room and Bed Allocation</h4>
        </div>
        <div class="card-body">
          <?php
          if ($SessionUserId == "1" && $SessionRoleId == "1") {
          ?>

            <div class="row">
              <div class="row mb-lg-5 mb-sm-3">
                <div class="form-group col-lg-4 col-sm-12">
                  <label for="Organization" class="Organization"> Organization <span class="text-danger">*</span></label>
                  <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-building-gear"></i></span>
                    <select class="form-control form-select organizations" name="organizations" id="organizations">
                      <option value="">Select Organization</option>
                      <?php
                      $GetOrganization = mysqli_query($conn, "SELECT org_id, organization_name FROM organization WHERE status='1' ORDER BY org_id ASC") or die(mysqli_error($conn));
                      while ($ResOrganization = mysqli_fetch_object($GetOrganization)) {
                        $selected = ($orgid == $ResOrganization->org_id) ? 'selected' : '';
                        echo "<option value='{$ResOrganization->org_id}' $selected>{$ResOrganization->organization_name}</option>";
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
            <!-- Room Details -->
            <h5 class="mb-3">Room Details</h5>
            <div class="row">
              <div class="form-group col-lg-4">
                <label for="department">Department <span class="text-danger">*</span></label>
                <div class="input-group">
                  <span class="input-group-text"><i class="bi bi-diagram-3"></i></span>
                  <select name="department" id="department" class="form-control" required>
                    <option value="">Select</option>
                  </select>
                </div>
              </div>

              <!-- Floor Number with Icon -->
              <div class="form-group col-lg-4">
                <label for="floor_number">Floor Number <span class="text-danger">*</span></label>
                <div class="input-group">
                  <span class="input-group-text"><i class="bi bi-building"></i></span>
                  <input type="number" class="form-control" id="floor_number" name="floor_number" required>
                </div>
              </div>

              <!-- Ward Name with Icon -->
              <div class="form-group col-lg-4">
                <label for="ward_name">Ward Name <span class="text-danger">*</span></label>
                <div class="input-group">
                  <span class="input-group-text"><i class="bi bi-hospital"></i></span>
                  <select name="ward_name" id="ward_name" class="form-control">
                    <option value="">Select Ward</option>

                  </select>
                </div>
              </div>

              <!-- Room Number with Icon -->
              <div class="form-group col-lg-4">
                <label for="room_number">Room Number <span class="text-danger">*</span></label>
                <div class="input-group">
                  <span class="input-group-text"><i class="bi bi-door-closed"></i></span>
                  <input type="text" class="form-control" id="room_number" name="room_number" required>
                </div>
              </div>

              <!-- Number of Beds with Icon -->
              <div class="form-group col-lg-4">
                <label for="number_of_beds">Number of Beds <span class="text-danger">*</span></label>
                <div class="input-group">
                  <span class="input-group-text"><i class="bi bi-box"></i></span>
                  <input type="number" class="form-control" id="number_of_beds" name="number_of_beds" min="1" required>
                </div>
              </div>

              <!-- Gender Restriction with Icon -->
              <div class="form-group col-lg-4">
                <label for="gender_restriction">Gender Restriction <span class="text-danger">*</span></label>
                <div class="input-group">
                  <span class="input-group-text"><i class="bi bi-gender-ambiguous"></i></span>
                  <select name="gender_restriction" id="gender_restriction" class="form-control" required>
                    <option value="">Select</option>
                    <option value="None">None</option>
                    <option value="Male">Male Only</option>
                    <option value="Female">Female Only</option>
                  </select>
                </div>
              </div>

              <!-- Room Features with Icon -->
              <div class="form-group col-lg-6">
                <label for="room_features">Room Features</label>
                <div class="input-group">
                  <span class="input-group-text"><i class="bi bi-sliders"></i></span>
                  <input type="text" class="form-control" id="room_features" name="room_features" placeholder="e.g., AC, WiFi, TV">
                </div>
              </div>
              <hr>

              <!-- Bed Details -->
              <!-- Bed Details with + button aligned right -->
              <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0">Bed Details</h5>
                <button type="button" class="btn btn-primary" title="Add Bed" onclick="addBed()">
                  <i class="fas fa-plus"></i>
                </button>
              </div>

              <div id="bed-section">
                <div class="bed-entry border p-3 mb-3">
                  <input type="hidden" name="beds[0][bed_id]" id="beds_0_bed_id" value="">
                  <div class="row">

                    <!-- Bed Number -->
                    <div class="form-group col-lg-4">
                      <label for="beds_0_bed_number">Bed Number <span class="text-danger">*</span></label>
                      <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-hash"></i></span>
                        <input type="text" name="beds[0][bed_number]" id="beds_0_bed_number" class="form-control" required>
                      </div>
                    </div>

                    <!-- Bed Type -->
                    <div class="form-group col-lg-4">
                      <label for="beds_0_bed_type">Bed Type <span class="text-danger">*</span></label>
                      <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-columns-gap"></i></span>
                        <select name="beds[0][bed_type]" id="beds_0_bed_type" class="form-control" required>
                          <option value="">Select Bed Type</option>

                        </select>
                      </div>
                    </div>

                    <!-- Bed Price -->
                    <div class="form-group col-lg-4">
                      <label for="beds_0_bed_price">Bed Price <span class="text-danger">*</span></label>
                      <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-currency-rupee"></i></span>
                        <input type="number" step="0.01" name="beds[0][bed_price]" id="beds_0_bed_price" class="form-control">
                      </div>
                    </div>

                    <!-- Bed Features -->
                    <div class="form-group col-lg-6">
                      <label for="beds_0_bed_features">Bed Features</label>
                      <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-tools"></i></span>
                        <input type="text" name="beds[0][bed_features]" id="beds_0_bed_features" class="form-control" placeholder="Oxygen, Monitor, etc.">
                      </div>
                    </div>

                  </div>
                </div>
              </div>

            </div> <!-- card-body -->

            <div class="card-footer text-center">
              <button type="submit" class="btn btn-success">Save Room & Beds</button>
            </div>
            </div> <!-- card -->
    </form>
  </section>
  <div class="card">
    <div class="card-header">
      <h4>Room and Bed Allocation List</h4>
    </div>

    <div class="card-body" id="showRoomBedData">
      <div class="col-12 col-md-12 table-responsive">
        <!-- Table data will be loaded here via AJAX -->
      </div>
    </div>
  </div>

</div>

<?php require_once("ajax/footer.php"); ?>
<script>
  $(document).ready(function() {
    const orgId = $('#organizations').val();
    loadDepartments(orgId);

    $('#organizations').on('change', function() {
      const newOrgId = $(this).val();
      loadDepartments(newOrgId);
    });
  });
  $(document).ready(function() {
    // $('#organizations').on('change', function() {
    //   const orgId = $(this).val();
    //   fetchWardNames(orgId);
    // });

    $("#RoomFormId").submit(function(event) {
      event.preventDefault();

      var org_id = $("#organizations").val().trim();
      var room_bed_id = $("#room_bed_id").val();
      var department = $("#department").val().trim();
      var floor_number = $("#floor_number").val().trim();
      var ward_name = $("#ward_name").val().trim();
      var room_number = $("#room_number").val().trim();
      var number_of_beds = $("#number_of_beds").val().trim();
      var gender_restriction = $("#gender_restriction").val().trim();

      if (!org_id) {
        swal('', 'Please select Organization!', 'warning');
        return;
      }

      if (!department) {
        swal('', 'Please select Department!', 'warning');
        return;
      }

      if (!floor_number) {
        swal('', 'Please enter Floor Number!', 'warning');
        return;
      }
      if (!ward_name) {
        swal('', 'Please select Ward Name!', 'warning');
        return;
      }

      if (!room_number) {
        swal('', 'Please enter Room Number!', 'warning');
        return;
      }

      if (!gender_restriction) {
        swal('', 'Please select Gender Restriction!', 'warning');
        return;
      }

      var formData = new FormData(this);

      $.ajax({
        url: 'ajax/inp_roombed/saveRoomBed.php',
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        dataType: 'json',
        success: function(data) {
          if (data.status == 1) {
            swal('', 'Room and Beds Added Successfully', 'success');
            $('#RoomFormId')[0].reset();
            GetRoomBedAllocations();
          } else if (data.status == 2) {
            swal('', 'Room and Beds Updated Successfully', 'success');
            $('#RoomFormId')[0].reset();
            $('#bed-section .bed-entry').not(':first').remove();
            $('#bed-section .bed-entry:first').find('input[type="text"], input[type="number"], input[type="hidden"]').val('');
            GetRoomBedAllocations();
          } else if (data.status == 0) {
            swal('', 'All fields Required!', 'warning');
          } else if (data.status === "ORG_MISSING") {
            swal('', 'Please select Organization!', 'warning');
          } else {
            swal('', 'Error occurred. Please try again.', 'error');
          }
        },
        error: function(xhr, status, error) {
          console.log("AJAX error:", error); 
          console.log("Status:", status);
          console.log("XHR Response:", xhr.responseText);
        }
      });
    });
  });


  function deleteBed(element) {
    const bedSection = $('#bed-section');
    const bedEntries = bedSection.find('.bed-entry');

    if (bedEntries.length > 1) {
      $(element).closest('.bed-entry').remove();
    } else {
      const lastEntry = $(element).closest('.bed-entry');
      lastEntry.find('input').val(''); 
    }
  }


  function addBed() {
    const bedSection = $('#bed-section');
    const bedEntries = bedSection.find('.bed-entry');
    const newIndex = bedEntries.length;

    const clone = bedEntries.first().clone();

    clone.find('input').each(function() {
      const name = $(this).attr('name');
      const id = $(this).attr('id');

      if (name) $(this).attr('name', name.replace(/beds\[\d+\]/, `beds[${newIndex}]`));
      if (id) {
        const newId = id.replace(/beds_\d+_/, `beds_${newIndex}_`);
        $(this).attr('id', newId);
        clone.find(`label[for="${id}"]`).attr('for', newId);
      }

      $(this).val('');
    });

    
    clone.find('.d-flex.justify-content-end').remove();

   
    const deleteHeader = $(`
    <div class="d-flex justify-content-end mb-2">
      <button type="button" class="btn btn-danger" onclick="deleteBed(this)" title="Remove Bed">
        <i class="fas fa-minus"></i>
      </button>
    </div>
  `);
    clone.prepend(deleteHeader);
    bedSection.append(clone);
  }

  // function fetchWardNames(org_id) {
  //   if (!org_id) {
  //     $('#ward_name').html('<option value="">Select Ward Name</option>');
  //     return;
  //   }

  //   $.ajax({
  //     url: 'ajax/get_ward_name.php', // Your PHP script
  //     method: 'GET',
  //     data: {
  //       org_id: org_id
  //     },
  //     dataType: 'json',
  //     success: function(data) {
  //       let options = '<option value="">Select Ward Name</option>';
  //       data.forEach(ward => {
  //         options += `<option value="${ward.ward_id}">${ward.ward_name}</option>`;
  //       });
  //       $('#ward_name').html(options);
  //     },
  //     error: function() {
  //       $('#ward_name').html('<option value="">Select Ward Name</option>');
  //     }
  //   });
  // }

//   function editRoomBed(id, department, floor, ward, number, bedsCount, gender, bedsJson, orgId, features) {
//     window.scrollTo({
//       top: 0,
//       behavior: 'smooth'
//     });
//     $('#room_bed_id').val(id);
//     $('#organizations').val(orgId);
//     loadDepartments(orgId);
//     setTimeout(() => {
//       $('#department').val(department);
//     }, 1000);
//     $('#floor_number').val(floor);
//     loadWards(orgId);
//     setTimeout(() => {
//       $('#ward_name').val(ward);
//     }, 500);
//     // $('#ward_name').val(ward);
//     $('#room_number').val(number);
//     $('#number_of_beds').val(bedsCount);
//     $('#gender_restriction').val(gender);
//     $('#room_features').val(features);

//     let beds = [];
//     try {
//       beds = JSON.parse(bedsJson);
//     } catch (e) {
//       console.error("Invalid JSON for beds", e);
//     }

//     // Clear existing beds
//     $('#bed-section').empty();

//     // Add new bed entries
//     beds.forEach((bed, index) => {
//       const bedHtml = `
//         <div class="bed-entry border p-3 mb-3">
//         <div class="d-flex justify-content-end mb-2">
//       <button type="button" class="btn btn-danger" onclick="deleteBed(this)" title="Remove Bed">
//         <i class="fas fa-minus"></i>
//       </button>
//     </div>
//             <input type="hidden" name="beds[${index}][bed_id]" id="beds_${index}_bed_id" value="${bed.bed_id || ''}">
//             <div class="row">
//                 <div class="form-group col-lg-4">
//       <label for="beds_${index}_bed_number">Bed Number <span class="text-danger">*</span></label>
//       <div class="input-group">
//         <span class="input-group-text"><i class="bi bi-hash"></i></span>
//         <input type="text" name="beds[${index}][bed_number]" id="beds_${index}_bed_number" class="form-control" value="${bed.bed_number}" required>
//       </div>
//     </div>

//                 <div class="form-group col-lg-4">
//   <label for="beds_${index}_bed_type">Bed Type <span class="text-danger">*</span></label>
//   <div class="input-group">
//     <span class="input-group-text"><i class="bi bi-columns-gap"></i></span>
//     <select name="beds[${index}][bed_type]" id="beds_${index}_bed_type" class="form-control bed-type-select" data-selected="${bed.bed_type}" required>
//       <option value="">Loading...</option>

//     </select>
//   </div>
// </div>
//     </div>
//                 <div class="form-group col-lg-4">
//       <label for="beds_${index}_bed_price">Bed Price <span class="text-danger">*</span></label>
//       <div class="input-group">
//         <span class="input-group-text"><i class="bi bi-currency-rupee"></i></span>
//         <input type="number" step="0.01" name="beds[${index}][bed_price]" id="beds_${index}_bed_price" class="form-control" value="${bed.bed_price}">
//       </div>
//     </div>
//                 <div class="form-group col-lg-6">
//       <label for="beds_${index}_bed_features">Bed Features</label>
//       <div class="input-group">
//         <span class="input-group-text"><i class="bi bi-tools"></i></span>
//         <input type="text" name="beds[${index}][bed_features]" id="beds_${index}_bed_features" class="form-control" value="${bed.bed_features}" placeholder="Oxygen, Monitor, etc.">
//       </div>
//     </div>
                
//             </div>
//         </div>`;
//       $('#bed-section').append(bedHtml);
//     });

//     $('#roomBedModal').modal('show');
//   }

// function editRoomBed(id, department, floor, ward, number, bedsCount, gender, bedsJson, orgId, features) {
//   window.scrollTo({ top: 0, behavior: 'smooth' });

//   $('#room_bed_id').val(id);
//   $('#organizations').val(orgId);

//   loadDepartments(orgId);
//   setTimeout(() => { $('#department').val(department); }, 1000);

//   $('#floor_number').val(floor);

//   loadWards(orgId);
//   setTimeout(() => { $('#ward_name').val(ward); }, 500);

//   $('#room_number').val(number);
//   $('#number_of_beds').val(bedsCount);
//   $('#gender_restriction').val(gender);
//   $('#room_features').val(features);

//   let beds = [];
//   try {
//     beds = JSON.parse(bedsJson);
//   } catch (e) {
//     console.error("Invalid JSON for beds", e);
//   }

//   $('#bed-section').empty();

//   beds.forEach((bed, index) => {
//     const bedHtml = `
//       <div class="bed-entry border p-3 mb-3">
//         <div class="d-flex justify-content-end mb-2">
//           <button type="button" class="btn btn-danger" onclick="deleteBed(this)" title="Remove Bed">
//             <i class="fas fa-minus"></i>
//           </button>
//         </div>
//         <input type="hidden" name="beds[${index}][bed_id]" id="beds_${index}_bed_id" value="${bed.bed_id || ''}">
//         <div class="row">
//           <div class="form-group col-lg-4">
//             <label for="beds_${index}_bed_number">Bed Number <span class="text-danger">*</span></label>
//             <div class="input-group">
//               <span class="input-group-text"><i class="bi bi-hash"></i></span>
//               <input type="text" name="beds[${index}][bed_number]" id="beds_${index}_bed_number" class="form-control" value="${bed.bed_number}" required>
//             </div>
//           </div>

//           <div class="form-group col-lg-4">
//             <label for="beds_${index}_bed_type">Bed Type <span class="text-danger">*</span></label>
//             <div class="input-group">
//               <span class="input-group-text"><i class="bi bi-columns-gap"></i></span>
//               <select name="beds[${index}][bed_type]" id="beds_${index}_bed_type" class="form-control bed-type-select" data-selected="${bed.bed_type}" required>
//                 <option value="">Loading...</option>
//               </select>
//             </div>
//           </div>
//         </div>

//         <div class="form-group col-lg-4">
//           <label for="beds_${index}_bed_price">Bed Price <span class="text-danger">*</span></label>
//           <div class="input-group">
//             <span class="input-group-text"><i class="bi bi-currency-rupee"></i></span>
//             <input type="number" step="0.01" name="beds[${index}][bed_price]" id="beds_${index}_bed_price" class="form-control" value="${bed.bed_price}">
//           </div>
//         </div>

//         <div class="form-group col-lg-6">
//           <label for="beds_${index}_bed_features">Bed Features</label>
//           <div class="input-group">
//             <span class="input-group-text"><i class="bi bi-tools"></i></span>
//             <input type="text" name="beds[${index}][bed_features]" id="beds_${index}_bed_features" class="form-control" value="${bed.bed_features}" placeholder="Oxygen, Monitor, etc.">
//           </div>
//         </div>
//       </div>`;

//     $('#bed-section').append(bedHtml);
//   });

//   // Load bed types from server and set the selected value on each dropdown
//   if (orgId) {
//     $.ajax({
//       url: 'ajax/inp_roombed/get_bed_type.php',
//       type: 'GET',
//       data: { org_id: orgId },
//       dataType: 'json',
//       success: function(bedTypes) {
//         $('.bed-type-select').each(function() {
//           const $select = $(this);
//           const selectedVal = $select.attr('data-selected');

//           let options = '<option value="">Select Bed Type</option>';
//           bedTypes.forEach(function(bed) {
//             options += `<option value="${bed.bed_type_id}"${bed.bed_type_id == selectedVal ? ' selected' : ''}>${bed.bed_type_name}</option>`;
//           });

//           $select.html(options);
//         });
//       },
//       error: function() {
//         $('.bed-type-select').html('<option value="">Select Bed Type</option>');
//       }
//     });
//   }

//   $('#roomBedModal').modal('show');
// }


function editRoomBed(id, department, floor, ward, number, bedsCount, gender, bedsJson, orgId, features) {
  window.scrollTo({ top: 0, behavior: 'smooth' });

  $('#room_bed_id').val(id);
  $('#organizations').val(orgId).trigger('change');

  loadDepartments(orgId);
  setTimeout(() => { $('#department').val(department); }, 1000);

  $('#floor_number').val(floor);

  loadWards(orgId);
  setTimeout(() => { $('#ward_name').val(ward); }, 500);

  $('#room_number').val(number);
  $('#number_of_beds').val(bedsCount);
  $('#gender_restriction').val(gender);
  $('#room_features').val(features);

  let beds = [];
  try {
    beds = JSON.parse(bedsJson);
  } catch (e) {
    console.error("Invalid JSON for beds", e);
  }

  $('#bed-section').empty();

  beds.forEach((bed, index) => {
    const bedHtml = `
      <div class="bed-entry border p-3 mb-3">
        <div class="d-flex justify-content-end mb-2">
          <button type="button" class="btn btn-danger" onclick="deleteBed(this)" title="Remove Bed">
            <i class="fas fa-minus"></i>
          </button>
        </div>
        <input type="hidden" name="beds[${index}][bed_id]" id="beds_${index}_bed_id" value="${bed.bed_id || ''}">
        <div class="row">
          <div class="form-group col-lg-4">
            <label for="beds_${index}_bed_number">Bed Number <span class="text-danger">*</span></label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-hash"></i></span>
              <input type="text" name="beds[${index}][bed_number]" id="beds_${index}_bed_number" class="form-control" value="${bed.bed_number}" required>
            </div>
          </div>

          <div class="form-group col-lg-4">
            <label for="beds_${index}_bed_type">Bed Type <span class="text-danger">*</span></label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-columns-gap"></i></span>
              <select name="beds[${index}][bed_type]" id="beds_${index}_bed_type" class="form-control bed-type-select" data-selected="${bed.bed_type}" required>
                <option value="">Loading...</option>
              </select>
            </div>
          </div>
        </div>

        <div class="form-group col-lg-4">
          <label for="beds_${index}_bed_price">Bed Price <span class="text-danger">*</span></label>
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-currency-rupee"></i></span>
            <input type="number" step="0.01" name="beds[${index}][bed_price]" id="beds_${index}_bed_price" class="form-control" value="${bed.bed_price}">
          </div>
        </div>

        <div class="form-group col-lg-6">
          <label for="beds_${index}_bed_features">Bed Features</label>
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-tools"></i></span>
            <input type="text" name="beds[${index}][bed_features]" id="beds_${index}_bed_features" class="form-control" value="${bed.bed_features}" placeholder="Oxygen, Monitor, etc.">
          </div>
        </div>
      </div>`;

    $('#bed-section').append(bedHtml);
  });

  
  if (orgId) {
    $.ajax({
      url: 'ajax/inp_roombed/get_bed_type.php',
      type: 'POST',
      data: { org_id: orgId },
      dataType: 'json',
      success: function(bedTypes) {
        if (Array.isArray(bedTypes)) {
  $('.bed-type-select').each(function() {
    const $select = $(this);
    const selectedVal = $select.attr('data-selected');

    let options = '<option value="">Select Bed Type</option>';
    bedTypes.forEach(function(bed) {
      options += `<option value="${bed.bed_type_id}"${bed.bed_type_id == selectedVal ? ' selected' : ''}>${bed.bed_type_name}</option>`;
    });

    $select.html(options);
  });
} else {
  console.error("Invalid bedTypes response:", bedTypes);
}
      },
      error: function() {
        $('.bed-type-select').html('<option value="">Select Bed Type</option>');
      }
    });
  }

  $('#roomBedModal').modal('show');
}
  function deleteRoomBed(room_bed_id, room_number) {
    swal({
      title: "Are you sure?",
      text: "Do you want to delete this Room?",
      icon: "warning",
      buttons: true,
      dangerMode: true,
    }).then((willDelete) => {
      if (willDelete) {
        $.ajax({
          url: 'ajax/inp_roombed/deleteRoomBed.php',
          type: 'POST',
          data: {
            'room_bed_id': room_bed_id
          },
          success: function(data) {
            if (data == 1) {
              swal('', 'Deleted Successfully', 'success').then(() => {
                $('#RoomFormId')[0].reset(); // Clear form
                $('#bed-section .bed-entry').not(':first').remove();
                $('#bed-section .bed-entry:first').find('input[type="text"], input[type="number"], input[type="hidden"]').val('');
                GetRoomBedAllocations();
              });
            } else {
              swal('', 'Error occurred. Please try again', 'error');
            }
          },
          error: function(err) {
            console.log(err);
          }
        });
      }
    });
  }

  function GetRoomBedAllocations() {
    var org_id = '<?= $SessionOrgId ?>'; 

    $.ajax({
      url: 'ajax/inp_roombed/getRoomBedAllocations.php',
      type: 'GET',
      success: function(data) {
        if (data) {
          $("#showRoomBedData").html(data);
          document.getElementById("RoomBedFormId")?.reset(); 

          var buttons_array = [0, 1, 2, 3, 4];
          if (org_id !== "0") {
            buttons_array = [0, 1, 2, 3];
          }

          $("#roomBedTable").dataTable({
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
            ],
          });
        }
      },
      error: function(err) {
        console.log(err);
      }
    });
  }

  $(document).ready(function() {
    GetRoomBedAllocations();
  });

  function addNewBedRow() {
    let newRow = `
    <div class="bedRow">
      <input type="text" name="bed_name[]" placeholder="Bed Name">
      <input type="hidden" class="bed_id" name="bed_id[]" value="">
      <button type="button" class="deleteBed">➖</button>
    </div>
  `;
    $('#bed-section').append(newRow); 
  }

  let deletedBeds = []; 

  $(document).on('click', '.deleteBed', function() {
    var bedRow = $(this).closest('.bedRow');
    var bedId = bedRow.find('.bed_id').val();

    if (bedId) {
      deletedBeds.push(bedId);
      $('#deletedBedsInput').val(JSON.stringify(deletedBeds));
    }

    bedRow.remove();

    if ($('.bedRow').length === 0) {
      addNewBedRow();
    }
  });

  function fetchBedTypes(orgId) {
  $.ajax({
    url: 'ajax/inp_roombed/get_bed_type.php',
    type: 'POST', // ✅ Use POST to match your PHP script
    data: { org_id: orgId },
    dataType: 'json',
    success: function (bedTypes) {
      if (Array.isArray(bedTypes)) {
        $('.bed-type-select').each(function () {
          const $select = $(this);
          const selectedVal = $select.attr('data-selected'); // read value to preselect
          let options = '<option value="">Select Bed Type</option>';
          bedTypes.forEach(function (bed) {
            options += `<option value="${bed.bed_type_id}"${bed.bed_type_id == selectedVal ? ' selected' : ''}>${bed.bed_type_name}</option>`;
          });
          $select.html(options);
        });
      } else {
        console.error("Invalid bedTypes response:", bedTypes);
      }
    },
    error: function (xhr, status, error) {
      console.error("Error fetching bed types:", error);
      $('.bed-type-select').html('<option value="">Select Bed Type</option>');
    }
  });
}

  $(document).ready(function() {
    const orgId = $('#organizations').val();
    if (orgId) fetchBedTypes(orgId);

    $('#organizations').on('change', function() {
      const newOrgId = $(this).val();
      fetchBedTypes(newOrgId);
    });
  });

  function loadDepartments(orgId) {
    const $deptSelect = $('#department');

    if (!orgId) {
      $deptSelect.html('<option value="">Select Department</option>');
      return;
    }

    $.ajax({
      url: 'ajax/inp_roombed/getDept.php',
      type: 'POST',
      data: {
        org_id: orgId
      },
      dataType: 'html',
      success: function(response) {
        $deptSelect.html(response);
      },
      error: function() {
        $deptSelect.html('<option value="">Select Department</option>');
      }
    });
  }

  function loadWards(orgId) {
    const $wardSelect = $('#ward_name');

    if (!orgId) {
      $wardSelect.html('<option value="">Select Ward</option>');
      return;
    }

    $.ajax({
      url: 'ajax/inp_roombed/get_ward_name.php',
      type: 'POST',
      data: {
        org_id: orgId
      },
      dataType: 'html',
      success: function(response) {
        $wardSelect.html(response);
      },
      error: function() {
        $wardSelect.html('<option value="">Select Ward</option>');
      }
    });
  }

  function loadBedTypes(orgId) {
    alert(orgId);
    const $bedTypeSelect = $('#beds_0_bed_type');

    if (!orgId) {
      $bedTypeSelect.html('<option value="">Select Bed Type</option>');
      return;
    }

    $.ajax({
      url: 'ajax/inp_roombed/get_bed_type.php',
      type: 'POST',
      data: {
        org_id: orgId
      },
      dataType: 'html',
      success: function(response) {
        console.log(response);
        
        $bedTypeSelect.html(response);
      },
      error: function() {
        $bedTypeSelect.html('<option value="">Select Bed Type</option>');
      }
    });
  }

  $(document).ready(function() {
    const orgId = $('#organizations').val();
    loadDepartments(orgId);
    loadWards(orgId);
    loadBedTypes(orgId);

    $('#organizations').on('change', function() {
      const newOrgId = $(this).val();
      loadDepartments(newOrgId);
      loadWards(newOrgId);
      loadBedTypes(newOrgId);
    });
  });
</script>