<?php
require_once("../../config/functions.php");

$msg = 0;

$opd_id = $_POST['opd_id'];
$PatientName = $_POST['PatientName'];
$opd_no = $_POST['opd_no'];
$age = $_POST['age'];
$mobile = $_POST['mobile'];
$email = $_POST['email'];
$amount = $_POST['amount'];
$date_time = $_POST['date_time'];

// $BranchName= $_POST['BranchName'];




if($PatientName != "" && $age != "" && $opd_no != "" ) {
    if($opd_id != "") {
        $UpdateMenuData = mysqli_query($conn, "UPDATE opd SET PatientName='$PatientName', opd_no='$opd_no', age='$age', mobile='$mobile', email='$email',amount='$amount',date_time='$date_time'  WHERE opd_id='$opd_id'") or die(mysqli_error($conn));
        if($UpdateMenuData) {
            $msg = 2;
        }
    } else {
        $InserMenuData = mysqli_query($conn, "INSERT INTO opd(PatientName,opd_no,age,mobile,email,amount,date_time,status) VALUES ('$PatientName', '$opd_no', '$age',  '$mobile','$email','$amount','$date_time','1')") or die(mysqli_error($conn));
        if($InserMenuData) {
            $msg = 1;
        }
    }
}

echo $msg;