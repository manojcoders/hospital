<?php
require_once ("../../config/functions.php");
session_start();

header('Content-Type: application/json');


$packageData = $_POST;
if(isset($_SESSION['org_id']) && !empty($_SESSION['org_id']) && 
   (!isset($packageData['organizations']) || empty($packageData['organizations']))) {
   
    $orgId = $_SESSION['org_id'];
} elseif(isset($packageData['organizations']) && !empty($packageData['organizations'])) {
  
    $orgId = $packageData['organizations'];
} else {
    
    $orgId = isset($_SESSION['org_id']) ? $_SESSION['org_id'] : null;
    if(!$orgId) {
        echo json_encode([
            'success' => false,
            'message' => 'Organization ID is required'
        ]);
        exit;
    }
}

$department = isset($packageData['department']) ? $packageData['department'] : '1';


$packageId = isset($packageData['package_id']) && !empty($packageData['package_id']) ? $packageData['package_id'] : null;

if ($packageId) {
    
    $qry = mysqli_query($conn, "UPDATE inp_package SET
        org_id = '" . mysqli_real_escape_string($conn, $orgId) . "',
        package_name = '" . mysqli_real_escape_string($conn, $packageData['packagename']) . "',
        department = '" . mysqli_real_escape_string($conn, $department) . "',
        package_type = '" . mysqli_real_escape_string($conn, $packageData['packagetype']) . "',

        description = '" . mysqli_real_escape_string($conn, $packageData['notes']) . "',
        medicines = '" . mysqli_real_escape_string($conn, $packageData['medicines_json']) . "',
        total_medicine_cost = '" . mysqli_real_escape_string($conn, $packageData['medicinetotal'] ?? '0') . "',
        tests = '" . mysqli_real_escape_string($conn, $packageData['tests_json']) . "',
        total_tests_cost = '" . mysqli_real_escape_string($conn, $packageData['testtotal'] ?? '0') . "',
        treatment = '" . mysqli_real_escape_string($conn, $packageData['treatmentname']) . "',
        ward_type = '" . mysqli_real_escape_string($conn, $packageData['wardtype']) . "', 
        facilities = '" . mysqli_real_escape_string($conn, $packageData['facilities_json']) . "',
        total_facility_cost='" . mysqli_real_escape_string($conn, $packageData['facilitytotal']) . "',
        stay_length = '" . mysqli_real_escape_string($conn, $packageData['staylength']) . "',
        price = '" . mysqli_real_escape_string($conn, $packageData['price']) . "',
        gst = '" . mysqli_real_escape_string($conn, $packageData['gst']) . "',
        final_price = '" . mysqli_real_escape_string($conn, $packageData['finalPrice']) . "',
        updated_at = NOW()
        
    WHERE package_id = '" . mysqli_real_escape_string($conn, $packageId) . "'");

    if (!$qry) {
        echo json_encode([
            'success' => false,
            'message' => 'Database error: ' . mysqli_error($conn)
        ]);
        exit;
    }

    echo json_encode([
        'success' => true,
        'message' => 'Package updated successfully'
    ]);
} else {
   
    $qry = mysqli_query($conn, "INSERT INTO inp_package (
        org_id,
        package_name,
        department,
        package_type,
        description,
        medicines,
        total_medicine_cost,
        tests,
        total_tests_cost,
        treatment,
        ward_type,
        facilities,
        total_facility_cost,
        stay_length,
        price,
        gst,
        final_price,
        created_at
    
    ) VALUES (
        '" . mysqli_real_escape_string($conn, $orgId) . "',
        '" . mysqli_real_escape_string($conn, $packageData['packagename']) . "',
        '" . mysqli_real_escape_string($conn, $department) . "',
        '" . mysqli_real_escape_string($conn, $packageData['packagetype']) . "',
        
        '" . mysqli_real_escape_string($conn, $packageData['notes']) . "',
        '" . mysqli_real_escape_string($conn, $packageData['medicines_json']) . "',
        '" . mysqli_real_escape_string($conn, $packageData['medicinetotal'] ?? '0') . "',
        '" . mysqli_real_escape_string($conn, $packageData['tests_json']) . "',
        '" . mysqli_real_escape_string($conn, $packageData['testtotal'] ?? '0') . "',
        '" . mysqli_real_escape_string($conn, $packageData['treatmentname']) . "',
        '" . mysqli_real_escape_string($conn, $packageData['wardtype']) . "',
        '" . mysqli_real_escape_string($conn, $packageData['facilities_json']) . "',
         '" . mysqli_real_escape_string($conn, $packageData['facilitytotal']) . "',
         '" . mysqli_real_escape_string($conn, $packageData['staylength']) . "',
        '" . mysqli_real_escape_string($conn, $packageData['price']) . "',
        '" . mysqli_real_escape_string($conn, $packageData['gst']) . "',
        '" . mysqli_real_escape_string($conn, $packageData['finalPrice']) . "',
        NOW()
    )");

    if (!$qry) {
        echo json_encode([
            'success' => false,
            'message' => 'Database error: ' . mysqli_error($conn)
        ]);
        exit;
    }

    echo json_encode([
        'success' => true,
        'message' => 'Package saved successfully'
    ]);
}
?>