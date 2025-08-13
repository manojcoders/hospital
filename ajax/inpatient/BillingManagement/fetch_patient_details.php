<?php
require_once("../../../config/functions.php");

$org_id = $_GET['org_id'] ?? '';
$patient_id = $_GET['patient_id'] ?? '';

$response = [];

if (!empty($org_id) && !empty($patient_id)) {
    $org_id = mysqli_real_escape_string($conn, $org_id);
    $patient_id = mysqli_real_escape_string($conn, $patient_id);

    $query = "
        SELECT 
            ipr.patient_id,
            ipr.appointment_id,
            ipr.package_id,
            ip.package_name,
            COALESCE(ip.final_price, 0) as final_price,
            COALESCE(ip.total_medicine_cost, 0) as total_medicine_cost,
            COALESCE(ip.total_tests_cost, 0) as total_tests_cost,
            COALESCE(ip.total_procedure_cost, 0) as total_procedure_cost,
            COALESCE(ip.total_cost, 0) as total_cost,
            COALESCE(ip.doctor_total_charge, 0) as doctor_total_charge,
            COALESCE(ip.visit_doctors_total_charge, 0) as visit_doctors_total_charge
        FROM inp_patient_registration AS ipr
        LEFT JOIN inp_package AS ip ON ipr.package_id = ip.package_id
        WHERE ipr.patient_id = '$patient_id'
        AND ipr.org_id = '$org_id'
        AND ipr.admission_status = 'Admitted'
        ORDER BY ipr.created_at DESC
        LIMIT 1
    ";

    $result = mysqli_query($conn, $query);

    if (!$result || mysqli_num_rows($result) === 0) {
        echo json_encode(['error' => 'No matching patient found']);
        exit;
    }

    while ($row = mysqli_fetch_assoc($result)) {
        $original_doctor_charge = (float)($row['doctor_total_charge'] ?? 0);
        $original_visit_doctor_charge = (float)($row['visit_doctors_total_charge'] ?? 0);
        $total_original_doctor = $original_doctor_charge + $original_visit_doctor_charge;

        $item = [
            'patient_id'                    => $row['patient_id'],
            'appointment_id'                => $row['appointment_id'],
            'package_id'                    => $row['package_id'] ?? null,
            'package_name'                  => $row['package_name'] ?? 'No Package Assigned',
            'final_price'                   => (float)($row['final_price'] ?? 0),
            'original_medicine'             => (float)($row['total_medicine_cost'] ?? 0),
            'original_prescription'         => (float)($row['total_tests_cost'] ?? 0),
            'original_lab'                  => (float)($row['total_procedure_cost'] ?? 0),
            'original_room'                 => (float)($row['total_cost'] ?? 0),
            'original_doctor_charge'        => $original_doctor_charge,
            'original_visit_doctor_charge'  => $original_visit_doctor_charge,
            'original_doctor'               => $total_original_doctor,
            'actual_medicine'               => 0,
            'actual_prescription'           => 0,
            'actual_lab'                    => 0,
            'actual_room'                   => 0,
            'actual_doctor'                 => 0,
            'actual_initail_doctor_charge'  => 0,
            'actual_doctor_visit_charge'    => 0,
            'medicine_diff'                 => 0,
            'prescription_diff'             => 0,
            'lab_diff'                      => 0,
            'room_diff'                     => 0,
            'doctor_diff'                   => 0,
            'total_diff'                    => 0,
            'additional_charges'            => 0,
            'paid_amount'                   => 0,
            'bill_number'                   => null,
            'tax_amount'                    => 0,
            'discount_amount'               => 0,
            'total_doctor_charge'           => 0
        ];

        // Charges Query
        $chargesQuery = "
            SELECT LOWER(charge_type) AS charge_type, SUM(total_amount) AS total_additional
            FROM inp_charges
            WHERE patient_id = '{$row['patient_id']}'
            AND application_id = '{$row['appointment_id']}'
            AND org_id = '$org_id'
            AND LOWER(charge_type) IN (
                'medication', 'procedures', 'investigations',
                'doctor charge', 'initail_doctor_charge', 'doctor_visit_charge'
            )
            GROUP BY LOWER(charge_type)
        ";
        $chargesResult = mysqli_query($conn, $chargesQuery);
        while ($chargeRow = mysqli_fetch_assoc($chargesResult)) {
            $type = $chargeRow['charge_type'];
            $amount = (float)$chargeRow['total_additional'];
            switch ($type) {
                case 'medication':
                    $item['actual_medicine'] = $amount;
                    $item['medicine_diff'] = max(0, $amount - $item['original_medicine']);
                    break;
                case 'procedures':
                    $item['actual_prescription'] = $amount;
                    $item['prescription_diff'] = max(0, $amount - $item['original_prescription']);
                    break;
                case 'investigations':
                    $item['actual_lab'] = $amount;
                    $item['lab_diff'] = max(0, $amount - $item['original_lab']);
                    break;
                case 'doctor charge':
                    $item['actual_doctor'] = $amount;
                    break;
                case 'initail_doctor_charge':
                    $item['actual_initail_doctor_charge'] = $amount;
                    break;
                case 'doctor_visit_charge':
                    $item['actual_doctor_visit_charge'] = $amount;
                    break;
            }
        }

        $item['total_doctor_charge'] = $item['actual_doctor'] + $item['actual_initail_doctor_charge'] + $item['actual_doctor_visit_charge'];
        $item['doctor_diff'] = max(0, $item['total_doctor_charge'] - $item['original_doctor']);

        // Room Charges
        $roomQuery = "
            SELECT amount, extra_charge, allocation_start, allocation_end
            FROM inp_room_allocation
            WHERE patient_id = '{$row['patient_id']}'
            AND org_id = '$org_id'
            AND status1 = '1'
            ORDER BY allocation_start ASC
        ";
        $roomResult = mysqli_query($conn, $roomQuery);
        $totalRoom = 0;
        $totalExtra = 0;
        $enddatestring = '';

        while ($roomRow = mysqli_fetch_assoc($roomResult)) {
            $startDate = $roomRow['allocation_start'];
            $endDate = $roomRow['allocation_end'];

            if (empty($endDate) || $endDate == '0000-00-00' || $endDate == '0000-00-00 00:00:00') {
                $endDate = date('Y-m-d H:i:s');
                $enddatestring .= $endDate . '_2';
            }

            try {
                $start = new DateTime($startDate);
                $end = new DateTime($endDate);
                if ($end < $start) $end = clone $start;
                $days = $end->diff($start)->days + 1;

                $roomAmount = (float)$roomRow['amount'];
                $extraCharge = (float)$roomRow['extra_charge'];

                $totalRoom += $roomAmount * $days;
                $totalExtra += $extraCharge * $days;
            } catch (Exception $e) {
                error_log("Date error for patient {$row['patient_id']}: " . $e->getMessage());
                continue;
            }
        }

        $item['enddates'] = $enddatestring;
        $item['actual_room'] = $totalRoom + $totalExtra;
        $item['room_diff'] = max(0, $item['actual_room'] - $item['original_room']);
        $item['total_room_amount'] = $totalRoom;
        $item['total_extra_charge'] = $totalExtra;

        $item['total_diff'] = $item['medicine_diff'] + $item['prescription_diff'] + $item['lab_diff'] + $item['room_diff'] + $item['doctor_diff'];
        $item['additional_charges'] = $item['total_diff'];

        if (empty($row['package_id']) || $item['final_price'] == 0) {
            $item['final_price'] = 0;
            $item['medicine_diff'] = $item['actual_medicine'];
            $item['prescription_diff'] = $item['actual_prescription'];
            $item['lab_diff'] = $item['actual_lab'];
            $item['room_diff'] = $item['actual_room'];
            $item['doctor_diff'] = $item['total_doctor_charge'];
            $item['total_diff'] = $item['medicine_diff'] + $item['prescription_diff'] + $item['lab_diff'] + $item['room_diff'] + $item['doctor_diff'];
            $item['additional_charges'] = $item['total_diff'];
        }

        // Billing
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
            if ($paymentResult) {
                $paymentRow = mysqli_fetch_assoc($paymentResult);
                $item['paid_amount'] = $paymentRow['total_paid'] ?? 0;
            }
        }

        $response[] = $item;
    }

    echo json_encode($response, JSON_PRETTY_PRINT);
} else {
    echo json_encode(['error' => 'Missing org_id or patient_id']);
}

mysqli_close($conn);
