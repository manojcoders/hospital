<?php
require_once("../config/functions.php");

$SessionUserId = $_POST['security_id'];
$SessionRoleId = $_POST['role_id'];
$SessionOrgId = $_POST['org_id'];

$result = [];

    $getPayment_method = mysqli_query($conn, "SELECT payment_method_id, payment_method FROM payment_method WHERE status='1' AND org_id='$SessionOrgId' ORDER BY payment_method_id ASC") or die(mysqli_error($conn));
        
    $count = mysqli_num_rows($getPayment_method);

    if($count > 0){
        while($resPayment=mysqli_fetch_object($getPayment_method)) {
            $data[] =array(
                'payment_method_id'=>$resPayment->payment_method_id,
                'payment_method'=>$resPayment->payment_method
            );

        $result = array(
            'status' => "success",
            'message' => "Retrieving data for Medicines.",
            'data' =>$data
        );

    
    }
 } else{
        $result = array(
            'status' => "failed",
            'message' => "No Data Found",
            'data' => []
        );
    }


    echo json_encode($result);
?>