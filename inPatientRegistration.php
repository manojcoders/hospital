<?php
require_once("ajax/header.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];

?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/bbbootstrap/libraries@main/choices.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<style>
.select2 {
    width: 80% !important;
}

.btn-group,
.btn-group-vertical {
    position: relative;
    display: -webkit-inline-box;
    display: -ms-inline-flexbox;
    display: inline-flex;
    vertical-align: middle;
    margin-top: 20px;
}

.tanNumber,
.gstNumber {
    text-transform: uppercase;
}

.amount {
    text-transform: uppercase;
}

.TimeSlot {
    /* border: 1px solid rgba(51, 208, 161, 0.8); */
    border-radius: 5px 5px 5px 5px;
    margin: 8px;
    text-align: center;
    width: 82px;
    height: 38px;
    color: #fff;
    cursor: pointer;
    font-size: 13px;
    font-weight: bold;
    font-family: 'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif;
    background-color: rgba(51, 208, 161, 0.8);
    padding-top: 5px;
    text-decoration: none;
}


.theme-white .nav-pills .nav-link.active {
    margin-left: 27px;
    color: #fff;
    background-color: #6777ef;
}

/* element.style {
    } */
.nav-pills .nav-item .nav-link {
    color: #6777ef;
    padding-left: 15px !important;
    padding-right: 15px !important;
}

.nav-pills .nav-link {
    margin-left: 27px;
    background: 0;
    border: 0;
    border-radius: 0.25rem;
}


input {
    position: relative;
}

input[type="date"]::-webkit-calendar-picker-indicator {
    background-position: right;
    background-size: auto;
    cursor: pointer;
    position: absolute;
    bottom: 0;
    left: 0;
    right: 5px;
    top: 12px;
    width: auto;
}

*
/* .table>:not(:last-child)>:last-child>* {
        border-bottom-color: currentColor;
    }
    table.dataTable thead>tr>th.sorting_asc, table.dataTable thead>tr>th.sorting_desc, table.dataTable thead>tr>th.sorting, table.dataTable thead>tr>td.sorting_asc, table.dataTable thead>tr>td.sorting_desc, table.dataTable thead>tr>td.sorting {
        padding-right: 14px;
    } */

.input-wrapper {
    display: flex;
    align-items: center;
}

.divider {
    margin: 0 5px;

}



.swal2-actions {
    display: flex;
    justify-content: space-between;
    gap: 0px;
}

.swal2-confirm,
.swal2-cancel {
    margin-left: 7px;
    /* margin-right: 10px;  */
}
</style>



<!-- Main Content -->
<div class="main-content">
    <section class="section">
        <ul class="breadcrumb breadcrumb-style ">
            <li class="breadcrumb-item">
                <h4 class="page-title m-b-0">Appointment</h4>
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
            <li class="breadcrumb-item">Billing</li>
            <li class="breadcrumb-item">Add & Modify Appointment</li>
        </ul>
        <div class="col-12 col-md-12 col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h4> Appointment New Patient </h4>
                </div>
                <form method="POST" id="Myform" action="" enctype="multipart/form-data" class="">
                    <input type="hidden" name="patientRegId" id="patientRegId" value="">
                    <input type="hidden" name="bill_id" id="bill_id" value="">
                    <input type="hidden" name="validto" id="validto">
                    <input type="hidden" name="appstatus" id="appstatus">
                    <input type="hidden" name="doc" id="doc">
                    <div class="card-body">
                        <div class="row">
                            <?php 

                                if($SessionUserId == "1" && $SessionRoleId=="1"){
                                ?>
                            <div class="form-group col-lg-3 col-sm-12">
                                <label for="Organization" class="Organization"> Organization <span
                                        class="text-danger">*</span></label>
                                <select class="form-control form-select" name="organizations" id="organizations"
                                    onchange="getPackages();getPatientUnicode();getNewAppointmentId();getDepartments();getInsuranceSchemes()">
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
                                <label for="patientId"> Patient ID <span class="text-danger">*</span> </label>
                                <input type="text" class="form-control" name="patientId" id="patientId" value=""
                                    readOnly>
                            </div>

                            <div class="form-group col-lg-3 col-sm-12">
                                <label for="applicationId"> Application Number <span class="text-danger">*</span>
                                </label>
                                <input type="hidden" class="form-control" name="appointVal" id="appointVal" value=""
                                    readOnly>
                                <input type="text" class="form-control" name="applicationId" id="applicationId" value=""
                                    readOnly>
                            </div>
                        </div>
                        <div class="row">
                            <!-- Full Name -->
                            <div class="form-group col-lg-4 col-sm-12">
                                <label for="fullName">Full Name <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
                                    <input type="text" class="form-control" id="fullName" name="fullName" value="" required />
                                </div>
                            </div>
                            <!-- Mobile Number -->
                            <div class="form-group col-lg-3 col-sm-12">
                                <label for="mobileNumber">Mobile <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-telephone-fill"></i></span>
                                    <input type="text" class="form-control" id="mobileNumber" name="mobileNumber"
                                        required maxlength="10" oninput="validateMobileNumber(this)" onblur="checkLength()" />
                                </div>
                            </div>

                            <!-- Age -->
                            <div class="form-group col-lg-2 col-sm-12">
                                <label for="age">Age <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fa-solid fa-arrow-up-9-1"></i></span>
                                    <input type="text" class="form-control" id="age" name="age" required oninput="validateAge(this)" />
                                </div>
                            </div>

                            <!-- Gender -->
                            <div class="form-group col-lg-3 col-sm-12">
                                <label for="gender">Gender <span class="text-danger">*</span></label>
                                <div class="selectgroup w-100 d-flex">
                                    <label><input type="radio" name="gender" value="Male"
                                            class="selectgroup-input-radio" required />
                                        <span
                                            class="selectgroup-button d-flex align-items-center justify-content-center py-1">
                                            <b><i class="bi bi-gender-male"></i>&nbsp;Male</b>
                                        </span>
                                    </label>
                                    <label><input type="radio" name="gender" value="Female"
                                            class="selectgroup-input-radio" />
                                        <span
                                            class="selectgroup-button d-flex align-items-center justify-content-center py-1">
                                            <b><i class="bi bi-gender-female"></i>&nbsp;Female</b>
                                        </span>
                                    </label>
                                    <label><input type="radio" name="gender" value="Other"
                                            class="selectgroup-input-radio" />
                                        <span
                                            class="selectgroup-button d-flex align-items-center justify-content-center py-1">
                                            <b><i class="bi bi-gender-ambiguous"></i>&nbsp;Other</b>
                                        </span>
                                    </label>
                                </div>
                            </div>
                            <div class="form-group col-lg-4 col-sm-12">
                                <label for="aadharNumber">Aadhar Number <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-credit-card-2-front-fill"></i></span>
                                    <input type="text" class="form-control" id="aadharNumber" name="aadharNumber" maxlength="12" oninput="validateAadhar(this)" />
                                </div>
                            </div>
                            <!-- Occupation -->
                            <div class="form-group col-lg-3 col-sm-12">
                                <label for="occupation">Occupation</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-briefcase-fill"></i></span>
                                    <input type="text" class="form-control" id="occupation" name="occupation" />
                                </div>
                            </div>
                            <!-- Marital Status -->
                            <div class="form-group col-lg-2 col-sm-12">
                                <label for="maritalStatus">Marital Status</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-heart-fill"></i></span>
                                    <select type="text" class="form-control" id="maritalStatus" name="maritalStatus">
                                        <option value="" disabled selected>Select Marital Status</option>
                                        <option value="Married">Married</option>
                                        <option value="Unmarried">Unmarried</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Nationality -->
                            <div class="form-group col-lg-3 col-sm-12">
                                <label for="nationality">Nationality</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-flag-fill"></i></span>
                                    <input type="text" class="form-control" id="nationality" name="nationality" />
                                </div>
                            </div>
                            <!-- Email -->
                            <div class="form-group col-lg-4 col-sm-12">
                                <label for="email">Email</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-envelope-fill"></i></span>
                                    <input type="email" class="form-control" id="email" name="email" />
                                </div>
                            </div>
                            <!-- Blood Group -->
                            <div class="form-group col-lg-3 col-sm-12">
                                <label for="bloodGroup">Blood Group</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fa-solid fa-droplet"></i></span>
                                    <select id="bloodGroup" name="bloodGroup" class="form-control">
                                        <option value="" disabled selected>Select Blood Group</option>
                                        <option value="A+">A+</option>
                                        <option value="A-">A-</option>
                                        <option value="B+">B+</option>
                                        <option value="B-">B-</option>
                                        <option value="O+">O+</option>
                                        <option value="O-">O-</option>
                                        <option value="AB+">AB+</option>
                                        <option value="AB-">AB-</option>
                                    </select>
                                </div>
                            </div>
                            <!-- Address -->
                            <div class="form-group col-lg-5 col-sm-12">
                                <label for="address">Address</label>
                                <div class="input-group">
                                    <!-- <span class="input-group-text"><i class="bi bi-geo-alt-fill"></i></span> -->
                                    <textarea class="form-control" id="address" name="address" rows="2"></textarea>
                                </div>
                            </div>


                            <!-- Allergies -->
                            <div class="form-group col-lg-6 col-sm-12">
                                <label for="allergies">Allergies</label>
                                <div class="input-group">
                                    <!-- <span class="input-group-text"><i class="fa-solid fa-syringe"></i></span> -->
                                    <textarea class="form-control" id="allergies" name="allergies" rows="2"></textarea>
                                </div>
                            </div>

                            <!-- Medical History -->
                            <div class="form-group col-lg-6 col-sm-12">
                                <label for="medicalHistory">Medical History</label>
                                <div class="input-group">
                                    <!-- <span class="input-group-text"><i class="bi bi-journal-medical"></i></span> -->
                                    <textarea class="form-control" id="medicalHistory" name="medical_history"
                                        rows="2"></textarea>
                                </div>
                            </div>

                            <!-- Registered On -->
                            <div class="form-group col-lg-4 col-sm-12">
                                <label for="registeredOn">Registered On</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-calendar-check-fill"></i></span>
                                    <input type="datetime-local" class="form-control" id="registeredOn"
                                        name="registeredOn" />
                                </div>
                            </div>

                            <!-- Referred By -->
                            <div class="form-group col-lg-4 col-sm-12">
                                <label for="referredBy">Referred By</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-person-square"></i></span>
                                    <input type="text" class="form-control" id="referredBy" name="referredBy" />
                                </div>
                            </div>

                            <!-- Package ID -->
                            <div class="form-group col-lg-4 col-sm-12">
                                <label for="packageId">Package Name</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-box-fill"></i></span>
                                    <!-- <input type="text" class="form-control" id="packageId" name="packageId" /> -->
                                     <select name="packageId" id="packageId" class="form-control">
                                        <option value="">Select Package</option>
                                     </select>
                                </div>
                            </div>

                            <!-- Emergency Contact Name -->
                            <div class="form-group col-lg-4 col-sm-12">
                                <label for="emergencyContactName">Emergency Contact Name <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-person-lines-fill"></i></span>
                                    <input type="text" class="form-control" id="emergencyContactName"
                                        name="emergencyContactName" />
                                </div>
                            </div>

                            <!-- Emergency Contact Relation -->
                            <div class="form-group col-lg-4 col-sm-12">
                                <label for="emergencyContactRelation">Relation <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-people-fill"></i></span>
                                    <input type="text" class="form-control" id="emergencyContactRelation"
                                        name="emergencyContactRelation" />
                                </div>
                            </div>

                            <!-- Emergency Contact -->
                            <div class="form-group col-lg-4 col-sm-12">
                                <label for="emergencyContact">Emergency Contact <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-phone-vibrate-fill"></i></span>
                                    <input type="text" class="form-control" id="emergencyContact"
                                        name="emergencyContact" maxlength="10" oninput="validateEmergencyContact(this)" onblur="checkEmergencyContactLength()" />
                                </div>
                            </div>

                            <!-- Consent Status -->
                            <div class="form-group col-lg-3 col-sm-12">
                                <label for="consentStatus">Consent Status</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-check-circle-fill"></i></span>
                                    <!-- <input type="text" class="form-control" id="consentStatus" name="consentStatus" /> -->
                                    <select name="consentStatus" id="consentStatus" class="form-select">
                                        <option value="">Select Consent Status</option>
                                        <option value="Yes">Yes</option>
                                        <option value="No">No</option>
                                        <option value="Pending">Pending</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Insurance Scheme Type -->
                            <div class="form-group col-lg-3 col-sm-12">
                                <label for="insuranceSchemeType">Insurance Scheme Type</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fa-solid fa-file-medical"></i></span>
                                    <!-- <input type="text" class="form-control" id="insuranceSchemeType" name="insuranceSchemeType" /> -->
                                     <select name="insuranceSchemeType" id="insuranceSchemeType" class="form-select">
                                        <option value="">Select Insurance Scheme type</option>                                        
                                     </select>
                                </div>
                            </div>

                            <!-- Insurance Document URL -->
                            <div class="form-group col-lg-3 col-sm-12">
                                <label for="insuranceDoc">Insurance Document</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-link-45deg"></i></span>
                                    <input type="file" class="form-control" id="insuranceDoc" name="insuranceDoc" />
                                </div>
                            </div>

                            <!-- Admission Date -->
                            <div class="form-group col-lg-3 col-sm-12">
                                <label for="admissionDate">Admission Date</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-calendar-plus-fill"></i></span>
                                    <input type="datetime-local" class="form-control" id="admissionDate"
                                        name="admissionDate" />
                                </div>
                            </div>

                            <!-- Department -->
                            <div class="form-group col-lg-3 col-sm-12">
                                <label for="department">Department <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-building"></i></span>
                                    <!-- <input type="text" class="form-control" id="department" name="department" /> -->
                                    <select name="department" id="department" class="form-select"
                                        onchange="getDoctors()">
                                        <option value="">Select Department</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Doctor In Charge -->
                            <div class="form-group col-lg-3 col-sm-12">
                                <label for="doctorInCharge">Doctor In Charge <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-person-badge-fill"></i></span>
                                    <!-- <input type="text" class="form-control" id="doctorInCharge"
                                        name="doctorInCharge" /> -->
                                    <select name="doctorInCharge" id="doctorInCharge" onchange="setDoctorCharge()" class="form-select">
                                        <option value="">Select Doctor</option>
                                    </select>
                                </div>
                            </div>
                                <input type="hidden" name="doctor_charge" id="doctor_charge">
                            <!-- Reason for Admission -->
                            <div class="form-group col-lg-6 col-sm-12">
                                <label for="reason">Reason for Admission</label>
                                <div class="input-group">
                                    <!-- <span class="input-group-text"><i class="bi bi-chat-left-text-fill"></i></span> -->
                                    <textarea class="form-control" id="reason" name="reason" rows="2" value=""></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer text-center">
                            <button type="button" class="btn btn-primary" onclick="saveData()">Submit</button>
                        </div>
                    </div>
                </form>
            </div> <!-- .card -->
            <div class="card">
                <div class="card-header">
                    <h4>Appointments List</h4>
                </div>

                <div id="tableData"></div>

                <!-- <div class="card-body" id="showMenusData">
                    <div class="col-12 col-md-12 table-responsive">
                           show Table data  -->
            </div>
        </div>
</div>
</div> <!-- .col-12 col-md-12 col-lg-12 -->
</section>
</div> <!-- .main-content -->

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/gh/bbbootstrap/libraries@main/choices.min.js"></script>

<?php require_once("ajax/footer.php") ?>


<script>
function updateRegisteredOn() {
    const now = new Date();
    const offset = now.getTimezoneOffset();
    const localDate = new Date(now.getTime() - offset * 60000);
    const formatted = localDate.toISOString().slice(0, 16);

    const input = document.getElementById('registeredOn');
    $("#admissionDate").val(formatted);
    if (input) {
        input.value = formatted;
    }
}

window.addEventListener('DOMContentLoaded', () => {
    updateRegisteredOn(); // Initial call
    setInterval(updateRegisteredOn, 30000); // Update every 30 seconds
});

$(document).ready(function() {
    getPatientUnicode();
    getNewAppointmentId();
    getInsuranceSchemes();
    getDepartments();
    getTableData();
    getPackages();

    $('#bloodGroup').select2();
    $('#packageId').select2();
    $('#consentStatus').select2();
    $('#insuranceSchemeType').select2();
    $('#department').select2();
    $('#doctorInCharge').select2();

    $('#fullName, #mobileNumber').on('input change', function () {
        existingPatientID();
    });
});

function getTableData() {

    $.ajax({
        url: 'ajax/inPatientRegistration/getAppointmentList.php',
        method: 'GET',  
        success: function(response) {
            // console.log(response);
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

function getPatientUnicode() {
    var orgId = $("#organizations").val();
    $.ajax({
        url: 'ajax/inPatientRegistration/getPatientId.php',
        method: 'POST',
        data: {
            orgId: orgId,
        },
        success: function(response) {
            // console.log(response);

            var data = JSON.parse(response);
            $("#patientId").val(data.patientUnicode);
        },
        error: function(error) {
            console.log(error);
        }
    })
}

function existingPatientID() {
    var name = $("#fullName").val().trim();
    var mobile = $("#mobileNumber").val().trim();
    var orgId = $("#organizations").val().trim();
    var patientRegId = $("#patientRegId").val().trim();
    if (!patientRegId){
        $.ajax({
            url: 'ajax/inPatientRegistration/getExistingPatientId.php',
            method: 'POST',
            data: {
                orgId: orgId,
                name: name,
                mobile: mobile,
            },
            dataType:'json',
            success: function(response){
                // console.log(response);
                if (response.patientId != '') {
                    $("#patientId").val(response.patientId);
                    $("#age").val(response.age);
                    $("input[name='gender'][value='" + response.gender + "']").prop('checked', true);
                    $("#aadharNumber").val(response.aadhar);
                    $("#occupation").val(response.occupation);
                    $("#maritalStatus").val(response.maritalStatus);
                    $("#nationality").val(response.nationality);
                    $("#email").val(response.email);
                    $("#bloodGroup").val(response.bloodGroup).trigger('change.select2');
                    $("#address").val(response.address);
                } else {
                    if (!patientRegId) {
                        getPatientUnicode();
                    }
                    $("#age").val('');
                    $("input[name='gender']").prop('checked', false);
                    $("#aadharNumber").val('');
                    $("#occupation").val('');
                    $("#maritalStatus").val('');
                    $("#nationality").val('');
                    $("#email").val('');
                    $("#bloodGroup").val('').trigger('change.select2');
                    $("#address").val('');
                }
            }
        })
    }
    
}


function getNewAppointmentId() {
    var orgId = $("#organizations").val();
    $.ajax({
        url: 'ajax/inPatientRegistration/getNewAppointmentId.php',
        method: 'POST',
        data: {
            orgId: orgId,
        },
        success: function(response) {
            // console.log(response);

            var data = JSON.parse(response);
            $("#applicationId").val(data.appointmentId);
            $("#appointVal").val(data.appoint_val);
        },
        error: function(error) {
            console.log(error);
        }
    })
}

function getInsuranceSchemes() {    
    var orgId = $("#organizations").val();
    // if (!orgId) {        
    //     return;
    // }

    $.ajax({
        url: 'ajax/inPatientRegistration/getInsuranceSchemes.php',
        method: 'POST',
        data: {
            orgId: orgId,
        },
        success: function(response) {
            // console.log(response);
            
            $('#insuranceSchemeType').html('<option value="">Select Insurance Scheme</option>');

            if (response) {
                var schemes = JSON.parse(response);
                schemes.forEach(function(scheme) {
                    $('#insuranceSchemeType').append('<option value="' + scheme.schemeId + '">' +
                        scheme.schemeName + '</option>');
                });
            } else {
                $('#insuranceSchemeType').append('<option value="">No schemes available</option>');
            }
        },
        error: function(error) {
            console.log(error);
        }
    });
}

function getDepartments() {
    var orgId = $("#organizations").val();
    // if (!orgId) {        
    //     return;
    // }

    $.ajax({
        url: 'ajax/inPatientRegistration/getDepartmentsByOrg.php',
        method: 'POST',
        data: {
            orgId: orgId,
        },
        success: function(response) {
            $('#department').html('<option value="">Select Department</option>');

            if (response) {
                var departments = JSON.parse(response);
                departments.forEach(function(department) {
                    $('#department').append('<option value="' + department.dept_id + '">' +
                        department.departmentName + '</option>');
                });
            } else {
                $('#department').append('<option value="">No departments available</option>');
            }
        },
        error: function(error) {
            console.log(error);
        }
    });
}

function getDoctors() {
    var deptId = $("#department").val();
    $.ajax({
        url: 'ajax/inPatientRegistration/getDoctorsByDept.php',
        method: 'POST',
        data: { deptId: deptId },
        success: function(response) {
            $('#doctorInCharge').html('<option value="">Select Doctor</option>');

            if (response) {
                var doctors = JSON.parse(response);
                doctors.forEach(function(doctor) {
                    $('#doctorInCharge').append(
                        `<option value="${doctor.docId}" data-charge="${doctor.doctor_charge}">${doctor.doctorName}</option>`
                    );
                });
            } else {
                $('#doctorInCharge').append('<option value="">No doctors available</option>');
            }
        },
        error: function(error) {
            console.log(error);
        }
    });
}
function setDoctorCharge() {
    var selectedOption = $('#doctorInCharge option:selected');
    var charge = selectedOption.data('charge');
    $('#doctor_charge').val(charge || '');
}

function getPackages() {
    var orgId = $("#organizations").val();
    if (orgId) {
       $.ajax({
            url: 'ajax/inPatientRegistration/getPackagesByDepartment.php',
            method: 'POST',
            data: {
                orgId: orgId,
            },
            dataType: 'json',
            success: function(response) {
                // console.log(response);
                $('#packageId').html('<option value="">Select Package</option>');
                            
                $.each(response, function(index, packageData) {
                    $('#packageId').append(
                        $('<option>', {
                            value: packageData.packageId,
                            text: packageData.packageName
                        })
                    );
                });
            }
        });
    }
    
}

function validateMobileNumber(input) {
    input.value = input.value.replace(/\D/g, '');
    if (input.value.length > 10) {
        input.value = '';
        // alert("Maximum 10 digits allowed");
    }
}

function checkLength() {
    var mobileNumber = $("#mobileNumber").val();
    if(mobileNumber.length < 10) {
        swal('', 'Mobile number should not be less than 10 digits.', 'warning');
        return;
    }
}

function checkEmergencyContactLength() {
    var mobileNumber = $("#emergencyContact").val();
    if(mobileNumber.length < 10) {
        swal('', 'Mobile number should not be less than 10 digits.', 'warning');
        return;
    }
}

function validateAge(input) {
    input.value = input.value.replace(/\D/g, '');
}

function validateAadhar(input) {
    input.value = input.value.replace(/\D/g, '');
}

function validateEmergencyContact(input) {
    input.value = input.value.replace(/\D/g, '');
}

function saveData() {
    var patientRegId = $("#patientRegId").val();
    var patId = $("#patientId").val();
    var applicationId = $("#applicationId").val();
    var appointVal = $("#appointVal").val();
    var orgId = $("#organizations").val();
    var fullName = $("#fullName").val();
    var mobileNumber = $("#mobileNumber").val();
    var age = $("#age").val();
    var gender = $("input[name='gender']:checked").val()?.trim() || "";
    var aadharNumber = $("#aadharNumber").val();
    var occupation = $("#occupation").val();
    var maritalStatus = $("#maritalStatus").val();
    var nationality = $("#nationality").val();
    var email = $("#email").val();
    var bloodGroup = $("#bloodGroup").val();
    var address = $("#address").val();
    var allergies = $("#allergies").val();
    var medicalHistory = $("#medicalHistory").val();
    var registeredOn = $("#registeredOn").val();
    var referredBy = $("#referredBy").val();
    var packageId = $("#packageId").val();
    var emergencyContactName = $("#emergencyContactName").val();
    var emergencyContact = $("#emergencyContact").val();
    var emergencyContactRelation = $("#emergencyContactRelation").val();
    var consentStatus = $("#consentStatus").val();
    var insuranceSchemeType = $("#insuranceSchemeType").val();
    var insuranceDoc = $("#insuranceDoc")[0].files[0]; // Get the file directly
    var admissionDate = $("#admissionDate").val();
    var department = $("#department").val();
    var doctorInCharge = $("#doctorInCharge").val();
    var reason = $("#reason").val();

    if(fullName == "" && mobileNumber == "" && age == "" && gender == undefined && department == "" && doctorInCharge == "" && emergencyContactName == "" && emergencyContact == "" && emergencyContactRelation == "") {
        swal('', 'Please fill all the required fields.', 'warning');
        return;
    }

    if(fullName == "") {
        swal('', 'Please enter full name.', 'warning');
        return;
    }

    if(mobileNumber == "") {
        swal('', 'Please enter mobile number.', 'warning');
        return;
    }    

    if(age == "") {
        swal('', 'Please enter age.', 'warning');
        return;
    }

    if(gender == '') {
        swal('', 'Please select gender.', 'warning');
        return;
    }

    if(aadharNumber == "") {
        swal('', 'Please enter aadhar number.', 'warning');
        return;
    }

    if (email && email.trim() !== "") {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(email)) {
            swal('', 'Please enter a valid email address.', 'warning');
             $("#email").focus(); 
            return;
        }
    }

    if(emergencyContactName == "") {
        swal('', 'Please enter emergency contact name.', 'warning');
        return;
    }

    if(emergencyContactRelation == "") {
        swal('', 'Please enter emergency contact relation name.', 'warning');
        return;
    }

    if(emergencyContact == "") {
        swal('', 'Please enter emergency contact number.', 'warning');
        return;
    }

    if(department == "") {
        swal('', 'Please select department.', 'warning');
        return;
    }

    if(doctorInCharge == "") {
        swal('', 'Please select doctor.', 'warning');
        return;
    }

    // var mobileNumber = $("#mobileNumber").val();
    if(mobileNumber && mobileNumber.length < 10) {
        swal('', 'Mobile number should not be less than 10 digits.', 'warning');
        return;
    }

    if(aadharNumber && aadharNumber.length < 12) {
        swal('', 'Please enter valid aadhar number', 'warning');
        return;
    }

    if(emergencyContact && emergencyContact.length < 10) {
        swal('', 'Emergency contact number should not be less than 10 digits.', 'warning');
        return;
    }

    var data = {
        patientRegId: patientRegId,
        patId: patId,
        applicationId: applicationId,
        appointVal: appointVal,
        orgId: orgId,
        fullName: fullName,
        mobileNumber: mobileNumber,
        age: age,
        gender: gender,
        aadharNumber: aadharNumber,
        occupation: occupation,
        maritalStatus: maritalStatus,
        nationality: nationality,
        email: email,
        bloodGroup: bloodGroup,
        address: address,
        allergies: allergies,
        medicalHistory: medicalHistory,
        registeredOn: registeredOn,
        referredBy: referredBy,
        packageId: packageId,
        emergencyContactName: emergencyContactName,
        emergencyContact: emergencyContact,
        emergencyContactRelation: emergencyContactRelation,
        consentStatus: consentStatus,
        insuranceSchemeType: insuranceSchemeType,
        admissionDate: admissionDate,
        department: department,
        doctorInCharge: doctorInCharge,
        reason: reason
    };

    var formData = new FormData();

    for (var key in data) {
        if (data.hasOwnProperty(key)) {
            formData.append(key, data[key]);
        }
    }

    if (insuranceDoc) {
        formData.append('insuranceDoc', insuranceDoc);
    }

    // formData.forEach(function(value, key) {
    //     console.log(key + ": " + value);
    // });

    $.ajax({
        url: 'ajax/inPatientRegistration/saveInPatientData.php',
        method: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        dataType: 'json',
        success: function(response) {
            // console.log(response.message);

            if (response.status === 'success') {
                $('#Myform')[0].reset();
                getTableData();
                getPatientUnicode();
                getNewAppointmentId();

                $('#bloodGroup').val('').trigger("change.select2");
                $('#packageId').val('').trigger("change.select2");
                $('#consentStatus').val('').trigger("change.select2");
                $('#insuranceSchemeType').val('').trigger("change.select2");
                $('#department').val('').trigger("change.select2");
                $('#doctorInCharge').val('').trigger("change.select2");

                Swal.fire({
                    title: 'Success',
                    text: response.message,
                    icon: 'success'
                });
            } else if (response.status === 'error') {
                Swal.fire({
                    title: 'Error',
                    text: response.message,
                    icon: 'error'
                });
            } else {
                Swal.fire({
                    title: 'Error',
                    text: 'An unexpected error occurred.',
                    icon: 'error'
                });
            }
           
        },
        error: function(error) {
            console.log(error);
        }
    });
}

function editPatientData(id, orgId, patId, appointId, name, mobile, age, gender, aadhar, occupation, maritalStatus, nationality, email1, blood, address, allergies, medHistory, regOn, refBy, emerCon, emerConName, emerConRelation, consent, scheme, admission, packageId, department, doctorInCharge, reason) {
    // Set static form fields
    window.scrollTo({ top: 0, behavior: 'smooth' });

    $("#patientRegId").val(id);
    $("#patientId").val(patId);
    $("#applicationId").val(appointId);
    $("#fullName").val(name);
    $("#mobileNumber").val(mobile);
    $("#age").val(age);
    $("input[name='gender'][value='" + gender + "']").prop('checked', true);
    $("#aadharNumber").val(aadhar);
    $("#occupation").val(occupation);
    $("#maritalStatus").val(maritalStatus);
    $("#nationality").val(nationality);
    $("#email").val(email1);
    $("#bloodGroup").val(blood).trigger("change.select2");
    $("#address").val(address);
    $("#allergies").val(allergies);
    $("#medicalHistory").val(medHistory);
    $("#registeredOn").val(regOn);
    $("#referredBy").val(refBy);
    $("#emergencyContact").val(emerCon);
    $("#emergencyContactName").val(emerConName);
    $("#emergencyContactRelation").val(emerConRelation);
    $("#consentStatus").val(consent).trigger("change.select2");
    $("#insuranceSchemeType").val(scheme).trigger("change.select2");
    $("#admissionDate").val(admission);
    $("#reason").val(reason);
    $("#organizations").val(orgId);
    getPackages();
    
    if (orgId) {
        getDepartments();
        setTimeout(function () {
            // $("#department").val(department);
            $("#department").val(department).trigger("change");
            $("#packageId").val(packageId).trigger("change.select2");
            

            getDoctors();
            setTimeout(function () {
                $("#doctorInCharge").val(doctorInCharge).trigger("change.select2");
                

            }, 500);
        }, 500);
    } else if (department) {
        $("#department").val(department);
        getDoctors();
        setTimeout(function () {
            $("#doctorInCharge").val(doctorInCharge);
        }, 500);
    } else {
        $("#doctorInCharge").val(doctorInCharge);
    }
}


function deletePatientData(id) {
    Swal.fire({
        title: 'Are you sure?',
        text: "This action will permanently delete the patient data.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: 'ajax/inPatientRegistration/deletePatientData.php',
                method: 'POST',
                data: {
                    id: id,
                },
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success') {
                        getTableData();
                        Swal.fire({
                            title: 'Deleted',
                            text: response.message,
                            icon: 'success'
                        });
                    } else {
                        Swal.fire({
                            title: 'Error',
                            text: response.message,
                            icon: 'error'
                        });
                    }
                },
                error: function(error) {
                    console.log(error);
                    Swal.fire(
                        'Error!',
                        'There was an issue deleting the data.',
                        'error'
                    );
                }
            });
        }
    });
}

</script>