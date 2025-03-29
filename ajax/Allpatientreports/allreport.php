<?php
    require_once("../../config/functions.php");
    $patient_name = $_POST['patient_name'];
    $patient_number = $_POST['patient_number'];
    $appoint_register_id=$_POST['appoint_register_id'];
    $patient_uid=$_POST['patient_uid'];
    $org_id=$_POST['org_id'];

    $SessionUserId = $_SESSION['security_id'];
    $SessionRoleId = $_SESSION['role_id'];
    $SessionOrgId = $_SESSION['org_id'];

    if($SessionUserId=="1"){

        $getappoint = mysqli_query($conn, "SELECT * FROM appointment_online WHERE appoint_status='1' AND patient_name='$patient_name' AND mobile_number='$patient_number' AND appoint_register_id='$appoint_register_id' AND appoint_unicode='$patient_uid' AND org_id='$org_id'");

    } else{
        $getappoint = mysqli_query($conn, "SELECT * FROM appointment_online WHERE appoint_status='1' AND patient_name='$patient_name' AND mobile_number='$patient_number' AND appoint_register_id='$appoint_register_id' AND appoint_unicode='$patient_uid' AND org_id='$SessionOrgId'");
    }

    $resapport=mysqli_fetch_object($getappoint);

    $getdoc = mysqli_query($conn, "SELECT * FROM doctors WHERE status='1' AND doc_id='$resapport->doctor_name'");
    $resdoc1=mysqli_fetch_object($getdoc);

    if($SessionUserId=="1"){
        $getMedicine=mysqli_query($conn,"SELECT * FROM prescripition WHERE status='1' AND patient_uid='$resapport->appoint_unicode' AND appoint_register_id='$appoint_register_id' AND org_id='$org_id'") or die(mysqli_error($conn));

    } else{
        $getMedicine=mysqli_query($conn,"SELECT * FROM prescripition WHERE status='1' AND patient_uid='$resapport->appoint_unicode' AND appoint_register_id='$appoint_register_id' AND org_id='$SessionOrgId'") or die(mysqli_error($conn));
    }
    $res5 = mysqli_fetch_object($getMedicine);

?>

<style>
    .form-group {
        margin-bottom: -4px;
    }

    #qrcode1 {
        width: 150px;
        height: 150px;
        margin-top: 20px;
        margin-left: 50px;
    }
