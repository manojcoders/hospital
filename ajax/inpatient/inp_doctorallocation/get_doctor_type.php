<?php
require_once("../../../config/config.php");

if(isset($_POST['doctor_id'])) {
    $doctor_id = $_POST['doctor_id'];
    $query = mysqli_query($conn, "SELECT doctor_type FROM doctors WHERE doc_id = '$doctor_id'");
    $result = mysqli_fetch_assoc($query);
    
    echo json_encode([
        'doctor_type' => $result['doctor_type'] ?? 'In' // Default to In if not found
    ]);
}