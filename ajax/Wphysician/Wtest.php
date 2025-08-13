<?php
require_once("../../config/functions.php");

$result=[];
$gettype=mysqli_query($conn, "SELECT patienttype_id,patient_type FROM patienttype WHERE status='1' ") or die(mysqli_error($conn));
while($restype=mysqli_fetch_object($gettype)){
    $result[]=$restype;  
}

echo json_encode($result);
?>