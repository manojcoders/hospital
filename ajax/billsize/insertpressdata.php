<?php
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];

$msg = 0;

$size_id = $_POST['size_id'];
$sizes = $_POST['sizes'];
$organizations = $_POST['organizations'];
$ckeditor_PP = $_POST['ckeditor_PP'];

$addorgid= "AND org_id='$SessionOrgId'";

    if($SessionUserId == "1"){
    $addorgid="";
}


if($size_id != "") {
    if($SessionUserId == '1'){
        $update=mysqli_query($conn, "UPDATE bill_sizes SET sizes='$sizes',pagetype='2', modify_by='$SessionUserId',org_id='$organizations', note='$ckeditor_PP' WHERE status='1' AND bill_size_id='$size_id'");
        if($update) {
            $msg = 2;
        }
    }else{
        $update=mysqli_query($conn, "UPDATE bill_sizes SET sizes='$sizes',pagetype='2', modify_by='$SessionUserId',org_id='$SessionOrgId', note='$ckeditor_PP' WHERE status='1' AND bill_size_id='$size_id'");
        if($update) {
            $msg = 2;
        }
    }
} else{
        $getorg=mysqli_query($conn,"SELECT * FROM bill_sizes WHERE status='1' AND org_id='$SessionOrgId'") or die(mysqli_error($conn));
        $result=mysqli_num_rows($getorg);
        if($result > 0){
            $masg = 3;
        }

    if($SessionUserId == '1'){
        $InserMenuData = mysqli_query($conn, "INSERT INTO bill_sizes(sizes, note, pagetype, status, created_by, modify_by, org_id) VALUES ('$sizes','$ckeditor_PP','2','1','$SessionUserId', '$SessionUserId','$organizations')") or die(mysqli_error($conn));
        if($InserMenuData) {
            $msg = 1;
        }
    }else{
        $InserMenuData = mysqli_query($conn, "INSERT INTO bill_sizes(sizes, note, pagetype, status, created_by, modify_by, org_id) VALUES ('$sizes','$ckeditor_PP','2','1','$SessionUserId', '$SessionUserId','$SessionOrgId')") or die(mysqli_error($conn));
        if($InserMenuData) {
            $msg = 1;
        }
    }
   
}

echo $msg;
?>