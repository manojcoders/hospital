<?php
require_once("../config/functions.php");

$SessionUserId = $_POST['security_id'];
$SessionRoleId = $_POST['role_id'];
$SessionOrgId = $_POST['org_id'];

$result = [];

$type = $_POST['type'];
$medicienename = $_POST['medicienename'];
$scientificname = $_POST['scientificname'];
$dosage = $_POST['dosage'];
$notes = $_POST['notes'];

// $medictype=array($type);
// $secientname=array($scientificname);
// $medicnename=array($medicienename);
// $medicdosage=array($dosage);
// $medicnotes=array($notes);

$medictype=explode(',',$type);
$medicnename=explode(',',$medicienename);
$secientname=explode(',',$scientificname);
$medicdosage=explode(',',$dosage);
$medicnotes=explode(',',$notes);


if(isTrueValue($type) && isTrueValue($medicienename) && isTrueValue($scientificname) && isTrueValue($dosage)){

for($i=0 ;$i< count($medicnename);$i++){
    $getmedicine = mysqli_query($conn,"SELECT scientific_name FROM medicines WHERE status='1' AND scientific_name='$secientname[$i]' AND medicine_id!='$medicine_id[$i]' AND org_id='$SessionOrgId' AND modifeid_by='$SessionUserId'") or die(mysqli_error($conn));
    $count=mysqli_num_rows($getmedicine);
    if ($count > 0) {

        $result = array(
            'status' => "warning",
            'message' => " Scientific Name Already Exists !",
            'data' => []
        );

    }else{

$Insertmedic = mysqli_query($conn, "INSERT INTO medicines(org_id,medicine_type,medicine_name,scientific_name, dosage,notes,status,created_by,modifeid_by) VALUES ('$SessionOrgId','$medictype[$i]','$medicnename[$i]','$secientname[$i]', '$medicdosage[$i]','$medicnotes[$i]', '1', '$SessionUserId', '$SessionUserId')") or die(mysqli_error($conn));

if($Insertmedic){
    $result = array(
        'status' => "success",
        'message' => "Medicine Added Successfully",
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