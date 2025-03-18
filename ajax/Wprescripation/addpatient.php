<?php
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];


$msg = 0;

$prescription_id = $_POST['prescription_id'];
$organizations = $_POST['organizations'];
$prescriptiondate = $_POST['prescriptiondate'];
$prescriptionplace = $_POST['prescriptionplace'];
$patientIdName = $_POST['patientIdName'];
$patientId = $_POST['patientId'];
$appoint_register_id = $_POST['appoint_register_id'];
$age = $_POST['age'];
$Gender = $_POST['gender'];
$rx_id = $_POST['rx_id'];
$test_group_id = $_POST['test_group_id'];
$drugName = $_POST['drugName'];
$Type = $_POST['type'];
$unitName = $_POST['unit'];
$BPsit = $_POST['BPsit'];
$BPstand = $_POST['BPstand'];
$weight = $_POST['weight'];
$height = $_POST['height'];
$GRBS = $_POST['GRBS'];
$heartrate = $_POST['heartrate'];
$temperature = $_POST['temperature'];
$resp = $_POST['resp'];
$sp02percent = $_POST['sp02percent'];
$bloodgroup = $_POST['bloodgroup'];
$CPAP = $_POST['CPAP'];
$HFNC = $_POST['HFNC'];
$VO2 = $_POST['VO2'];
$BMIvalue = $_POST['BMIvalue'];
$overviewofpatient = $_POST['overviewofpatient'];
$chiefcomplaint = $_POST['chiefcomplaint'];
$pasthistory = $_POST['pasthistory'];
$systemicexam = $_POST['systemicexam'];
$previousinvest = $_POST['previousinvest'];
$review = $_POST['review'];
$remarks = $_POST['remarks'];
$transferdetails = $_POST['transferdetails'];
$dosage = $_POST['dosage'];
//$inTake = $_POST['when'];
//$Time = $_POST['time'];
$frequency= $_POST['frequency'];
$duration= $_POST['duration'];
$quantity= $_POST['quantity'];
$tests = $_POST['tests'];
$note = $_POST['notes'];
$reviewafter = $_POST['reviewafter'];
$reviewafterdate = $_POST['reviewafterdate'];
$instructions = $_POST['instructions'];
$vitalid = $_POST['vitalid'];
// echo json_encode($additinalnote);
// echo json_encode($patientvitals);
if ($drugName !="") {
    if($prescription_id != "") {
        if($SessionUserId == "1"){
            if($organizations != ""){
                if($vitalid != ""){
                    $UpdatePrescData = mysqli_query($conn, "UPDATE prescripition SET prescriptiondate ='$prescriptiondate',place='$prescriptionplace',patient_name='$patientIdName', patient_uid='$patientId',appoint_register_id='$appoint_register_id' ,age='$age', gender='$Gender', rx_id='$rx_id',test_group_id='$test_group_id', test_id='$tests',chiefcomplaint='$chiefcomplaint', pasthistory='$pasthistory', systemicexam='$systemicexam', previousinvest='$previousinvest', review='$review', remarks='$remarks', transferdetails='$transferdetails',
                    reviewafter='$reviewafter',reviewafterdate='$reviewafterdate', instructions='$instructions',modify_by='$SessionUserId', org_id='$organizations' WHERE prescription_id='$prescription_id'") or die(mysqli_error($conn));
                    $UpdatevitalsData = mysqli_query($conn, "UPDATE vitals SET BPsit='$BPsit', BPstand='$BPstand', weight='$weight',height='$height',GRBS='$GRBS', heartrate='$heartrate', temperature='$temperature',resp='$resp',sp02percent='$sp02percent',bloodgroup='$bloodgroup',CPAP='$CPAP',HFNC='$HFNC',VO2='$VO2',BMIvalue='$BMIvalue',  Overviewofpatient='$overviewofpatient' WHERE appointment_id='$appoint_register_id' AND vital_id='$vitalid'") or die(mysqli_error($conn));
                    $deleteOldPrescData = mysqli_query($conn, "DELETE FROM prescription_medicines WHERE prescription_id='$prescription_id'") or die(mysqli_error($conn));
                    for ($i=0; $i < count($drugName); $i++) {
                        // $inTakestr = join(',', $inTake[$i]);
                        // $teststr = join(',', $tests[$i]);
                        $InserPrescSubData = mysqli_query($conn, "INSERT INTO prescription_medicines(prescription_id, medicine_id, type_id,unit_id, dosage_id, frequency_ids, duration, quantity, note, patient_vitals, status, created_by, create_date_time, modified_by, modified_date_time, org_id) VALUES ('$prescription_id', '$drugName[$i]','$Type[$i]','$unitName[$i]', '$dosage[$i]','$frequency[$i]','$duration[$i]','$quantity[$i]','$note[$i]','$vitalid','1', '$SessionUserId', '$datetime','$SessionUserId', '$SessionUserId','$organizations')") or die(mysqli_error($conn));
                    }
                }else{
                    $UpdatePrescData = mysqli_query($conn, "UPDATE prescripition SET prescriptiondate ='$prescriptiondate',place='$prescriptionplace',patient_name='$patientIdName', patient_uid='$patientId',appoint_register_id='$appoint_register_id' ,age='$age', gender='$Gender', rx_id='$rx_id',test_group_id='$test_group_id', test_id='$tests',chiefcomplaint='$chiefcomplaint', pasthistory='$pasthistory', systemicexam='$systemicexam', previousinvest='$previousinvest', review='$review', remarks='$remarks', transferdetails='$transferdetails',
                    reviewafter='$reviewafter',reviewafterdate='$reviewafterdate', instructions='$instructions',modify_by='$SessionUserId', org_id='$organizations' WHERE prescription_id='$prescription_id'") or die(mysqli_error($conn));
                    $insertVitalsData = mysqli_query($conn,"INSERT INTO vitals (appointment_id,BPsit, BPstand, weight, height, GRBS, heartrate,temperature, resp, sp02percent, bloodgroup, CPAP, HFNC, VO2, BMIvalue,Overviewofpatient, org_id, created_by, modified_by,createdatetime) VALUES ('$appoint_register_id', '$BPsit', '$BPstand', '$weight', '$height', '$GRBS', '$heartrate', '$temperature', '$resp', '$sp02percent', '$bloodgroup', '$CPAP', '$HFNC', '$VO2', '$BMIvalue','$overviewofpatient','$organizations','$SessionUserId','$SessionUserId', '$datetime')") or die(mysqli_error($conn));
                    $deleteOldPrescData = mysqli_query($conn, "DELETE FROM prescription_medicines WHERE prescription_id='$prescription_id'") or die(mysqli_error($conn));
                    for ($i=0; $i < count($drugName); $i++) {
                        // $inTakestr = join(',', $inTake[$i]);
                        // $teststr = join(',', $tests[$i]);
                        $InserPrescSubData = mysqli_query($conn, "INSERT INTO prescription_medicines(prescription_id, medicine_id, type_id,unit_id, dosage_id, frequency_ids, duration, quantity, note, patient_vitals, status, created_by, create_date_time, modified_by, modified_date_time, org_id) VALUES ('$prescription_id', '$drugName[$i]','$Type[$i]','$unitName[$i]', '$dosage[$i]','$frequency[$i]','$duration[$i]','$quantity[$i]','$note[$i]','$vitalid','1', '$SessionUserId', '$datetime','$SessionUserId', '$SessionUserId','$organizations')") or die(mysqli_error($conn));
                    }
                }
            }
            $msg = 2;
        } else{
            if($vitalid != ""){
                $UpdatePrescData = mysqli_query($conn, "UPDATE prescripition SET prescriptiondate ='$prescriptiondate',place='$prescriptionplace',patient_name='$patientIdName', patient_uid='$patientId',appoint_register_id='$appoint_register_id' ,age='$age', gender='$Gender', rx_id='$rx_id',test_group_id='$test_group_id', test_id='$tests',chiefcomplaint='$chiefcomplaint', pasthistory='$pasthistory', systemicexam='$systemicexam', previousinvest='$previousinvest', review='$review', remarks='$remarks', transferdetails='$transferdetails',
                    reviewafter='$reviewafter',reviewafterdate='$reviewafterdate', instructions='$instructions',modify_by='$SessionUserId', org_id='$organizations' WHERE prescription_id='$prescription_id'") or die(mysqli_error($conn));
                $UpdatevitalsData = mysqli_query($conn, "UPDATE vitals SET BPsit='$BPsit', BPstand='$BPstand', weight='$weight',height='$height',GRBS='$GRBS', heartrate='$heartrate', temperature='$temperature',resp='$resp',sp02percent='$sp02percent',bloodgroup='$bloodgroup',CPAP='$CPAP',HFNC='$HFNC',VO2='$VO2',BMIvalue='$BMIvalue',  Overviewofpatient='$overviewofpatient' WHERE appointment_id='$appoint_register_id' AND vital_id='$vitalid'") or die(mysqli_error($conn));
                $deleteOldPrescData = mysqli_query($conn, "DELETE FROM prescription_medicines WHERE prescription_id='$prescription_id'") or die(mysqli_error($conn));
                for ($i=0; $i < count($drugName); $i++) {
                    // $inTakestr = join(',', $inTake[$i]);
                    // $teststr = join(',', $tests[$i]);
                    $InserPrescSubData = mysqli_query($conn, "INSERT INTO prescription_medicines(prescription_id, medicine_id, type_id, unit_id, dosage_id, frequency_ids, duration, quantity, note,patient_vitals, status, created_by, create_date_time, modified_by, modified_date_time, org_id) VALUES ('$prescription_id', '$drugName[$i]','$Type[$i]','$unitName[$i]', '$dosage[$i]','$frequency[$i]','$duration[$i]','$quantity[$i]','$note[$i]','$patientvitals','1', '$SessionUserId', '$datetime','$SessionUserId', '$SessionUserId','$SessionOrgId')") or die(mysqli_error($conn));
                }
            }else{
                $UpdatePrescData = mysqli_query($conn, "UPDATE prescripition SET prescriptiondate ='$prescriptiondate',place='$prescriptionplace',patient_name='$patientIdName', patient_uid='$patientId',appoint_register_id='$appoint_register_id' ,age='$age', gender='$Gender', rx_id='$rx_id',test_group_id='$test_group_id', test_id='$tests',chiefcomplaint='$chiefcomplaint', pasthistory='$pasthistory', systemicexam='$systemicexam', previousinvest='$previousinvest', review='$review', remarks='$remarks', transferdetails='$transferdetails',
                    reviewafter='$reviewafter',reviewafterdate='$reviewafterdate', instructions='$instructions',modify_by='$SessionUserId', org_id='$organizations' WHERE prescription_id='$prescription_id'") or die(mysqli_error($conn));
                $insertVitalsData = mysqli_query($conn,"INSERT INTO vitals (appointment_id,BPsit, BPstand, weight, height, GRBS, heartrate,temperature, resp, sp02percent, bloodgroup, CPAP, HFNC, VO2, BMIvalue,Overviewofpatient, org_id, created_by, modified_by,createdatetime) VALUES ('$appoint_register_id', '$BPsit', '$BPstand', '$weight', '$height', '$GRBS', '$heartrate', '$temperature', '$resp', '$sp02percent', '$bloodgroup', '$CPAP', '$HFNC', '$VO2', '$BMIvalue','$overviewofpatient','$organizations','$SessionUserId','$SessionUserId', '$datetime')") or die(mysqli_error($conn));
                $deleteOldPrescData = mysqli_query($conn, "DELETE FROM prescription_medicines WHERE prescription_id='$prescription_id'") or die(mysqli_error($conn));
                for ($i=0; $i < count($drugName); $i++) {
                    // $inTakestr = join(',', $inTake[$i]);
                    // $teststr = join(',', $tests[$i]);
                    $InserPrescSubData = mysqli_query($conn, "INSERT INTO prescription_medicines(prescription_id, medicine_id, type_id, unit_id, dosage_id, frequency_ids, duration, quantity, note,patient_vitals, status, created_by, create_date_time, modified_by, modified_date_time, org_id) VALUES ('$prescription_id', '$drugName[$i]','$Type[$i]','$unitName[$i]', '$dosage[$i]','$frequency[$i]','$duration[$i]','$quantity[$i]','$note[$i]','$patientvitals','1', '$SessionUserId', '$datetime','$SessionUserId', '$SessionUserId','$SessionOrgId')") or die(mysqli_error($conn));
                }
            }
                $msg = 2;
        }
    } else {
        if($SessionUserId == "1"){
            if($organizations != ""){
                if($vitalid != ""){
                $InserPrescData = mysqli_query($conn, "INSERT INTO prescripition(prescriptiondate,place,patient_name, patient_uid, appoint_register_id, age, gender, rx_id,test_group_id, test_id, chiefcomplaint, pasthistory, systemicexam, previousinvest, review, remarks, transferdetails, reviewafter,reviewafterdate, instructions, status, create_by, modify_by, org_id) VALUES ('$prescriptiondate','$prescriptionplace','$patientIdName', '$patientId', '$appoint_register_id', '$age', '$Gender', '$rx_id','$test_group_id','$tests','$chiefcomplaint','$pasthistory','$systemicexam','$previousinvest','$review','$remarks','$transferdetails',
                '$reviewafter','$reviewafterdate','$instructions', '1', '$SessionUserId', '$SessionUserId','$organizations')") or die(mysqli_error($conn));
                $result = mysqli_query($conn, "SELECT prescription_id FROM prescripition WHERE appoint_register_id='$appoint_register_id' ORDER BY prescription_id DESC LIMIT 1") or die(mysqli_error($conn));
                $row = mysqli_fetch_assoc($result);
                $fresh_prescription_id = $row['prescription_id'];
                $UpdatevitalsData = mysqli_query($conn, "UPDATE vitals SET BPsit='$BPsit', BPstand='$BPstand', weight='$weight',height='$height',GRBS='$GRBS', heartrate='$heartrate', temperature='$temperature',resp='$resp',sp02percent='$sp02percent',bloodgroup='$bloodgroup',CPAP='$CPAP',HFNC='$HFNC',VO2='$VO2',BMIvalue='$BMIvalue', Overviewofpatient='$overviewofpatient' WHERE appointment_id='$appoint_register_id' AND vital_id='$vitalid'") or die(mysqli_error($conn));
                $prescription_id = mysqli_insert_id($conn);

                for ($i=0; $i < count($drugName); $i++) {
                    // $inTakestr = join(',', $inTake[$i]);
                    // $teststr = join(',', $tests[$i]);
                    $InserPrescSubData = mysqli_query($conn, "INSERT INTO prescription_medicines(prescription_id, medicine_id, type_id, unit_id, dosage_id, frequency_ids, duration, quantity, note,patient_vitals, status, created_by, create_date_time, modified_by, modified_date_time, org_id) VALUES ('$fresh_prescription_id', '$drugName[$i]','$Type[$i]','$unitName[$i]', '$dosage[$i]','$frequency[$i]','$duration[$i]','$quantity[$i]','$note[$i]','$vitalid','1', '$SessionUserId', '$datetime','$SessionUserId', '$SessionUserId','$organizations')") or die(mysqli_error($conn));
                }
            }else{
                $InserPrescData = mysqli_query($conn, "INSERT INTO prescripition(prescriptiondate,place,patient_name, patient_uid, appoint_register_id, age, gender, rx_id,test_group_id, test_id, chiefcomplaint, pasthistory, systemicexam, previousinvest, review, remarks, transferdetails, reviewafter,reviewafterdate, instructions, status, create_by, modify_by, org_id) VALUES ('$prescriptiondate','$prescriptionplace','$patientIdName', '$patientId', '$appoint_register_id', '$age', '$Gender', '$rx_id','$test_group_id','$tests','$chiefcomplaint','$pasthistory','$systemicexam','$previousinvest','$review','$remarks','$transferdetails',
                '$reviewafter','$reviewafterdate','$instructions', '1', '$SessionUserId', '$SessionUserId','$organizations')") or die(mysqli_error($conn));
                $result = mysqli_query($conn, "SELECT prescription_id FROM prescripition WHERE appoint_register_id='$appoint_register_id' ORDER BY prescription_id DESC LIMIT 1") or die(mysqli_error($conn));
                $row = mysqli_fetch_assoc($result);
                $fresh_prescription_id = $row['prescription_id'];
                $insertVitalsData = mysqli_query($conn,"INSERT INTO vitals (appointment_id,BPsit, BPstand, weight, height, GRBS, heartrate,temperature, resp, sp02percent, bloodgroup, CPAP, HFNC, VO2, BMIvalue,Overviewofpatient, org_id, created_by, modified_by,createdatetime) VALUES ('$appoint_register_id', '$BPsit', '$BPstand', '$weight', '$height', '$GRBS', '$heartrate', '$temperature', '$resp', '$sp02percent', '$bloodgroup', '$CPAP', '$HFNC', '$VO2', '$BMIvalue','$overviewofpatient','$organizations','$SessionUserId','$SessionUserId', '$datetime')") or die(mysqli_error($conn));
                $prescription_id = mysqli_insert_id($conn);

                for ($i=0; $i < count($drugName); $i++) {
                    // $inTakestr = join(',', $inTake[$i]);
                    // $teststr = join(',', $tests[$i]);
                    $InserPrescSubData = mysqli_query($conn, "INSERT INTO prescription_medicines(prescription_id, medicine_id, type_id, unit_id, dosage_id, frequency_ids, duration, quantity, note,patient_vitals, status, created_by, create_date_time, modified_by, modified_date_time, org_id) VALUES ('$fresh_prescription_id', '$drugName[$i]','$Type[$i]','$unitName[$i]', '$dosage[$i]','$frequency[$i]','$duration[$i]','$quantity[$i]','$note[$i]','$vitalid','1', '$SessionUserId', '$datetime','$SessionUserId', '$SessionUserId','$organizations')") or die(mysqli_error($conn));
                }
            }
            }
            $msg = 1;
        } else{
            if($SessionOrgId != ""){
                if($vitalid != ""){
                    $InserPrescData = mysqli_query($conn, "INSERT INTO prescripition(prescriptiondate,place,patient_name, patient_uid, appoint_register_id, age, gender, rx_id,test_group_id, test_id, chiefcomplaint, pasthistory, systemicexam, previousinvest, review, remarks, transferdetails, reviewafter,reviewafterdate, instructions, status, create_by, modify_by, org_id) VALUES ('$prescriptiondate','$prescriptionplace','$patientIdName', '$patientId', '$appoint_register_id', '$age', '$Gender', '$rx_id','$test_group_id','$tests','$chiefcomplaint','$pasthistory','$systemicexam','$previousinvest','$review','$remarks','$transferdetails',
                '$reviewafter','$reviewafterdate','$instructions', '1', '$SessionUserId', '$SessionUserId','$organizations')") or die(mysqli_error($conn));
                $result = mysqli_query($conn, "SELECT prescription_id FROM prescripition WHERE appoint_register_id='$appoint_register_id' ORDER BY prescription_id DESC LIMIT 1") or die(mysqli_error($conn));
                $row = mysqli_fetch_assoc($result);
                $fresh_prescription_id = $row['prescription_id'];
                $UpdatevitalsData = mysqli_query($conn, "UPDATE vitals SET BPsit='$BPsit', BPstand='$BPstand', weight='$weight',height='$height',GRBS='$GRBS', heartrate='$heartrate', temperature='$temperature',resp='$resp',sp02percent='$sp02percent',bloodgroup='$bloodgroup',CPAP='$CPAP',HFNC='$HFNC',VO2='$VO2',BMIvalue='$BMIvalue',  Overviewofpatient='$overviewofpatient' WHERE appointment_id='$appoint_register_id' AND vital_id='$vitalid'") or die(mysqli_error($conn));
                $prescription_id = mysqli_insert_id($conn);
                for ($i=0; $i < count($drugName); $i++) {
                    // $inTakestr = join(',', $inTake[$i]);
                    // $teststr = join(',', $tests[$i]);
                    $InserPrescSubData = mysqli_query($conn, "INSERT INTO prescription_medicines(prescription_id, medicine_id, type_id, unit_id, dosage_id, frequency_ids, duration, quantity, note, patient_vitals, status, created_by, create_date_time, modified_by, modified_date_time, org_id) VALUES ('$fresh_prescription_id', '$drugName[$i]','$Type[$i]','$unitName[$i]', '$dosage[$i]','$frequency[$i]','$duration[$i]','$quantity[$i]','$note[$i]','$vitalid','1', '$SessionUserId', '$datetime','$SessionUserId', '$SessionUserId','$SessionOrgId')") or die(mysqli_error($conn));
                }
            }else{
                $InserPrescData = mysqli_query($conn, "INSERT INTO prescripition(prescriptiondate,place,patient_name, patient_uid, appoint_register_id, age, gender, rx_id,test_group_id, test_id, chiefcomplaint, pasthistory, systemicexam, previousinvest, review, remarks, transferdetails, reviewafter,reviewafterdate, instructions, status, create_by, modify_by, org_id) VALUES ('$prescriptiondate','$prescriptionplace','$patientIdName', '$patientId', '$appoint_register_id', '$age', '$Gender', '$rx_id','$test_group_id','$tests','$chiefcomplaint','$pasthistory','$systemicexam','$previousinvest','$review','$remarks','$transferdetails',
                '$reviewafter','$reviewafterdate','$instructions', '1', '$SessionUserId', '$SessionUserId','$organizations')") or die(mysqli_error($conn));
                $result = mysqli_query($conn, "SELECT prescription_id FROM prescripition WHERE appoint_register_id='$appoint_register_id' ORDER BY prescription_id DESC LIMIT 1") or die(mysqli_error($conn));
                $row = mysqli_fetch_assoc($result);
                $fresh_prescription_id = $row['prescription_id'];
                $insertVitalsData = mysqli_query($conn,"INSERT INTO vitals (appointment_id,BPsit, BPstand, weight, height, GRBS, heartrate,temperature, resp, sp02percent, bloodgroup, CPAP, HFNC, VO2, BMIvalue,Overviewofpatient, org_id, created_by, modified_by,createdatetime) VALUES ('$appoint_register_id', '$BPsit', '$BPstand', '$weight', '$height', '$GRBS', '$heartrate', '$temperature', '$resp', '$sp02percent', '$bloodgroup', '$CPAP', '$HFNC', '$VO2', '$BMIvalue','$overviewofpatient','$organizations','$SessionUserId','$SessionUserId', '$datetime')") or die(mysqli_error($conn));
                $prescription_id = mysqli_insert_id($conn);
                for ($i=0; $i < count($drugName); $i++) {
                    // $inTakestr = join(',', $inTake[$i]);
                    // $teststr = join(',', $tests[$i]);
                    $InserPrescSubData = mysqli_query($conn, "INSERT INTO prescription_medicines(prescription_id, medicine_id, type_id, unit_id, dosage_id, frequency_ids, duration, quantity, note, patient_vitals, status, created_by, create_date_time, modified_by, modified_date_time, org_id) VALUES ('$fresh_prescription_id', '$drugName[$i]','$Type[$i]','$unitName[$i]', '$dosage[$i]','$frequency[$i]','$duration[$i]','$quantity[$i]','$note[$i]','$vitalid','1', '$SessionUserId', '$datetime','$SessionUserId', '$SessionUserId','$SessionOrgId')") or die(mysqli_error($conn));
                }
            }
                $msg = 1;
            }
        }
    }
}
echo $msg;
return;

