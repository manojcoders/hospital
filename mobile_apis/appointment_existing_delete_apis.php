<?php
require_once("../config/functions.php");

$result = [];

$atmt_id= $_POST['existing_appointment_id'];

if($atmt_id != "" ) {

    $AppointmentQryDelete = mysqli_query($conn,"UPDATE appointment_existing SET appoint_status='0' WHERE atmt_id='$atmt_id'") or die(mysqli_error($conn));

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