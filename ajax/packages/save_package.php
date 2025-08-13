<?php
error_reporting(0); // Disable error reporting for production
header('Content-Type: application/json');
require_once("../../config/functions.php");
session_start();

global $conn;

// Get the raw POST data
$input = file_get_contents('php://input');
$packageData = json_decode($input, true) ?? $_POST;

// Helper to sanitize strings
function esc($conn, $val) {
    return mysqli_real_escape_string($conn, trim($val));
}

try {
    // Validate organization ID
    if (isset($_SESSION['org_id']) && !empty($_SESSION['org_id']) && 
        (!isset($packageData['organizations']) || empty($packageData['organizations']))) {
        $orgId = (int)$_SESSION['org_id'];
    } elseif (!empty($packageData['organizations'])) {
        $orgId = (int)$packageData['organizations'];
    } else {
        throw new Exception('Organization ID is required');
    }

    // Assign and sanitize all variables
    $packageId = isset($packageData['package_id']) ? (int)$packageData['package_id'] : null;
    $packagename = esc($conn, $packageData['packagename'] ?? '');
    $department = (int)($packageData['department'] ?? 1);
    $packagetype = (int)($packageData['packagetype'] ?? 0);
    $description = esc($conn, $packageData['description'] ?? '');
    $treatment = esc($conn, $packageData['treatment'] ?? '');
    $ward_type = (int)($packageData['ward_type'] ?? 0);
    $bed_type = (int)($packageData['bedtype'] ?? 0);
    $stay_length = (int)($packageData['stay_length'] ?? 0);
    $total_cost = (float)($packageData['total_cost'] ?? 0);
    $price = (float)($packageData['price'] ?? 0);
    $gst = (float)($packageData['gst'] ?? 0);
    $final_price = (float)($packageData['finalprice'] ?? 0);
    
    $created_by = isset($packageData['created_by']) && is_numeric($packageData['created_by'])
        ? (int)$packageData['created_by']
        : (isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : 0);

    $medicines = isset($packageData['medicines_json']) ? json_encode(json_decode($packageData['medicines_json'], true)) : '[]';
    $procedures = isset($packageData['procedures_json']) ? json_encode(json_decode($packageData['procedures_json'], true)) : '[]';
    $tests = isset($packageData['tests_json']) ? json_encode(json_decode($packageData['tests_json'], true)) : '[]';
    $facilities = isset($packageData['facilities_json']) ? json_encode(json_decode($packageData['facilities_json'], true)) : '[]';
    $doctors = isset($packageData['doctors_json']) ? json_encode(json_decode($packageData['doctors_json'], true)) : '[]';
    $doctor_total_charge = (float)($packageData['doctor_total_charge'] ?? 0);


    $totalMedicineCost = (float)($packageData['total_medicine_cost'] ?? 0);
    $procedure_cost = (float)($packageData['total_procedure_cost'] ?? 0);
    $test_cost = (float)($packageData['total_tests_cost'] ?? 0);
    $facility_cost = (float)($packageData['total_facility_cost'] ?? 0);

    if ($packageId) {
        // Update query
        $qry = mysqli_query($conn, "UPDATE inp_package SET
            org_id = '$orgId',
            package_name = '$packagename',
            department = '$department',
            package_type = '$packagetype',
            description = '$description',
            doctors = '$doctors',
            doctor_total_charge = '$doctor_total_charge',
            
            medicines = '$medicines',
            total_medicine_cost = '$totalMedicineCost',
            procedures = '$procedures',
            total_procedure_cost = '$procedure_cost',
            tests = '$tests',
            total_tests_cost = '$test_cost',
            facilities = '$facilities',
            total_facility_cost = '$facility_cost',
            treatment = '$treatment',
            ward_type = '$ward_type',
            bed_type = '$bed_type',
            stay_length = '$stay_length',
            total_cost = '$total_cost',
            price = '$price',
            gst = '$gst',
            final_price = '$final_price',
            updated_at = NOW(),
            updated_by = '$created_by'
        WHERE package_id = '$packageId'");
        
        if (!$qry) {
            throw new Exception('Update failed: ' . mysqli_error($conn));
        }

        $response = ['success' => true, 'message' => 'Package updated successfully'];
    } else {
        // Insert query
        $qry = mysqli_query($conn, "INSERT INTO inp_package (
            org_id, package_name, department, package_type, description,
            doctors, doctor_total_charge,
            
            medicines, total_medicine_cost,
            procedures, total_procedure_cost,
            tests, total_tests_cost,
            facilities, total_facility_cost,
            treatment, ward_type, bed_type,
            stay_length, total_cost, price, gst, final_price,
            created_at, created_by
        ) VALUES (
            '$orgId', '$packagename', '$department', '$packagetype', '$description',
            '$doctors', '$doctor_total_charge',
            
            '$medicines', '$totalMedicineCost',
            '$procedures', '$procedure_cost',
            '$tests', '$test_cost',
            '$facilities', '$facility_cost',
            '$treatment', '$ward_type', '$bed_type',
            '$stay_length', '$total_cost', '$price', '$gst', '$final_price',
            NOW(), '$created_by'
        )");

        if (!$qry) {
            throw new Exception('Insert failed: ' . mysqli_error($conn));
        }

        $response = ['success' => true, 'message' => 'Package added successfully'];
    }

    // Ensure no output before this
    echo json_encode($response);
    exit;

} catch (Exception $e) {
    // Ensure no output before this
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    exit;
}