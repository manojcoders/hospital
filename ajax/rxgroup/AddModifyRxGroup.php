<?php
require_once("../../config/functions.php");

$msg = 0;

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];

$rx_group_id = $_POST['rx_group_id'];
$rx_group_name = $_POST['rx_group_name'];
$medicine = $_POST['medicine'];
$type = $_POST['type'];
$dosage = $_POST['dosage'];
$unit = $_POST['unit'];
$time = $_POST['time'];
$when = $_POST['when'];
// echo json_encode($when);
// return;
$frequency = $_POST['frequency'];
$duration = $_POST['duration'];
$quantity = $_POST['quantity'];
$notes = $_POST['notes'];
$organizations = $_POST['organizations'];

$addorgid= "AND org_id='$SessionOrgId'";

if($SessionUserId == "1"){
$addorgid="";
}

if($rx_group_name != "" && $medicine != "" && $type != "" && $dosage != "" && $unit != "" && $when != "" && $frequency != "" && $duration != "" && $quantity != "" && $notes != "") {
    if($rx_group_id != "") {
        $getAdminRxGroup = mysqli_query($conn,"SELECT rx_group_name FROM rx_groups_names WHERE status='1' AND rx_group_name='$rx_group_name' AND rx_group_id!='$rx_group_id' $addorgid") or die(mysqli_error($conn));
        $result=mysqli_num_rows($getAdminRxGroup);
        if ($result == 0) {
            if($SessionUserId == "1"){
                $UpdateRxData = mysqli_query($conn, "UPDATE rx_groups_names SET  rx_group_name='$rx_group_name',modify_by='$SessionUserId', org_id='$organizations' WHERE rx_group_id='$rx_group_id'") or die(mysqli_error($conn));
                $deleteOldRxData = mysqli_query($conn, "DELETE FROM rx_groups WHERE rx_group_id='$rx_group_id'") or die(mysqli_error($conn));
                for ($i=0; $i < count($frequency); $i++) {
                    $inTakestr = join(',', $when[$i]);
                    $InsertRxSubData = mysqli_query($conn,"INSERT INTO rx_groups(rx_group_id, rx_group_name, medicine_name, medicine_type, dosage, unit, timing, in_time_period, frequency, duration, quantity, notes, status, created_by, modify_by, org_id, create_date_time) VALUES ('$rx_group_id','$rx_group_name','$medicine[$i]','$type[$i]','$dosage[$i]','$unit[$i]','$time[$i]','$inTakestr','$frequency[$i]','$duration[$i]','$quantity[$i]','$notes[$i]','1','$SessionUserId','$SessionUserId','$organizations','$datetime')") or die(mysqli_error($conn));
                }
                $msg = 2;
            } else{
                $UpdateRxData = mysqli_query($conn, "UPDATE rx_groups_names SET  rx_group_name='$rx_group_name',modify_by='$SessionUserId' WHERE rx_group_id='$rx_group_id'") or die(mysqli_error($conn));
                $deleteOldRxData = mysqli_query($conn, "DELETE FROM rx_groups WHERE rx_group_id='$rx_group_id'") or die(mysqli_error($conn));
                for ($i=0; $i < count($frequency); $i++) {
                    $inTakestr = join(',', $when[$i]);
                    $InsertRxSubData = mysqli_query($conn,"INSERT INTO rx_groups(rx_group_id, rx_group_name, medicine_name, medicine_type, dosage, unit, timing, in_time_period, frequency, duration, quantity, notes, status, created_by, modify_by, org_id, create_date_time) VALUES ('$rx_group_id','$rx_group_name','$medicine[$i]','$type[$i]','$dosage[$i]','$unit[$i]','$time[$i]','$inTakestr','$frequency[$i]','$duration[$i]','$quantity[$i]','$notes[$i]','1','$SessionUserId','$SessionUserId','$SessionOrgId','$datetime')") or die(mysqli_error($conn));
                }
                $msg = 2;
            }
        }else{
            $msg = 3;
        }
    }else{

        $getAdminRxGroup = mysqli_query($conn,"SELECT rx_group_name FROM rx_groups_names WHERE status='1' AND rx_group_name='$rx_group_name' $addorgid") or die(mysqli_error($conn));

        $result=mysqli_num_rows($getAdminRxGroup);
        if ($result > 0) {
            $msg = 3;
            
        } else{
            if($SessionUserId == "1"){
                if($organizations !=""){
                    $InsertRxData = mysqli_query($conn, "INSERT INTO rx_groups_names(rx_group_name, status, create_by, modify_by, create_date_time, org_id) VALUES ('$rx_group_name','1','$SessionUserId','$SessionUserId','$datetime','$organizations')") or die(mysqli_error($conn));
                    $rx_group_id = mysqli_insert_id($conn);
                    for ($i=0; $i < count($frequency); $i++) {
                        $inTakestr = join(',', $when[$i]);
                        $InsertRxSubData = mysqli_query($conn,"INSERT INTO rx_groups(rx_group_id, rx_group_name, medicine_name, medicine_type, dosage, unit, timing, in_time_period, frequency, duration, quantity, notes, status, created_by, modify_by, org_id, create_date_time) VALUES ('$rx_group_id','$rx_group_name','$medicine[$i]','$type[$i]','$dosage[$i]','$unit[$i]','$time[$i]','$inTakestr','$frequency[$i]','$duration[$i]','$quantity[$i]','$notes[$i]','1','$SessionUserId','$SessionUserId','$organizations','$datetime')") or die(mysqli_error($conn));
                    }
                    $msg = 1;
               }
            } else{
                    if($SessionOrgId !=""){
                        $InsertRxData = mysqli_query($conn, "INSERT INTO rx_groups_names(rx_group_name, status, create_by, modify_by, create_date_time, org_id) VALUES ('$rx_group_name','1','$SessionUserId','$SessionUserId','$datetime','$SessionOrgId')") or die(mysqli_error($conn));
                        $rx_group_id = mysqli_insert_id($conn);
                        for ($i=0; $i < count($frequency); $i++) {
                            $inTakestr = join(',', $when[$i]);
                            $InsertRxSubData = mysqli_query($conn,"INSERT INTO rx_groups(rx_group_id, rx_group_name, medicine_name, medicine_type, dosage, unit, timing, in_time_period, frequency, duration, quantity, notes, status, created_by, modify_by, org_id, create_date_time) VALUES ('$rx_group_id','$rx_group_name','$medicine[$i]','$type[$i]','$dosage[$i]','$unit[$i]','$time[$i]','$inTakestr','$frequency[$i]','$duration[$i]','$quantity[$i]','$notes[$i]','1','$SessionUserId','$SessionUserId','$SessionOrgId','$datetime')") or die(mysqli_error($conn));
                        }
                        $msg = 1;
                    } 
            }
        }
    }
}
echo $msg;
?>
