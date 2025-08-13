<?php
require_once("../../config/functions.php");

$msg = 0;

$custom_id = $_POST['custom_id'];
$Patient_id = $_POST['Patient_id'];
$Gender = $_POST['Gender'];
$Age = $_POST['Age'];
$Email = $_POST['Email'];
$Mobile = $_POST['Mobile'];
$VisitDate = $_POST['VisitDate'];
// $testStatus = $_POST['testStatus'];

// $BranchName= $_POST['BranchName'];




if($Patient_id != "" && $Age != "" && $Gender != "" ) {
    if($custom_id != "") {
        $UpdateMenuData = mysqli_query($conn, "UPDATE customreport SET Patient_id='$Patient_id', Gender='$Gender', Age='$Age', Email='$Email', Mobile='$Mobile',VisitDate='$VisitDate' WHERE custom_id='$custom_id'") or die(mysqli_error($conn));
        if($UpdateMenuData) {
            $msg = 2;
        }
    } else {
        $InserMenuData = mysqli_query($conn, "INSERT INTO customreport(Patient_id,Gender,Age,Email,Mobile,VisitDate,status) VALUES ('$Patient_id', '$Gender', '$Age',  '$Email','$Mobile','$VisitDate','1')") or die(mysqli_error($conn));
        if($InserMenuData) {
            $msg = 1;
        }
    }
}

echo $msg;