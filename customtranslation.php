<?php
require_once("ajax/header.php");
?>

<!-- Main Content -->
<div class="main-content">
    <section class="section">
        <ul class="breadcrumb breadcrumb-style ">
            <li class="breadcrumb-item">
                <h4 class="page-title m-b-0">Option</h4>
            </li>
            <li class="breadcrumb-item active">Prescription EMR</li>
        </ul>
        
        <ul class="breadcrumb breadcrumb-style" >
            <li class="breadcrumb-item" style="z-index: 1; position: absolute; left: 91%; top: 0;">
                <div class="form-group">
                    
                </div>
            </li>
        </ul>

        <div class="col-12 col-md-12 col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h4>Prescription</h4>
                    <!-- <button class="btn btn-primary"><i class="fas fa-plus"></i> Add Investigations</button> -->
                </div>

                <form method="POST" id="formid" action="" enctype="multipart/form-data" class="" novalidation="">
                    <input type="hidden" name="id" id="id" value="" >
                    <div class="card-body">
                        <div class="row">

                        <div class="form-group col-lg-4 col-sm-12">
                                <label for="patient name"> Patient Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="patient_name" id="patient_name" value="" pattern="^([a-zA-Z]{0,}\s[a-zA-Z]{1,}'?-?[a-zA-Z]{0,}\s?([a-zA-Z]{1,})?)" title="Please Enter Valid Patient Name" required> 
                            </div>

                            <div class="form-group col-lg-4 col-sm-12">
                                <label for="phone number">Phone Number <span class="text-danger">*</span></label>
                                <input type="number" type="number" class="form-control" name="ph_number" id="ph_number" value="" pattern="[0-9]{10}" title="Please Enter Valid Phone Number" required>
                            </div>

                            <div class="form-group col-lg-4 col-sm-12">
                                <label for="p_gender" class="p_gender"> Gender <span class="text-danger">*</span></label>
                                <select class="form-control form-select" name="p_gender" id="p_gender" value="">
                                     <option value="">Select</option>
                                     <option value="male">Male</option>
                                     <option value="Female">Female</option>
                                     <option value="others">others</option>
                                </select>
                            </div>

                            <div class="form-group col-lg-1 col-sm-12">
                                <label for="blood"> BP <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="b_pressure" id="b_pressure" value="" pattern="(?=.*\d)(?=.*[0-1])(?=.*[0-1]).{,}" onclick="CheckDecimal(document.formid.b_pressure)" required> 
                            </div>
  
                                <!-- /
                            <div class="form-group col-lg-1 col-sm-12">
                                <label for="blood">mmHg<span class="text-danger">*</span> </label>
                                <input type="text" class="form-control" name="blood_pressure" id="blood_pressure" value="" required> 
                            </div> -->

                            <div class="form-group col-lg-1 col-sm-12">
                                <label for="pluse"> Pluse <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="pluse" id="pluse" value="" required>
                            </div>

                            <div class="form-group col-lg-1 col-sm-12">
                                <label for="height"> Height <span class="text-danger">*</span></label>
                                <input type="text" type="text" class="form-control" name="height" id="height" value="" >
                            </div>

                            <div class="form-group col-lg-1 col-sm-12">
                                <label for="weight"> Weight <span class="text-danger">*</span></label>
                                <input type="text" type="text" class="form-control" name="weight" id="weight" value="" required>
                            </div>

                            <div class="form-group col-lg-1 col-sm-12">
                                <label for="temperature"> Temperature<span class="text-danger">*</span></label>
                                <input type="text" type="text" class="form-control" name="temperature" id="temperature" value="" pattern="\b(\d{1,3})(?!%|a|p)\b" required> 
                            </div>

                            <!-- <div class="form-group col-lg-4 col-sm-12">
                                <p class="bmi" style="padding-top: 30px;"> BMI 22.49Kg/m2 </p>
                            </div> -->

                            <div class="form-group col-lg-1 col-sm-12">
                                <label for="spo2"> SPo2 <span class="text-danger">*</span></label>
                                <input type="text" type="text" class="form-control" name="spo2" id="spo2" value="" > 
                            </div>

                            <!-- <div class="form-group col-lg-2 col-sm-12">
                                <label for="sugar_level"> Sugar Level <span class="text-danger">*</span> </label>
                                <input type="text" type="text" class="form-control" name="sugar_level" id="sugar_level" value="" required> 
                            </div> -->

                            <div class="form-group col-lg-3 col-sm-12">
                                <label for="complaints"> Complaints <span class="text-danger">*</span></label>
                                <select class="form-control form-select" name="complaint" id="complaint">
                                     <option value="">Select</option>
                                     <option value="Headache">Headache</option>
                                     <option value="Abdominal Pain">Abdominal Pain</option>
                                     <option value="Palpitations">Palpitations</option>
                                     <option value="Chest Pain">Chest Pain</option>
                                     <option value="Weakness">Weakness</option>
                                     <option value="Cough">Cough</option>
                                     <option value="Shortness of breath">Shortness of breath</option>
                                     <option value="Dizziness">Dizziness</option>
                                     <option value="Fever/chills/sweats">Fever/chills/sweats</option>
                                     <option value="Neck Mass">Neck Mass</option>
                                     <option value="Tender neck">Tender Neck</option>
                                     <option value="Blurred vision">Blurred vision</option>
                                     <option value="Joint pain">Joint pain</option>
                                     <option value="Numbness">Numbness</option>
                                </select>   
                            </div>

                            
                            <div class="form-group col-lg-3 col-sm-12">
                                <label for="Diagnosis"> Diagnosis <span class="text-danger">*</span></label>
                                <select class="form-control form-select" name="Diag" id="Diag">
                                    <option value=""> Select </option>
                                    <option value="Angiocardiography">Angiocardiography</option>
                                    <option value="Angiography">Angiography</option>
                                    <option value="Cerbral Angiography">Cerbral Angiography</option>
                                    <option value="Brain Scanning">Brain Scanning</option>
                                    <option value="Echoencephalography">Echoencephalography</option>
                                    <option value="Magnetoencephalograpgy">Magnetoencephalograpgy</option>
                                    <option value="Pneumoencephalography">Pneumoencephalography</option>
                                    <option value="Cholecystography">Cholecystography</option>
                                    <option value="Ophthalmology">Ophthalmology</option>
                                    <option value="Echocardiography">Echocardiography</option>
                                    <option value="Endoscopic Retrograde Cholangiopancreatoscopy">Endoscopic Retrograde Cholangiopancreatoscopy</option>
                                    <option value="Lung ventilation/perfusion scan">Lung ventilation/perfusion scan</option>
                                    <option value="Magnetic resonance imaging">Magnetic resonance imaging</option>
                                    <option value="Cardiac magnetic resonance imaging">Cardiac magnetic resonance imaging</option>
                                    <option value="Functional magnetic resonance imaging">Functional magnetic resonance imaging</option>
                                </select>
                            </div>

                        
                        <div class="form-group col-lg-3 col-sm-12">
                                <label for="advice"> Advice <span class="text-danger">*</span></label>
                                <input type="text" type="text" class="form-control" name="advice" id="advice" value="" required >
                            </div>

                            
                            <div class="form-group col-lg-3 col-sm-12">
                                <label for="tests requested"> Tests Requested <span class="text-danger">*</span></label>   
                                <select class="form-control form-select" name="tests_requested" id="tests_requested">
                                    <option value="">select</option>
                                    <option value="Complete Blood Count Test">Complete Blood Count Test</option>
                                    <option value="Prothrombin Time Clinical Test">Prothrombin Time Clinical Test</option>
                                    <option value="Basic Metabolic Panel (BMP) Clinical Test">Basic Metabolic Panel (BMP) Clinical Test</option>
                                    <option value="Comprehensive Metabolic Panel (CMP) Clinical Test">Comprehensive Metabolic Panel (CMP) Clinical Test</option>
                                    <option value="Lipid Panel Clinical Test">Lipid Panel Clinical Test</option>
                                    <option value="Liver Panel (LP) Clinical Test">Liver Panel (LP) Clinical Test</option>
                                    <option value="Thyroid Function Test">Thyroid Function Test</option>
                                    <option value="Urinalysis (Urine Test)">Urinalysis (Urine Test)</option>
                                </select>
                            </div>

                            <div class="form-group col-lg-2 col-sm-12">
                                <label for="next visit"> Next Visit <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" name="calendar" id="calendar" value="" required>
                            </div>

                            <div class="form-group col-lg-3 col-sm-12">
                                <label for="doctor name">Doctor Name <span class="text-danger">*</span></label>
                                <input type="text" type="text" class="form-control" name="doctor_name" id="doctor_name" value="" pattern="^([a-zA-Z]{0,}\s[a-zA-Z]{1,}'?-?[a-zA-Z]{0,}\s?([a-zA-Z]{1,})?)" title="Please Enter Valid Doctor Name" required>
                            </div>

                            <div class="form-group col-lg-2 col-sm-12">
                            <label for="Speciality">Speciality<span class="text-danger">*</span></label>   
                                <select class="form-control form-select" name="Spleci" id="Spleci">
                                    <option value="">select</option>
                                    <option value="Speciality">Speciality</option>
                                    <option value="Orthopedics">Orthopedics</option>
                                    <option value="Internal Medicine">Internal Medicine</option>
                                    <option value="Obstetrics and Gynecology">Obstetrics and Gynecology</option>
                                    <option value="Dermatology">Dermatology</option>
                                    <option value="Pediatrics">Pediatrics</option>
                                    <option value="Radiology">Radiology</option>
                                    <option value="General Surgery">General Surgery</option>
                                    <option value="Ophthalmology">Ophthalmology</option>
                                    <option value="Family Medicine">Family Medicine</option>
                                    <option value="Chest Medicine">Chest Medicine</option>
                                    <option value="Anesthesia">Anesthesia</option>
                                    <option value="Pathology">Pathology</option>
                                    <option value="ENT"> ENT</option>
                                </select>
                            </div>

                            <div class="form-group col-lg-2 col-sm-12">
                                <label for="phone no">Phone Number <span class="text-danger">*</span></label>
                                <input type="number" type="number" class="form-control" name="PhoneNumber" id="PhoneNumber" value="" pattern="[0-9]{10}" title="Please Enter Valid Phone Number" required>
                            </div>

                            <div class="form-group col-lg-2 col-sm-12">
                                <label for="email id">Email ID <span class="text-danger">*</span></label>
                                <input type="text" type="text" class="form-control" name="email_id" id="email_id" value="" pattern="[a-z0-9._%+-]+@[?!gmail.com][a-z0-9.-]+\.[a-z]{2,4}$" title="Invalid Email Address" required>
                            </div>

                            <div class="form-group col-lg-2 col-sm-12">
                                <label for="medicine_name"> Medicine <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="medicieneName" id="medicieneName" value="" pattern="^([a-zA-Z]{0,}\s[a-zA-Z]{1,}'?-?[a-zA-Z]{0,}\s?([a-zA-Z]{1,})?)" title=" Invalid Medicine Name" required>
                            </div>
                            <div class="form-group col-lg-2 col-sm-12">
                                <label for="dose_d"> Dose <span class="text-danger">*</span></label>
                                <select class="form-control form-select" name="PatientDose" id="PatientDose" required>
                                    <option value=""> Select </option>
                                    <option value="1-0-0"> 1-0-0 </option>
                                    <option value="0-1-0"> 0-1-0 </option>
                                    <option value="0-0-1"> 0-0-1 </option>
                                    <option value="1-1-0"> 1-1-0 </option>
                                    <option value="1-0-1"> 1-0-1 </option>
                                    <option value="0-1-1"> 0-1-1 </option>
                                    <option value="1-1-1"> 1-1-1 </option>
                                </select>
                            </div>
                            
                            <div class="form-group col-lg-2 col-sm-12">
                                <label for="menu_web_url"> Timing <span class="text-danger">*</span></label>
                                <input type="time" class="form-control" name="timing" id="timing" value="" required>
                            </div>
                            
                            <div class="form-group col-lg-2 col-sm-12">
                                <label for="menu_order"> Duration <span class="text-danger">*</span></label>
                                <input type="text" type="text" class="form-control" name="duration" id="duration" value="" pattern="^([a-zA-Z]{0,}\s[a-zA-Z]{1,}'?-?[a-zA-Z]{0,}\s?([a-zA-Z]{1,})?)" title="Invalid Duration" required>
                            </div>
                            
                             <div class="form-group col-lg-2 col-sm-12">
                                <label for="web_class_name"> Frequency <span class="text-danger">*</span></label>
                                <input type="text" type="text" class="form-control" name="frequency" id="frequency" value="" pattern="^([a-zA-Z]{0,}\s[a-zA-Z]{1,}'?-?[a-zA-Z]{0,}\s?([a-zA-Z]{1,})?)" title="Invalid frequency" required>                               
                            </div>
                            
                            <div class="form-group col-lg-2 col-sm-12">
                                <label for="web_icon">  Note <span class="text-danger">*</span></label>
                                <input type="text" type="text" class="form-control" name="NoteWrite" id="NoteWrite" value="" pattern="^([a-zA-Z]{0,}\s[a-zA-Z]{1,}'?-?[a-zA-Z]{0,}\s?([a-zA-Z]{1,})?)" title="Invalid Note" required>
                            </div>

                            <div class="card-footer text-center">
                        <!-- <button class="btn btn-primary" name="saveData" id="saveData" value=""><i class='fas fa-save'></i> Save</button> -->
                        <button class="btn btn-primary" name="saveData" id="saveData" value="">Submit</button>
                        <!-- <button class="btn btn-primary" name="print" id="print" value=""><i class="fas fa-print"></i> Print</button>
                        <button class="btn btn-primary" name="email" id="email" value=""><i class="fas fa-envelope"></i> Email</button>
                        <button class="btn btn-primary" name="sms" id="sms" value=""><i class="fas fa-sms"></i>  SMS</button> -->

                    </div>
                        </div>
                    </div>

                    <!-- <div class="card-footer text-center">
                        <button class="btn btn-primary" name="saveData" id="saveData" value="">Submit</button>
                    </div> -->
                </form>
            </div>

            <div class="card">
                <div class="card-header"> 
                </div>

                <div class="card-body">
                    <div class="col-12 col-md-12 table-responsive">
                        <table class="table" id="tableemr1" style="width:100%;">
                            <thead class="text-center">
                                <tr>
                                    <th>Id</th>
                                    <th>Patient Name</th>
                                    <th>Phone Number</th>
                                    <th>p_gender</th>
                                    <th>Blood Pressure</th>
                                    <th>Pluse</th>
                                    <th>Height</th>
                                    <th>Weight</th>
                                    <th>Temperature</th>
                                    <th>SPO2</th>
                                    <th>Complaints</th>
                                    <th>Diagnosis</th>
                                    <th>Advice</th>
                                    <th>Test</th>
                                    <th>Next visit</th>
                                    <th>Doctor Name</th>
                                    <th>Speciality</th>
                                    <th>Phone Number</th>
                                    <th>Email ID</th>
                                    <th> Medicine </th>
                                    <th> Dose </th>
                                    <th>Timing</th>
                                    <th> Frequency</th>
                                    <th> Duration </th>
                                    <th> Notes</th>
                                    <th class="action">Action</th>
                                </tr>
                            </thead>
                            <tbody id="prescriptionitems">

                            </tbody>                            
                        </table>
                        
                    </div>

                <form method="POST" id="inputid" action="" enctype="multipart/form-data" class="needs-validation" novalidate="">
                    <div class="card-body">
                        <div class="row">
                            <!-- <div class="card-footer text-center">
                                <button class="btn btn-primary" name="print" id="print" value="">Print</button>
                            </div> -->
                        </div>
                    </div>

                </form>
                
                </div>

            </div>
        </div>
        

        <form action="" method="POST" id="deleteFormid">
            <input type="hidden" name="deleteiD" id="deleteiD" value="" /> 
        </form> 

            </div>
        </div>
        
    </section>

