
<?php
require_once("config/config.php");

$orgId = isset($_GET['OrgId']) ? $_GET['OrgId'] : '';
$patientId = isset($_GET['patientId']) ? $_GET['patientId'] : '';

$PatientName = '';
$PatientGender = '';
$PatientAge = '';
$PatientMobile = '';
$systolic = '';
$diastolic = '';
$getallprescripitionreportData = [];

// Check appointment_online
$getAppointOnline = mysqli_query($conn, "SELECT * FROM appointment_online WHERE appoint_unicode='$patientId' AND org_id='$orgId'") or die(mysqli_error($conn));

while ($resAppoint = mysqli_fetch_object($getAppointOnline)) {
    $PatientName = $resAppoint->patient_name;
    $PatientGender = $resAppoint->gender;
    $PatientAge = $resAppoint->age;
    $PatientMobile = $resAppoint->mobile_number;
    $systolic = $resAppoint->systolic;
    $diastolic = $resAppoint->diastolic;

    if (!empty($resAppoint->patient_history)) {
        $decodedReports = explode(',', $resAppoint->patient_history);
        $getallprescripitionreportData = array_merge($getallprescripitionreportData, $decodedReports);
    }
}

// Fallback: Check appointment_existing if no data
$getAppointExisting = mysqli_query($conn, "SELECT * FROM appointment_existing WHERE appoint_unicode='$patientId' AND org_id='$orgId'") or die(mysqli_error($conn));

while ($resAppoint = mysqli_fetch_object($getAppointExisting)) {
    if (empty($PatientName)) {
        $PatientName = $resAppoint->patient_name;
        $PatientGender = $resAppoint->gender;
        $PatientAge = $resAppoint->age;
        $PatientMobile = $resAppoint->mobile_number;
        $systolic = $resAppoint->systolic;
        $diastolic = $resAppoint->diastolic;
    }
}

$hasReport=!empty($getallprescripitionreportData);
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
        font-family: "Gill Sans Extrabold", sans-serif;
        font-size: 12px; 
        /* font-family: Arial; */
            }
      page[size="A4"] {  
        width: 21.0cm;
        height: auto; 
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
          align-items: center;
        }
        .info-label {
            /* font-weight: bold; */
            color: #3462ca;
            min-width: 130px;
            font-size: 18px;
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
            padding: 0px;
            text-align: center;
        }
        .vitals-table th {
            font-weight: bold;
            font-size: 16px;
        }
        th {
            /* background-color: #ddd; */
        }
        .border-box {
            border: 1px solid black;
            padding: 10px;
            margin-bottom: 10px;
            margin-left : 0px;
        }
        .section-title {
            font-weight: bold;
            font-size: 17px;
        }
        .h6{
          line-height: 0 !important;
          margin-bottom: 0px !important;
        }
        
        @media print {
          .no-print {
            display: none !important;
          }
        }

      .print-button-wrapper {
        position: sticky;
        top: 10px;
        z-index: 1000;
        background: white;
      }
    </style>

  </head>
  <body>
  <!-- <h2>Prescription Details</h2>
    <p><strong>Prescription ID:</strong> <?= htmlspecialchars($prescriptionId) ?></p>
    <p><strong>Patient Name:</strong> <?= htmlspecialchars($patientName) ?></p>
    <p><strong>Date Created:</strong> <?= htmlspecialchars($createDateTime) ?></p>
    <p><strong>Appointment Register ID:</strong> <?= htmlspecialchars($appointRegisterId) ?></p>
    <p><strong>Organization ID:</strong> <?= htmlspecialchars($orgId) ?></p> -->


  <form method="POST" id="FormId" action="" enctype="multipart/form-data" class="needs-validation" novalidate="">

  
  <!-- <div class="d-flex justify-content-end mt-4 no-print print-button-wrapper">
  <div class="me-5">
    <button type="button" onclick="window.print()" class="btn btn-primary">Print</button>
  </div>