</style>
<!-- Prescription View  -->
<div class="col-12 col-md-12">
        <input type="hidden" name="id" id="id" value="<?= $appoint_register_id?>"/>

            <h6 style="margin-left:18px;">Patient Details</h6>
            <div class="row" style="margin-left: 6px;">

                <div class="col-12 col-md-9 table-responsive">
                    <span>
                        <b>Patient Name: </b> <?= $resapport->patient_name?>
                    </span>
                </div>
                <div class="col-12 col-md-3 table-responsive">
                    <p> <b style="margin-left: 53px;">Date : </b> <?= $res5->create_date ?><br>
                </div>
            </div>

            <div class="row" style="margin-top: -25px;margin-left: 6px;">
                <div class="col-12 col-md-9 table-responsive mt-1" style="padding-top:-100px;">
                    <b>Patient Id : </b> <span><?= $resapport->appoint_unicode?></span>
                </div>
                <div class="col-12 col-md-3 table-responsive mt-1" style="padding-top:-100px;">
                    <b style="margin-left: 53px;">Phone No : </b> <span><?= $resapport->mobile_number?>
                </div>
            </div>

            <div class="col-12 col-md-12 table-responsive mt-1" style="margin-left:18px;">
                <b> Age/Sex :</b> <?= $resapport->age ?> / <?= $resapport->gender?><br>
            </div> 

            <div class="row"  style="padding-top: 20px;">
                <table class="table" style="width: 100%;">
                    <thead class="text-center">
                        <tr>
                            <th>Medicine Name</th>
                            <th>Dosage</th>
                            <th>In Take Period</th>
                            <th>Frequency</th>
                            <th>Quantity</th>
                            <th>Duration</th>
                            <th>Consultation date</th>
                        </tr>
                    </thead>
                    <tbody class="text-center">
                        <?php


                                $getPresMedicines=mysqli_query($conn, "SELECT * FROM prescription_medicines  WHERE status='1' AND  prescription_id='$res5->prescription_id'") or die(mysqli_error($conn));
                            
                                while( $resPresMedic = mysqli_fetch_object($getPresMedicines)){
                                    $getMedicine=mysqli_query($conn,"SELECT medicine_name FROM medicines WHERE medicine_id='$resPresMedic->medicine_id'") or die(mysqli_error($conn));
                                    $res1=mysqli_fetch_object($getMedicine);
                                    $medicineName=$res1->medicine_name;

                                    $getDosage= mysqli_query($conn,"SELECT dosages FROM  dosage WHERE dosage_id='$resPresMedic->dosage_id'") or die(mysqli_error($conn));
                                    $res2=mysqli_fetch_object($getDosage);
                                    $dosageName=$res2->dosages;

                                    $getFrequency= mysqli_query($conn,"SELECT freq_name FROM  frequency WHERE freq_id='$resPresMedic->frequency_ids'") or die(mysqli_error($conn));
                                    $res4=mysqli_fetch_object($getFrequency);
                                    $freq_name=$res4->freq_name;
                                    
                                    $getintakepried = $resPresMedic->intake_id;

                                    $ids = explode(',', $getintakepried);
                                    $sanitized_ids = array_map(function ($id) use ($conn) {
                                        return mysqli_real_escape_string($conn, trim($id));
                                    }, $ids);
                                    
                                    $sanitized_ids = array_filter(array_map(function ($id) use ($conn) {
                                        return mysqli_real_escape_string($conn, trim($id));
                                    }, $ids));
                                    
                                    if (empty($sanitized_ids)) {
                                        $sanitized_ids = ['0'];
                                    }
                
                                    $ids_str = implode(',', $sanitized_ids);
                                    
                                    
                                    
                                    $sql = "SELECT intake_name FROM in_take_period WHERE intake_id IN ($ids_str)";
                                    $getsariviesdata = mysqli_query($conn, $sql) or die(mysqli_error($conn));

                                    $getsarviesvie = array();
                                        while ($res11 = mysqli_fetch_object($getsariviesdata)) {
                                            $intake_name = $res11->intake_name;
                                            $getsarviesvie[] = $intake_name;
                                        
                                        }
                                        $all_service_names = implode(', ', $getsarviesvie);

                                        $createDateTime = $resPresMedic->create_date;
                                        $date = date("Y-m-d", strtotime($createDateTime));
                        ?>

                        <tr>
                            <td><?=$res1->medicine_name?></td>
                            <td><?=$res2->dosages?></td>
                            <td><?php echo $all_service_names ?></td>
                            <td><?=$res4->freq_name;?></td>
                            <td><?= $resPresMedic->quantity ?></td>
                            <td><?= $resPresMedic->duration?></td>
                            <td><?= $res5->create_date ?></td>
                        </tr>
                    
                        <?php
                            }
                        ?>

                        <?php
                            // $gettest= mysqli_query($conn, "SELECT * FROM test_group_id WHERE test_group_id='$res5->test_group_id'");
                            // $restest=mysqli_fetch_object($gettest);
                            $test_ids = $res5->test_group_id;
                            // $test_id_array = array_map('intval', explode(',', $test_ids));
                            // $test_id_string = "'" . implode("','", $test_id_array) . "'";
                            if($test_ids) {
                                $gettests =mysqli_query($conn,"SELECT * FROM test_group WHERE test_group_id IN ($test_ids)") or die(mysqli_error($conn));
                                if (mysqli_num_rows($gettests) > 0) {
                                    // $total = 0;
                                    // $i = 1;
                                    while ($res6 = mysqli_fetch_object($gettests)){
                                        $testprice = $res6->test_group_price;
                                    }
                                } else {
                                    $gettests_hs =mysqli_query($conn,"SELECT * FROM tests WHERE test_id IN ($res5->test_id)") or die(mysqli_error($conn));
                                    while ($res6 = mysqli_fetch_object($gettests_hs)){
                                     
                                        $testprice_hs = $res6->test_price;
                                        $testgst_hs = $res6->test_gst;
    
                                        $testprice += $testprice_hs*$testgst_hs/100+$testprice_hs;
                                    }
                                }
                            } else {
                                $testprice = 0;
                            }
                        ?>

                    </tbody>
                </table>
    </div>

    <!--  Report View Buttons -->
    <div class="row" style="margin-top:20px">
        <div class="col-12 col-md-1"> </div>
        <div class="col-12 col-md-4">
            <h6>
                <b >Consultation Fee : </b>
                    Rs. <?= $resdoc1->doctor_fee ?>/-
                <span style="margin-left: 15px;">
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#appoinmentview" style="padding: 3px 20px 3px 20px;">
                        <i class="fas fa-eye"></i>
                    </button>
                </span>
            </h6>
            <!-- <button class="btn btn-primary m-4" data-bs-toggle="modal" data-bs-target="#appoinmentview" >View</button> -->
        </div>
        <div class="col-12 col-md-2" style="cursor: pointer;">
            <!-- <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#appoinmentview" >View</button> -->
        </div>
        <div class="col-12 col-md-4">
            <h6>
                <b >Tests Fee : </b>
                Rs. <?php  echo $testprice;?>/-
                <span style="margin-left: 15px;">
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#testview" style="padding: 3px 20px 3px 20px;">
                        <i class="fas fa-eye"></i>
                    </button>
                </span>
            </h6>
        </div> 
        <div class="col-12 col-md-1"> </div>
    </div>
        <!--  Report View Buttons END-->
