<?php
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];

$msg = 0;

// POST values
$doc_id = $_POST['doc_id'];
$doc_num = $_POST['doc_num'];
$doc_name = $_POST['doc_name'];
$doctor_type = $_POST['doctor_type'];
$Gender = $_POST['gender'];
$phonenumber = $_POST['phonenumber'];
$email = $_POST['doc_email'];
$specialtis = $_POST['specialtis'];
$doc_services = $_POST['doc_services'];
$departments = $_POST['departments'];
$doctor_fee = $_POST['doctor_fee'];
$organizations = $_POST['organizations'];
$details = $_POST['details'];
$doctor_charge = $_POST['doctor_charge'];
$doctor_visit_charge = $_POST['doctor_visit_charge'];
$time_slot_duration = $_POST['time_slot_duration'];
$doc_img = $_POST['doc_img'];

$addorgid = "AND org_id='$SessionOrgId'";
if ($SessionUserId == "1") {
    $addorgid = "";
}

// Validation check
if ($doc_name != "" && $Gender != "" && $specialtis != "" && $doc_services != "") {
    
    // ================================
    //        UPDATE DOCTOR
    // ================================
    if ($doc_id != "") {

        $checkPhone = mysqli_query($conn, "SELECT * FROM doctors WHERE status='1' AND doc_id!='$doc_id' AND phone_number='$phonenumber' $addorgid") or die(mysqli_error($conn));
        if (mysqli_num_rows($checkPhone) > 0) {
            $msg = 3; // Phone number exists
        } else {
            $checkEmail = mysqli_query($conn, "SELECT * FROM doctors WHERE status='1' AND doc_id!='$doc_id' AND email='$email' $addorgid") or die(mysqli_error($conn));
            if (mysqli_num_rows($checkEmail) > 0) {
                $msg = 4; // Email exists
            } else {
                if ($SessionUserId == "1" && $organizations != "") {
                    // Super Admin update
                    $update = mysqli_query($conn, "
                        UPDATE doctors SET 
                            doc_registration_number='$doc_num',
                            doctor_name='$doc_name',
                            doctor_type='$doctor_type',
                            gender='$Gender',
                            phone_number='$phonenumber',
                            email='$email',
                            doctor_specialization='$specialtis',
                            doctor_services='$doc_services',
                            departments='$departments',
                            doctor_fee='$doctor_fee',
                            org_id='$organizations',
                            details='$details',
                            doctor_charge='$doctor_charge',
                            doctor_visit_charge='$doctor_visit_charge',
                            time_slot_duration='$time_slot_duration',
                            modified_by='$SessionUserId',
                            doc_img='$doc_img'
                        WHERE doc_id='$doc_id'
                    ") or die(mysqli_error($conn));
                    if ($update) {
                        $msg = 2;
                    }
                } else {
                    // Normal update
                    $update = mysqli_query($conn, "
                        UPDATE doctors SET 
                            doc_registration_number='$doc_num',
                            doctor_name='$doc_name',
                            doctor_type='$doctor_type',
                            gender='$Gender',
                            phone_number='$phonenumber',
                            email='$email',
                            doctor_specialization='$specialtis',
                            doctor_services='$doc_services',
                            departments='$departments',
                            doctor_fee='$doctor_fee',
                            details='$details',
                            doctor_charge='$doctor_charge',
                            doctor_visit_charge='$doctor_visit_charge',
                            time_slot_duration='$time_slot_duration',
                            modified_by='$SessionUserId',
                            doc_img='$doc_img'
                        WHERE doc_id='$doc_id'
                    ") or die(mysqli_error($conn));
                    if ($update) {
                        $msg = 2;
                    }
                }
            }
        }

    // ================================
    //        INSERT NEW DOCTOR
    // ================================
    } else {
        $checkPhone = mysqli_query($conn, "SELECT * FROM doctors WHERE status='1' AND phone_number='$phonenumber' $addorgid") or die(mysqli_error($conn));
        if (mysqli_num_rows($checkPhone) > 0) {
            $msg = 3; // Phone exists
        } else {
            $checkEmail = mysqli_query($conn, "SELECT * FROM doctors WHERE status='1' AND email='$email' $addorgid") or die(mysqli_error($conn));
            if (mysqli_num_rows($checkEmail) > 0) {
                $msg = 4; // Email exists
            } else {
                // Check if doc number already exists
                $newDocNum = $doc_num;
                $checkDocNum = mysqli_query($conn, "SELECT doc_registration_number FROM doctors WHERE doc_registration_number='$doc_num' $addorgid") or die(mysqli_error($conn));

                if (mysqli_num_rows($checkDocNum) > 0) {
                    // Generate new doc number
                    $lastDocNum = mysqli_fetch_assoc(mysqli_query($conn, "SELECT doc_registration_number FROM doctors WHERE doc_registration_number LIKE 'D%' ORDER BY doc_registration_number DESC LIMIT 1"));
                    $lastNumber = (int)substr($lastDocNum['doc_registration_number'], -4) + 1;
                    $newDocNum = "D" . date("Ymd") . str_pad($lastNumber, 4, '0', STR_PAD_LEFT);
                }

                if ($SessionUserId == "1" && $organizations != "") {
                    // Super Admin insert
                    $insert = mysqli_query($conn, "
                        INSERT INTO doctors (
                            doc_registration_number, doctor_name, doctor_type, gender, phone_number, 
                            email, doctor_specialization, doctor_services, departments, doctor_fee,
                            org_id, details, doctor_charge, doctor_visit_charge, time_slot_duration,
                            status, created_by, modified_by, doc_img
                        ) VALUES (
                            '$newDocNum', '$doc_name', '$doctor_type', '$Gender', '$phonenumber',
                            '$email', '$specialtis', '$doc_services', '$departments', '$doctor_fee',
                            '$organizations', '$details', '$doctor_charge', '$doctor_visit_charge', '$time_slot_duration',
                            '1', '$SessionUserId', '$SessionUserId', '$doc_img'
                        )
                    ") or die(mysqli_error($conn));
                    if ($insert) {
                        $msg = 1;
                    }
                } else if ($SessionUserId != "") {
                    // Normal user insert
                    $insert = mysqli_query($conn, "
                        INSERT INTO doctors (
                            doc_registration_number, doctor_name, doctor_type, gender, phone_number, 
                            email, doctor_specialization, doctor_services, departments, doctor_fee,
                            org_id, details, doctor_charge, doctor_visit_charge, time_slot_duration,
                            status, created_by, modified_by, doc_img
                        ) VALUES (
                            '$newDocNum', '$doc_name', '$doctor_type', '$Gender', '$phonenumber',
                            '$email', '$specialtis', '$doc_services', '$departments', '$doctor_fee',
                            '$SessionOrgId', '$details', '$doctor_charge', '$doctor_visit_charge', '$time_slot_duration',
                            '1', '$SessionUserId', '$SessionUserId', '$doc_img'
                        )
                    ") or die(mysqli_error($conn));
                    if ($insert) {
                        $msg = 1;
                    }
                }
            }
        }
    }
}

echo $msg;
?>
