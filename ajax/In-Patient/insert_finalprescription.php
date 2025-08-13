<?php
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];

$input = file_get_contents('php://input');
$data = json_decode($input, true);

if (json_last_error() !== JSON_ERROR_NONE) {
    echo json_encode(['error' => 'Invalid JSON data']);
    exit;
}

$msg = 0;

$variables = [
    'id', 'organizations', 'patient_id',
    'application_id', 'doctor_name', 'departments', 'prescriptiondate', 'remarks', 'reviewInput', 'reviewSelect', 'reviewCalculatedDate'
];

foreach ($variables as $var) {
    $var = $data[$var] ?? '';
}

$medicine = $data['medicine'] ?? [];
$investigation = $data['investigation'] ?? [];

$doc_id =$data['doc_name'] ?? [];
$department_id =$data['department_name'] ?? [];
$remarks = escape($data['remarks'] ?? '');
$reviewInput = $data['reviewInput'] ?? '';
$reviewSelect = $data['reviewSelect'] ?? '';
$reviewCalculatedDate = $data['reviewCalculatedDate'] ?? '';
$id =$data['id'] ?? [];
$application_id = $data['application_id'] ?? '';
$patient_id = $data['patient_id'] ?? '';
$new_prescriptiondate = $data['prescriptiondate'] ?? '';

foreach ($medicine as &$item) {
    $medicine_id = trim($item['medicine_id'] ?? '');
    $medicine_name = trim($item['medicine_name'] ?? '');
    $type_id = trim($item['type_id'] ?? '');
    $type_text = trim($item['type_text'] ?? '');
    $unit_id = trim($item['unit_id'] ?? '');
    $unit_text = trim($item['unit_text'] ?? '');
    $route_id = trim($item['route_id'] ?? '');
    $routes_text = trim($item['routes'] ?? '');
    $dosage_id = trim($item['dosage_id'] ?? '');
    $when_id = trim($item['when_id'] ?? '');
    $time_id = trim($item['time_id'] ?? '');
    $duration_value = trim($item['duration_value'] ?? '');
    $duration = trim($item['duration'] ?? '');

    $duration = trim($item['timeText'] ?? '');
    $notes = escape($item['notes'] ?? '');
    $med_status = trim($item['whenText'] ?? '');

    if ($type_id === '') {
        $type_check_query = "SELECT type_id FROM madicine_type WHERE type_name = '$type_text' LIMIT 1";
        $type_check_result = mysqli_query($conn, $type_check_query);
        if ($type_check_result && mysqli_num_rows($type_check_result) > 0) {
            $type_row = mysqli_fetch_assoc($type_check_result);
            $type_id = $type_row['type_id'];
        } else {
            $insert_type_query = "INSERT INTO madicine_type (type_name, status, c_d_t) 
                                  VALUES ('$type_text', '1', NOW())";
            mysqli_query($conn, $insert_type_query);
            $type_id = mysqli_insert_id($conn);
        }
        $item['type_id'] = $type_id;
    }

    if ($unit_id === '') {
        $unit_check_query = "SELECT unit_id FROM units WHERE unit_name = '$unit_text' AND org_id = '$SessionOrgId' LIMIT 1";
        $unit_check_result = mysqli_query($conn, $unit_check_query);
        if ($unit_check_result && mysqli_num_rows($unit_check_result) > 0) {
            $unit_row = mysqli_fetch_assoc($unit_check_result);
            $unit_id = $unit_row['unit_id'];
        } else {
            $insert_unit_query = "INSERT INTO units (unit_name, status, create_by, create_date_time, org_id) 
                                  VALUES ('$unit_text', '1', '$SessionUserId', NOW(), '$SessionOrgId')";
            mysqli_query($conn, $insert_unit_query);
            $unit_id = mysqli_insert_id($conn);
        }
        $item['unit_id'] = $unit_id;
    }

    if ($route_id === '') {
        $route_check_query = "SELECT route_id FROM route WHERE routes = '$routes_text' LIMIT 1";
        $route_check_result = mysqli_query($conn, $route_check_query);
        if ($route_check_result && mysqli_num_rows($route_check_result) > 0) {
            $route_row = mysqli_fetch_assoc($route_check_result);
            $route_id = $route_row['route_id'];
        } else {
            $insert_route_query = "INSERT INTO route (routes, status, create_by, create_date_time, org_id) 
                                VALUES ('$routes_text', '1', '$SessionUserId', NOW(), '$SessionOrgId')";
            mysqli_query($conn, $insert_route_query);
            $route_id = mysqli_insert_id($conn);
        }
        $item['route_id'] = $route_id;
    }

    if ($medicine_id === '') {
        $medicine_check_query = "SELECT medicine_id FROM medicines WHERE medicine_name = '$medicine_name' AND org_id = '$SessionOrgId' LIMIT 1";
        $medicine_check_result = mysqli_query($conn, $medicine_check_query);
        if ($medicine_check_result && mysqli_num_rows($medicine_check_result) > 0) {
            $medicine_row = mysqli_fetch_assoc($medicine_check_result);
            $medicine_id = $medicine_row['medicine_id'];
        } else {
            $insert_medicine_query = "INSERT INTO medicines (org_id, medicine_type, medicine_name, scientific_name, dosage, gst, price, notes, status, created_by, modifeid_by, c_d_t) 
                                      VALUES ('$SessionOrgId', '$type_id', '$medicine_name', '$medicine_name', '$unit_text', '$routes_text', '', 0, '', '1', '$SessionUserId', '$SessionUserId', NOW())";
            mysqli_query($conn, $insert_medicine_query);
            $medicine_id = mysqli_insert_id($conn);
        }
        $item['medicine_id'] = $medicine_id;
    }
}

