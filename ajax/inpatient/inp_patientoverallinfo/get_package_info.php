<?php
require_once("../../../config/functions.php");

$appoint_unicode = $_POST['appoint_unicode'];
$appoint_register_id = $_POST['appoint_register_id'];
$org_id = $_POST['org_id'];

$response = [];

$query = "
    SELECT r.full_name, r.mobile_number, r.admission_date, r.reason_for_admission, r.package_id, r.age, r.gender, r.blood_group,
           p.package_name, p.final_price, d.doctor_name
    FROM inp_patient_registration r
    LEFT JOIN inp_package p ON r.package_id = p.package_id AND p.status1 = '1'  
    
    LEFT JOIN doctors d ON r.doctor_in_charge = d.doc_id
    WHERE r.patient_id = '$appoint_unicode' 
      AND r.appointment_id = '$appoint_register_id'
      AND r.org_id = '$org_id'
      
    LIMIT 1
";

$result = mysqli_query($conn, $query);

if ($result && mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);

    $response = [
        'status' => 'success',
        'full_name' => $row['full_name'],
        'mobile_number' => $row['mobile_number'],
        'admission_date' => $row['admission_date'],
        'reason_for_admission' => $row['reason_for_admission'],
        'package_name' => $row['package_name'],
        'final_price' => $row['final_price'],
        'doctor_name' => $row['doctor_name'],
        'age' => $row['age'],
        'gender' => $row['gender'],
        'blood_group' => $row['blood_group']
    ];

    // Get vitals
$vitalsQuery = "
  SELECT 
    DATE(v.recorded_at) as date_only,
    v.temperature, v.spo2, v.weight, v.height, v.bmi, 
    v.bpSit_systolic, v.bpSit_diastolic, 
    v.bpStand_systolic, v.bpStand_diastolic, 
    v.heart_rate, v.grbs, v.patient_overview, v.respiration_rate, 
    v.recorded_at, 
    s.fullname AS recorded_by
  FROM inp_vitals v
  LEFT JOIN inp_staff_details s ON v.recorded_by = s.staff_id
  WHERE v.patient_id = '$appoint_unicode'
    AND v.application_id = '$appoint_register_id'
    AND v.org_id = '$org_id'
    AND v.status1= '1'
  ORDER BY v.recorded_at ASC
";

$vitalsResult = mysqli_query($conn, $vitalsQuery);

// Always define the response key
$response['vitals'] = [];

if ($vitalsResult && mysqli_num_rows($vitalsResult) > 0) {
  $tempVitals = [];

  while ($row = mysqli_fetch_assoc($vitalsResult)) {
    $date = $row['date_only'];

    if (!isset($tempVitals[$date])) {
      $tempVitals[$date] = [
        'date' => $date,
        'recorded_by' => $row['recorded_by'],
        'recorded_at' => $row['recorded_at'],
        'entries' => []
      ];
    }

    $tempVitals[$date]['entries'][] = [
      'temperature' => $row['temperature'],
      'spo2' => $row['spo2'],
      'weight' => $row['weight'],
      'height' => $row['height'],
      'bmi' => $row['bmi'],
      'bpSit_systolic' => $row['bpSit_systolic'],
      'bpSit_diastolic' => $row['bpSit_diastolic'],
      'bpStand_systolic' => $row['bpStand_systolic'],
      'bpStand_diastolic' => $row['bpStand_diastolic'],
      'heart_rate' => $row['heart_rate'],
      'grbs' => $row['grbs'],
      'patient_overview' => $row['patient_overview'],
      'respiration_rate' => $row['respiration_rate']
    ];
  }

  // Assign grouped and sorted vitals to response
  $response['vitals'] = array_values($tempVitals);
}





// Fetch allocated doctors
$doctorAllocQuery = "
    SELECT d.doctor_name, a.remarks, a.assign_date
    FROM inp_doctor_allocation a
    LEFT JOIN doctors d ON a.doctor_name = d.doc_id
    WHERE a.patient_id = '$appoint_unicode'
      AND a.application_id = '$appoint_register_id'
      AND a.org_id = '$org_id'
      AND a.status1= '1'
";

