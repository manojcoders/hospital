<?php
require_once("ajax/header.php");

?>
<style>
.main-sidebar {
    box-shadow: 0 4px 25px 0 rgba(0,0,0,.1);
    position: fixed;
    top: 0;
    height: 100%;
    width: 250px;
    background-color: #fff;
    z-index: 880;
    left: 0;
    display: none;
}

.main-content {
    padding-left: 30px;
    padding-right: 20px;
    padding-top: 30px;
    width: 100%;
    position: relative;
}

.navbar .nav-link.nav-link-user {
    color: #fff;
    font-weight: 600;
    display: none;
    padding-right: 12px !important;
}

</style>

<!-- Main Content -->

<div class="main-content">
    <section class="section">
        <!-- <ul class="breadcrumb breadcrumb-style ">
            <li class="breadcrumb-item">
                <h4 class="page-title m-b-0">Setting</h4>
            </li>
            <li class="breadcrumb-item active">Add/Modify prescription Details</li>
        </ul>
        
        <ul class="breadcrumb breadcrumb-style" >
            <li class="breadcrumb-item" style="z-index: 1; position: absolute; left: 91%; top: 0;">
                <div class="form-group">
                    
                </div>
            </li>
        </ul> -->

        <div class="col-12 col-md-12 col-lg-12">
            <div class="card">
                <div class="card-header">
                    <!-- <h4>prescription Details</h4> -->
                </div>
                
                <form method="POST" id="FormId" action="" enctype="multipart/form-data" class="needs-validation" novalidate="">
                    <input type="hidden" name="menu_id" id="menu_id" value="" >
                    <div class="card-body">
                        <div class="row">

                            <div class="form-group col-lg-5 col-sm-12 ">
                                <h4>ORGANIZATION</h4>
                                <h5 >Doctor Name</h5>
                                <h6 >Designation</h6>
                                <p > Id.No:- 123455789</p>
                            </div>

                            <div class="form-group col-lg-4 col-sm-12 ">
                                <span>LOGO</span>
                                <img src="" alt="LOG">
                            </div>

                            <div class="form-group col-lg-3 col-sm-12 ">
                                <h4>  Clinic Centre </h4>
                                <h5> Address :- </h5>
                                <h6 >Phone No :- </h6>
                                <!-- <p > Day :- </p> -->
                            </div>


                            <div class="form-group col-lg-6 col-sm-12 border-bottom">
                                <p class="float:left;">S.No :- </p>
                            </div>

                            <div class="form-group col-lg-3 col-sm-12 border-bottom">
                            </div>

                            <div class="form-group col-lg-3 col-sm-12 border-bottom">
                            <p class="float:right;">Date :- <b><?php echo $currentDate ?></b></p>
                            </div>
                                <?php

                                $id=$_GET['ItemId'];
                                                
                                $getprescription = mysqli_query($conn,"SELECT * FROM prescripition WHERE status='1' AND prescription_id='$id'") or die(mysqli_error($conn));
                                $resprescription = mysqli_fetch_object($getprescription);

                                ?>

                            <div class="form-group col-lg-9 col-sm-12">
                                <p> Patient Name :- <b><?= $resprescription->patientName; ?></b></p>
                                <p> Patient Id :- <b><?= $resprescription->patient_id; ?></b></p>
                                <p> Gender :- <b><?= $resprescription->gender; ?></b></p>
                                <p> Age :- <b><?= $resprescription->age; ?></b></p>
                                <!-- <p> Addresprescriptions :- </p> -->
                            </div>

                            <div class="form-group col-lg-3 col-sm-12">
                                <p class=""> Patient Issus :-</p>
                            </div>
                            <hr>

                            <div class="form-group col-lg-3 col-sm-12  border-bottom">
                                <p class="text-center;"> <b>Medicine Name</b> </p>
                            </div>

                            <div class="form-group col-lg-2 col-sm-12  border-bottom">
                                <p class="text-center;"> <b>Dosage</b> </p>
                            </div>

                            <div class="form-group col-lg-2 col-sm-12  border-bottom">
                            <p class="text-center;"> <b>In Take Period</b>  </p>
                            </div>

                            <div class="form-group col-lg-2 col-sm-12  border-bottom">
                                <p class="text-center;"> <b>Frequency</b> </p>
                            </div>

                            <div class="form-group col-lg-3 col-sm-12  border-bottom">
                            <p class="text-center;"> <b>Duration</b> </p>
                            </div>

                            <?php
                                // echo "SELECT * FROM prescription_medicines WHERE status='1' AND pm_id='$id'";

                                $id=$_GET['ItemId'];
                              
                                $getPresmedicines=mysqli_query($conn, "SELECT * FROM prescription_medicines  WHERE status='1' AND  pm_id='$id'") or die(mysqli_error($conn));

                                while($resPresmedic = mysqli_fetch_object($getPresmedicines)){
                                    // echo "SELECT medicine_name FROM medicines WHERE medicine_id='$resPresmedic->medicine_id'";
                                  
                                    $getmedicine=mysqli_query($conn,"SELECT medicine_name FROM medicines WHERE medicine_id='$resPresmedic->medicine_id'") or die(mysqli_error($conn));
                                    $res1=mysqli_fetch_object($getmedicine);
                                    $medicinename=$res1->medicine_name;
    
                                    $getdosage= mysqli_query($conn,"SELECT dosages FROM  dosage WHERE dosage_id='$resPresmedic->dosage_id'") or die(mysqli_error($conn));
                                    $res2=mysqli_fetch_object($getdosage);
                                    $dosagename=$res2->dosages;

                                    $getperiod= mysqli_query($conn,"SELECT intake_name FROM  in_take_period WHERE intake_id='$resPresmedic->intake_id'") or die(mysqli_error($conn));
                                    $res3=mysqli_fetch_object($getperiod);
                                    $in_take_period=$res3->intake_name;

                                    $intake=json_encode(explode(" ",$in_take_period));
                                    // echo $intake;

                                    $getfrequency= mysqli_query($conn,"SELECT freq_name FROM  frequency WHERE freq_id='$resPresmedic->frequency_ids'") or die(mysqli_error($conn));
                                    $res4=mysqli_fetch_object($getfrequency);
                                    $freq_name=$res4->freq_name;

                                    $gettests= mysqli_query($conn,"SELECT test_name FROM  tests WHERE test_id='$resPresmedic->test_id'") or die(mysqli_error($conn));
                                    $res5=mysqli_fetch_object($gettests);
                                    $test=$res5->test_name;

                                    // echo $medicinename;

                            ?>


                            <div class="form-group col-lg-3 col-sm-12 border-bottom">
                                <p class="text-center;"> 1.<?php echo $medicinename?></p>
                                <p class="text-center;"> 2.</p>
                                <p class="text-center;"> 3.</p>
                                <p class="text-center;"> 4.</p>
                                <p class="text-center;"> 5.</p>
                            </div>

                            <div class="form-group col-lg-2 col-sm-12 border-bottom">
                                <p class="text-center;"> 1.<?php  echo $dosagename?></p>
                                <p class="text-center;"> 2.</p>
                                <p class="text-center;"> 3.</p>
                                <p class="text-center;"> 4.</p>
                                <p class="text-center;"> 5.</p>
                            </div>

                            <div class="form-group col-lg-2 col-sm-12 border-bottom">
                                <p class="text-center;"> 1.<?php echo $in_take_period?></p>
                                <p class="text-center;"> 2.</p>
                                <p class="text-center;"> 3.</p>
                                <p class="text-center;"> 4.</p>
                                <p class="text-center;"> 5.</p>
                            </div>

                            <div class="form-group col-lg-2 col-sm-12 border-bottom">
                                <p class="text-center;"> 1.<?php echo $freq_name?></p>
                                <p class="text-center;"> 2.</p>
                                <p class="text-center;"> 3.</p>
                                <p class="text-center;"> 4.</p>
                                <p class="text-center;"> 5.</p>
                            </div>

                            <div class="form-group col-lg-3 col-sm-12 border-bottom">
                                <p class="text-center;"> 1.<?= $resPresmedic->duration?></p>
                                <p class="text-center;"> 2.</p>
                                <p class="text-center;"> 3.</p>
                                <p class="text-center;"> 4.</p>
                                <p class="text-center;"> 5.</p>
                            </div>
                           
                            <div class="form-group col-lg-12 col-sm-12">
                                <p>Tests :-  </p>
                                <p> <?php echo $test ?></p>
                                <p> CPR </p>
                            </div>

                            <?php
                                }

                            ?>
                            <div class="form-group col-lg-12 col-sm-12">
                                <p>Advice Given :- </p>
                                <p>* AVOID OILY AND SPICY FOOD</p>
                            </div>


                            
                            <div class="form-group col-lg-5 col-sm-12">
                            <p class=""> Barcode</p>
                            </div>
                            <div class="form-group col-lg-4 col-sm-12">
                            </div>
                            <div class="form-group col-lg-3 col-sm-12">
                                <h6 class=";">Doctor's Signature :-</h6>
                                <p>M.B.B.S</p>
                            </div>

                        </div>
                    </div>

                    <div class="card-footer text-center">
                        <button class="btn btn-primary" name="Print" id="Print" value=""> Print </button>
                        <a class="btn btn-primary" name="back" id="back" href="prescription.php"> Back </a>
                    </div>
                </form>
            </div>

            <!-- <div class="card">
                <div class="card-header">
                    <h4>Menus List</h4>
                </div>

                <div class="card-body">
                    <div class="col-12 col-md-12 table-responsive">
                        <table class="table" id="tableExport1" style="width:100%;">
                            <thead class="text-center">
                                <tr>
                                    <th> S.No </th>
                                    <th> MENU NAME </th>
                                    <th> MENU Type </th>
                                    <th> Order </th>
                                    <th> URL </th>
                                    <th> Parent Menu </th>
                                    <th> Class Name </th>
                                    <th> Icon </th>
                                    <th> Created By </th>
                                    <th> Action </th>
                                </tr>
                            </thead>
                            <tbody id="showMenusData">
                            </tbody>                            
                        </table>
                        
                    </div>
                </div>
            </div> -->

        </div>
        

        <form action="" method="POST" id="deleteFormId">
            <input type="hidden" name="deleteID" id="deleteID" value="" />
        </form>

    </section>

</div>

