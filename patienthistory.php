<?php
require_once("ajax/header.php");

$appointRegisterId = isset($_GET['appointRegisterId']) ? $_GET['appointRegisterId'] : '';
$orgId = isset($_GET['orgId']) ? $_GET['orgId'] : '';

// Debug (Optional): To check values are coming through
// echo "AppointRegisterId: " . htmlspecialchars($appointRegisterId) . "<br>";
// echo "Org ID: " . htmlspecialchars($orgId) . "<br>";

// Fetch patient data if appointment ID exists
$appointData = [];
if (!empty($appointRegisterId) && !empty($orgId)) {
    // Sanitize inputs
    $appointRegisterId = mysqli_real_escape_string($conn, $appointRegisterId);
    $orgId = mysqli_real_escape_string($conn, $orgId);

    $query = "SELECT appoint_register_id, patient_name, mobile_number, appoint_unicode 
              FROM appointment_online
              WHERE appoint_register_id = '$appointRegisterId'
              AND org_id = '$orgId'";
    
    $result = mysqli_query($conn, $query);
    if ($result && mysqli_num_rows($result) > 0) {
        $appointData = mysqli_fetch_assoc($result);
    }
}
?>



<script>
    // Pass PHP variable to JavaScript
    var isAppointDataPresent = <?= !empty($appointData) ? 'true' : 'false' ?>;
    var orgIdFromUrl = "<?= $orgId ?>";
</script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        if (orgIdFromUrl) {
            const orgDropdown = document.getElementById("organizations");
            if (orgDropdown) {
                orgDropdown.value = orgIdFromUrl;
            }
        }
    });
</script>


