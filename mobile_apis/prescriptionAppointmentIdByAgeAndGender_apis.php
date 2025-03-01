<?php
require_once "../config/functions.php";

$result = [];

if (isset($_POST['org_id'], $_POST['appointment_id'])) {
    $SessionUserId = $_POST['security_id'];
    $SessionRoleId = $_POST['role_id'];

    $SessionOrgId = $_POST['org_id'];
    $AppointmentId = $_POST['appointment_id'];

    if (!empty($SessionOrgId)) {
        $query1 = "SELECT * FROM appointment_online WHERE appoint_status='1' AND appoint_register_id='$AppointmentId' AND org_id='$SessionOrgId'";
        $result1 = mysqli_query($conn, $query1) or die(mysqli_error($conn));
    
        $query2 = "SELECT * FROM appointment_existing WHERE appoint_status='1' AND appoint_register_id='$AppointmentId' AND org_id='$SessionOrgId'";
        $result2 = mysqli_query($conn, $query2) or die(mysqli_error($conn));

        $options = array();

        while ($row1 = mysqli_fetch_object($result1)) {
            $options[] = $row1;
        }

        while ($row2 = mysqli_fetch_object($result2)) {
            $options[] = $row2;
        }

        $isDataIdentical = count($options) > 0 ? true : false;

        $data = [];

        foreach ($options as $option) {
            $Keyvalue = $option->age;
            $Keyvalue2 = $option->gender;

            $data[] = array(
                'age' => $Keyvalue,
                'gender' => $Keyvalue2
            );
        }

        $result = array(
            'status' => "success",
            'message' => "Retrieving data for Appointment Age and Gender.",
            'data' => $data
        );
    } else {
        $result = array(
            'status' => "warning",
            'message' => "Please provide mandatory fields !!!",
            'data' => []
        );
    }
} else {
    $result = array(
        'status' => "warning",
        'message' => "Please provide all required fields.",
        'data' => []
    );
}

echo json_encode($result);
?>
