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
.btn-group, .btn-group-vertical {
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
                <h4 class="page-title m-b-0">Medicine/Entry</h4>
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
            <li class="breadcrumb-item">Medicine</li>
            <li class="breadcrumb-item">Add & Modify Appointment</li>
        </ul>

        <div class="col-12">
            <div class="tab-content" id="pills-tabContent">
                <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab" tabindex="0">
                    <div class="card">
                        <div class="card-header"></div>

                        <form method="POST" id="Myform" action="" enctype="multipart/form-data">
                            <input type="hidden" name="prescription_id" id="prescription_id" value="">
                            <input type="hidden" class="form-control" id="total_cost" name="total_cost" readonly>
                            <input type="hidden" name="patient_id" id="patient_id" value="">
                            <input type="hidden" name="appoint_id" id="appoint_id" value="">
                            <input type="hidden" name="bill_id" id="bill_id" value="">
                            <input type="hidden" name="validto" id="validto">
                            <input type="hidden" name="appstatus" id="appstatus">
                            <input type="hidden" name="id" id="id" value="">

                            <div class="card-body">
                                <div class="row">
                                    <?php if ($SessionUserId == "1" && $SessionRoleId == "1") { ?>
                                        <div class="form-group col-lg-3 col-sm-12">
                                            <label for="Organization">Organization <span class="text-danger">*</span></label>
                                            <select class="form-control form-select" name="organizations" id="organizations" onchange="fetchPatientdId(); getMedichines(); getUnit();">
                                                <option value="">Select Organization</option>
                                                <?php
                                                $GetOrganization = mysqli_query($conn, "SELECT org_id, organization_name FROM organization WHERE status='1' ORDER BY org_id ASC") or die(mysqli_error($conn));
                                                while ($ResOrganization = mysqli_fetch_object($GetOrganization)) {
                                                ?>
                                                    <option value="<?= $ResOrganization->org_id ?>"><?= $ResOrganization->organization_name ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    <?php } else { ?>
                                        <input type="hidden" name="organizations" id="organizations" value="<?= $SessionOrgId ?>" />
                                    <?php
                                     } 
                                    ?>
                                     <div class="form-group col-lg-3 col-sm-12">
                                        <label for="appoint_unicode">Patient ID <span class="text-danger">*</span></label>
                                        <select class="form-control form-select" name="appoint_unicode" id="appoint_unicode" style="width: 100%;" onchange="loadApplicationIds()">
                                            <option value="">Select Patient ID</option>
                                            <?php
                                            $GetPatientId = mysqli_query($conn, "
                                                    SELECT DISTINCT patient_id 
                                                    FROM inp_patient_registration 
                                                    WHERE status1 = '1' 
                                                    ORDER BY patient_registration_id DESC
                                                ") or die(mysqli_error($conn));
                                            while ($ResPatientId = mysqli_fetch_object($GetPatientId)) {

                                            ?>
                                                <option value="<?= $ResPatientId->patient_id ?>"><?= $ResPatientId->patient_id ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>

                                    <div class="form-group col-lg-4 col-sm-12">
                                        <label for=""> Application Number <span class="text-danger">*</span> </label>
                                        <div class="input-group">
                                            <input type="text" class="form-control" name="appointID" id="appointID" placeholder="Enter Application ID">
                                            <button type="button" class="btn btn-outline-secondary" onclick="enableAppIdEdit()" id="editAppIdBtn" ><i class="fa fa-edit"></i>
                                            </button>
                                            <button type="button" class="btn btn-primary" onclick="checkApplicationId()"><i class="bi bi-check2-circle"></i></button>
                                        </div>   
                                    </div>

                                    <div class="form-group col-lg-3 col-sm-12">
                                        <label for="reviewCalculatedDate">Prescription Date <span class="text-danger med">*</span></label>
                                        <input type="date" class="form-control" id="reviewCalculatedDate" name="reviewCalculatedDate">
                                    </div>
                                    
                                </div>

                                <div class="row mt-3">

                                    <div class="form-group col-lg-3 col-sm-12">
                                        <label for="medicineName">Medicine Name <span class="text-danger med">*</span></label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="bi bi-capsule"></i></span>
                                            </div>
                                            <input list="drugNameDatalist" class="form-control drugname" id="drugName" name="drugName" oninput="this.value = this.value.toUpperCase();" onchange="getmedicinetypeandunit(this);">
                                            <datalist id="drugNameDatalist">
                                                <option value="">
                                            </datalist>
                                        </div>
                                    </div>

                                    <div class="form-group col-lg-3 col-sm-12">
                                        <label for=""> Medicine Price  <span class="text-danger">*</span> </label>
                                        <input type="text"  class="form-control" name="price" id="price">
                                    </div>

                                    <div class="form-group col-lg-3 col-sm-12">
                                        <label for="unit">Unit <span class="text-danger med">*</span></label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">
                                                    <img src="assets/img/unit.jpeg" alt="unit Icon" width="17" height="17">
                                                </span>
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
                                                    <img src="assets/img/unit.jpeg" alt="route Icon" width="17" height="17">
                                                </span>
                                            </div>
                                              <select class="form-control route" id="route" name="route">
                                                <option value="">--- Select ---</option>
                                                <option value="Oral">Oral</option>
                                                <option value="Intravenous">Intravenous</option>
                                                <option value="Topical">Topical</option>
                                                <option value="Inhalation">Inhalation</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="row mt-3">
                                    <div class="form-group col-lg-3 col-sm-12">
                                        <label for="dosage">Dosage <span class="text-danger med">*</span></label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text">
                                                    <img src="assets/img/dosage.jpeg" alt="dosage Icon" width="17" height="17" class="fw-bold">
                                                </div>
                                            </div>
                                            <select class="form-control form-select dosage" name="dosage" id="dosage" onchange="handleDosageChange(this.value)">
                                                <option value="">Select Dosage</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="form-group col-lg-3 col-sm-12">
                                        <label for="when">In-take-period <span class="text-danger med">*</span></label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">
                                                    <img src="assets/img/dosage.jpeg" alt="dosage Icon" width="17" height="17">
                                                </span>
                                            </div>
                                            <select class="form-control form-select" name="when" id="when">
                                                <option value="">Select In-take-period</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="form-group col-lg-3 col-sm-12">
                                        <label for="time">Time <span class="text-danger med">*</span></label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">
                                                    <i class="fas fa-clock"></i>
                                                </span>
                                            </div>
                                            <select class="form-control form-select" name="time" id="time">
                                                <option value="">Select Time</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="form-group col-lg-3 col-sm-12">
                                        <label for="duration_value">Duration <span class="text-danger med">*</span></label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">
                                                    <i class="material-icons">date_range</i>
                                                </span>
                                            </div>
                                            <input type="number" class="form-control" name="duration_value" id="duration_value">
                                            <select class="form-control" name="duration" id="duration">
                                                <option value="Days">Days</option>
                                                <option value="Weeks">Weeks</option>
                                                <option value="Months">Months</option>
                                                <option value="Till Further Advice">Till Further Advice</option>
                                            </select>
                                        </div>
                                    </div> 
                                </div>

                                <div class="row mt-3">

                                    <div class="form-group col-lg-3 col-sm-12">
                                        <label for="medicinestatus">Medicine Status <span class="text-danger med">*</span></label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">
                                                    <img src="assets/img/unit.jpeg" alt="medicinestatus Icon" width="17" height="17">
                                                </span>
                                            </div>
                                            <select class="form-control medicinestatus" id="medicinestatus" name="medicinestatus">
                                                <option value="">--- Select Status ---</option>
                                                <option value="CONTINUE">Continue</option>
                                                <option value="STAT">Stat</option>
                                                <option value="STOP">Stop</option>
                                            </select>
                                        </div>
                                    </div>
                                    
                                    <div class="form-group col-lg-6 col-sm-12">
                                        <label for="testnotes">Remarks</label>
                                        <textarea class="form-control" name="testnotes" id="testnotes"></textarea>
                                    </div>

                                    <div class="form-group col-lg-1 col-sm-12 d-flex align-items-end">
                                        <a href="javascript:void(0)" class="adding-medicine btn btn-primary w-100">
                                            <i class="fas fa-plus"></i>
                                        </a>
                                    </div>
                                </div>

                                <div class="card-body" id="medicineTableWrapper"></div>

                                <div class="card-footer text-center">
                                    <button class="btn btn-primary" name="saveData" id="saveData" value="">Submit</button>
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <h4>Prescription List</h4>
                        </div>
                        <div class="card-body" id="showPData">
                            <div class="col-12 col-md-12 table-responsive">
                                
                            </div>
                        </div>
                    </div>

                    <form action="" method="POST" id="deleteFormId">
                        <input type="hidden" name="deleteID" id="deleteID" value="" />
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/gh/bbbootstrap/libraries@main/choices.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>   

<?php require_once("ajax/footer.php") ?>

<script>
    $(document).ready(function() {
        $('#appoint_unicode').select2();
        loadApplicationIds();
        getDosages();
        getInTakePeriod('');
        getMedichines('');
        getUnit('');
        getpriscription();
        fetchPatientdId();
    });

    function getmedicinetypeandunit(input) {
        let inputVal = input.value;
        let selectedOption = $('#drugNameDatalist option[value="' + inputVal + '"]');
        let medicineId = selectedOption.data('id');

        if (!medicineId) {
            document.getElementById('price').value = '';
            calculateMedicineCost();
            return;
        }

        fetch('ajax/get_medicine_price.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'medicine_id=' + encodeURIComponent(medicineId)
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.getElementById('price').value = data.price;
            } else {
                document.getElementById('price').value = '';
            }
            calculateMedicineCost(); 
        })
        .catch(error => {
            console.error('Fetch error:', error);
            calculateMedicineCost();
        });
    }

    let calcTimeout;

    function calculateMedicineCost() {
        clearTimeout(calcTimeout);

        calcTimeout = setTimeout(() => {
            let price = parseFloat(document.getElementById('price').value) || 0;
            let dosageSelect = document.getElementById('dosage');
            let dosage = dosageSelect.options[dosageSelect.selectedIndex].text.trim();

            let durationValue = parseInt(document.getElementById('duration_value').value) || 0;
            let durationUnit = document.getElementById('duration').value;

            if (!dosage || !durationValue || price === 0) {
                document.getElementById('total_cost').value = '';
                return;
            }

            let doseParts = dosage.split('-').map(part => part.trim());
            let dailyDose = doseParts.filter(part => part === '1').length;

            if (dailyDose === 0) {
                document.getElementById('total_cost').value = '';
                return;
            }

            let days = durationValue;
            if (durationUnit === 'Weeks') days *= 7;
            else if (durationUnit === 'Months') days *= 30;
            else if (durationUnit === 'Till Further Advice') {
                document.getElementById('total_cost').value = '';
                return;
            }

            let totalTablets = dailyDose * days;
            let totalCost = totalTablets * price;

            document.getElementById('total_cost').value = totalCost.toFixed(2);
        }, 200);
    }

    document.getElementById('dosage').addEventListener('change', calculateMedicineCost);
    document.getElementById('duration_value').addEventListener('input', calculateMedicineCost);
    document.getElementById('duration').addEventListener('change', calculateMedicineCost);

    function handleDosageChange(selectedDose, callback) {
        if (selectedDose !== "") {
            getTimeForDose(selectedDose, '', callback);
        } else {
            $("#time").html('<option value="">Select Time</option>');
            if (typeof callback === 'function') {
                callback();
            }
        }
    };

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
                    optionData += '<option value="' + displayName + '" data-id="' + val.medicine_id + '">' + displayName + '</option>';
                });
                $("#drugNameDatalist").html(optionData);
                if (value) {
                    $("#drugName").val(value);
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
                $("#dosage").html(optionData);
                if (value) {
                    $("#dosage").val(value);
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
                $("#when").html(optionData);
                if (value) {
                    $("#when").val(value);
                }
            },
            error: function(err) {
                console.log(err);
            }
        });
    }

    function getTimeForDose(doseId, id = '', callback) {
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
                $("#time").html(timeOptions).trigger('change');
                
                if (typeof callback === 'function') {
                    callback();
                }
            },
            error: function(err) {
                console.error("Error retrieving time data", err);
            }
        });
    }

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

