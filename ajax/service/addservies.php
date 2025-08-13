<?php
require_once("../../config/functions.php");
$SessionUserId = $_SESSION['security_id'];
    $SessionRoleId = $_SESSION['role_id'];
    $SessionOrgId = $_SESSION['org_id'];

$msg = 0;
$service_id = $_POST['service_id'];
$service_name = $_POST['service_name'];
$service_price = $_POST['service_price'];
$services_gst = $_POST['services_gst'];
$organizations = $_POST['organizations'];

if($service_name != "" && $service_price != "" && $services_gst != "") {

    if($service_id !="") {
        if($SessionUserId == "1"){
            $getAdminDoctor = mysqli_query($conn, "SELECT service_name FROM services WHERE service_name='$service_name' AND  status='1' AND modified_by='$SessionUserId' AND service_id!='$service_id' AND org_id='$organizations'") or die(mysqli_error($conn));
        }else{
            $getAdminDoctor = mysqli_query($conn, "SELECT service_name FROM services WHERE service_name='$service_name' AND  status='1' AND modified_by='$SessionUserId' AND org_id='$SessionOrgId' AND service_id!='$service_id'") or die(mysqli_error($conn));
        }

        $result=mysqli_num_rows($getAdminDoctor);
        if ($result > 0) {  
            $msg = 3;
        }else{
            if($SessionUserId == "1"){
                if($organizations != ""){
                    $UpdateMenuData = mysqli_query($conn, "UPDATE services SET service_name='$service_name', price='$service_price', service_GST='$services_gst',modified_by='$SessionUserId',org_id='$organizations' WHERE service_id='$service_id'") or die(mysqli_error($conn));
                    if($UpdateMenuData) {
                        $msg = 2;
                    }
                }
            } else{
                $UpdateMenuData = mysqli_query($conn, "UPDATE services SET service_name='$service_name', price='$service_price', service_GST='$services_gst',modified_by='$SessionUserId' WHERE service_id='$service_id'") or die(mysqli_error($conn));
                if($UpdateMenuData) {
                    $msg = 2;
                }
            }
        }
    } else {
        if($SessionUserId == "1"){
            $getAdminDoctor = mysqli_query($conn, "SELECT service_name FROM services WHERE service_name='$service_name' AND status='1' AND org_id='$organizations' ") or die(mysqli_error($conn));
            $result=mysqli_num_rows($getAdminDoctor);
        }else{
            $getAdminDoctor = mysqli_query($conn, "SELECT service_name FROM services WHERE service_name='$service_name' AND status='1' AND org_id='$SessionOrgId'") or die(mysqli_error($conn));
            $result=mysqli_num_rows($getAdminDoctor);
        }
       
        if ($result > 0) {
            $msg = 3;
        }else{
            if($SessionUserId == "1"){
                if($organizations != ""){
                    $InserMenuData = mysqli_query($conn, "INSERT INTO services(service_name, price, service_GST,org_id, status,created_by, modified_by) VALUES ('$service_name', '$service_price', '$services_gst','$organizations','1','$SessionUserId', '$SessionUserId')") or die(mysqli_error($conn));
                    if($InserMenuData) {
                        $msg = 1;
                    }
                }
            } else{
                if($SessionOrgId != ""){
                    $InserMenuData = mysqli_query($conn, "INSERT INTO services(service_name, price, service_GST,org_id, status,created_by, modified_by) VALUES ('$service_name', '$service_price', '$services_gst','$SessionOrgId','1','$SessionUserId', '$SessionUserId')") or die(mysqli_error($conn));
                    if($InserMenuData) {
                        $msg = 1;
                    }
                }
            }
        }
    }
}else{
    echo "0";
}
echo $msg;