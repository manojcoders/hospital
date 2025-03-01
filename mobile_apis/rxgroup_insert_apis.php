<?php
require_once("../config/functions.php");

$SessionUserId = $_POST['security_id'];
$SessionRoleId = $_POST['role_id'];
$SessionOrgId = $_POST['org_id'];

$result = [];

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


if(isTrueValue($rx_group_name) && isTrueValue($medicine) && isTrueValue($type) && isTrueValue($dosage) && isTrueValue($unit) && isTrueValue($when) && isTrueValue($frequency) && isTrueValue($duration) && isTrueValue($quantity) && isTrueValue($notes)) {

    $getAdminRxGroup = mysqli_query($conn,"SELECT rx_group_name FROM rx_groups_names WHERE status='1' AND rx_group_name='$rx_group_name' AND org_id='$SessionOrgId' AND modify_by='$SessionUserId'") or die(mysqli_error($conn));
    $countnum=mysqli_num_rows($getAdminRxGroup);
    if ($countnum > 0) {
        $result = array(
            'status' => "warrning",
            'message' => "RX Groups Name Already Exists !",
            'data' =>[] 
        );
    }else{

    $InsertRxData = mysqli_query($conn, "INSERT INTO rx_groups_names(rx_group_name, status, create_by, modify_by, create_date_time, org_id) VALUES ('$rx_group_name','1','$SessionUserId','$SessionUserId','$datetime','$SessionOrgId')") or die(mysqli_error($conn));
    $rx_group_id = mysqli_insert_id($conn);

    for ($i=0; $i < count($frequen); $i++) {   
        $inTakestr = join(',', $intake);

        $InsertRxData = mysqli_query($conn,"INSERT INTO rx_groups(rx_group_id, rx_group_name, medicine_name, medicine_type, dosage, unit, timing, in_time_period, frequency, duration, quantity, notes, status, created_by, modify_by, org_id, create_date_time) VALUES ('$rx_group_id','$rx_group_name','$medicine1[$i]','$type1[$i]','$dosage1[$i]','$unit1[$i]','$time1[$i]','$inTakestr','$frequen[$i]','$duration1[$i]','$quantity1[$i]','$notes1[$i]','1','$SessionUserId','$SessionUserId','$SessionOrgId','$datetime')") or die(mysqli_error($conn));

        if($InsertRxData){
            $result = array(
                'status' => "success",
                'message' => "RX Groups Added Successfully",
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
} else{
    $result = array(
        'status' => "warning",
        'message' => "Please provide mandatory fields !!!",
        'data' => []
    );
}

echo json_encode($result);
?>