let medicineArray = [];
let editingIndex = null;

$(document).on('click', '.adding-medicine', function() {
    saveOrUpdateMedicine();
});

function saveOrUpdateMedicine() {
    let drugName = $('#drugName').val();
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
    let medicineStatus = $('#medicinestatus').val();
    let price = $('#price').val();
    let total_cost = $('#total_cost').val();
    let notes = $('#testnotes').val();
    let testNotes = notes.length > 10 ? notes.substring(0, 10) + "..." : notes;

    if (!drugName || !price || !unitText || !routeText || !dosageText || !whenText || !timeText || !duration_value || !duration) {
        Swal.fire({
            text: 'Please fill all fields before adding.',
            confirmButtonText: 'OK'
        });
        return;
    }

    const medData = {
        drugName, 
        price,
        unitText, 
        routeText, 
        dosageId,
        dosageText,
        whenId,
        whenText,
        timeId,
        timeText,
        price,
        duration_value, 
        duration, 
        total_cost,
        notes,
        medicineStatus
    };

    const medDisplay = {
        drugName,price, unitText, routeText, dosageText, whenText, timeText,price,
        duration, duration_value,total_cost, testNotes, medicineStatus
    };

    if (!$('#prescription_id').val()) {
        medicineArray.push(medData);
        appendRowToTable(medDisplay, medicineArray.length - 1);
        $('#drugName, #price, #unit, #route, #dosage, #when, #time, #duration_value,#price,#total_cost, #testnotes').val('');
    } else {
        medicineArray = [medData]; 
    }
}

