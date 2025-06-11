<?php
require_once("../../../config/functions.php");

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
            ip.final_price,
            ip.total_medicine_cost,
            ip.total_tests_cost,
            ip.total_facility_cost,
            ip.total_procedure_cost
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
            'appointment_id'    => $row['appointment_id'],
            'package_id'        => $row['package_id'],
            'package_name'     => $row['package_name'],
            'final_price'       => $row['final_price'],
            'additional_charges' => 0,
            'paid_amount'       => 0,
            'bill_number'       => null,
            'medicine_diff'    => 0,
            'prescription_diff' => 0,
            'room_diff'         => 0,
            'lab_diff'          => 0,
            'total_diff'        => 0,
            'debug_charges'     => [] // For debugging
        ];

        // First, get all charge types to see what's actually in the database
        $debugQuery = "
            SELECT DISTINCT charge_type
            FROM inp_charges 
            WHERE org_id = '$org_id'
            LIMIT 50
        ";
        $debugResult = mysqli_query($conn, $debugQuery);
        while ($debugRow = mysqli_fetch_assoc($debugResult)) {
            $item['debug_charge_types'][] = $debugRow['charge_type'];
        }

        // Now get the charges for this patient
        $chargesQuery = "
            SELECT 
                charge_type,
                SUM(additional_charges) AS total_additional
            FROM inp_charges 
            WHERE patient_id = '{$row['patient_id']}' 
              AND application_id = '{$row['appointment_id']}'
              AND org_id = '$org_id'
              AND charge_type IN ('Medicines', 'Prescription', 'Room', 'Lab',
                                 'MEDICINES', 'PRESCRIPTION', 'ROOM', 'LAB',
                                 'medicine', 'prescription', 'room', 'lab')
            GROUP BY charge_type
        ";

        $chargesResult = mysqli_query($conn, $chargesQuery);
        
        // Store raw charge data for debugging
        $rawCharges = [];
        if ($chargesResult) {
            while ($chargeRow = mysqli_fetch_assoc($chargesResult)) {
                $rawCharges[] = $chargeRow;
            }
        }
        $item['debug_raw_charges'] = $rawCharges;

        // Initialize package limits
        $medicineLimit = (float)$row['total_medicine_cost'];
        $prescriptionLimit = (float)$row['total_tests_cost'];
        $roomLimit = (float)$row['total_facility_cost'];
        $labLimit = (float)$row['total_procedure_cost'];

        $item['debug_limits'] = [
            'medicine_limit' => $medicineLimit,
            'prescription_limit' => $prescriptionLimit,
            'room_limit' => $roomLimit,
            'lab_limit' => $labLimit
        ];

        // Calculate differences
        foreach ($rawCharges as $charge) {
            $type = strtolower($charge['charge_type']);
            $amount = (float)$charge['total_additional'];

            if (strpos($type, 'medicin') !== false) {
                $item['medicine_diff'] = max(0, $amount - $medicineLimit);
            }
            elseif (strpos($type, 'prescript') !== false) {
                $item['prescription_diff'] = max(0, $amount - $prescriptionLimit);
            }
            elseif (strpos($type, 'room') !== false) {
                $item['room_diff'] = max(0, $amount - $roomLimit);
            }
            elseif (strpos($type, 'lab') !== false) {
                $item['lab_diff'] = max(0, $amount - $labLimit);
            }
        }

        $item['total_diff'] = $item['medicine_diff'] + $item['prescription_diff'] + 
                             $item['room_diff'] + $item['lab_diff'];
        $item['additional_charges'] = $item['total_diff'];

        if (empty($row['package_id'])) {
            $item['final_price'] += $item['total_diff'];
        }

        // Billing and payment info (unchanged)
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
            $item['bill_number'] = $billingRow['bill_number'];
            $item['tax_amount'] = $billingRow['tax_amount'] ?? 0;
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

    echo json_encode($response, JSON_PRETTY_PRINT);
} else {
    echo json_encode(['error' => 'org_id or patient_id not provided']);
}

mysqli_close($conn);
?>