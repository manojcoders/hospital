<?php
require_once("../config/functions.php");

$SessionUserId = $_POST['security_id'];
$SessionRoleId = $_POST['role_id'];
$SessionOrgId = $_POST['org_id'];

$data = [];

$getmadicine=mysqli_query($conn,"SELECT * FROM medicines WHERE status='1' AND org_id='$SessionOrgId' AND medicine_id") or die(mysqli_error($conn));
while($resmedicine=mysqli_fetch_object($getmadicine)){

$medicine =  $resmedicine->medicine_name;
$madicine_type =  $resmedicine->medicine_type;
$unit = $resmedicine->dosage;
$medicine_id = $resmedicine->medicine_id;

}

$data[]=[
    'medicine_id'=>$medicine_id,
    'medicine_name'=> $medicine,
    'medicineType'=> $madicine_type,
    'unit'=>$unit
];

$result = array(
    'status' => "success",
    'message' => "Retrieving data for Medicines.",
    'data' =>$data
);

echo json_encode($result);
?>