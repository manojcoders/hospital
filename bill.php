<?php
    require_once("ajax/header.php");

    $SessionUserId = $_SESSION['security_id'];
    $SessionRoleId = $_SESSION['role_id'];
    $SessionOrgId = $_SESSION['org_id'];

    $patientNamesArray = [];

    if($SessionUserId == "1"){
        $getPrescriptionData=mysqli_query($conn, "SELECT DISTINCT * FROM prescripition WHERE status='1' ORDER BY prescription_id DESC") or die(mysqli_error($conn));
    }else{
    $getPrescriptionData=mysqli_query($conn, "SELECT DISTINCT * FROM prescripition WHERE status='1' AND org_id='$SessionOrgId' ORDER BY create_date_time DESC") or die(mysqli_error($conn));

    }
    while($resPrescriptionData=mysqli_fetch_object($getPrescriptionData)){
        $patient=$resPrescriptionData->patient_uid;
        $apoint_unic=$resPrescriptionData->appoint_register_id;
        $org_id1=$resPrescriptionData->org_id;


        if($SessionUserId == "1"){
            $getTest = mysqli_query($conn, "SELECT DISTINCT(patient_name) FROM appointment_online WHERE appoint_status='1' AND appoint_unicode='$patient' AND appoint_register_id='$apoint_unic' ORDER BY appoint_id DESC") or die(mysqli_error($conn));
        } else{
            $getTest = mysqli_query($conn, "SELECT DISTINCT(patient_name) FROM appointment_online WHERE appoint_status='1' AND appoint_unicode='$patient' AND appoint_register_id='$apoint_unic' AND org_id='$org_id1'  ORDER BY appoint_id DESC") or die(mysqli_error($conn));
        }
        
        while($row=mysqli_fetch_object($getTest)) {
            $patientNamesArray[] = $row->patient_name;
        }
    }
    $patientNamesArray = array_unique($patientNamesArray);
?>

    <!-- <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" /> -->
    <!-- Main Content -->
    <div class="main-content">
        <section class="section">
            <div class="card">
                <div class="card-header">
                <h4> Patient Tests</h4>
                </div>
                <div class="col-12 col-md-12 col-lg-12">                
                    <form method="POST" id="FormId" action="" enctype="multipart/form-data" class="needs-validation" novalidate="">
                        <input type="hidden" name="patient_code" id="patient_code" value="" >
                        <div class="card-body">
                        <?php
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
                            <label for="Patient Name"><i class="bi bi-person-fill"></i> Patient Name <span class="text-danger">*</span> </label>
                            <select type="text" class="form-control form-select patient_name"  name="patient_name" id="patient_name"  placeholder="Select Patient Name" >
                                <option value="" >Select Patient Name</option>
                            </select>
                        </div>

                        <div class="form-group col-lg-3 col-sm-12">
                            <label for="mobileNumber"><i class="bi bi-telephone-fill"></i> Mobile <span class="text-danger">*</span> </label>
                            <select type="tel" class="form-control form-select mobile_number"  name="mobile_number" id="mobile_number" placeholder="Select Mobile Number" >
                                <option value="" >Select Mobile Number</option>
                            </select>
                        </div>

                        <div class="form-group col-lg-3 col-sm-12">
                            <label for="appoint_unicode"><i class="bi bi-person-vcard"></i> Patient ID <span class="text-danger">*</span> </label>
                            <select type="text" class="form-control form-select appoint_unicode"  name="appoint_unicode" id="appoint_unicode" >
                                <option value="" >Select Patient ID</option>
                            </select>
                        </div>

                        <div class="form-group col-lg-3 col-sm-12">
                            <label for="appoint_unicode"><i class="bi bi-postcard-fill"></i> Appointment ID <span class="text-danger">*</span> </label>
                            <select type="text" class="form-control form-select appoint_register_id"  name="appoint_register_id" id="appoint_register_id" >
                                <option value="" >Select Appointment ID</option>
                            </select>
                            <input type="hidden" name="bill_id" id="bill_id" value="" />
                        </div>
                    </div>
                            
                            <div class="row">
                                <div class="card-footer text-center">
                                <button type="button" class="btn btn-primary" name="saveData" id="saveData" value="" target="_blank" onclick="myFunction()">Search</button>
                                </div>
                            </div>
                        </div>
                    </form> 
                </div>
            </div>
        </section>
        <div class="" >
            <div class="" id="showData"></div>
            <div class="" id="showDataPB"></div>
        </div>
    </div>



