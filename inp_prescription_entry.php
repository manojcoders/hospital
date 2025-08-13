<?php
require_once("ajax/header.php");

    $SessionUserId = $_SESSION['security_id'];
    $SessionRoleId = $_SESSION['role_id'];
    $SessionOrgId = $_SESSION['org_id'];

?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/bbbootstrap/libraries@main/choices.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>

        .select2 {
            width: 85% !important;
        }

        .btn-group, .btn-group-vertical {
            position: relative;
            display: -webkit-inline-box;
            display: -ms-inline-flexbox;
            display: inline-flex;
            vertical-align: middle;
            margin-top: 20px;
        }

        .Pule {
            font-weight: 600;
            font-size: 12px;
            line-height: 26px;
            padding: 0.3rem 0.8rem;
            letter-spacing: .5px;
            margin-top: 30px;
            margin-right: 18px;
        }

        .add_row{
            margin-right: 17px;
            margin-top: 16px;
        }
        .input-wrapper {
            display: flex;
            align-items: center;
            }
        .divider {
            margin: 0 5px;
            
        }

        .bpicon{
            position:relative;
            top:4px;
            font-size:21px;
        }

    </style>

<div class="main-content">
    <section class="section">
        <ul class="breadcrumb breadcrumb-style ">
            <li class="breadcrumb-item">
              <h4 class="page-title m-b-0">IP Patient Prescription</h4>
            </li>
            <li class="breadcrumb-item">
                <a href="dashboard.php">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-home">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                        <polyline points="9 22 9 12 15 12 15 22"></polyline>
                    </svg>
                </a>
            </li> 
            <li class="breadcrumb-item">IP Doctor Portal</li>
            <li class="breadcrumb-item">Add & Modify Final Prescription</li>
        </ul>

        <div class="col-12 col-md-12 col-lg-12">
            <div class="tab-content" id="pills-tabContent">
                <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab" tabindex="0">
                    <div class="card">
                        <div class="card-header">
                            <h4> Final Prescription </h4>
                        </div>
                        <form method="POST" id="schemeForm" action="" enctype="multipart/form-data" class="" >
                            <input type="hidden" name="id" id="id" value="" >
                             <!-- <input type="hidden" name="appoint_id" id="appoint_id" value="" >
                                <input type="hidden" name="bill_id" id="bill_id" value="" >
                                <input type="hidden" name="validto" id="validto">
                                <input type="hidden" name="appstatus" id="appstatus">
                                <input type="hidden" name="doc" id="doc"> -->

                            <div class="card-body">
                                <div class="row">
                                    
                                    <?php 
                                    if($SessionUserId == "1" && $SessionRoleId=="1"){
                                    ?>
                                    
                                    <div class="form-group col-lg-3 col-sm-12">
                                        <label for="Organization" class="Organization"> Organization <span class="text-danger">*</span></label>
                                        <select class="form-control form-select" name="organizations" id="organizations" onchange="fetchPatientdId()">
                                            <option value="">Select Organization</option>
                                            <?php
                                            $GetOrganization=mysqli_query($conn, "SELECT org_id, organization_name FROM organization WHERE status='1' ORDER BY org_id ASC") or die(mysqli_error($conn));
                                            while($ResOrganization=mysqli_fetch_object($GetOrganization)){
                                            ?>
                                                <option value="<?= $ResOrganization->org_id?>"><?= $ResOrganization->organization_name?></option>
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
                                        <label for=""> Patient ID <span class="text-danger">*</span> </label>
                                        <select class="form-control form-select" name="patient_id" id="patient_id" onchange="loadApplicationIds();" required>
                                            <option value="">Select Patient ID</option>                                           
                                        </select>
                                    </div>

                                    <div class="form-group col-lg-4 col-sm-12">
                                        <label for=""> Application Number <span class="text-danger">*</span> </label>
                                        <div class="input-group">
                                            <input type="text" class="form-control" name="application_id" id="application_id" placeholder="Enter Application ID">
                                            <button type="button" class="btn btn-outline-secondary" onclick="enableAppIdEdit()" id="editAppIdBtn" ><i class="fa fa-edit"></i></button>
                                            <button type="button" class="btn btn-primary" onclick="checkApplicationId();"><i class="bi bi-check2-circle"></i></button>
                                        </div>
                                    </div>

                                </div>

                                <div class="row">
                                    
                                    <div class="form-group col-lg-4 col-sm-12">
                                        <label for="department_name">Departments <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text">
                                                <i class="material-icons">local_hospital</i>
                                            </span>
                                            <select class="form-control form-select" name="department_name" id="department_name" onchange="loadDoctorsByDepartment()" required>
                                                <option value="">Select Department</option>
                                                <?php
                                                if ($SessionUserId == "1" && $SessionRoleId == "1") {
                                                    $getMenus = mysqli_query($conn, "SELECT * FROM department WHERE status='1' ORDER BY dept_id DESC") or die(mysqli_error($conn));
                                                } else {
                                                    $getMenus = mysqli_query($conn, "SELECT * FROM department WHERE status='1' AND org_id='$SessionOrgId' ORDER BY dept_id DESC") or die(mysqli_error($conn));
                                                }
                                                while ($resMenus = mysqli_fetch_object($getMenus)) {
                                                    echo "<option value='{$resMenus->dept_id}'>{$resMenus->departmentName}</option>";
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="form-group col-lg-4 col-sm-12">
                                        <label for="doc_name">Doctor Name <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text">
                                                <i class="bi bi-person-fill"></i>
                                            </span>
                                            <select class="form-control form-select" name="doc_name" id="doc_name" required>
                                                <option value="">Select Doctor</option>
                                            </select>
                                        </div>
                                    </div>


                                    <div class="form-group col-lg-4 col-sm-12">
                                        <label for="prescription_date">
                                             Prescription Date <span class="text-danger">*</span>
                                        </label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">
                                                    <i class="fas fa-calendar-alt"></i>
                                                </span>
                                            </div>
                                            <input type="date" class="form-control" id="prescription_date" name="prescription_date" value="">
                                        </div>
                                    </div>

                                </div>

                                <div class="row">

                                    <hr>
                                    <h6 class="text-dark">Medication</h6>

                                    <div class="form-group col-lg-3 col-sm-12">
                                        <label for="medicineType">Medicine Type <span class="text-danger med">*</span></label>
                                        <div class = "input-group">
                                            <div class= "input-group-prepend">
                                                <div class="input-group-text">
                                                    <i class="fas fa-capsules"></i>
                                                </div>
                                            </div>
                                            <input list="medicineTypeDatalist"  class="form-control medicinetype" name="medicineType" id="medicineType">
                                                <datalist id="medicineTypeDatalist">
                                                    <option value="">
                                                </datalist>
                                            <div id="typeDropdown" class="form-control dropdown-menu" type="hidden"></div>
                                        </div>
                                    </div>

                                     <div class="form-group col-lg-3 col-sm-12">
                                        <label for="medicineName">Medicine Name <span class="text-danger med">*</span></label>
                                        <div class = "input-group">
                                            <div class= "input-group-prepend">
                                                <div class="input-group-text">
                                                    <i class="bi bi-capsule"></i>
                                                </div>
                                            </div>
                                            <input list="drugNameDatalist" class="form-control drugname" id="drugName" name="drugName" oninput="this.value = this.value.toUpperCase();" onchange="getmedicinetypeandunit(this)" >
                                            <datalist id="drugNameDatalist">
                                                <option value="">
                                            </datalist>
                                        </div>
                                    </div>   

                                    <div class="form-group col-lg-3 col-sm-12">
                                        <label for="unit"> Unit  <span class="text-danger med">*</span> </label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text">
                                                    <img src="assets/img/unit.jpeg" alt="unit Icon" width="17" height="17" classs = "fw-bold">
                                                </div>
                                            </div>
                                            <input list="unitDatalist" class="form-control unit" id="unit" name="unit">
                                            <datalist id="unitDatalist">
                                                <option value="">
                                            </datalist>
                                        </div>
                                    </div>

                                    <div class="form-group col-lg-3 col-sm-12">
                                        <label for="route">Route <span class="text-danger med">*</span></label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">
                                                    <i class="fas fa-syringe"></i> 
                                                </span>
                                            </div>
                                            <input list="routeDatalist" class="form-control route" id="route" name="route">
                                            <datalist id="routeDatalist">
                                                <option value="">
                                            </datalist>
                                        </div>
                                    </div>


                                    <div class="form-group col-lg-4 col-sm-12">
                                        <label for="dosage"> Dosage <span class="text-danger med">*</span> </label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text">
                                                    <img src="assets/img/dosage.jpeg" alt="dosage Icon" width="17" height="17" class="fw-bold">
                                                </div>
                                            </div>
                                            <select class="form-control form-select" name="dosage" id="dosage" onchange="handleDosageChange(this.value)">
                                                <option value="">Select Dosage</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="form-group col-lg-4 col-sm-12">
                                        <label for="when">In-take-period <span class="text-danger med">*</span></label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text">
                                                    <img src="assets/img/dosage.jpeg" alt="dosage Icon" width="17" height="17" class="fw-bold">
                                                </div>
                                            </div>
                                            <select class="form-control form-select" name="when" id="when">
                                                <option value="">Select In-take-period</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="form-group col-lg-4 col-sm-12">
                                        <label for="time"> Time <span class="text-danger med">*</span> </label>
                                        <div class = "input-group">
                                            <div class= "input-group-prepend">
                                                <div class="input-group-text">
                                                <i class="fas fa-clock"></i>
                                                </div>
                                            </div>
                                            <select class="form-control form-select" name="time" id="time">
                                                <option value="">Select Time</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="form-group col-lg-4 col-sm-12">
                                        <label for="dosage"> Duration <span class="text-danger med">*</span> </label>
                                        <div class = "input-group">
                                            <div class= "input-group-prepend">
                                                <div class="input-group-text">
                                                    <i class="material-icons">date_range</i>
                                                </div>
                                            </div>
                                            <input type="number" class="form-control " name="duration_value" id="duration_value" >
                                            <select class="form-control" name="duration" id="duration">
                                                <option value="Days">Days</option>
                                                <option value="Weeks">Weeks</option>
                                                <option value="Months">Months</option>
                                                <option value="Till Further Advice">Till Further Advice</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="form-group col-lg-1 col-sm-12">
                                        <a href="javascript:void(0)" class="adding-medicine float-end btn btn-primary Pule"><i class=" fas fa-plus"></i></a>
                                    </div>
                                    
                                    <div class="form-group col-lg-12 col-sm-12">
                                        <label for="notes">Instructions</label>
                                        <textarea class="form-control"  name="notes"  id="notes" value=""></textarea>
                                    </div> 

                                    <div class="card-body" id="medicineTableWrapper"></div>

                                </div>

                                <div class= "row">

                                    <hr>
                                    <h6 class="text-dark">Review</h6>

                                    <div class="form-group col-lg-6 col-sm-12">
                                        <label for="reviewInput">Review After</label>
                                        <div class="input-group">
                                            <input type="number" class="form-control" id="reviewInput" >
                                            <select class="form-control select2-custom-width" id="reviewSelect">
                                                <option value="Days">Days</option>
                                                <option value="Weeks">Weeks</option>
                                                <option value="Months">Months</option>
                                                <option value="Till Further Advice">Till Further Advice</option>
                                            </select>

                                            <p class="my-2 mx-2">(OR)</p>

                                            <div class="form-group col-lg-4 col-sm-12">
                                            <input type="date" class="form-control" id="reviewCalculatedDate" plceholder = "" value="">
                                            </div>               

                                        </div>
                                    </div>

                                </div>

                                <div class="row">

                                    <hr>
                                    <h6 class="text-dark">Investigation</h6>

                                    <div class="row">
                                        <div class="form-group col-lg-5 col-sm-12">
                                            <label for="investigation" class="d-flex justify-content-between align-items-center">
                                                <span>
                                                    Investigation <span class="text-danger invest">*</span>
                                                    <div class="btn-group ml-5">
                                                        <i class="fa fa-history investgationhistory dropdown-toggle fa-lg" data-bs-toggle="dropdown" aria-expanded="false" style="cursor:pointer;margin-top:-14px;" title="Saved Templates"></i>
                                                        <ul class="dropdown-menu p-2" id="investigationtemplateDropdown" style="width: 300px; max-height: 300px; overflow-y: auto;"></ul>
                                                    </div>
                                                    <i class="fas fa-plus-circle text-success" id="addinvestigationTemplateBtn" style="cursor:pointer;" title="Add Investigation Template"></i>
                                                </span>
                                            </label>
                                            <input list="investigationDatalist" class="form-control investigation" id="investigation" name="investigation" oninput="this.value = this.value.toUpperCase();">
                                            <datalist id="investigationDatalist">
                                                <option value="">
                                            </datalist>
                                        </div>
                                        <div class="form-group col-lg-3 col-sm-12">
                                            <label for="test_price">Price <span class="text-danger invest">*</span></label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <div class="input-group-text"><i class="bi bi-currency-rupee"></i></div>
                                                    </div>
                                                    <input type="text" class="form-control currency" name="test_price" id="test_price" value="">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="form-group col-lg-11 col-sm-12">
                                            <label for="testnotes">Instruction</label>
                                            <textarea class="form-control" name="testnotes" id="testnotes"></textarea>
                                        </div>
                                        <div class="form-group col-lg-1 col-sm-12">
                                            <a href="javascript:void(0)" class="adding-form float-end btn btn-primary Pule"><i class=" fas fa-plus"></i></a>
                                        </div>

                                        <div id="investigationTableWrapper"></div>
                                    </div>

                                    <hr>
                                    <div class="form-group col-lg-11 col-sm-12">
                                        <label for="remarks">Remarks</label>
                                        <textarea class="form-control" name="remarks" id="remarks"></textarea>
                                    </div>

                                </div>

                                <div class="card-footer text-center">
                                    <button class="btn btn-primary" name="saveData" id="saveData" value="" >Save Prescription</button>
                                </div>
  
                            </div>

                        </form>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h4>Final Prescription List</h4>
                </div>
                <div class="card-body"id="showPData">
                    <div class="col-12 col-md-12 table-responsive">
                        
                    </div>
                </div>
            </div>

        </div>

        <form action="" method="POST" id="deleteFormId">
            <input type="hidden" name="deleteID" id="deleteID" value="" />
        </form>

        </div>

    </section>
</div>

<div class="modal fade" id="editVitalsModal" tabindex="-1" role="dialog" aria-labelledby="editVitalsModalTitle">
  <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="editVitalsModalTitle">Edit Medicine</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form id="editVitalsForm">
        <div class="modal-body">

          <div class="row">
              <!-- Medicine Name -->
            <div class="form-group col-lg-12 col-sm-12">
              <label for="edit_drugName">Medicine Name <span class="text-danger">*</span></label>
              <input list="edit_drugNameDatalist" class="form-control" id="edit_drugName" name="edit_drugName" oninput="this.value = this.value.toUpperCase();" onchange="getmedicinetypeandunit(this)">
              <datalist id="edit_drugNameDatalist">
                <option value="">
              </datalist>
            </div>
          </div>

          <div class="row">
            <!-- Medicine Type -->
            <div class="form-group col-lg-3 col-sm-12">
              <label for="edit_medicineType">Medicine Type <span class="text-danger">*</span></label>
              <input list="edit_medicineTypeDatalist" class="form-control" id="edit_medicineType" name="edit_medicineType">
              <datalist id="edit_medicineTypeDatalist">
                <option value="">
              </datalist>
            </div>

            <!-- Unit -->
            <div class="form-group col-lg-3 col-sm-12">
              <label for="edit_unit">Unit <span class="text-danger">*</span></label>
              <input list="edit_unitDatalist" class="form-control" id="edit_unit" name="edit_unit">
              <datalist id="edit_unitDatalist">
                <option value="">
              </datalist>
            </div>

             <!-- Route -->
            <div class="form-group col-lg-3 col-sm-12">
              <label for="edit_route">Route <span class="text-danger">*</span></label>
              <input list="edit_routeDatalist" class="form-control" id="edit_route" name="edit_route">
              <datalist id="edit_routeDatalist">
                <option value="">
              </datalist>
            </div>

            <!-- Dosage -->
            <div class="form-group col-lg-4 col-sm-12">
              <label for="edit_dosage">Dosage <span class="text-danger">*</span></label>
              <select class="form-control" id="edit_dosage" name="edit_dosage" onchange="getmodalTimeForDose(this.value)">
                <option value="">Select Dosage</option>
              </select>
            </div>

            <!-- In-take-period -->
            <div class="form-group col-lg-4 col-sm-12">
              <label for="edit_when">In-take-period <span class="text-danger">*</span></label>
              <select class="form-control" id="edit_when" name="edit_when">
                <option value="">Select In-take-period</option>
              </select>
            </div>

            <!-- Time -->
            <div class="form-group col-lg-3 col-sm-12">
              <label for="edit_time">Time <span class="text-danger">*</span></label>
              <select class="form-control" id="edit_time" name="edit_time">
                <option value="">Select Time</option>
              </select>
            </div>

            <!-- Duration -->
            <div class="form-group col-lg-4 col-sm-12">
              <label for="edit_duration">Duration <span class="text-danger">*</span></label>
              <div class="input-group">
                <input type="text" class="form-control" id="edit_duration_value" name="edit_duration_value">
                <select class="form-control" id="edit_duration" name="edit_duration">
                  <option value="Days">Days</option>
                  <option value="Weeks">Weeks</option>
                  <option value="Months">Months</option>
                  <option value="Till Further Advice">Till Further Advice</option>
                </select>
              </div>
            </div>

            <!-- Instructions -->
            <div class="form-group col-lg-12 col-sm-12">
              <label for="edit_notes">Instructions <span class="text-danger">*</span></label>
              <textarea class="form-control" id="edit_notes" name="edit_notes"></textarea>
            </div>
          </div>
        </div>
        <div class="modal-footer br">
          <button type="button" class="btn btn-primary" id="updateVitals">Update</button>
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        </div>
      </form>
    </div>
  </div>
</div>

<div class="modal fade" id="editInvestigationModal" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Edit Investigation</h5>
        <button type="button" class="close" data-bs-dismiss="modal">
          <span>&times;</span>
        </button>
      </div>
      <div class="modal-body">

        <label>Investigation</label>
        <input list="edit_investigationDatalist" class="form-control edit_investigation" id="edit_investigation" name="edit_investigation" oninput="this.value = this.value.toUpperCase();">
        <datalist id="edit_investigationDatalist">
            <option value="">
        </datalist>
        
        <label class="mt-2">Price</label>
        <input type="text" class="form-control" id="edit_test_price">

        <label class="mt-2">Instruction</label>
        <textarea class="form-control" id="edit_instruction"></textarea>
      </div>
      <div class="modal-footer">
        <button type="button" id="cancelEditInvestigation" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="button" id="saveEditInvestigation" class="btn btn-primary">Save</button>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="templateSaveModal" tabindex="-1" aria-labelledby="templateSaveModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Save Investigation Template</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label for="investigationtemplateName" class="form-label">Template Name</label>
          <input type="text" class="form-control" id="investigationtemplateName" placeholder="Enter template name">
        </div>
        <div class="mb-3">
          <label for="totalPrice" class="form-label">Total Price</label>
          <div class="input-group">
            <div class="input-group-prepend">
                <div class="input-group-text"><i class="bi bi-currency-rupee"></i></div>
            </div>
            <input type="number" class="form-control" id="totalPrice" placeholder="Enter total price">
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" id="saveTemplateBtn" class="btn btn-success">Save Template</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/gh/bbbootstrap/libraries@main/choices.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php require_once("ajax/footer.php") ?>

<script>

    $("document").ready(function() {

        $('#patient_id').select2();
        $('#department_name').select2();
        $('#dosage').select2();
        $('#doc_name').select2();
        $('#when').select2();
        $('#time').select2();
        loadApplicationIds();
        
        getprescription();
        fetchPatientdId();
        getMedichines('');
        getMedicineType('');
        getUnit('');
        getRoute('');
        getDosages('');
        getInTakePeriod('');
        gettests();

        $('#drugName').on('input', toggleMedSpans);
        $('#investigation').on('input', toggleTestSpans);

        toggleMedSpans();
        toggleTestSpans();
        
    });

    function loadDoctorsByDepartment(callback = null) {
        let deptId = document.getElementById("department_name").value;

        if (deptId === "") {
            document.getElementById("doc_name").innerHTML = '<option value="">Select Doctor</option>';
            if (callback) callback();  
            return;
        }

        fetch("ajax/In-Patient/getDoctorName.php?dept_id=" + deptId)
            .then(response => response.text())
            .then(data => {
                document.getElementById("doc_name").innerHTML = data;

                if (typeof callback === "function") {
                    callback();
                }
            })
            .catch(error => {
                console.error("Fetch error:", error);
            });
    }

    // document.addEventListener("DOMContentLoaded", function () {
    //     const today = new Date().toISOString().split("T")[0];
    //     document.getElementById("prescription_date").setAttribute("min", today);
    // });

     $('#reviewInput').on('input', function () {
        this.value = this.value.replace(/[^0-9]/g, '');
    });

    var $reviewInput = $('#reviewInput');
    var $reviewSelect = $('#reviewSelect');
    var $reviewCalculatedDate = $('#reviewCalculatedDate');
    
    function formatDate(date) {
        var yyyy = date.getFullYear();
        var mm = String(date.getMonth() + 1).padStart(2, '0');
        var dd = String(date.getDate()).padStart(2, '0');
        return yyyy + '-' + mm + '-' + dd;
    }
    
    $reviewCalculatedDate.attr('placeholder', formatDate(new Date()));
    
    function updateDate() {
        var numValue = parseInt($reviewInput.val(), 10);
        var unit = $reviewSelect.val();
        var currentDate = new Date();
        
        if (!numValue || !unit || unit === "Till Further Advice") {
        $reviewCalculatedDate.val(formatDate(currentDate));
        return;
        }
        
        var newDate = new Date(currentDate.getTime());
        
        switch(unit) {
        case "Days":
            newDate.setDate(newDate.getDate() + numValue);
            break;
        case "Weeks":
            newDate.setDate(newDate.getDate() + numValue * 7);
            break;
        case "Months":
            newDate.setMonth(newDate.getMonth() + numValue);
            break;
        default:
            break;
        }
        
        $reviewCalculatedDate.val(formatDate(newDate));
    }
    
    $reviewInput.on('input', updateDate);
    $reviewSelect.on('change', updateDate);

    var medicineList = [];

    function getMedichines(id, value) {
        var org_id = $("#organizations").val();
        $.ajax({
            url: 'ajax/Wprescripation/getMedichines.php',
            type: 'post',
            data: {
                'org_id': org_id
            },
            dataType: 'json',
            success: function(data) {
                var optionData = '';
                $.each(data, function(index, val) {
                    var displayName = val.medicine_name + ' - (' + val.scientific_name + ')';

                    medicineList.push({
                        medicine_id: val.medicine_id, 
                        name: displayName
                    });

                    optionData += '<option value="' + displayName + '" data-id="' + val.medicine_id + '">' + displayName + '</option>';
                });

                var $datalist = $("#drugName" + id);
                if ($datalist.length === 0) {
                    console.log("No element found matching the selector");
                } else {
                    $datalist.html(optionData);
                    $("#drugNameDatalist"+ id).html(optionData);
                }

                if (value) {
                    $("#drugName" + id).val(value);
                }
            },
            error: function(err) {
                console.log(err);
            }
        });
    }

    function getmedicinetypeandunit(input,id) {
        const selectedValue = input.value;

        const option = [...document.querySelectorAll('#drugNameDatalist option')]
        .find(opt => opt.value.trim().toUpperCase() === selectedValue.trim().toUpperCase());

        if (!option || !option.dataset.id) {
            console.warn("Medicine ID not found for selected value.");
            return;
        }

        const medicine_id = option.dataset.id;
        console.log(medicine_id);
        let currentRow = $(input).closest('.row');

        $.ajax({
            url: 'ajax/rxgroup/getMedicineDetails.php',
            type: 'POST',
            data: { medicine_id: medicine_id },
            dataType: 'json',
            success: function(results) {
                console.log(results);

                if (results.type_name) {
                    currentRow.find('.medicinetype').val(results.type_name).trigger('change');
                }

                if (results.dosage !== '0' && results.dosage !== '') {
                    currentRow.find('.unit').val(results.dosage).trigger('change');
                }
            },
            error: function(xhr, status, error) {
                console.error("AJAX Error: ", error);
            }
        });
    }

    var medicineTypeList = [];

    function getMedicineType(id, value = null) {
        $.ajax({
            url: 'ajax/Wprescripation/getMedicineType.php',
            type: 'get',
            dataType: 'json',
            success: function(data) {
                medicineTypeList = []; 
                var optionData = '';
                $.each(data, function(index, val) {
                    medicineTypeList.push({
                        type_id: val.type_id,
                        type_name: val.type_name
                    });
                    optionData += '<option value="' + val.type_name + '">';
                });

                
                $("#medicineType" + id + "Datalist").html(optionData);
                $("#edit_medicineTypeDatalist").html(optionData);
                setTimeout(() => {                    
                    $("#medicineType").val('Tab');
                }, 1000);

                if (value) {
                    $("#medicineType" + id).val(value);
                }
            },
            error: function(err) {
                console.log("Error fetching medicine types:", err);
            }
        });
    }

    var unitList = [];

    function getUnit(id = '', value = null) {
        $.ajax({
            url: 'ajax/Wprescripation/getUnit.php',
            type: 'get',
            dataType: 'json',
            success: function(data) {
                unitList = [];
                var optionData = '';
                $.each(data, function(key, val) {
                    unitList.push({
                        unit_id: val.unit_id,
                        unit_name: val.unit_name
                    });
                    optionData += '<option value="' + val.unit_name + '">';
                });
                $("#unit" + id + "Datalist, #edit_unitDatalist").html(optionData);
                if (value) {
                    $("#unit" + id).val(value);
                }
            },
            error: function(err) {
                console.log(err);
            }
        });
    }

    var routeList = [];

    function getRoute(id = '', value = null) {
        $.ajax({
            url: 'ajax/Wprescripation/getRoute.php',
            type: 'get',
            dataType: 'json',
            success: function(data) {
                routeList = [];
                var optionData = '';
                $.each(data, function(key, val) {
                    routeList.push({
                        route_id: val.route_id,
                        routes: val.routes
                    });
                    optionData += '<option value="' + val.routes + '">';
                });
                $("#route" + id + "Datalist, #edit_routeDatalist").html(optionData);
                if (value) {
                    $("#route" + id).val(value);
                }
            },
            error: function(err) {
                console.log(err);
            }
        });
    }

    function getDosages(id = '', value = null) {
        $.ajax({
            url: 'ajax/Wprescripation/getDosages.php',
            type: 'get',
            dataType: 'json',
            success: function(data) {
                var optionData = '<option value="">Select Dosages</option>';
                $.each(data, function(key, val) {
                    optionData += '<option value="' + val.dosage_id + '">' + val.dosages + '</option>';
                });

                $("#dosage" + id).html(optionData);
                $("#edit_dosage").html(optionData);

                if (value) {
                    $("#dosage" + id).val(value);
                    $("#edit_dosage").val(value);
                }
            },
            error: function(err) {
                console.log(err);
            }
        });
    }

    function getInTakePeriod(id = '', value = null) {
        $.ajax({
            url: 'ajax/Wprescripation/getInTakePeriod.php',
            type: 'get',
            dataType: 'json',
            success: function(data) {
                var optionData = '<option value="">Select Intake Period</option>';
                $.each(data, function(key, val) {
                    optionData += '<option value="' + val.intake_id + '">' + val.intake_name + '</option>';
                });

                $("#when" + id).html(optionData);
                $("#edit_when").html(optionData);

                if (value) {
                    $("#when" + id).val(value);
                    $("#edit_when").val(value);
                }
            },
            error: function(err) {
                console.log(err);
            }
        });
    }

    function handleDosageChange(selectedDose) {
        if (selectedDose !== "") {
            getTimeForDose(selectedDose);
        } else {
            $("#time").html('<option value="">Select Time</option>');
        }
    };

    function getTimeForDose(doseId, id = '') {
        $.ajax({
            url: 'ajax/Wprescripation/getTime.php',
            type: 'get',
            data: { dose_id: doseId },
            dataType: 'json',
            success: function(data) {
                var timeOptions = '';
                if (data.length === 0) {
                    timeOptions = '<option value="">No available time</option>';
                } else {
                    $.each(data, function(index, timeItem) {
                        timeOptions += '<option value="' + timeItem.time_id + '">' + timeItem.time + '</option>';
                    });
                }
                $("#time" + id).html(timeOptions).trigger('change');
            },
            error: function(err) {
                console.error("Error retrieving time data", err);
            }
        });
    }

    function getmodalTimeForDose(doseId) {
        $.ajax({
            url: 'ajax/Wprescripation/getTime.php',
            type: 'get',
            data: { dose_id: doseId },
            dataType: 'json',
            success: function(data) {
                var timeOptions = '';
                if (data.length === 0) {
                    timeOptions = '<option value="">No available time</option>';
                } else {
                    $.each(data, function(index, timeItem) {
                        timeOptions += '<option value="' + timeItem.time_id + '">' + timeItem.time + '</option>';
                    });
                }
                $("#edit_time").html(timeOptions);
            },
            error: function(err) {
                console.error("Error retrieving time data", err);
            }
        });
    }

    var allTests = [];

    function gettests(value = null) {
        $.ajax({
            url: 'ajax/Wprescripation/getTests.php',
            type: 'get',
            dataType: 'json',
            success: function (data) {
                allTests = [];
                let optionData = '';
                $.each(data, function (index, test) {
                    var test_id = test.test_id;
                    var testName = test.test_name.trim().toUpperCase();
                    var testPrice = test.test_price;
                    allTests.push({ test_id: test_id, test_name: testName, test_price: testPrice });
                    optionData += '<option value="' + testName + '">';
                });
                $("#investigationDatalist").html(optionData);
                $("#edit_investigationDatalist").html(optionData);

                if (value) {
                    var trimmedValue = value.trim().toUpperCase();
                    $('#investigation').val(trimmedValue);
                    setTestPriceByName(trimmedValue, '#test_price');

                    $('#edit_investigation').val(trimmedValue);
                    setTestPriceByName(trimmedValue, '#edit_test_price');
                }
            },
            error: function (err) {
                console.log("Error fetching test data:", err);
            }
        });
    }

    function setTestPriceByName(name, priceFieldSelector) {
        var trimmedName = name.trim().toUpperCase();
        var test = allTests.find(function (t) {
            return t.test_name === trimmedName;
        });
        if (test) {
            $(priceFieldSelector).val(test.test_price);
        } else {
            $(priceFieldSelector).val('0');
        }
    }

    $(document).on('input', '#investigation', function () {
        setTestPriceByName($(this).val(), '#test_price');
    });

    $(document).on('input', '#edit_investigation', function () {
        setTestPriceByName($(this).val(), '#edit_test_price');
    });

    let tableCreated = false;
    let medicineArray = [];
    let editingIndex = null;

    $(document).on('click', '.adding-medicine', function () {
        let drugName = $('#drugName').val();
        let typeText = $('#medicineType').val();
        let unitText = $('#unit').val();
        let routeText = $('#route').val();

        let dosageId = $('#dosage').val();
        let dosageText = $('#dosage option:selected').text();

        let whenId = $('#when').val();
        let whenText = $('#when option:selected').text();

        let timeId = $('#time').val();
        let timeText = $('#time option:selected').text();

        let duration_value = $('#duration_value').val();
        let duration = $('#duration').val();

        let notes = $('#notes').val();
        let shortNotes = notes.length > 10 ? notes.substring(0, 10) + "..." : notes;

        if (!drugName || !typeText || !unitText || !routeText || !dosageId || !whenId || !timeId || !duration_value || !duration) {
            
            Swal.fire({
                text: 'Please fill all fields before adding.',
                confirmButtonText: 'OK'
            });
            return;
        }

        const medData = {
            drugName, typeText, unitText, routeText, dosageId, whenId, timeId,
            duration_value, duration, notes, dosageText, whenText, timeText
        };

        const medDisplay = {
            drugName, typeText, unitText, routeText, dosageText, whenText, timeText,
            duration, duration_value, shortNotes
        };

        medicineArray.push(medData);

        if (!tableCreated) {
            let table = $('<table id="medicineTable"></table>').css({
                'font-size': '12px',
                'width': '100%',
                'border-collapse': 'collapse',
                'border': '1px solid #ccc',
                'margin-top': '10px'
            });

            let thead = $('<thead></thead>').append(
                $('<tr></tr>').append(
                    $('<th>S.No</th>'),
                    $('<th>Medicine</th>'),
                    $('<th>Type</th>'),
                    $('<th>Unit</th>'),
                    $('<th>Route</th>'),
                    $('<th>Dosage</th>'),
                    $('<th>In-take</th>'),
                    $('<th>Time</th>'),
                    $('<th>Duration</th>'),
                    $('<th>Note</th>'),
                    $('<th>Action</th>')
                )
            );

            thead.find('th').css({
                'padding': '8px',
                'border': '1px solid #ddd',
                'background': 'lightblue',
                'text-align': 'center',
                'font-weight': 'bold'
            });

            let tbody = $('<tbody></tbody>').css({
                'padding': '2px',
                'margin': '0',
            });

            table.append(thead).append(tbody);
            $('#medicineTableWrapper').append(table);
            tableCreated = true;
        }

        appendRowToTable(medDisplay, medicineArray.length - 1); 

        $('#drugName, #medicineType, #unit, #route, #dosage, #when, #time, #duration_value, #notes').val('');
        toggleMedSpans();
        // console.log(medicineArray);
    });

    function appendRowToTable(data, index) {
        let row = $('<tr></tr>');
        row.append($('<td class="sno"></td>').text(index + 1));
        row.append($('<td></td>').text(data.drugName));
        row.append($('<td></td>').text(data.typeText));
        row.append($('<td></td>').text(data.unitText));
        row.append($('<td></td>').text(data.routeText));
        row.append($('<td></td>').text(data.dosageText));
        row.append($('<td></td>').text(data.whenText));
        row.append($('<td></td>').text(data.timeText));
        row.append($('<td></td>').text(data.duration_value + ' ' + data.duration));
        row.append($('<td></td>').text(data.shortNotes));

        row.children('td').css({
            'padding': '2px 4px',
            'border': '1px solid #ccc',
            'font-size': '12px',
            'text-align': 'center'
        });

        const actionTd = $('<td></td>').css({ 'text-align': 'center', 'border': '1px solid #ccc' });

        const editIcon = $('<i class="fas fa-edit edit-btn" title="Edit"></i>').css({
            'cursor': 'pointer', 'margin-right': '5px', 'color': '#007bff'
        }).data('index', index);

        const deleteIcon = $('<i class="fas fa-trash delete-btn" title="Delete"></i>').css({
            'cursor': 'pointer', 'color': 'red'
        });

        actionTd.append(editIcon).append(deleteIcon);
        row.append(actionTd);

        $('#medicineTable tbody').append(row);
        updateSerialNumbers();
    
    }

    function updateSerialNumbers() {
        $('#medicineTable tbody tr').each(function(i) {
            $(this).find('td.sno').text(i + 1);
        });
    }

    $(document).on('click', '.delete-btn', function () { 
        const row = $(this).closest('tr');
        const index = row.index();
        
        medicineArray.splice(index, 1);
        row.remove();

        if ($('#medicineTable tbody tr').length === 0) {
            $('#medicineTable').remove();
            tableCreated = false;
        } else {
            updateSerialNumbers();
        }
    });

    $(document).on('click', '.edit-btn', function () {
        editingIndex = $(this).data('index');
        const med = medicineArray[editingIndex];

        $('#edit_drugName').val(med.drugName);
        $('#edit_medicineType').val(med.typeText);
        $('#edit_unit').val(med.unitText);
        $('#edit_route').val(med.routeText);
        $('#edit_dosage').val(med.dosageId);
        getmodalTimeForDose(med.dosageId);
        $('#edit_when').val(med.whenId);
        $('#edit_duration_value').val(med.duration_value);
        $('#edit_duration').val(med.duration);
        $('#edit_notes').val(med.notes);
        setTimeout(() => {
            $('#edit_time').val(med.timeId);

        }, 500);

        $('#editVitalsModal').modal('show');
    });

    $('#updateVitals').on('click', function () {
        if (editingIndex !== null) {
            const updated = {
                drugName: $('#edit_drugName').val(),
                typeText: $('#edit_medicineType').val(),
                unitText: $('#edit_unit').val(),
                routeText: $('#edit_route').val(),
                dosageId: $('#edit_dosage').val(),
                whenId: $('#edit_when').val(),
                timeId: $('#edit_time').val(),
                duration_value: $('#edit_duration_value').val(),
                duration: $('#edit_duration').val(),
                notes: $('#edit_notes').val(),
                dosageText: $('#edit_dosage option:selected').text(),
                whenText: $('#edit_when option:selected').text(),
                timeText: $('#edit_time option:selected').text()
            };

            medicineArray[editingIndex] = updated;

            const display = {
                drugName: updated.drugName,
                typeText: updated.typeText,
                unitText: updated.unitText,
                routeText: updated.routeText,
                dosageText: $('#edit_dosage option:selected').text(),
                whenText: $('#edit_when option:selected').text(),
                timeText: $('#edit_time option:selected').text(),
                duration_value: updated.duration_value,
                duration: updated.duration,
                shortNotes: updated.notes.length > 10 ? updated.notes.substring(0, 10) + "..." : updated.notes
            };

            const row = $('#medicineTable tbody tr').eq(editingIndex);
            const cells = row.find('td');

            cells.eq(1).text(display.drugName);
            cells.eq(2).text(display.typeText);
            cells.eq(3).text(display.unitText);
            cells.eq(4).text(display.routeText);
            cells.eq(5).text(display.dosageText);
            cells.eq(6).text(display.whenText);
            cells.eq(7).text(display.timeText);
            cells.eq(8).text(display.duration_value + ' ' + display.duration);
            cells.eq(9).text(display.shortNotes);

            $('#editVitalsModal').modal('hide');
            editingIndex = null;
        }
    });
    
    function toggleTestSpans() {
      var drugName = $('#investigation').val().trim();
      if (drugName === '') {
        $('.invest').hide();
      } else {
        $('.invest').show();
      }
    }

    // Tests One
    let investigationArray = [];
    let editingInvestigationIndex = null;
    let investigationTableCreated = false;

    $(document).on('click', '.adding-form', function () {
        let investigation = $('#investigation').val().trim();
        let instruction = $('#testnotes').val().trim();
        let price = $('#test_price').val().trim();

        if (!investigation) {
            Swal.fire({
                text: 'Please fill investigation field before adding.',
                confirmButtonText: 'OK'
            });
            return;
        }

        if (!price) {
            Swal.fire({
                text: 'Please fill price field before adding.',
                confirmButtonText: 'OK'
            });
        }

        const data = { investigation, instruction, price, test_group_id : '', test_group_name : '', test_group_price: '' };
        const display = { investigation, instruction, price };

        investigationArray.push(data);

        if (!investigationTableCreated) {
            let tableWrapper = $(`
                <div id="investigationTableContainer" style="position:relative;">
                    <i class="fas fa-times text-danger" id="closeInvestigationTable"
                    style="position:absolute; top:-10px; right:-10px; background:white; border-radius:50%; padding:4px; border:1px solid #ccc; cursor:pointer;"
                    title="Remove Table"></i>
                </div>
            `);

            let table = $('<table id="investigationTable"></table>').css({
                'font-size': '12px',
                'width': '100%',
                'border-collapse': 'collapse',
                'border': '1px solid #ccc',
                'text-align': 'center',
                'margin-top': '10px'
            });

            let thead = $('<thead></thead>').append(
                $('<tr></tr>').append(
                    $('<th>S.No</th>'),
                    $('<th>Investigation</th>'),
                    $('<th>Instruction</th>'),
                    $('<th>Template Price</th>'),
                    $('<th>Action</th>')
                )
            );

            thead.find('th').css({
                'padding': '8px',
                'border': '1px solid #ddd',
                'background': 'lightblue',
                'text-align': 'center',
                'font-weight': 'bold'
            });

            let tbody = $('<tbody></tbody>').css({ 'padding': '2px', 'margin': '0' });

            table.append(thead).append(tbody);
            tableWrapper.append(table);
            $('#investigationTableWrapper').append(tableWrapper);
            investigationTableCreated = true;
        }

        appendInvestigationRow(display, investigationArray.length - 1);
        $('#investigation, #testnotes, #test_price').val('');
        toggleTestSpans();
    });

    function appendInvestigationRow(data, index) {
        let row = $('<tr></tr>');
        row.append($('<td class="sno"></td>').text(index + 1));
        row.append($('<td></td>').text(data.investigation));
        row.append($('<td></td>').text(data.instruction));
        row.append($('<td></td>').text(data.price));

        row.children('td').css({
            'padding': '2px 4px',
            'border': '1px solid #ccc',
            'font-size': '12px',
            'text-align': 'center'
        });

        const actionTd = $('<td></td>').css({ 'text-align': 'center', 'border': '1px solid #ccc' });

        const editIcon = $('<i class="fas fa-edit edit-investigation-btn" title="Edit"></i>').css({
            'cursor': 'pointer', 'margin-right': '5px', 'color': '#007bff'
        }).data('index', index);

        const deleteIcon = $('<i class="fas fa-trash delete-investigation-btn" title="Delete"></i>').css({
            'cursor': 'pointer', 'color': 'red'
        });

        actionTd.append(editIcon).append(deleteIcon);
        row.append(actionTd);

        $('#investigationTable tbody').append(row);
        updateInvestigationSno();
        
    }

    function updateInvestigationSno() {
        $('#investigationTable tbody tr').each(function (i) {
            $(this).find('td.sno').text(i + 1);
        });
    }

    $(document).on('click', '.delete-investigation-btn', function () {
        const row = $(this).closest('tr');
        const index = row.index();

        investigationArray.splice(index, 1);
        row.remove();

        if ($('#investigationTable tbody tr').length === 0) {
            $('#investigationTable').remove();
            investigationTableCreated = false;
        } else {
            updateInvestigationSno();
        }
    });

    $(document).on('click', '.edit-investigation-btn', function () {
        editingInvestigationIndex = $(this).data('index');
        const data = investigationArray[editingInvestigationIndex];

        $('#edit_investigation').val(data.investigation);
        $('#edit_instruction').val(data.instruction);
        $('#edit_test_price').val(data.price);

        $('#editInvestigationModal').modal('show');
    });

    $('#cancelEditInvestigation').on('click', function () {
        $('#editInvestigationModal').modal('hide');
        editingInvestigationIndex = null;
    });

    $('#saveEditInvestigation').on('click', function () {
        if (editingInvestigationIndex !== null) {
            const updated = {
                investigation: $('#edit_investigation').val().trim(),
                instruction: $('#edit_instruction').val().trim(),
                price: $('#edit_test_price').val().trim()
            };

            investigationArray[editingInvestigationIndex] = updated;

            const row = $('#investigationTable tbody tr').eq(editingInvestigationIndex);
            const cells = row.find('td');

            cells.eq(1).text(updated.investigation);
            cells.eq(2).text(updated.instruction);
            cells.eq(3).text(updated.price);

            $('#editInvestigationModal').modal('hide');
            editingInvestigationIndex = null;
        }
    });

    $(document).on("input", "#test_price", function () {
        this.value = this.value.replace(/[^0-9.]/g, '');   
        this.value = this.value.replace(/(\..*?)\..*/g, '$1'); 
    });

    $('#addinvestigationTemplateBtn').on('click', function () {
        $('#investigationtemplateName').val('');
        $('#totalPrice').val('');
        $('#templateSaveModal').modal('show');
    });

    $('#saveTemplateBtn').on('click', function () {
        const templateName = $('#investigationtemplateName').val().trim();
        const totalPrice = $('#totalPrice').val().trim();

        const org_id = $('#organizations').val();

        if (!templateName || !totalPrice) {
            Swal.fire({
                icon: 'warning',
                title: 'Missing Fields',
                text: 'Please fill all fields.'
            });
            return;
        }

        if (investigationArray.length === 0) {
            Swal.fire({
                icon: 'warning',
                title: 'No Tests Added',
                text: 'Please add at least one test.'
            });
            return;
        }

        const data = {
            template_name: templateName,
            total_price: totalPrice,
            tests: investigationArray,
            organizations: org_id
        };

        $.ajax({
            url: 'ajax/Wprescripation/addinvestigationTemplate.php',
            method: 'POST',
            contentType: 'application/json',
            data: JSON.stringify(data),
            dataType: 'json',
            success: function (response) {
                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Saved!',
                        text: 'Template saved successfully!'
                    });
                    $('#templateSaveModal').modal('hide');
                    investigationArray = [];
                    $('#investigationTableWrapper').empty();
                    investigationTableCreated = false;
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: 'Error saving template.'
                    });
                }
            },
            error: function (xhr, status, error) {
                Swal.fire({
                    icon: 'error',
                    title: 'AJAX Error',
                    text: error
                });
                console.error('AJAX Error:', error);
            }
        });
    });

    function loadInvestigationTemplates() {
        const orgId = $('#organizations').val();

        $.ajax({
            url: 'ajax/Wprescripation/get_investigationTemplates.php',
            method: 'GET',
            data: { org_id: orgId },      
            dataType: 'json',
            success: function (response) {
                const $container = $('#investigationtemplateDropdown');
                $container.empty();

                if (response.success && response.templates.length > 0) {
                    response.templates.forEach(template => {
                        const $templateDiv = $(`
                            <div class="template-option mb-2 p-2 border rounded d-flex justify-content-between align-items-start investigationtemplatename" 
                                style="cursor:pointer;" 
                                data-tests='${JSON.stringify(template.test_id)}'
                                data-group-id="${template.test_group_id}"
                                data-group-name="${template.test_group_name}"
                                data-group-price="${template.test_group_price}">

                                <div>
                                    <strong>${template.test_group_name}</strong>
                                    <p class="mb-0">${
                                        Array.isArray(template.test_id)
                                        ? template.test_id.map(t => t.investigation).join(', ')
                                        : ''
                                    }</p>
                                </div>

                                <div class="d-flex flex-column align-items-center ms-2">
                                    <i class="fas fa-edit mb-2 text-primary edit-template" 
                                    style="cursor:pointer;" 
                                    title="Edit Template"
                                    onclick="gettemplatedata('${template.test_group_id}');"></i>

                                    <i class="fas fa-trash-alt text-danger delete-template" 
                                    data-id="${template.test_group_id}" 
                                    style="cursor:pointer;" 
                                    title="Delete Template"></i>
                                </div>
                            </div>
                        `);
                        $container.append($templateDiv);
                    });
                } else {
                    $container.html('<div>No templates found.</div>');
                }
            },
            error: function (xhr, status, error) {
                console.error('Error loading templates:', error);
            }
        });
    }

    $(document).ready(function(){
        loadInvestigationTemplates();
        $('#organizations').on('change', () => loadInvestigationTemplates());
    });

    $('.investgationhistory').on('click', loadInvestigationTemplates);

    var testSerial = 1;

    $(document).on('click', '.investigationtemplatename', function (e) {
        if ($(e.target).hasClass('edit-template') || $(e.target).hasClass('delete-template')) return;

        const $div = $(this).closest('.template-option');
        const dataTests = $div.attr('data-tests');
        const test_group_id = $div.data('group-id');
        const test_group_name = $div.data('group-name');
        const test_group_price = $div.data('group-price');

        let testList = [];
        try {
            testList = typeof dataTests === 'string' ? JSON.parse(dataTests) : dataTests;
        } catch (e) {
            return; 
        }

        if (!testList || testList.length === 0) return;

        const tableId = '#investigationTable';

        const isDuplicate = $(`${tableId} tbody tr`).filter(function () {
            return $(this).data('group-id') === test_group_id;
        }).length > 0;

        if (isDuplicate) return;

        if (!investigationTableCreated) {
            let tableWrapper = $(`
                <div id="investigationTableContainer" style="position:relative;">
                    <i class="fas fa-times text-danger" id="closeInvestigationTable"
                    style="position:absolute; top:-10px; right:-10px; background:white; border-radius:50%; padding:4px; border:1px solid #ccc; cursor:pointer;"
                    title="Remove Table"></i>
                </div>
            `);

            let table = $('<table id="investigationTable"></table>').css({
                'font-size': '12px',
                'width': '100%',
                'border-collapse': 'collapse',
                'border': '1px solid #ccc',
                'text-align': 'center',
                'margin-top': '10px'
            });

            let thead = $('<thead></thead>').append(
                $('<tr></tr>').append(
                    $('<th>S.No</th>'),
                    $('<th>Investigation</th>'),
                    $('<th>Instruction</th>'),
                    $('<th>Template Price</th>'),
                    $('<th>Action</th>')
                )
            );

            thead.find('th').css({
                'padding': '8px',
                'border': '1px solid #ddd',
                'background': 'lightblue',
                'text-align': 'center',
                'font-weight': 'bold'
            });

            let tbody = $('<tbody></tbody>').css({ 'padding': '2px', 'margin': '0' });

            table.append(thead).append(tbody);
            tableWrapper.append(table);
            $('#investigationTableWrapper').append(tableWrapper);
            investigationTableCreated = true;
        }

        // Update serial number
        const existingSnoCells = $(`${tableId} tbody td:first-child`);
        if (existingSnoCells.length > 0) {
            let lastSNo = 0;
            existingSnoCells.each(function () {
                const sno = parseInt($(this).text());
                if (!isNaN(sno) && sno > lastSNo) lastSNo = sno;
            });
            testSerial = lastSNo + 1;
        }

        const tbody = $(`${tableId} tbody`);

        testList.forEach((test, index) => {
            const testData = {
                investigation: test.investigation || '',
                instruction: test.instruction || '',
                price: test.price || '',
                test_group_id: test_group_id,
                test_group_name: test_group_name,
                test_group_price: test_group_price
            };

            investigationArray.push(testData);

            const $row = $('<tr></tr>').attr('data-group-id', test_group_id); 

            $row.append($('<td></td>').text(testSerial++));
            $row.append($('<td></td>').text(testData.investigation));
            $row.append($('<td></td>').text(testData.instruction));

            if (index === 0) {
                $row.append($('<td rowspan="' + testList.length + '"></td>').text(test_group_price));
                $row.append($('<td rowspan="' + testList.length + '"></td>').html(''));
            }

            $row.children('td').css({
                'padding': '2px 4px',
                'border': '1px solid #ccc',
                'font-size': '12px',
                'text-align': 'center'
            });

            tbody.append($row);
        });
    });

    $(document).on('click', '.delete-template', function (e) {
        e.stopPropagation();
        const id = $(this).data('id');

        Swal.fire({
            icon: 'warning',
            title: 'Are you sure?',
            text: 'Do you want to delete this template?',
            showCancelButton: true,
            confirmButtonText: 'Yes, delete it!'
        }).then(result => {
            if (result.isConfirmed) {
                $.ajax({
                    url: 'ajax/Wprescripation/delete_investigationTemplate.php',
                    method: 'POST',
                    data: { id },
                    success: function (response) {
                        if (response.success) {
                            Swal.fire('Deleted!', 'Template has been deleted.', 'success');
                            loadInvestigationTemplates();
                        } else {
                            Swal.fire('Error', 'Failed to delete template.', 'error');
                        }
                    }
                });
            }
        });
    });

    $("#schemeForm").submit(function() {
        event.preventDefault();

        var id = $("#id").val();
        var organizations = $("#organizations").val();
        var patient_id = $("#patient_id").val();
        var application_id = $("#application_id").val();
        var doc_name = $("#doc_name").val();
        var department_name = $("#department_name").val();
        var prescriptiondate = $("#prescription_date").val();
        var remarks = $("#remarks").val();
       

        if (!organizations) {
            Swal.fire({
                icon: 'warning',
                title: 'Missing Patient Name',
                text: 'Please enter the Organization Id. Incase Please Login Again',
                confirmButtonText: 'OK'
            });
            return;
        }

        if (!doc_name) {
            Swal.fire({
                icon: 'warning',
                title: 'Missing Doctor Name',
                text: 'Please enter the doctor name.',
                confirmButtonText: 'OK'
            });
            return;
        }
        
         if (!department_name) {
            Swal.fire({
                icon: 'warning',
                title: 'Missing Departments',
                text: 'Please enter the departments.',
                confirmButtonText: 'OK'
            });
            return;
        }

        if (!prescriptiondate) {
            Swal.fire({
                icon: 'warning',
                title: 'Missing Prescription Date',
                text: 'Please enter the prescription date.',
                confirmButtonText: 'OK'
            });
            return;
        }

        if (!patient_id) {
            Swal.fire({
                icon: 'warning',
                title: 'Missing Patient ID',
                text: 'Please enter the patient ID.',
                confirmButtonText: 'OK'
            });
            return;
        }

        if (!application_id) {
            Swal.fire({
                icon: 'warning',
                title: 'Missing Appointment ID',
                text: 'Please enter the appointment ID.',
                confirmButtonText: 'OK'
            });
            return;
        }

        var reviewInput = $("#reviewInput").val().replace(/\s+/g, '');
        var reviewSelect = $("#reviewSelect").val();
        var reviewCalculatedDate = $("#reviewCalculatedDate").val();

        const subitem = [];

        medicineArray.forEach(function(item) {
            const cleanDrugName = item.drugName ? item.drugName.replace(/\s+/g, '').toUpperCase() : '';
            const cleanType = item.typeText ? item.typeText.replace(/\s+/g, '').toUpperCase() : '';
            const cleanUnit = item.unitText ? item.unitText.replace(/\s+/g, '').toUpperCase() : '';
             const cleanRoute = item.routeText ? item.routeText.replace(/\s+/g, '').toUpperCase() : '';

            const medicineObj = medicineList.find(med => {
                const medName = med.name ? med.name.replace(/\s+/g, '').toUpperCase() : '';
                return medName === cleanDrugName;
            });

            const unitObj = unitList.find(unit => {
                const unitName = unit.unit_name ? unit.unit_name.replace(/\s+/g, '').toUpperCase() : '';
                return unitName === cleanUnit;
            });

            const typeObj = medicineTypeList.find(type => {
                const typeName = type.type_name ? type.type_name.replace(/\s+/g, '').toUpperCase() : '';
                return typeName === cleanType;
            });


            const medicine_id = medicineObj ? medicineObj.medicine_id : null;
            const unit_id = unitObj ? unitObj.unit_id : null;
            const type_id = typeObj ? typeObj.type_id : null;

         
            subitem.push({
                medicine_id: medicine_id,
                medicine_name: item.drugName || '',  
                type_id: type_id,
                type_text: item.typeText || '',      
                unit_id: unit_id,
                unit_text: item.unitText || '', 
                route_id: item.route_id || '',  
                routes: item.routeText || '',      
                dosage_id: item.dosageId,
                when_id: item.whenId,
                time_id: item.timeId,
                duration_value: item.duration_value,
                duration: item.duration,
                notes: item.notes,
                med_status: '1',
                timeText: item.timeText,
                dosageText: item.dosageText,
                whenText: item.whenText
            });

        });



        const investigationItems = [];
        let totalDoctorPrice = 0;
        let totalStandardPrice = 0;

        investigationArray.forEach(item => {
            const enteredName = item.investigation ? item.investigation.trim().replace(/\s+/g, '').toUpperCase() : '';
            const enteredPrice = parseFloat(item.price) || 0;

            const matchedTest = allTests.find(test => {
                const testName = test.test_name ? test.test_name.trim().replace(/\s+/g, '').toUpperCase() : '';
                return testName === enteredName;
            });

            const test_id = matchedTest ? matchedTest.test_id : null;
            const standardPrice = matchedTest ? parseFloat(matchedTest.test_price) || 0 : 0;

            totalDoctorPrice += enteredPrice;
            totalStandardPrice += standardPrice;

            investigationItems.push({
                test_id: test_id,
                test_name: item.investigation || '',
                instruction: item.instruction || '',
                doctor_price: enteredPrice,
                standard_price: standardPrice,
                test_status: '1',
                test_group_id: item.test_group_id || '', 
                test_group_name: item.test_group_name || '', 
                test_group_price: item.test_group_price || ''
            });
        });

        if(subitem.length === 0){
            Swal.fire('Warning', 'Please add at least one medicine before submitting.', 'warning');
            return;
        }

        if(investigationItems.length === 0){
            Swal.fire('Warning', 'Please add at least one test before submitting.', 'warning');
            return;
        }

        const postData = {
            id,
            organizations,
            patient_id,
            application_id,
            doc_name,
            department_name,
            prescriptiondate,
            reviewInput,
            reviewSelect,
            reviewCalculatedDate,
            remarks,
            medicine: subitem,
            investigation: investigationItems,
        };

        $.ajax({
            url: 'ajax/In-Patient/insert_finalprescription.php',
            type: 'POST',
            data: JSON.stringify(postData),
            contentType: 'application/json',
            success: function (data) {
                console.log(data);
                if (data == 1) {
                    console.log(data);
                    Swal.fire({
                        title: '',
                        text: 'Final Prescription Added Successfully',
                        icon: 'success',
                        confirmButtonText: 'OK'
                    }).then(function () {
                        $("#id").val('');
                        getprescription();
                        location.reload();
                    });
                } else if (data == 2) {
                    Swal.fire({
                        title: '',
                        text: 'Final Prescription updated Successfully',
                        icon: 'success',
                        confirmButtonText: 'OK'
                    }).then(function () {
                        $("#id").val('');
                        getprescription();
                        location.reload();
                    });
                } else if (data == 3) {
                    Swal.fire({
                        title: '',
                        text: 'Patient Id is Discharged',
                        icon: 'success',
                        confirmButtonText: 'OK'
                    }).then(function () {
                        $("#id").val('');
                        getprescription();
                        location.reload();
                    });
                } else {
                    Swal.fire('', 'All fields required', 'warning');
                }
            },
            error: function (err) {
                console.log(err);
                Swal.fire('Error', 'An error occurred while submitting.', 'error');
            }
        });

    });

    function deleteP(id, patient_id) {
        swal({
            title: "Are you sure?",
            text: "Do you want to delete \"" + patient_id + "\"?",
            icon: "warning",
            buttons: true,
            dangerMode: true,
        }).then((willDelete) => {
            if (willDelete) {
                $.ajax({
                    url: 'ajax/In-Patient/deleteFinalprescription.php',
                    type: 'POST',
                    data: { id: id },
                    success: function(data) {
                        if (data == 1) {
                            swal("", patient_id + " Record Deleted Successfully", "success")
                                .then(() => {
                                    getprescription();
                                });
                        } else {
                            swal("", "Error occurred. Please try again", "error");
                        }
                    },
                    error: function(err) {
                        console.log(err);
                        swal("", "Error occurred. Please try again", "error");
                    }
                });
            }
        });
    }

    function GetPreviousPrescriptionData() {
        // alert();
        let selectElement = document.getElementById("patient_id");
        let patient_id = selectElement.value;  
        let application_id = $('#application_id').val();
        if (!patient_id) {
            console.error("Patient ID not found.");
            return;
        }

        var organizations = $("#organizations").val();

        $.ajax({
            url: 'ajax/In-Patient/getPatientDetails.php',
            type: 'POST',
            data: { patient_id: patient_id, organizations: organizations,application_id:application_id },
            dataType: 'json',
            success: function(data) {
                // console.log(data);
                if (data && data.prescription) {
                    const prescription = data.prescription;
                    const prescriptionDate = prescription.prescriptiondate;
                    const today = new Date().toISOString().split('T')[0];

                    // if (prescriptionDate !== today) {

                        $('#prescription_date').val('');
                        $('#department_name').val('').trigger('change.select2');
                        $('#doc_name').val('');
                        $('#reviewInput').val('');
                        $('#reviewSelect').val('');
                        $('#reviewCalculatedDate').val('');
                        $('remarks').val('');
                        $('#id').val('');

                        medicineArray = [];
                        $('#medicineTableWrapper').empty();
                        tableCreated = false;

                        investigationArray = [];
                        $('#investigationTableWrapper').empty();
                        investigationTableCreated = false;

                        const reviewAfter = prescription.reviewafter;
                        const [reviewValue, reviewUnit] = reviewAfter.split(" ");
                        // console.log(prescription.id);
                        $('#id').val(prescription.id);
                        $('#reviewInput').val(reviewValue);
                        $('#reviewSelect').val(reviewUnit);
                        $('#prescription_date').val(prescriptionDate);
                        $('#department_name').val(prescription.departments).trigger('change.select2');
                        loadDoctorsByDepartment(() => {
                            $('#doc_name').val(prescription.doctor_name).change();
                        });
                        $('#remarks').val(prescription.remarks);
                        $('#reviewCalculatedDate').val(prescription.reviewafterdate);

                        // Medicines
                        let medicineEditList = [];
                        try {
                            medicineEditList = typeof prescription.medicine_details === 'string' ? JSON.parse(prescription.medicine_details) : prescription.medicine_details;
                        } catch (e) {
                            console.error("Failed to parse medicines JSON:", e);
                            medicineEditList = [];
                        }

                        medicineArray = [];

                        if (!tableCreated) {
                            let table = $('<table id="medicineTable"></table>').css({
                                'font-size': '12px',
                                'width': '100%',
                                'border-collapse': 'collapse',
                                'border': '1px solid #ccc',
                                'margin-top': '10px'
                            });

                            let thead = $('<thead></thead>').append(
                                $('<tr></tr>').append(
                                    $('<th>S.No</th>'),
                                    $('<th>Medicine</th>'),
                                    $('<th>Type</th>'),
                                    $('<th>Unit</th>'),
                                    $('<th>Route</th>'),
                                    $('<th>Dosage</th>'),
                                    $('<th>In-take</th>'),
                                    $('<th>Time</th>'),
                                    $('<th>Duration</th>'),
                                    $('<th>Note</th>'),
                                    $('<th>Action</th>')
                                )
                            );

                            thead.find('th').css({
                                'padding': '8px',
                                'border': '1px solid #ddd',
                                'background': 'lightblue',
                                'text-align': 'center',
                                'font-weight': 'bold'
                            });

                            let tbody = $('<tbody></tbody>').css({
                                'padding': '2px',
                                'margin': '0',
                            });

                            table.append(thead).append(tbody);
                            $('#medicineTableWrapper').append(table);
                            tableCreated = true;
                        } else {
                            $('#medicineTable tbody').empty();
                        }

                        medicineEditList.forEach((med, index) => {
                            const medData = {
                                drugName: med.medicine_name,
                                typeText: med.type_text,
                                unitText: med.unit_text,
                                routeText: med.routes,
                                dosageId: med.dosage_id,
                                whenId: med.when_id,
                                timeId: med.time_id,
                                duration_value: med.duration_value,
                                duration: med.duration,
                                notes: med.notes,
                                dosageText: med.dosageText,
                                whenText: med.whenText,
                                timeText: med.timeText
                            };

                            const medDisplay = {
                                drugName: med.medicine_name,
                                typeText: med.type_text,
                                unitText: med.unit_text,
                                routeText: med.routes,
                                dosageText: med.dosageText,
                                whenText: med.whenText,
                                timeText: med.timeText,
                                duration: med.duration,
                                duration_value: med.duration_value,
                                shortNotes: med.notes.length > 10 ? med.notes.substring(0, 10) + "..." : med.notes
                            };

                            medicineArray.push(medData);
                            appendRowToTable(medDisplay, index);
                        });

                        // Investigations
                        let testList = [];
                        try {
                            testList = typeof prescription.test_details === 'string' ? JSON.parse(prescription.test_details) : prescription.test_details;
                        } catch (e) {
                            console.error("Failed to parse tests JSON:", e);
                            testList = [];
                        }

                        investigationArray = [];

                        if (!investigationTableCreated) {
                            let table = $('<table id="investigationTable"></table>').css({
                                'font-size': '12px',
                                'width': '100%',
                                'border-collapse': 'collapse',
                                'border': '1px solid #ccc',
                                'margin-top': '10px'
                            });

                            let thead = $('<thead></thead>').append(
                                $('<tr></tr>').append(
                                    $('<th>S.No</th>'),
                                    $('<th>Investigation</th>'),
                                    $('<th>Instruction</th>'),
                                    $('<th>Price</th>'),
                                    $('<th>Action</th>')
                                )
                            );

                            thead.find('th').css({
                                'padding': '8px',
                                'border': '1px solid #ddd',
                                'background': 'lightblue',
                                'text-align': 'center',
                                'font-weight': 'bold'
                            });

                            let tbody = $('<tbody></tbody>').css({ 'padding': '2px', 'margin': '0' });

                            table.append(thead).append(tbody);
                            $('#investigationTableWrapper').append(table);
                            investigationTableCreated = true;
                        } else {
                            $('#investigationTable tbody').empty();
                        }

                        testList.forEach((test, index) => {
                            const testData = {
                                investigation: test.test_name,
                                instruction: test.instruction,
                                price: test.doctor_price,
                                test_group_id: test.test_group_id,
                                test_group_name: test.test_group_name,
                                test_group_price: test.test_group_price
                            };

                            investigationArray.push(testData);
                            appendInvestigationRow(testData, index);
                        });

                    // } else {
                    //     $('#appoint_register_id').trigger('change');
                    // }

                } else {
                    console.error("No prescription data found for the selected patient.");
                    $('#reviewInput').val('');
                    $('#reviewSelect').val('');
                    $('#prescription_date').val('');
                    $('#department_name').val('');
                    $('#doc_name').val('');
                    $('#remarks').val('');
                    $('#id').val('');

                    medicineArray = [];
                    $('#medicineTableWrapper').empty();
                    tableCreated = false;

                    investigationArray = [];
                    $('#investigationTableWrapper').empty();
                    investigationTableCreated = false;
                }
                    
            },
            error: function(err) {
                console.error("AJAX error:", err);
            }
        });
    }

    function getprescription() {
        var org_id = '<?=$SessionOrgId ?>';

        $.ajax({
            url: 'ajax/In-Patient/inp_GetMenu.php',
            type: 'GET',
            success: function(data) {
                if(data) {
                    $("#showPData").html(data);
                    document.getElementById("schemeForm").reset();
                    var buttons_array =  [0, 1, 2, 3, 4]; 
                    if(org_id == "0"){
                        buttons_array = [0, 1, 2, 3, 4, 5];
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
            error: function(err)  {
                console.log(err);
            }
        });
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
        url: 'ajax/inpvitalsinfo/get_patient_id.php',
        type: 'GET',
        data: { appointment_id: appId },
        success: function (response) {
            console.log("Response:", response); 
            if (response.status === 'success') {
                $('#patient_id').val(response.patient_id).trigger('change');
                $('application_id').prop('readonly', true);
                $('#editAppIdBtn').show();
                $('#patient_id').prop('disabled', false);
                GetPreviousPrescriptionData(); 
            } else {
                $('#patient_id').val('').trigger('change.select2');
                  Swal.fire({
                icon: 'warning',
                title: 'Patient Not Found',
                text: 'No matching patient found for this Application ID.',
                confirmButtonColor: '#3085d6'
              });
            }
        },
        error: function () {
              Swal.fire({
                    icon: 'error',
                    title: 'Fetch Error',
                    text: 'Error while fetching patient data.',
                    confirmButtonColor: '#d33'
    });
        }
    });
}

    function fetchPatientdId() {
        var orgId = $("#organizations").val();

        $.ajax({
            url: "ajax/In-Patient/bedfeteching.php",
            method: "GET",
            dataType: "json",
            data: { org_id: orgId },
            success: function (data) {
                console.log(data);

                const patientIdSelect = $("#patient_id");
                const applicationIdInput = $("#application_id");

                patientIdSelect.empty().append('<option value="">Select Patient ID</option>');
                applicationIdInput.val('');

                data.forEach(function (item) {
                    patientIdSelect.append(
                        `<option value="${item.patient_id}" data-appid="${item.appointment_id}">
                            ${item.patient_id}
                        </option>`
                    );
                });

                // patientIdSelect.off('change').on('change', function () {
                //     const selectedOption = $(this).find("option:selected");
                //     const appId = selectedOption.data("appid") || '';
                //     applicationIdInput.val(appId);
                // });
            },
            error: function (xhr, status, error) {
                console.error("Error fetching patient data: ", error);
            }
        });
    }

    function loadApplicationIds() {
        const patientId = $('#patient_id').val();
        // const appSelect = $('#applicationID');
        // appSelect.html('<option value="">Select Application ID</option>');

        if (patientId !== "") {
            $.ajax({
                url: 'ajax/inpvitalsinfo/get_application_ids.php',
                type: 'GET',
                data: { patient_id: patientId },
                dataType: 'json',
                success: function(data) {
                    $('#application_id').val(data.appointment_id);
                    $('#application_id').prop('readonly', true);
                     GetPreviousPrescriptionData();
                    // fetchpatientprocedures();
                },
                error: function(xhr, status, error) {
                    console.error('Error:', error);
                }
            });
        }
    }

</script>