$doctorAllocResult = mysqli_query($conn, $doctorAllocQuery);
$response['allocated_doctors'] = [];

if ($doctorAllocResult && mysqli_num_rows($doctorAllocResult) > 0) {
    while ($row = mysqli_fetch_assoc($doctorAllocResult)) {
        $response['allocated_doctors'][] = [
            'doctor_name' => $row['doctor_name'],
            'remarks' => $row['remarks'],
            'assign_date'  => $row['assign_date']
        ];
    }
}

// Fetch prescribed medicines
$medicinesGrouped = [];


$prescribedQuery = "
    SELECT p.prescribed_on, d.doctor_name AS prescribed_by_name, pl.medicine_name
    FROM inp_prescription p
    LEFT JOIN doctors d ON p.prescribed_by = d.doc_id
    LEFT JOIN inp_prescription_list pl ON pl.prescription_id = p.prescription_id
    WHERE p.patient_id = '$appoint_unicode' 
      AND p.application_id = '$appoint_register_id' 
      AND p.org_id = '$org_id'
      AND p.status1= '1'
    ORDER BY p.prescribed_on ASC
";

$prescribedResult = mysqli_query($conn, $prescribedQuery);
$response['medicines'] = [];

if ($prescribedResult && mysqli_num_rows($prescribedResult) > 0) {
   $grouped = [];

while ($row = mysqli_fetch_assoc($prescribedResult)) {
   $dateOnly = date('Y-m-d', strtotime($row['prescribed_on']));
$prescribedBy = $row['prescribed_by_name'];
$key = $dateOnly . '|' . $prescribedBy;

if (!isset($grouped[$key])) {
    $grouped[$key] = [
        'prescribed_on' => $dateOnly,
        'prescribed_by' => $prescribedBy,
        'medicines' => []
    ];
}

$grouped[$key]['medicines'][] = [
    'medicine_name' => $row['medicine_name']
];

}

$response['medicines'] = array_values($grouped);
}



$proceduresQuery = "
    SELECT 
        pr.procedure_name,
        pt.procedure_type_name,
        ppr.performed_from,
        pr.procedure_cost,
        s.fullname AS performed_by
    FROM inp_patient_procedures ppr
    LEFT JOIN inp_procedures pr ON ppr.procedure_id = pr.procedure_id
    LEFT JOIN inp_procedure_type pt ON pr.procedure_type = pt.procedure_type_id
    LEFT JOIN inp_staff_details s ON ppr.performed_by = s.staff_id
    WHERE ppr.patient_id = '$appoint_unicode'
      AND ppr.application_id = '$appoint_register_id'
      AND ppr.org_id = '$org_id'
      AND ppr.status1 = '1'
";

$proceduresResult = mysqli_query($conn, $proceduresQuery);
$response['procedures'] = [];

if ($proceduresResult && mysqli_num_rows($proceduresResult) > 0) {
    while ($row = mysqli_fetch_assoc($proceduresResult)) {
        $response['procedures'][] = [
            'procedure_name' => $row['procedure_name'],
            'procedure_type_name' => $row['procedure_type_name'],
            'performed_from' => $row['performed_from'],
            'procedure_cost' => $row['procedure_cost'],
            'performed_by' => $row['performed_by']
        ];
    }
}

// Fetch scheme info
$schemesQuery = "
    SELECT 
        sm.scheme_name, 
        st.scheme_type_name,
        s.valid_from,
        s.valid_to,
        s.policy_number,
        s.approved_status,
        s.created_at
    FROM inp_schemes s
    LEFT JOIN inp_scheme_management sm 
        ON s.scheme_name = sm.scheme_management_id  
    LEFT JOIN inp_scheme_type st 
        ON s.scheme_type = st.scheme_type_id
    WHERE s.patient_id = '$appoint_unicode'
      AND s.application_id = '$appoint_register_id'
      AND s.org_id = '$org_id'
      AND s.status1 = '1'
    ORDER BY s.created_at ASC
";


$schemeResult = mysqli_query($conn, $schemesQuery);
$response['schemes'] = [];

