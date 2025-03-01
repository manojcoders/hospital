
<?php
require_once("../config/functions.php");

$SessionUserId = $_POST['security_id'];
$SessionRoleId = $_POST['role_id'];
$SessionOrgId = $_POST['org_id'];

$result = [];

    $getAdminconsult = mysqli_query($conn, "SELECT * FROM services WHERE status='1' AND org_id='$SessionOrgId' ORDER BY service_id DESC") or die(mysqli_error($conn));


while($resAdminconsult = mysqli_fetch_object($getAdminconsult)){

    $count = mysqli_num_rows($getAdminconsult);

    $data[] = array(
        'service_id'=>$resAdminconsult->service_id,
        'service_name' => $resAdminconsult->service_name,
        'price' => $resAdminconsult->price,
        'service_GST' => $resAdminconsult->service_GST

    );

if($count > 0){
    $result = array(
        'status' => "success",
        'message' => "Retrieving data for Services.",
        'data' =>$data
    );
} else{
    $result = array(
        'status' => "failed",
        'message' => "No Data Found",
        'data' => []
    );
}
}

echo json_encode($result);
?>