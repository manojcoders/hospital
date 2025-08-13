<?php
require_once "../../config/functions.php";
header('Content-Type: application/json');

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];

$organizations = $_POST['organizations'] ?? '';
$results = [];

if (!isset($_POST['patient_id'])) {
    echo json_encode(["error" => "No patient_id provided"]);
    exit;
}

$patient_id = mysqli_real_escape_string($conn, $_POST['patient_id']);
$application_id = mysqli_real_escape_string($conn, $_POST['application_id']);
$org_id = ($SessionUserId == "1") ? $organizations : $SessionOrgId;

$query = "SELECT * FROM inp_final_prescription 
          WHERE patient_id = '$patient_id' AND application_id = '$application_id' AND org_id = '$org_id' 
          ORDER BY id DESC LIMIT 1";

$sql = mysqli_query($conn, $query);

if ($sql && mysqli_num_rows($sql) > 0) {
    $result['prescription'] = mysqli_fetch_object($sql);
    echo json_encode($result);
} else {
    echo json_encode([]);
}
?>