function appendRowToTable(data, index) {
    if (!$('#medicineTable').length) {
        createMedicineTable();
    }

    let row = $('<tr></tr>');
    row.append($('<td class="sno"></td>').text(index + 1));
    row.append($('<td></td>').text(data.drugName));
    row.append($('<td></td>').text(data.price));
    row.append($('<td></td>').text(data.unitText));
    row.append($('<td></td>').text(data.routeText));
    row.append($('<td></td>').text(data.dosageText));
    row.append($('<td></td>').text(data.whenText));
    row.append($('<td></td>').text(data.timeText));
    row.append($('<td></td>').text(data.price));
    row.append($('<td></td>').text(data.total_cost));
    row.append($('<td></td>').text(data.duration_value + ' ' + data.duration));
    row.append($('<td></td>').text(data.medicineStatus));
    row.append($('<td></td>').text(data.testNotes));

    const actionTd = $('<td></td>').css({ 'text-align': 'center' });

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

function createMedicineTable() {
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
            $('<th>Price</th>'),
            $('<th>Unit</th>'),
            $('<th>Route</th>'),
            $('<th>Dosage</th>'),
            $('<th>In-take</th>'),
            $('<th>Time</th>'),
            $('<th>Price</th>'),
            $('<th>Total Cost</th>'),
            $('<th>Duration</th>'),
            $('<th>Status</th>'),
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
}

function updateSerialNumbers() {
    $('#medicineTable tbody tr').each(function(i) {
        $(this).find('td.sno').text(i + 1);
    });
}

$(document).on('click', '.delete-btn', function() {
    let row = $(this).closest('tr');
    let index = row.index();
    
    Swal.fire({
        title: 'Are you sure?',
        text: "You won't be able to revert this!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            medicineArray.splice(index, 1);
            row.remove();
            updateSerialNumbers();
            
            if (medicineArray.length === 0) {
                $('#medicineTable').remove();
            }
        }
    });
});

