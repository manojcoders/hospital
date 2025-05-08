<?php
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];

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
    .file-preview {
    margin-bottom: 20px;
    border: 1px solid #ccc;
    padding: 10px;
    display: inline-block;
}    

  .file-preview {
    border: 1px solid #ccc;
    padding: 10px;
    border-radius: 10px;
    text-align: center;
    max-width: 200px;
    position: relative;
    min-height: 260px;
    background-color: #f9f9f9;
  }
  .pages {
  max-width: 700vw;       /* Fixed typo in property name */
  margin-left: 200px;   
  margin-right: 200px;    /* Adds left margin */
  /* display: flex;          Required for justify-content to work */
  /* justify-content: center; Centers the content horizontally */
}
.table {
    width: 100%;
    border-collapse: collapse;
    border-spacing: 0;
    margin-bottom: 20px;
  }

  table th,
  table td {
    text-align: left;
  }

  table th {
    padding: 5px 20px;
    color: #5D6975;
    border-bottom: 1px solid #C1CED9;
    white-space: nowrap;        
    font-weight: normal;
  }

  table .service,
  table .desc {
    text-align: left;
  }

  table td {
    padding: 20px;
    text-align: left;
  }

  table td.service,
  table td.desc {
    vertical-align: top;
  }

  table td.unit,
  table td.qty,
  table td.total {
    font-size: 1.2em;
    text-align: center;
  }

  table td.grand {
    border-top: 1px solid #5D6975;
  }

  .center-vertically {
    vertical-align: middle;
  }
  .text{
    margin-right: 600px
  }
  
</style>

