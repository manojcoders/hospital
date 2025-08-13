<?php
require_once("../../config/functions.php");

if (isset($_POST['patient_id']) && !empty($_POST['patient_id'])) {
    $patient_id = $_POST['patient_id'];

    $query = mysqli_query($conn, "
        SELECT appointment_id 
        FROM inp_patient_registration 
        WHERE patient_id='$patient_id' 
        ORDER BY appointment_id DESC
    ") or die(mysqli_error($conn));

    echo '<option value="">Select Appointment ID</option>';

    $first = true;
    while ($row = mysqli_fetch_assoc($query)) {
        $selected = $first ? ' selected' : '';
        echo '<option value="' . $row['appointment_id'] . '"' . $selected . '>' . htmlspecialchars($row['appointment_id']) . '</option>';
        $first = false;
    }
} else {
    echo '<option value="">Select Appointment ID</option>';
}
?>
