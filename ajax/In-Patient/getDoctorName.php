<?php
require_once("../../config/functions.php"); 

$dept_id = $_GET['dept_id'] ?? '';
$SessionOrgId = $_SESSION['org_id'] ?? '';

if ($dept_id == '') {
    echo '<option value="">Select Doctor</option>';
    exit;
}

$query = "SELECT doc_id, doctor_name FROM doctors 
          WHERE departments = '$dept_id' AND org_id = '$SessionOrgId' AND status = '1' AND doctor_type = 'In'
          ORDER BY doctor_name ASC";

$result = mysqli_query($conn, $query);

echo '<option value="">Select Doctor</option>';

while ($row = mysqli_fetch_assoc($result)) {
    echo '<option value="' . $row['doc_id'] . '">' . htmlspecialchars($row['doctor_name']) . '</option>';
}
?>
