<?php
require_once("../../config/functions.php");

$msg = 0;

$lab_id = $_POST['lab_id'];
$Test_Number = $_POST['Test_Number'];
$Test_Category = $_POST['Test_Category'];
$Test_Description = $_POST['Test_Description'];
$Report_heading = $_POST['Report_heading'];
$charges = $_POST['charges'];
$Report_delivery = $_POST['Report_delivery'];
$testStatus = $_POST['testStatus'];

// $BranchName= $_POST['BranchName'];




if($Test_Number != "" && $Test_Description != "" && $Test_Category != "" ) {
    if($lab_id != "") {
        $UpdateMenuData = mysqli_query($conn, "UPDATE laboratory_add_test SET Test_Number='$Test_Number', Test_Category='$Test_Category', Test_Description='$Test_Description', Report_heading='$Report_heading', charges='$charges',Report_delivery='$Report_delivery',testStatus='$testStatus'  WHERE lab_id='$lab_id'") or die(mysqli_error($conn));
        if($UpdateMenuData) {
            $msg = 2;
        }
    } else {
        $InserMenuData = mysqli_query($conn, "INSERT INTO laboratory_add_test(Test_Number,Test_Category,Test_Description,Report_heading,charges,Report_delivery,testStatus,status) VALUES ('$Test_Number', '$Test_Category', '$Test_Description',  '$Report_heading','$charges','$Report_delivery','$testStatus','1')") or die(mysqli_error($conn));
        if($InserMenuData) {
            $msg = 1;
        }
    }
}

echo $msg;