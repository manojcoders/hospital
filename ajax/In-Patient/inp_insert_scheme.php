<?php
require_once("../../config/functions.php");


$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];

$msg = 0;

$id = $_POST['id'];
$organizations = $_POST['organizations'];
$application_id = $_POST['application_id'];
$patient_id = $_POST['patient_id'];
$scheme_name = $_POST['scheme_name'];
$scheme_type = $_POST['scheme_type'];
$policy_number = $_POST['policy_no'];
$valid_from = $_POST['valid_from'];
$valid_to = $_POST['valid_to'];
$scheme_status = $_POST['scheme_status'];
$approved_status = $_POST['approved_status'];
$remarks = $_POST['remarks'];

$addorgid= " AND org_id='$SessionOrgId'";

if($SessionUserId == "1"){
    $addorgid=" AND org_id='$organizations'";
}

if($application_id != "" && $patient_id != "" && $scheme_name != "" && $scheme_type != "" && $policy_number != "" && $valid_from != "" && $valid_to != "" && $scheme_status != "" && $approved_status != "") {
    if($id != "") {
        $getAdminScheme = mysqli_query($conn, "SELECT scheme_name FROM inp_schemes WHERE status1='1' AND scheme_name='$scheme_name' AND updated_by='$SessionUserId' AND id!='$id' $addorgid") or die(mysqli_error($conn));
        $result = mysqli_num_rows($getAdminScheme);
        if ($result > 0) {
            $msg = 3;
        } else{
            if($SessionUserId == "1"){
                if($organizations != ""){
                    $UpdateScheme = mysqli_query($conn, "UPDATE inp_schemes SET application_id='$application_id', patient_id='$patient_id', scheme_name='$scheme_name', scheme_type='$scheme_type', policy_number='$policy_number', valid_from='$valid_from', valid_to='$valid_to', scheme_status='$scheme_status', approved_status='$approved_status', remarks='$remarks', org_id='$organizations', updated_by='$SessionUserId' WHERE id='$id'") or die(mysqli_error($conn));
                    if($UpdateScheme) {
                        $msg = 2;
                    }
                }
            } else{
                $UpdateScheme = mysqli_query($conn, "UPDATE inp_schemes SET application_id='$application_id', patient_id='$patient_id', scheme_name='$scheme_name', scheme_type='$scheme_type', policy_number='$policy_number', valid_from='$valid_from', valid_to='$valid_to', scheme_status='$scheme_status', approved_status='$approved_status', remarks='$remarks', org_id='$organizations', updated_by='$SessionUserId' WHERE id='$id'") or die(mysqli_error($conn));
                    if($UpdateScheme) {
                        $msg = 2;
                    }
            }
        }
    } else {
        $getAdminScheme = mysqli_query($conn, "SELECT scheme_name FROM inp_schemes WHERE status1='1' AND scheme_name LIKE '$scheme_name' $addorgid") or die(mysqli_error($conn));
        $result=mysqli_num_rows($getAdminScheme);
        
        if ($result > 0) {
            $msg = 3;
        } else{
            if($SessionUserId == "1"){
                if($organizations != ""){
                    $InsertScheme = mysqli_query($conn, "INSERT INTO inp_schemes(application_id, patient_id, scheme_name, scheme_type, policy_number, valid_from, valid_to, scheme_status, approved_status, remarks, status1 , created_by, updated_by, org_id) VALUES ('$application_id', '$patient_id', '$scheme_name', '$scheme_type', '$policy_number', '$valid_from', '$valid_to', '$scheme_status', '$approved_status', '$remarks', '1','$SessionUserId', '$SessionUserId','$SessionOrgId')") or die(mysqli_error($conn));
                    if($InsertScheme) {
                        $msg = 1;
                    }
                }
            } else{
                $InsertScheme = mysqli_query($conn, "INSERT INTO inp_schemes(application_id, patient_id, scheme_name, scheme_type, policy_number, valid_from, valid_to, scheme_status, approved_status, remarks, status1 , created_by, updated_by, org_id) VALUES ('$application_id', '$patient_id', '$scheme_name', '$scheme_type', '$policy_number', '$valid_from', '$valid_to', '$scheme_status', '$approved_status', '$remarks', '1','$SessionUserId', '$SessionUserId','$SessionOrgId')") or die(mysqli_error($conn));
                if($InsertScheme) {
                    $msg = 1;
                }
            }
        }
    }
}

echo $msg;

?>