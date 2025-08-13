<?php
require_once("../../config/functions.php");
session_start();

$SessionOrgId = $_SESSION['org_id'] ?? null;

$org_id = $_POST['org_id'] ?? $SessionOrgId;

if (!empty($org_id)) {
    $query = mysqli_query($conn, "SELECT DISTINCT patient_id FROM inp_patient_registration WHERE org_id='$org_id' ORDER BY patient_id ASC") or die(mysqli_error($conn));

    echo '<option value="">Select Patient ID</option>';
    while ($row = mysqli_fetch_assoc($query)) {
        echo '<option value="' . $row['patient_id'] . '">' . htmlspecialchars($row['patient_id']) . '</option>';
    }
} else {
    echo '<option value="">Select Patient ID</option>';
}

?>
