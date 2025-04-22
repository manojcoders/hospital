<?php
  require_once("config/config.php");

 $SessionUserId = $_SESSION['security_id'];
  $SessionRoleId = $_SESSION['role_id'];
  $SessionOrgId = $_SESSION['org_id'];

  
  $id=$_GET['ItemId'];

  // $getPresMedicines=mysqli_query($conn, "SELECT * FROM prescription_medicines  WHERE status='1' AND  prescription_id='$id'") or die(mysqli_error($conn));
  // $resPresMedic = mysqli_fetch_object($getPresMedicines);
  // $prescriptionID=$resPresMedic->prescription_id;

  $getUid=mysqli_query($conn,"SELECT * FROM prescripition WHERE status='1' AND prescription_id='$id'") or die(mysqli_error($conn));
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
      $decodedMedicines = json_decode($appdata->medicine_id, true); // decode JSON string into array
  
      if (is_array($decodedMedicines)) {
          $getallprescripitionData = $decodedMedicines;
      }
  }
  $ogd = mysqli_query($conn, "SELECT * FROM organization AS o INNER JOIN prescripition AS p ON p.org_id = o.org_id WHERE o.org_id = '$orgID'") or die(mysqli_error($conn));
  $resOrg = mysqli_fetch_object($ogd);
  $orgName = $resOrg->organization_name	;
  $org_id = $resOrg->org_id;
  // echo $orgName;
  // echo "SELECT * FROM organization AS o INNER JOIN prescripition AS p ON p.org_id = o.org_id WHERE o.org_id = '$orgID'";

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
  // $height = '29.7cm';
  
  if (!empty($resSingleData->w_size)) {
      $width = $resSingleData->w_size;
  }
  
  // if (!empty($resSingleData->h_size)) {
  //     $height = $resSingleData->h_size;
  // }
  $hasMedicine = !empty($getallprescripitionData);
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
                    <label for="patient_name" class="mb-0 ms-4"><strong class="info-label">Name :</strong><span style="font-weight: bold;"><?= $PatientName; ?></span></label>
                  </div>
                  <div class="form-group" style="width: 200px;">
                    <p id="patient_name" class="mb-0"></p>
                  </div>
                </div>  
              <div class="d-flex mt-2 align-items-center">
                  <div class="form-group w-100">
                    <label for="todaydate1" class="mb-0"><strong class="info-label">Date:</strong><span style="font-weight: bold;"><?= $prescriptionData; ?></span></label>
                  </div>
                  <div class="form-group" style="width: 200px;">
                  <p id="todaydate1" class="mb-0"></p>
                  </div>
                </div>
                <div class="d-flex mt-2 align-items-center">
                  <div class="form-group w-100">
                    <label for="place"><strong class="info-label">Gender : </strong><span style="font-weight: bold;"><?= $resUid->gender; ?></span></label>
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
                                <div class="info-label"><strong>Organisation :</strong></div><h6><?= $resOrg->organization_name;?></h6>
                                <div class="info-value" id="organization"></div>
                            </div>
                            <div class="info-row">
                                <div class="info-label"><strong>UMR No :</strong></div><h6><?= $appdata->patient_uid;?></h6>
                                <div class="info-value" id="umr_no"></div>
                            </div>
                          </div>
                          <div class="col-half">
                            <div class="info-row">
                                <div class="info-label"><strong>Bill No :</strong></div><h6><?= $appdata->bill_id;?></h6>
                                <div class="info-value" id="bill_no"></div>
                            </div>
                            <div class="info-row">
                                <div class="info-label"><strong>Visit Dt:</strong></div><h6><?= $appdata->appoint_date;?></h6>
                                <div class="info-value" id="visit_dt"></div>
                            </div>
                            <div class="info-row">
                                <div class="info-label"><strong>Bill Dt :</strong></div><h6><?= $appdata->reviewafterdate;?></h6>
                                <div class="info-value" id="bill_dt"></div>
                            </div>
                            <div class="info-row">
                                <div class="info-label"><strong>Visit Type :</strong></div><h6><?= $appdata->visit_type;?></h6>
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
                          <table class="vitals-table" >
                            <thead style="text-weight: 800;">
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
                            <tbody style="text-weight: 800;">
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
                        <?php if ($hasMedicine) : ?>
                            <div class="container-fluid section-title mb-1">Medicine:</div>
                            <div class="form-group col-lg-12" style="text-weight: 800;">
                              <table class="vitals-table">
                                <thead>
                                  <tr>
                                    <?php
                                    // Use the first item to check available keys for header display
                                    $first = $getallprescripitionData[0];

                                    if (!empty($first['medicine_name'])) echo "<th>Medicine Name</th>";
                                    if (!empty($first['type_text'])) echo "<th>Medicine Type</th>";
                                    // if (!empty($first['unit_id'])) echo "<th>Unit</th>";
                                    if (!empty($first['unit_text'])) echo "<th>Unit Text</th>";
                                    if (!empty($first['duration_value'])) echo "<th>Dosage</th>";
                                    if (!empty($first['duration'])) echo "<th>In-take-period</th>";
                                    if (!empty($first['notes'])) echo "<th>When Text</th>";
                                    if (!empty($first['timeText'])) echo "<th>Duration</th>";
                                    // if (!empty($first['dosageText'])) echo "<th>Dosage Text</th>";
                                    // if (!empty($first['WhenText'])) echo "<th>When Text</th>";
                                    ?>
                                  </tr>
                                </thead>
                                <tbody>
                                  <?php foreach ($getallprescripitionData as $medicine) : ?>
                                    <tr>
                                      <?php if (!empty($first['medicine_name'])) : ?>
                                        <td><?= htmlspecialchars($medicine['medicine_name']); ?></td>
                                      <?php endif; ?>

                                      <?php if (!empty($first['type_text'])) : ?>
                                        <td><?= htmlspecialchars($medicine['type_text']); ?></td>
                                      <?php endif; ?>

                                      <?php if (!empty($first['unit_id'])) : ?>
                                        <td><?= htmlspecialchars($medicine['unit_id']); ?></td>
                                      <?php endif; ?>

                                      <!-- <?php if (!empty($first['unit_text'])) : ?>
                                        <td><?= htmlspecialchars($medicine['unit_text']); ?></td>
                                      <?php endif; ?> -->

                                      <?php if (!empty($first['duration_value'])) : ?>
                                        <td><?= htmlspecialchars($medicine['duration_value']); ?></td>
                                      <?php endif; ?>

                                      <?php if (!empty($first['duration'])) : ?>
                                        <td><?= htmlspecialchars($medicine['duration']); ?></td>
                                      <?php endif; ?>

                                      <?php if (!empty($first['notes'])) : ?>
                                        <td><?= htmlspecialchars($medicine['notes']); ?></td>
                                      <?php endif; ?>

                                      <?php if (!empty($first['timeText'])  || ! empty($first['dosageText'])) : ?>
                                        <td><?= 
                                          (!empty($medicine['timeText'])? htmlspecialchars($medicine['timeText']) . '<br>': '') .
                                          (!empty($medicine['dosageText']) ?htmlspecialchars($medicine['dosageText']) : '')
                                           ?></td>
                                      <?php endif; ?>


                                    </tr>
                                  <?php endforeach; ?>
                                </tbody>
                              </table>
                            </div>
                          <?php endif; ?>


                      
                        </div>
                   
          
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