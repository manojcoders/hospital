<?php
  require_once("../../config/functions.php");

    $SessionUserId = $_SESSION['security_id'];
    $SessionRoleId = $_SESSION['role_id'];
    $SessionOrgId = $_SESSION['org_id'];


    $id=$_POST['appoint_register_id'];
    $id2=$_POST['patient_uid'];
    $mobile_number=$_POST['mobile_number'];
    $patient_name=$_POST['patient_name'];
    $org_id=$_POST['org_id'];
    if ($SessionUserId == "1") {
      $getappoint = mysqli_query($conn, "SELECT * FROM appointment_online WHERE appoint_status='1' AND  appoint_id='$id2' AND org_id='$org_id'");
  } else {
      $getappoint = mysqli_query($conn, "SELECT * FROM appointment_online WHERE appoint_status='1' AND  appoint_id='$id2' AND org_id='$org_id'");
  }

  $resapport = mysqli_fetch_object($getappoint);

  if ($resapport) {
      $bill_id = $resapport->bill_id;
      $org = $resapport->org_id;
      $bill_date = $resapport->bill_date;
      $appoint_id = $resapport->appoint_id; // Assuming this is the primary key for updating

      // If bill_date is empty or '0000-00-00', update the database
      if ($bill_date == '0000-00-00' || empty($bill_date)) {
          $current_date = date("Y-m-d");
          $updateQuery = "UPDATE appointment_online SET bill_date = '$current_date' WHERE appoint_id = '$appoint_id'";
          mysqli_query($conn, $updateQuery);

          // Use the updated date
          $bill_date = $current_date;
      }

      // Format for display
      $bill_date_display = date("d/m/Y", strtotime($bill_date));
  } else {
      $bill_date_display = "N/A"; // Handle case where no appointment is found
  }

    $getuid=mysqli_query($conn,"SELECT * FROM prescripition WHERE status='1' AND patient_uid='$resapport->appoint_unicode' AND org_id='$org_id'") or die(mysqli_error($conn));
    $resuid=mysqli_fetch_object($getuid);

    $getdoctime = mysqli_query($conn, "SELECT * FROM doctors_time_slot WHERE status='1' AND doctors_time_id='$resapport->doctor_name'");
    $restime=mysqli_fetch_object($getdoctime);

    $getdoc = mysqli_query($conn, "SELECT * FROM doctors WHERE status='1' AND doc_id='$restime->doctorName_registrationNumber'");
    $resdoc=mysqli_fetch_object($getdoc);

    $getservice = mysqli_query($conn, "SELECT * FROM services WHERE status='1' AND service_id='$resdoc->doctor_services'");
    $resservice=mysqli_fetch_object($getservice);

      
    $getSizes = mysqli_query($conn, "SELECT * FROM bill_sizes WHERE status='1' AND pagetype='3' AND org_id='$org_id'");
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


    $getOrgDetails = mysqli_query($conn, "SELECT address,organization_name FROM organization WHERE status='1' AND org_id='$resapport->org_id'");
    $resOrgDetails = mysqli_fetch_object($getOrgDetails);
    

