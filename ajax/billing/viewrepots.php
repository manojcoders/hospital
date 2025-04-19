<?php
  require_once("../../config/functions.php");

    $SessionUserId = $_SESSION['security_id'];
    $SessionRoleId = $_SESSION['role_id'];
    $SessionOrgId = $_SESSION['org_id'];


    $id=$_POST['appoint_register_id'];
    $id2=$_POST['patient_uid'];
    $mobile_number=$_POST['mobile_number'];
    $patient_name=$_POST['patient_name'];

    if ($SessionUserId == "1") {
      $getappoint = mysqli_query($conn, "SELECT * FROM appointment_online WHERE appoint_status='1' AND appoint_register_id='$id' AND appoint_unicode='$id2' AND patient_name='$patient_name' AND mobile_number='$mobile_number'");
  } else {
      $getappoint = mysqli_query($conn, "SELECT * FROM appointment_online WHERE appoint_status='1' AND appoint_register_id='$id' AND appoint_unicode='$id2' AND patient_name='$patient_name' AND mobile_number='$mobile_number' AND org_id='$SessionOrgId'");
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

    $getuid=mysqli_query($conn,"SELECT * FROM prescripition WHERE status='1' AND patient_uid='$resapport->appoint_unicode'") or die(mysqli_error($conn));
    $resuid=mysqli_fetch_object($getuid);

    $getdoctime = mysqli_query($conn, "SELECT * FROM doctors_time_slot WHERE status='1' AND doctors_time_id='$resapport->doctor_name'");
    $restime=mysqli_fetch_object($getdoctime);

    $getdoc = mysqli_query($conn, "SELECT * FROM doctors WHERE status='1' AND doc_id='$restime->doctorName_registrationNumber'");
    $resdoc=mysqli_fetch_object($getdoc);

    $getservice = mysqli_query($conn, "SELECT * FROM services WHERE status='1' AND service_id='$resdoc->doctor_services'");
    $resservice=mysqli_fetch_object($getservice);

      
    $getSizes = mysqli_query($conn, "SELECT * FROM bill_sizes WHERE status='1' AND pagetype='3' AND org_id='$org'");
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
    <meta charset="utf-8">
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
        width: <?= $width ?>;
      }
      
      @media print {
        page[size="A4"] {
          width: <?= $width ?>;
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
                $getLogoQuery = "SELECT logo FROM organization WHERE org_id = '$SessionOrgId' AND status = '1'";
                $result = mysqli_query($conn, $getLogoQuery);
                
                if ($result) {
                    $org = mysqli_fetch_assoc($result);
                    $logoFileName = $org['logo']; 
                    if (!empty($logoFileName) && file_exists($uploadDir . $logoFileName)) {
                        echo '<img alt="Organization Logo" src="organisation_images/' . $logoFileName . '" style="margin-top: 30px;">';
                    } else {
                        echo '<img alt="Organization Logo" src="img/org.jpg" style="margin-top: 30px;">';
                    }
                } else {
                    echo '<img alt="Organization Logo" src="img/org.jpg" style="margin-top: 30px;">';
                }
            } else {
                echo '<img alt="Organization Logo" src="img/org.jpg" style="margin-top: 30px;">';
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
                  $id=$_POST['appoint_register_id'];
                  $id2=$_POST['patient_uid'];
                  if($SessionUserId == "1"){
                  $getappoint = mysqli_query($conn, "SELECT * FROM appointment_online WHERE appoint_status='1' AND appoint_register_id='$id' AND appoint_unicode='$id2'");
                  }else{
                      $getappoint = mysqli_query($conn, "SELECT * FROM appointment_online WHERE appoint_status='1' AND appoint_register_id='$id' AND appoint_unicode='$id2' AND org_id='$SessionOrgId'");
                  }
                  while($resapport=mysqli_fetch_object($getappoint)){
                      $getuid=mysqli_query($conn,"SELECT * FROM prescripition WHERE status='1' AND patient_uid='$resapport->appoint_unicode' ORDER BY prescription_id DESC") or die(mysqli_error($conn));
                      $resuid=mysqli_fetch_object($getuid);
                      $datetime=$resuid->create_date_time;
                      // echo $resuid->test_id;

                      $getdoctime = mysqli_query($conn, "SELECT * FROM doctors_time_slot WHERE status='1' AND doctors_time_id='$resapport->doctor_name'");
                      $restime=mysqli_fetch_object($getdoctime);


                      $getdoc = mysqli_query($conn, "SELECT * FROM doctors WHERE status='1' AND doc_id='$restime->doctorName_registrationNumber'");
                      $resdoc=mysqli_fetch_object($getdoc);

                      $getservice = mysqli_query($conn, "SELECT * FROM services WHERE status='1' AND service_id='$resdoc->doctor_services'");
                      $resservice=mysqli_fetch_object($getservice);
              ?>
           <table>
            <thead>
                <tr>
                    <th class="service"><b>S.No</b></th>
                    <th class="desc"><b>Date</b></th>
                    <th><b>Test</b></th>
                    <th><b>Gst</b></th>
                    <th><b>Test Amount</b></th>
                </tr>
            </thead>
            <tbody class="text-center">
                <?php
                // Get test group
                $gettestgroup = mysqli_query($conn, "SELECT * FROM test_group WHERE test_group_id='$resuid->test_group_id'");
                $restest = mysqli_fetch_object($gettestgroup);

                // Decode test_id JSON string
                $test_data_array = json_decode($resuid->test_id);
                $test_id_array = [];

                if ($test_data_array && is_array($test_data_array)) {
                    foreach ($test_data_array as $test_obj) {
                        if (isset($test_obj->test_id)) {
                            $test_id_array[] = intval($test_obj->test_id);
                        }
                    }
                }

                // Prepare test_id string for SQL
                if (!empty($test_id_array)) {
                    $test_id_string = "'" . implode("','", $test_id_array) . "'";

                    // Get all test data from DB
                    $gettests = mysqli_query($conn, "SELECT * FROM tests WHERE test_id IN ($test_id_string)") or die(mysqli_error($conn));

                    if (mysqli_num_rows($gettests) > 0) {
                        $total = 0;
                        $i = 1;
                        while ($res6 = mysqli_fetch_object($gettests)) {
                            $test = $res6->test_name;
                            $PriceTD = "";
                            $GSTTD = "";

                            // If test group has a fixed price
                            if (!empty($restest->test_group_price)) {
                                if ($i == 1) {
                                    $total = $restest->test_group_price;
                                    $GSTTD = '<td rowspan="' . count($test_id_array) . '">-</td>';
                                    $PriceTD = '<td rowspan="' . count($test_id_array) . '" class="center-vertically" >Rs. ' . $restest->test_group_price . ' /-</td>';
                                }
                            } else {
                                $testprice1 = $res6->test_price;
                                $testgst = $res6->test_gst;

                                $total += $testprice1 * $testgst / 100 + $testprice1;

                                $GSTTD = '<td>' . $testgst . '%</td>';
                                $PriceTD = '<td class="center-vertically" >Rs. ' . $testprice1 . ' /- </td>';
                            }
                ?>
                            <tr>
                                <td><?= $i++; ?></td>
                                <td><?= $resuid->create_date ?></td>
                                <td><?= $test ?></td>
                                <?= $GSTTD . $PriceTD ?>
                            </tr>
                <?php
                        }
                    } else {
                        echo "<tr><td colspan='5'>No tests found for these test IDs.</td></tr>";
                    }
                } else {
                    echo "<tr><td colspan='5'>Invalid test ID data.</td></tr>";
                }
                ?>
            </tbody>
        </table>

          <hr>
          <table>
              <tbody>
                  <tr>
                      <td>In Words :</td>
                      <td style="margin-right:20px"><?php echo convertNumber($total); ?></td>
                      <td></td>
                      <td>Total Amount </td>
                      <td> Rs <?php  echo number_format($total, 2, '.', '');?> /-</td>
                  </tr>
              </tbody>
          </table>
            <?php
              }
            ?>
          <div id=""></div>
          <div id="notices">
          </div>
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

  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.0/jquery.min.js"></script>
  <script src="https://cdn.rawgit.com/davidshimjs/qrcodejs/gh-pages/qrcode.min.js"></script>

  </body>
</html>