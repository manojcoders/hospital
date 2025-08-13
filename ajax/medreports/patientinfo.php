<?php
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];

$org_id = $_POST['organization_id'];
$fieldName = $_POST['fieldName'];
$fieldValue = $_POST['fieldValue'];

$fieldMap = [
    'patient_id' => 'patient_registration_id ',
    'appointment_id' => 'patient_registration_id ',
  
];

$where = "org_id = '$org_id'";

if (!empty($fieldName) && isset($fieldMap[$fieldName]) && !empty($fieldValue)) {
    $column = $fieldMap[$fieldName];
    $where .= " AND $column = '$fieldValue'";
}

$query = mysqli_query($conn, 
        "SELECT 
            patient_id, 
            appointment_id, 
          
            patient_registration_id  
        FROM  inp_patient_registration
        WHERE $where LIMIT 1"
        
);

if ($row = mysqli_fetch_assoc($query)) {
    echo json_encode([
        'success' => true,
        'data' => [
            'patient_id' => $row['patient_id'],
            'appointment_id' => $row['appointment_id']
          
        ]
    ]);
} else {
    echo json_encode(['success' => false]);
}

?>