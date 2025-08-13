<?php
require_once("../../config/functions.php");

$orgId = $_POST['org_id'] ?? '';
$procedure_id = $_POST['procedure_id'] ?? '';

if (!empty($procedure_id)) {
    // First: Get the procedure_type ID and procedure_duration
    $stmt = mysqli_query($conn, "SELECT procedure_type, procedure_duration 
                                  FROM inp_procedures 
                                  WHERE org_id='$orgId' AND procedure_id='$procedure_id' AND status1='1'") 
            or die(mysqli_error($conn));

    if ($row = mysqli_fetch_assoc($stmt)) {
        $procedure_type_id = $row['procedure_type'];
        $procedure_duration = $row['procedure_duration'];

        // Second: Get the procedure_type_name from inp_procedure_type
        $type_query = mysqli_query($conn, "SELECT procedure_type_name 
                                           FROM inp_procedure_type 
                                           WHERE procedure_type_id='$procedure_type_id' 
                                           AND org_id='$orgId' AND status='1'") 
                      or die(mysqli_error($conn));

        $type_row = mysqli_fetch_assoc($type_query);
        $procedure_type_name = $type_row ? $type_row['procedure_type_name'] : '';

        // Return response
        echo json_encode([
            'procedure_type' => $procedure_type_name,
            'procedure_duration' => $procedure_duration
        ]);
    } else {
        echo json_encode([
            'procedure_type' => '',
            'procedure_duration' => ''
        ]);
    }
    exit;
}

// Case 2: Get procedure names and doctor names
if (!empty($orgId)) {
    $procedureList = [];
    $doctorList = [];

    $procedureQuery = mysqli_query($conn, "SELECT procedure_id, procedure_name FROM inp_procedures WHERE org_id='$orgId' AND status1='1'") or die(mysqli_error($conn));
    while ($row = mysqli_fetch_assoc($procedureQuery)) {
        $procedureList[] = $row;
    }

    $doctorQuery = mysqli_query($conn, "SELECT doc_id, doctor_name FROM doctors WHERE doctor_type ='In' AND org_id='$orgId' AND status='1'") or die(mysqli_error($conn));
    while ($row = mysqli_fetch_assoc($doctorQuery)) {
        $doctorList[] = $row;
    }

    echo json_encode([
        'procedures' => $procedureList,
        'doctors' => $doctorList
    ]);
    exit;
} else {
    echo json_encode(['procedures' => [], 'doctors' => []]);
}
?>
