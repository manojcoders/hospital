<?php
require_once("../../config/functions.php");

$search = $_POST['search'] ?? '';
$field  = $_POST['field']  ?? '';
$orgId  = $_POST['org_id'] ?? '';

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

// Escape and prepare values
$column      = $fieldMap[$field];
$escapedOrg  = escape($orgId);
$escapedSearch = escape($search);

// Build query
$query = "
    SELECT DISTINCT patient_registration_id, full_name, mobile_number, patient_id, appointment_id
    FROM inp_patient_registration
    WHERE org_id = '$escapedOrg' AND $column LIKE '%$escapedSearch%'
    LIMIT 20
";

$result = mysqli_query($conn, $query);

$data = [];
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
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
}

echo json_encode([$field => $data]);
exit;
?>
