<?php
require_once("../../config/functions.php");

// Fetch only active doctors
$query = "SELECT doc_id, doctor_name,  doctor_charge 
          FROM doctors 
          WHERE status = '1' AND doctor_type = 'In'
          ORDER BY doctor_name";

$result = mysqli_query($conn, $query);

$doctors = [];
while ($row = mysqli_fetch_assoc($result)) {
    $doctors[] = $row;
}

// Return data as JSON
header('Content-Type: application/json');
echo json_encode($doctors);
?>