<?php
require_once("../../config/functions.php");
$id=$_session['doctors_time_id'];

$result = [];



    $get=mysqli_query($conn,"SELECT *  FROM doctors_time_slot WHERE doctors_time_id ") or die(mysqli_error($conn));
    while ($res = mysqli_fetch_object($get)) {
        $result[] = $res;
    }


echo json_encode($result);

?>