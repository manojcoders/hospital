<?php
require_once "../config/functions.php";

$SessionUserId = $_POST['security_id'];
$SessionRoleId = $_POST['role_id'];
$SessionOrgId = $_POST['org_id'];

$result = [];

$getAdminTest = mysqli_query($conn, "SELECT * FROM tests WHERE status='1' AND org_id='$SessionOrgId' ORDER BY test_id DESC") or die(mysqli_error($conn));
$count = mysqli_num_rows($getAdminTest);
while($resAdminTest = mysqli_fetch_object($getAdminTest)){
    

    $data[] = array(
        'test_id' => $resAdminTest->test_id,
        'test_name' => $resAdminTest->test_name,
        'test_price' => $resAdminTest->test_price,
        'test_gst' => $resAdminTest->test_gst,
        'status' => $resAdminTest->status,
        'created_by' => $resAdminTest->created_by,
        'org_id' => $resAdminTest->org_id
    );

    if ($count > 0) {
        $result = array(
            'status' => "success",
            'message' => "Retrieving data for tests.",
            'data' => $data
        );
    } else {
        $result = array(
            'status' => "failed",
            'message' => "No Data Found !",
            'data' => []
        );
    }
}


echo json_encode($result);

?>