</div>

<?php require_once("ajax/footer.php") ?>

<script>

    $("document").ready(function() {
        Getprescriptionemr();
    });

    function Getprescriptionemr() {
        $.ajax({
            url: 'ajax/prescription_emr/getprescription.php',
            type: 'GET',
            success: function(data) {
                if(data) {
                    $("#prescriptionitems").html(data);
                    document.getElementById("formid").reset();
                    $("#tableemr1").dataTable().destroy();
                    $("#tableemr1").dataTable({
                        dom: 'Bfrtip',
                        buttons: [
                            'copy', 'csv', 'excel', 'pdf', 'print'
                        ]
                    });
                }
            },
            error: function(err)  {
                console.log(err);
            }
        });
    }

    $("#formid").submit(function(){
    //    alert(1);
        var id = $("#id").val();
        var patient_name = $("#patient_name").val();
        var ph_number = $("#ph_number").val();
        var p_gender = $("#p_gender").val();
        var blood_pressure = $("#b_pressure").val();
        var pluse = $("#pluse").val();
        var height = $("#height").val();
        var weight = $("#weight").val();
        var temperature = $("#temperature").val();
        var spo2 = $("#spo2").val();
        var complaint = $("#complaint").val();
        var Diagnosis = $("#Diag").val();
        var advice = $("#advice").val();
        var tests_requested = $("#tests_requested").val();
        var next_vist = $("#calendar").val();
        var doctor_name = $("#doctor_name").val();
        var speciality = $("#Spleci").val();
        var phone_number = $("#PhoneNumber").val();
        var email_id = $("#email_id").val();
        var medicine_name = $("#medicieneName").val();
        var dose = $("#PatientDose").val();
        var timing = $("#timing").val();
        var duration = $("#duration").val();
        var frequency = $("#frequency").val();
        var note = $("#NoteWrite").val();

        if(blood_pressure != "" && pluse != "" && height != "" ) {
            // alert(2);
            event.preventDefault();
            $.ajax({
                url: 'ajax/prescription_emr/insertprescription.php',
                type: 'POST',
                data: {
                    'id':id,
                    'patient_name':patient_name,
                    'ph_number':ph_number,
                    'p_gender':p_gender,
                    'b_pressure': blood_pressure,
                    'pluse': pluse,
                    'height': height,
                    'weight':weight,
                    'temperature':temperature,
                    'spo2':spo2,
                    'complaint':complaint,
                    'Diag':Diagnosis,
                    'advice':advice,
                    'tests_requested':tests_requested,
                    'calendar':next_vist,
                    'doctor_name':doctor_name,
                    'Spleci':speciality,
                    'PhoneNumber':phone_number,
                    'email_id':email_id,
                    'medicineName':medicine_name,
                    'PatientDose':dose,
                    'timing':timing,
                    'duration':duration,
                    'frequency':frequency,
                    'NoteWrite':note
                },
                success: function(data) {
                    // alert(3);
                    // console.log(data);
                    // return;
                    if(data == 1) {
                        swal('', ' Added Successfully', 'success');
                        Getprescriptionemr();
                        // $('#formid').load('prescription_emr.php');
                    } else if(data == 2) {
                        swal('', ' Updated Successfully', 'success');
                        Getprescriptionemr();
                    } else {
                        swal('','Error occured. Please try again', 'error')
                    }
                },
                error: function(err)  {
                    // alert(4);
                    console.log(err);
                }
            });
        }

    })