if ($schemeResult && mysqli_num_rows($schemeResult) > 0) {
    while ($row = mysqli_fetch_assoc($schemeResult)) {
        $response['schemes'][] = [
            'scheme_name' => $row['scheme_name'],
            'valid_from' => $row['valid_from'],
            'valid_to' => $row['valid_to'],
            'scheme_type_name' => $row['scheme_type_name'],
            'policy_number' => $row['policy_number'],
            'approved_status' => $row['approved_status'],
            'created_at' => $row['created_at']
        ];
    }
}

// Fetch investigations data
$investigationQuery = "
    SELECT 
        i.prescribed_by, 
        d.doctor_name AS prescribed_by_name, 
        i.test_name, 
        i.charge, 
        i.performaed_on
    FROM inp_investigations i
    LEFT JOIN doctors d ON i.prescribed_by = d.doc_id
    WHERE i.patient_id = '$appoint_unicode'
      AND i.application_id = '$appoint_register_id'
      AND i.org_id = '$org_id'
      AND i.status1 = '1'
    ORDER BY i.performaed_on ASC
";

$investigationResult = mysqli_query($conn, $investigationQuery);
$response['investigations'] = [];

if ($investigationResult && mysqli_num_rows($investigationResult) > 0) {
    $grouped = [];

    while ($row = mysqli_fetch_assoc($investigationResult)) {
        $date = explode(' ', $row['performaed_on'])[0];

        if (!isset($grouped[$date])) {
            $grouped[$date] = [];
        }

        $tests = explode(',', $row['test_name']);
        $charges = explode(',', $row['charge']);
        $formattedTests = [];

        foreach ($tests as $index => $test) {
            $charge = isset($charges[$index]) ? $charges[$index] : '0';
            $formattedTests[] = trim($test) . ' - ₹' . trim($charge);
        }

        $grouped[$date][] = [
            'prescribed_by' => $row['prescribed_by_name'] ?: '--',
            'tests' => $formattedTests
        ];
    }

    
    foreach ($grouped as $date => $entries) {
        $response['investigations'][] = [
            'performaed_on' => $date,
            'entries' => $entries
        ];
    }
}


$billingQuery = "
    SELECT billing_date, bill_number, total_amount, paid_amount, balance_amount, payment_status
    FROM inp_billing
    WHERE patient_id = '$appoint_unicode'
      AND application_id = '$appoint_register_id'
      AND org_id = '$org_id'
      AND status1 = '1'
    ORDER BY STR_TO_DATE(billing_date, '%Y-%m-%d') DESC

    LIMIT 1
";

$billingResult = mysqli_query($conn, $billingQuery);
$response['billing'] = [];

if ($billingResult && mysqli_num_rows($billingResult) > 0) {
    $row = mysqli_fetch_assoc($billingResult);
    $response['billing'] = [
        'billing_date' => $row['billing_date'],
        'bill_number' => $row['bill_number'],
        'total_amount' => $row['total_amount'],
        'paid_amount' => $row['paid_amount'],
        'balance_amount' => $row['balance_amount'],
        'payment_status' => $row['payment_status']
    ];
}

$finalPrescriptionQuery = "
    SELECT fp.prescriptiondate, fp.reviewafter, fp.medicine_details, fp.test_details, d.doctor_name
    FROM inp_final_prescription fp
    LEFT JOIN doctors d ON d.doc_id = fp.doctor_name
    WHERE fp.patient_id = '$appoint_unicode'
      AND fp.application_id = '$appoint_register_id'
      AND fp.org_id = '$org_id'
      AND fp.status1 = '1'
    ORDER BY fp.prescriptiondate DESC
    LIMIT 1
";

$finalPrescriptionResult = mysqli_query($conn, $finalPrescriptionQuery);
$response['final_prescription'] = [];

