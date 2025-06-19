<?php
// File: ajax/Inp_Clinical_Supervision/getDoctorsByOrg.php
require_once("../../config/functions.php"); // ensures session started and $conn is available

// Session info
$SessionRoleId = $_SESSION['role_id'] ?? '';
$SessionOrgId  = $_SESSION['org_id']   ?? '';

// Determine orgId: if superadmin (role_id == '1') and GET param provided, use it; otherwise use session org
if (isset($_GET['org_id']) && $SessionRoleId === '1') {
    $orgId = intval($_GET['org_id']);
} else {
    $orgId = intval($SessionOrgId);
}

header('Content-Type: application/json');
if ($orgId <= 0) {
    echo json_encode([]);
    exit;
}

try {
    $sql = "
      SELECT doc_id AS id,
             doctor_name AS name
      FROM doctors
      WHERE org_id = ?
        AND status = '1' AND doctor_type='in'
      ORDER BY doctor_name ASC
    ";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $orgId);
    $stmt->execute();
    $res = $stmt->get_result();

    $out = [];
    while ($row = $res->fetch_assoc()) {
        $out[] = [
            'id'   => $row['id'],
            'name' => $row['name']
        ];
    }
    echo json_encode($out);
    $stmt->close();
} catch (Exception $e) {
    // Optionally log error: error_log($e->getMessage());
    echo json_encode([]);
}
