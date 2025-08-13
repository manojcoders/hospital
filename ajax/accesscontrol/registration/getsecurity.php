<?php
require_once "../../../config/functions.php";

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];

$result=[];

$addorg_id = "AND org_id='$SessionOrgId'";

if($SessionUserId == "1"){
    $addorg_id="";
}

$getroleid = mysqli_query($conn, "SELECT role_id, role_name FROM roles WHERE status='1' $addorg_id") or die(mysqli_error($conn)); 
while($resRoles = mysqli_fetch_object($getroleid)){

    $result[] = $resRoles;  

}
echo json_encode($result);

?>