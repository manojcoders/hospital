<?php
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];

$msg = 0;

$appoint_id = $_POST['appoint_id1'];
$appointID = $_POST['appointID1'];
$patient_name = $_POST['patient_name1'];
$appoint_unicode = $_POST['appoint_unicode1'];
$gender = $_POST['gender1'];
$mobile_number = $_POST['mobile_number1'];
$organizations = $_POST['organizations'];
$patient_email = $_POST['patient_email1'];
$age = $_POST['age1'];
$bpSit_systolic = $_POST['bpSit_systolic1'];
$bpSit_diastolic = $_POST['bpSit_diastolic1'];
$bpStand_systolic = $_POST['bpStand_systolic1'];
$bpStand_diastolic = $_POST['bpStand_diastolic1'];
$weight = $_POST['weight1'];
$height = $_POST['height1'];
$bmi = $_POST['bmi1'];
$heart_rate = $_POST['heart_rate1'];
$temperature = $_POST['temperature1'];
$grbs = $_POST['grbs1'];
$spO2 = $_POST['spO21'];
$respiration_rate = $_POST['respiration_rate1'];
$patient_overview = $_POST['patient_overview1'];
$appoint_date = $_POST['appoint_date1'];
$doctor_name = $_POST['doctor_name1'];
$start_time = $_POST['start_time1'];
$end_time = $_POST['end_time1'];
$amount_method = $_POST['amount_method1'];
$amount = $_POST['amount1'];
$bill_id = $_POST['billID1'];
$appointment_status = $_POST['vitals_status'];
$currDate = date('Y-m-d');
$valid_to_date = $_POST['validToDate'];

if($currDate > $valid_to_date) {
    $valid_from_date = new DateTime();
$valid_to_date = clone $valid_from_date;
$valid_to_date->modify('+13 days');

$valid_from_date = $valid_from_date->format('Y-m-d');
$valid_to_date = $valid_to_date->format('Y-m-d');
} else {
$valid_to_date = $_POST['validToDate'];

}

if($bpSit_diastolic || $bpSit_systolic || $bpStand_diastolic || $bpStand_systolic || $weight || $height || $bmi || $grbs || $heart_rate || $temperature || $respiration_rate || $spO2 || $patient_overview) {
    $appointmentStatus = 1;
} else {
    $appointmentStatus = 0;
}



