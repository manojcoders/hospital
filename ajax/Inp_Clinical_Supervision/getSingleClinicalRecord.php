<?php
// ajax/Inp_Clinical_Supervision/getSingleClinicalRecord.php

require_once("../../config/functions.php");
// (functions.php must call session_start() and set up $conn)

$SessionUserId = $_SESSION['security_id'] ?? '';
$SessionRoleId = $_SESSION['role_id']   ?? '';
$SessionOrgId  = $_SESSION['org_id']    ?? '';

header('Content-Type: application/json');

if (!isset($_GET['mode'], $_GET['record_id'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing parameters']);
    exit;
}

// We expect the frontend to pass lowercase values: "medicines", "investigations", or "procedures"
$mode     = $_GET['mode'];            
$recordId = intval($_GET['record_id']);

switch ($mode) {
    case 'medicines':
        // ──────────────────────────────────────────────────────────────────────────────
        // Fetch from inp_medication
        //
        // inp_medication columns:
        //   id, prescription_list_id, prescribed_by, performed_by, performed_on,
        //   medication_status, org_id, created_by, modified_by, created_at, updated_at, status1
        //
        // Join to inp_prescription_list → inp_patient_registration to get patient_id + full_name
        // ──────────────────────────────────────────────────────────────────────────────
        $sql = "
        SELECT
            m.id                   AS item_id,
            pl.application_id      AS application_id,
            pr.patient_id          AS patient_id,
            m.prescribed_by        AS prescribed_by,
            m.performed_by         AS performed_by,
            m.performed_on         AS performed_on,
            m.medication_status    AS status,
            m.org_id               AS org_id,
            pl.medicine_name       AS single_item,
            pr.full_name           AS patient_name
        FROM inp_medication m
        JOIN inp_prescription_list pl
          ON pl.prescription_id = m.prescription_list_id
        JOIN inp_patient_registration pr
          ON pr.appointment_id = pl.application_id
        WHERE
            m.id      = '{$recordId}'
          AND m.status1 = '1'
        ";
        $res = mysqli_query($conn, $sql) or die(mysqli_error($conn));
        $row = mysqli_fetch_assoc($res);
        if (!$row) {
            echo json_encode(['error' => 'Not found']);
            exit;
        }
        // Medication only has one medicine_name per row → return single‐element array
        $output = [
            'mode'             => 'medicines',
            'record_id'        => $row['item_id'],
            'application_id'   => $row['application_id'],
            'patient_id'       => $row['patient_id'],
            'prescribed_by_id' => $row['prescribed_by'],
            'performed_by_id'  => $row['performed_by'],
            'performed_on'     => $row['performed_on'],      // "YYYY-MM-DD HH:MM:SS"
            'status'           => $row['status'],
            'remarks'          => '',                        // inp_medication has no remarks column
            'org_id'           => $row['org_id'],
            'items'            => [$row['single_item']]
        ];
        echo json_encode($output);
        exit;

    case 'investigations':
        // ──────────────────────────────────────────────────────────────────────────────
        // Fetch from inp_investigations
        //
        // inp_investigations columns:
        //   investigation_id, patient_id, application_id, department_name, test_name,
        //   charge, prescribed_by, performed_by, investigation_status, remarks,
        //   status1, org_id, created_by, modified_by, created_at, updated_at
        //
        // Use created_at as “performed_on”
        // ──────────────────────────────────────────────────────────────────────────────
        $sql = "
        SELECT
            i.investigation_id      AS item_id,
            i.application_id        AS application_id,
            i.patient_id            AS patient_id,
            i.prescribed_by         AS prescribed_by,
            i.performed_by          AS performed_by,
            i.created_at            AS performed_on,
            i.investigation_status  AS status,
            i.remarks               AS remarks,
            i.org_id                AS org_id,
            i.test_name             AS single_item
        FROM inp_investigations i
        WHERE
            i.investigation_id = '{$recordId}'
          AND i.status1         = '1'
        ";
        $res = mysqli_query($conn, $sql) or die(mysqli_error($conn));
        $row = mysqli_fetch_assoc($res);
        if (!$row) {
            echo json_encode(['error' => 'Not found']);
            exit;
        }
        $output = [
            'mode'             => 'investigations',
            'record_id'        => $row['item_id'],
            'application_id'   => $row['application_id'],
            'patient_id'       => $row['patient_id'],
            'prescribed_by_id' => $row['prescribed_by'],
            'performed_by_id'  => $row['performed_by'],
            'performed_on'     => $row['performed_on'],    // "YYYY-MM-DD HH:MM:SS"
            'status'           => $row['status'],
            'remarks'          => $row['remarks'],
            'org_id'           => $row['org_id'],
            'items'            => [$row['single_item']]
        ];
        echo json_encode($output);
        exit;

    case 'procedures':
        // ──────────────────────────────────────────────────────────────────────────────
        // Fetch from inp_patient_procedures
        //
        // inp_patient_procedures columns:
        //   patient_procedure_id, patient_id, application_id, procedure_id,
        //   prescibed_by, performed_by, performed_from, performed_to, remarks,
        //   org_id, created_by, modified_by, created_at, updated_at, status1
        //
        // ──────────────────────────────────────────────────────────────────────────────
        $sql = "
        SELECT
            p.patient_procedure_id    AS item_id,
            p.application_id          AS application_id,
            p.patient_id              AS patient_id,
            p.prescibed_by            AS prescribed_by,
            p.performed_by            AS performed_by,
            p.performed_from          AS performed_from,
            p.performed_to            AS performed_to,
            p.remarks                 AS remarks,
            p.org_id                  AS org_id,
            p.procedure_id            AS single_item
        FROM inp_patient_procedures p
        WHERE
            p.patient_procedure_id = '{$recordId}'
          AND p.status1           = '1'
        ";
        $res = mysqli_query($conn, $sql) or die(mysqli_error($conn));
        $row = mysqli_fetch_assoc($res);
        if (!$row) {
            echo json_encode(['error' => 'Not found']);
            exit;
        }
        $output = [
            'mode'             => 'procedures',
            'record_id'        => $row['item_id'],
            'application_id'   => $row['application_id'],
            'patient_id'       => $row['patient_id'],
            'prescribed_by_id' => $row['prescribed_by'],
            'performed_by_id'  => $row['performed_by'],
            'performed_from'   => $row['performed_from'], 
            'performed_to'     => $row['performed_to'],    
            'status'           => '',                      
            'remarks'          => $row['remarks'],
            'org_id'           => $row['org_id'],
            'items'            => [$row['single_item']]
        ];
        echo json_encode($output);
        exit;

    default:
        echo json_encode(['error' => 'Invalid mode']);
        exit;
}
