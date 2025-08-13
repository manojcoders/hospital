<?php
require_once("../../config/functions.php");

// Start session to access $_SESSION['org_id']

    session_start();



$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId  = $_SESSION['org_id'];

$addorgid = " AND org_id='" . mysqli_real_escape_string($conn, $SessionOrgId) . "'";
if ($SessionUserId == "1") {
    $addorgid = " ";
}

$query = "SELECT dept_id, departmentName FROM department WHERE  status = '1' $addorgid";
$result = mysqli_query($conn, $query);

$options = "<option value=''>Select Department</option>";
while ($row = mysqli_fetch_assoc($result)) {
    $options .= "<option value='" . $row['dept_id'] . "'>" . $row['departmentName'] . "</option>";
}
echo $options;