<div class="main-content">
    <section class="section">
        <ul class="breadcrumb breadcrumb-style ">
            <li class="breadcrumb-item">
              <h4 class="page-title m-b-0">Patient History</h4>
            </li>
            <li class="breadcrumb-item">
                <a href="dashboard.php">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-home">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                        <polyline points="9 22 9 12 15 12 15 22"></polyline>
                    </svg>
                </a>
                <li class="breadcrumb-item active">Services</li>
            <li class="breadcrumb-item active">Patient History</li>
        </ul>

        <div class="card">
            <div class="card-header">
                <h4>Patient History Reports</h4>
            </div>
            <div class="card-body">
                <form>
                    <?php 
                        $SessionUserId = $_SESSION['security_id'];
                        $SessionRoleId = $_SESSION['role_id'];
                        $SessionOrgId = $_SESSION['org_id'];

                        if($SessionUserId == "1" && $SessionRoleId=="1"){
                    ?>

                        <div class="row">
                            <div class="row mb-lg-5 mb-sm-3">
                                <div class="form-group col-lg-4 col-sm-12">
                                    <label for="Organization" class="Organization"> Organization <span class="text-danger">*</span></label>
                                    <select class="form-control form-select organizations" name="organizations" id="organizations" onchange="fetchpatientdetails()">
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
                            </div>
                        </div>

                    <?php
                        } else{
                    ?>
                        <input type="hidden" name="organizations" id="organizations" value="<?= $SessionOrgId ?>" />
                    <?php
                        }
                    ?>

                   <div class="row">
                        <div class="form-group col-lg-3 col-sm-12">
                            <label><i class="bi bi-person-fill"></i> Patient Name <span class="text-danger">*</span></label>
                            <?php if (!empty($appointData)): ?>
                                <input 
                                    type="text" 
                                    class="form-control" 
                                    name="patient_name" 
                                    value="<?= htmlspecialchars($appointData['patient_name'] ?? '') ?>" 
                                    readonly 
                                />
                            <?php else: ?>
                                <select class="form-control form-select patient_name" name="patient_name" id="patient_name">
                                    <option value="" selected disabled>Select Patient Name</option>
                                </select>
                            <?php endif; ?>
                        </div>

                        <div class="form-group col-lg-3 col-sm-12">
                            <label><i class="bi bi-telephone-fill"></i> Mobile <span class="text-danger">*</span></label>
                            <?php if (!empty($appointData)): ?>
                                <input 
                                    type="text" 
                                    class="form-control" 
                                    name="mobile_number" 
                                    value="<?= htmlspecialchars($appointData['mobile_number'] ?? '') ?>" 
                                    readonly 
                                />
                            <?php else: ?>
                                <select class="form-control form-select mobile_number" name="mobile_number" id="mobile_number">
                                    <option value="" selected disabled>Select Mobile Number</option>
                                </select>
                            <?php endif; ?>
                        </div>

                        <div class="form-group col-lg-3 col-sm-12">
                            <label><i class="bi bi-person-vcard"></i> Patient ID <span class="text-danger">*</span></label>
                            <?php if (!empty($appointData)): ?>
                                <input 
                                    type="text" 
                                    class="form-control" 
                                    name="appoint_unicode" 
                                    value="<?= htmlspecialchars($appointData['appoint_unicode'] ?? '') ?>" 
                                    readonly 
                                />
                            <?php else: ?>
                                <select class="form-control form-select appoint_unicode" name="appoint_unicode" id="appoint_unicode">
                                    <option value="" selected disabled>Select Patient ID</option>
                                </select>
                            <?php endif; ?>
                        </div>

                        <div class="form-group col-lg-3 col-sm-12">
                            <label><i class="bi bi-postcard-fill"></i> Appointment ID <span class="text-danger">*</span></label>
                            <?php if (!empty($appointRegisterId)): ?>
                                <input 
                                    type="text" 
                                    class="form-control" 
                                    name="appoint_register_id" 
                                    value="<?= htmlspecialchars($appointRegisterId) ?>" 
                                    readonly 
                                />
                            <?php else: ?>
                                <select class="form-control form-select" name="appoint_register_id" id="appoint_register_id">
                                    <option value="" selected disabled>Select Appointment ID</option>
                                </select>
                            <?php endif; ?>
                        </div>

                        <div class="form-group col-lg-3 col-sm-12">
                            <label for="file_upload"><i class="bi bi-upload"></i> Upload File <span class="text-danger">*</span></label>
                            <input type="file" class="form-control" name="file_upload[]" id="file_upload" accept="image/*, .pdf, .doc, .docx, .txt, .jpg, .jpeg, .png" multiple>
                        </div>
                    </div>
                                
                    <div class="row">
                        <div class="card-footer text-center">
                       <button type="button" class="btn btn-primary" id="saveData" onclick="myFunction(isAppointDataPresent)">Upload</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        
            <div class="card">
            <div class="card-header">
                <h4>Preview</h4>
            </div>
            <div class="card-body">
            <div class="row">
                <div class="col-12">
                    <div id="previewContainer"></div>
                    <p>Total Files: <span id="fileCount">0</span></p>
                </div>
                </div>

            </div>
        </div>


    </section>
</div>

<!-- Prescription Modal -->
<div class="modal fade" id="prescriptionModal" tabindex="-1" aria-labelledby="prescriptionModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="prescriptionModalLabel">Prescription Details</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" id="prescriptionModalBody">
        <p>Loading...</p>
      </div>
    </div>
  </div>
</div>

<?php require_once("ajax/footer.php") ?>

<script>
    $(document).ready(function(){
        fetchpatientdetails();

        $('#patient_name').select2();
        $('#mobile_number').select2();
        $('#appoint_unicode').select2();
        $('#appoint_register_id').select2();

        $('#patient_name, #mobile_number, #appoint_unicode, #appoint_register_id').on('change', function() {
            $('#viewPatientTimeline').html('');
            const fieldName = $(this).attr('id');
            const fieldValue = $(this).val();
            patientinfo(fieldName, fieldValue);
        });

    });
