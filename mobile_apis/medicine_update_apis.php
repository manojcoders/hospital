<?php
require_once("../config/functions.php");

$SessionUserId = $_POST['security_id'];
$SessionRoleId = $_POST['role_id'];
$SessionOrgId = $_POST['org_id'];

$result = [];

$medicine_id = $_POST['medicine_id'];
$org_id = $_post['org_id'];
$type = $_POST['type'];
$medicienename = $_POST['medicienename'];
$scientificname = $_POST['scientificname'];
$dosage = $_POST['dosage'];
$notes = $_POST['notes'];

$medictype=array($type);
$secientname=array($scientificname);
$medicnename=array($medicienename);
$medicdosage=array($dosage);
$medicnotes=array($notes);
$medicid=array($medicine_id);

if($type != "" && $medicienename != "" && $scientificname != "" && $dosage != "" && $notes != ""){

    for($i=0 ;$i< count($medicnename);$i++){

        if($medicine_id[$i] != "") {
            $getmedicine = mysqli_query($conn,"SELECT scientific_name FROM medicines WHERE status='1' AND scientific_name='$secientname[$i]' AND medicine_id!='$medicine_id[$i]' AND org_id='$SessionOrgId' AND modifeid_by='$SessionUserId'") or die(mysqli_error($conn));
            $result=mysqli_num_rows($getmedicine);
            if ($result > 0) {
                $result = array(
                    'status' => "warning",
                    'message' => " Scientific Name Already Exists !",
                    'data' => []
                );

            }else{
            
            $Updatemedic = mysqli_query($conn, "UPDATE medicines SET medicine_type='$medictype[$i]',medicine_name='$medicnename[$i]',scientific_name='$secientname[$i]', dosage='$medicdosage[$i]', notes='$medicnotes[$i]',modifeid_by='$SessionUserId'  WHERE medicine_id='$medicid[$i]'") or die(mysqli_error($conn));

            if($Updatemedic){
                $result = array(
                    'status' => "success",
                    'message' => "Medicine Updated Successfully",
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