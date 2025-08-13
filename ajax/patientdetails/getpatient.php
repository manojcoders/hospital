<?php

require_once("../../config/functions.php");

$type_id=$_POST['patienttype_id'];


// $result=[];
// // $getpatient=mysqli_query($conn, "SELECT * FROM patientdetails WHERE patienttype_id='$type_id'") or die(mysqli_error($conn));
// $getpatient=mysqli_query($conn,"SELECT * FROM patienttype INNER JOIN patientdetails ON patienttype.patienttype_id='$type_id' AND patientdetails.patient_id WHERE patienttype.patienttype_id=patientdetails.patienttype_id");
// while ($respatient = mysqli_fetch_object($getpatient)){
//     $result[] = $respatient;
// }

// echo json_encode($result)

$result=[];

    if($type_id == 3){

        $getpatient=mysqli_query($conn, "SELECT * FROM patientdetails WHERE status='1'");
        while($respatient = mysqli_fetch_object($getpatient)){
             $result[]=$respatient;
        }

    }else if($type_id != ""){

        $getpatient=mysqli_query($conn, "SELECT * FROM patientdetails WHERE patienttype_id='$type_id' AND status='1'");
        while($respatient = mysqli_fetch_object($getpatient)){
            $result[]=$respatient;
       }
    }else{

        $result=[];

    }

echo json_encode($result);

?>