<!-- <?php require_once("ajax/footer.php") ?> -->
    <!-- <script src="https://cdn.rawgit.com/davidshimjs/qrcodejs/gh-pages/qrcode.min.js"></script> -->
    <script>

        function printDiv() {
            var divContents = document.getElementById("showData").innerHTML;
            var a = window.open('', '','width: max-content','height: max-content;');
            a.document.write('<html>');
            a.document.write('<body >');
            a.document.write(divContents);
            a.document.write('</body></html>');
            a.document.close();
            a.print();
        }

        $("document").ready(function() {
            // GetNameByNumber();
            // GetPatientNameAndNumberByID();
            // GetNameAndNumberAndIDByID();

            // $('.patient_name').select2();
            // $('.mobile_number').select2();
            // $('.appoint_unicode').select2();
            // $('.appoint_register_id').select2();
            // $('.Organization_id').select2();


            // $('#patient_name').select2();
            // $('#patient_name').on('change', function() {
            // $('#mobile_number').val(null).trigger('change');
            // $('#appoint_unicode').val(null).trigger('change');
            // $('#appoint_register_id').val(null).trigger('change');
            // $('#Organization_id').val(null).trigger('change');
            // });
            fetchpatientdetails();

            $('#patient_name').select2();
            $('#mobile_number').select2();
            $('#appoint_unicode').select2();
            $('#appoint_register_id').select2();

            
        });

        $(document).on('change', '#patient_name, #mobile_number, #appoint_unicode, #appoint_register_id', function() {
            const fieldName = $(this).attr('id');
            const fieldValue = $(this).val();
            patientinfo(fieldName, fieldValue);
        });

        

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
                    if (response.success) {
                        updateSelect2('#patient_name', response.data.patient_name, response.data.appoint_id);
                        updateSelect2('#mobile_number', response.data.mobile_number, response.data.appoint_id);
                        updateSelect2('#appoint_unicode', response.data.appoint_unicode, response.data.appoint_id);
                        updateSelect2('#appoint_register_id', response.data.appoint_register_id, response.data.appoint_id);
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
                console.log('1');
            } else {
                $select.val(id).trigger('change.select2');
                console.log('2');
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

        // function GetNameByNumber() {
        //     var patient_name = $('#patient_name').val();

        //     if (!patient_name) {
        //         console.log("patient name are required.");
        //         return;
        //     }
            
        //     $.ajax({
        //         url: 'ajax/billing/getPatientName.php',
        //         type: 'POST',
        //         data: { patient_name: patient_name },
        //         dataType: 'json',
        //         success: function(data) {
        //             var mobileNumberSelect = $("#mobile_number");
        //             var appointUnicodeSelect = $("#appoint_unicode");
        //             var appointRegisterIdSelect = $("#appoint_register_id");
        //             var BillIdSelect = $("#bill_id");

        //             // Clear existing options
        //             mobileNumberSelect.empty();
        //             appointUnicodeSelect.empty();
        //             appointRegisterIdSelect.empty();
        //             BillIdSelect.empty();

        //             $.each(data, function(_, val) {
        //                 mobileNumberSelect.append($('<option>', {
        //                     value: val.mobile_number,
        //                     text: val.mobile_number
        //                 }));

        //                 appointUnicodeSelect.append($('<option>', {
        //                     value: val.appoint_unicode,
        //                     text: val.appoint_unicode
        //                 }));

        //                 appointRegisterIdSelect.append($('<option>', {
        //                     value: val.appoint_register_id,
        //                     text: val.appoint_register_id
        //                 }));
        //             });
        //             if (data.length > 0) {
        //                 BillIdSelect.val(data[0].bill_id);
        //             }


        //             // Select the first option by default
        //             mobileNumberSelect.prop('selectedIndex', 0);
        //             appointUnicodeSelect.prop('selectedIndex', 0);
        //             appointRegisterIdSelect.prop('selectedIndex', 0);
        //         },
        //         error: function(err) {
        //             console.log(err);
        //         }
        //     });
        // }

        // function GetPatientNameAndNumberByID() {
        //     var patient_name = $('#patient_name').val();
        //     var patient_number = $('#mobile_number').val();

        //     if (!patient_name || !patient_number) {
        //         console.log("Both patient name and number are required.");
        //         return;
        //     }

        //     $.ajax({
        //         url: 'ajax/billing/getPatientNameAndNumberById.php',
        //         type: 'POST',
        //         data: {
        //             patient_name: patient_name,
        //             patient_number: patient_number
        //         },
        //         dataType: 'json',
        //         success: function(data) {
        //             var appointUnicodeSelect = $("#appoint_unicode");
        //             var appointRegisterIdSelect = $("#appoint_register_id");
        //             var BillIdSelect = $("#bill_id");

        //             appointUnicodeSelect.empty();
        //             appointRegisterIdSelect.empty();
        //             BillIdSelect.empty();

        //             $.each(data, function(_, val) {
        //                 appointUnicodeSelect.append($('<option>', {
        //                     value: val.appoint_unicode,
        //                     text: val.appoint_unicode
        //                 }));

        //                 appointRegisterIdSelect.append($('<option>', {
        //                     value: val.appoint_register_id,
        //                     text: val.appoint_register_id
        //                 }));
        //             });

        //             if (data.length > 0) {
        //                 BillIdSelect.val(data[0].bill_id);
        //             }

        //             // Select the first option by default
        //             appointUnicodeSelect.prop('selectedIndex', 0);
        //             appointRegisterIdSelect.prop('selectedIndex', 0);
        //         },
        //         error: function(xhr, status, error) {
        //             console.log("AJAX Error:", error);
        //         }
        //     });
        // }

        // function GetNameAndNumberAndIDByID() {
        //     var patient_name = $('#patient_name').val();
        //     var patient_number = $('#mobile_number').val();
        //     var appoint_unicode = $('#appoint_unicode').val();

        //     if (!patient_name || !patient_number || !appoint_unicode) {
        //         console.log("All fields are required.");
        //         return;
        //     }

        //     $.ajax({
        //         url: 'ajax/billing/GetNameAndNumberAndIDByID.php',
        //         type: 'POST',
        //         data: {
        //             patient_name: patient_name,
        //             patient_number: patient_number,
        //             appoint_unicode: appoint_unicode
        //         },
        //         dataType: 'json',
        //         success: function(data) {
        //             var appointRegisterIdSelect = $("#appoint_register_id");
        //             var OrganizationIdSelect = $("#Organization_id");
        //             var BillIdSelect = $("#bill_id");
        //             appointRegisterIdSelect.empty();
        //             OrganizationIdSelect.empty();
        //             BillIdSelect.empty();

        //             $.each(data, function(_, val) {
        //                 appointRegisterIdSelect.append($('<option>', {
        //                     value: val.appoint_register_id,
        //                     text: val.appoint_register_id
        //                 }));
        //                 OrganizationIdSelect.append($('<option>', {
        //                     value: val.org_id, 
        //                     text: val.org_name
        //                 }));
        //             });
        //             if (data.length > 0) {
        //                 BillIdSelect.val(data[0].bill_id);
        //             }

        //             // Select the first option by default
        //             appointRegisterIdSelect.prop('selectedIndex', 0);
        //             OrganizationIdSelect.prop('selectedIndex', 0);
        //         },
        //         error: function(xhr, status, error) {
        //             console.log("AJAX Error:", error);
        //         }
        //     });
        // }

        function myFunction() {
            var appoint_register_id = $('#appoint_register_id').val();
            var patient_uid = $('#appoint_unicode').val();
            var mobile_number = $('#mobile_number').val();
            var patient_name = $('#patient_name').val();
            var org_id = $("#organizations").val();

            if (!appoint_register_id) {
                swal('', 'Submission is empty. Please fill out the mandatory fields.', 'warning');
                return;
            }

            $.ajax({
                url: 'ajax/billing/viewrepots.php',
                type: 'POST',
                data: {
                appoint_register_id: appoint_register_id,
                patient_uid:patient_uid,
                mobile_number:mobile_number,
                patient_name:patient_name,
                org_id: org_id
                },
                success: function (data) {
                // console.log(data);
                    if (data) {
                        $("#showData").html(data);
                         var PrintButton = '<center><input  class="btn btn-primary hide-on-print " style="width:100px; " type="button" id="print"  value="Print" onclick="printDiv()"</center>';
                        // $("#FormId")[0].reset();
                        $("#showDataPB").html(PrintButton);
                    }
                }
            });
        }
    </script>
