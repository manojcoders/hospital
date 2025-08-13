<?php
require_once("../../config/functions.php");

$patient_registration_id = $_POST['patient_registration_id'] ?? '';

if (empty($patient_registration_id)) {
    echo json_encode(['error' => 'Patient ID missing']);
    exit;
}

// Sanitize input
$patient_registration_id = escape($patient_registration_id);

// Prepare query
$query = "
    SELECT patient_registration_id, full_name, mobile_number, patient_id, appointment_id
    FROM inp_patient_registration
    WHERE patient_registration_id = '$patient_registration_id'
    LIMIT 1
";

$result = mysqli_query($conn, $query);

if ($result && $row = mysqli_fetch_assoc($result)) {
    echo json_encode([
        'patient_registration_id' => $row['patient_registration_id'],
        'patient_name'            => $row['full_name'],
        'mobile_number'           => $row['mobile_number'],
        'patient_id'              => $row['patient_id'],
        'appointment_id'          => $row['appointment_id']
    ]);
} else {
    echo json_encode(['error' => 'Patient not found']);
}
exit;
?>
