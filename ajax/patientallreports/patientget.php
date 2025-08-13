<?php
require_once("../../config/functions.php");
$patient_uid=$_POST['patient_uid'];
// echo $patient_uid;
?>
<?php
    $qry = mysqli_query($conn,"SELECT * FROM appointment_online WHERE appoint_status='1' AND appoint_unicode='$patient_uid'") or die(mysqli_error($conn));
    
    $res2=mysqli_fetch_object($qry);
        $AppointDate=$res2->appoint_date;
        $PatientName=$res2->patient_name;
        $appoint_unicode=$res2->appoint_unicode;
        $mobile_number=$res2->mobile_number;
        $patient_email=$res2->patient_email;
        $DoctorName=$res2->doctor_name;
        $GetDoctors=mysqli_query($conn,"SELECT doctor_name FROM doctors WHERE doc_id=$res2->doctor_name");
        $resDoctors=mysqli_fetch_object($GetDoctors);
        $doctor=$resDoctors->doctor_name;  
        // echo $doctor;
    //    $i=1;
?> 
 <div class="row">
        <div class="col-12 col-md-10 table-responsive">
        <!-- <b> S.No:<?php echo $i++?></b> -->
        </div>
        <div class="col-12 col-md-2 table-responsive">
            <p> <b>Date : </b> <?php echo $currentDate ?></p>
        </div>
    </div>
        <h6>Patient Details</h6>     
    <div class="col-12 col-md-12 table-responsive mt-1" >
        <span><b>Patient : </b> <?php echo $PatientName?></span>
    </div>
    <div class="col-12 col-md-12 table-responsive mt-1">
        <b>Patient Id : </b> <span><?php echo $appoint_unicode?></span>
    </div>
    <div class="col-12 col-md-12 table-responsive mt-1">
        <b>Email : </b><span><?php echo $patient_email ?></span>
    </div>
    <div class="col-12 col-md-12 table-responsive mt-1">
        <b>Phone No : </b> <span><?php echo  $mobile_number?></span>
    </div>  
 <?php
            $getMedicine=mysqli_query($conn,"SELECT prescription_id FROM prescripition WHERE patient_uid='$patient_uid'") or die(mysqli_error($conn));
            $preArray = array();

                  while ($res5 = mysqli_fetch_object($getMedicine)) {
                    $pre = $res5->prescription_id;
                    $preArray[] = $pre;
                  }
              // echo $preArray ;
                for ($i = 0; $i <count($preArray); $i++) {
                    $prescription_id = $preArray[$i];
                    echo $prescription_id;
                $getPresMedicines=mysqli_query($conn, "SELECT * FROM prescription_medicines  WHERE status='1' AND  prescription_id='$prescription_id'") or die(mysqli_error($conn));
               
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

                    $ptest = array();
                    $getMedicinetable=mysqli_query($conn, "SELECT test_id FROM prescription_medicines  WHERE status='1' AND  prescription_id='$prescription_id'") or die(mysqli_error($conn));
                    while ( $resTest=mysqli_fetch_object($getMedicinetable)) {
                        $p = $resTest->test_id;
                        $ptest=explode(" ",$p);
                        
                      }
                      foreach ($ptest as $test_id) {
                        $getTest = mysqli_query($conn, "SELECT test_name FROM tests WHERE test_id='$test_id'") or die(mysqli_error($conn));
                        $resTest = mysqli_fetch_object($getTest);
                        $test_name = $resTest->test_name;
                      }
                   
                    $createDateTime = $resPresMedic->create_date_time;
                 $date = date("Y-m-d", strtotime($createDateTime));
            ?>
                    
<section id="tableExport1" width="100%">
     
  <div class="col-12 col-md-12" >
     
            <h6>Medicines Report</h6>
            <div class="form-group col-lg-12 col-sm-12" >
              <div class="row">

                        <div class="form-group col-lg-2 col-sm-12  border-bottom">
                                <p class="text-center;"> <b>Medicine Name</b> </p>
                            </div>

                            <div class="form-group col-lg-2 col-sm-12  border-bottom">
                                <p class="text-center;"> <b>Dosage</b> </p>
                            </div>

                            <div class="form-group col-lg-2 col-sm-12  border-bottom">
                            <p class="text-center;"><b>Frequency</b>   </p>
                            </div>

                            <div class="form-group col-lg-2 col-sm-12  border-bottom">
                                <p class="text-center;"> <b>Quantity </b> </p>
                            </div>

                            <div class="form-group col-lg-2 col-sm-12  border-bottom">
                            <p class="text-center;"> <b>Duration</b> </p>
                            </div>
                            <div class="form-group col-lg-2 col-sm-12  border-bottom">
                            <p class="text-center;"> <b>Consultations Date</b> </p>
                            </div>
                       </div>
                       </div>
                    
                    <div class="row">
                          <div class="form-group col-lg-2 col-sm-12 border-bottom">
                                <p class="text-center;"> <?=$res1->medicine_name?></p>
                            
                            </div>

                            <div class="form-group col-lg-2 col-sm-12 border-bottom">
                                <p class="text-center;"> <?=$res2->dosages?></p>
                                
                            </div>

                            <div class="form-group col-lg-2 col-sm-12 border-bottom">
                                <p class="text-center;"> <?=$res4->freq_name;?></p>
                                
                            </div>

                            <div class="form-group col-lg-2 col-sm-12 border-bottom">
                                <p class="text-center;"> <?= $resPresMedic->quantity ?></p>
                              
                            </div>

                            <div class="form-group col-lg-2 col-sm-12 border-bottom">
                                <p class="text-center;"> <?= $resPresMedic->duration?></p>
                              
                            </div>
                            <div class="form-group col-lg-2 col-sm-12 border-bottom">
                                <p class="text-center;"><?php echo $date ?></p>
                              
              </div>
               
                    
            
            </tbody>                         
        
     
    </div>
    <div class="row">
        <div class="col-12 col-md-10 table-responsive">
            
        </div> 
        <div class="col-12 col-md-2 table-responsive  ">
           <p> Mr. <?php echo $doctor ?></p>
            <b>Doctors Signature</b>
        </div>
    </div> 
    <div class="card-header">
          <h3>Appointment Billing</h3>
      </div></br></br>
      <div class="container">
              
              <div class="col-12 col-md-12 col-lg-12">
              
                    <form method="POST" id="FormId" action="" enctype="multipart/form-data" class="needs-validation" novalidate="">
                              <input type="hidden" name="menu_id" id="menu_id" value="" >
                      
                              <div class="row border-bottom">
                                <div class="form-group col-lg-7 col-sm-12 border-end">
                                  <div class="row">
                                  <div class="form-group col-lg-3 col-sm-12 ">
                                    <h3>
                                      <b>LOGO</b>
                                    </h3>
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

                                  $getappoint = mysqli_query($conn, "SELECT * FROM appointment_online WHERE appoint_status='1' AND appoint_unicode='$patient_uid'");
                                  while($resapport=mysqli_fetch_object($getappoint)){

                                    $getpres =  mysqli_query($conn,"SELECT * FROM prescripition WHERE status='1' AND patient_uid='$resapport->appoint_unicode'");
                                    $respres= mysqli_fetch_object($getpres);

                                    

                                    $getpresmedic= mysqli_query($conn, "SELECT * FROM prescription_medicines WHERE prescription_id='$respres->prescription_id'");
                                    $respresmedic=mysqli_fetch_object($getpresmedic);

                                    $gettest= mysqli_query($conn, "SELECT * FROM tests WHERE test_id='$respresmedic->test_id'");
                                    $restest=mysqli_fetch_object($gettest);

                                    $getdoc = mysqli_query($conn, "SELECT * FROM doctors WHERE doc_id='$resapport->doctor_name'");
                                    $resdoc=mysqli_fetch_object($getdoc);
                                    $docfee=$resdoc->doctor_fee;
                                    

                                  ?>
                                    <div class="form-group col-lg-6 col-sm-12">
                                    <p>
                                      Patient Name : <?= $resapport->patient_name?><br>
                                      Age/Sex : <?= $resprescripition->age?>/<?= $resapport->gender?><br>
                                      <!-- Bill no : <?= $resbill->billing_number?><br> -->
                                      
                                    </p>
                                    </div>
                                    <div class="form-group col-lg-6 col-sm-12">
                                      <p>
                                      Bill Date : <?php echo $date ?><br>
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
                              <div class="row">
                              <div class="row border-bottom">
                                
                                  <div class="row ">
                                  <div class="form-group col-lg-7 col-sm-12 ">
                                    <div class="row border-bottom">
                                      <div class="form-group col-lg-3 col-sm-12 text-center">
                                        <!-- <p>SINO</p>
                                        <p><?php echo ++$i ?></p> -->
                                      </div>
                                      <div class="form-group col-lg-9 col-sm-12">
 
                                        
                                      </div>
                                    </div>
                                  </div>
                                  <div class="form-group col-lg-5 col-sm-12">
                                    <div class="row border-bottom">
                              
        
                                      <div class="form-group col-lg-3 col-sm-12 text-center">
                                        
                                      </div> 
                                      <div class="form-group col-lg-3 col-sm-12 text-end">
                                        <!-- <p>Amount (Rs)</p>
                                        <p><?=$resservice->price?></p> -->
                                      </div>
                                      <div class="form-group col-lg-3 col-sm-12 text-end">
                                        <!-- <p>Amount (Rs)</p> -->
                                            
                                        <p><?=$resservice->price?></p>
                                      </div>
                                      
                                    </div>

                                    <p>Doctor fee: <h5>Rs <?=$resdoc->doctor_fee ?>.00</h5></p>
                                  </div>

                              
                                </div>
                                  <div class="row"> 
                                 
                                    <div class="form-group col-lg-12 col-sm-12">
                                      <!-- <p>Received with thanks from <b><?= $resdoc->doctor_name?>.</b> A Sum of <span><?php echo  $total=$resservice->price+$medical->price+$restest->test_price+($resservice->price+$medical->price+$restest->test_price)*$restax->percentage/100;?>/-</span></p> -->
                                      <p>In Words <span style="padding-left: 40px"> : </span>  <?php echo convertNumber($doctorsfee) ?> Rupees only.</span></p>
                                    </div>
                                  </div>
                                </div>   
                                <div class="form-group col-lg-5 col-sm-12">
                                  <!-- <div class="row">
                                    <div class="form-group col-lg-4 col-sm-12"></div>
                                    <div class="form-group col-lg-8 col-sm-12"></div>
                                  </div> -->
                                </div>
                              </div>
                                    <?php
                                    }
                                    ?>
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
                  </form>
              </div>
            </div>
</div> 
        <br/>
        <div class="container">
               <div class="card-header">
                    <h3>Test Billing</h3>
                </div><br>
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

                                      $id=$_GET['patient_uid'];

                                          $getappoint = mysqli_query($conn, "SELECT * FROM appointment_online WHERE appoint_status='1' AND appoint_unicode='$patient_uid'");
                                          while($resapport=mysqli_fetch_object($getappoint)){

                                            $getpres =  mysqli_query($conn,"SELECT * FROM prescripition WHERE status='1' AND patient_uid='$resapport->appoint_unicode'");
                                            $respres= mysqli_fetch_object($getpres);

                                            // echo $respres->prescription_id;

                                            $getpresmedic= mysqli_query($conn, "SELECT * FROM prescription_medicines WHERE prescription_id='$respres->prescription_id'");
                                            $respresmedic=mysqli_fetch_object($getpresmedic);

                                            $gettest= mysqli_query($conn, "SELECT * FROM tests WHERE test_id='$respresmedic->test_id'");
                                            $restest=mysqli_fetch_object($gettest);

                                            $getdoc = mysqli_query($conn, "SELECT * FROM doctors WHERE doc_id='$resapport->doctor_name'");
                                            $resdoc=mysqli_fetch_object($getdoc);
                                            $total=($restest->test_price)*$restest->test_gst/100+$restest->test_price;
                                        
                                          ?>
                                            <div class="form-group col-lg-6 col-sm-12">
                                            <p>
                                              pt Name : <?= $resapport->patient_name?><br>
                                              Age/Sex : <?= $resprescripition->age?>/<?= $resapport->gender?><br>
                                              <!-- Bill no : <?= $resbill->billing_number?><br> -->
                                              <!-- UMR : V4U1224998 -->
                                            </p>
                                            </div>
                                            <div class="form-group col-lg-6 col-sm-12">
                                              <p>
                                              BILL DT : <?php echo date("d/m/Y")?><br>
                                              phone : <?= $resapport->mobile_number?>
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
                                                  <p>Test</p>
                                                  <p>Test Amount</p>
                                                  <p>GST</p>
                                                  <p>Total Amount </p>
                                             </div>
                                                <div class="form-group col-lg-1 col-sm-12 text-end">
                                                  <p>:</p>
                                                  <p>:</p>
                                                  <p>:</p>
                                                  <p>:</p>
                                                </div>
                                            <div class="form-group col-lg-5 col-sm-12 text-end">
                                              <p><?=$restest->test_name?></p>
                                              <p><?=$restest->test_price?></p>
                                              <p><?=$restest->test_gst?></p>
                                              <p>Rs
                                              <?php echo $total?>.00
                                              </p>
                                            </div>
                                          </div>
                                         </div>
                                       </div>

                                      <div class="row">
                                        <div class="form-group col-lg-7 col-sm-12 ">
                                          <div class="row">

                                               
                                            <div class="form-group col-lg-12 col-sm-12">
                                              <p>In Words <span style="padding-left: 40px"> : </span> <span style="padding-left: 40px">    
                                              <?php echo numberconvert($total) ?> Rupees only.</span></p>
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
                                            <?php
                                            }
                                            ?>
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
</div> 
    <?php
                }
            }
            ?>
</section>       
    
<!-- <link rel=stylesheet href=https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/css/bootstrap.min.css >
<script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.0.2/js/bootstrap.bundle.min.js" ></script> -->
      
        
    