</div>
<!-- Prescription View  END-->

<div class="row" style="margin-top:20px">
    <div class="col-12 col-md-10 table-responsive"></div> 
    <div class="col-12 col-md-2 table-responsive  ">
        <p> Mr. <?= $resdoc1->doctor_name?></p>
        <b>Doctors Signature</b>
    </div>
</div>

<!-- Consultation Fee Report -->
<div class="modal fade" id="appoinmentview" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="card" id="printableArea">    
                    <div class="card-header"></div>
                    <div class="container ">
                        <div class="col-12 col-md-12 col-lg-12 ">
                            <form method="POST" id="FormId" action="" enctype="multipart/form-data" class="needs-validation" novalidate="">
                                <input type="hidden" name="menu_id" id="menu_id" value="" >
                                <div class="card-body">
                                    <div class="row">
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

                                                <div class="form-group col-lg-7 col-sm-12">
                                                    <p>
                                                        Patient Name :  <?= $resapport->patient_name?><br>
                                                        Age/Sex : <?= $resapport->age?> / <?= $resapport->gender?><br>
                                                        Bill No: V4BC139292 <br>
                                                        UMR No : V4U122498
                                                    </p>
                                                </div>

                                                <div class="form-group col-lg-5 col-sm-12">
                                                    <p><br>
                                                    Bill Date : </b> <?= $res5->create_date ?><br>
                                                    Phone : <?= $resapport->mobile_number?>
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <hr style="border:1px solid gray">

                                <div class="row">
                                    <div class="form-group col-lg-8 col-sm-12">
                                        <p class="text-start"style=""><b>Consultant</b> :Dr.<?= $resdoc1->doctor_name?></p>
                                    </div>
                                    <div class="form-group col-lg-4 col-sm-12 text-end">
                                        <!-- <p class="text-start"style="padding-left:8px"><b>Ref By :</b> </p> -->
                                    </div>
                                </div>

                                <div class="row ">
                                    <div class="row">
                                        <div class="form-group col-lg-5 col-sm-12">
                                            <div class="row ">
                                                <div class="form-group col-lg-6 col-sm-12" styele="padding-left:20px">
                                                    <p ><b>Consultant Fee</b> 
                                                    <?php
                                                        $value = $resdoc1->doctor_fee; 
                                                        if (strcasecmp($value, "N/A") === 0) {
                                                            echo "N/A";
                                                        } else {
                                                            echo "Rs. " . $value . "/-";
                                                        }
                                                    ?>
                                                </p>
                                                </div>
                                                <div class="form-group col-lg-2 col-sm-12 ">
                                                    <p></p>
                                                </div>
                                                <div class="form-group col-lg-4 col-sm-12 text-start">
                                                    <p id="number"></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>                   
                                </div>

                                <hr style="border:1px solid gray">

                                <div class="row">
                                    <div class="form-group col-lg-12 col-sm-12 ">
                                        <div class="row">
                                            <div class="form-group col-lg-3 col-sm-12 text-start">
                                                <p><b>Payment Mode</b></p>
                                                <p>
                                                    <?php echo $resapport->amount_method; ?>
                                                </p>
                                            </div>
                                            <div class="form-group col-lg-3 col-sm-12 text-start">
                                                <p><b>Payment Number</b></p>
                                                <p>
                                <?php
                                    if ($payment_method == "UPI") {
                                        echo $mobileNumber . "@ybl";
                                    }
                                  ?>
                                  </p>
                                            </div>
                                            <div class="form-group col-lg-3 col-sm-12 text-start">
                                                <p><b>Payment Bank</b></p>
                                            </div>
                                            
                                            <div class="form-group col-lg-3 col-sm-12 ">
                                                <p><b>Receipt Amount</b></p>
                                                <p>
                                                <?php
                                                        $value = $resdoc1->doctor_fee; 
                                                        if (strcasecmp($value, "N/A") === 0) {
                                                            echo "N/A";
                                                        } else {
                                                            echo "Rs. " . $value . "/-";
                                                        }
                                                    ?>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <hr style="border:1px solid gray">

                                <div class="row mb-5">
                                    <div class="form-group col-lg-7 col-sm-12 mb-5">
                                        <div class="row">
                                            <div class="form-group col-lg-12 col-sm-12">
                                                <p> <b>In Words <span style="padding-left: 40px"> : </span> </b>
                                                    <span style="padding-left: 10px" id="words"><?php echo convertNumber($resdoc1->doctor_fee) ?>.</span>
                                                </p>
                                                <span id="words" value=""></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group col-lg-5 col-sm-12 mb-5">
                                        <div class="row">
                                            <div class="form-group col-lg-8 col-sm-12"></div>
                                            <div class="form-group col-lg-4 col-sm-12">
                                                <p> Mr. <?= $resdoc1->doctor_name?></p>
                                                <b>Doctors Signature</b>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row" style="margin-top: -100px;">
                                    <div class="form-group col-lg-7 col-sm-12 ">
                                        <div class="row"> 
                                            <div class="form-group col-lg-12 col-sm-12 qrcode1" id="qrcode1">
                                                <!-- <img src="img/barcode.png" alt="" style="width:250px; float:left"> -->
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group col-lg-5 col-sm-12">
                                        <div class="row">
                                            <div class="form-group col-lg-12 col-sm-12">
                                                <!-- <img src="img/barcode.png" alt="" style="width:250px; float:right"> -->
                                            </div>
                                        <div class="form-group col-lg-8 col-sm-12"></div>
                                        </div>
                                    </div>
                                </div>  

                                <div class="card-footer text-center">
                                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal" value="">Back</button>
                                </div>
                            </form>
                        </div>
                    </div>
                        
                    <form action="" method="POST" id="deleteFormId">
                        <input type="hidden" name="deleteID" id="deleteID" value="" />
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Consultation Fee Report  END-->

