<?php
require_once("config/functions.php");
$id=$_GET['ItemId'];

// echo $id;

    $getAppoint = mysqli_query($conn, "SELECT * FROM appointment_online WHERE appoint_status='1' AND appoint_id='$id'");
    $resAppoint=mysqli_fetch_object($getAppoint);
    $payment_method = $resAppoint->amount_method;
    $payment = $resAppoint->amount;
    $mobileNumber = $resAppoint->mobile_number;
    $BillId = $resAppoint->bill_id;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css" />
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-tokenfield/0.12.0/css/bootstrap-tokenfield.min.css">
    <link rel='shortcut icon' type='image/x-icon' href="assets/img/health.png" />
<style>

  @media print {
    .custom-print-style {
      width: 100% !important;
    }
  }
  .main-content {
      /* padding-left: 30px; */
      /* padding-right: 20px; */
      /* padding-top: 30px; */
      width: 100%;
      height: 100%;
      /* position: relative; */
      margin-top: 10px;
  }

  .form-group {
        margin-bottom: -4px;
  }

  #qrcode {
    width: 150px;
    height: 150px;
    margin: 20px;
  }
  #qrcodeOne{
    width: 150px;
    height: 150px;
    margin: 20px 0px 0px 280px;
    text-align: right;
  }
</style>
</head>
<body>
<!-- Main Content -->
<div class="main-content custom-print-style capture">
  <section class="section ">
    <div class="container  ">
        <div class="col-12 col-md-12 col-lg-12 ">
            <div class="card ">
                <form method="POST" id="FormId" action="" enctype="multipart/form-data" class="needs-validation" novalidate="">
                    <input type="hidden" name="menu_id" id="menu_id" value="" >
                    <div class="card-body">
                        <div class="row">
                          <div class="form-group col-lg-7 col-sm-12 border-end">
                            <div class="row">
                              <div class="form-group col-lg-4 col-sm-12 ">
                              <?php
                                  $SessionUserId = $_SESSION['security_id'];
                                  $SessionRoleId = $_SESSION['role_id'];
                                  $SessionOrgId = $_SESSION['org_id'];

                                  $getOrgDetails = mysqli_query($conn, "SELECT address,organization_name FROM organization WHERE status='1' AND org_id='$resAppoint->org_id'");
                                  $resOrgDetails = mysqli_fetch_object($getOrgDetails);
                                  

                                  if($SessionOrgId =="0"){
                                  ?>
                                  <img alt="image" src="assets/img/h360.png" width="200px" height="150px" >
                                  <?php
                                  } else{}
                                  ?>
              <!-- img alt="image" src="img/<?php echo $ProfileData->image_url; ?> " width="200px" height="200px" style="margin-top: -10px;"> --> 
                              </div>
                              <div class="form-group col-lg-8 col-sm-12" style="text-align: right">
                                <h2 class="mt-5 pt-3">
                                  <?php
                                  if($SessionUserId == "1"){
                                    $qry = mysqli_query($conn, "SELECT * FROM organization WHERE status='1' AND org_id='$resAppoint->org_id'") or die(mysqli_error($conn));
                                  } else{
                                    $qry = mysqli_query($conn, "SELECT * FROM organization WHERE org_id='$SessionOrgId'") or die(mysqli_error($conn));
                                  }
                                    $res = mysqli_fetch_object($qry);
                                  ?>
                                  <b><?= $res->organization_name?></b>
                                </h2>
                                <p class="" style="padding-left: 25px">
                                  <?= $res->address?>
                                </p>
                              </div>
                            </div>
                          </div>
                          <div class="form-group col-lg-5 col-sm-12">
                            
                          <div class="row">
                        <?php
                              $getDoc = mysqli_query($conn, "SELECT * FROM doctors_time_slot WHERE doctors_time_id='$resAppoint->doctor_name'");
                              $resDoc=mysqli_fetch_object($getDoc);
                              $fee=$resDoc->doctor_fee;

                              $getDoc1 = mysqli_query($conn, "SELECT * FROM doctors WHERE doc_id='$resAppoint->doctor_name'");
                              $resDoc1=mysqli_fetch_object($getDoc1);
                              $fee=$resDoc1->doctor_fee;  

                              $getUid=mysqli_query($conn,"SELECT * FROM prescripition WHERE patient_uid='$resAppoint->appoint_unicode'") or die(mysqli_error($conn));
                              $resUid=mysqli_fetch_object($getUid);
                            
                            ?>
                              <div class="form-group col-lg-7 col-sm-12 mt-5 pt-3">
                              <p>
                                Patient Name : <?= $resAppoint->patient_name?><br>
                                Age/Sex : <?= $resAppoint->age ?> / <?= $resAppoint->gender?><br>
                                Bill No: <?= $BillId ?> <br>
                                UMR No : V4U122498
                              </p>
                              </div>
                              <div class="form-group col-lg-5 col-sm-12 mt-5 pt-3">
                                <br>
                                <p>
                                Bill Date : <?php echo date("d/m/Y")?><br>
                                Phone : <?= $resAppoint->mobile_number?>
                                </p>
                              </div>
                            </div>
                          </div>
                        </div>
                        <hr style="border:1px solid gray">
                          <input type="hidden" name="id" id="id" value="<?= $resAppoint->appoint_id ;?>"/>
                        <div class="row">
                          <div class="form-group col-lg-9 col-sm-12">
                            <p class="text-start" style="padding-left:17px"><b>Consultant</b> <span style="padding-left: 56px;">:</span> <span style="padding-left: 25px">Dr . <?= $resDoc1->doctor_name?></span></p>
                          </div>
                          <div class="form-group col-lg-3 col-sm-12 text-end">
                          <!-- <p class="text-start" style="padding-left:33px"><b>Ref By :</b> </p> -->
                          </div>  
                        </div>
                        <div class="row ">
                        <div class="row">
                          <div class="form-group col-lg-5 col-sm-12">
                            <div class="row ">
                              <div class="form-group col-lg-5 col-sm-12">
                                    <p style="padding-left:25px"><b>Consultation fee </b> <span style="padding-left: 19px;">:</span></p>
                                </div>
                                  <div class="form-group col-lg-3 col-sm-12 text-start">
                                  <?php
                                  $value = "$payment"; 
                                  if (strcasecmp($value, "N/A") === 0) {
                                      echo "N/A";
                                  } else {
                                      echo "Rs. " . $value . "/-";
                                  }
                                  ?>
                                  </div>
                              <div class="form-group col-lg-3 col-sm-12 text-start">
                                <!-- <?php
                                  $value = "$payment"; 
                                  if (strcasecmp($value, "N/A") === 0) {
                                      echo "N/A";
                                  } else {
                                      echo "Rs. " . $value . "/-";
                                  }
                                  ?> -->
                                <p id="number">
                                </p>
                              </div>
                            </div>
                            </div>
                          </div>                  
                        </div>
                        <hr style="border:1px solid gray">
                            <div class="row">
                            <div class="form-group col-lg-12 col-sm-12 ">
                              <div class="form-group col-lg-2 col-sm-12 text-start">
                                <p><b>Payment Mode</b></p>
                                <p><?php echo $payment_method ;?></p>
                              </div>
                              <div class="form-group col-lg-2 col-sm-12 text-start">
                                <p><b>Payment Number</b></p>
                                <p>
                                  <?php 
                                    if ($payment_method == "UPI") {
                                        echo $mobileNumber . "@ybl";
                                    }
                                  ?>
                                </p>
                              </div><div class="form-group col-lg-2 col-sm-12 text-start">
                                <p><b>Payment Bank</b></p>
                              </div>
                              <div class="form-group col-lg-5 col-sm-12 text-end">
                                <p><b>Receipt Amount</b></p>
                                <?php
                                  $value = "$payment"; 
                                  if (strcasecmp($value, "N/A") === 0) {
                                      echo "N/A";
                                  } else {
                                      echo "Rs. " . $value . "/-";
                                  }
                                  ?>
                              </div>
                              <div class="form-group col-lg-9 col-sm-12">
                              </div>
                            </div>
                          </div>
                          <hr style="border:1px solid gray">
                        <div class="row">
                          <div class="form-group col-lg-7 col-sm-12 ">
                            <div class="row">
                              <div class="form-group col-lg-12 col-sm-12">
                                <p style="padding-left:20px">In Words <span style="padding-left:20px"> : </span> <span style="padding-left: 10px" id="words"><?php echo convertNumber($value) ?>. </span></p>
                                <span id="words" value=""></span>
                              </div>
                            </div>
                          </div>
                          <div class="form-group col-lg-5 col-sm-12">
                            <div class="row">
                              <div class="form-group col-lg-4 col-sm-12">
                              </div>
                              <div class="form-group col-lg-8 col-sm-12"></div>
                            </div>
                          </div>
                        </div>


                        <div class="row">
                          <div class="form-group col-lg-7 col-sm-12 ">
                            <div class="row">
                              <div class="form-group col-lg-12 col-sm-12 " id="qrcode">
                              <!-- <img src="img/barcode.png" alt="" style="width:250px; float:left"> -->
                              <img src="./img/drpandasheartcare.png" alt="" width="150px" height="150px">
                              </div>
                            </div>
                          </div>
                          <div class="form-group col-lg-5 col-sm-12">
                            <div class="row">
                            <div class="form-group col-lg-12 col-sm-12" id="">
                              <!-- <img src="img/barcode.png" alt="" style="width:250px; float:right"> -->
                              </div>
                              <div class="form-group col-lg-8 col-sm-12"></div>
                            </div>
                          </div>
                        </div>
                    </div>  


                </form>
            </div>
        </div>
        
        <form action="" method="POST" id="deleteFormId">
            <input type="hidden" name="deleteID" id="deleteID" value="" />
        </form>
    </div>
  </section>