function editprescriptionemr(id,patient_name,ph_number,p_gender,blood_pressure, pluse, height, weight, temperature, spo2, complaint, Diagnosis, advice, tests_requested, next_vist, doctor_name, speciality, phone_number, email_id, medicine_name, dose, timing, duration, frequency, note) {
        $("#id").val(id);
        $("#patient_name").val(patient_name);
        $("#ph_number").val(ph_number);
        $("#p_gender").val(p_gender);
        $("#b_pressure").val(blood_pressure);
        $("#pluse").val(pluse);
        $("#height").val(height);
        $("#weight").val(weight);
        $("#temperature").val(temperature);
        $("#spo2").val(spo2);
        $("#complaint").val(complaint);
        $("#Diag").val(Diagnosis);
        $("#advice").val(advice);
        $("#tests_requested").val(tests_requested);
        $("#calendar").val(next_vist);
        $("#doctor_name").val(doctor_name);
        $("#Spleci").val(speciality);
        $("#PhoneNumber").val(phone_number);
        $("#email_id").val(email_id);
        $("#medicieneName").val(medicine_name);
        $("#PatientDose").val(dose);
        $("#timing").val(timing);
        $("#duration").val(duration);
        $("#frequency").val(frequency);
        $("#NoteWrite").val(note);
    }

