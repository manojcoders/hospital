<?php
require_once("../config/functions.php");

$SessionUserId = $_POST['security_id'];
$SessionRoleId = $_POST['role_id'];
$SessionOrgId = $_POST['org_id'];

$result = [];

$rx_group_id = $_POST['rx_group_id'];
$rx_group_name = $_POST['rx_group_name'];
$medicine = $_POST['medicine'];
$type = $_POST['type'];
$dosage = $_POST['dosage'];
$unit = $_POST['unit'];
$time = $_POST['time'];
$when = $_POST['when'];
$frequency = $_POST['frequency'];
$duration = $_POST['duration'];
$quantity = $_POST['quantity'];
$notes = $_POST['notes'];

$frequen=explode(',',$frequency);
$intake=explode(',',$when);
$duration1=explode(',',$duration);
$quantity1=explode(',',$quantity);
$notes1=explode(',',$notes);
$medicine1=explode(',',$medicine);
$type1=explode(',',$type);
$unit1=explode(',',$unit);
$time1=explode(',',$time);
$dosage1=explode(',',$dosage);

if($rx_group_name != "" && $medicine != "" && $type != "" && $dosage != "" && $unit != "" && $when != "" && $frequency != "" && $duration != "" && $quantity != "" && $notes != "") {
    if($rx_group_id != "") {

        $getAdminRxGroup = mysqli_query($conn,"SELECT rx_group_name FROM rx_groups_names WHERE status='1' AND rx_group_name='$rx_group_name' AND rx_group_id!='$rx_group_id'  AND org_id='$SessionOrgId' AND modify_by='$SessionUserId'") or die(mysqli_error($conn));
        $countnumber1=mysqli_num_rows($getAdminRxGroup);

        if ($countnumber1 > 0) {
            $result = array(
                'status' => "warrning",
                'message' => "RX Groups Name Already Exists !",
                'data' =>[] 
            );
        }else{
    
        $UpdateRxData = mysqli_query($conn, "UPDATE rx_groups_names SET  rx_group_name='$rx_group_name',modify_by='$SessionUserId' WHERE rx_group_id='$rx_group_id'") or die(mysqli_error($conn));

        $deleteOldRxData = mysqli_query($conn, "DELETE FROM rx_groups WHERE rx_group_id='$rx_group_id'") or die(mysqli_error($conn));

        for ($i=0; $i < count($frequen); $i++) {
            $inTakestr = join(',', $intake);
                $InsertRxData = mysqli_query($conn,"INSERT INTO rx_groups(rx_group_id, rx_group_name, medicine_name, medicine_type, dosage, unit, timing, in_time_period, frequency, duration, quantity, notes, status, created_by, modify_by, org_id, create_date_time) VALUES('$rx_group_id','$rx_group_name','$medicine1[$i]','$type1[$i]','$dosage1[$i]','$unit1[$i]','$time1[$i]','$inTakestr','$frequen[$i]','$duration1[$i]','$quantity1[$i]','$notes1[$i]','1','$SessionUserId','$SessionUserId','$SessionOrgId','$datetime')") or die(mysqli_error($conn));
            
            if($InsertRxData){
                $result = array(
                    'status' => "success",
                    'message' => "RX Groups Updated Successfully",
                    'data' =>[]
                );
            } else{
                $result = array(
                    'status' => "failed",
                    'message' => "Error occurred. Please try again !",
                    'data' => []
                );
            }


        }
    }
    }else{
        $result = array(
            'status' => "warning",
            'message' => "Please provide mandatory fields !!!",
            'data' => []
        );
    }
} else{
    $result = array(
        'status' => "warning",
        'message' => "Please provide mandatory fields !!!",
        'data' => []
    );
}

echo json_encode($result);

?>