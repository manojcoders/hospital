<?php
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];

// if(isset($_POST['submit'])) {
    
//     $appoint_register_id =  $_POST['appoint_register_id1'];

//     $GetData=mysqli_query($conn, "SELECT images,test_id FROM prescripition WHERE status='1' AND appoint_register_id='$appoint_register_id'") or die(mysqli_error($conn));
//     $resData=mysqli_fetch_object($GetData);

//     $images = explode(",", $resData->images);


//     $file_names = $_FILES["uploadfile"]["name"];

//     $name = json_encode($file_names);

//     $absolute_destination = "TestReportsFiles/";

//     $i = count($images);

//     for ($img = 0; $img < count($file_names); $img++) {
//         $ext = explode('.', $file_names[$img]);
//         $file_name = $appoint_register_id . "_" . $i++ . "." . $ext[1];
//         $extension = end(explode(".", $file_name));
//         if($extension){
//             $file_url = $file_name ;
//         }else{
//             $file_url = ''; 
//         }
        
//         move_uploaded_file($_FILES["uploadfile"]["tmp_name"][$img], $absolute_destination . $file_url);
//         array_push($images, $file_name);
//     }

//     $file_data_str = implode(',', $file_data);

//     $imgudtqry = mysqli_query($conn, "UPDATE prescripition SET images = '$file_data_str' WHERE status='1' AND appoint_register_id='$appoint_register_id'") or die(mysqli_error($conn));
//     if($imgudtqry) {
//         echo "sussfully";
//     }
// }


?>

<style>
    .reportsFile{
        width: 150px;
        height: 150px;  
        margin-left: 20px;
    }
    .viewReports{
        margin-left: 60px;
        margin-top: 25px;
    }
    .reportsFile{
        overflow: hidden;
        height: 187px;
    }
</style>

<div class="row border-bottom  border-primary">
    <div class="form-group col-lg-6 col-sm-12 border_name" style="padding:40px">
        <?php

            $patient_name=$_POST['patient_name'];
            $patient_number=$_POST['patient_number'];
            $appoint_unicode=$_POST['appoint_unicode'];
            $appoint_register_id=$_POST['appoint_register_id'];
            $org_id=$_POST['org_id'];



            if($SessionUserId=="1"){
                // echo "SELECT * FROM prescripition WHERE status='1' AND patient_name='$patient_name' AND appoint_register_id='$appoint_register_id' AND patient_uid='$appoint_unicode' AND org_id='$org_id'";
                $getPrescriptionData=mysqli_query($conn, "SELECT * FROM prescripition WHERE status='1' AND patient_name='$patient_name' AND appoint_register_id='$appoint_register_id' AND patient_uid='$appoint_unicode' AND org_id='$org_id'") or die(mysqli_error($conn));
            } else{
                $getPrescriptionData=mysqli_query($conn, "SELECT * FROM prescripition WHERE status='1' AND appoint_register_id='$appoint_register_id' AND patient_uid='$appoint_unicode' AND org_id='$SessionOrgId'") or die(mysqli_error($conn));
            }
                $resPrescriptionData=mysqli_fetch_object($getPrescriptionData);

                $getAppointmentData=mysqli_query($conn,"SELECT * FROM appointment_online WHERE appoint_unicode='$resPrescriptionData->patient_uid' AND appoint_register_id='$resPrescriptionData->appoint_register_id' AND org_id='$resPrescriptionData->org_id'") or die(mysqli_error($conn));

                $resAppointmentData=mysqli_fetch_object($getAppointmentData);

                $getDoctorTime= mysqli_query($conn, "SELECT * FROM doctors_time_slot WHERE doctors_time_id='$resAppointmentData->doctor_name' AND org_id='$resAppointmentData->org_id'") or die(mysqli_error($conn));

                $resDoctorID=mysqli_fetch_object($getDoctorTime);

                $getDoctorName=mysqli_query($conn,"SELECT * FROM doctors WHERE doc_id='$resAppointmentData->doctor_name' AND org_id='$resAppointmentData->org_id'") or die(mysqli_error($conn));
                $resDoctorName=mysqli_fetch_object($getDoctorName);

                $getOrganizationAddress=mysqli_query($conn,"SELECT * FROM organization WHERE org_id='$resPrescriptionData->org_id'") or die(mysqli_error($conn));

                $resOrganizationAddress=mysqli_fetch_object($getOrganizationAddress);

        ?>
        <div class="form-group col-lg-10 col-sm-12" style="padding-left:100px">
            <h3 class="text-left"><b> DR. <?= $resDoctorName->doctor_name ?></b></h3>
            <!-- <h4><?= $resOrganizationAddress->address ?></h4> -->
        </div>  
    </div>
    <div class="form-group col-lg-6 col-sm-12" style="padding-left:100px">
        <h1>
            <b>LOGO</b>
        </h1>
    </div>
