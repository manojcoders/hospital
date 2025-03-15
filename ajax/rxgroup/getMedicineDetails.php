<?php
require_once "../../config/functions.php";

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];

$medicine_id = $_POST['medicine_id'];

$query = "SELECT m.medicine_type, m.dosage, u.unit_id 
          FROM medicines m 
          LEFT JOIN units u ON m.dosage = u.unit_name 
          WHERE m.medicine_id = '$medicine_id'";

$result = mysqli_query($conn, $query);

if ($row = mysqli_fetch_assoc($result)) {
    $results = [
        'type' => $row['medicine_type'],  
        'unit' => $row['unit_id'] ?? ''  
    ];
} else {
    $results = [
        'type' => '',
        'unit' => ''
    ];
}

echo json_encode($results);
?>