?>
<!DOCTYPE html>
<html lang="en">
  <head>
  <meta name="viewport" content="width=device-width,initial-scale=1.0,maximum-scale=1.0"/>
    <title>Example 1</title>
    <style>
      @media print {
        .hide-on-print {
          display: none;
        }
      }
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
        width: 21.0cm;
      }
      
      @media print {
        page[size="A4"] {
          width: 21.0cm;
          height: 20.0cm;
          margin: 0;
          padding: 0;
          page-break-after: avoid;
          overflow: hidden;
        }
      }

      a {
        color: #5D6975;
        text-decoration: underline;
      }


      header {
        padding: 0px 0;
        margin-bottom: 0px;
      }

      #logo {
        text-align: center;
      }

      #logo img {
        float: left;
        margin-top: 0px;
        margin-left: 5px;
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

      /* #project {
        float: left;
      } */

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
        margin-top: 20px;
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


      #qrcode {
        width: 150px;
        height: 150px;
        margin: 20px;
      }
    </style>
  </head>
  <body>
  <form method="POST" id="FormId" action="" enctype="multipart/form-data" class="needs-validation " novalidate="">
    <input type="hidden" name="id" id="id" value="<?= $resapport->appoint_id ?>" />
      <page size="A4">
        <div class="row">
          <div class="col-10"></div>
          <div class="col-2">
          </div>
        </div>

        <header class="clearfix">
          <div id="logo">
          <?php
            $SessionUserId = $_SESSION['security_id'];
            $SessionRoleId = $_SESSION['role_id'];
            $SessionOrgId = $_SESSION['org_id'];
            $uploadDir = __DIR__ . '/../../organisation_images/';
            if ($SessionOrgId != "0") {
                $getLogoQuery = "SELECT logo FROM organization WHERE org_id = '$org_id' AND status = '1'";
                $result = mysqli_query($conn, $getLogoQuery);
                
                if ($result) {
                    $org = mysqli_fetch_assoc($result);
                    $logoFileName = $org['logo']; 
                    if (!empty($logoFileName) && file_exists($uploadDir . $logoFileName)) {
                        echo '<img alt="Organization Logo" src="organisation_images/' . $logoFileName . '" style="margin-top: 30px;">';
                    } else {
                        echo '<img alt="Organization Logo" src="assets/img/h360.png" style="margin-top: 30px;" width="150" height="50">';
                    }
                } else {
                    echo '<img alt="Organization Logo" src="assets/img/h360.png" style="margin-top: 30px;" width="150" height="50">';
                }
            } else {
                echo '<img alt="Organization Logo" src="assets/img/h360.png" style="margin-top: 30px;" width="150" height="50">';
            }
            ?>

          </div>
          <div id="company" class="clearfix">
          <table>
            <tr>
              <td style="text-align: left;">
                <b>Date:- </b><br>
                <b>Name:- </b><br>
                <b>Age/Sex:- </b>
              </td>
              <td>
                <?=$bill_date_display?><br>
                <?= $resapport->patient_name ?><br>
                <?= $resapport->age ?>/<?= $resapport->gender ?>
              </td>
            </tr>
          </table>
      </div>
      <div id="project" style="width: 310px; margin-left: 225px; text-align: right;">
        <!-- <img src="" alt=""> -->
          <h4 style="padding-top: 36px;"><?= $resOrgDetails->organization_name ?></h4>
          <p><?= $resOrgDetails->address ?></p>
      </div>
        </header>
        <main>
          <?php
          $id = $_POST['appoint_register_id'];
          $id2 = $_POST['patient_uid'];

          if ($SessionUserId == "1") {
              $getappoint = mysqli_query($conn, "SELECT * FROM appointment_online WHERE appoint_status='1' AND appoint_id='$id2' AND org_id='$org_id'");
          } else {
              $getappoint = mysqli_query($conn, "SELECT * FROM appointment_online WHERE appoint_status='1' AND appoint_id='$id2' AND org_id='$org_id'");
          }

          while ($resapport = mysqli_fetch_object($getappoint)) {
              // Fetch latest prescription for this appointment
              $getuid = mysqli_query($conn, "SELECT * FROM prescripition WHERE status='1' AND patient_uid='$resapport->appoint_unicode' AND org_id='$org_id' ORDER BY prescription_id DESC LIMIT 1") or die(mysqli_error($conn));
              $resuid = mysqli_fetch_object($getuid);

              // Safety check
              if (!$resuid) {
                  echo "<p>No prescription found.</p>";
                  continue;
              }

              $test_data_array = json_decode($resuid->test_id);
              // Fetch Doctor Details
              $getdoctime = mysqli_query($conn, "SELECT * FROM doctors_time_slot WHERE status='1' AND doctors_time_id='$resapport->doctor_name'");
              $restime = mysqli_fetch_object($getdoctime);

              $getdoc = mysqli_query($conn, "SELECT * FROM doctors WHERE status='1' AND doc_id='$restime->doctorName_registrationNumber'");
              $resdoc = mysqli_fetch_object($getdoc);

              $getservice = mysqli_query($conn, "SELECT * FROM services WHERE status='1' AND service_id='$resdoc->doctor_services'");
              $resservice = mysqli_fetch_object($getservice);

          ?>
              <table>
                  <thead>
                      <tr>
                          <th class="service"><b>S.No</b></th>
                          <th class="desc"><b>Date</b></th>
                          <th><b>Test</b></th>
                          <th><b>GST</b></th>
                          <th><b>Actual Test Amount</b></th>
                          <th><b>Billed Amount</b></th>
                      </tr>
                  </thead>
                  <tbody class="text-center">
                      <?php
                      $actual_total = 0;
                      $final_total = 0;
                      $i = 1;

                      if ($test_data_array && is_array($test_data_array)) {
                          foreach ($test_data_array as $res6) {
                              $test = $res6->test_name ?? '';
                              $doctor_price = $res6->doctor_price ?? 0;
                              $standard_price = $res6->standard_price ?? 0;
                              $testid = $res6->test_id ?? '';

                              // Fetch GST for this test
                              $gettest = mysqli_query($conn, "SELECT test_gst FROM tests WHERE status='1' AND test_id='$testid'");
                              $restest = mysqli_fetch_object($gettest);
                              $testgst = $restest->test_gst ?? 0;

                              $actual_total += $standard_price;

                              // Decide billed amount
                              if ($doctor_price != $standard_price) {
                                  $billed_amount = $doctor_price;
                              } else {
                                  $billed_amount = $standard_price;
                              }

                              $final_total += $billed_amount;
                      ?>
                              <tr>
                                  <td><?= $i++; ?></td>
                                  <td><?= date('d-m-Y h:i:s A', strtotime($resuid->create_date_time)) ?></td>
                                  <td><?= htmlspecialchars($test) ?></td>
                                  <td><?= htmlspecialchars($testgst) ?>%</td>
                                  <td>Rs. <?= number_format($standard_price, 2) ?> /-</td>
                                  <td><strong>Rs. <?= number_format($billed_amount, 2) ?> /-</strong></td>
                              </tr>
                      <?php
                          }
                      } else {
                          echo "<tr><td colspan='6'>No test data found.</td></tr>";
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
                  </tbody>
              </table>

              <hr>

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

          <?php
          } // end while appointment
          ?>
          <div id=""></div>
          <div id="notices"></div>
          </main>

        <div class="row">
          <div class="col-10"></div>
          <div class="col-2">
          </div>
        </div>
        <div id="notices" style="margin-top: 30px; margin-left: 45px;">
          <?php
            $GetNote=mysqli_query($conn, "SELECT * FROM bill_sizes WHERE status='1' AND pagetype='3' AND org_id='$org' ORDER BY bill_size_id ASC") or die(mysqli_error($conn));
            $resNote=mysqli_fetch_object($GetNote);
            $Note =$resNote->note;
            if($Note !=""){
              $result= $Note;
            } else{
              $result= "";
            }

          ?>
        <div><b>NOTE:</b></div>
        <div class="notice"><?php echo $result?></div>
      </div>
      </page>
  </form>
  </body>
</html>