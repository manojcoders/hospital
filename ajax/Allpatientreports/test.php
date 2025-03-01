<?php
require_once("../../config/functions.php");
$patient_uid=$_POST['patient'];
echo $patient_uid;
?>

<style>


  @media print {
  .custom-print-style {
    width: 100% ;
  }
}

.print-div {
      width: 148mm; /* A4 width is 210mm, so half of it is 105mm */
      height: 210mm; /* A4 height is 297mm */
      border: 1px solid black;
      padding: 10px;
      box-sizing: border-box;
    }

    .form-group {
      margin-bottom: -4px;
    }
</style>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<!-- Main Content -->
<div class="main-content">
  <section class="section">
    <ul class="breadcrumb breadcrumb-style ">
        <li class="breadcrumb-item">
          <h4 class="page-title m-b-0">Test Billing</h4>
        </li>
        <li class="breadcrumb-item">
            <a href="dashboard.php">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-home">
                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                    <polyline points="9 22 9 12 15 12 15 22"></polyline>
                </svg>
            </a>
        </li>
        <li class="breadcrumb-item">Billing</li>
        <li class="breadcrumb-item">Add & Modify Test Billing</li>
    </ul>
    <ul class="breadcrumb breadcrumb-style" >
        <li class="breadcrumb-item" style="z-index: 1; position: absolute; left: 91%; top: 0;">
            <div class="form-group">
            </div>
        </li>
    </ul>
       <div class="card">
                <div class="card-header">
                    <h4>Billing</h4>
                </div>
          
                                            <form action="" method="POST" id="deleteFormId">
                                                <input type="hidden" name="deleteID" id="deleteID" value="" />
                                            </form>
                              <ul class="breadcrumb breadcrumb-style" >
                                  <li class="breadcrumb-item" style="z-index: 1; position: absolute; left: 91%; top: 0;">
                                      <div class="form-group">
                                      </div>
                                  </li>
                              </ul>
            <div class="card" id="printableArea">    
                 <div class="card-header">
                    <h4>Billing</h4>
                </div>

                        <div class="container">
                            <div class="col-12 col-md-12 col-lg-12">
                            
                                  <form method="POST" id="FormId" action="" enctype="multipart/form-data" class="needs-validation" novalidate="">
                                            <input type="hidden" name="menu_id" id="menu_id" value="" >

                                            <div class="row border-bottom">
                                              <div class="form-group col-lg-7 col-sm-12 border-end">
                                                <div class="row">
                                                  <div class="form-group col-lg-3 col-sm-12 ">
                                                    <h1>
                                                      <b>LOGO</b>
                                                    </h1>
                                                  </div>
                                                  <div class="form-group col-lg-9 col-sm-12">
                                                    <h4 class="text-center">
                                                      <b>Health 360</b>
                                                    </h4>
                                                    <p class="text-center">
                                                      VENKOJIPALAM VISAKHAPATNAM - 530017<br>
                                                      ANDHRA PRADESH - INDIA<br>
                                                      PHONE N0: 0891-6829999<br>
                                                    <b>GST N0: 37AAPCS2663H1ZX</b><br>
                                                    <b>BILL OF SUPPLY</b><br>
                                                    <b>OP BILL - CUM - RECEIPT</b>
                                                    </p>
                                                  </div>
                                                </div>
                                              </div>
                                              <div class="form-group col-lg-5 col-sm-12">

                                          <div class="row">
                                            <?php

                                            $id=$_GET['ItemId'];

                                                $getappoint = mysqli_query($conn, "SELECT * FROM appointment_online WHERE appoint_status='1' AND appoint_unicode='$id'");
                                                while($resapport=mysqli_fetch_object($getappoint)){

                                                   $getuid=mysqli_query($conn,"SELECT * FROM prescripition WHERE patient_uid='$resapport->appoint_unicode'") or die(mysqli_error($conn));
                                                   $resuid=mysqli_fetch_object($getuid);
       
                                                  $getdoc = mysqli_query($conn, "SELECT * FROM doctors WHERE doc_id='$resapport->doctor_name'");
                                                  $resdoc=mysqli_fetch_object($getdoc);

                                                  
                                                ?>
                                                  <div class="form-group col-lg-6 col-sm-12">
                                                  <p>
                                                    Patient Name : <?= $resapport->patient_name?><br>
                                                    Age/Sex : <?= $resuid->age?> / <?= $resapport->gender?><br>
                                                    <!-- Bill no : <?= $resbill->billing_number?><br> -->
                                                    <!-- UMR : V4U1224998 -->
                                                  </p>
                                                  </div>
                                                  <div class="form-group col-lg-6 col-sm-12">
                                                    <p>
                                                    Bill Date : <?php echo date("d/m/Y")?><br>
                                                    Phone : <?= $resapport->mobile_number?>
                                                    </p>
                                                  </div>
                                                </div>
                                              </div>
                                            </div>
                                            
                                            <div class="row border-bottom">
                                              <div class="form-group col-lg-7 col-sm-12">
                                                <p class="text-start">Ref By : </p>
                                              </div>
                                              <div class="form-group col-lg-5 col-sm-12">
                                                <p class="text-start">Consultant : Dr.<?= $resdoc->doctor_name?></p>
                                              </div>
                                            </div>
                                            <?php
                                                    $gettest= mysqli_query($conn, "SELECT * FROM tests WHERE test_id='$resuid->test_id'");
                                                    $restest=mysqli_fetch_object($gettest);
                                                    // $sum += $restest['Value'];
                                                    // $test=$restest->test_name;

                                                  //  echo "SELECT * FROM tests WHERE test_id='$resuid->test_id'";

                                                    $test_ids = $resuid->test_id; // Assuming $res5->test_id is a comma-separated string of test IDs

                                                    // Convert the comma-separated string to an array of integers
                                                    $test_id_array = array_map('intval', explode(',', $test_ids));
                                    
                                                    // Convert the array back to a comma-separated string with single quotes for the IN clause
                                                    $test_id_string = "'" . implode("','", $test_id_array) . "'";
                                    
                                                    // Construct the query using the IN clause
                                                    $query = "SELECT * FROM tests WHERE test_id IN ($test_id_string)";
                                    
                                                    $gettests = mysqli_query($conn, $query) or die(mysqli_error($conn));

                                                    if (mysqli_num_rows($gettests) > 0) {
                                                      $total = 0;
                                                        while ($res6 = mysqli_fetch_object($gettests)) {
                                                            $test = $res6->test_name;
                                                            $testprice = $res6->test_price;
                                                            $testgst = $res6->test_gst;

                                                            $total += $testprice*$res6->test_gst/100+$testprice;
                                                           
                                                          // echo "Total Price: $" . $total;
                    
                                                            // $total=($res6->test_price)*$res6->test_gst/100+$res6->test_price;
                                                    ?>
                                           <div class="row ">
                                            <div class="row border-bottom">
                                              <div class="form-group col-lg-7 col-sm-12 ">
                                                <div class="row">
                                                  <div class="form-group col-lg-3 col-sm-12 text-center">
                                                  </div>
                                                  <div class="form-group col-lg-9 col-sm-12">
                                                  </div>
                                                </div>
                                              </div>      
                                              <div class="form-group col-lg-5 col-sm-12">
                                                <div class="row">
                                                  <div class="form-group col-lg-6 col-sm-12">
                                                        <p>Test </p>
                                                        <p>Test Amount</p>
                                                        <p>GST</p>
                                                   </div>
                                                      <div class="form-group col-lg-1 col-sm-12 text-end">
                                                        <p>:</p>
                                                        <p>:</p>
                                                        <p>:</p>                
                                                      </div>
                                                  <div class="form-group col-lg-5 col-sm-12 text-end">
                                                    <p><?php echo $test ?></p>
                                                    <p><?php echo $testprice ?></p>
                                                    <p><?php echo $testgst ?></p>       
                                                    <!-- Rs <?php  echo $total;?></span></p> -->

                                                  </div>
                                                </div>
                                               </div>
                                             </div>
                                                     <?php
                                                     }
                                                  
                                                    } else {
                                                            // No records found
                                                            echo "<p>No tests found for these test IDs.</p>";
                                                        }
                                                    ?>
                                                <?php
                                                  }
                                                  ?>  
                                               <div class="row">
                                                  <div class="form-group col-lg-12 col-sm-12" style="padding-left:70%" >
                                                    <p>Total Amount  <span style="padding-left: 40px"> : </span> <span style="padding-left: 40px">    
                                                    Rs <?php  echo $total;?></span></p>
                                                  </div>
                                                </div>
                                            <div class="row">
                                              <div class="form-group col-lg-7 col-sm-12 ">

                                                <div class="row">
                                                  <div class="form-group col-lg-12 col-sm-12">
                                                    <p>In Words <span style="padding-left: 40px"> : </span> <span style="padding-left: 40px">    
                                                    <?php echo numberConvert($total); ?> Rupees Only</span></p>
                                                  </div>
                                                </div>
                                              </div>  
                                              <div class="form-group col-lg-5 col-sm-12">
                                                <div class="row">
                                                  <div class="form-group col-lg-4 col-sm-12"></div>
                                                  <div class="form-group col-lg-8 col-sm-12"></div>
                                                </div>
                                              </div>
                                            </div>
                                                  
                                                <div class="row">
                                                    <div class="form-group col-lg-7 col-sm-12 ">
                                                      <div class="row">
                                                        <div class="form-group col-lg-12 col-sm-12"></div>
                                                      </div>
                                                    </div>
                                                    <div class="form-group col-lg-5 col-sm-12">
                                                      <div class="row">
                                                        <div class="form-group col-lg-4 col-sm-12"></div>
                                                        <div class="form-group col-lg-8 col-sm-12"></div>
                                                      </div>
                                                    </div>
                                                  </div>
                                                </div>
                                        <div class="card-footer text-center">
                                            <!-- <a href="bill.php" type="button" class="btn btn-primary" name="saveData" id="saveData" value="">BACK</a> -->
                                        </div>
                                 </form>
                            </div>
                            <form action="" method="POST" id="deleteFormId">
                           
                                <input type="hidden" name="deleteID" id="deleteID" value="" />
                            </form>
                          </div>
                          <div class="text-center">
                          <input class="btn btn-primary" type="button" onclick="printDiv('printableArea')" value="print"  style="width:100px"/>
                          </div>                 
                        </div>   

           </div>

