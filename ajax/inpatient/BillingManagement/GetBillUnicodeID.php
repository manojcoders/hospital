<?php
require_once("../../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];

$orgId = isset($_GET['org_id']) && !empty($_GET['org_id']) ? $_GET['org_id'] : $SessionOrgId;

function generateBillNumber($conn, $orgId) {
    $datePart = date('Ymd');
    $orgPart = str_pad($orgId, 3, '0', STR_PAD_LEFT); // e.g., 001
    $prefix = "B" . $datePart . $orgPart; // e.g., B20250606001

    $sql = "SELECT bill_number FROM inp_billing 
            WHERE org_id = '$orgId' AND bill_number LIKE '$prefix%' 
            ORDER BY billing_id DESC LIMIT 1";

    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);

    if ($row && !empty($row['bill_number'])) {
        $lastBill = $row['bill_number'];
        $lastSeq = intval(substr($lastBill, strlen($prefix))); // Extract just the sequence
        $newSeq = $lastSeq + 1;
    } else {
        $newSeq = 1;
    }

    $sequencePart = str_pad($newSeq, 4, '0', STR_PAD_LEFT); // e.g., 0001
    return $prefix . $sequencePart; // e.g., B202506060010001
}


$billNumber = generateBillNumber($conn, $orgId);
echo json_encode($billNumber);
?>
