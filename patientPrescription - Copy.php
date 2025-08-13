<?php
  require_once("config/config.php");

 $SessionUserId = $_SESSION['security_id'];
  $SessionRoleId = $_SESSION['role_id'];
  $SessionOrgId = $_SESSION['org_id'];

  
  $id=$_GET['ItemId'];

  $getPresMedicines=mysqli_query($conn, "SELECT * FROM prescription_medicines  WHERE status='1' AND  prescription_id='$id'") or die(mysqli_error($conn));
  $resPresMedic = mysqli_fetch_object($getPresMedicines);
  $prescriptionID=$resPresMedic->prescription_id;

  $getUid=mysqli_query($conn,"SELECT * FROM prescripition WHERE prescription_id='$prescriptionID'") or die(mysqli_error($conn));
  $resUid=mysqli_fetch_object($getUid);
  $patientID=$resUid->patient_uid;
  $Appointment_ID=$resUid->appoint_register_id;
  $PAtient_Age=$resUid->age;
  $Gender=$resUid->gender;
  $orgID=$resUid->org_id;
  $prescriptionData=$resUid->create_date;
   

  $patientvitalsID=$_Get['patient_vitals'];
  
 
  $app = mysqli_query($conn, "SELECT * FROM prescripition p INNER JOIN appointment_online a   ON p.appoint_register_id = a.appoint_register_id  WHERE p.patient_uid = '$patientID'") or die(mysqli_error($conn));
  $appdata = mysqli_fetch_object($app);
  $patientvitalsId = $appdata-> patient_vitals;
  $BpSit = $appdata->systolic;
  $Bpsit = $appdata->	diastolic;
  $mobile = $appdata->mobile_number;
  $weight = $appdata->weight;
  $height = $appdata->height;
  // echo"$patient_vitals";
  // echo $weight;

  $getallprescripitionData = [];

  if (!empty($appdata->medicine_id)) {
      $decodedMedicines = json_decode($appdata->medicine_id, true);
  
      if (is_array($decodedMedicines)) {
          $getallprescripitionData = $decodedMedicines;
      }
  }
 