</section>
</div>


 


<?php require_once("ajax/footer.php") ?>

<script>

    $("document").ready(function() {
      // getappoint();
      GetName();
      GetPatientID();
      // $appoint_id_array=[];

      $('.existing_patient_name').select2();
    $('.existing_mobile_number').select2();
    });

    function printDiv(divName) {
     var printContents = document.getElementById(divName).innerHTML;
     var originalContents = document.body.innerHTML;

     document.body.innerHTML = printContents;

     window.print();

     document.body.innerHTML = originalContents;
}


    function getappoint() {
        $.ajax({
            url: 'ajax/billing/getappoit.php',
            type: 'get',
            dataType: 'json',
            success: function(data) {
                console.log(data);
            },
            error: function(err) {
                console.log(err);
            }
        });
    }


// onchange name auto number
function GetName() {
  var patient_name = $('#existing_patient_name').val();
  $.ajax({
    url: 'ajax/billing/AppointGetAutoData.php',
    type: 'POST',
    data: { patient_name: patient_name },
    dataType: 'json',
    success: function(data) {
        // console.log(data);
        var optionData = '';
        $.each(data, function(key, val) {
        optionData += '<option value="'+ val.mobile_number +'"> ' + val.mobile_number + ' </option>';
        });
        // $("#existing_mobile_number").html(optionData);
    },
    error: function(err) {
        console.log(err);
    }
  });
}

// onchange name = number auto PAtient ID
function GetPatientID() {
  var patient_name = $('#existing_patient_name').val();
  var patient_number = $('#existing_mobile_number').val();

  $.ajax({
    url: 'ajax/billing/getPatientID.php',
    type: 'POST',
    data: { 
        patient_name: patient_name,
        patient_number: patient_number,
     },
     dataType: 'json',
    success: function(data) {
        // console.log(data);
        var optionData = '';
        $.each(data, function(key, val) {
        optionData += ''+ val.appoint_unicode +'';
        });
      $("#existing_appoint_unicode").val(optionData);
    },
    error: function(err) {
        console.log(err);
    }
  });
}
function myFunction(patient) {
  var patient=  $('#existing_appoint_unicode').val();
  // alert(patient);
  location.replace("bill.php?ItemId=" + patient); 
}



</script>