foreach ($investigation as &$item) {
    $test_name = escape($item['test_name'] ?? '');
    $instruction = escape($item['instruction'] ?? '');
    $doctor_price = escape($item['doctor_price'] ?? '');

    $test_id = '';
    $test_query = "SELECT test_id FROM tests WHERE test_name = '$test_name' AND org_id = '$SessionOrgId' LIMIT 1";
    $test_result = mysqli_query($conn, $test_query);
    if ($test_row = mysqli_fetch_assoc($test_result)) {
        $test_id = $test_row['test_id'];
    } else {
        $insert_test_query = "INSERT INTO tests (test_name, test_price, test_gst, status, created_by, modified_by, create_date_time, org_id) 
                              VALUES ('$test_name', '$doctor_price', '0', '1', '$SessionUserId', '$SessionUserId', NOW(), '$SessionOrgId')";
        mysqli_query($conn, $insert_test_query);
        $test_id = mysqli_insert_id($conn);
    }

    $item['test_id'] = $test_id;
}

$medicine_json = json_encode($medicine);
$investigation_json = json_encode($investigation);
$reviewafter = $reviewInput . ' ' . $reviewSelect;

if (!empty($id)) {
    $org_id = ($SessionUserId == "1") ? $organizations : $SessionOrgId;

    error_log("Prescription Date from Form: $new_prescriptiondate");

    $prescription_qry = mysqli_query($conn, "SELECT patient_id,	application_id FROM inp_final_prescription WHERE id = '$id'") or die(mysqli_error($conn));
    $prescription_data = mysqli_fetch_assoc($prescription_qry);
    $patient_id = $prescription_data['patient_id'];
    $application_id = $prescription_data['application_id'];

    $discharge_qry = mysqli_query($conn, "SELECT discharge_date FROM inp_discharge WHERE patient_id = '$patient_id' AND application_id = '$application_id' AND discharge_date IS NOT NULL") or die(mysqli_error($conn));
    $discharge_data = mysqli_fetch_assoc($discharge_qry);
    $discharge_datetime = $discharge_data['discharge_date'] ?? null;

    $discharge_date = $discharge_datetime ? date('Y-m-d', strtotime($discharge_datetime)) : null;
    $currentDate = date('Y-m-d');

    if (empty($discharge_date) || $currentDate < $discharge_date) {
        $update_query = "UPDATE inp_final_prescription SET
            doctor_name = '$doc_id',
            departments = '$department_id',
            test_details = '$investigation_json',
            medicine_details = '$medicine_json',
            remarks = '$remarks',
            reviewafter = '$reviewafter',
            reviewafterdate = '$reviewCalculatedDate',
            prescriptiondate = '$new_prescriptiondate',
            status1 = '1',
            modified_by = '$SessionUserId',
            updated_at = NOW(),
            org_id = '$org_id'
            WHERE id = '$id'";

        if (!mysqli_query($conn, $update_query)) {
            error_log("Update failed: " . mysqli_error($conn));
        } else {
            error_log("Prescription updated successfully.");
            $msg = 2; 
        }
    } else {
            error_log("Prescription date not updated — must be before discharge date.");
            $msg = 3; 
        }

} else {
    $org_id = ($SessionUserId == "1") ? $organizations : $SessionOrgId;
    $created_at = date('Y-m-d H:i:s');
    $new_prescriptiondate = isset($_POST['prescription_date']) ? $_POST['prescription_date'] : date('Y-m-d');

    $insert_query = "INSERT INTO inp_final_prescription (
        application_id, patient_id, doctor_name, departments, prescriptiondate,
        test_details, medicine_details, remarks, reviewafter, reviewafterdate,
        status1, created_at, created_by, org_id
    ) VALUES (
        '$application_id', '$patient_id', '$doc_id', '$department_id', '$new_prescriptiondate',
        '$investigation_json', '$medicine_json', '$remarks', '$reviewafter', '$reviewCalculatedDate',
        '1', '$created_at', '$SessionUserId', '$org_id'
    )";

    if (!mysqli_query($conn, $insert_query)) {
        error_log("Insert failed: " . mysqli_error($conn));
    } else {
        error_log("Prescription inserted successfully.");
        $msg = 1; 
    }
}

echo $msg;
return;
