<?php
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];    

$msg = 0;

$size_id = $_POST['size_id'];
// $size_id2 = $_POST['size_id2'];
$sizes = $_POST['sizes'];
$organizations = $_POST['organizations'];
$ckeditor_CP = $_POST['ckeditor_CP'];


$addorgid= "AND org_id='$SessionOrgId'";

if($SessionUserId == "1"){
    $addorgid="";
}

if($size_id != "") {

        if($SessionUserId == '1'){
            
            $update=mysqli_query($conn, "UPDATE bill_sizes SET sizes='$sizes', modify_by='$SessionUserId',org_id='$organizations', note='$ckeditor_CP' WHERE status='1' AND pagetype='1' AND bill_size_id='$size_id'");
            if($update) {
                $msg = 2;
            }
        }else{
            $update=mysqli_query($conn, "UPDATE bill_sizes SET sizes='$sizes', modify_by='$SessionUserId',org_id='$SessionOrgId', note='$ckeditor_CP' WHERE status='1' AND pagetype='1' AND bill_size_id='$size_id'");
            if($update) {
                $msg = 2;
            }
        }

} else{


            if($SessionUserId == '1'){
                $InserMenuData = mysqli_query($conn, "INSERT INTO bill_sizes(sizes, note, pagetype, status, created_by, modify_by, org_id) VALUES ('$sizes','$ckeditor_CP','1','1','$SessionUserId', '$SessionUserId','$organizations')") or die(mysqli_error($conn));
                if($InserMenuData) {
                    $msg = 1;
                }
            }else{
                $InserMenuData = mysqli_query($conn, "INSERT INTO bill_sizes(sizes, note, pagetype, status, created_by, modify_by, org_id) VALUES ('$sizes','$ckeditor_CP','1','1','$SessionUserId', '$SessionUserId','$SessionOrgId')") or die(mysqli_error($conn));
                if($InserMenuData) {
                    $msg = 1;
                }
            }

}

echo $msg;
?>