<div class="pages">
<div class="row border-bottom  border-primary">
    <div class="form-group col-lg-6 col-sm-12 border_name" style="padding:40px">
    <?php

        $patient_name = $_POST['patient_name'];
        $patient_number = $_POST['patient_number'];
        $appoint_unicode = $_POST['appoint_unicode'];
        $appoint_register_id = $_POST['appoint_register_id'];
        $org_id = $_POST['org_id'];

            if ($SessionUserId == "1") {
                $query = "SELECT * FROM prescripition WHERE status='1' AND patient_name='$patient_name'AND appoint_register_id='$appoint_register_id' AND patient_uid='$appoint_unicode' AND org_id='$org_id'ORDER BY prescription_id DESC LIMIT 1";
            } else {
                $query = "SELECT * FROM prescripition WHERE status='1' AND appoint_register_id='$appoint_register_id'AND patient_uid='$appoint_unicode'AND org_id='$SessionOrgId'ORDER BY prescription_id DESC LIMIT 1";
            }

            $getPrescriptionData = mysqli_query($conn, $query) or die(mysqli_error($conn));
            $resPrescriptionData = mysqli_fetch_object($getPrescriptionData);

            if ($resPrescriptionData) {
                if (!is_array($resPrescriptionData->test_id)) {
                    $resPrescriptionData->test_id = json_decode($resPrescriptionData->test_id);
                }
                    $getAppointmentData = mysqli_query($conn, "SELECT * FROM appointment_online 
                        WHERE appoint_unicode = '{$resPrescriptionData->patient_uid}' 
                        AND appoint_register_id = '{$resPrescriptionData->appoint_register_id}' 
                        AND org_id = '{$resPrescriptionData->org_id}'") or die(mysqli_error($conn));
                    $resAppointmentData = mysqli_fetch_object($getAppointmentData);

                    $getDoctorTime = mysqli_query($conn, "SELECT * FROM doctors_time_slot 
                        WHERE doctors_time_id = '{$resAppointmentData->doctor_name}' 
                        AND org_id = '{$resAppointmentData->org_id}'") or die(mysqli_error($conn));
                    $resDoctorID = mysqli_fetch_object($getDoctorTime);

                    $getDoctorName = mysqli_query($conn, "SELECT * FROM doctors 
                        WHERE doc_id = '{$resAppointmentData->doctor_name}' 
                        AND org_id = '{$resAppointmentData->org_id}'") or die(mysqli_error($conn));
                    $resDoctorName = mysqli_fetch_object($getDoctorName);

                    $getOrganizationAddress = mysqli_query($conn, "SELECT * FROM organization 
                        WHERE org_id = '{$resPrescriptionData->org_id}'") or die(mysqli_error($conn));
                    $resOrganizationAddress = mysqli_fetch_object($getOrganizationAddress);

                    // echo $resOrganizationAddress->address;

                } else {
                    echo json_encode(['error' => 'No prescription data found.']);
                    exit;
                }
                ?>

        </div>
        </div>
        <div class="row">
        <div class="col-sm-12 col-lg-6">
    <?php
            $SessionUserId = $_SESSION['security_id'];
            $SessionRoleId = $_SESSION['role_id'];
            $SessionOrgId = $_SESSION['org_id'];
            $uploadDir = __DIR__ . '/../../organisation_images/';
            if ($SessionOrgId != "0") {
                $getLogoQuery = "SELECT logo FROM organization WHERE org_id = '$SessionOrgId' AND status = '1'";
                $result = mysqli_query($conn, $getLogoQuery);
                
                if ($result) {
                    $org = mysqli_fetch_assoc($result);
                    $logoFileName = $org['logo']; 
                    if (!empty($logoFileName) && file_exists($uploadDir . $logoFileName)) {
                        echo '<img alt="Organization Logo" src="organisation_images/' . $logoFileName . '" style="margin-top: 20px;">';
                    } else {
                        echo '<img alt="Organization Logo" src="img/org.jpg" style="margin-top: 20px; width: 100px; margin-right: 20px;">';
                    }
                } else {
                    echo '<img alt="Organization Logo" src="img/org.jpg" style="margin-top: 20px; width: 100px; margin-right: 20px;">';
                }
            } else {
                echo '<img alt="Organization Logo" src="img/org.jpg" style="margin-top: 20px;width: 100px; margin-right: 20px;">';
            }
            ?>
    </div>
        <div class="col-sm-12 col-lg-6">
            <h3><b> DR. <?= $resDoctorName->doctor_name ?></b></h3>
            <span><?= $resOrganizationAddress->address ?></span>
        </div>  
    </div>

    <p class="mt-4"><b>Appointment ID:</b> <?= $appoint_register_id ?></p>
    <div class="row mt-5">
    <div class="col-4">
    <p><b>Patient Name:</b> <?= $resAppointmentData->patient_name; ?></p>
    </div>
    <div class="col-4">
    <p><b>Patient ID:</b> <?= $resPrescriptionData->patient_uid; ?></p>
    </div>
    <div class="col-4">
    <p><b>Gender:</b> <?= $resPrescriptionData->gender; ?></p>
    </div>
</div>

<div class="row">
    <div class="col-4">
    <p><b>Age:</b> <?= $resPrescriptionData->age; ?></p>
    </div>
    <div class="col-4">
    <p><b>Date:</b> <?= $resAppointmentData->appoint_date; ?></p>
    </div>
    <div class="col-4">
    <p><b>Ph. No:</b> <?= $resAppointmentData->mobile_number; ?></p>
    </div>
</div>




<div class="row border-bottom">
<table style="width: 100%;">
    <thead class="text-center" style="justify-content: center;">
        <tr>
            <th class="service"><b>S.No</b></th>
            <th class="desc"><b>Date</b></th>
            <th><b>Test</b></th>
            <th><b>Gst</b></th>
            <th><b>Actual Amount</b></th>
            <th><b>Billed Amount</b></th>
        </tr>
    </thead>
    <tbody class="text-center">
      <?php
            $appoint_register_id = intval($appoint_register_id); // sanitize

            $gettestgroup = mysqli_query($conn, "SELECT * FROM test_group WHERE test_group_id='$appoint_register_id'");
            $restest = mysqli_fetch_object($gettestgroup);                
            // Safely decode test_id
            $test_data_array = is_array($resPrescriptionData->test_id) ? $resPrescriptionData->test_id : json_decode($resPrescriptionData->test_id);

            $test_id_array = [];
            if ($test_data_array && is_array($test_data_array)) {
            foreach ($test_data_array as $test_obj) {
            if (isset($test_obj->test_id)) {
            $test_id_array[] = intval($test_obj->test_id);
                }
            }
        }

          if (!empty($test_id_array)) {
             $test_id_array = array_map('intval', $test_id_array); // ensure integers
             $test_id_string = implode(",", $test_id_array);

             $gettests = mysqli_query($conn, "SELECT * FROM tests WHERE test_id IN ($test_id_string)") or die(mysqli_error($conn));

                if (mysqli_num_rows($gettests) > 0) {
                    $actual_total = 0;
                    $final_total = 0;
                    $i = 1;
                    while ($res6 = mysqli_fetch_object($gettests)) {
                        $test_id = $res6->test_id;
                        $test = $res6->test_name;
                        $testgst = $res6->test_gst;

                        $matched_test_obj = null;
                        foreach ($test_data_array as $test_obj) {
                            if ($test_obj->test_id == $test_id) {
                                $matched_test_obj = $test_obj;
                                break;
                            }
                        }

                        $standard_price = $matched_test_obj->standard_price ?? 0;
                        $doctor_price = $matched_test_obj->doctor_price ?? 0;

                        $actual_total += $standard_price;
                        $final_total += $doctor_price;

                        // You can now print or process the test data here

            ?>

        <tr>
            <td><?= $i++; ?></td>
            <td><?= date('d-m-Y h:i:s A', strtotime($resPrescriptionData->create_date)) ?></td>
            <td><?= $test ?></td>
            <td><?= $testgst ?>%</td>
            <td class="center-vertically">Rs. <?= number_format($standard_price, 2, '.', '') ?> /-</td>
            <td class="center-vertically">Rs. <?= number_format($doctor_price, 2, '.', '') ?> /-</td>
        </tr>
        <?php
                }
        ?>
        <!-- Sub Total Row -->
        <tr>
            <td colspan="4"><b>Sub Total</b></td>
            <td>
                <?php if ($actual_total != $final_total) : ?>
                    <span style="text-decoration: line-through; color: #888;">
                        Rs <?= number_format($actual_total, 2, '.', '') ?> /-
                    </span>
                <?php else : ?>
                    <span>
                        Rs <?= number_format($actual_total, 2, '.', '') ?> /-
                    </span>
                <?php endif; ?>
            </td>
            <td>
                <span style="font-weight: bold;">
                    Rs <?= number_format($final_total, 2, '.', '') ?> /-
                </span>
            </td>
        </tr>
        <?php
            } else {
                echo "<tr><td colspan='6'>No tests found for these test IDs.</td></tr>";
            }
        } else {
            echo "<tr><td colspan='6'>Invalid test ID data.</td></tr>";
        }
        ?>
    </tbody>
</table>
<hr>

<!-- Amount in Words and Total Section -->
<table>
    <tbody>
        <tr>
            <td><b>In Words:</b></td>
            <td><?= convertNumber($final_total); ?></td>
            <td><b>Total Amount:</b></td>
            <td>
                <span style="font-weight: bold;font-size: 15px;">
                    Rs <?= number_format($final_total, 2, '.', '') ?> /-
                </span>
            </td>
        </tr>
    </tbody>
</table>

</div>
</div>

<div class="row mt-5">
    <div class="col-sm-12">
        <div style="display: flex; flex-wrap: nowrap;overflow-x: auto;gap: 15px; padding: 15px;">
            <?php
            $appoint_register_id = $_POST['appoint_register_id'];
            $appoint_unicode = $_POST['appoint_unicode'] ;
            $org_id = $_POST['org_id'];

            $allImages = [];

            if (!empty($appoint_register_id) && !empty($appoint_unicode)) {
                if ($SessionUserId == "1") {
                    $getPres = mysqli_query($conn, "SELECT images FROM prescripition WHERE appoint_register_id='$appoint_register_id' AND patient_uid='$appoint_unicode' AND org_id='$org_id'") or die(mysqli_error($conn));
                } else {
                    $getPres = mysqli_query($conn, "SELECT images FROM prescripition WHERE appoint_register_id='$appoint_register_id' AND patient_uid='$appoint_unicode' AND org_id='$SessionOrgId'") or die(mysqli_error($conn));
                }

                while ($row = mysqli_fetch_assoc($getPres)) {
                    $imageList = explode(',', $row['images']);
                    foreach ($imageList as $img) {
                        $trimmed = trim($img);
                        if (!empty($trimmed)) {
                            $allImages[] = $trimmed;
                        }
                    }
                }
            }

            $allImages = array_unique($allImages);

            foreach ($allImages as $file) {
                $filePath = "ajax/Testimages/" . htmlspecialchars($file);
                $fileExt = strtolower(pathinfo($file, PATHINFO_EXTENSION));

                echo '<div style="min-width: 180px;max-width: 180px; height: 180px; border: 1px solid #ccc; border-radius: 10px; background: #fff; box-shadow: 0 2px 6px rgba(0,0,0,0.1);padding: 8px;display: flex;align-items: center;justify-content: center;overflow: hidden;">';

                if (in_array($fileExt, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                    echo '<img src="' . $filePath . '" alt="Prescription Image" style="max-width: 100%; max-height: 100%; object-fit: contain; border-radius: 6px;">';
                } elseif ($fileExt === 'pdf') {
                    echo '<object data="' . $filePath . '" type="application/pdf" width="100%" height="100%">
                            <a href="' . $filePath . '" target="_blank">View PDF</a>
                          </object>';
                } else {
                    echo '<a href="' . $filePath . '" target="_blank" style="font-size: 14px;">Download File</a>';
                }

                echo '</div>';
            }
            ?>
        </div>
    </div>
</div>


 
    <h6 class="mt-5 mb-4"><b>Reports Upload</b></h6>
    <form action="" method="POST" enctype="multipart/form-data" id="MyForm">
    <input type="hidden" name="appoint_register_id1" id="appoint_register_id1" value="<?= $appoint_register_id ?>" />
    <input type="hidden" name="org_id1" id="org_id1" value="<?= $org_id?>"/>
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
           <input type="file" id="uploadfile" multiple />
                <div class="row">
                <div class="col-12">
                    <div id="previewContainer"></div>
                    <p>Total Files: <span id="fileCount">0</span></p>
                </div>
                </div>

            </div>

        </div> 
        <div class="row">
            <div class="col-12 mb-5 mt-5" style="text-align: center;">
                <input type="submit" class="btn btn-primary" name="submit" id="submit" value="UPLOAD" />
            </div>
        </div>
        

    </form>
    </div>
   </div>

    <div class="" style="padding-top:0px">
        <h5><?= $resPresMedic->address ?></h5>
        <div class="card-footer text-center" style=" height: 20px">
            <!-- <span>END</span> -->
        <div>
    </div>  

<script src="https://unpkg.com/mammoth/mammoth.browser.min.js"></script>
<script src="https://cdn.sheetjs.com/xlsx-0.20.0/package/xlsx.mini.min.js"></script>

<script>



// { images user uploading and previewing }
document.getElementById('uploadfile').addEventListener('change', function (event) {
    const files = event.target.files;
    const previewContainer = document.getElementById('previewContainer');
    const fileCountDisplay = document.getElementById('fileCount');
    event.preventDefault();

  
    previewContainer.style.display = 'flex';
    previewContainer.style.flexWrap = 'nowrap';           
    previewContainer.style.overflowX = 'auto';          
    previewContainer.style.overflowY = 'hidden';         
    previewContainer.style.width = '70vw';               
    previewContainer.style.boxSizing = 'border-box';      

    previewContainer.innerHTML = ''; 
    fileCountDisplay.textContent = files.length; 

    Array.from(files).forEach((file, index) => {
      const reader = new FileReader();
      const fileType = file.type.split('/')[0];

      const filePreview = document.createElement('div');
      filePreview.style.flex = '0 0 auto';                  
      filePreview.style.width = '200px';                    
      filePreview.style.boxSizing = 'border-box';           
      filePreview.style.marginRight = '10px';
      filePreview.style.padding = '10px';
      filePreview.style.border = '1px solid #ccc';
      filePreview.style.borderRadius = '10px';
      filePreview.style.textAlign = 'center';
      filePreview.style.backgroundColor = '#f9f9f9';

      const label = document.createElement('p');
      label.textContent = `File ${index + 1}: ${file.name}`;
      label.style.fontSize = '12px';
      label.style.fontWeight = 'bold';
      filePreview.appendChild(label);

      reader.onload = function (e) {
        if (fileType === 'image') {
          const img = document.createElement('img');
          img.src = e.target.result;
          img.style.maxWidth = '180px'; // Resize image for the preview
          img.style.height = 'auto';
          filePreview.appendChild(img);
        } else if (fileType === 'application' && file.name.endsWith('.pdf')) {
          const iframe = document.createElement('iframe');
          iframe.src = e.target.result;
          iframe.style.width = '180px';
          iframe.style.height = '250px';
          iframe.style.border = 'none';
          filePreview.appendChild(iframe);
        } else if (fileType === 'text') {
          const pre = document.createElement('pre');
          pre.textContent = e.target.result;
          pre.style.maxHeight = '200px';
          pre.style.overflowY = 'auto';
          pre.style.textAlign = 'left';
          pre.style.backgroundColor = '#f4f4f4';
          pre.style.padding = '5px';
          pre.style.fontSize = '12px';
          filePreview.appendChild(pre);
        } else {
          const info = document.createElement('p');
          info.innerHTML = `No preview available for this file.<br/>Name: ${file.name}`;
          filePreview.appendChild(info);
        }
      };

      reader.readAsDataURL(file);
      previewContainer.appendChild(filePreview);
    });
  });
// { form submit $ update}

$('#MyForm').submit(function(event) {
    event.preventDefault();

    var form_data = new FormData();
    var appoint_register_id = document.getElementById('appoint_register_id1').value.trim();
    var org_id = document.getElementById('org_id1').value.trim();

    // Allow proceeding if either ID is present
    if (!appoint_register_id && !org_id) {
        swal('', 'Please provide at least Appointment ID or Organization ID.', 'warning');
        return;
    }

    // Add available IDs to form_data
    if (appoint_register_id) {
        form_data.append('appoint_register_id1', appoint_register_id);
    }
    if (org_id) {
        form_data.append('org_id1', org_id);
    }

    var uploadInput = document.getElementById('uploadfile');
    var totalfiles = uploadInput.files.length;

    if (totalfiles === 0) {
        swal('', 'Please select at least one file to upload.', 'warning');
        return;
    }

    for (var index = 0; index < totalfiles; index++) {
        form_data.append("uploadfile[]", uploadInput.files[index]);
    }

    var xhr = new XMLHttpRequest();
    xhr.open('POST', 'ajax/TestReports/update.php', true);

    xhr.onload = function () {
        if (xhr.status === 200) {
            let response = xhr.responseText.trim();
            if (response == "2") {
                swal('', 'Updated Successfully', 'success')
                .then(() => {
                    $('#MyForm')[0].reset();
                    location.reload();
                });
            } else if (response == "3") {
                swal('', 'Please select a file before Upload.', 'warning');
            } else {
                swal('', 'Unexpected server response: ' + response, 'error');
            }
        } else {
            swal('', 'Server error: ' + xhr.status, 'error');
        }
    };

    xhr.send(form_data);
});

</script>