</div> 

<div class="" style="padding-top: 20px ;">
    <p><b>Appointment ID:- </b><?= $appoint_register_id ?></p>
    <p> 
        <span style="padding-right: 50px;"><b>Patient Name:-</b> <?= $resAppointmentData->patient_name; ?></span>
        <span style="padding-right: 70px;"><b>Patient ID:-</b> <?= $resPrescriptionData->patient_uid; ?></span>
        <span style="padding-right: 70px;"><b>Gender:-</b> <?= $resPrescriptionData->gender; ?></span> 
        <span style="padding-right: 70px;"><b>Age:-</b> <?= $resPrescriptionData->age; ?></span>
        <span style="padding-right: 60px;"><b>Date:-</b> <?= $resAppointmentData->appoint_date; ?></span>
        <span ><b>Ph.No:-</b> <?= $resAppointmentData->mobile_number; ?></span>
    </p>
</div>

<div class="row border-bottom">
    <table class="table" style="width: 100%;">
        <thead class="text-center">
            <tr>
                <th>S.No</th>
                <th>Medicine Name</th>
                <th>Dosage</th>
                <th>In Take Period</th>
                <th>Frequency</th>
                <th>Quantity</th>
                <th>Duration</th>
            </tr>
        </thead>
        <tbody class="text-center">
            <?php
                $i=1;

                    $getPresMedicines=mysqli_query($conn, "SELECT * FROM prescription_medicines  WHERE status='1' AND  prescription_id='$resPrescriptionData->prescription_id'") or die(mysqli_error($conn));

                    while($resPresMedic = mysqli_fetch_object($getPresMedicines)){

                        $getMedicine=mysqli_query($conn, "SELECT medicine_name FROM medicines WHERE medicine_id='$resPresMedic->medicine_id'") or die(mysqli_error($conn));
                        $res1=mysqli_fetch_object($getMedicine);
                        $MedicineName=$res1->medicine_name;

                        $getDosage= mysqli_query($conn,"SELECT dosages FROM  dosage WHERE dosage_id='$resPresMedic->dosage_id'") or die(mysqli_error($conn));
                        $res2=mysqli_fetch_object($getDosage);
                        $dosageName=$res2->dosages;

                        $gettime_ids = $resPresMedic->intake_id; 
                        $gettime_id_array = array_map('intval', explode(',', $gettime_ids));
                        $gettime_id_string = "'" . implode("','", $gettime_id_array) . "'";
                        $intake = "SELECT * FROM in_take_period WHERE intake_id IN ($gettime_id_string)";
                        $gettime = mysqli_query($conn, $intake) or die(mysqli_error($conn));

                        $getFrequency= mysqli_query($conn,"SELECT freq_name FROM  frequency WHERE freq_id='$resPresMedic->frequency_ids'") or die(mysqli_error($conn));
                        $res4=mysqli_fetch_object($getFrequency);
                        $freq_name=$res4->freq_name;

            ?>

            <tr>
                <td><?= $i++?></td>
                <td><?= $MedicineName?></td>
                <td><?= $dosageName?></td>
                <td>
                    <?php
                    $intake = array();

                    if (mysqli_num_rows($gettime) > 0) {
                        while ($res7 = mysqli_fetch_object($gettime)) {
                            $intake[] = $res7->intake_name;
                        }
                        $doctorName_string = implode(',', $intake);
                    } else {
                        echo "<p>No tests found for these test IDs.</p>";
                    }
                    ?> 
                    <?php  echo $doctorName_string ; ?>
                </td>
                <td><?= $freq_name?></td>
                <td><?= $resPresMedic->quantity?></td>
                <td><?= $resPresMedic->duration?></td>
            </tr>
                    
            <?php
            }
            ?>

        </tbody>
    </table>

    <h6 class="mt-3 mb-3"><b>TESTS</b></h6>
    <form action="" method="POST" enctype="multipart/form-data" id="MyForm">
    <input type="hidden" name="appoint_register_id1" id="appoint_register_id1" value="<?= $appoint_register_id ?>" />
        <div  iv class="row">
            <?php

                $getPresMedicines=mysqli_query($conn, "SELECT * FROM prescription_medicines  WHERE status='1' AND  prescription_id='$resPrescriptionData->prescription_id'") or die(mysqli_error($conn));
                $resPresMedic = mysqli_fetch_object($getPresMedicines);

                $getPres= mysqli_query($conn,"SELECT * FROM  prescripition WHERE prescription_id='$resPresMedic->prescription_id'") or die(mysqli_error($conn));
                $res5=mysqli_fetch_object($getPres);
                $image=$res5->images;


                $getTests=mysqli_query($conn,"SELECT * FROM  tests WHERE test_id='$res5->test_id'") or die(mysqli_error($conn));
                $res6=mysqli_fetch_object($getTests);
                $test=$res6->test_name;

                $test_ids = $res5->test_id; 

                $test_id_array = array_map('intval', explode(',', $test_ids));
                $test_id_string = "'" . implode("','", $test_id_array) . "'";
                $query = "SELECT * FROM tests WHERE test_id IN ($test_id_string)";

                $getTests = mysqli_query($conn, $query) or die(mysqli_error($conn));

                $i=1;
                ?>
            <div class="col-3 mb-3 mt-3">
                <?php
                if (mysqli_num_rows($getTests) > 0) {
                    while ($res6 = mysqli_fetch_object($getTests)) {
                        $testId = $res6->test_id;
                        $Test = $res6->test_name;

                ?>
            
                <p><?= $Test ?></p>
                <!-- <input type="file" name="uploadfile[]" id="uploadfile" value=""/> -->
                <?php
                    }
                } else {
                    echo "<p>No tests found for these test IDs.</p>";
                }
                ?>
                <input type="file" name="uploadfile[]" id="uploadfile" value="" multiple/>
            </div>

        </div> 
        <div class="row">
            <div class="col-12 mb-5 mt-5" style="text-align: center;">
                <input type="submit" class="btn btn-primary" name="submit" id="submit" value="UpLoad" />
            </div>
        </div>
        <div  iv class="row">   
            <?php
            $i = 0;
                $appoint_register_id=$_POST['appoint_register_id'];
                $appoint_unicode=$_POST['appoint_unicode'];
                if($SessionUserId=="1"){
                    $getPres = mysqli_query($conn, "SELECT images FROM prescripition WHERE appoint_register_id='$appoint_register_id' AND patient_uid='$appoint_unicode' AND org_id='$org_id'") or die(mysqli_error($conn));
                } else{
                    $getPres = mysqli_query($conn, "SELECT images FROM prescripition WHERE appoint_register_id='$appoint_register_id' AND patient_uid='$appoint_unicode' AND org_id='$SessionOrgId'") or die(mysqli_error($conn));
                }

                $res8 = mysqli_fetch_object($getPres);

                $images = explode(',', $res8->images);

                foreach ($images as $image) {
                    if (!empty($image)) {
            ?>
            
            <div class="col-3 mb-3 mt-5">
                <p><?php $i++ ?></p>
                <embed src="<?php echo $ipdomain . 'TestReportsFiles/' . $image; ?>" alt="" class="reportsFile">
                <a class="btn btn-secondary viewReports" href="<?php echo $ipdomain . 'TestReportsFiles/' . $image; ?>" target="_blank">Preview</a>
            </div>
            <?php
                    }
                }
            ?>
        </div>
    </form>

    <div class="" style="padding-top:0px">
        <h5><?= $resPresMedic->address ?></h5>
        <div class="card-footer text-center" style=" height: 20px">
            <!-- <span>END</span> -->
        <div>
    </div>
