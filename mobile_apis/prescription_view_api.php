<?php
require_once("../config/functions.php");

$SessionUserId = $_POST['security_id'];
$SessionRoleId = $_POST['role_id'];
$SessionOrgId = $_POST['org_id'];

$result = [];

$prescriptionData = mysqli_query($conn, "SELECT * FROM prescripition  WHERE status='1'  AND org_id='$SessionOrgId' ORDER BY prescription_id DESC") or die(mysqli_error($conn));

$count = mysqli_num_rows($prescriptionData);

while($resPrescriptionData = mysqli_fetch_object($prescriptionData)){
    // $test_name = $resPrescriptionData->test_id;
    // $ids = explode(',', $test_name);
    // $test_id = array_map(function($id) use ($conn) {
    //     return mysqli_real_escape_string($conn, trim($id));
    // }, $ids);
    // $ids_str = implode(',', $test_id);
    // $sql = "SELECT test_name FROM tests WHERE test_id IN ($ids_str)";
    // $testData = mysqli_query($conn, $sql) or die(mysqli_error($conn));
    // $GetTest = array();
    // while ($res1 = mysqli_fetch_object($testData)) {
    //     $test_name = $res1->test_name;
    //     $GetTest[] = $test_name;
    // }
    
    // $all_test_names = implode(', ', $GetTest);
    
    $data[] = array(
        'prescription_id' => $resPrescriptionData->prescription_id,
        'appointment_register_id' => $resPrescriptionData->appoint_register_id,
        'patient_uid' => $resPrescriptionData->patient_uid,
        'patient_name' => getAppointmentById($conn, $resPrescriptionData->patient_uid, $resPrescriptionData->org_id),
        'age' => $resPrescriptionData->age,
        'gender' => $resPrescriptionData->gender,
        'rx_group_id' =>  $resPrescriptionData->rx_id,
        'rx_group_name' =>  getRXGroupNameById($conn, $resPrescriptionData->rx_id),
        'test_group_id' => $resPrescriptionData->test_group_id,
        'test_group_name' => getTestById($conn, $resPrescriptionData->test_group_id),
        // 'test_ids' => $resPrescriptionData->test_id,
        // 'test_names' => $all_test_names,
        'create_date_time' => $resPrescriptionData->create_date,
        'create_by' => getUserNameById($conn, $resPrescriptionData->create_by),
        'modify_by' => getUserNameById($conn, $resPrescriptionData->modify_by),
        'org_id' => getUserNameByOrgId($conn, $resPrescriptionData->org_id)
    );
}

// $prescriptionMedicineData = mysqli_query($conn, "SELECT pm_id, prescription_id, medicine_id, unit_id, dosage_id, intake_id, time_id, frequency_ids, duration, quantity, note FROM prescription_medicines WHERE status='1' AND org_id='$SessionOrgId'") or die(mysqli_error($conn));
// while($resPrescriptionMedicineData = mysqli_fetch_object($prescriptionMedicineData)){

//     $PrescriptionMedicineData[] = array(
//         'prescription_medicine_id' => $resPrescriptionMedicineData->pm_id,
//         'prescription_id' => $resPrescriptionMedicineData->prescription_id,
//         'medicine_id' => $resPrescriptionMedicineData->medicine_id,
//         'medicine_names' => getMedicineById($conn, $resPrescriptionMedicineData->medicine_id),
//         'unit_id' => getUniteById($conn, $resPrescriptionMedicineData->unit_id),
//         'dosage_id' => getDosageById($conn, $resPrescriptionMedicineData->dosage_id),
//         'intake_id' => $resPrescriptionMedicineData->intake_id,
//         'time_id' => getTimesById($conn, $resPrescriptionMedicineData->time_id),
//         'frequency_ids' => getFrequencyById($conn, $resPrescriptionMedicineData->frequency_ids),
//         'duration' => $resPrescriptionMedicineData->duration,
//         'quantity' => $resPrescriptionMedicineData->quantity,
//         'note' => $resPrescriptionMedicineData->note,
//     );
// }


// $data[] =array(
//     'PrescriptionData'=>$PrescriptionData,
//     // 'PrescriptionMedicineData'=>$PrescriptionMedicineData
// );

if($count > 0){
    $result = array(
        'status' => "success",
        'message' => "Retrieving data for Prescription.",
        'data' =>$data
    );

} else{
    $result = array(
        'status' => "failed",
        'message' => "Prescription data not found",
        'data' => []
    );
} 
echo json_encode($result);

?>