$(document).on('click', '.edit-btn', function() {
    let row = $(this).closest('tr');
    let index = row.index();
    let medicine = medicineArray[index];
    
    $('#drugName').val(medicine.drugName);
    $('#price').val(medicine.price);
    $('#unit').val(medicine.unitText);
    $('#route').val(medicine.routeText);
    $('#duration_value').val(medicine.duration_value);
    $('#duration').val(medicine.duration);
    $('#testnotes').val(medicine.notes);
    $('#medicinestatus').val(medicine.medicineStatus);
    
    $('#dosage').val(medicine.dosageId);
    handleDosageChange(medicine.dosageId, function() {
        $('#when').val(medicine.whenId);
        $('#time').val(medicine.timeId);
    });
    
    medicineArray.splice(index, 1);
    row.remove();
    updateSerialNumbers();
});

$(document).off('click', '#saveData').on('click', '#saveData', function (e) {
    e.preventDefault();

    let appointID = $('#appointID').val();
    let appoint_unicode = $('#appoint_unicode').val();
    let prescriptionDate = $('#reviewCalculatedDate').val();
    let org_id = $('#organizations').val() || '<?= $SessionOrgId ?>';
    let prescriptionId = $('#prescription_id').val();
    let patientId = $('#appoint_unicode').val();
    let id = $('#id').val();
    let total_cost = $('#total_cost').val();

    if (!appointID || !appoint_unicode || !prescriptionDate) {
        Swal.fire('Warning', 'Please fill all required patient information fields.', 'warning');
        return;
    }

    let medicineData = [];

    if (prescriptionId) {
        medicineData.push({
            drugName: $('#drugName').val(),
            unitText: $('#unit').val(),
            routeText: $('#route').val(),
            dosageId: $('#dosage').val(),
            dosageText: $('#dosage option:selected').text(),
            whenId: $('#when').val(),
            whenText: $('#when option:selected').text(),
            timeId: $('#time').val(),
            timeText: $('#time option:selected').text(),
            duration_value: $('#duration_value').val(),
            duration: $('#duration').val(),
            notes: $('#testnotes').val(),
            price: $('#price').val(),
            total_cost: $('#total_cost').val(),
            medicineStatus: $('#medicinestatus').val(),
            id: id
        });
    } else {
        if (medicineArray.length === 0) {
            Swal.fire('Warning', 'Please add at least one medicine before submitting.', 'warning');
            return;
        }
        medicineData = medicineArray;
    }

    $('#saveData').prop('disabled', true).text('Saving...');

    let postData = {
        medicine: medicineData,
        appoint_register_id: appointID,
        prescription_date: prescriptionDate,
        organizations: org_id,
        prescription_id: prescriptionId,
        patient_id: patientId,
        id: id,
        isUpdate: !!prescriptionId,
        
    };

    $.ajax({
        url: 'ajax/Wprescripation/saveMedicineNew.php',
        type: 'POST',
        data: JSON.stringify(postData),
        contentType: 'application/json',
        dataType: 'json',
        success: function (response) {
            $('#saveData').prop('disabled', false).text('Submit');

            if (response.success) {
                Swal.fire({
                    title: 'Success',
                    text: response.message || (prescriptionId ? 'Prescription updated successfully' : 'Prescription saved successfully'),
                    icon: 'success',
                    confirmButtonText: 'OK'
                }).then(() => {
                    $('#Myform')[0].reset();
                    medicineArray = [];
                    $('#medicineTable').remove();
                    $('#saveData').val('').text('Submit');
                    $('#prescription_id').val('');
                    $('#id').val('');
                    getpriscription(); 
                });
            } else {
                Swal.fire('Error', response.error || 'Failed to save prescription', 'error');
            }
        },
        error: function (err) {
            $('#saveData').prop('disabled', false).text('Submit');
            console.error(err);
            Swal.fire('Error', 'An error occurred while saving', 'error');
        }
    });
});

