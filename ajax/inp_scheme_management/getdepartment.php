<?php
require_once("../../config/functions.php");

$org_id = $_POST['org_id'] ?? '';

if (empty($org_id)) {
    echo '<option value="">No organization selected</option>';
    exit;
}

$query = "SELECT dept_id, departmentName FROM department 
          WHERE org_id = '$org_id' AND status = '1'";

$result = mysqli_query($conn, $query);

if (!$result) {
    echo '<option value="">Error loading departments</option>';
    exit;
}

// ✅ Always start with "Select Department"
echo '<option value="">Select Department</option>';

while ($row = mysqli_fetch_assoc($result)) {
    echo '<option value="' . $row['dept_id'] . '">' . $row['departmentName'] . '</option>';
}
?>