function getAppointIDFromURL() {
  const urlParams = new URLSearchParams(window.location.search);
  return urlParams.get('appointRegisterId');
}

    function patientinfo(fieldName, fieldValue){
        const organization_id = $('#organizations').val(); 

        $.ajax({
            url: 'ajax/Allpatientreports/patientinfo.php',
            type: 'POST',
            data: {
                organization_id,
                fieldName,
                fieldValue
            },
            dataType: 'json',
            success: function(response) {
                console.log(response);
                if (response.success) {
                    updateSelect2('#patient_name', response.data.patient_name, response.data.appoint_id);
                    updateSelect2('#mobile_number', response.data.mobile_number, response.data.appoint_id);
                    updateSelect2('#appoint_unicode', response.data.appoint_unicode, response.data.appoint_unicode);
                    updateSelect2('#appoint_register_id', response.data.appoint_register_id, response.data.appoint_register_id);
                } else {
                    console.log("No matching patient found.");
                }
            },
            error: function(error) {
                console.log("Error fetching patient data.", error);
            }
        });
    }

    function updateSelect2(selector, value, id) {
        const $select = $(selector);

        if ($select.find("option[value='" + id + "']").length === 0) {
            const newOption = new Option(value, id, true, true);
            $select.append(newOption).trigger('change.select2');
        } else {
            $select.val(id).trigger('change.select2');
        }
    }  


    function fetchpatientdetails (){
        var orgId = $("#organizations").val();

        if(orgId){
            $.ajax({
                url: "ajax/Allpatientreports/fetchpatientdetails.php",
                method: "GET",
                dataType: "json",
                data: { org_id: orgId },
                success: function (data) {
                    console.log(data);

                    $('#patient_name').empty().append('<option value="">Select Patient Name</option>');
                    $('#mobile_number').empty().append('<option value="">Select Mobile Number</option>');
                    $('#appoint_unicode').empty().append('<option value="">Select Patient ID</option>');
                    $('#appoint_register_id').empty().append('<option value="">Select Appointment ID</option>');

                    const mobileMap = {};
                    const unicodeMap = {};
                    const registerMap = {};

                    data.mobile_numbers.forEach(item => {
                        mobileMap[item.appoint_id] = item.mobile_number;
                    });

                    data.patient_ids.forEach(item => {
                        unicodeMap[item.appoint_id] = item.appoint_unicode;
                    });

                    data.appointment_ids.forEach(item => {
                        registerMap[item.appoint_id] = item.appoint_register_id;
                    });

                    data.patient_names.forEach(item => {
                        const id = item.appoint_id;

                        $('#patient_name').append(`<option value="${id}">${item.patient_name}</option>`);

                        const mobile = mobileMap[id] || '';
                        if (mobile) {
                            $('#mobile_number').append(`<option value="${id}">${mobile}</option>`);
                        }

                        const unicode = unicodeMap[id] || '';
                        if (unicode) {
                            $('#appoint_unicode').append(`<option value="${id}">${unicode}</option>`);
                        }

                        const registerId = registerMap[id] || '';
                        if (registerId) {
                            $('#appoint_register_id').append(`<option value="${id}">${registerId}</option>`);
                        }
                    });

                },
                error: function(error){
                    console.log(error);
                }
            });
        }
    };

    // function myFunction(){
    //     var patient_name = $('#patient_name').val();
    //     var patient_number = $('#mobile_number').val();
    //     var appoint_register_id = $('#appoint_register_id').val();
    //     var patient_uid = $('#appoint_unicode').val();
    //     var organization_id = $('#organizations').val(); 


    //     if (!patient_uid){
    //         swal('', 'Please fill out the mandatory fields.', 'warning');
    //         return;
    //     }

    //     $.ajax({
    //         url: 'ajax/Allpatientreports/patienttimeline.php',
    //         type: 'GET',
    //         data: {
    //             patient_uid:patient_uid,
    //             org_id:organization_id
    //         },
    //         success: function (data) {
    //             console.log(data);
    //             $('#viewPatientTimeline').html(data);
    //         },
    //         error: function(err) {
    //             console.log(err);
    //         }
    //   });
    // };
    function myFunction(isAppointDataPresent) {
        var files = document.getElementById("file_upload").files;
        var patient_name, appoint_register_id, appoint_unicode, organization_id;

        if (isAppointDataPresent) {
            patient_name = document.getElementsByName("patient_name")[0].value;
            appoint_register_id = document.getElementsByName("appoint_register_id")[0].value;
            appoint_unicode = document.getElementsByName("appoint_unicode")[0].value;
            organization_id = document.getElementsByName("organizations")[0].value;
        } else {
            patient_name = document.getElementById("patient_name").value;
            appoint_register_id = document.getElementById("appoint_register_id").value;
            appoint_unicode = document.getElementById("appoint_unicode").value;
            organization_id = document.getElementById("organizations").value;
        }

        console.log(patient_name,appoint_register_id,appoint_unicode,organization_id);

        if (files.length === 0 || !patient_name || !appoint_register_id || !appoint_unicode || !organization_id) {
            swal('', 'Please fill out all mandatory fields.', 'warning');
            return;
        }

        var formData = new FormData();
        for (var i = 0; i < files.length; i++) {
            formData.append('file_upload[]', files[i]);
        }

        formData.append('patient_name', patient_name);
        formData.append('appoint_register_id', appoint_register_id);
        formData.append('appoint_unicode', appoint_unicode);
        formData.append('org_id', organization_id);

        $.ajax({
            url: 'ajax/Allpatientreports/uploadFileAndUpdate.php',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    swal('Success', response.message, 'success').then(() => {
                        window.location.href = 'dashboard.php';
                    });
                } else {
                    swal('Error', response.message, 'error');
                }
            },
            error: function(xhr, status, err) {
                console.error("AJAX error:", status, err);
                swal('Error', 'Something went wrong during upload.', 'error');
            }
        });
    }

    function viewprescription(ids){
        $('#prescriptionModalBody').html('<p>Loading...</p>');
        var organizations = $('#organizations').val(); 

        $.ajax({
            url: 'ajax/Allpatientreports/getprescriptions.php',
            type: 'POST',
            data: { ids: ids, org_id: organizations },
            success: function (response) {
                $('#prescriptionModalBody').html(response);
            },
            error: function () {
                $('#prescriptionModalBody').html('<p class="text-danger">Failed to fetch prescription details.</p>');
            }
        });

        $('#prescriptionModal').modal('show');
    };

   

   document.getElementById('file_upload').addEventListener('change', function (event) {
    const files = event.target.files;
    const previewContainer = document.getElementById('previewContainer');
    const fileCountDisplay = document.getElementById('fileCount');

    event.preventDefault();

    // Style the preview container
    Object.assign(previewContainer.style, {
        display: 'flex',
        flexWrap: 'nowrap',
        overflowX: 'auto',
        overflowY: 'hidden',
        width: '70vw',
        boxSizing: 'border-box'
    });

    previewContainer.innerHTML = '';
    fileCountDisplay.textContent = files.length;

    Array.from(files).forEach((file, index) => {
        const reader = new FileReader();
        const fileType = file.type;

        const filePreview = document.createElement('div');
        Object.assign(filePreview.style, {
            flex: '0 0 auto',
            width: '200px',
            boxSizing: 'border-box',
            marginRight: '10px',
            padding: '10px',
            border: '1px solid #ccc',
            borderRadius: '10px',
            textAlign: 'center',
            backgroundColor: '#f9f9f9'
        });

        const label = document.createElement('p');
        label.textContent = `File ${index + 1}: ${file.name}`;
        Object.assign(label.style, {
            fontSize: '12px',
            fontWeight: 'bold'
        });
        filePreview.appendChild(label);

        reader.onload = function (e) {
            if (fileType.startsWith('image/')) {
                const img = document.createElement('img');
                img.src = e.target.result;
                img.style.maxWidth = '180px';
                img.style.height = 'auto';
                filePreview.appendChild(img);
            } else if (fileType === 'application/pdf') {
                const iframe = document.createElement('iframe');
                iframe.src = e.target.result;
                iframe.style.width = '180px';
                iframe.style.height = '250px';
                iframe.style.border = 'none';
                filePreview.appendChild(iframe);
            } else if (fileType.startsWith('text/')) {
                const pre = document.createElement('pre');
                pre.textContent = e.target.result;
                Object.assign(pre.style, {
                    maxHeight: '200px',
                    overflowY: 'auto',
                    textAlign: 'left',
                    backgroundColor: '#f4f4f4',
                    padding: '5px',
                    fontSize: '12px'
                });
                filePreview.appendChild(pre);
            } else {
                const info = document.createElement('p');
                info.innerHTML = `No preview available for this file.<br/>Name: ${file.name}`;
                filePreview.appendChild(info);
            }
        };

        // Use readAsText for text files; readAsDataURL otherwise
        if (fileType.startsWith('text/')) {
            reader.readAsText(file);
        } else {
            reader.readAsDataURL(file);
        }

        previewContainer.appendChild(filePreview);
    });
});



</script>