</div>





<script>

$(document).ready(function() {
    let imgElement = $('.reportsFile')[0];

    
    let canvas = document.createElement('canvas');
    let ctx = canvas.getContext('2d');
    canvas.width = imgElement.width;
    canvas.height = imgElement.height;
    ctx.drawImage(imgElement, 0, 0);
    let imgData = canvas.toDataURL('image/jpeg', 1.0);

   
    let pdf = new jsPDF('p', 'mm', 'a4'); 
    pdf.addImage(imgData, 'JPEG', 10, 10, 180, 180 * (imgElement.height / imgElement.width));
    pdf.save('sample.pdf');
});



// $("#MyForm").submit(function (event) {
//     event.preventDefault();

//     var form = document.getElementById('MyForm');
//     var appoint_register_id = document.getElementById('appoint_register_id1').value;
//     var fileSelect = document.getElementById('uploadfile');
//     var files = fileSelect.files;

//     var allowedFormats = ['image/png', 'image/jpeg', 'application/pdf'];

//     var formData = new FormData(form);
//     formData.append('appoint_register_id1', appoint_register_id);

//     for (var i = 0; i < files.length; i++) {
//         var file = files[i];
//         if (allowedFormats.indexOf(file.type) === -1) {
//             swal('', 'Invalid file format for ' + file.name + '. Allowed formats: PNG, JPEG, PDF.', 'warning');
//             return;
//         }
//     }
    