function deleteprescriptionemr(id, blood_pressure) {
        swal({
            title: "Are you sure?",
            text: "Do you wish to delete Prescription EMR List!",
            icon: "warning",
            buttons: true,
            dangerMode: true,
        }).then((willDelete) => {
            if (willDelete) {
                $.ajax({
                    url: 'ajax/prescription_emr/delete.php',
                    type: 'POST',
                    data: {
                        'id': id
                    },
                    success: function(data) {
                        if(data == 1) {
                            swal(' Deleted Successfully', 'success');
                            Getprescriptionemr();
                        } else {
                            swal('','Error occured. Please try again', 'error')
                        }
                    },
                    error: function(err)  {
                        console.log(err);
                    }
                });
                
                $('#deleteid').val(id);
                swal('',' Deleted Successfully', 'success').then((result) => {
                    $('#deleteFormid').submit();
                });
            }
        });
    }
</script>


<script>

// const pattern = /^\d{2,3}\/\d{2,3}\s*mmHg$/;
// const bloodPressure = document.getElementById("b_pressure").value;
// if (!pattern.test(bloodPressure)) {
//   alert("Please enter a valid blood pressure reading in the format of systolic/diastolic mmHg.");
// }

// function IsNumeric(input) {
// 	var RE = /^-{0,1}\d*\.{0,1}\d+$/;
// }

// function CheckDecimal(inputtxt) 
// { 
// var decimal=  /^[-+]?[0-9]+\.[0-9]+$/; 
// if(inputtxt.value.match(decimal)) 
// { 
// alert('Correct, try another...')
// return true;
// }
// else
// { 
// alert('Wrong...!')
// return false;
// }
// } 
</script>