</div> -->

    <page size="A4" id="A4">

    <!-- <header class="clearfix d-flex justify-content-between align-items-start">
      
      <div class="ms-4" id="logo">
          <?php
          $uploadDir = __DIR__ . '/../../organisation_images/';
          $defaultLogo = '<img alt="Organization Logo" src="assets/img/h360.png" style="margin-top: 30px;" width="150" height="50">';

          if ($encryptedOrgId != "0") {
              $getLogoQuery = "SELECT logo FROM organization WHERE org_id = '$orgId' AND status = '1'";
              $result = mysqli_query($conn, $getLogoQuery);

              if ($result && $org = mysqli_fetch_assoc($result)) {
                  $logoFileName = $org['logo'];
                  if (!empty($logoFileName)) {
                      echo '<img alt="Organization Logo" src="organisation_images/' . $logoFileName . '" style="margin-top: 30px;width:170px;height:100px;">';
                  } else {
                      echo $defaultLogo;
                  }
              } else {
                  echo $defaultLogo;
              }
          } else {
              echo $defaultLogo;
          }
          ?>
      </div>
      <div id="project" style="width: 310px; text-align: right;">
          <h4 style="padding-top: 36px;"><?= $orgName ?? '' ?></h4>
          <p><?= $orgAddress ?? '' ?></p>
      </div>
      
      <div id="company" style="text-align: left;">
          <table>
              <tr>
                  <td style="padding-right: 10px;">
                      <b>Date:-</b><br>
                      <b>Name:-</b><br>
                      <b>Age/Sex:-</b>
                  </td>
                  <td>
                      <?= date("Y-m-d", strtotime($prescriptionData)); ?><br>
                      <?= strtoupper($PatientName); ?><br>
                      <strong><?= date("Y-m-d", strtotime($prescriptionData)); ?></strong>
                  </td>
              </tr>
          </table>
      </div>

     
      
  </header> -->

      <main>
                      <div class="d-flex flex-row flex-wrap align-items-start mt-5" style="column-gap: 20px; row-gap: 10px; font-size: 16px;">
                  
                  <!-- Name -->
                        <div class="d-flex align-items-center" style="flex-basis: 30%;">
                          <div class="form-group w-100">
                            <label class="mb-0 ms-2">
                              <strong class="info-label" style="font-size: 18px;">Name:</strong>
                              <span style="font-weight: bold;"> <?= htmlspecialchars($PatientName); ?> </span>
                            </label>
                          </div>
                        </div>

                        <!-- Mobile -->
                        <div class="d-flex align-items-center" style="flex-basis: 30%;">
                          <div class="form-group w-100">
                            <label class="mb-0 ms-2">
                              <strong class="info-label" style="font-size: 18px;">Mobile:</strong>
                              <span style="font-weight: bold;"> <?= htmlspecialchars($PatientMobile); ?> </span>
                            </label>
                          </div>
                        </div>

                        <!-- Gender / Age -->
                        <div class="d-flex align-items-center" style="flex-basis: 30%;">
                          <div class="form-group w-100">
                            <label class="mb-0 ms-2">
                              <strong class="info-label" style="font-size: 18px;">Gender / Age:</strong>
                              <span style="font-weight: bold;">
                                <?= htmlspecialchars($PatientGender) . " / " . htmlspecialchars($PatientAge); ?> Y
                              </span>
                            </label>
                          </div>
                        </div>

                      </div>


                        <?php if ($hasReport) : ?>
                          <div class="form-group col-lg-12" style="font-weight: 800; font-size: 14px;">
                            <?php foreach ($getallprescripitionreportData as $image) : ?>
                              <?php
                                if (!empty(trim($image))) :
                                  $filePath = "ajax/Testimages/" . htmlspecialchars($image);
                                  $fileExt = strtolower(pathinfo($image, PATHINFO_EXTENSION));
                              ?>
                                <div style="margin: 20px auto; width: 750px; height: 800px; border: 1px solid #ccc; padding: 10px; box-shadow: 0 0 5px rgba(0,0,0,0.1);">
                                  <?php if (in_array($fileExt, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) : ?>
                                    <img src="<?php echo $filePath; ?>" alt="reports"
                                        style="width: 100%; height: 100%; object-fit: contain;">
                                  <?php elseif ($fileExt === 'pdf') : ?>
                                    <embed src="<?php echo $filePath; ?>" type="application/pdf"
                                          width="100%" height="100%" />
                                  <?php endif; ?>
                                </div>
                              <?php endif; ?>
                            <?php endforeach; ?>
                          </div>
                        <?php else : ?>
                          <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                          <script>
                            Swal.fire({
                              icon: 'info',
                              title: 'No Reports Found',
                              text: 'The patient does not have any reports.',
                              confirmButtonText: 'OK'
                            }).then((result) => {
                              if (result.isConfirmed) {
                                window.location.href = 'prescription.php';
                              }
                            });
                          </script>
                        <?php endif; ?>



                      </div>
          
        <!-- <div><b>ADVICE:</b></div>
        <div class="notice"><?php echo $result?></div>
      </div>
      </main> -->
      <!-- <footer id="hai"></footer> -->
      <!-- <div class="row">
        <div class="col-10" ></div>
        <div class="col-2" >
        </div> -->
      <!-- </div> -->
    </page>
  </form>

 

  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.0/jquery.min.js"></script>
  <script src="https://cdn.rawgit.com/davidshimjs/qrcodejs/gh-pages/qrcode.min.js"></script>
  <script src="https://unpkg.com/mammoth/mammoth.browser.min.js"></script>
  <script src="https://cdn.sheetjs.com/xlsx-0.20.0/package/xlsx.mini.min.js"></script>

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