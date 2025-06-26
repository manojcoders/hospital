<?php
require_once("../../../config/functions.php");

$org_id = $_GET['org_id'] ?? '';
$patient_id = $_GET['patient_id'] ?? '';

$response = [];

if (!empty($org_id) && !empty($patient_id)) {
    // Modified query to use LEFT JOIN so patients without packages are still included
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
        LEFT JOIN inp_package AS ip
            ON ipr.package_id = ip.package_id
        WHERE ipr.patient_id = ? 
        AND ipr.org_id = ?
        AND ipr.admission_status = 'Admitted'
        ORDER BY ipr.created_at DESC
        LIMIT 1
    ";

    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "ss", $patient_id, $org_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (!$result || mysqli_num_rows($result) === 0) {
        echo json_encode(['error' => 'No matching patient found']);
        exit;
    }

    while ($row = mysqli_fetch_assoc($result)) {
        // Handle package values - use 0 if no package is assigned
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

        // Charges from inp_charges
              $chargesQuery = "
            SELECT 
                LOWER(charge_type) AS charge_type,
                SUM(total_amount) AS total_additional
            FROM inp_charges 
            WHERE patient_id = ? 
            AND application_id = ?
            AND org_id = ?
            AND LOWER(charge_type) IN ('medication', 'procedures', 'investigations', 'doctor charge', 'initail_doctor_charge', 'doctor_visit_charge')
            GROUP BY LOWER(charge_type)
        ";

        $chargesStmt = mysqli_prepare($conn, $chargesQuery);
        mysqli_stmt_bind_param($chargesStmt, "sss", $row['patient_id'], $row['appointment_id'], $org_id);
        mysqli_stmt_execute($chargesStmt);
        $chargesResult = mysqli_stmt_get_result($chargesStmt);

        while ($chargeRow = mysqli_fetch_assoc($chargesResult)) {
            $type = $chargeRow['charge_type'];
            $amount = (float)$chargeRow['total_additional'];
            switch ($type) {
                case 'medication':  // Fixed: was 'medicines'
                    $item['actual_medicine'] = $amount;
                    $item['medicine_diff'] = max(0, $amount - $item['original_medicine']);
                    break;
                case 'procedures':  // Fixed: was 'prescription'
                    $item['actual_prescription'] = $amount;
                    $item['prescription_diff'] = max(0, $amount - $item['original_prescription']);
                    break;
                case 'investigations':  // Fixed: was 'lab'
                    $item['actual_lab'] = $amount;
                    $item['lab_diff'] = max(0, $amount - $item['original_lab']);
                    break;
                case 'doctor charge':  // Fixed: was 'doctor_charge'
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

        // Calculate total actual doctor charges
        $item['total_doctor_charge'] = $item['actual_doctor'] + $item['actual_initail_doctor_charge'] + $item['actual_doctor_visit_charge'];
        
        // Calculate doctor difference (actual vs original)
        $item['doctor_diff'] = max(0, $item['total_doctor_charge'] - $item['original_doctor']);

        // ========== FIXED ROOM CHARGES CALCULATION ==========
        $roomQuery = "
            SELECT 
                amount,
                extra_charge,
                allocation_start,
                allocation_end
            FROM inp_room_allocation
            WHERE patient_id = ?
            AND org_id = ?
            AND status1 = '1'
            ORDER BY allocation_start ASC
        ";

        $roomStmt = mysqli_prepare($conn, $roomQuery);
        mysqli_stmt_bind_param($roomStmt, "ss", $row['patient_id'], $org_id);
        mysqli_stmt_execute($roomStmt);
        $roomResult = mysqli_stmt_get_result($roomStmt);

        $totalRoom = 0;
        $totalExtra = 0;
        $roomAllocations = [];

        // Fetch all room allocations into an array
        while ($roomRow = mysqli_fetch_assoc($roomResult)) {
            $roomAllocations[] = $roomRow;
        }
        $enddatestring='';
                // Process each room allocation with improved logic
        for ($i = 0; $i < count($roomAllocations); $i++) {
            $currentAllocation = $roomAllocations[$i];
            $startDate = $currentAllocation['allocation_start'];
            $endDate = $currentAllocation['allocation_end'];
            
            // If end date is null or invalid (0000-00-00 00:00:00)
            if (empty($endDate) || $endDate == '0000-00-00 00:00:00' || $endDate == '0000-00-00') {
                // Check if there's a next allocation
                // if (isset($roomAllocations[$i + 1])) {
                //     // Use the next allocation's start date as current allocation's end date
                //     $nextStartDate = $roomAllocations[$i + 1]['allocation_start'];
                    
                //     // Calculate end date as the day before next allocation starts
                //     $nextStart = new DateTime($nextStartDate);
                //     $nextStart->modify('-1 day');
                //     $endDate = $nextStart->format('Y-m-d H:i:s');
                //     $enddatestring.=$endDate.'_1';
                    
                // } else {
                    // No next allocation found, use current date as end date
                    $endDate = date('Y-m-d H:i:s');
                    $enddatestring.=$endDate.'_2';
            //}
            }
            
            // Calculate days between start and end date
            try {
                $start = new DateTime($startDate);
                $end = new DateTime($endDate);
                
                // Ensure end date is not before start date
                if ($end < $start) {
                    $end = clone $start;
                }
                
                $days = $end->diff($start)->days + 1; // +1 to include both start and end day
                
                // Calculate charges for this allocation period
                $roomAmount = (float)$currentAllocation['amount'];
                $extraCharge = (float)$currentAllocation['extra_charge'];
                
                $totalRoom += $roomAmount * $days;
                $totalExtra += $extraCharge * $days;
                
            } catch (Exception $e) {
                // Handle invalid date formats
                error_log("Date calculation error for patient {$row['patient_id']}: " . $e->getMessage());
                continue;
            }
        }
        // ========== END FIXED ROOM CHARGES CALCULATION ==========
        $item['enddates'] =$enddatestring;
        $item['actual_room'] = $totalRoom + $totalExtra;
        $item['room_diff'] = max(0, $item['actual_room'] - $item['original_room']);
        $item['total_room_amount'] = $totalRoom;     // Just for tooltip display
        $item['total_extra_charge'] = $totalExtra;  // Just for tooltip display
        // Calculate total difference including doctor charges
        $item['total_diff'] = $item['medicine_diff'] + $item['prescription_diff'] +
                              $item['lab_diff'] + $item['room_diff'] + $item['doctor_diff'];

        $item['additional_charges'] = $item['total_diff'];

        // For patients without packages, set package amount to 0 and calculate differences
        if (empty($row['package_id']) || $item['final_price'] == 0) {
            $item['final_price'] = 0; // No package means 0 base amount
            // Since package charges are 0, all actual charges become differences (additional charges)
            $item['medicine_diff'] = $item['actual_medicine'];
            $item['prescription_diff'] = $item['actual_prescription'];
            $item['lab_diff'] = $item['actual_lab'];
            $item['room_diff'] = $item['actual_room'];
            $item['doctor_diff'] = $item['total_doctor_charge'];
            
            // Recalculate total difference with actual charges as differences
            $item['total_diff'] = $item['medicine_diff'] + $item['prescription_diff'] +
                                  $item['lab_diff'] + $item['room_diff'] + $item['doctor_diff'];
            
            $item['additional_charges'] = $item['total_diff'];
        }

        // Billing info
        $billingQuery = "
            SELECT billing_id, bill_number, tax_amount, discount_amount
            FROM inp_billing 
            WHERE patient_id = ?
            AND application_id = ?
            AND org_id = ?
            AND status1 = '1'
            LIMIT 1
        ";

        $billingStmt = mysqli_prepare($conn, $billingQuery);
        mysqli_stmt_bind_param($billingStmt, "sss", $row['patient_id'], $row['appointment_id'], $org_id);
        mysqli_stmt_execute($billingStmt);
        $billingResult = mysqli_stmt_get_result($billingStmt);

        if ($billingResult && mysqli_num_rows($billingResult) > 0) {
            $billingRow = mysqli_fetch_assoc($billingResult);
            $item['bill_number'] = $billingRow['bill_number'];
            $item['tax_amount'] = $billingRow['tax_amount'] ?? 0;
            $item['discount_amount'] = $billingRow['discount_amount'] ?? 0;

            $paymentQuery = "
                SELECT SUM(paid_amount) AS total_paid 
                FROM inp_payment 
                WHERE bill_id = ?
                AND org_id = ?
                AND status1 = '1'
            ";
            $paymentStmt = mysqli_prepare($conn, $paymentQuery);
            mysqli_stmt_bind_param($paymentStmt, "ss", $billingRow['bill_number'], $org_id);
            mysqli_stmt_execute($paymentStmt);
            $paymentResult = mysqli_stmt_get_result($paymentStmt);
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
?>