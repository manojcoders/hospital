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
        <table>
          <thead>
            <tr>
              <th class="service" style="font-size: 18px;"><?= $prescriptionData; ?></th>
              <th class="desc" style="font-size: 18px;"><?= $PatientName; ?></th>
              <th></th>
              <th></th>
              <th></th>
              <th style="font-size: 18px;"><?= $resUid->gender; ?>/<?= $resUid->age; ?></th>
            </tr>
            <tr>
              <th class="service"><b>Medicine Name</b></th>
              <th class="desc"><b>Dosage</b></th>
              <th><b>In Take Period</b></th>
              <th><b>Frequency</b></th>
              <th><b>Quantity</b></th>
              <th><b>Duration</b></th>
            </tr>
          </thead>
          <tbody>
          <?php

              $id=$_GET['ItemId'];

              $getPresMedicines=mysqli_query($conn, "SELECT * FROM prescription_medicines  WHERE status='1' AND  prescription_id='$id'") or die(mysqli_error($conn));
              while($resPresMedic = mysqli_fetch_object($getPresMedicines)){
                  
                  $getMedicine=mysqli_query($conn,"SELECT medicine_name,scientific_name FROM medicines WHERE medicine_id='$resPresMedic->medicine_id'") or die(mysqli_error($conn));
                  $res1=mysqli_fetch_object($getMedicine);
                  $medicineName=$res1->medicine_name;
                  $scientific_name=$res1->scientific_name;

                  $getFrequency= mysqli_query($conn,"SELECT freq_name FROM  frequency WHERE freq_id='$resPresMedic->frequency_ids'") or die(mysqli_error($conn));
                  $res4=mysqli_fetch_object($getFrequency);
                  $freq_name=$res4->freq_name;

                  $getPrescription= mysqli_query($conn,"SELECT rx_id FROM  prescripition WHERE prescription_id='$resPresMedic->prescription_id'") or die(mysqli_error($conn));
                  $resPres=mysqli_fetch_object($getPrescription);

                  $getDosage= mysqli_query($conn,"SELECT dosages FROM  dosage WHERE dosage_id='$resPresMedic->dosage_id'") or die(mysqli_error($conn));
                  $res2=mysqli_fetch_object($getDosage);
                  $dosageName=$res2->dosages;

                  $gettime_ids = $resPresMedic->intake_id; 

                  $gettime_id_array = array_map('intval', explode(',', $gettime_ids));

                  $gettime_id_string = "'" . implode("','", $gettime_id_array) . "'";

                  $intake = "SELECT * FROM in_take_period WHERE intake_id IN ($gettime_id_string)";

                  $gettime = mysqli_query($conn, $intake) or die(mysqli_error($conn));

          ?>
            <tr>
              <td class="service">
              <span class="medicine"><?php echo $medicineName?></span><br>
              <span style="font-size: 11px;">(<?php echo $scientific_name ?>)</span>
              </td>
              <td class="desc"><?php  echo $dosageName?></td>
              <td class="unit">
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
                      echo $doctorName_string ; 
              ?>
              </td>
              <td class="qty"><?php echo $freq_name?></td>
              <td class="total"><?= $resPresMedic->quantity?></td>
              <td class="total"><?= $resPresMedic->duration?></td>
            </tr>

              <?php                     
                  }
              ?>

          </tbody>
        </table>

          <?php
              $id=$_GET['ItemId'];
              $getPresMedicines=mysqli_query($conn, "SELECT * FROM prescription_medicines  WHERE status='1' AND  prescription_id='$id'") or die(mysqli_error($conn));
              $resPresMedic = mysqli_fetch_object($getPresMedicines);
                  $getPres= mysqli_query($conn,"SELECT * FROM  prescripition WHERE prescription_id='$resPresMedic->prescription_id'") or die(mysqli_error($conn));
                  $res5=mysqli_fetch_object($getPres);
                  $group_id=$res5->test_group_id;
                  $testIDS=$res5->test_id;

                  if($group_id !="0"){
                      $GetTesGroupName=mysqli_query($conn, "SELECT test_group_name,test_group_price FROM test_group WHERE status='1' AND test_group_id='$group_id'") or die(mysqli_error($conn));
                      while($getTestGroup=mysqli_fetch_object($GetTesGroupName)){
          ?>
                  <p><u><b>Package Name / Prices </b></u></p>
                  <p><i><b><?php echo $getTestGroup->test_group_name ?></b> - Rs.<?php echo $getTestGroup->test_group_price ;?>/-</i></p>

          <?php
              }

              $getTests=mysqli_query($conn,"SELECT * FROM  tests WHERE test_id='$testIDS'") or die(mysqli_error($conn));
              $res6=mysqli_fetch_object($getTests);
              $test=$res6->test_name; 

              $test_id_array = array_map('intval', explode(',', $testIDS));

              $test_id_string = "'" . implode("','", $test_id_array) . "'";

              $query = "SELECT * FROM tests WHERE test_id IN ($test_id_string)";

              $getTests = mysqli_query($conn, $query) or die(mysqli_error($conn));
              $i = 1;
              $firstDevTests = 0; 
              $secondDevTests = 0;
              $countOverall = mysqli_num_rows($getTests);
              if ($countOverall > 0) {
                $divCount = $countOverall/10;
                $cls = 12;
                if($divCount == 2) {
                  $cls = 6;
                } else if ($divCount > 2 && $divCount <= 3) {
                  $cls = 4;
                } else if ($divCount > 3) {
                  $cls = 3;
                }
                
                  echo "<div class='row' style='margin-left: 1px;'>";
                    
                  while ($res6 = mysqli_fetch_object($getTests)) {
                    $test = $res6->test_name;
                    $test_price = $res6->test_price;
                    
                    echo "<div class='col-$cls'><p><b>$i. </b>$test.</p></div>";
                    $i++;
                  }

                  echo "</div>";
              } else {
                  echo "<p>No tests found for these test IDs.</p>";
              }
              } else{

                  $getTests=mysqli_query($conn,"SELECT * FROM  tests WHERE test_id='$testIDS'") or die(mysqli_error($conn));
                  $res6=mysqli_fetch_object($getTests);
                  $test=$res6->test_name;

                  $test_id_array = array_map('intval', explode(',', $testIDS));

                  $test_id_string = "'" . implode("','", $test_id_array) . "'";

                  $query = "SELECT * FROM tests WHERE test_id IN ($test_id_string)";

                  $getTests = mysqli_query($conn, $query) or die(mysqli_error($conn));
                  $i = 1;
                  $firstDevTests = 0; 
                  $secondDevTests = 0;
          ?>
              <p><u><b>Test Name / Prices. </b></u></p>
          <?php
                  if (mysqli_num_rows($getTests) > 0) {
                      echo "<div class='row' style='margin-left: 1px;'>";
                      echo "<div class='col-6'>";
                      echo "<div class='row'>";
                  
                      while ($res6 = mysqli_fetch_object($getTests)) {
                          $test = "$res6->test_name";
                          $test_price = $res6->test_price;
                          if ($firstDevTests < 5) {
                              echo "<div class='col-6'><p><b>$i. </b>$test <b> - $test_price/-</b></p></div>";
                          } elseif ($firstDevTests > 5) {
                              echo "<div class='col-6'><p><b>$i. </b>$test <b> - $test_price/-</b></p></div>";
                          }
                          $firstDevTests++;
                          $i++;
                      }

                      echo "</div>";
                      echo "</div>";
                      echo "</div>";
                  } else {
                      echo "<p>No tests found for these test IDs.</p>";
                  }
              }
          ?>
        <div id="notices">
          <?php
            $GetNote=mysqli_query($conn, "SELECT * FROM bill_sizes WHERE status='1' AND pagetype='2' AND org_id='$resPresMedic->org_id' ORDER BY bill_size_id ASC") or die(mysqli_error($conn));
            $resNote=mysqli_fetch_object($GetNote);
            $Note =$resNote->note;
            if($Note !=""){
              $result= $Note;
            } else{
              $result= "";
            }

          ?>
        <div><b>ADVICE:</b></div>
        <div class="notice"><?php echo $result?></div>
      </div>
      </main>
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