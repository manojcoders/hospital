<?php
require_once("../../config/functions.php");

$patients = [];

// $query = mysqli_query($conn, "SELECT * FROM appointment_online GROUP BY appoint_register_id");
$query = mysqli_query($conn, "SELECT DISTINCT patient_name, mobile_number FROM appointment_online WHERE patient_name IS NOT NULL AND mobile_number IS NOT NULL");

while ($row = mysqli_fetch_assoc($query)) {
    $patients[] = [
        'name' => $row['patient_name'],
        'mobile' => $row['mobile_number']
    ];
}

echo json_encode($patients);
?>
