<?php

require_once("../../config/config.php");

$msg = 0;

$emr_id = $_POST['emr_id'];
$patient_name = $_POST['patient_name'];
$ph_number = $_POST['ph_number'];
$p_gender = $_POST['p_gender'];
$blood_pressure = $_POST['b_pressure'];
$pluse = $_POST['pluse'];
$height = $_POST['height'];
$weight = $_POST['weight'];
$temperature = $_POST['temperature'];
$spo2 = $_POST['spo2'];
$complaint = $_POST['complaint'];
$Diagnosis = $_POST['Diag'];
$advice = $_POST['advice'];
$tests_requested = $_POST['tests_requested'];
$date = $_POST['date'];
$next_visit = $_POST['calendar'];
$doctor_name = $_POST['doctor_name'];
$speciality = $_POST['Spleci'];
$phone_number = $_POST['PhoneNumber'];
$email_id = $_POST['email_id'];
$medicine_name = $_POST['medicineName'];
$dose = $_POST['PatientDose'];
$timing = $_POST['timing'];
$duration = $_POST['duration'];
$frequency = $_POST['frequency'];
$note = $_POST['NoteWrite'];
    if(!empty($id)){
        $query = ")" or die(error($conn));
        $result = $conn->query($query);
        if($result){
            echo "Inserted Successfully!";
        }
    }

if($blood_pressure != "" && $pluse != "" && $height != "" ) {
    if($emr_id != "") {
        $UpdateEMRData = mysqli_query($conn, "UPDATE prescription_emr SET patient_name='$patient_name', ph_number='$ph_number', p_gender='$p_gender', blood_pressure='$blood_pressure',pluse='$pluse',height='$height',weight='$weight',temperature='$temperature',spo2='$spo2',complaint='$complaint',diagnosis='$Diagnosis',advice='$advice',tests_requested='$tests_requested', date='$date', next_visit='$next_visit',doctor_name='$doctor_name',speciality='$speciality',phone_number='$phone_number',email_id='$email_id',medicine_name='$medicine_name',dose='$dose',timing='$timing',duration='$duration',frequency='$frequency',note='$note' WHERE emr_id='$emr_id'") or die(mysqli_error($conn));
        if($UpdateEMRData) {
            $msg = 2;
        }
    } else {
        $InserEMRData = mysqli_query($conn, "INSERT INTO prescription_emr(patient_name, ph_number, p_gender, blood_pressure, pluse, height, weight, temperature, spo2, complaint, diagnosis, advice, tests_requested, date, next_visit, doctor_name, speciality, phone_number, email_id, medicine_name, dose, timing, duration, frequency, note, status, create_date_time, create_by, modify_by) VALUES ('$patient_name', '$ph_number', '$p_gender', '$blood_pressure','$pluse','$height','$weight','$temperature','$spo2','$complaint','$Diagnosis','$advice','$tests_requested', '$date', '$next_visit','$doctor_name','$speciality','$phone_number','$email_id','$medicine_name','$dose','$timing','$duration','$frequency','$note','1','$datetime','1','1');") or die(mysqli_error($conn));
        if($InserEMRData) {
            $msg = 1;
        }
    }
}


echo $msg;

?>

