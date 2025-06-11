<?php
require_once("../../config/functions.php");

if (!empty($_POST['org_id'])) {
    $org_id = mysqli_real_escape_string($conn, $_POST['org_id']);

    $query = mysqli_query($conn, "
        SELECT dept_id, departmentName 
        FROM department
        WHERE status='1' AND org_id='$org_id' 
        ORDER BY departmentName ASC
    ") or die(mysqli_error($conn));

    echo '<option value="">Select Department</option>';
    while ($row = mysqli_fetch_assoc($query)) {
        echo '<option value="' . $row['dept_id'] . '">' . htmlspecialchars($row['departmentName']) . '</option>';
    }
} else {
    echo '<option value="">Select Department</option>';
}
?>