//     var xhr = new XMLHttpRequest();

//     xhr.open('POST', 'ajax/TestReports/update.php', true);

//     xhr.onload = function (response) {
//         console.log(xhr.response);
//         if (xhr.status === 200) {
//             CheckNewEdit = true;
//             console.log(xhr);
//         }
//         if (xhr.response == 2) {
//             swal('', 'Updated Successfully', 'success');
//             $('#MyForm')[0].reset();
//         }else if (xhr.response == 3) {
//             swal('', 'Please select a file before Upload.', 'warning');
//         }
//     };
//     xhr.send(formData);
// });

    $('#MyForm').submit(function(){
        event.preventDefault();
        var form_data = new FormData();

        /* Read selected files */
        var appoint_register_id = document.getElementById('appoint_register_id1').value;
        
        form_data.append('appoint_register_id1', appoint_register_id);

        var totalfiles = document.getElementById('uploadfile').files.length;
        alert(totalfiles);
        for (var index = 0; index < totalfiles; index++) {
            form_data.append("uploadfile[]", document.getElementById('uploadfile').files[index]);
        }

        /* AJAX request */
        // $.ajax({
        //     url: 'ajax/TestReports/update.php', 
        //     type: 'post',
        //     data: form_data,
        //     dataType: 'json',
        //     contentType: false,
        //     processData: false,
        //     success: function (response) {
        //         console.log(response);
        //     },
        //     error: function(err) {
        //         console.log(err);
        //     }
        // });

        var xhr = new XMLHttpRequest();

        xhr.open('POST', 'ajax/TestReports/update.php', true);

        xhr.onload = function (response) {
            console.log(xhr.response);
            if (xhr.status === 200) {
                CheckNewEdit = true;
                console.log(xhr.response);
            }
            if (xhr.response == 2) {
                swal('', 'Updated Successfully', 'success');
                $('#MyForm')[0].reset();
            }else if (xhr.response == 3) {
                swal('', 'Please select a file before Upload.', 'warning');
            }
        };
        xhr.send(form_data);

    });


</script>



