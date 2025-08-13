<?php
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId  = $_SESSION['org_id'];

$addorgid = " AND org_id='" . mysqli_real_escape_string($conn, $SessionOrgId) . "'";
if ($SessionUserId == "1") {
    $addorgid = " ";
}


if (isset($_POST['department_id'])) {
    $dept_id = $_POST['department_id'];

    // Fetch doctors matching department and org_id
    $query = "SELECT doc_id, doctor_name,doctor_visit_charge FROM doctors 
              WHERE departments = '$dept_id'  AND doctor_type = 'In' AND status = '1'$addorgid";
    $result = mysqli_query($conn, $query);

   $options = "<option value=''>Select Doctor</option>";
while ($row = mysqli_fetch_assoc($result)) {
    $docId = $row['doc_id'];
    $docName = $row['doctor_name'];
    $fee = $row['doctor_visit_charge'] ?? 0;
    
    $options .= "<option value='$docId' data-fee='$fee'>$docName</option>";
}


    echo $options;
}
?>