</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.0/jquery.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-tokenfield/0.12.0/bootstrap-tokenfield.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/dom-to-image/dist/dom-to-image.min.js"></script>
<script src="https://unpkg.com/jspdf@latest/dist/jspdf.umd.min.js"></script>
<script src="https://cdn.rawgit.com/davidshimjs/qrcodejs/gh-pages/qrcode.min.js"></script>

<script>

function addScript(url) {
    var script = document.createElement('script');
    script.type = 'application/javascript';
    script.src = url;
    document.head.appendChild(script);
}
addScript('https://raw.githack.com/eKoopmans/html2pdf/master/dist/html2pdf.bundle.js');

// import domtoimage from 'dom-to-image';
// import jsPDF from 'jspdf';

window.jsPDF = window.jspdf.jsPDF;

async function capture() {
  var divs = document.getElementsByClassName("capture");

  for (let i = 0; i < divs.length; i++) {
    const node = divs[i];
    var worker = html2pdf().set({
      jsPDF: { 
        orientation: "landscape",
        unit: "px",
        format: [1250, 900],
      },
      html2canvas:  {scale: 2, height: 900, width: 1250, x: 140, y: -80},
      image: { type: 'png', quality: 1 },
      margin:       -10,
    }).from(node).save();

    // const dataUrl = await domtoimage.toPng(node, { quality: 1 });
    // const img = new Image();
    
    // img.src = dataUrl;

    // img.onload = function () {
    //   const doc = new jsPDF({
    //     unit: "px",
    //     format: [img.height, img.width]
    //   });
    //   doc.addImage(img, 'PNG', -100, 0, node.scrollWidth,node.scrollHeight);

    //   doc.save("AppointmentBill.pdf");
    // };
  }
}

setTimeout(() => {
  capture()
}, 1000)
// one
  // function generateQRCode(data) {
  //   var billId = 'http://vulcantunnel.com:8000/socialLinks/';
  //   // var appointRegisterId = data[0].appoint_register_id;
  //   // var patientId = data[0].appoint_unicode;
  //   // var patientName = data[0].patient_name;
  //   var qrcode = new QRCode(document.getElementById("qrcode"), {
  //       text: ${billId},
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
  //         generateQRCode(response);
  //     },
  //     error: function (err) {
  //         console.log(err);
  //     }
  // });


// two
  // function generateQRCodeTwo(data) {
  //   var billId = 'http://vulcantunnel.com:8000/socialLinks/';
  //   // var appointRegisterId = data[0].appoint_register_id;
  //   // var patientId = data[0].appoint_unicode;
  //   // var patientName = data[0].patient_name;
  //   var qrcode = new QRCode(document.getElementById("qrcodeOne"), {
  //       text: ${billId},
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



</script>



</body>
</html>