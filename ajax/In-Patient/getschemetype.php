<?php
require_once "../../config/functions.php";
header('Content-Type: application/json');

$SessionUserId = $_SESSION['security_id'] ?? '';
$SessionOrgId = $_SESSION['org_id'] ?? '';

$scheme_name = $_GET['scheme_name'] ?? '';
$organizations = $_GET['org_id'] ?? $SessionOrgId;
$org_id = ($SessionUserId == "1") ? $organizations : $SessionOrgId;

if (empty($org_id) || empty($scheme_name)) {
    echo json_encode(["error" => "Missing organization ID or scheme name"]);
    exit;
}

// Step 1: Get scheme_type ID
$query1 = "SELECT scheme_type FROM inp_scheme_management 
           WHERE org_id = '$org_id' 
           AND scheme_management_id = '$scheme_name' 
           AND status1 = '1'";
$result1 = mysqli_query($conn, $query1);

if ($result1 && mysqli_num_rows($result1) > 0) {
    $row1 = mysqli_fetch_assoc($result1);
    $scheme_type_id = $row1['scheme_type'];

    // Step 2: Fetch scheme_type_name and ID
    $query2 = "SELECT scheme_type_id, scheme_type_name FROM inp_scheme_type 
               WHERE scheme_type_id = '$scheme_type_id' 
               AND org_id = '$org_id' 
               AND status = '1'";
    $result2 = mysqli_query($conn, $query2);

    if ($result2 && mysqli_num_rows($result2) > 0) {
        $row2 = mysqli_fetch_assoc($result2);
        echo json_encode([
            'scheme_type_id' => $row2['scheme_type_id'],
            'scheme_type_name' => $row2['scheme_type_name']
        ]);
    } else {
        echo json_encode(["error" => "Scheme type name not found"]);
    }

} else {
    echo json_encode(["error" => "Scheme not found"]);
}
?>
