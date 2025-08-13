<?php
  require_once("config/functions.php");

  $SessionUserId = $_SESSION['security_id'];
  $SessionRoleId = $_SESSION['role_id'];
  $SessionOrgId = $_SESSION['org_id'];


  $id=$_GET['ItemId'];

  $getAppoint = mysqli_query($conn, "SELECT * FROM appointment_existing WHERE appoint_status='1' AND atmt_id='$id'");
  $resAppoint=mysqli_fetch_object($getAppoint);
  $payment_method = $resAppoint->amount_method;
  $payment = $resAppoint->amount;
  $mobileNumber = $resAppoint->mobile_number;
  $BillId = $resAppoint->bill_id;

    $getDoc = mysqli_query($conn, "SELECT * FROM doctors_time_slot WHERE doctors_time_id='$resAppoint->doctor_name'");
    $resDoc=mysqli_fetch_object($getDoc);
    $fee=$resDoc->doctor_fee;

    $getDoc1 = mysqli_query($conn, "SELECT * FROM doctors WHERE doc_id='$resAppoint->doctor_name'");
    $resDoc1=mysqli_fetch_object($getDoc1);
    $fee=$resDoc1->doctor_fee;  

    $getUid=mysqli_query($conn,"SELECT * FROM prescripition WHERE patient_uid='$resAppoint->appoint_unicode'") or die(mysqli_error($conn));
    $resUid=mysqli_fetch_object($getUid);


    // $getSizes = mysqli_query($conn, "SELECT * FROM bill_sizes WHERE status='1' AND pagetype='1' AND org_id='$resAppoint->org_id'");
    // $resData = mysqli_fetch_object($getSizes);
    
    // $top = "100px";
    // $bottom = "0px";
    
    // if (!empty($resData->top)) {
    //     $top = $resData->top;
    // }
    
    // if (!empty($resData->bottom)) {
    //     $bottom = $resData->bottom;
    // }
    
    // $getSingleSize = mysqli_query($conn, "SELECT w_size, h_size FROM pagessize WHERE status='1' AND size_id='$resData->sizes'");
    // $resSingleData = mysqli_fetch_object($getSingleSize);
    
    $width = '21cm';
    $height = '29.7cm';
    
    // if (!empty($resSingleData->w_size)) {
    //     $width = $resSingleData->w_size;
    // }
    
    // if (!empty($resSingleData->h_size)) {
    //     $height = $resSingleData->h_size;
    // }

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
        /* border-top: 1px solid  #5D6975;
        border-bottom: 1px solid  #5D6975; */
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
<form method="POST" id="FormId" action="" enctype="multipart/form-data" class="needs-validation" novalidate="">
  <page size="A4" id="A4">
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
                   if (!empty($logoFileName)) {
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
      <!-- <h1>INVOICE 3-2-1</h1> -->
      <div id="company" class="clearfix">
        <div>
          <table>
            <tr>
              <td>
                <b>Date:- </b><br>
                <b>Name:- </b><br>
                <b>Age/Sex:- </b>
              </td>
              <td>
                <?php echo date("d/m/Y")?><br>
                <?= $resAppoint->patient_name?><br>
                <?= $resAppoint->age ?>/<?= $resAppoint->gender?>
              </td>
            </tr>
          </table>
        </div>
      </div>
      <div id="project" style="width: 310px;text-align: right;margin-left: 236px;">
        <!-- <img src="" alt=""> -->
          <h4 style="padding-top: 36px;"><?= $resOrgDetails->organization_name ?></h4>
          <p><?= $resOrgDetails->address ?></p>
      </div>
    </header>
    <input type="hidden" name="id" id="id" value="<?= $resapport->appoint_id ?>" />
    <main>
      <table>
        <thead>
          <tr>
            <th class="service"></th>
            <th class="desc"></th>
            <th></th>
            <th></th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td class="service"><b>Consultant :</b></td>
            <td class="desc">  Dr.<?= $resDoc1->doctor_name?></td>
            <td class="unit"></td>
            <td class="qty"></td>
            <td class="total"></td>
          </tr>
          <tr>
            <td class="service"><b>Consultation fee :</b></td>
            <td class="desc">                                
              <?php
                $value = "$payment"; 
                if (strcasecmp($value, "N/A") === 0) {
                    echo "N/A";
                } else {
                    echo "Rs. " . $value . "/-";
                }
              ?>
            </td>
            <td class="unit"></td>
            <td class="qty"></td>
            <td class="total"></td>
          </tr>
          <tr>
            <td class="service"><b>Payment Mode</b></td>
            <td class="desc"><b>Payment Number</b></td>
            <td class="unit">Payment Bank</td>
            <td class="qty"></td>
            <td class="total">Receipt Amount</td>
          </tr>
          <tr>
            <td class="service"><?php echo $payment_method ;?></td>
            <td class="desc"><?php echo $mobileNumber; ?>@ybl</td>
            <td class="unit"></td>
            <td class="qty"></td>
            <td class="total">
              <?php
                $value = "$payment"; 
                if (strcasecmp($value, "N/A") === 0) {
                    echo "N/A";
                } else {
                    echo "Rs. " . $value . "/-";
                }
              ?>
            </td>
          </tr>
          <tr>
            <td class="grand total">In Words :</td>
            <td class="grand total"><?php echo convertNumber($value) ?>.</td>
            <td class="grand total"></td>
            <td class="grand total">GRAND TOTAL</td>
            <td class="grand total">
            <?php
                $value = "$payment"; 
                if (strcasecmp($value, "N/A") === 0) {
                    echo "N/A";
                } else {
                    echo "Rs. " . $value . "/-";
                }
              ?>
            </td>
          </tr>
        </tbody>
      </table>
      <div id="qrcode" >
      <img src="./img/drpandasheartcare.png" alt="" width="150px" height="150px">
      </div>
    </main>
    <div class="row">
      <div class="col-10" ></div>
        <div class="col-2" >
        </div>
      </div>
      <div id="notices">
      <?php
        $GetNote=mysqli_query($conn, "SELECT * FROM bill_sizes WHERE status='1' AND pagetype='1' AND org_id='$resSingleData->org_id' ORDER BY bill_size_id ASC") or die(mysqli_error($conn));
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
    <!-- <footer> </footer> -->
  </page>
</form>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.0/jquery.min.js"></script>
  <script src="https://cdn.rawgit.com/davidshimjs/qrcodejs/gh-pages/qrcode.min.js"></script>

  <script>
    setTimeout(() => {
      capture()
    }, 1000)
    // one
    //   function generateQRCode(data) {
    //     var billId = 'http://vulcantunnel.com:8000/socialLinks/';
    //     // var appointRegisterId = data[0].appoint_register_id;
    //     // var patientId = data[0].appoint_unicode;
    //     // var patientName = data[0].patient_name;
    //     var qrcode = new QRCode(document.getElementById("qrcode"), {
    //         text: `${billId}`,
    //         width: 128,
    //         height: 128,
    //     });
    //   }
    // var id= $("#id").val();
    // $.ajax({
    //     url: "ajax/billing/QRCodePatientData.php",
    //     type: 'POST',
    //     data: {
    //       id:id
    //     },
    //     dataType: 'json',
    //     success: function (response) {
    //         // console.log(response);
    //         generateQRCode(response);
    //     },
    //     error: function (err) {
    //         console.log(err);
    //     }
    // }); 


    // // two
    // function generateQRCodeTwo(data) {
    //   var billId = data[0].bill_id;
    //   var appointRegisterId = data[0].appoint_register_id;
    //   var patientId = data[0].appoint_unicode;
    //   var patientName = data[0].patient_name;
    //   var qrcode = new QRCode(document.getElementById("qrcodeOne"), {
    //       text: `Bill_Id: ${billId}\nAppointment_Id: ${appointRegisterId}\nPatient_Id: ${patientId}\nPatient_Name: ${patientName}`,
    //       width: 128,
    //       height: 128,
    //   });
    // }
    // var id= $("#id").val();
    // $.ajax({
    //     url: "ajax/billing/QRCodePatientData.php",
    //     type: 'POST',
    //     data: {
    //       id:id
    //     },
    //     dataType: 'json',
    //     success: function (response) {
    //         // console.log(response);
    //         generateQRCodeTwo(response);
    //     },
    //     error: function (err) {
    //         console.log(err);
    //     }
    // });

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