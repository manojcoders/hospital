<?php
require_once("../config/functions.php");

$SessionUserId = $_POST['security_id'];
$SessionRoleId = $_POST['role_id'];
$SessionOrgId = $_POST['org_id'];

$result = [];

$doc_id = $_POST['doc_id'];
$doc_num = $_POST['doc_num'];
$doc_name = $_POST['doc_name'];
$Gender = $_POST['gender'];
$phonenumber = $_POST['phonenumber'];
$email=$_POST['doc_email'];
$specialization = $_POST['specialization'];
$doc_services = $_POST['doc_services'];
$departments=$_POST['departments'];
$doctor_fee = $_POST['doctor_fee'];


if($doc_num != "" && $doc_name != "" && $Gender != "" && $phonenumber != "" && $email != "" && $specialization != "" && $doc_services != "" && $departments != "" && $doctor_fee != ""){

    if($doc_id != "") {
        $getAdminDoctorNumber = mysqli_query($conn,"SELECT * FROM doctors WHERE status='1' AND doc_id!='$doc_id'AND modified_by='$SessionUserId' AND org_id='$SessionOrgId' AND phone_number='$phonenumber'") or die(mysqli_error($conn));
        $countNumber=mysqli_num_rows($getAdminDoctorNumber);
        if ($countNumber > 0) {
            $result = array(
                'status' => "warning",
                'message' => "Doctor Number Already Exists !",
                'data' => []
            );
        }else{
            $getAdminDoctorEmail = mysqli_query($conn,"SELECT * FROM doctors WHERE status='1' AND modified_by='$SessionUserId' AND org_id='$SessionOrgId' AND doc_id!='$doc_id' AND email='$email'") or die(mysqli_error($conn));
            $countEmail=mysqli_num_rows($getAdminDoctorEmail);
            if ($countEmail > 0) {
                $result = array(
                    'status' => "warning",
                    'message' => "Doctor Email Already Exists !",
                    'data' => []
                );
            }else{
                $UpdateserviceData = mysqli_query($conn,"UPDATE doctors SET doc_registration_number='$doc_num', doctor_name='$doc_name',gender='$Gender',phone_number='$phonenumber', email='$email', doctor_specialization='$specialtis',doctor_services='$doc_services',departments='$departments',doctor_fee='$doctor_fee', modified_by='$SessionUserId' WHERE doc_id='$doc_id'") or die(mysqli_error($conn));


                if($UpdateserviceData){
                    $result = array(
                        'status' => "success",
                        'message' => "Doctors Updated Successfully",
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

    }else{
        $result = array(
            'status' => "warning",
            'message' => "Please provide mandatory fields !!!",
            'data' => []
        );
    }
}else{
    $result = array(
        'status' => "warning",
        'message' => "Please provide mandatory fields1 !!!",
        'data' => []
    );
}


echo json_encode($result);
?>