foreach ($getallprescripitionData as $medicine) {
  $id = $medicine['medicine_id'];
  $name = $medicine['medicine_name'];
  $type_text = $medicine['type_text'];  
  $unit_id = $medicine['unit_id'];  
  $unit_text = $medicine['unit_text'];
  $duration_value = $medicine['duration_value'];
  $duration = $medicine['duration'];
  $notes = $medicine['notes'];
  $timeText = $medicine['timeText'];
  $dosageText = $medicine['dosageText'];
  $WhenText = $medicine['WhenText'];

  // echo $weight;
  // echo"$id";
  // echo"$name";
}
  


  $getAppointOnline = mysqli_query($conn, "SELECT * FROM appointment_online WHERE appoint_register_id='$Appointment_ID' AND appoint_unicode='$patientID' AND age='$PAtient_Age' AND gender='$Gender'") or die(mysqli_error($conn));

  while ($resAppoint = mysqli_fetch_object($getAppointOnline)) {
      $PatientName= $resAppoint->patient_name;
      $systolic= $resAppoint->systolic;
      $diastolic= $resAppoint->diastolic;
      
  }

  $getAppointExisting = mysqli_query($conn, "SELECT * FROM appointment_existing WHERE appoint_register_id='$Appointment_ID' AND appoint_unicode='$patientID' AND age='$PAtient_Age' AND gender='$Gender'") or die(mysqli_error($conn));

  while ($resAppoint = mysqli_fetch_object($getAppointExisting)) {
      $PatientName= $resAppoint->patient_name;
      $systolic= $resAppoint->systolic;
      $diastolic= $resAppoint->diastolic;
  }

      
  $getSizes = mysqli_query($conn, "SELECT * FROM bill_sizes WHERE status='1' AND pagetype='2' AND org_id='$resAppoint->org_id'");
  $resData = mysqli_fetch_object($getSizes);
  
  $top = "100px";
  $bottom = "0px";
  
  if (!empty($resData->top)) {
      $top = $resData->top;
  }
  
  if (!empty($resData->bottom)) {
      $bottom = $resData->bottom;
  }
  
  $getSingleSize = mysqli_query($conn, "SELECT w_size, h_size FROM pagessize WHERE status='1' AND size_id='$resData->sizes'");
  $resSingleData = mysqli_fetch_object($getSingleSize);
  
  $width = '21cm';
  $height = '29.7cm';
  
  if (!empty($resSingleData->w_size)) {
      $width = $resSingleData->w_size;
  }
  
  if (!empty($resSingleData->h_size)) {
      $height = $resSingleData->h_size;
  }
  
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <title>HealthHub360</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel='shortcut icon' type='image/x-icon' href="assets/img/health.png" />
    <style>

      body {
        background: white; 
      }
      page {
        background: white;
        display: block;
        margin: 0 auto;
        margin-bottom: 0.5cm;
        /* box-shadow: 0 0 0.5cm rgba(0,0,0,0.5); */
        position: relative; 
        font-family: Arial, sans-serif; 
        font-size: 12px; 
        font-family: Arial;
            }
      page[size="A4"] {  
        width: <?= $width ?>;
        height: <?= $height ?>; 
        margin-top: <?= $top ?>;
        margin-bottom: <?= $bottom ?>;
      }
   


      .clearfix:after {
        content: "";
        display: table;
        clear: both;
      }

      a {
        color: #5D6975;
        text-decoration: underline;
      }


      header {
        padding: 10px 0;
        margin-bottom: 30px;
      }

      #logo {
        text-align: center;
        margin-bottom: 10px;
      }

      #logo img {
        width: 90px;
      }

      h1 {
        border-top: 1px solid  #5D6975;
        border-bottom: 1px solid  #5D6975;
        color: #5D6975;
        font-size: 2.4em;
        line-height: 1.4em;
        font-weight: normal;
        text-align: center;
        margin: 0 0 20px 0;
        background: url(dimension.png);
      }

      #project {
        float: left;
      }

      #project span {
        color: #5D6975;
        text-align: right;
        width: 52px;
        margin-right: 10px;
        display: inline-block;
        font-size: 0.8em;
      }

      #company {
        float: right;
        text-align: right;
        font-size: 14px;
      }

      #project div,
      #company div {
        white-space: nowrap;        
      }

      table {
        width: 100%;
        border-collapse: collapse;
        border-spacing: 0;
        margin-bottom: 20px;
      }



      table th,
      table td {
        text-align: center;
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
        text-align: right;
      }

      table td.service,
      table td.desc {
        vertical-align: top;
      }


      table td.unit,
      table td.qty,
      table td.total {
        font-size: 1.2em;
      }

      table td.grand {
        border-top: 1px solid #5D6975;;
      }

      #notices .notice {
        color: #5D6975;
        font-size: 1.2em;
      }

      footer {
        color: #5D6975;
        width: 100%;
        height: 30px;
        position: absolute;
        bottom: 0;
        border-top: 1px solid #C1CED9;
        padding: 8px 0;
        text-align: center;
      }
      .info-box {
            border: 1px solid #000; 
            display: flex;
            flex-wrap: wrap;
            margin-bottom: 10px;
        }
        .col-half {
            width: 50%;
            padding: 5px 10px;
            position: relative;
        }
        .col-half:not(:last-child)::after {
            content: "";
            position: absolute;
            right: 0;
            top: 0;
            height: 100%;
            width: 2px;
            background-color: black; /* Continuous vertical separator */
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 5px 0;
        }
        .info-label {
            font-weight: bold;
            color: #02458B;
            min-width: 100px;
            font-size: 15px;
        }
        .info-value {
            flex: 1;
        }
        .align-right {
            text-align: right;
        }
        .vitals-container {
            margin-top: 20px;
        }
        .vitals-title {
            font-weight: bold;
            margin-bottom: 5px;
        }
        .vitals-table {
            width: 100%;
            border-collapse: collapse;
        }
        .vitals-table th, .vitals-table td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: center;
        }
        .vitals-table th {
            font-weight: bold;
            font-size: 16px;
        }
        th {
            background-color: #ddd;
        }
        .border-box {
            border: 1px solid black;
            padding: 10px;
            margin-bottom: 10px;
            margin-left : -10px;
        }
        .section-title {
            font-weight: bold;
            font-size: 16px;
        }
    </style>

  </head>
  <body>
  <form method="POST" id="FormId" action="" enctype="multipart/form-data" class="needs-validation" novalidate="">
    <page size="A4" id="A4">
      <header class="clearfix">
        <div id="logo">
          <!-- <img src="logo.png"> -->
        </div>
        <!-- <h1>INVOICE 3-2-1</h1> -->
        <div id="company" class="clearfix">
          <div class="col-10"></div>
          <div class="col-2">
          </div>
        </div>
        <div id="project">
        </div>
      </header>
      <main>
      <div class="d-flex flex-row align-items-center" style="column-gap: 20px;">
              <div class="d-flex mt-2 align-items-center  ">
                  <div class="form-group w-100">
                    <label for="patient_name" class="mb-0 ms-4"><strong class="info-label">Name :</strong><?= $PatientName; ?></label>
                  </div>
                  <div class="form-group" style="width: 200px;">
                    <p id="patient_name" class="mb-0"></p>
                  </div>
                </div>  
              <div class="d-flex mt-2 align-items-center">
                  <div class="form-group w-100">
                    <label for="todaydate1" class="mb-0"><strong class="info-label">Date:</strong><?= $prescriptionData; ?></label>
                  </div>
                  <div class="form-group" style="width: 200px;">
                  <p id="todaydate1" class="mb-0"></p>
                  </div>
                </div>
                <div class="d-flex mt-2 align-items-center">
                  <div class="form-group w-100">
                    <label for="place"><strong class="info-label">Gender : </strong><?= $resUid->gender; ?></label>
                  </div>
                  <div class="form-group" style="width: 200px;">
                  <p id="place" class="mb-0"></p>
                    
                  </div>
                </div>
            </div>
            <div class="row mt-2">
              <div class="col-lg-12">
                <div class="card shadow-none" style="border: none !important;">
                  <div class="card-body">
                    <div class="row">
                      <div class="form-group col-lg-12">
                        <div class="info-box">
                          <div class="col-half">
                            <div class="info-row">
                                <div class="info-label"><strong>Age :</strong></div><h6><?=$resUid->age ?></h6>
                                <div class="info-value" id="age_gender"></div>
                            </div>
                            <div class="info-row">
                                <div class="info-label"><strong>Mobile :</strong></div><h6><?= $appdata->mobile_number;?></h6>
                                <div class="info-value" id="mobile"></div>
                            </div>
                            <div class="info-row">
                                <div class="info-label"><strong>Organisation :</strong></div><?= $resUid->org_id;?>
                                <div class="info-value" id="organization"></div>
                            </div>
                            <div class="info-row">
                                <div class="info-label"><strong>UMR No :</strong></div>
                                <div class="info-value" id="umr_no"></div>
                            </div>
                          </div>
                          <div class="col-half">
                            <div class="info-row">
                                <div class="info-label"><strong>Bill No :</strong></div><?= $appdata->bill_id;?>
                                <div class="info-value" id="bill_no"></div>
                            </div>
                            <div class="info-row">
                                <div class="info-label"><strong>Visit Dt
                                  :</strong></div><?= $appdata->appoint_date;?>
                                <div class="info-value" id="visit_dt"></div>
                            </div>
                            <div class="info-row">
                                <div class="info-label"><strong>Bill Dt :</strong></div>
                                <div class="info-value" id="bill_dt"></div>
                            </div>
                            <div class="info-row">
                                <div class="info-label"><strong>Visit Type :</strong></div>
                                <!-- <div class="info-value" id="visit_type">---</div> -->
                            </div>
                          </div>
                        </div>     
                        <?php if (
                                  !empty($appdata->bpSit_systolic) ||
                                  !empty($appdata->bpSit_diastolic) ||
                                  !empty($appdata->bpStand_systolic) ||
                                  !empty($appdata->bpStand_diastolic) ||
                                  !empty($appdata->weight) ||
                                  !empty($appdata->height) ||
                                  !empty($appdata->grbs) ||
                                  !empty($appdata->heart_rate) ||
                                  !empty($appdata->spO2) ||
                                  !empty($appdata->bmi)
                              ) : ?>
                                <div class="container-fluid section-title mb-1">Vitals :</div>
                              <?php endif; ?>
                        <div class="form-group col-lg-12">
                          <table class="vitals-table">
                            <thead>
                              <tr>
                              <?php if (!empty($appdata->bpSit_systolic) && !empty($appdata->bpSit_diastolic)) : ?>
                                  <th>BP Sit</th>
                                <?php endif; ?>
                                <?php if (!empty($appdata->bpStand_systolic) || !empty($appdata->bpStand_diastolic)) : ?>
                                  <th>BP Stand</th>
                                <?php endif; ?>
                                <?php if (!empty($appdata->weight)) : ?>
                                  <th>Weight</th>
                                <?php endif; ?>
                                <?php if (!empty($appdata->height)) : ?>
                                  <th>Height</th>
                                <?php endif; ?>
                                <?php if (!empty($appdata->grbs)) : ?>
                                  <th>GRBS</th>
                                <?php endif; ?>
                                <?php if (!empty($appdata->heart_rate)) : ?>
                                  <th>Heart Rate</th>
                                <?php endif; ?>
                                <?php if (!empty($appdata->spO2)) : ?>
                                  <th>spO2</th>
                                <?php endif; ?>
                                <?php if (!empty($appdata->bmi)) : ?>
                                  <th>BMI</th>
                                <?php endif; ?>
                              </tr>
                            </thead>
                            <tbody>
                              <tr>
                              <?php if (!empty($appdata->bpSit_systolic) && !empty($appdata->bpSit_diastolic)) : ?>
                                <td><?= $appdata->bpSit_systolic;?>/<?= $appdata->bpSit_diastolic;?></td>
                                <?php endif; ?>
                                <?php if (!empty($appdata->bpStand_systolic) || !empty($appdata->bpStand_diastolic)) : ?>
                                <td><?= $appdata->bpStand_systolic;?>/<?= $appdata->bpStand_diastolic;?></td>
                                <?php endif; ?>
                                <?php if (!empty($appdata->weight)) : ?>
                                <td><?= $appdata->weight;?></td>
                                <?php endif; ?>
                                <?php if (!empty($appdata->height)) : ?>
                                <td><?= $appdata->height;?></td>
                                <?php endif; ?>
                                <?php if (!empty($appdata->grbs)) : ?>
                                <td><?= $appdata->grbs;?></td>
                                <?php endif; ?>
                                <?php if (!empty($appdata->heart_rate)) : ?>
                                  <td><?= $appdata->heart_rate;?></td>
                                <?php endif; ?>
                                <?php if (!empty($appdata->spO2)) : ?>
                                  <td><?= $appdata->spO2;?></td>
                                <?php endif; ?>
                                <?php if (!empty($appdata->bmi)) : ?>
                                  <td><?= $appdata->bmi;?></td>
                                <?php endif; ?>
                              </tr>
                            </tbody>

                          </table>
                        </div>

                              <?php if (
                                  !empty($medicine_name) ||
                                  !empty($type_text) ||
                                  !empty($unit_id) ||
                                  !empty($unit_text) ||
                                  !empty($duration_value) ||
                                  !empty($duration) ||
                                  !empty($notes) ||
                                  !empty($timeText) ||
                                  !empty($dosageText) ||
                                  !empty($WhenText)
                              ) : ?>
                                <div class="container-fluid section-title mb-1">Medicine:</div>
                              <?php endif; ?>
                        <div class="form-group col-lg-12">
                          <table class="vitals-table">
                            <thead>
                              <tr>
                              <?php if (!empty($medicine_name)) : ?>
                                  <th>Medcine Name</th>
                                <?php endif; ?>
                                <?php if (!empty($type_text) ) : ?>
                                  <th>Medcinie Type</th>
                                <?php endif; ?>
                                <?php if (!empty($unit_id)) : ?>
                                  <th>Unit</th>
                                  <?php if(!empty($unit_text)) : ?>
                                    <th>Unit Text</th>    
                                    <?php endif; ?>
                                <?php endif; ?>
                                <?php if (!empty($duration_value)) : ?>
                                  <th>Dosage</th>
                                <?php endif; ?>
                                <?php if (!empty($duration)) : ?>
                                  <th>In-take-period</th>
                                <?php endif; ?>
                                <?php if (!empty($notes)) : ?>
                                  <th>Time</th>
                                <?php endif; ?>
                                <?php if (!empty($timeText)) : ?>
                                  <th>Duration</th>
                                <?php endif; ?>
                                <?php if (!empty($dosageText)) : ?>
                                  <th>Dosage Text</th>
                                <?php endif; ?>
                                <?php if (!empty($WhenText)) : ?>
                                  <th>When Text</th>
                                <?php endif; ?>
                              </tr>
                            </thead>
                            <tbody>
                              <tr>
                                <?php if (!empty($medicine_name)) : ?>
                                  <td><?= $medicine_name; ?></td>
                                <?php endif; ?>

                                <?php if (!empty($type_text)) : ?>
                                  <td><?= $type_text; ?></td>
                                <?php endif; ?>

                                <?php if (!empty($unit_id)) : ?>
                                  <td><?= $unit_id; ?></td>
                                <?php endif; ?>

                                <?php if (!empty($unit_text)) : ?>
                                  <td><?= $unit_text; ?></td>
                                <?php endif; ?>

                                <?php if (!empty($duration_value)) : ?>
                                  <td><?= $duration_value; ?></td>
                                <?php endif; ?>

                                <?php if (!empty($duration)) : ?>
                                  <td><?= $duration; ?></td>
                                <?php endif; ?>

                                <?php if (!empty($notes)) : ?>
                                  <td><?= $notes; ?></td>
                                <?php endif; ?>

                                <?php if (!empty($timeText)) : ?>
                                  <td><?= $timeText; ?></td>
                                <?php endif; ?>

                                <?php if (!empty($dosageText)) : ?>
                                  <td><?= $dosageText; ?></td>
                                <?php endif; ?>

                                <?php if (!empty($WhenText)) : ?>
                                  <td><?= $WhenText; ?></td>
                                <?php endif; ?>
                              </tr>
                            </tbody>

                          </table>
                        </div>
                        <?php if (!empty($appdata->finalDiagnosis)) : ?>
                          <div class="container-fluid">
                            <p class="section-title mb-1">Final Diagnosis :</p>
                            <div class="border-box">
                              <div>
                                <p><?= $appdata->finalDiagnosis; ?></p>
                              </div>
                            </div>
                          </div>
                        <?php endif; ?>

                        <?php if (!empty($appdata->chiefcomplaint)) : ?>
                          <div class="container-fluid">
                            <p class="section-title mb-1">Chief Complaint :</p>
                            <div class="border-box">
                              <div>
                                <p><?= $appdata->chiefcomplaint; ?></p>
                              </div>
                            </div>
                          </div>
                        <?php endif; ?>
                        <?php if (!empty($appdata->pasthistory)) : ?>
                          <div class="container-fluid">
                            <p class="section-title mb-1">Past History :</p>
                            <div class="border-box">
                              <div>
                                <p><?= $appdata->pasthistory; ?></p>
                              </div>
                            </div>
                          </div>
                        <?php endif; ?>

                   
          
        <!-- <div><b>ADVICE:</b></div>
        <div class="notice"><?php echo $result?></div>
      </div>
      </main> -->
      <!-- <footer id="hai"></footer> -->
      <div class="row">
        <div class="col-10" ></div>
        <div class="col-2" >
        </div>
      </div>
    </page>
  </form>

  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.0/jquery.min.js"></script>
  <script src="https://cdn.rawgit.com/davidshimjs/qrcodejs/gh-pages/qrcode.min.js"></script>
    <script>
      const mainContent = document.querySelector('#A4');
      let topMargin = parseInt(getURLParam('topMargin')) || 100;
      let bottomMargin = parseInt(getURLParam('bottomMargin')) || 0;

      mainContent.style.marginTop = topMargin + 'px';
      mainContent.style.marginBottom = bottomMargin + 'px';

      // Button events for top margin adjustment
      const increaseTopMarginButton = document.getElementById('increase-top-margin');
      const decreaseTopMarginButton = document.getElementById('decrease-top-margin');

      increaseTopMarginButton.addEventListener('click', function() {
        topMargin += 10;
        mainContent.style.marginTop = topMargin + 'px';
        updateURLParams();
      });

      decreaseTopMarginButton.addEventListener('click', function() {
        if (topMargin > 100) {
          topMargin -= 10;
          mainContent.style.marginTop = topMargin + 'px';
          updateURLParams();
        }
      });

      // Button events for bottom margin adjustment
      const increaseBottomMarginButton = document.getElementById('increase-bottom-margin');
      const decreaseBottomMarginButton = document.getElementById('decrease-bottom-margin');

      increaseBottomMarginButton.addEventListener('click', function() {
        bottomMargin += 10;
        mainContent.style.marginBottom = bottomMargin + 'px';
        updateURLParams();
      });

      decreaseBottomMarginButton.addEventListener('click', function() {
        if (bottomMargin > 0) {
          bottomMargin -= 10;
          mainContent.style.marginBottom = bottomMargin + 'px';
          updateURLParams();
        }
      });

      function getURLParam(paramName) {
        const urlParams = new URLSearchParams(window.location.search);
        return urlParams.get(paramName);
      }

      function updateURLParams() {
        const url = new URL(window.location.href);
        url.searchParams.set('topMargin', topMargin);
        url.searchParams.set('bottomMargin', bottomMargin);
        history.pushState({}, '', url);
      }

    </script>
  </body>
</html>