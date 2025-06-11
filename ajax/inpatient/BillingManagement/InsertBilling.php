<?php
require_once("../../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];

date_default_timezone_set("Asia/Kolkata");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize all inputs
    $billing_id = isset($_POST['billing_id']) ? mysqli_real_escape_string($conn, $_POST['billing_id']) : '';
    $patient_id = mysqli_real_escape_string($conn, $_POST['patientId']);
    $application_id = mysqli_real_escape_string($conn, $_POST['applicationId']);
    $bill_number = !empty($_POST['bill_number']) ? mysqli_real_escape_string($conn, $_POST['bill_number']) : uniqid("BILL-");
    $bill_category = isset($_POST['bill_category']) ? mysqli_real_escape_string($conn, $_POST['bill_category']) : '';
    $billing_date = date("Y-m-d H:i:s");

    $total_amount = mysqli_real_escape_string($conn, $_POST['total_amount']);
    $discount_amount = mysqli_real_escape_string($conn, $_POST['discount_amount']);
    $paid_amount = mysqli_real_escape_string($conn, $_POST['paid_amount']);
    $additional_charges = mysqli_real_escape_string($conn, $_POST['total_additional_charges']);
    $pending_amount = mysqli_real_escape_string($conn, $_POST['pending_amount']);
    $tax_amount = mysqli_real_escape_string($conn, isset($_POST['tax_amount']) ? $_POST['tax_amount'] : 0);
    $net_amount = mysqli_real_escape_string($conn, isset($_POST['net_amount']) ? $_POST['net_amount'] : 0);

    $payment_mode = mysqli_real_escape_string($conn, $_POST['amount_method']);
    $billing_note = mysqli_real_escape_string($conn, $_POST['billing_note']);
    $org_id = mysqli_real_escape_string($conn, $_POST['organizations']);

    $generated_by = $SessionUserId;
    $created_by = $SessionUserId;
    $modified_by = $SessionUserId;
    $created_at = date("Y-m-d H:i:s");
    $updated_at = date("Y-m-d H:i:s");
    $status1 = 1;

    $balance_amount = $pending_amount;
    $payment_status = ($balance_amount <= 0) ? 'Paid' : 'Pending';

    if (empty($billing_id)) {
        // INSERT query
        $query = "INSERT INTO inp_billing (
            patient_id, application_id, bill_number, bill_category, billing_date,
            total_amount, tax_amount, discount_amount, net_amount, paid_amount,
            additional_charges, balance_amount, payment_status, payment_mode,
            org_id, generated_by, billing_note, created_by, modified_by, created_at,
            updated_at, status1
        ) VALUES (
            '$patient_id', '$application_id', '$bill_number', '$bill_category', '$billing_date',
            '$total_amount', '$tax_amount', '$discount_amount', '$net_amount', '$paid_amount',
            '$additional_charges', '$balance_amount', '$payment_status', '$payment_mode',
            '$org_id', '$generated_by', '$billing_note', '$created_by', '$modified_by', '$created_at',
            '$updated_at', '$status1'
        )";

        $msgSuccess = 'Billing record inserted successfully.';
    } else {
        // UPDATE query
        $query = "UPDATE inp_billing SET
            patient_id = '$patient_id',
            application_id = '$application_id',
            bill_number = '$bill_number',
            bill_category = '$bill_category',
            billing_date = '$billing_date',
            total_amount = '$total_amount',
            tax_amount = '$tax_amount',
            discount_amount = '$discount_amount',
            net_amount = '$net_amount',
            paid_amount = '$paid_amount',
            additional_charges = '$additional_charges',
            balance_amount = '$balance_amount',
            payment_status = '$payment_status',
            payment_mode = '$payment_mode',
            org_id = '$org_id',
            billing_note = '$billing_note',
            modified_by = '$modified_by',
            updated_at = '$updated_at'
        WHERE billing_id = '$billing_id'";

        $msgSuccess = 'Billing record updated successfully.';
    }

    if (mysqli_query($conn, $query)) {
        echo json_encode(['status' => 'success', 'message' => $msgSuccess]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Database error: ' . mysqli_error($conn)]);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method']);
}

mysqli_close($conn);
?>
