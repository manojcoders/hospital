<?php
require_once("../../config/functions.php");

// $msg = 0;
$id = $_POST["id"];
$org_id = $_POST["org_id"];
$role = $_POST["role_name"];

// $profileJoined = $_POST["profileJoined"];
// $phone = $_POST["phone"];
// $joined = $_POST["joined"];

// $usersUpdate = mysqli_query($conn, "UPDATE tb_user SET name='$name',image='$image',deportment='$profileDeportment', specialization='$specialization', clinicCenter='$profileClinic', description='$profileDescription',website='$profileWebsite',email='$profileEmail',phone='$profilePhone'   WHERE status='1' AND role_id='$role_id'") or die(mysqli_error($conn));
$userroles = mysqli_query($conn, "UPDATE roles SET role_id='$role_id', role_name='$role_name'WHERE status='1' AND role_id") or die(mysqli_query($conn));
if($userroles)
{
    echo "Data inserted successfully.".$id;
}
$usersecurity = mysqli_query($conn, "UPDATE security SET admin_name='$adminName', email='$email', contact='$contact'WHERE status='1' AND security_id") or die(mysqli_query($conn));
if($usersecurity)
{
    echo "Data inserted successfully.".$id;
}
?>