<?php
require_once("../config/functions.php");

$SessionUserId = $_POST['security_id'];
$SessionRoleId = $_POST['role_id'];
$SessionOrgId = $_POST['org_id'];

$result = [];

$service_id = $_POST['service_id'];
$service_name = $_POST['service_name'];
$service_price = $_POST['service_price'];
$services_gst = $_POST['services_gst'];

if($service_name != "" && $service_price != "" && $services_gst != "") {

    if($service_id !="") {
        $getAdminDoctor = mysqli_query($conn, "SELECT service_name FROM services WHERE service_name='$service_name' AND  status='1' AND modified_by='$SessionUserId' AND org_id='$SessionOrgId' AND service_id!='$service_id'") or die(mysqli_error($conn));
        $count=mysqli_num_rows($getAdminDoctor);
        if ($count > 0) {

            $result = array(
                'status' => "warning",
                'message' => " Service Name Already Exists !",
                'data' => []
                );
                
        }else{


        $UpdateserviceData = mysqli_query($conn, "UPDATE services SET service_name='$service_name', price='$service_price', service_GST='$services_gst',modified_by='$SessionUserId' WHERE service_id='$service_id'") or die(mysqli_error($conn));

        if($UpdateserviceData){
            $result = array(
                'status' => "success",
                'message' => "Service Updated Successfully",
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
    } else{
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