function editMedicine(prescriptionId, id, patientId, applicationId, name, price, dosage, unit, period, time, duration, route, medicinestatus, instructions, prescriptionDate, org_id) {
    window.scrollTo(0, 0);
    medicineArray = [];
    $('#medicineTable').remove();
    $('#Myform')[0].reset();

    $('#prescription_id').val(prescriptionId);
    $('#id').val(id);
    if (prescriptionDate) {
        const formattedDate = new Date(prescriptionDate).toISOString().split('T')[0];
        $('#reviewCalculatedDate').val(formattedDate);
    }

    if ($('#organizations').length) {
        $('#organizations').val(org_id);
        fetchPatientdId();

        setTimeout(() => {
            $('#patient_id').val(patientId).trigger('change.select2');
        }, 700);
    } else {
        $('#patient_id').val(patientId).trigger('change.select2');
    }

    setTimeout(function () {
        $('#appoint_unicode').val(patientId).trigger('change.select2');
        $('#appointID').val(applicationId);
    }, 300);

    let duration_value = '';
    let duration_unit = 'Days';
    let parts = (duration || '').trim().split(/\s+/);
    if (parts.length >= 2) {
        duration_value = parts[0];
        duration_unit = parts.slice(1).join(' ');
    }

    $('#drugName').val(name);
    $('#price').val(price);
    $('#unit').val(unit);
    $('#route').val(route);
    $('#medicinestatus').val(medicinestatus);
    $('#duration_value').val(duration_value);
    $('#duration').val(duration_unit);
    $('#testnotes').val(instructions);

    getDosages('', dosage);
    handleDosageChange(dosage, function () {
        getInTakePeriod('', period);
        getTimeForDose(dosage, '', function () {
            setTimeout(() => {
                
                $('#time').val(time);
            }, 500);
            
        });
    });
    

    $('#saveData').text('Update');
}



