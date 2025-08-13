<?php
require_once "../../config/config.php";


$org_id = $_POST["org_id"];
$security_id = $_POST["security_id"];
$role_id=$_POST['role_id'];
$result=[];


$getroleid = mysqli_query($conn, "SELECT role_id, role_name FROM roles WHERE org_id") or die(mysqli_error($conn)); 
while($resRoles = mysqli_fetch_object($getroleid)){

    $result[] = $resRoles;  

}

$getsecurity=mysqli_query($conn, "SELECT org_id,admin_name,email,contact,role_id FROM security WHERE security_id") or die(mysqli_error($conn));
while($ressecurity=mysqli_fetch_object($getsecurity)){
    $result[]=$ressecurity;
}

// $getProfile=mysqli_query($conn, "SELECT id, name, image, deportment, clinicCenter, description,specialization, website, email, phone, joined, clinicAddress FROM tb_user WHERE status='1' AND id='1' ") or die(mysqli_error($conn));
// while ($resProfile=mysqli_fetch_object($getProfile)){
//     $result[]=$resProfile;
// }

echo json_encode($result);

?>