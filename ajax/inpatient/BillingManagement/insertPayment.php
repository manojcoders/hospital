<?php
require_once("../../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId  = $_SESSION['org_id'];

$response = ['status' => 'error', 'message' => 'Invalid request.'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $bill_id          = escape($_POST['bill_id'] ?? '');
    $payment_date     = escape($_POST['payment_date'] ?? '');
    $new_paid_amount  = floatval($_POST['paid_amount'] ?? 0);
    $payment_mode     = escape($_POST['payment_mode'] ?? '');
    $paid_by          = escape($_POST['paid_by'] ?? '');
    $reference_number = escape($_POST['reference_number'] ?? '');
    $remarks          = escape($_POST['remarks'] ?? '');
    $org_id           = $SessionOrgId;
    $created_by       = $SessionUserId;
    $created_at       = date('Y-m-d H:i:s');

    try {
        $conn->begin_transaction();

        // Step 1: Fetch total existing payments
        $getExistingPaidQuery = "
            SELECT COALESCE(SUM(paid_amount), 0) AS total_paid
            FROM inp_payment
            WHERE bill_id = '$bill_id' AND status1 = '1' AND org_id = '$org_id'
        ";
        $existingPaidResult = mysqli_query($conn, $getExistingPaidQuery);
        if (!$existingPaidResult) {
            throw new Exception('Failed to fetch existing payments.');
        }

        $existingRow = mysqli_fetch_assoc($existingPaidResult);
        $existing_total_paid = floatval($existingRow['total_paid'] ?? 0);
        $updated_total_paid = $existing_total_paid + $new_paid_amount;

        // Step 2: Insert new payment
        $insertPaymentQuery = "
            INSERT INTO inp_payment (
                bill_id, payment_date, paid_amount, payment_mode, paid_by,
                reference_number, remarks, status1, org_id, created_by, created_at
            ) VALUES (
                '$bill_id', '$payment_date', '$new_paid_amount', '$payment_mode', '$paid_by',
                '$reference_number', '$remarks', '1', '$org_id', '$created_by', '$created_at'
            )
        ";
        if (!mysqli_query($conn, $insertPaymentQuery)) {
            throw new Exception('Failed to record new payment.');
        }

        // Step 3: Fetch current balance
        $getBalanceQuery = "
            SELECT balance_amount
            FROM inp_billing
            WHERE bill_number = '$bill_id' AND org_id = '$org_id'
        ";
        $balanceResult = mysqli_query($conn, $getBalanceQuery);
        if (!$balanceResult || mysqli_num_rows($balanceResult) === 0) {
            throw new Exception('Billing record not found.');
        }

        $balanceRow = mysqli_fetch_assoc($balanceResult);
        $current_balance = floatval($balanceRow['balance_amount'] ?? 0);
        $new_balance = $current_balance - $new_paid_amount;

        // Step 4: Update billing record
        $updateBillingQuery = "
            UPDATE inp_billing
            SET paid_amount = '$updated_total_paid',
                balance_amount = '$new_balance'
            WHERE bill_number = '$bill_id' AND org_id = '$org_id'
        ";
        if (!mysqli_query($conn, $updateBillingQuery)) {
            throw new Exception('Failed to update billing record.');
        }

        $conn->commit();
        $response = [
            'status' => 'success',
            'message' => 'Payment recorded successfully.',
            'new_paid_amount' => $updated_total_paid,
            'payment_added' => $new_paid_amount,
            'existing_paid' => $existing_total_paid
        ];
    } catch (Exception $e) {
        $conn->rollback();
        $response = ['status' => 'error', 'message' => $e->getMessage()];
    }
}

echo json_encode($response);
mysqli_close($conn);

?>








<?php
// require_once("../../../config/functions.php");
// $SessionUserId = $_SESSION['security_id'];
// $SessionRoleId = $_SESSION['role_id'];
// $SessionOrgId = $_SESSION['org_id'];

// if ($_SERVER['REQUEST_METHOD'] == 'POST') {

//     $bill_id           = escape($_POST['bill_id'] ?? '');
//     $payment_date      = escape($_POST['payment_date'] ?? '');
//     $new_paid_amount   = floatval($_POST['paid_amount'] ?? 0);
//     $payment_mode      = escape($_POST['payment_mode'] ?? '');
//     $paid_by           = escape($_POST['paid_by'] ?? '');
//     $reference_number  = escape($_POST['reference_number'] ?? '');
//     $remarks           = escape($_POST['remarks'] ?? '');
//     $org_id            = $SessionOrgId;
//     $created_by        = $_SESSION['security_id'];
//     $created_at        = date('Y-m-d H:i:s');


//     // Get existing total paid amount from all active payments for this bill
//     $getExistingPaidQuery = "SELECT COALESCE(SUM(paid_amount), 0) as total_paid 
//                             FROM inp_payment 
//                             WHERE bill_id = '$bill_id' AND status1 = '1' AND org_id = '$org_id'";
    
//     $existingPaidResult = mysqli_query($conn, $getExistingPaidQuery);
    
//     if ($existingPaidResult) {
//         $existingPaidRow = mysqli_fetch_assoc($existingPaidResult);
//         $existing_total_paid = floatval($existingPaidRow['total_paid'] ?? 0);
        
//         // Calculate new total paid amount
//         $updated_total_paid = $existing_total_paid + $new_paid_amount;
        
//         // Insert the new payment record
//         $insertPaymentQuery = "INSERT INTO inp_payment (bill_id, payment_date, paid_amount, payment_mode, paid_by, reference_number, remarks, status1, org_id, created_by, created_at) 
//                               VALUES ('$bill_id', '$payment_date', '$new_paid_amount', '$payment_mode', '$paid_by', '$reference_number', '$remarks', '1', '$org_id', '$created_by', '$created_at')";
        
//         if (mysqli_query($conn, $insertPaymentQuery)) {
//             // Update the billing record with new total paid amount
//             $getExistingBillingQuery = "SELECT balance_amount FROM inp_billing WHERE bill_number = '$bill_id' AND org_id = '$org_id'";
//             $existingBillingResult = mysqli_query($conn, $getExistingBillingQuery);
            
//             $new_balance_amount = 0; 
//             if ($existingBillingResult) {
//                 $existingBillingRow = mysqli_fetch_assoc($existingBillingResult);
//                 $existing_balance_amount = floatval($existingBillingRow['balance_amount'] ?? 0);
//                 // Calculate new balance amount
//                 $new_balance_amount = $existing_balance_amount - $new_paid_amount; 
//             }
//             $updateBillingQuery = "UPDATE inp_billing SET paid_amount = '$updated_total_paid', balance_amount = '$new_balance_amount' WHERE bill_number = '$bill_id' AND org_id = '$org_id'";
            
//             if (mysqli_query($conn, $updateBillingQuery)) {
//                 $response = [
//                     'status' => 'success', 
//                     'message' => 'Payment recorded successfully.',
//                     'new_paid_amount' => $updated_total_paid,
//                     'payment_added' => $new_paid_amount,
//                     'existing_paid' => $existing_total_paid
//                 ];
//             } else {
//                 $response = ['status' => 'error', 'message' => 'Failed to update billing record: ' . mysqli_error($conn)];
//             }
//         } else {
//             $response = ['status' => 'error', 'message' => 'Failed to record payment: ' . mysqli_error($conn)];
//         }
//     } else {
//         $response = ['status' => 'error', 'message' => 'Failed to fetch existing payments: ' . mysqli_error($conn)];
//     }
// }

// echo json_encode($response);
// mysqli_close($conn);
?>