<!--  Test Report -->
<div class="modal fade" id="testview" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="card" id="printableArea">    
                    <div class="card-header">
                        <h4>Billing</h4>
                    </div>
                    <form method="POST" id="FormId" action="" enctype="multipart/form-data" class="needs-validation" novalidate="">
                        <div class="container">
                            <div class="col-12 col-md-12 col-lg-12">
                                <input type="hidden" name="menu_id" id="menu_id" value="" >
                                <div class="row">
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
                                    <?php

                                        $getpresmedic= mysqli_query($conn, "SELECT * FROM prescription_medicines WHERE prescription_id='$res5->prescription_id'");
                                        $respresmedic=mysqli_fetch_object($getpresmedic);

                                    ?>
                                    <div class="row">
                                        <div class="form-group col-lg-7 col-sm-12">
                                            <p>
                                                Patient Name : <?= $resapport->patient_name?><br>
                                                Age/Sex : <?= $resapport->age ?> / <?= $resapport->gender?><br>
                                                Bill No: V4BC139292 <br>
                                                UMR No : V4U122498
                                            </p>
                                        </div>
                                        <div class="form-group col-lg-5 col-sm-12">
                                            <p>
                                                <br>
                                                Bill Date : </b> <?= $res5->create_date ?><br>
                                                Phone : <?= $resapport->mobile_number?>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <hr style="border:1px solid gray">
                                            
                            <div class="row">
                                <div class="form-group col-lg-8 col-sm-12">
                                    <p class="text-start" style="padding-left:38px"><b>Consultant</b> : Dr.<?= $resdoc1->doctor_name?></p>
                                </div>
                                <div class="form-group col-lg-4 col-sm-12 text-end">
                                    <!-- <p class="text-start"><b>Ref By :</b> </p> -->
                                </div>
                            </div>

                            <hr style="border:1px solid gray">

                            <div class="row "  style=" padding-top: 20px;">
                                <table class="table" style="width: 100%;">
                                    <thead class="text-center">
                                        <tr>
                                            <th>S.no</th>
                                            <th>Date</th>
                                            <th>Test</th>
                                            <th>GST</th>
                                            <th>Test Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody class="text-center" >  
                                        <?php
                                             $gettestgroup= mysqli_query($conn, "SELECT * FROM test_group WHERE test_group_id='$res5->test_group_id'");
                                            $restest=mysqli_fetch_object($gettestgroup);
                                            $test_ids = $res5->test_id;
                                            if($test_ids) {
                                                $test_id_array = array_map('intval', explode(',', $test_ids));
                                                $test_id_string = "'" . implode("','", $test_id_array) . "'";
                                                $testprice = $restest->test_group_price;
                                                $gettests =mysqli_query($conn,"SELECT * FROM tests WHERE test_id IN ($test_ids)") or die(mysqli_error($conn));
                                                if (mysqli_num_rows($gettests) > 0) {
                                                    $total = 0;
                                                    $i = 1;
                                                    while ($res6 = mysqli_fetch_object($gettests)){
                                                        $test = $res6->test_name;
                                                        $PriceTD = "";
                                                        $GSTTD = "";
                                                        
                                                        if ($testprice) { 
                                                            if($i == 1) {
                                                                $total = $testprice;
    
                                                                $GSTTD = '<td rowspan="' . count($test_id_array) . '">-</td>';
                                                                $PriceTD = '<td rowspan="' . count($test_id_array) . '" class="center-vertically" >Rs. ' . $restest->test_group_price .' /-</td>';
                                                            }
                                                        } else { 
    
                                                            $testprice1 = $res6->test_price;
                                                            if(!$testprice1) {
                                                                $testprice1 = 0;
                                                            }
                                                            $testgst = $res6->test_gst;
    
                                                            $total += $testprice1*$res6->test_gst/100+$testprice1;
                                                            
                                                            $GSTTD = '<td>' . $testgst . '%</td>';
                                                            $PriceTD = '<td class="center-vertically" >Rs. ' . $testprice1 . ' /- </td>';
                                                        }
                                   
                                             ?>               
                                            <tr>
                                                <td><?=$i++;?></td>
                                                <td><?php echo $res5->create_date  ?></td>
                                                <td><?php echo $test ?></td>
                                                <?=$GSTTD . $PriceTD?>
                                            </tr>
                                            <?php
                                                    }
                                                } else {
                                                    // No records found
                                                    echo "<p>No tests found for these test IDs.</p>";
                                                }
                                            } else {
                                                // No records found
                                                echo "<p>No tests found for these test IDs.</p>";
                                            }
                                        ?>
                                    </tbody> 
                                   
                                       
                                </table>

                                <div class="form-group col-lg-12" style=" padding-top: 0px;">       
                                    <div class="row">
                                        <div class="form-group col-lg-8 col-sm-5" style=" padding-left:55px;" >
                                            <p><b> In Words <span > : </span> </b><span >    
                                            <?php echo convertNumber($total); ?>.</span></p>
                                        </div>
                                        <div class="form-group col-lg-4 col-sm-5" style=" padding-left:70px;" >
                                            <h6>Total Amount  <span style=" padding-left:10px;" > : </span> <span style=" padding-left:10px;">    
                                            Rs <?php  echo $total;?>/-</span></h6>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="form-group col-lg-7 col-sm-12 ">
                                    <div class="row">
                                        <div class="form-group col-lg-12 col-sm-12 qrcode1" id="qrcode1">
                                            <!-- <img src="img/barcode.png" alt="" style="width:250px; float:left"> -->
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group col-lg-5 col-sm-12">
                                    <div class="row">
                                        <div class="form-group col-lg-12 col-sm-12">
                                            <p style="margin-left: 180px;" class="mt-5"> Mr. <?= $resdoc1->doctor_name?></p>
                                            <b style="margin-left: 180px;">Doctors Signature</b>
                                        </div>
                                        <div class="form-group col-lg-8 col-sm-12"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card-footer text-center">
                            <button type="button" class="btn btn-primary" data-bs-dismiss="modal" value="">Back</button>
                        </div>
                    </form>
                </div>
            </div>
                    
        </div>   
    </div>
</div>
<!--  Test Report END-->
<script>

function generateQRCode(data, containers) {
    var billId = data[0].bill_id;
    var appointRegisterId = data[0].appoint_register_id;
    var patientId = data[0].appoint_unicode;
    var patientName = data[0].patient_name;

    containers.forEach(function(container) {
        var qrcode = new QRCode(container, {
            text: Bill_Id: ${billId}\nAppointment_Id: ${appointRegisterId}\nPatient_Id: ${patientId}\nPatient_Name: ${patientName},
            width: 128,
            height: 128,
        });
    });
}

var id = $("#id").val();
var containers = document.querySelectorAll('.qrcode1');

$.ajax({
    url: "ajax/Allpatientreports/QRCodeinAllPatients.php",
    type: 'POST',
    data: {
        id: id
    },
    dataType: 'json',
    success: function (response) {
        console.log(response);
        generateQRCode(response, containers);
    },
    error: function (err) {
        console.log(err);
    }
});


</script>
