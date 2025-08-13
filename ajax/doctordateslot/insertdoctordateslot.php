<?php

require_once("../../config/functions.php");

$msg = 0;


$id = $_POST['hid_id'];
$doctorname = $_POST['doctorname'];
$fromdate = $_POST['fromdate'];
$todate = $_POST['todate'];




    if(!empty($id)){
        $query = ")" or die(error($conn));
        $result = $conn->query($query);
        if($result){
            echo "Inserted Successfully!";
        }
    }

    if ($result == 0 || ($id == "" && $result == 1)) {
        $getdoctorsamedate = mysqli_query($conn, "SELECT fromdate,todate FROM doctor_date_slot WHERE fromdate='$fromdate'AND todate = '$todate'") or die(mysqli_error($conn));
        $countDoctorsamedate = mysqli_num_rows($getdoctorsamedate);
    
        if ($countDoctorsamedate == 0) {
            if ($doctorname != "" && $fromdate != "" && $todate != "") {
                if ($id != "") {
                    $Updatedoctordateslot = mysqli_query($conn, "UPDATE doctor_date_slot SET doctorname='$doctorname', fromdate='$fromdate', todate='$todate', status='1', created_by='$SessionUserId', modified_by='$SessionUserId', create_date_time='$datetime' WHERE id='$id'") or die(mysqli_error($conn));
                    if ($Updatedoctordateslot) {
                        $msg = 2;
                    }
                } else {
                    $Insertdoctordateslot = mysqli_query($conn, "INSERT INTO doctor_date_slot(doctorname, fromdate, todate, status, created_by, modified_by, create_date_time) VALUES ('$doctorname', '$fromdate', '$todate', '1', '$SessionUserId', '$SessionUserId', '$datetime')") or die(mysqli_error($conn));
                    if ($Insertdoctordateslot) {
                        $msg = 1;
                    }
                }
            }
        } else {
            $msg = 3;
        }
    } else {
        $msg = 3;
    }
    

echo $msg;


?>














