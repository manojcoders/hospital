
<?php
require_once("../config/functions.php");

$SessionUserId = $_POST['security_id'];
$SessionRoleId = $_POST['role_id'];
$SessionOrgId = $_POST['org_id'];

$result = [];


$getAdminmedicine = mysqli_query($conn, "SELECT * FROM medicines WHERE status='1' AND org_id='$SessionOrgId' ORDER BY medicine_id DESC") or die(mysqli_error($conn));

$count = mysqli_num_rows($getAdminmedicine);
if($count > 0){
while($resAdminmedicine = mysqli_fetch_object($getAdminmedicine)){

    $getmedicinetype=mysqli_query($conn, "SELECT * FROM madicine_type WHERE status='1' AND type_id='$resAdminmedicine->medicine_type'");
    $resmedicinetype = mysqli_fetch_object($getmedicinetype);

            $data[] =array(
                'medicine_id'=>$resAdminmedicine->medicine_id,
                'medicine_name'=>$resAdminmedicine->medicine_name,
                'scientific_name'=>$resAdminmedicine->scientific_name,
                'medicine_type'=>$resAdminmedicine->medicine_type,
                'medicine_type_name'=>$resmedicinetype->type_name,
                'dosage'=>$resAdminmedicine->dosage,
                'notes'=>$resAdminmedicine->notes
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