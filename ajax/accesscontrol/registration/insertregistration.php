<?php

require_once("../../../config/functions.php");

// $msg = 0;

$SessionUserId = $_SESSION['security_id'];
    $SessionRoleId = $_SESSION['role_id'];
    $SessionOrgId = $_SESSION['org_id'];


$security_id = $_POST['regis_hid_id'];
$admin_name = $_POST['admin_name'];
$email = $_POST['email'];
$contact = $_POST['contact'];
$security_password = md5($_POST['security_password']);
$role_id = $_POST['security'];
$org_id = $_POST['organizations'];

    if ($result == 0 || ($security_id != "" && $result == 1)) {
            if($admin_name != "" && $email != "" && $contact != "" && $role_id != "") {
                if ($security_id != "") {
                    $getmedicine1 = mysqli_query($conn, "SELECT * FROM security WHERE status='1' AND security_id != '$security_id' AND admin_name ='$admin_name' AND org_id='$SessionOrgId' ") or die(mysqli_error($conn));
                    $name = mysqli_num_rows($getmedicine1);
                    if ($name > 0) {
                        $msg = 4; 
                    } else {
                        $getmedicine2 = mysqli_query($conn, "SELECT * FROM security WHERE status='1' AND security_id != '$security_id' AND email ='$email' ") or die(mysqli_error($conn));
                        $email_exists = mysqli_num_rows($getmedicine2);
                        if ($email_exists > 0) {
                            $msg = 5;
                        } else {
                            $getmedicine3 = mysqli_query($conn, "SELECT * FROM security WHERE status='1' AND security_id != '$security_id' AND contact ='$contact' ") or die(mysqli_error($conn));
                            $contact_exists = mysqli_num_rows($getmedicine3);
                            if ($contact_exists > 0) {
                                $msg = 6; 
                            } else {
                                if($SessionUserId == "1"){
                                $Updateregis = mysqli_query($conn, "UPDATE security SET admin_name ='$admin_name', email='$email', contact='$contact', role_id='$role_id', org_id='$org_id', modified_by='$SessionUserId' WHERE security_id='$security_id'") or die(mysqli_error($conn));
                                if ($Updateregis) {
                                    $msg = 2;
                                } else {
                                    $msg = "Error updating data.";
                                }
                            }else{
                                $Updateregis = mysqli_query($conn, "UPDATE security SET admin_name ='$admin_name', email='$email', contact='$contact', role_id='$role_id', org_id='$SessionOrgId', modified_by='$SessionUserId' WHERE security_id='$security_id'") or die(mysqli_error($conn));
                                if ($Updateregis) {
                                    $msg = 2;
                                } else {
                                    $msg = "Error updating data.";
                                }
                            }
                            }
                        }
                    }
                } else {
                    $getname = mysqli_query($conn, "SELECT * FROM security WHERE status='1' AND admin_name ='$admin_name' ") or die(mysqli_error($conn));
                    $name = mysqli_num_rows($getname);

                    if ($name > 0) {
                        $msg = 4;
                    } else {
                        $getemail = mysqli_query($conn, "SELECT * FROM security WHERE status='1' AND email ='$email'") or die(mysqli_error($conn));
                        $emailCount = mysqli_num_rows($getemail);

                        if ($emailCount > 0) {
                            $msg = 5;
                        } else {
                            $getcontact = mysqli_query($conn, "SELECT * FROM security WHERE status='1' AND contact ='$contact' ") or die(mysqli_error($conn));
                            $contactCount = mysqli_num_rows($getcontact);

                            if ($contactCount > 0) {
                                $msg = 6;
                            } else { 
                                if($SessionUserId == "1"){
                                $Insertregis = mysqli_query($conn, "INSERT INTO security (security_id, admin_name, email, contact, security_password, role_id, org_id, created_by, modified_by, status, create_date_time) VALUES ('$security_id','$admin_name','$email','$contact','$security_password','$role_id','$org_id','$SessionUserId','$SessionUserId','1','$datetime')") or die(mysqli_error($conn));

                                if ($Insertregis) {
                                    $msg = 1;
                                } else {
                                    $msg = 0; 
                                }
                            }else{
                                    $Insertregis = mysqli_query($conn, "INSERT INTO security (security_id, admin_name, email, contact, security_password, role_id, org_id, created_by, modified_by, status, create_date_time) VALUES ('$security_id','$admin_name','$email','$contact','$security_password','$role_id','$SessionOrgId','$SessionUserId','$SessionUserId','1','$datetime')") or die(mysqli_error($conn));
    
                                    if ($Insertregis) {
                                        $msg = 1;
                                    } else {
                                        $msg = 0; 
                                    }
                            }
                            }
                        }
                    }
                }

    }  

}

echo $msg;


?>







