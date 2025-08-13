<?php
require_once("ajax/header.php");
// $prescription_id = $_POST['prescription_id'];
?>

<!-- Main Content -->
<div class="main-content">
    
        <ul class="breadcrumb breadcrumb-style ">
            <li class="breadcrumb-item">
                <h4 class="page-title m-b-0">Dashboard</h4>
            </li>
            <li class="breadcrumb-item active">Patient Report</li>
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
                    <h4>Patient Reports</h4>
                </div>
                        
                    <form method="POST" id="patientFormId" action="" enctype="multipart/form-data" class="needs-validation" novalidate="">
                        <input type="hidden" name="patient_uid" id="patient_uid" value="" >
                        <div class="card-body"> 
                         <div class="row">
                         <div class="form-group col-lg-3 col-sm-12" style="margin-top: -8px;">
                                <label for="patientId">Patients <span id="patient" class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="text" class="form-control" id="searchPatient" placeholder="Search patient">
                                    <button class="btn btn-outline-secondary" type="button" onclick="filterPatients()">Search</button>
                                </div>
                                <select class="form-select patient mt-2" id="patientSelect" name="patient" onchange="getPatientDetails(this.value);">
                                    <option value="disabled">Select Patient</option>
                                    <?php
                                    $getMenus = mysqli_query($conn,"SELECT * FROM appointment_online WHERE appoint_status='1'") or die(mysqli_error($conn));
                                    while ($resMenus = mysqli_fetch_object($getMenus)) {
                                    ?>
                                        <option value="<?=$resMenus->appoint_unicode?>"> <?=$resMenus->patient_name?> </option>
                                    <?php
                                    }
                                    ?>
                                </select>
                            </div>

                            <!-- <div class="form-group col-lg-3 col-sm-12">
                            <label>Phone Number<span class="text-danger">*</span> </label>
                            <input type ="text" class="form-control" name="phoneNumber" id="phoneNumber" value=" ">          
                               
                            </div>
                            <div class="form-group col-lg-3 col-sm-12">
                            <label>Patient Unicode<span class="text-danger">*</span> </label>
                            <input type ="text" class="form-control" name="PatientUnicode" id="PatientUnicode" value=" ">          
                               
                            </div> -->
                            </div>
                        </div>  
                </form>
            </div>
            <div class="card">
                <div class="card-header">
                    <h4>Patient All Reports</h4>
                </div>

                <div class="card-body" id="showData">
                    <div class="col-12 col-md-12 table-responsive">
                         <!-- View Data -->
                    </div>
                </div>
            </div>
      </div>
</div>

   

<?php require_once("ajax/footer.php") ?>

<script>



$(document).ready(function(){
});

function getPatientDetails(patient_uid) {
    $.ajax({
        url:'ajax/patientallreports/patientget.php',
        type:'POST',
        data:{
            patient_uid:patient_uid
        },
        success:function(data){
        console.log(data);
        if(data) {
            $("#showData").html(data);
        }
        },
    })
}
function filterPatients() {
    var input, filter, select, options, i, option;
    input = document.getElementById("searchPatient");
    filter = input.value.toUpperCase();
    select = document.getElementById("patientSelect");
    options = select.getElementsByTagName("option");

    for (i = 0; i < options.length; i++) {
        option = options[i];
        if (option.innerHTML.toUpperCase().indexOf(filter) > -1) {
            option.style.display = "";
        } else {
            option.style.display = "none";
        }
    }
}

</script>