<?php
require_once("../../config/functions.php");

// get org_id, guard non-superadmin
$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];
// $orgId = intval($_GET['org_id'] ?? ($SessionRoleId !== '1' ? $SessionOrgId : 0));
$orgId = !empty($_POST['orgId']) ? $_POST['orgId'] : $SessionOrgId;


// build query
$sql = "
  SELECT 
    patient_id,
    MAX(appointment_id) AS application_id,
    MAX(full_name) AS full_name
FROM inp_patient_registration
WHERE status1 = '1'
  AND org_id = {$orgId}
GROUP BY patient_id
ORDER BY full_name ASC
";
$res = mysqli_query($conn, $sql) or die(mysqli_error($conn));

$out = [];
while ($r = mysqli_fetch_assoc($res)) {
    $out[] = [
      'patient_id'     => $r['patient_id'],
      'application_id' => $r['application_id'],
      'full_name'      => $r['full_name']
    ];
}

header('Content-Type: application/json');
echo json_encode($out);
