<?php
require_once("../config/functions.php");

$SessionUserId = $_POST['security_id'];
$SessionRoleId = $_POST['role_id'];
$SessionOrgId = $_POST['org_id'];

$result = [];


$doc_num = $_POST['doc_num'];
$doc_name = $_POST['doc_name'];
$Gender = $_POST['gender'];
$phoneNumber = $_POST['phonenumber'];
$email=$_POST['doc_email'];
$specialization = $_POST['specialization'];
$doc_services = $_POST['doc_services'];
$departments=$_POST['departments'];
$doctor_fee = $_POST['doctor_fee'];


if(isTrueValue($doc_num) && isTrueValue($doc_name) && isTrueValue($Gender) && isTrueValue($phoneNumber) && isTrueValue($email) && isTrueValue($specialization) && isTrueValue($doc_services) && isTrueValue($departments) && isTrueValue($doctor_fee)){

    $getAdminDoctorNumber = mysqli_query($conn,"SELECT phone_number FROM doctors WHERE status='1' AND modified_by='$SessionUserId' AND org_id='$SessionOrgId'AND phone_number='$phoneNumber'") or die(mysqli_error($conn));
    $countNumber=mysqli_num_rows($getAdminDoctorNumber);
    if ($countNumber > 0) {
        $result = array(
            'status' => "warning",
            'message' => "Doctor Number Already Exists !",
            'data' => []
        );
    }else{
        $getAdminDoctorEmail = mysqli_query($conn,"SELECT email FROM doctors WHERE status='1'AND modified_by='$SessionUserId' AND org_id='$SessionOrgId'AND email='$email'") or die(mysqli_error($conn));
        $countEmail=mysqli_num_rows($getAdminDoctorEmail);
        if ($countEmail > 0) {
            $result = array(
                'status' => "warning",
                'message' => "Doctor Email Already Exists !",
                'data' => []
            );
        }else{

            $InsertMenuData = mysqli_query($conn, "INSERT INTO doctors(doc_registration_number,doctor_name,gender,phone_number, email, doctor_specialization, doctor_services,departments,doctor_fee,org_id,status,created_by, modified_by) VALUES ('$doc_num','$doc_name','$Gender','$phoneNumber','$email','$specialization', '$doc_services','$departments','$doctor_fee','$SessionOrgId', '1','$SessionUserId','$SessionUserId')") or die(mysqli_error($conn));

            if($InsertMenuData){
                $result = array(
                    'status' => "success",
                    'message' => "Doctor Added Successfully",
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


echo json_encode($result);

?>