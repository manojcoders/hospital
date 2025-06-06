<?php
require_once("../../../config/functions.php");
$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $bill_id = $_POST['bill_id'] ?? '';
    $payment_date = $_POST['payment_date'] ?? '';
    $paid_amount = $_POST['paid_amount'] ?? '';
    $payment_mode = $_POST['payment_mode'] ?? '';
    $paid_by = $_POST['paid_by'] ?? '';
    $reference_number = $_POST['reference_number'] ?? '';
    $remarks = $_POST['remarks'] ?? '';
    $org_id = $SessionOrgId;
    $created_by = $_SESSION['security_id'];
    $created_at = date('Y-m-d H:i:s');

    $query = "INSERT INTO inp_payment (bill_id, payment_date, paid_amount, payment_mode, paid_by, reference_number, remarks, status1, org_id, created_by, created_at) 
              VALUES ('$bill_id', '$payment_date', '$paid_amount', '$payment_mode', '$paid_by', '$reference_number', '$remarks', '1', '$org_id', '$created_by', '$created_at')";

    if (mysqli_query($conn, $query)) {
        $response = ['status' => 'success', 'message' => 'Payment recorded successfully.'];
    } else {
        $response = ['status' => 'error', 'message' => 'DB Error: ' . mysqli_error($conn)];
    }
}

echo json_encode($response);
mysqli_close($conn);
?>