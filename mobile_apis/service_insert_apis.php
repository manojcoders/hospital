<?php
require_once("../config/functions.php");

$SessionUserId = $_POST['security_id'];
$SessionRoleId = $_POST['role_id'];
$SessionOrgId = $_POST['org_id'];

$result = [];

$service_name = $_POST['service_name'];
$service_price = $_POST['service_price'];
$services_gst = $_POST['services_gst'];

if(isTrueValue($service_name) && isTrueValue($service_price) && isTrueValue($services_gst)) {
    $getAdminDoctor = mysqli_query($conn, "SELECT service_name FROM services WHERE service_name='$service_name' AND status='1' AND modified_by='$SessionUserId' AND org_id='$SessionOrgId'") or die(mysqli_error($conn));
    $count=mysqli_num_rows($getAdminDoctor);
    if ($count > 0) {
        $result = array(
            'status' => "warning",
            'message' => " Service Name Already Exists !",
            'data' => []
            );
    }else{

    $InserserviceData = mysqli_query($conn, "INSERT INTO services(service_name, price, service_GST,org_id, status,created_by, modified_by) VALUES('$service_name', '$service_price', '$services_gst','$SessionOrgId','1','$SessionUserId', '$SessionUserId')") or die(mysqli_error($conn));

    if($InserserviceData){
        $result = array(
            'status' => "success",
            'message' => "Service Added Successfully",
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
}else{
            $result = array(
            'status' => "warning",
            'message' => "Please provide mandatory fields !!!",
            'data' => []
            );
}


echo json_encode($result);

?>