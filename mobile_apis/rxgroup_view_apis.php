<?php
require_once("../config/functions.php");

$SessionUserId = $_POST['security_id'];
$SessionRoleId = $_POST['role_id'];
$SessionOrgId = $_POST['org_id'];

$result = [];


$getAdminRx_groups1 = mysqli_query($conn, "SELECT  * FROM rx_groups_names WHERE status='1' AND org_id='$SessionOrgId' ORDER BY rx_group_id DESC") or die(mysqli_error($conn));

$count = mysqli_num_rows($getAdminRx_groups1);

while($getAdminRx_group1 = mysqli_fetch_object($getAdminRx_groups1)){
    $rx_group_id=$getAdminRx_group1->rx_group_id;
    $rx_groups_names=$getAdminRx_group1->rx_group_name;
  

$getAdminRx_groups = mysqli_query($conn, "SELECT  * FROM rx_groups WHERE status='1' AND org_id='$SessionOrgId' AND rx_group_id='$getAdminRx_group1->rx_group_id' ") or die(mysqli_error($conn));
$Medicine=[];


while($getAdminRx_group = mysqli_fetch_object($getAdminRx_groups)){



    $intake=[];
    $in_time_period = $getAdminRx_group->in_time_period;
    $ids = explode(',', $in_time_period);
    $in_time_period_id = array_map(function($id) use ($conn) {
        return mysqli_real_escape_string($conn, trim($id));
    }, $ids);
    $ids_str = implode(',', $in_time_period_id);
    $sql = "SELECT intake_name,intake_id FROM in_take_period WHERE intake_id IN ($ids_str)";
    $intakeData = mysqli_query($conn, $sql) or die(mysqli_error($conn));

    while ($res1 = mysqli_fetch_object($intakeData)) {

        $intake_name = $res1->intake_name;
        $intake_id = $res1->intake_id;

        $intake[]= array(
        
            'in_time_period_id'=>$intake_id,
            'in_time_period'=> $intake_name
        
        );
    }



    $Medicine[]=array(
        'rx_group_id'=>$getAdminRx_group->rx_group_id,
        'rx_groups_names'=>$getAdminRx_group->rx_group_name,
        'medicine_name_id'=>$getAdminRx_group->medicine_name,
        'medicine_name'=>getMedicineById($conn,$getAdminRx_group->medicine_name),
        'medicine_type_id'=>$getAdminRx_group->medicine_type,
        'medicine_type'=>gettypeById($conn,$getAdminRx_group->medicine_type),
        'dosage'=>$getAdminRx_group->dosage,
        'dosage_name'=>getDosageById($conn,$getAdminRx_group->dosage),
        'unit_id'=>$getAdminRx_group->unit,
        'unit'=>getUniteById($conn,$getAdminRx_group->unit),
        'intake'=>$intake,
        'time_id'=>$getAdminRx_group->timing,
        'time'=>getTimesById($conn,$getAdminRx_group->timing),
        'frequency_id'=>$getAdminRx_group->frequency,
        'frequency'=>getFrequencyById($conn,$getAdminRx_group->frequency),
        'duration'=>$getAdminRx_group->duration,
        'quantity'=>$getAdminRx_group->quantity,
        'notes'=>$getAdminRx_group->notes
    );
    
}

$data[] =array(
    'rx_group_id'=>$rx_group_id,
    'rx_groups_names'=>$rx_groups_names,
   'medicines'=>$Medicine,
);
}

    if($count > 0){
        $result = array(
            'status' => "success",
            'message' => "Retrieving data for Rx Groups.",
            'data' =>$data
        );
    } else{
        $result = array(
            'status' => "failed",
            'message' => " No Data Found",
            'data' => []
        );
    }

echo json_encode($result);
?>

