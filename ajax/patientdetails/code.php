
<?php

require_once("../../config/functions.php");

$patient_id=$_POST['patient_id'];

$sql=mysqli_query($conn,"SELECT * FROM test_report  where test_id");
$res1 = mysqli_fetch_object($sql);

$qry = mysqli_query($conn,"SELECT * FROM patientdetails  where patient_id='$patient_id'") or die(mysqli_error($conn));
$res = mysqli_fetch_object($qry);

echo $patient_name;

?>
               <h4 class="patientName">Patient Name:- <?php echo $res->patient_name;?></h4>
               <h4 class="patientType">Patient Type:- <?php echo $res->patient_type;?></h4>
               <h4 class="date">Date:- <?php echo $res->date;?></h4>
               <h4 class="doctor_name"> Doctor Name:- <?php echo $res->doctor_name;?></h4>
               <h4 class="reason">Reason:- <?php echo $res->reason;?></h4>
               <h4 class="test">Test Reports:- <?php echo $res->test_name;?></h4>
               <h4 class="test">Tests-Performed:- <?php echo $res1->on_tests;?></h4>