if (
    $patient_name != "" && $appoint_unicode != "" && $gender != "" && $mobile_number != "" &&
    $appoint_date != "" && $doctor_name != "" && $start_time != "" && $end_time != "" && $amount != ""
) {
    if ($appoint_id != "") {
        if ($SessionUserId == "1") {
            if ($organizations != "") {
                $UpdateAppointmentData = mysqli_query($conn, "
                    UPDATE appointment_online SET 
                        bill_id='$bill_id',
                        patient_name='$patient_name',
                        appoint_unicode='$appoint_unicode',
                        amount_method='$amount_method',
                        amount='$amount',
                        appoint_register_id='$appointID',
                        gender='$gender',
                        bpSit_systolic='$bpSit_systolic',
                        bpSit_diastolic='$bpSit_diastolic',
                        bpStand_systolic='$bpStand_systolic',
                        bpStand_diastolic='$bpStand_diastolic',
                        weight='$weight',
                        height='$height',
                        bmi='$bmi',
                        heart_rate='$heart_rate',
                        temperature='$temperature',
                        grbs='$grbs',
                        spO2='$spO2',
                        respiration_rate='$respiration_rate',
                        patient_overview='$patient_overview',
                        age='$age',
                        mobile_number='$mobile_number',
                        patient_email='$patient_email',
                        appoint_date='$appoint_date',
                        doctor_name='$doctor_name',
                        start_time='$start_time',
                        end_time='$end_time',
                        modified_by='$SessionUserId',
                        org_id='$organizations',
                        appointment_status='$appointmentStatus'
                    WHERE appoint_id='$appoint_id'
                ") or die(mysqli_error($conn));
                if ($UpdateAppointmentData) {
                    $msg = 2;
                }
            }
        } else {
            $UpdateAppointmentData = mysqli_query($conn, "
                UPDATE appointment_online SET 
                    bill_id='$bill_id',
                    patient_name='$patient_name',
                    appoint_unicode='$appoint_unicode',
                    amount_method='$amount_method',
                    amount='$amount',
                    appoint_register_id='$appointID',
                    gender='$gender',
                    bpSit_systolic='$bpSit_systolic',
                    bpSit_diastolic='$bpSit_diastolic',
                    bpStand_systolic='$bpStand_systolic',
                    bpStand_diastolic='$bpStand_diastolic',
                    weight='$weight',
                    height='$height',
                    bmi='$bmi',
                    heart_rate='$heart_rate',
                    temperature='$temperature',
                    grbs='$grbs',
                    spO2='$spO2',
                    respiration_rate='$respiration_rate',
                    patient_overview='$patient_overview',
                    age='$age',
                    mobile_number='$mobile_number',
                    patient_email='$patient_email',
                    appoint_date='$appoint_date',
                    doctor_name='$doctor_name',
                    start_time='$start_time',
                    end_time='$end_time',
                    modified_by='$SessionUserId',
                    appointment_status='$appointmentStatus'
                WHERE appoint_id='$appoint_id'
            ") or die(mysqli_error($conn));
            if ($UpdateAppointmentData) {
                $msg = 2;
            }
        }
    } else {
        $getAppointment = mysqli_query($conn, "
            SELECT appoint_unicode, appoint_register_id 
            FROM appointment_online 
            WHERE appoint_status='1' AND 
                  mobile_number='$mobile_number' AND 
                  start_time='$start_time' AND 
                  end_time='$end_time' AND 
                  appoint_unicode='$appoint_unicode' AND 
                  org_id='$SessionOrgId'
        ") or die(mysqli_error($conn));
        $result = mysqli_num_rows($getAppointment);
        if ($result > 0) {
            $msg = 3;
        } else {
            $getAppointment = mysqli_query($conn, "
                SELECT mobile_number 
                FROM appointment_online 
                WHERE appoint_status='1' AND 
                      mobile_number='$mobile_number' AND 
                      org_id='$SessionOrgId'
            ") or die(mysqli_error($conn));
            $result = mysqli_num_rows($getAppointment);
            if ($result > 1000) {
                $msg = 3;
            } else {
                if ($SessionUserId == "1") {
                    if ($organizations != "") {
                        $InsertAppointmentData = mysqli_query($conn, "
                            INSERT INTO appointment_online(
                                bill_id, patient_name, appoint_unicode, amount_method, amount, appoint_register_id,
                                gender, bpSit_systolic, bpSit_diastolic, bpStand_systolic, bpStand_diastolic,
                                weight, height, bmi, heart_rate, temperature, grbs, spO2, respiration_rate,
                                patient_overview, age, mobile_number, patient_email, appoint_date, doctor_name,
                                start_time, end_time, appoint_status, org_id, created_by, modified_by, create_date_time, valid_from, valid_to, appointment_status
                            ) VALUES (
                                '$bill_id', '$patient_name', '$appoint_unicode', '$amount_method', '$amount', '$appointID',
                                '$gender', '$bpSit_systolic', '$bpSit_diastolic', '$bpStand_systolic', '$bpStand_diastolic',
                                '$weight', '$height', '$bmi', '$heart_rate', '$temperature', '$grbs', '$spO2', '$respiration_rate',
                                '$patient_overview', '$age', '$mobile_number', '$patient_email', '$appoint_date', '$doctor_name',
                                '$start_time', '$end_time', '1', '$organizations', '$SessionUserId', '$SessionUserId', '$datetime' , '$valid_from_date' , '$valid_to_date' , '$appointment_status'
                            )
                        ") or die(mysqli_error($conn));
                        if ($InsertAppointmentData) {
                            $msg = 1;
                        }
                    }
                } else {
                    if ($SessionOrgId != "") {
                        $InsertAppointmentData = mysqli_query($conn, "
                            INSERT INTO appointment_online(
                                bill_id, patient_name, appoint_unicode, amount_method, amount, appoint_register_id,
                                gender, bpSit_systolic, bpSit_diastolic, bpStand_systolic, bpStand_diastolic,
                                weight, height, bmi, heart_rate, temperature, grbs, spO2, respiration_rate,
                                patient_overview, age, mobile_number, patient_email, appoint_date, doctor_name,
                                start_time, end_time, appoint_status, org_id, created_by, modified_by, create_date_time ,valid_from ,valid_to, appointment_status
                            ) VALUES (
                                '$bill_id', '$patient_name', '$appoint_unicode', '$amount_method', '$amount', '$appointID',
                                '$gender', '$bpSit_systolic', '$bpSit_diastolic', '$bpStand_systolic', '$bpStand_diastolic',
                                '$weight', '$height', '$bmi', '$heart_rate', '$temperature', '$grbs', '$spO2', '$respiration_rate',
                                '$patient_overview', '$age', '$mobile_number', '$patient_email', '$appoint_date', '$doctor_name',
                                '$start_time', '$end_time', '1', '$SessionOrgId', '$SessionUserId', '$SessionUserId', '$datetime' , '$valid_from_date' , '$valid_to_date' , '$appointment_status'
                            )
                        ") or die(mysqli_error($conn));
                        if ($InsertAppointmentData) {
                            $msg = 1;
                        }
                    }
                }
            }
        }
    }
}
echo $msg;
?>