function deleteMedicine(prescription_id) {
    Swal.fire({
        title: 'Are you sure?',
        text: `Do you really want to delete the prescription record for ${prescription_id}?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: 'ajax/Wprescripation/deletemedecine.php',
                type: 'POST',
                data: { id: prescription_id },
                success: function(response) {
                    if (response.success) {
                        Swal.fire('Deleted!', 'Prescription deleted successfully', 'success')
                            .then(() => {
                                getpriscription(); 
                            });
                    } else {
                        Swal.fire('Error!', response.message || 'Failed to delete prescription', 'error');
                    }
                },
                error: function(err) {
                    console.error(err);
                    Swal.fire('Error!', 'An error occurred while deleting', 'error');
                }
            });
        }
    });
}

function getpriscription() {
    var org_id = '<?=$SessionOrgId ?>';

    $.ajax({
        url: 'ajax/Wprescripation/medicine_table.php',
        type: 'GET',
        success: function(data) {
            if(data) {
                $("#showPData").html(data);
                var buttons_array =  [0, 1, 2, 3, 4]; 
                if(org_id == "0"){
                    buttons_array = [0, 1, 2, 3, 4, 5];
                }
                $("#tableExportP").dataTable({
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

    function fetchPatientdId() {
        var orgId = $("#organizations").val();

        $.ajax({
            url: "ajax/inpatient/inp_doctorallocation/fetchpatientid.php",
            method: "GET",
            dataType: "json",
            data: { org_id: orgId },
            success: function (data) {
                console.log(data);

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
        const patientId = $('#appoint_unicode').val();

        if (patientId !== "") {
            $.ajax({
                url: 'ajax/inpvitalsinfo/get_application_ids.php',
                type: 'GET',
                data: {
                    patient_id: patientId
                },
                dataType: 'json',
                success: function(data) {
                    var appointid=data.appointment_id;
                    $('#appointID').val(data.appointment_id);
                    $('#appointID').prop('readonly', true);
                    fetchschemedetails(patientId,appointid);
                },
                error: function(xhr, status, error) {
                    console.error('Error:', error);
                }
            });
        }
    }

    function enableAppIdEdit() {
        $('#appointID').prop('readonly', false).focus();
    }

    function checkApplicationId() {
        const appId = $('#appointID').val().trim();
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
                    $('#appoint_unicode').val(response.patient_id).trigger('change');
                    $('appointID').prop('readonly', true);
                    $('#editAppIdBtn').show();
                    $('#appoint_unicode').prop('disabled', false);
                } else {
                    $('#appoint_unicode').val('').trigger('change.select2');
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

</script>