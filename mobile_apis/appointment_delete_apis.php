<?php
require_once("../config/functions.php");

$result = [];

$appoint_id= $_POST['appoint_id'];

if($appoint_id != "" ) {

    $AppointmentQryDelete = mysqli_query($conn,"UPDATE appointment_online SET appoint_status='0' WHERE appoint_id='$appoint_id'") or die(mysqli_error($conn));

    if ($AppointmentQryDelete) {
        $result = array(
            'status' => "success",
            'message' => "Appointment Record Deleted Successfully",
            'data' =>[] 
        );
    } else {
        $result = array(
            'status' => "failed",
            'message' => "Error occurred. Please try again !",
            'data' => []
        );
    };
} else {
    $result = array(
        'status' => "failed",
        'message' => "Please provide mandatory fields !!!",
        'data' => []
    );
};

echo json_encode($result);
?>