if ($finalPrescriptionResult && mysqli_num_rows($finalPrescriptionResult) > 0) {
    $row = mysqli_fetch_assoc($finalPrescriptionResult);

    $medicines = [];
    if (!empty($row['medicine_details'])) {
        $medArray = json_decode($row['medicine_details'], true);
        if (is_array($medArray)) {
            foreach ($medArray as $med) {
    if (!empty($med['medicine_name'])) {
        $medicines[] = [
            'medicine_name' => $med['medicine_name'],
            'unit_text'     => $med['unit_text'] ?? '',
            'timeText'      => $med['timeText'] ?? '',
            'whenText'      => $med['whenText'] ?? '',
            'duration_value'  => $med['duration_value'] ?? '',
            'duration'        => $med['duration'] ?? ''
        ];
    }
}

        }
    }

    $tests = [];
    if (!empty($row['test_details'])) {
        $testArray = json_decode($row['test_details'], true);
        if (is_array($testArray)) {
            foreach ($testArray as $test) {
                if (!empty($test['test_name'])) {
                    $tests[] = $test['test_name'];
                }
            }
        }
    }

   $response['final_prescription'] = [
    'prescriptiondate' => $row['prescriptiondate'],
    'reviewafter'      => $row['reviewafter'],
    'doctor_name'      => $row['doctor_name'], 
    'medicines'        => $medicines,
    'tests'            => $tests
];

}

$dischargeQuery = "
    SELECT 
        discharge_date, treatment_summary, follow_up_date, scheme_approval,
        doctor_approval, scheme_bill_status, scheme_processed_date, follow_up_instructions
    FROM inp_discharge
    WHERE patient_id = '$appoint_unicode'
      AND application_id = '$appoint_register_id'
      AND org_id = '$org_id'
      AND status1 = '1'
      ORDER BY discharge_date DESC
    LIMIT 1
";

$dischargeResult = mysqli_query($conn, $dischargeQuery);
$response['discharge'] = [];

if ($dischargeResult && mysqli_num_rows($dischargeResult) > 0) {
    $row = mysqli_fetch_assoc($dischargeResult);
    $response['discharge'] = [
        'discharge_date' => $row['discharge_date'],
        'treatment_summary' => $row['treatment_summary'],
        'follow_up_date' => $row['follow_up_date'],
        'scheme_approval' => $row['scheme_approval'],
        'doctor_approval' => $row['doctor_approval'],
        'scheme_bill_status' => $row['scheme_bill_status'],
        'scheme_processed_date' => $row['scheme_processed_date'],
        'follow_up_instructions' => $row['follow_up_instructions']
    ];
}

$bedQuery = "
SELECT 
    ra.allocation_start,
    f.floor_name,
    w.ward_name,
    rt.room_type_name,
    rn.room_no_name,
    bt.bed_type_name,
    bn.bed_no_name
FROM inp_room_allocation ra
LEFT JOIN inp_floor f ON ra.floor_number = f.floor_id
LEFT JOIN inp_wards w ON ra.ward_name = w.ward_id
LEFT JOIN inp_room_types rt ON ra.room_type = rt.room_type_id
LEFT JOIN inp_room_no rn ON ra.room_number = rn.room_no_id
LEFT JOIN inp_bed_type bt ON ra.bed_type = bt.bed_type_id
LEFT JOIN inp_bed_no bn ON ra.bed_number = bn.bed_no_id
WHERE ra.patient_id = '$appoint_unicode'
  AND ra.application_id = '$appoint_register_id'
  AND ra.org_id = '$org_id'
  AND ra.status1 = '1'
ORDER BY ra.allocation_start
";

$bedResult = mysqli_query($conn, $bedQuery);
$response['bed_details'] = [];

if ($bedResult && mysqli_num_rows($bedResult) > 0) {
    $grouped = [];

    while ($row = mysqli_fetch_assoc($bedResult)) {
        $date = explode(' ', $row['allocation_start'])[0];

        if (!isset($grouped[$date])) {
            $grouped[$date] = [];
        }

        $grouped[$date][] = [
            'floor_name'     => $row['floor_name'] ?? '',
            'ward_name'      => $row['ward_name'] ?? '',
            'room_type_name' => $row['room_type_name'] ?? '',
            'room_no_name'   => $row['room_no_name'] ?? '',
            'bed_type_name'  => $row['bed_type_name'] ?? '',
            'bed_no_name'    => $row['bed_no_name'] ?? ''
        ];
    }

    foreach ($grouped as $date => $entries) {
        $response['bed_details'][] = [
            'allocation_start' => $date,
            'entries' => $entries
        ];
    }
}





    echo json_encode($response);
} else {
    echo json_encode([
        'status' => 'error',
        'error' => 'No data found'
    ]);
}
?>
