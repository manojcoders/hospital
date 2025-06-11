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
        <h4 class="page-title m-b-0">Room Allocation</h4>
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
          <h4>Room Allocation</h4>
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
                  <select name="dept_id" id="dept_id" class="form-control" required>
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
                  <select name="ward_id" id="ward_id" class="form-control">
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
            </div>
            <!-- card-body -->

            <div class="card-footer text-center">
              <button type="submit" class="btn btn-success">Save Room & Beds</button>
            </div>
            </div>
            <!-- card -->

    </form>
  </section>
  <div class="card">
    <div class="card-header">
      <h4>Room Allocation List</h4>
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
    loadWards(orgId);
    GetRoomBedAllocations();

    $('#organizations').on('change', function() {
      const newOrgId = $(this).val();
      loadDepartments(newOrgId);
      loadWards(newOrgId);
    });

    $("#RoomFormId").submit(function(event) {
      // ... your form submission logic
      event.preventDefault();
      console.log("Submitting form...");

      var org_id = $("#organizations").val().trim();
      var room_bed_id = $("#room_bed_id").val();
      var dept_id = $("#dept_id").val().trim();
      var floor_number = $("#floor_number").val().trim();
      var ward_id = $("#ward_id").val().trim();
      var room_number = $("#room_number").val().trim();
      var number_of_beds = $("#number_of_beds").val().trim();
      var gender_restriction = $("#gender_restriction").val().trim();

      if (!org_id) {
        swal('', 'Please select Organization!', 'warning');
        return;
      }

      if (!dept_id) {
        swal('', 'Please select Department!', 'warning');
        return;
      }

      if (!floor_number) {
        swal('', 'Please enter Floor Number!', 'warning');
        return;
      }
      if (!ward_id) {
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
          console.log(data);
          if (data.status == 1) {
            swal('', 'Room and Beds Added Successfully', 'success');
            $('#RoomFormId')[0].reset();
            GetRoomBedAllocations();
          } else if (data.status == 2) {
            swal('', 'Room and Beds Updated Successfully', 'success').then(() => {
              $('#RoomFormId')[0].reset();
            GetRoomBedAllocations();
            });
          } else if (data.status == 0) {
            swal('', 'All fields Required!', 'warning');
          } else if (data.status === "ORG_MISSING") {
            swal('', 'Please select Organization!', 'warning');
          } else if (data.status === "DUPLICATE") {
            swal('', 'This room already exists. Please edit the existing entry.', 'warning');
            $('#RoomFormId')[0].reset();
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




  function fetchWardNames(org_id) {
    if (!org_id) {
      $('#ward_name').html('<option value="">Select Ward Name</option>');
      return;
    }

    $.ajax({
      url: 'ajax/get_ward_name.php', // Your PHP script
      method: 'GET',
      data: {
        org_id: org_id
      },
      dataType: 'json',
      success: function(data) {
        let options = '<option value="">Select Ward Name</option>';
        data.forEach(ward => {
          options += `<option value="${ward.ward_id}">${ward.ward_name}</option>`;
        });
        $('#ward_name').html(options);
      },
      error: function() {
        $('#ward_name').html('<option value="">Select Ward Name</option>');
      }
    });
  }

  function editRoomBed(id, dept_id, floor, ward_id, room_number, bedsCount, gender, orgId, features) {
    window.scrollTo({
      top: 0,
      behavior: 'smooth'
    });

    $('#room_bed_id').val(id);
    $('#organizations').val(orgId).trigger('change');

    loadDepartments(orgId);
    setTimeout(() => {
      $('#dept_id').val(dept_id);
    }, 500); // Delay to wait for AJAX response

    $('#floor_number').val(floor);

    loadWards(orgId);
    setTimeout(() => {
      $('#ward_id').val(ward_id);
    }, 500); // Delay to wait for AJAX response

    $('#room_number').val(room_number);
    $('#number_of_beds').val(bedsCount);
    $('#gender_restriction').val(gender);
    $('#room_features').val(features);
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

  function loadDepartments(orgId) {
    const $deptSelect = $('#dept_id');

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
    const $wardSelect = $('#ward_id');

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
</script>