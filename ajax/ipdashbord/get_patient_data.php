<?php
require_once("../../config/functions.php");

$search  = isset($_POST['search'])  ? $_POST['search']  : '';
$field   = isset($_POST['field'])   ? $_POST['field']   : '';
$orgId   = isset($_POST['org_id'])  ? $_POST['org_id']  : '';

// Map frontend field names to DB columns
$fieldMap = [
    'patient_name'    => 'full_name',
    'mobile_number'   => 'mobile_number',
    'patient_id'      => 'patient_id',
    'appointment_id'  => 'appointment_id'  
];

if (!isset($fieldMap[$field])) {
    echo json_encode([$field => []]);
    exit;
}

$column = $fieldMap[$field];

$query = "SELECT DISTINCT patient_registration_id, full_name, mobile_number, patient_id, appointment_id
          FROM inp_patient_registration
          WHERE org_id = ? AND $column LIKE ?
          LIMIT 20";

$stmt = $conn->prepare($query);
$searchTerm = "%$search%";
$stmt->bind_param("ss", $orgId, $searchTerm);
$stmt->execute();
$result = $stmt->get_result();

$data = [];
while ($row = $result->fetch_assoc()) {
    $text = '';
    switch ($field) {
        case 'patient_name':
            $text = $row['full_name'];
            break;
        case 'mobile_number':
            $text = $row['mobile_number'];
            break;
        case 'patient_id':
            $text = $row['patient_id'];
            break;
        case 'appointment_id':
            $text = $row['appointment_id'];  
            break;
    }

    if ($text) {
        $data[] = [
            'id'   => $row['patient_registration_id'],
            'text' => $text
        ];
    }
}

echo json_encode([$field => $data]);
exit;
