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

    #medicineTable thead tr,
    #medicineTable thead th,
    #testTable thead tr,
    #testTable thead th,
    #facilityTable thead tr,
    #facilityTable thead th {
        padding-top: 2px !important;
        padding-bottom: 2px !important;
        line-height: 1.1 !important;
        font-size: 13px !important;
        height: 38px !important;
    }

    .input-group {
        flex-wrap: nowrap !important;
        
    }

    .input-group-prepend {
        flex-shrink: 0;
        
    }

    .input-group-text {
        white-space: nowrap;
        
    }
</style>
<!-- Main Content -->
<div class="main-content">
    <section class="section">
        <ul class="breadcrumb breadcrumb-style ">
            <li class="breadcrumb-item">
                <h4 class="page-title m-b-0">Packages</h4>
            </li>
            <li class="breadcrumb-item">
                <a href="dashboard.php">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-home">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                        <polyline points="9 22 9 12 15 12 15 22"></polyline>
                    </svg>
                </a>
            </li>
            <li class="breadcrumb-item">Services</li>
            <li class="breadcrumb-item">Add & Modify Packages</li>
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
                    <div class="form-group col-lg-4 col-sm-12 ">
                        <h4>Packages</h4>
                    </div>
                </div>

                <form method="POST" id="FormId" action="" enctype="multipart/form-data" class="">
                    <div class="card-body">
                        <input type="hidden" name="package_id[]" id="package_id" value="">
                        <input type="hidden" id="formMode" value="add">
                        <div class="row">
                            <?php
                            $SessionUserId = $_SESSION['security_id'];
                            $SessionRoleId = $_SESSION['role_id'];
                            $SessionOrgId = $_SESSION['org_id'];

                            if ($SessionUserId == "1" && $SessionRoleId == "1") {
                            ?>
                                <div class="form-group col-lg-4 col-sm-12">
                                    <label for="organizations" class="Organization">Organization <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="bi bi-buildings-fill"></i>
                                        </span>
                                        <select class="form-control form-select" name="organizations" id="organizations">
                                            <!-- Options will be dynamically populated -->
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
                    </div>
                    <div class="row m-4">
                        <div class="form-group col-lg-4 col-sm-12">
                            <label for="treatmentname"> Treatment Name <span class="text-danger">*</span> </label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <div class="input-group-text">
                                        <i class="fas fa-stethoscope"></i>
                                    </div>
                                </div>
                                <input class="form-control" name="treatmentname" id="treatmentname" required>
                            </div>
                        </div>
                        <div class="col-8"></div>
                    </div>
                    <div class="row m-4" id="remove">
                        <h6 class="mt-2"><strong>Basic Details :</strong></h6>

                        <div class="form-group col-lg-4 col-sm-12">
                            <label for="packagename"> Package Name <span class="text-danger">*</span> </label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <div class="input-group-text">
                                        <i class="fas fa-box"></i>
                                    </div>
                                </div>
                                <input class="form-control" name="packagename" id="packagename" required>
                            </div>
                        </div>
                        <div class="form-group col-lg-4 col-sm-12 ">
                            <label for="department"> Department <span class="text-danger">*</span> </label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <div class="input-group-text">
                                        <i class="fas fa-building"></i>
                                    </div>
                                </div>
                                <select class="form-control form-select " name="department" id="department" required>
                                    <option value="">select department</option>

                                </select>
                            </div>
                        </div>
                        <div class="form-group col-lg-4 col-sm-12 ">
                            <label for="packagetype"> Package Type <span class="text-danger">*</span> </label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <div class="input-group-text">
                                        <i class="fas fa-tags"></i>
                                    </div>
                                </div>
                                <select class="form-control form-select " name="packagetype" id="packagetype" required>
                                    <option value="">select package type</option>

                                </select>
                            </div>
                        </div>


                        <div class="form-group col-lg-8 col-sm-12 w-35">
                            <label for="notes">Description</label>
                            <div class="input-group">
                                <textarea class="form-control w-100" name="notes" id="notes" maxlength="100" style="height: 100px" placeholder="Enter your notes here..." required></textarea>
                            </div>
                        </div>

                        <h6 class="mt-2"><strong>Medicines used :</strong></h6>
                        <div class="row mb-3">
                            <div class="col-md-3">
                                <label for="type" class="form-label"><strong><b> Medicine</b></strong></label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="bi bi-capsule"></i>
                                    </span>
                                    <select id="type" class="form-select">
                                        <option value="">Select Medicine</option>
                                        <!-- Options will be populated via AJAX -->
                                    </select>
                                </div>

                            </div>
                            <div class="col-md-3">
                                <label for="medicineCost" class="form-label"><strong>Medicine Cost (₹)</strong></label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="bi bi-currency-rupee"></i>
                                    </span>
                                    <input type="number" class="form-control" id="medicineCost" placeholder="Enter cost">
                                </div>
                            </div>

                            <div class="col-md-2 d-flex align-items-end">
                                <button type="button" id="addMedicineBtn" class="btn btn-primary">Add</button>
                            </div>
                        </div>



                        <div class="row mb-3">
                            <div class="col-md-6">
                                <table class="table table-bordered" id="medicineTable">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Medicine Name</th>
                                            <th>Cost (₹)</th>
                                            <th style="width: 50px;">Remove</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                            <div class="col-md-4">
                                <label for="medicineTotal" class="form-label"><i class="fas fa-calculator"></i> Total Medicine Cost (₹)</label>
                                <input type="number" class="form-control" id="medicineTotal" readonly>
                            </div>

                            <h6 class="mt-2"><strong>Test Details :</strong></h6>

                            <div class="form-group row">
                                <!-- Medicine Name Dropdown -->
                                <div class="col-md-3">
                                    <label for="test" class="form-label"><strong><b> Test</strong></b></label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="bi bi-droplet"></i>
                                        </span>
                                        <select id="test" class="form-select">
                                            <option value="">Select Test</option>
                                            <!-- Options will be populated via AJAX -->
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <label for="testCost" class="form-label"><strong><b>Test Cost (₹)</strong></b></label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="bi bi-currency-rupee"></i>
                                        </span>
                                        <input type="number" class="form-control" id="testCost" placeholder="Enter cost">
                                    </div>
                                </div>
                                <div class="col-md-2 d-flex align-items-end">
                                    <button type="button" id="addtestBtn" class="btn btn-primary">Add</button>
                                </div>
                            </div>
                        </div>


                        <div class="row mb-3">
                            <div class="col-md-6">
                                <table class="table table-bordered" id="testTable">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Test Name</th>
                                            <th>Cost (₹)</th>
                                            <th style="width: 50px;">Remove</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                            <div class="col-md-4">
                                <label for="testTotal" class="form-label"><i class="fas fa-calculator"></i> Total Test Cost (₹)</label>
                                <input type="number" class="form-control" id="testTotal" readonly>
                            </div>

                            <h6 class="mt-2"><strong>Facility Details :</strong></h6>
                            <div class="col-lg-4 col-sm-9">
                                <label for="wardtype"><strong> Ward Type</strong> <span class="text-danger">*</span> </label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text">
                                            <i class="fas fa-bed"></i>
                                        </div>
                                    </div>
                                    <select class="form-control form-select" name="wardtype" id="wardtype" required></select>
                                </div>
                            </div>
                            <div class="form-group col-lg-4 col-sm-12">
                                <label for="staylength"> Length of stay <span class="text-danger">*</span> </label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text">
                                            <i class="fas fa-calendar-plus"></i>
                                        </div>
                                    </div>
                                    <input class="form-control" name="staylength" id="staylength" required>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-12 mb-3">
                                    <label><strong>Charges </strong></label>
                                    <div class="row mb-3">
                                        <div class="col-md-3">
                                            <label for="facility" class="form-label"><strong><b> Facilities</strong></b></label>
                                            <div class="input-group">
                                                <span class="input-group-text">
                                                    <i class="bi bi-hospital"></i>
                                                </span>
                                                <select id="facility" class="form-select">
                                                    <option value="">Select Facilities</option>
                                                    <!-- Options will be populated via AJAX -->
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-3 mb-3">
                                            <label for="facilityCost" class="form-label"><strong><b>Facility Cost (₹)</strong></b></label>
                                            <div class="input-group">
                                                <span class="input-group-text">
                                                    <i class="bi bi-currency-rupee"></i>
                                                </span>
                                                <input type="number" class="form-control" id="facilityCost" placeholder="Enter cost">
                                            </div>
                                        </div>

                                        <div class="col-md-2 d-flex align-items-end">
                                            <button type="button" id="addfacilityBtn" class="btn btn-primary">Add</button>
                                        </div>
                                    </div>



                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <table class="table table-bordered" id="facilityTable">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th>Facility Name</th>
                                                        <th>Cost (₹)</th>
                                                        <th style="width: 50px;">Remove</th>
                                                    </tr>
                                                </thead>
                                                <tbody></tbody>
                                            </table>
                                        </div>
                                        <div class="col-md-4">
                                            <label for="facilityTotal" class="form-label"><i class="fas fa-calculator"></i> Total Facility Cost (₹)</label>
                                            <input type="number" class="form-control" id="facilityTotal" readonly>
                                        </div>
                                    </div>
                                </div>


                                <h6 class="mt-2"><strong>Financial Details :</strong></h6>
                                <div class="form-group col-lg-3 col-sm-12">
                                    <label for="price"> Price <span class="text-danger">*</span> </label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <div class="input-group-text">
                                                <i class="fas fa-rupee-sign"></i>
                                            </div>
                                        </div>
                                        <input class="form-control" name="price" id="price" required>
                                    </div>
                                </div>

                                <div class="form-group col-lg-3 col-sm-12">
                                    <label for="gst"> GST <span class="text-danger">*</span> </label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <div class="input-group-text">
                                                <i class="fas fa-percent"></i>
                                            </div>
                                        </div>
                                        <input class="form-control" name="gst" id="gst" required>
                                    </div>
                                </div>

                                <div class="form-group col-lg-3 col-sm-12">
                                    <label for="finalPrice"> Final Price <span class="text-danger">*</span> </label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <div class="input-group-text">
                                                <i class="bi bi-currency-rupee"></i>
                                            </div>
                                        </div>
                                        <input class="form-control" name="finalPrice" id="finalPrice" readonly>
                                    </div>
                                    <div class="card-footer text-end">
                                        <button type="reset" class="btn btn-secondary">Clear</button>
                                        <button type="button" class="btn btn-primary" name="saveData" id="saveData" value="" onclick="arrayinsert()">Submit</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>




        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4>Package List</h4>
                    </div>
                    <div class="card-body" id="showMenusData">
                        <div class="col-12 col-md-12 table-responsive">

                            <div class="card-body">
                                <table id="schemeTable" class="table table-bordered table-responsive nowrap w-100">
                                    <thead>
                                        <tr>
                                            <th>S.No</th>
                                            <th>package id</th>
                                            <th>Organization_id</th>
                                            <th>Department</th>
                                            <th>Package Name</th>
                                            <th>Package Type</th>
                                            <th>Description</th>
                                            <th>Medicines</th>
                                            <th>Tests</th>
                                            <th>Treatment</th>
                                            <th>Final Price</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody id="schemeTableBody">
                                        <!-- PHP loop to load schemes -->
                                    </tbody>
                                </table>
                            </div>


                        </div>
                    </div>
                </div>

            </div>

            <form action="" method="POST" id="deleteFormId">
                <input type="hidden" name="deleteID" id="deleteID" value="" />
            </form>

    </section>
</div>


<form action="" method="POST" id="deleteFormId">
    <input type="hidden" name="deleteID" id="deleteID" value="" />
</form>


<?php require_once("ajax/footer.php") ?>


<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    $(document).ready(function() {
        // Initialize Select2 for better dropdowns
        $('.form-select').select2();
        getorganization('');
        const orgId = $('#organizations').val();
        loadDepartments(orgId);
        loadwardTypes(orgId);
        loadFacilities(orgId);
        loadPackageTypes(orgId);

        $('#organizations').on('change', function() {
            const newOrgId = $(this).val();
            loadDepartments(newOrgId);
            loadwardTypes(newOrgId);
            loadFacilities(newOrgId);
            loadPackageTypes(newOrgId);
        });
    });
    
    function fetchMedicines() {
        $.ajax({
            url: 'ajax/packages/get_medicines.php',
            type: 'GET',
            dataType: 'json',
            success: function(data) {
                let options = '<option value="">Select Medicine</option>';
                data.forEach(medicine => {
                    options += `<option value="${medicine.medicine_id}" data-cost="${medicine.price}">${medicine.medicine_name}</option>`;
                });
                $('#type').html(options);
            },
            error: function(xhr, status, error) {
                console.error("Error fetching medicines:", error);
            }
        });
    }

    
    function fetchTests() {
        $.ajax({
            url: 'ajax/packages/get_tests.php',
            type: 'GET',
            dataType: 'json',
            success: function(data) {
                let options = '<option value="">Select Test</option>';
                data.forEach(test => {
                    options += `<option value="${test.test_id}" data-cost="${test.test_price}">${test.test_name}</option>`;
                });
                $('#test').html(options);
            },
            error: function(xhr, status, error) {
                console.error("Error fetching tests:", error);
            }
        });
    }

   


    function getorganization(id, value = null) {
        $.ajax({
            url: 'ajax/medicines/getorganization.php',
            type: 'get',
            dataType: 'json',
            success: function(data) {
                console.log(data);
                var optionData = '<option value=""> Select Organization </option>';
                $.each(data, function(key, val) {
                    optionData += '<option value="' + val.org_id + '"> ' + val.organization_name + ' </option>';
                });
                $("#organizations" + id).html(optionData);
                if (value) {
                    $("#organizations" + id).val(value);
                }
            },
            error: function(err) {
                console.log(err);
            }
        });
    }

   
    fetchMedicines();
    fetchTests();



    $('#type').on('change', function() {
        const selected = $('#type option:selected');
        const cost = selected.data('cost') || 0;
        $('#medicineCost').val(cost);
    });

    
    $('#addMedicineBtn').click(function() {
        const selectedOption = $('#type option:selected');
        const medicineId = selectedOption.val();
        const medicineName = selectedOption.text();
        const enteredCost = parseFloat($('#medicineCost').val());

        if (!medicineId) {
            Swal.fire({
                icon: 'warning',
                title: 'No Medicine Selected',
                text: 'Please select a medicine.',
                confirmButtonColor: '#3085d6'
            });
            return;
        }

        if (isNaN(enteredCost) || enteredCost <= 0) {
            Swal.fire({
                icon: 'error',
                title: 'Invalid Cost',
                text: 'Please enter a valid medicine cost.',
                confirmButtonColor: '#d33'
            });
            return;
        }

        if ($(`#medicineTable tbody tr[data-id="${medicineId}"]`).length > 0) {
            Swal.fire({
                icon: 'info',
                title: 'Already Added',
                text: 'This medicine is already added.',
                confirmButtonColor: '#3085d6'
            });
            return;
        }


        const row = `
        <tr data-id="${medicineId}" data-cost="${enteredCost}">
            <td>${medicineName}</td>
            <td>${enteredCost.toFixed(2)}</td>
            <td class="text-center">
                <button type="button" class="btn btn-sm btn-danger remove-row">
                    <i class="fas fa-trash-alt"></i>
                </button>
            </td>
        </tr>
    `;

        $('#medicineTable tbody').append(row);
        updateMedicineTotal();
         $('#type').val(null).trigger('change');
        $('#medicineCost').val('');
    });

   
    $('#facility').on('change', function() {
        const selectedOption = $(this).find('option:selected');
        const cost = parseFloat(selectedOption.data('cost')) || 0;
        $('#facilityCost').val(cost.toFixed(2));
    });

    
    $('#addfacilityBtn').on('click', function() {
        const selectedOption = $('#facility option:selected');
        const facilityId = selectedOption.val();
        const facilityName = selectedOption.text();
        const costInput = $('#facilityCost').val().trim();
        const enteredCost = parseFloat(costInput);

        if (!facilityId) {
            Swal.fire({
                icon: 'warning',
                title: 'No Facility Selected',
                text: 'Please select a facility.',
                confirmButtonColor: '#3085d6'
            });
            return;
        }

        if (!costInput || isNaN(enteredCost) || enteredCost <= 0) {
            Swal.fire({
                icon: 'error',
                title: 'Invalid Cost',
                text: 'Please enter a valid facility cost.',
                confirmButtonColor: '#d33'
            });
            return;
        }

        
        if ($(`#facilityTable tbody tr[data-id="${facilityId}"]`).length > 0) {
            Swal.fire({
                icon: 'info',
                title: 'Duplicate Entry',
                text: 'This facility is already added.',
                confirmButtonColor: '#3085d6'
            });
            return;
        }

        
        const rowHtml = `
        <tr data-id="${facilityId}" data-cost="${enteredCost}">
            <td>${facilityName}</td>
            <td>₹${enteredCost.toFixed(2)}</td>
            <td class="text-center">
                <button type="button" class="btn btn-sm btn-danger remove-row">
                    <i class="fas fa-trash-alt"></i>
                </button>
            </td>
        </tr>
    `;
        $('#facilityTable tbody').append(rowHtml);

        
        updateFacilityTotal();

        
        $('#facility').val(null).trigger('change');

        $('#facilityCost').val('');
    });

    
    function updateFacilityTotal() {
        let total = 0;
        $('#facilityTable tbody tr').each(function() {
            console.log($(this).data('cost'));
            total += parseFloat($(this).data('cost')) || 0;
        });
        $('#facilityTotal').val(`${total.toFixed(2)}`);
        updateAllTotals();
    }

    
    $(document).on('click', '#facilityTable .remove-row', function() {
        $(this).closest('tr').remove();
        updateFacilityTotal();
        updateAllTotals();
    });


    
    $('#test').on('change', function() {
        const selected = $('#test option:selected');
        const cost = selected.data('cost') || 0;
        $('#testCost').val(cost);
    });

   
    $('#addtestBtn').click(function() {
        const selectedOption = $('#test option:selected');
        const testId = selectedOption.val();
        const testName = selectedOption.text();
        const enteredCost = parseFloat($('#testCost').val());

        if (!testId) {
            Swal.fire({
                icon: 'warning',
                title: 'No Test Selected',
                text: 'Please select a test.',
                confirmButtonColor: '#3085d6'
            });
            return;
        }

        if (isNaN(enteredCost) || enteredCost <= 0) {
            Swal.fire({
                icon: 'error',
                title: 'Invalid Cost',
                text: 'Please enter a valid test cost.',
                confirmButtonColor: '#d33'
            });
            return;
        }

        if ($(`#testTable tbody tr[data-id="${testId}"]`).length > 0) {
            Swal.fire({
                icon: 'info',
                title: 'Duplicate Test',
                text: 'This test is already added.',
                confirmButtonColor: '#3085d6'
            });
            return;
        }


        const row = `
        <tr data-id="${testId}" data-cost="${enteredCost}">
        <td>${testName}</td>
        <td>${enteredCost.toFixed(2)}</td>
        <td class="text-center">
            <button type="button" class="btn btn-sm btn-danger remove-row">
            <i class="fas fa-trash-alt"></i>
            </button>
        </td>
        </tr>
    `;

        $('#testTable tbody').append(row);
        updateTestTotal();
         $('#test').val(null).trigger('change');
        $('#testCost').val('');
    });

    
    $(document).on('click', '.remove-row', function() {
        $(this).closest('tr').remove();
        updateMedicineTotal();
        updateTestTotal();
    });

 
    function updateMedicineTotal() {
        let total = 0;
        $('#medicineTable tbody tr').each(function() {
            total += parseFloat($(this).find('td:eq(1)').text()) || 0;
        });
        $('#medicineTotal').val(total.toFixed(2));
        updateAllTotals();
    }

 
    function updateTestTotal() {
        let total = 0;
        $('#testTable tbody tr').each(function() {
            total += parseFloat($(this).find('td:eq(1)').text()) || 0;
        });
        $('#testTotal').val(total.toFixed(2));
        updateAllTotals();
    }



    function updateAllTotals() {
        let medicineTotal = 0;
        $('#medicineTable tbody tr').each(function() {
            medicineTotal += parseFloat($(this).find('td:eq(1)').text()) || 0;
        });

        let testTotal = 0;
        $('#testTable tbody tr').each(function() {
            testTotal += parseFloat($(this).find('td:eq(1)').text()) || 0;
        });

        let facilityTotal = 0;
        $('#facilityTable tbody tr').each(function() {
            facilityTotal += parseFloat($(this).data('cost')) || 0; // <-- Use data attribute here
        });

        const grandTotal = medicineTotal + testTotal + facilityTotal;

        $('#price').val(grandTotal.toFixed(2));
        calculateFinalPrice();
    }


    function calculateFinalPrice() {
        const price = parseFloat($('#price').val()) || 0;
        const gst = parseFloat($('#gst').val()) || 0;
        const gstAmount = price * (gst / 100);
        const finalPrice = price + gstAmount;
        $('#finalPrice').val(finalPrice.toFixed(2));
    }


    $('#gst').on('input', function() {
        let gst = parseFloat($(this).val()) || 0;
        if (gst < 0) {
            $(this).val(0);
        } else if (gst > 100) {
            $(this).val(100);
        }
        calculateFinalPrice();
    });

    $('#price').on('input', function() {
        calculateFinalPrice();
    });

    // Function to populate the form for editing
    // function populateForm(data) {
    // $('#organizations').val(data.orgId);
    // $('#package_id').val(data.package_id);
    // $('#packagename').val(data.package_name);
    // $('#depertment').val(data.department).trigger('change');
    // $('#packagetype').val(data.package_type);
    // $('#packagecategory').val(data.package_category);
    // $('#notes').val(data.description);
    // $('#surgeryname').val(data.surgery);
    // $('#staylength').val(data.stay_length);
    // $('#price').val(data.price);
    // $('#discount').val(data.discount);
    // $('#finalPrice').val(data.final_price);
    // $('#advanceAmount').val(data.advance);
    // $('#roomtype').val(data.room_type).trigger('change');
    // $('#nurseCharges').val(data.nurse_charges).trigger('change');
    // $('#otCharges').val(data.ot_charges).trigger('change');
    // $('#icuCharges').val(data.icu_charges).trigger('change');
    // $('#medicalConsumption').val(data.medical_consumption).trigger('change');

    // // Handle consultation checkboxes
    // const consultations = data.consultation ? data.consultation.split(',') : [];
    // $('#preSurgery').prop('checked', consultations.includes('preSurgery'));
    // $('#postSurgery').prop('checked', consultations.includes('postSurgery'));
    // $('#dailyRounds').prop('checked', consultations.includes('dailyRounds'));

    // // Populate medicines
    // $('#medicineTable tbody').empty();
    // if (data.medicines) {
    //     const medicines = JSON.parse(data.medicines);
    //     medicines.forEach(medicine => {
    //         const row = `
    //             <tr data-id="${medicine.id}">
    //                 <td>${medicine.name}</td>
    //                 <td>${medicine.cost}</td>
    //                 <td class="text-center">
    //                     <button type="button" class="btn btn-sm btn-danger remove-row">
    //                         <i class="fas fa-trash-alt"></i>
    //                     </button>
    //                 </td>
    //             </tr>
    //         `;
    //         $('#medicineTable tbody').append(row);
    //     });
    //     $('#medicineTotal').val(data.total_medicine_cost || '0');
    // }

    // // Populate tests
    // $('#testTable tbody').empty();
    // if (data.tests) {
    //     const tests = JSON.parse(data.tests);
    //     tests.forEach(test => {
    //         const row = `
    //             <tr data-id="${test.test_id}">
    //                 <td>${test.test_name}</td>
    //                 <td>${test.test_price}</td>
    //                 <td class="text-center">
    //                     <button type="button" class="btn btn-sm btn-danger remove-row">
    //                         <i class="fas fa-trash-alt"></i>
    //                     </button>
    //                 </td>
    //             </tr>
    //         `;
    //         $('#testTable tbody').append(row);
    //     });
    //     $('#testTotal').val(data.total_tests_cost || '0');
    // }
    // }

    
    function resetForm() {
        $('#FormId')[0].reset();
        $('.form-select').val('').trigger('change');
        $('#medicineTable tbody').empty();
        $('#testTable tbody').empty();
        $('#facilityTable tbody').empty();
        $('#medicineTotal').val('');
        $('#testTotal').val('');
        $('#formMode').val('add');
        $('#saveData').text('Submit');
        $('.charge-toggle').prop('checked', false);

       
        $('.cost-input').val('');

    }



    // save function
    $('#saveData').click(function() {
        event.preventDefault();
        if (!$('#treatmentname').val() || !$('#packagename').val() || !$('#department').val() || !$('#packagetype').val() || !$('#wardtype').val() || !$('#staylength').val()) {
            Swal.fire({
                icon: 'warning',
                title: 'Validation Error',
                text: 'Please fill all required fields',
                showConfirmButton: true
            });
            return;
        }


        const formData = {
            organizations: $('#organizations').val(),
            package_id: $('#package_id').val(),
            packagename: $('#packagename').val(),
            department: $('#department').val(),
            packagetype: $('#packagetype').val(),
            notes: $('#notes').val(),
            treatmentname: $('#treatmentname').val(),
            staylength: $('#staylength').val(),
            price: $('#price').val(),
            gst: $('#gst').val(),
            finalPrice: $('#finalPrice').val(),
            wardtype: $('#wardtype').val(),
            facilities: [],
            medicines: [],
            tests: [],
            testtotal: $('#testTotal').val(),
            medicinetotal: $('#medicineTotal').val(),
            facilitytotal: $('#facilityTotal').val(),
        };

        $('#medicineTable tbody tr').each(function() {
            formData.medicines.push({
                id: $(this).data('id'),
                name: $(this).find('td:eq(0)').text(),
                cost: $(this).find('td:eq(1)').text()
            });
        });

        $('#testTable tbody tr').each(function() {
            formData.tests.push({
                test_id: $(this).data('id'),
                test_name: $(this).find('td:eq(0)').text(),
                test_price: $(this).find('td:eq(1)').text()
            });
        });
        $('#facilityTable tbody tr').each(function() {
            formData.facilities.push({
                id: $(this).data('id'),
                name: $(this).find('td:eq(0)').text(),
                cost: $(this).find('td:eq(1)').text().replace(/[₹,]/g, '') // Remove ₹ and commas if present, so cost is pure number string
            });
        });
        formData.medicines_json = JSON.stringify(formData.medicines);
        formData.tests_json = JSON.stringify(formData.tests);
        formData.facilities_json = JSON.stringify(formData.facilities);
        const mode = $('#formMode').val();
        const url = (mode === 'edit') ? 'ajax/packages/save_package.php' : 'ajax/packages/save_package.php';

        $.ajax({
            url: url,
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function(response) {
                console.log(response);
                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: mode === 'edit' ? 'Package updated successfully' : 'Package saved successfully',
                        showConfirmButton: true,
                    });
                    resetForm();
                    fetchPackageList();
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: response.message,
                        showConfirmButton: true,
                    });
                }
            },
            error: function(xhr, status, error) {
                console.log(error);
                Swal.fire({
                    icon: 'error',
                    title: 'AJAX Error',
                    text: error,
                    showConfirmButton: true,
                });
            }
        });

    });

    fetchPackageList();



    //edit function
    // $(document).on('click', '.edit-package', function() {
    //     const packageId = $(this).data('id');
    //     $.ajax({
    //         url: 'ajax/packages/get_package_by_id.php',
    //         type: 'POST',
    //         data: { package_id: packageId },
    //         dataType: 'json',
    //         success: function(data) {
    //             if (data.success && data.package) {
    //                 populateForm(data.package);
    //                 $('#formMode').val('edit');
    //                 $('#saveData').text('Update');
    //                 // Scroll to the form
    //                 $('html, body').animate({
    //                     scrollTop: $("#FormId").offset().top
    //                 }, 500);
    //             } else {
    //                 alert('Error fetching package: ' + (data.message || 'Unknown error'));
    //             }
    //         },
    //         error: function(xhr, status, error) {
    //             alert('Error fetching package: ' + error);
    //         }
    //     });
    // });
    $(document).on('click', '.edit-package', function() {
        const data = $(this).data();
        $('html, body').animate({
            scrollTop: $("#FormId").offset().top
        }, 100);

        // console.log(data.package.org_id);
        console.log(data.package.total_facility_cost);
        $('#organizations').val(data.package.org_id).trigger('change.select2');
        $('#package_id').val(data.package.package_id);
        $('#packagename').val(data.package.package_name);
        loadDepartments(data.package.org_id);
        loadPackageTypes(data.package.org_id);
        loadwardTypes(data.package.org_id);
        loadFacilities(data.package.org_id);

        setTimeout(() => {
            $('#department').val(data.package.department).trigger('change.select2');
            $('#packagetype').val(data.package.package_type).trigger('change.select2');
            $('#wardtype').val(data.package.ward_type).trigger('change.select2');
        }, 1000);
        $('#notes').val(data.package.description);
        $('#treatmentname').val(data.package.treatment);
        $('#facilityTotal').val(data.package.total_facility_cost);
        $('#staylength').val(data.package.stay_length);
        $('#price').val(data.package.price);
        $('#gst').val(data.package.gst);
        $('#finalPrice').val(data.package.final_price);



        // Populate medicines
        $('#medicineTable tbody').empty();
        if (data.package.medicines) {
            const medicines = JSON.parse(data.package.medicines);
            medicines.forEach(medicine => {
                const row = `
                    <tr data-id="${medicine.id}">
                        <td>${medicine.name}</td>
                        <td>${medicine.cost}</td>
                        <td class="text-center">
                            <button type="button" class="btn btn-sm btn-danger remove-row">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </td>
                    </tr>
                `;
                $('#medicineTable tbody').append(row);
            });
            $('#medicineTotal').val(data.package.total_medicine_cost || '0');
        }

        // Populate tests
        $('#testTable tbody').empty();
        if (data.package.tests) {
            const tests = JSON.parse(data.package.tests);
            tests.forEach(test => {
                const row = `
                    <tr data-id="${test.test_id}">
                        <td>${test.test_name}</td>
                        <td>${test.test_price}</td>
                        <td class="text-center">
                            <button type="button" class="btn btn-sm btn-danger remove-row">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </td>
                    </tr>
                `;
                $('#testTable tbody').append(row);
            });
            $('#testTotal').val(data.package.total_tests_cost || '0');
        }

        $('#facilityTable tbody').empty();
        if (data.package.facilities) {
            const facilities = JSON.parse(data.package.facilities);
            facilities.forEach(facility => {
                const row = `
            <tr data-id="${facility.id}">
                <td>${facility.name}</td>
                <td>${facility.cost}</td>
                <td class="text-center">
                    <button type="button" class="btn btn-sm btn-danger remove-row">
                        <i class="fas fa-trash-alt"></i>
                    </button>
                </td>
            </tr>
        `;
                $('#facilityTable tbody').append(row);
            });
            $('#facilityTotal').val(data.package.total_facility_cost || '0');
        }




    });


    //delect function
    $(document).on('click', '.delete-package', function() {
        const packageId = $(this).data('id');

        Swal.fire({
            title: 'Are you sure?',
            text: "Do you really want to delete this package?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: 'ajax/packages/delete_package.php',
                    type: 'POST',
                    data: {
                        package_id: packageId
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Deleted!',
                                text: 'Package deleted successfully.',
                            });
                            fetchPackageList();
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: response.message,
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Error deleting package: ' + error,
                        });
                    }
                });
            }
        });
    });

    //table disply
    function fetchPackageList() {
        $.ajax({
            url: 'ajax/packages/get_packages.php',
            type: 'GET',
            success: function(response) {
                // Destroy old instance if exists
                if ($.fn.DataTable.isDataTable('#schemeTable')) {
                    $('#schemeTable').DataTable().destroy();
                }

                // Inject new HTML rows
                $('#schemeTableBody').html(response);

                // Reinitialize DataTable
                $('#schemeTable').DataTable({
                    scrollX: true,
                    dom: '<"top"lB>rt<"bottom"ip><"clear">',
                    buttons: [{
                            extend: 'copy',
                            exportOptions: {
                                columns: ':visible'
                            }
                        },
                        {
                            extend: 'excel',
                            exportOptions: {
                                columns: ':visible'
                            }
                        },
                        {
                            extend: 'csv',
                            exportOptions: {
                                columns: ':visible'
                            }
                        },
                        {
                            extend: 'pdf',
                            exportOptions: {
                                columns: ':visible'
                            }
                        },
                        {
                            extend: 'print',
                            exportOptions: {
                                columns: ':visible'
                            }
                        }
                    ],
                    language: {
                        paginate: {
                            previous: 'Previous',
                            next: 'Next'
                        }
                    }
                });
            },
            error: function(xhr) {
                console.error("Failed to load packages");
                $('#schemeTableBody').html('<tr><td colspan="14" class="text-center">Failed to load data</td></tr>');
            }
        });
    }

    function loadDepartments(orgId) {
        // alert('Departs');
        const $deptSelect = $('#department');

        if (!orgId) {
            $deptSelect.html('<option value="">Select Department</option>');
            return;
        }

        $.ajax({
            url: 'ajax/packages/getdept.php',
            type: 'POST',
            data: {
                org_id: orgId
            },
            dataType: 'html',
            success: function(response) {
                // console.log(response);
                $deptSelect.html(response);
            },
            error: function(error) {
                console.log(error);
                $deptSelect.html('<option value="">Select Department</option>');
            }
        });
    }

    function loadwardTypes(orgId) {
        // alert('Ward Types');
        const $wardTypeSelect = $('#wardtype');

        if (!orgId) {
            $wardTypeSelect.html('<option value="">Select ward Type</option>');
            return;
        }

        $.ajax({
            url: 'ajax/packages/get_ward_type.php',
            type: 'POST',
            data: {
                org_id: orgId
            },
            dataType: 'html',
            success: function(response) {
                //   console.log(response);
                $wardTypeSelect.html(response);
            },
            error: function(error) {
                console.log(error);
                $wardTypeSelect.html('<option value="">Select ward Type</option>');
            }
        });
    }

    function loadPackageTypes(orgId) {
        // alert("package");
        const $pkgTypeSelect = $('#packagetype'); // ID of the package type <select>

        if (!orgId) {
            $pkgTypeSelect.html('<option value="">Select Package Type</option>');
            return;
        }

        $.ajax({
            url: 'ajax/packages/get_package_type.php', // adjust path if needed
            type: 'POST',
            data: {
                org_id: orgId
            },
            dataType: 'html',
            success: function(response) {
                //   console.log(response); // for debugging
                $pkgTypeSelect.html(response);
            },
            error: function(error) {
                console.log(error);
                $pkgTypeSelect.html('<option value="">Select Package Type</option>');
            }
        });
    }


    function loadFacilities(orgId) {
        // alert('facility Types');

        if (orgId) {
            $.ajax({
                url: 'ajax/packages/get_facilities.php',
                type: 'POST',
                data: {
                    org_id: orgId
                },
                dataType: 'json',
                success: function(data) {
                    let options = '<option value="">Select Facility</option>';
                    data.forEach(item => {
                        options += `<option value="${item.id}" data-cost="${item.cost}">${item.name}</option>`;
                    });
                    $('#facility').html(options);
                    $('#facilityCost').val('');
                },
                error: function() {
                    $('#facility').html('<option value="">Select Facility</option>');
                    $('#facilityCost').val('');
                }
            });
        } else {
            $('#facility').html('<option value="">Select Facility</option>');
            $('#facilityCost').val('');
        }
    }
</script>