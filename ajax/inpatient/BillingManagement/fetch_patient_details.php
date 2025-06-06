<?php
require_once("../../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];

$org_id = $_GET['org_id'] ?? '';
$patient_id = $_GET['patient_id'] ?? '';

$response = [];

if (!empty($org_id) && !empty($patient_id)) {
    $query = "
        SELECT 
            ipr.patient_id,
            ipr.appointment_id,
            ipr.package_id,
            ip.package_name,
            ip.final_price
        FROM inp_patient_registration AS ipr
        JOIN inp_package AS ip
            ON ipr.package_id = ip.package_id
        WHERE ipr.patient_id = '$patient_id' 
          AND ipr.org_id = '$org_id'
    ";

    $result = mysqli_query($conn, $query) or die(mysqli_error($conn));
        while ($row = mysqli_fetch_assoc($result)) {
            $item = [
                'patient_id'         => $row['patient_id'],
                'appointment_id'     => $row['appointment_id'],
                'package_id'         => $row['package_id'],
                'package_name'       => $row['package_name'],
                'final_price'        => $row['final_price'],
                'additional_charges' => 0,
                'paid_amount'        => 0,
                'bill_number'        => null,
            ];

            $chargesQuery = "
                SELECT 
                    SUM(additional_charges) AS total_additional, 
                    SUM(total_amount) AS total_amount_sum
                FROM inp_charges 
                WHERE patient_id = '{$row['patient_id']}' 
                AND application_id = '{$row['appointment_id']}'
                AND org_id = '$org_id'
            ";
            $chargesResult = mysqli_query($conn, $chargesQuery);
            if ($chargesResult && mysqli_num_rows($chargesResult) > 0) {
                $chargesRow = mysqli_fetch_assoc($chargesResult);
                $item['additional_charges'] = $chargesRow['total_additional'] ?? 0;
                if (empty($row['package_id'])) {
                    $item['final_price'] += $chargesRow['total_additional'] ?? 0;
                } 
            }

           $billingQuery = "
                SELECT billing_id, bill_number, tax_amount, discount_amount
                FROM inp_billing 
                WHERE patient_id = '{$row['patient_id']}' 
                AND application_id = '{$row['appointment_id']}' 
                AND org_id = '$org_id'
                AND status1 = '1'
                LIMIT 1
            ";
            $billingResult = mysqli_query($conn, $billingQuery);
            if ($billingResult && mysqli_num_rows($billingResult) > 0) {
                $billingRow = mysqli_fetch_assoc($billingResult);

                $item['bill_number']     = $billingRow['bill_number'];
                $item['tax_amount']      = $billingRow['tax_amount'] ?? 0;
                $item['discount_amount'] = $billingRow['discount_amount'] ?? 0;

                $paymentQuery = "
                    SELECT SUM(paid_amount) AS total_paid 
                    FROM inp_payment 
                    WHERE bill_id = '{$billingRow['bill_number']}'
                    AND org_id = '$org_id'
                    AND status1 = '1'
                ";
                $paymentResult = mysqli_query($conn, $paymentQuery);
                if ($paymentResult && mysqli_num_rows($paymentResult) > 0) {
                    $paymentRow = mysqli_fetch_assoc($paymentResult);
                    $item['paid_amount'] = $paymentRow['total_paid'] ?? 0;
                }
            }


            $response[] = $item;
        }


    echo json_encode($response);
} else {
    echo json_encode(['error' => 'org_id or patient_id not provided']);
}

mysqli_close($conn);
