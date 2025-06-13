<?php
require_once "../../config/functions.php";
header('Content-Type: application/json');

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];

$organizations = $_POST['org_id'] ?? $SessionOrgId;
$org_id = ($SessionUserId == "1") ? $organizations : $SessionOrgId;

// Check if org_id is set
if (empty($org_id)) {
    echo json_encode(["error" => "No organization ID provided"]);
    exit;
}

// Fetch scheme names for the given org_id
$query = "SELECT scheme_management_id, scheme_name,scheme_type FROM inp_scheme_management WHERE org_id = '$org_id' AND status1 = '1'";
$sql = mysqli_query($conn, $query);

$results = [];
if ($sql && mysqli_num_rows($sql) > 0) {
    while ($row = mysqli_fetch_assoc($sql)) {
        $results[] = $row; // includes scheme_management_id and scheme_name
    }
    echo json_encode($results);
} else {
    echo json_encode([]);
}
?>
