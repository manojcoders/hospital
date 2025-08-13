<?php
require_once("ajax/header.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Patient Overall Info Flow</title>
  <style>
.custom-timeline-container::before {
  content: "";
  position: absolute;
  top: 0;
  bottom: 0;
  left: 272px; 
  width: 3px;
  background-color: blue;
  z-index: 0;
}


  .timeline-step {
    position: relative;
    margin-bottom: 55px;
    width: 600px;
    left: 300px;
    z-index: 1;
  }

  .dot {
    width: 16px;
    height: 16px;
    background-color:rgb(0, 132, 255);
    border: 3px solid white;
    border-radius: 50%;
    position: absolute;
    left: -35px;
    top: 14px;
    box-shadow: 0 0 0 2px #007bff;
  }

  .accordion-card {
    background-color: #fff;
    border-radius: 6px;
    border: 1px solid #ddd;
    box-shadow: 0 2px 6px rgba(0,0,0,0.08);
    overflow: hidden;
    transition: all 0.3s ease;
  }

  .accordion-header {
    padding: 15px 20px;
    font-weight: 600;
    cursor: pointer;
    background-color: #f8f9fa;
    display: flex;
    justify-content: space-between;
    align-items: center;
  }

  .accordion-header:hover {
    background-color: #e9ecef;
  }

  .accordion-body {
    display: none;
    padding: 15px 20px;
    border-top: 1px solid #ddd;
  }

  .accordion-card.active .accordion-body {
    display: block;
  }

  .accordion-card .arrow {
    transition: transform 0.2s ease;
  }

  .accordion-card.active .arrow {
    transform: rotate(180deg);
  }

  .btn {
    background-color: #007bff;
    color: white;
    border: none;
    padding: 6px 12px;
    border-radius: 4px;
    cursor: pointer;
    font-size: 13px;
  }

  .btn:hover {
    background-color: #0056b3;
  }
  
  .timeline-left-content {
    position: absolute;
    left: -220px;
    top: 0;
    width: 180px;
    text-align: right;
    padding-right: 20px;
    margin: 0;
    line-height: 1.4;
  }
  
  .accordion-header span:first-child {
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }
  
  .patient-info-header {
    font-weight: bold;
    margin-bottom: 5px;
  }

  .arrow.rotated {
  transform: rotate(180deg);
}
</style>

</head>
<body>

<!-- Search Form -->
<div class="main-content">
    <section class="section">
        <ul class="breadcrumb breadcrumb-style ">
            <li class="breadcrumb-item">
                <h4 class="page-title m-b-0">PATIENT OVERALL INFO</h4>
            </li>
            <li class="breadcrumb-item">
                <a href="dashboard.php">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-home">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                        <polyline points="9 22 9 12 15 12 15 22"></polyline>
                    </svg>
                </a>
            <li class="breadcrumb-item active">Reports</li>
            <li class="breadcrumb-item active">IP Investigation Reports</li>
        </ul>
        <div class="card">
            <div class="card-header">
                <h4> Patient Overall Info</h4>
            </div>
            <div class="col-12 col-md-12 col-lg-12">
                <form method="POST" id="FormId" action="" enctype="multipart/form-data" class="needs-validation" novalidate="">
                    <input type="hidden" name="patient_code" id="patient_code" value="">
                    <div class="card-body">
                        <?php
                        if ($SessionUserId == "1" && $SessionRoleId == "1") {
                        ?>

                            <div class="row">
                                <div class="row mb-lg-5 mb-sm-3">
                                    <div class="form-group col-lg-4 col-sm-12">
                                        <label for="Organization" class="Organization"> Organization <span class="text-danger">*</span></label>
                                        <select class="form-control form-select organizations " name="organizations" id="organizations">
                                            <option value="">Select Organization</option>
                                            <?php
                                            $GetOrganization = mysqli_query($conn, "SELECT org_id, organization_name FROM organization WHERE status='1' ORDER BY org_id ASC") or die(mysqli_error($conn));
                                            while ($ResOrganization = mysqli_fetch_object($GetOrganization)) {
                                            ?>
                                                <option value="<?= $ResOrganization->org_id ?>"><?= $ResOrganization->organization_name ?></option>
                                            <?php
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
                        <div class="row">
                            <div class="form-group col-lg-3 col-sm-12">
                                <label for=""> Patient ID <span class="text-danger">*</span> </label>
                                <select class="form-control form-select select2" name="appoint_unicode" id="appoint_unicode" required>
                                    <option value="">Select Patient ID</option>
                                </select>
                            </div>

                            <div class="form-group col-lg-4 col-sm-12">
                                <!-- <label for=""> Application ID <span class="text-danger">*</span> </label>
                                <input type="text" class="form-control" name="appointID" id="appointID" readonly required> -->
                                <label for="appointID">Application Number<span class="text-danger">*</span></label>
                                  <div class="input-group">
                                      <input type="text" class="form-control" name="appointID" id="appointID" placeholder="Enter Application ID">
                                      <button type="button" class="btn btn-outline-secondary" style="color:grey !important;background-color:white!important;border:1px solid grey !important" onclick="enableAppIdEdit()" id="editAppIdBtn"><i class="fa fa-edit"></i></button>
                                    <button type="button" class="btn btn-primary" onclick="checkApplicationId()"><i class="bi bi-check2-circle"></i></button>
                                          
                                    </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="card-footer text-center">
                                <button type="button" class="btn btn-primary" name="saveData" id="saveData" value="" onclick="loadPatientFlow()">Submit</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>
    <div class="card">
        <div class="card-header">
            <h4> Patient Overall Info</h4>
        </div>

        <div class="card-body" id="showData">
            <!-- Timeline will be displayed here -->
        </div>
    </div>
</div>


<div id="fullTimelineTemplate" style="display:none;">
  <div style="position: relative;">
   <div class="custom-timeline-container">
    </div>
    <!-- Admission Details -->
    <div class="timeline-step">
      <div class="timeline-left-content patient-info">
        <!-- Will be filled with patient info and admission date -->
      </div>
      <div class="dot"></div>
      <div class="accordion-card">
        <div class="accordion-header admitted-on-header" onclick="toggleAccordion(this)">
          <span class = "accordion-title"></span>
          <span class="arrow">&#9660;</span>
        </div>
        <div class="accordion-body admitted-on-body">
          <!-- Only reason will be shown here -->
        </div>
      </div>
    </div>

    <!-- Package Name -->
    <div class="timeline-step">
      <div class="timeline-left-content package-info">
        <!-- Will be filled with package info -->
      </div>
      <div class="dot"></div>
      <div class="accordion-card">
        <div class="accordion-header" onclick="toggleAccordion(this)">
          <span class = "accordion-title"></span>
          <span class="arrow">&#9660;</span>
        </div>
        <div class="accordion-body package-body">
          <!-- <button class="btn">View</button> -->
        </div>
      </div>
    </div>

    <!-- Vitals/Signs -->
    <div class="timeline-step">
      <div class="timeline-left-content vitals-info">
        <!-- Will be filled with vitals info -->
      </div>
      <div class="dot"></div>
      <div class="accordion-card">
        <div class="accordion-header" onclick="toggleAccordion(this)">
          <span class = "accordion-title"></span>
          <span class="arrow">&#9660;</span>
        </div>
        <div class="accordion-body vitals-body">
          <!-- <button class="btn">View</button> -->
        </div>
      </div>
    </div>

    <!-- Doctor -->
    <div class="timeline-step">
      <div class="timeline-left-content doctor-info">
        <!-- Will be filled with doctor info -->
      </div>
      <div class="dot"></div>
      <div class="accordion-card">
        <div class="accordion-header" onclick="toggleAccordion(this)">
          <span class = "accordion-title"></span>
          <span class="arrow">&#9660;</span>
        </div>
        <div class="accordion-body doctor-body">
         
        </div>
      </div>
    </div>

    <!-- Bed Details -->
    <div class="timeline-step">
      <div class="timeline-left-content bed-info">
        <!-- Will be filled with bed info -->
      </div>
      <div class="dot"></div>
      <div class="accordion-card">
        <div class="accordion-header" onclick="toggleAccordion(this)">
          <span class = "accordion-title"></span>
          <span class="arrow">&#9660;</span>
        </div>
        <div class="accordion-body bed-body">
          <!-- <button class="btn">View</button> -->
        </div>
      </div>
    </div>

   
    <!-- <div class="timeline-step">
      <div class="timeline-left-content notes-info">
        
      </div>
      <div class="dot"></div>
      <div class="accordion-card">
        <div class="accordion-header" onclick="toggleAccordion(this)">
          <span>Doctor's Note</span>
          <span class="arrow">&#9660;</span>
        </div>
        <div class="accordion-body">
         
        </div>
      </div>
    </div> -->

    <!-- Procedures -->
    <div class="timeline-step">
      <div class="timeline-left-content procedures-info">
        <!-- Will be filled with procedures info -->
      </div>
      <div class="dot"></div>
      <div class="accordion-card">
        <div class="accordion-header" onclick="toggleAccordion(this)">
          <span class = "accordion-title"></span>
          <span class="arrow">&#9660;</span>
        </div>
        <div class="accordion-body procedure-body">
          <!-- <button class="btn">View</button> -->
        </div>
      </div>
    </div>

    <!-- Medicines Given -->
   <div class="timeline-step">
  <div class="timeline-left-content medicines-info"></div>
  <div class="dot"></div>
  <div class="accordion-card">
    <div class="accordion-header" onclick="toggleAccordion(this)">
      <span class="accordion-title"></span>
      <span class="arrow">&#9660;</span>
    </div>
    <div class="accordion-body medicines-body"></div>
  </div>
</div>


    <!-- Scheme Name -->
    <div class="timeline-step">
      <div class="timeline-left-content scheme-info">
        <!-- Will be filled with scheme info -->
      </div>
      <div class="dot"></div>
      <div class="accordion-card">
        <div class="accordion-header" onclick="toggleAccordion(this)">
          <span class = "accordion-title"></span>
          <span class="arrow">&#9660;</span>
        </div>
        <div class="accordion-body schemes-body">
          <!-- <button class="btn">View</button> -->
        </div>
      </div>
    </div>

    <!-- Investigations -->
    <div class="timeline-step">
      <div class="timeline-left-content investigations-info">
        <!-- Will be filled with investigations info -->
      </div>
      <div class="dot"></div>
      <div class="accordion-card">
        <div class="accordion-header" onclick="toggleAccordion(this)">
          <span class = "accordion-title"></span>
          <span class="arrow">&#9660;</span>
        </div>
        <div class="accordion-body investigation-body">
          <!-- <button class="btn">View</button> -->
        </div>
      </div>
    </div>

    <!-- Discharge -->
    <div class="timeline-step">
      <div class="timeline-left-content discharge-info">
        <!-- Will be filled with discharge info -->
      </div>
      <div class="dot"></div>
      <div class="accordion-card">
        <div class="accordion-header" onclick="toggleAccordion(this)">
          <span class = "accordion-title"></span>
          <span class="arrow">&#9660;</span>
        </div>
        <div class="accordion-body discharge-body">
          <!-- <button class="btn">View</button> -->
        </div>
      </div>
    </div>

    <!-- Billing -->
    <div class="timeline-step">
      <div class="timeline-left-content billing-info">
        <!-- Will be filled with billing info -->
      </div>
      <div class="dot"></div>
      <div class="accordion-card">
        <div class="accordion-header" onclick="toggleAccordion(this)">
          <span class = "accordion-title"></span>
          <span class="arrow">&#9660;</span>
        </div>
        <div class="accordion-body billing-body">
          <!-- <button class="btn">View</button> -->
        </div>
      </div>
    </div>

    <!-- Final Prescription -->
    <div class="timeline-step">
      <div class="timeline-left-content prescription-info">
        <!-- Will be filled with prescription info -->
      </div>
      <div class="dot"></div>
      <div class="accordion-card">
        <div class="accordion-header" onclick="toggleAccordion(this)">
          <span class = "accordion-title"></span>
          <span class="arrow">&#9660;</span>
        </div>
        <div class="accordion-body final-body">
          <!-- <button class="btn">View</button> -->
        </div>
      </div>
    </div>
   
  </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>

<script>
  function toggleAccordion(header) {
  const allCards = document.querySelectorAll('.accordion-card');
  const currentCard = header.closest('.accordion-card');

  allCards.forEach(card => {
    if (card !== currentCard) {
      card.classList.remove('active');
      const arrow = card.querySelector('.arrow');
      if (arrow) arrow.classList.remove('rotated');
    }
  });

  currentCard.classList.toggle('active');
  const currentArrow = header.querySelector('.arrow');
  if (currentArrow) currentArrow.classList.toggle('rotated');
}



  $(document).ready(function () {
    fetchPatientdId();
    $("#organizations").change(function () {
      fetchPatientdId();
    });

    $("#appoint_unicode").on("change", function () {
      loadApplicationIds();
    });

    // $("#appointID").on("change", loadPatientFlow);

  });

  function fetchPatientdId() {
    var orgId = $("#organizations").val();

    $.ajax({
      url: "ajax/inpvitalsinfo/reportsbasedpatientids.php",
      method: "GET",
      dataType: "json",
      data: { orgId: orgId },
      success: function (data) {
        const patientIdSelect = $("#appoint_unicode");
        const applicationIdInput = $("#appointID");

        patientIdSelect.empty().append('<option value="">Select Patient ID</option>');
        applicationIdInput.val('');

        data.forEach(function (item) {
          patientIdSelect.append(
            `<option value="${item.patient_id}" data-appid="${item.appointment_id}">
              ${item.patient_id}
            </option>`
          );
        });

        // patientIdSelect.on('change', function () {
        //   const selectedOption = $(this).find("option:selected");
        //   const appId = selectedOption.data("appid") || '';
        //   applicationIdInput.val(appId);
        // });
      },
      error: function (xhr, status, error) {
        console.error("Error fetching patient data: ", error);
      }
    });
  }

  function loadApplicationIds() {
        const patientId = $('#appoint_unicode').val();
        var orgId = $("#organizations").val();
        if (patientId !== "") {
            $.ajax({
                url: 'ajax/inpvitalsinfo/reportsbasedappids.php',
                type: 'GET',
                data: { patient_id: patientId,org_id:orgId },
                dataType: 'json',
                success: function(data) {
                    $('#appointID').val(data.appointment_id);
                    $('#appointID').prop('readonly', true);
                    // fetchvitals();
                },
                error: function(xhr, status, error) {
                    console.error('Error:', error);
                }
            });
        }
    }

    function checkApplicationId() {
        const appId = $('#appointID').val().trim();
        var orgId = $("#organizations").val();
        if (appId === "") {
            alert("Please enter Application ID");
            return;
        }
        $.ajax({
            url: 'ajax/inpvitalsinfo/get_patient_id.php',
            type: 'GET',
            data: { appointment_id: appId,org_id:orgId },
            success: function (response) {
                if (response.status === 'success') {
                    $('#appoint_unicode').val(response.patient_id).trigger('change');
                    $('#appointID').prop('readonly', true);
                    $('#editAppIdBtn').show();
                    $('#appoint_unicode').prop('disabled', false);
                } else {
                    alert("No matching patient found for this Application ID.");
                }
            },
            error: function () {
                alert("Error while fetching patient data.");
            }
        });
    }

    function enableAppIdEdit() {
        $('#appointID').prop('readonly', false).focus();
    }

  // function fetchAppIds(patientId) {
  //   var orgId = $("#organizations").val();

  //   $.getJSON("ajax/inpatient/inp_prescriptionreports/inp_fetch_app_ids.php", { org_id: orgId, patient_id: patientId }, function (data) {
  //     if (data && data.length > 0) {
  //       const latestAppId = data[0];
  //       $("#appointID").val(latestAppId);
  //       loadPatientFlow();
  //     } else {
  //       $("#appointID").val('');
  //       $("#showData").hide();
  //     }
  //   });
  // }

      function renderAdmission(data) {
  let leftHtml = '';
  let rightHtml = '';

  // Left content: admission date + name/phone
  if (data.admission_date) {
    const parts = data.admission_date.split(' ');
    if (parts[0]) leftHtml += `<div>${parts[0]}</div>`;
    if (parts[1]) leftHtml += `<div>${parts[1]}</div>`;
  }

  if (data.full_name || data.mobile_number) {
    leftHtml += `<div class="patient-info-header">${data.full_name || ''}${data.full_name && data.mobile_number ? ' / ' : ''}${data.mobile_number || ''}</div>`;
  }

  // Right content
  rightHtml += `<div><strong>Patient Details:</strong> 
    ${data.full_name ? `<strong>Name:</strong> ${data.full_name}` : ''}
    ${data.age ? ` <strong>/ Age:</strong> ${data.age}` : ''}
    ${data.gender ? ` <strong>/ Gender:</strong> ${data.gender}` : ''}
    ${data.blood_group ? ` <strong>/ Blood Group:</strong> ${data.blood_group}` : ''}
  </div>`;

  if (data.admission_date) {
    const parts = data.admission_date.split(' ');
    if (parts[0]) rightHtml += `<div><strong>Admitted on:</strong> ${parts[0]}</div>`;
  }

  if (data.reason_for_admission) {
    rightHtml += `<div><strong>Reason:</strong> ${data.reason_for_admission}</div>`;
  } else {
    rightHtml += `<div>No reason specified</div>`;
  }

  if (data.doctor_name) {
    rightHtml += `<div><strong>Consulted Doctor:</strong> ${data.doctor_name}</div>`;
  }

  if (data.package_name) {
    rightHtml += `<p><strong>Package:</strong> ${data.package_name}</p>`;
  }

  
  if (Array.isArray(data.bed_details) && data.bed_details.length > 0) {
    const firstEntry = data.bed_details[0];
    const allocDate = firstEntry.allocation_start?.split(' ')[0] || '';
    const bedInfo = firstEntry.entries && firstEntry.entries[0] ? firstEntry.entries[0] : {};

    if (allocDate || bedInfo.bed_no_name || bedInfo.room_no_name) {
      rightHtml += `<div><strong>Bed Allocation:</strong>`;
      if (allocDate) {
        rightHtml += ` <strong>Date:</strong> ${allocDate}`;
      }
      if (bedInfo.bed_no_name) {
        rightHtml += ` <strong>/ Bed No:</strong> ${bedInfo.bed_no_name}`;
      }
      if (bedInfo.room_no_name) {
        rightHtml += ` <strong>/ Room No:</strong> ${bedInfo.room_no_name}`;
      }
      rightHtml += `</div>`;
    }
  }

  // Optional scheme (if exists in main admission object)
  if (Array.isArray(data.schemes) && data.schemes.length > 0) {
    const scheme = data.schemes[0];
    if (scheme.scheme_name) {
      rightHtml += `<div><strong>Scheme:</strong> ${scheme.scheme_name}</div>`;
    }
  }
  if (data && data.discharge_date) {
  const dt = data.discharge_date.split(' ');
  if (dt[0]) rightHtml += `<div><strong>Discharged On:</strong> ${dt[0]}</div>`;
}


  return {
    left: leftHtml,
    right: rightHtml
  };
}



    function renderPackageData(pkg) {
    let leftHtml = '';
    let rightHtml = '';

    const datetime = pkg.admission_date || '';
    if (datetime) {
      const parts = datetime.split(' ');
      if (parts[0]) leftHtml += `<div>${parts[0]}</div>`;
      if (parts[1]) leftHtml += `<div>${parts[1]}</div>`;
    }

    leftHtml += `<div class="patient-info-header">${pkg.package_name || '--'}</div>`;

    if (pkg.package_name || pkg.final_price) {
      rightHtml += `<p>`;
      if (pkg.package_name) rightHtml += `<strong>Package:</strong> ${pkg.package_name}<br>`;
      if (pkg.final_price) rightHtml += `<strong>Price: </strong>₹${pkg.final_price}`;
      rightHtml += `</p>`;
    } else {
      rightHtml = `<p>No package selected</p>`;
    }

    return {
      left: leftHtml || '--',
      right: rightHtml
    };
  }

 function renderVitals(vitalsData) {
  if (!Array.isArray(vitalsData) || vitalsData.length === 0) {
    return {
      left: '--',
      right: '<p>No vitals data available</p>'
    };
  }

  const sorted = [...vitalsData].sort((a, b) => new Date(a.date) - new Date(b.date));
  const firstGroup = sorted[0];
  let leftHtml = '';

  if (firstGroup.recorded_at) {
    const parts = firstGroup.recorded_at.split(' ');
    if (parts[0]) leftHtml += `<div>${parts[0]}</div>`;
    if (parts[1]) leftHtml += `<div>${parts[1]}</div>`;
  }
  if (firstGroup.recorded_by) {
    leftHtml += `<div class="patient-info-header"><strong>Recorded by:</strong> ${firstGroup.recorded_by}</div>`;
  }

  let rightHtml = '';
  const vitalsLabels = {
    temperature: 'Temp',
    spo2: 'SPO2',
    weight: 'Weight',
    height: 'Height',
    bmi: 'BMI',
    bpSit_systolic: 'BP Sit Sys',
    bpSit_diastolic: 'BP Sit Dia',
    bpStand_systolic: 'BP Stand Sys',
    bpStand_diastolic: 'BP Stand Dia',
    heart_rate: 'HR',
    grbs: 'GRBS',
    respiration_rate: 'Resp Rate'
  };

  sorted.reverse().forEach(group => {
    rightHtml += `<div><strong>Date:</strong> ${group.date}</div><div class="row">`;
    let cellCount = 0;

    group.entries.forEach(entry => {
      for (let key in vitalsLabels) {
        if (entry[key] && entry[key] !== '0') {
          rightHtml += `
            <div class="col-md-3 mb-2">
              <strong>${vitalsLabels[key]}:</strong> ${entry[key]}
            </div>
          `;
          cellCount++;
          if (cellCount % 4 === 0) rightHtml += `</div><div class="row">`;
        }
      }
      if (entry.patient_overview) {
        rightHtml += `<div class="col-md-12"><strong>Overview:</strong> ${entry.patient_overview}</div>`;
      }
    });

    rightHtml += '</div><hr>';
  });

  return { left: leftHtml, right: rightHtml };
}



function renderDoctor(response) {
  let leftHtml = '';

  
  if (response.admission_date) {
    const dt = response.admission_date.split(' ');
    if (dt[0]) leftHtml += `<div>${dt[0]}</div>`;
    if (dt[1]) leftHtml += `<div>${dt[1]}</div>`;
  }

  leftHtml += `<div class="patient-info-header"><strong>Initial Doctor:</strong>${response.doctor_name || '--'}</div>`;

  let rightHtml = '';
  const groups = {};
   
  if (Array.isArray(response.allocated_doctors)) {
    response.allocated_doctors.forEach(doc => {
      const date = doc.assign_date ? doc.assign_date.split(' ')[0] : 'Unknown Date';
      if (!groups[date]) groups[date] = [];
      groups[date].push(doc);
    });

    
    const sortedDates = Object.keys(groups).sort((a, b) => new Date(b) - new Date(a));
      rightHtml += `<p><strong> Visited Doctors</strong></p>`;
    sortedDates.forEach(date => {
      rightHtml += `<div><strong> Date:</strong> ${date}</div>`;

      groups[date].forEach((doc, i) => {
        rightHtml += `
          <div class="col-md-6 mb-2">
            <strong>Doctor ${i + 1}:</strong> ${doc.doctor_name || '--'}<br>
            <strong>Note:</strong> ${doc.remarks || '--'}
          </div>
        `;
      });

      rightHtml += `</div><hr>`;
    });
  } else {
    rightHtml = '<p>No doctor allocations found</p>';
  }

  return {
    left: leftHtml,
    right: rightHtml
  };
}



function renderProcedures(proceduresData) {
  if (!Array.isArray(proceduresData) || proceduresData.length === 0) {
    return {
      left: '--',
      right: '<p>No procedures found</p>'
    };
  }

  // Left side: first procedure's performed_from and performed_by
  const first = proceduresData[0];
  let left = '';
  if (first.performed_from) {
    const parts = first.performed_from.split(' ');
    if (parts[0]) left += `<div>${parts[0]}</div>`;
    if (parts[1]) left += `<div>${parts[1]}</div>`;
  }
  if (first.performed_by) {
    left += `<div class="patient-info-header"><strong>Performed By:</strong>${first.performed_by}</div>`;
  }

  // Right side: all procedures
  let right = '';
  proceduresData.forEach((p, i) => {
    right += `
      <div><strong>Procedure ${i + 1}:</strong> ${p.procedure_name || '--'} - ${p.procedure_type_name || '--'} - ₹${p.procedure_cost || '0'}</div>
    `;
  });

  return {
    left,
    right
  };
}

function renderMedicines(dataArray) {
  if (!Array.isArray(dataArray) || dataArray.length === 0) {
    return {
      left: '--',
      right: '<p>No medicines prescribed</p>'
    };
  }

  const groupedByDate = {};

  dataArray.forEach(entry => {
    const date = entry.prescribed_on;
    if (!groupedByDate[date]) groupedByDate[date] = [];
    groupedByDate[date].push(entry);
  });

  const sortedDates = Object.keys(groupedByDate).sort(); // Ascending
  const firstDate = sortedDates[0];

  let leftHtml = `<div>${firstDate}</div>`;
  let rightHtml = '';

  sortedDates.reverse().forEach((date, index, array) => {
    rightHtml += `<div><strong>Date:</strong> ${date}</div>`;
    groupedByDate[date].forEach((entry, j) => {
      if (entry.prescribed_by) {
        rightHtml += `<div><strong>Prescribed By:</strong> ${entry.prescribed_by}</div>`;
      }
      entry.medicines.forEach((med, i) => {
        rightHtml += `<div>${i + 1}) ${med.medicine_name || '--'}</div>`;
      });
    });
    rightHtml += `<hr>`;
  });

  return { left: leftHtml, right: rightHtml };
}





function renderSchemes(schemesData) {
  if (!Array.isArray(schemesData) || schemesData.length === 0) {
    return {
      left: '--',
      right: '<p>No schemes found</p>'
    };
  }

  const first = schemesData[0];
  let left = '';
  if (first.created_at) {
    const parts = first.created_at.split(' ');
    if (parts[0]) left += `<div>${parts[0]}</div>`;
    if (parts[1]) left += `<div>${parts[1]}</div>`;
  }
  if (first.scheme_name) {
    left += `<div class="patient-info-header">${first.scheme_name}</div>`;
  }

  let right = '';
  schemesData.forEach((s, i) => {
    right += `
      <div>
        <strong>Scheme ${i + 1}:</strong> <br>
         <strong>Scheme Name: </strong>${s.scheme_name || '--'}&nbsp &nbsp  
        <strong>Scheme Type: </strong>${s.scheme_type_name || '--'}&nbsp &nbsp 
        <strong>Valid: </strong>${s.valid_from || '--'} to ${s.valid_to || '--'}&nbsp &nbsp 
        <strong>Policy Number: </strong>${s.policy_number || '--'}&nbsp &nbsp 
        <strong>Status: </strong>${s.approved_status || '--'}
      </div><hr>
    `;
  });

  return {
    left,
    right
  };
}

function renderInvestigations(data) {
  let leftHtml = '--';
  let rightHtml = '';

  if (Array.isArray(data) && data.length > 0) {
    const sorted = [...data].sort((a, b) => new Date(a.performaed_on) - new Date(b.performaed_on));
    const first = sorted[0];
    leftHtml = `<strong>First Performed on:</strong><div>${first.performaed_on}</div>`;

    sorted.reverse().forEach(group => {
      rightHtml += `<div><strong>Performed Date:</strong> ${group.performaed_on}</div>`;
      group.entries.forEach(entry => {
        const testsHtml = entry.tests?.map(t => `<div>• ${t}</div>`).join('') || '';
        rightHtml += `
          <div class="mb-2">
            <strong>Prescribed By:</strong> ${entry.prescribed_by || '--'}<br>
            ${testsHtml}
          </div>
        `;
      });
      rightHtml += `<hr>`;
    });
  } else {
    rightHtml = '<p>No investigations recorded</p>';
  }

  return { left: leftHtml, right: rightHtml };
}





function renderBilling(data) {
  let leftHtml = '--';
  let rightHtml = '';

  if (data && data.billing_date) {
    const parts = data.billing_date.split(' ');
    leftHtml = '';
    if (parts[0]) leftHtml += `<div>${parts[0]}</div>`;
    if (parts[1]) leftHtml += `<div>${parts[1]}</div>`;

    rightHtml = `
      <p>
        <strong>Bill No:</strong> ${data.bill_number || '--'}<br>
        <strong>Total:</strong> ₹${data.total_amount || '0'}<br>
        <strong>Paid:</strong> ₹${data.paid_amount || '0'}<br>
        <strong>Balance:</strong> ₹${data.balance_amount || '0'}<br>
        <strong>Status:</strong> ${data.payment_status || '--'}
      </p>
    `;
  } else {
    rightHtml = '<p>No billing records found</p>';
  }

  return { left: leftHtml, right: rightHtml };
}


function renderFinalPrescription(data) {
  let leftHtml = '--';
  let rightHtml = '';

  if (data && data.prescriptiondate) {
    const parts = data.prescriptiondate.split(' ');
    leftHtml = '';
    if (parts[0]) leftHtml += `<div>${parts[0]}</div>`;
    if (parts[1]) leftHtml += `<div>${parts[1]}</div>`;
    if (data.doctor_name) leftHtml += `<div class="patient-info-header">${data.doctor_name}</div>`;

    rightHtml = '';

    if (Array.isArray(data.medicines)) {
      rightHtml += '<div><strong>Medicines:</strong></div>';
      data.medicines.forEach((med, i) => {
        rightHtml += `
          <div class="mb-2">
            <strong>${med.medicine_name || '--'}</strong><br>
            Dose: ${med.unit_text || '--'}, ${med.timeText || '--'} ${med.whenText || '--'}<br>
            Duration: ${med.duration_value || ''} ${med.duration || ''}
          </div>
        `;
      });
    }

    if (Array.isArray(data.tests) && data.tests.length > 0) {
      rightHtml += '<div><strong>Recommended Tests:</strong></div>';
      data.tests.forEach((t, i) => {
        rightHtml += `<div>• ${t}</div>`;
      });
    }

    if (data.reviewafter) {
      rightHtml += `<p><strong>Review After:</strong> ${data.reviewafter}</p>`;
    }
  } else {
    rightHtml = '<p>No final prescription available</p>';
  }

  return { left: leftHtml, right: rightHtml };
}

function renderDischarge(data) {
  let leftHtml = '--';
  let rightHtml = '';

  if (data && data.discharge_date) {
    const dt = data.discharge_date.split(' ');
    if (dt[0]) leftHtml = `<div> <strong>Discharged On:</strong>${dt[0]}</div>`;
  }

  if (data.treatment_summary) {
    rightHtml += `<div><strong>Treatment Summary:</strong> ${data.treatment_summary}</div>`;
  }

  if (data.follow_up_date) {
    rightHtml += `<div><strong>Follow-up Date:</strong> ${data.follow_up_date}</div>`;
  }

  if (data.scheme_approval) {
    rightHtml += `<div><strong>Scheme Approval:</strong> ${data.scheme_approval}</div>`;
  }

  if (data.doctor_approval) {
    rightHtml += `<div><strong>Doctor Approval:</strong> ${data.doctor_approval}</div>`;
  }

  if (data.scheme_bill_status) {
    rightHtml += `<div><strong>Scheme Bill Status:</strong> ${data.scheme_bill_status}</div>`;
  }

  if (data.scheme_processed_date) {
    rightHtml += `<div><strong>Scheme Processed Date:</strong> ${data.scheme_processed_date}</div>`;
  }

  if (data.follow_up_instructions) {
    rightHtml += `<div><strong>Follow-up Instructions:</strong> ${data.follow_up_instructions}</div>`;
  }

  if (!rightHtml) {
    rightHtml = '<p>No discharge information available.</p>';
  }

  return {
    left: leftHtml,
    right: rightHtml
  };
}

function renderBedDetails(data) {
  let leftHtml = '';
  let rightHtml = '';

  if (Array.isArray(data) && data.length > 0) {
    // Sort ascending to get the earliest for left
    const sorted = [...data].sort((a, b) => new Date(a.allocation_start) - new Date(b.allocation_start));
    const earliest = sorted[0];

    // Left side shows the earliest allocation date
    if (earliest && earliest.allocation_start) {
      const parts = earliest.allocation_start.split(' ');
      if (parts[0]) {
        leftHtml = `<strong>Initial allocation:</strong><div>${parts[0]}</div>`;
      }
    }

    // Right side: show most recent to oldest
    const descending = [...data].sort((a, b) => new Date(b.allocation_start) - new Date(a.allocation_start));

    rightHtml = descending.map(entry => {
      const date = entry.allocation_start ? entry.allocation_start.split(' ')[0] : '--';

      const innerHtml = entry.entries.map(item => {
        return `
          <div class="mb-2">
            <strong>Allocation Date:</strong> ${date}<br>
            <strong>Floor Name:</strong> ${item.floor_name || '--'} /  
            <strong>Ward Name:</strong> ${item.ward_name || '--'} / 
            <strong>Room Type:</strong> ${item.room_type_name || '--'} /  
            <strong>Room Number:</strong> ${item.room_no_name || '--'} /  
            <strong>Bed Type:</strong> ${item.bed_type_name || '--'} /  
            <strong>Bed Number:</strong> ${item.bed_no_name || '--'}
          </div>
        `;
      }).join('');

      return `<div class="mb-2">
        <div class="text-primary fw-bold">${date}</div>
        ${innerHtml}
        <hr>
      </div>`;
    }).join('');
  } else {
    leftHtml = '--';
    rightHtml = '<p>No bed details found.</p>';
  }

  return {
    left: leftHtml,
    right: rightHtml
  };
}




  function loadPatientFlow() {
    var appoint_unicode = $('#appoint_unicode').val();
    var appointID = $('#appointID').val();
    var org_id = $("#organizations").val();

    if (!appoint_unicode || !appointID || !org_id) {
      swal('', 'Please fill all the fields', 'warning');
      return;
    }

    $("#showData").html('<div class="text-center">Loading...</div>').show();

    $.ajax({
      url: 'ajax/inpatient/inp_patientoverallinfo/get_package_info.php',
      type: 'POST',
      dataType: 'json',
      data: {
        appoint_unicode: appoint_unicode,
        appoint_register_id: appointID,
        org_id: org_id
      },
      success: function (response) {
        if (response && response.status === 'success') {
          var timeline = $('#fullTimelineTemplate').clone();
          timeline.attr('id', 'patientTimeline').show();

          // const admissionData = {
          //   date: response.admission_date || '',
          //   full_name: response.full_name || '',
          //   mobile_number: response.mobile_number || '',
          //   reason: response.reason_for_admission || '',
          //   doctor_name: response.doctor_name || ''
          // };

          // const packageData = {
          //   date: response.admission_date || '',
          //   package_name: response.package_name || '',
          //   final_price: response.final_price || ''
          // };
            // response.date = response.admission_date || '';
            // response.reason = response.reason_for_admission || '';

        const admissionRender = renderAdmission(response);
        const packageRender = renderPackageData(response);
        const vitalsRender = renderVitals(response.vitals);
        const doctorRender = renderDoctor(response);
        const procedureRender = renderProcedures(response.procedures);
        const medicineRender = renderMedicines(response);
        const schemeRender = renderSchemes(response.schemes);
        const investigationRender = renderInvestigations(response.investigations);
        const billingRender = renderBilling(response.billing);
        const finalPrescRender = renderFinalPrescription(response.final_prescription);
        const dischargeRender = renderDischarge(response.discharge);
        const bedRender = renderBedDetails(response.bed_details);




        // Define sections using structured key-value object
        const sections = {
          admission_details: {
            heading: "Admission",
            lsd: admissionRender.left,
            rsd: admissionRender.right,
            leftSelector: '.patient-info',
            bodySelector: '.admitted-on-body'
          },
          package_details: {
            heading: "Package Details",
            lsd: packageRender.left,
            rsd: packageRender.right,
            leftSelector: '.package-info',
            bodySelector: '.package-body'
          },
            vitals: {
            heading: "Vitals",
            lsd: vitalsRender.left,
            rsd: vitalsRender.right,
            leftSelector: '.vitals-info',
            bodySelector: '.vitals-body'
          },

          doctor_details: {
          heading: "Doctor Details",
          lsd: doctorRender.left,
          rsd: doctorRender.right,
          leftSelector: '.doctor-info',
          bodySelector: '.doctor-body' 
          },
          procedure_details: { 
          heading: "Procedures", 
          lsd: procedureRender.left, 
          rsd: procedureRender.right,
          leftSelector: '.procedures-info',
          bodySelector: '.procedure-body' 
        },
         medicine_details: { 
          heading: "Medicines", 
          lsd: renderMedicines(response.medicines).left,
          rsd: renderMedicines(response.medicines).right,
          leftSelector: '.medicines-info',
          bodySelector: '.medicines-body'

        },
        scheme_details: { 
          heading: "Schemes", 
          lsd: schemeRender.left, 
          rsd: schemeRender.right, 
          leftSelector: '.scheme-info',
          bodySelector: '.schemes-body'
        },

        investigations: {
        heading: "Investigations",
        lsd: investigationRender.left,
        rsd: investigationRender.right,
        leftSelector: '.investigations-info',
        bodySelector: '.investigation-body'
        },
        billing: {
          heading: "Billing",
          lsd: billingRender.left,
          rsd: billingRender.right,
          leftSelector: '.billing-info',
          bodySelector: '.billing-body'
        },
        final_prescription: {
          heading: "Final Prescription",
          lsd: finalPrescRender.left,
          rsd: finalPrescRender.right,
          leftSelector: '.prescription-info',
          bodySelector: '.final-body'
        },
          discharge: {
          heading: "Discharge Summary",
          lsd: dischargeRender.left,
          rsd: dischargeRender.right,
          leftSelector: '.discharge-info',
          bodySelector: '.discharge-body'
        },
        

        bed_details: {
          heading: "Bed Details",
          lsd: bedRender.left,
          rsd: bedRender.right,
          leftSelector: '.bed-info',
          bodySelector: '.bed-body' 
        }

          
        };
         console.log(sections);

           
        const stepEls = $('.timeline-step', timeline);
        let index = 0;

       for (let key in sections) {
      const section = sections[key];
      if (!section.leftSelector || !section.bodySelector) continue;

      const leftEl = $(section.leftSelector, timeline);
      const bodyEl = $(section.bodySelector, timeline);
      const headerEl = bodyEl.closest('.accordion-card').find('.accordion-title');

      if (leftEl.length) leftEl.html(section.lsd);
      if (bodyEl.length) bodyEl.html(section.rsd);
      if (headerEl.length) headerEl.html(section.heading);
    }

          $("#showData").html(timeline).show();

          // Optional for paragraph or reuse
          console.log(sections);
        } else {
          swal('Info', response.error || 'No package information found', 'info');
          $("#showData").hide();
        }
      },
      error: function (xhr, status, error) {
        var errorMsg = 'Failed to load data';
        try {
          var jsonResponse = JSON.parse(xhr.responseText);
          errorMsg = jsonResponse.error || errorMsg;
        } catch (e) {
          errorMsg = 'Invalid server response: ' + xhr.responseText.substring(0, 100);
        }
        swal('Error', errorMsg, 'error');
        console.error("AJAX Error:", status, error, xhr.responseText);
        $("#showData").hide();
      }
    });
  }
</script>



</body>
</html>

<?php require_once("ajax/footer.php") ?>