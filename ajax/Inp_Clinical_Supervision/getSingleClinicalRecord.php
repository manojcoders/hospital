<?php

require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'] ?? '';
$SessionRoleId = $_SESSION['role_id']   ?? '';
$SessionOrgId  = $_SESSION['org_id']    ?? '';

header('Content-Type: application/json');

if (!isset($_GET['mode'], $_GET['record_id'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing parameters']);
    exit;
}

$mode     = $_GET['mode'];            
$recordId = intval($_GET['record_id']);

switch ($mode) {
    case 'medicines':
         $sql = "
        SELECT
            m.id                AS item_id,
            pl.application_id   AS application_id,
            pr.patient_id       AS patient_id,
            m.prescribed_by     AS prescribed_by,
            m.performed_by      AS performed_by,
            m.performed_on      AS performed_on,
            m.medication_status AS status,
            m.observations      AS remarks,          
            m.org_id            AS org_id,
            pl.medicine_name    AS single_item,
            pr.full_name        AS patient_name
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
        $output = [
            'mode'             => 'medicines',
            'record_id'        => $row['item_id'],
            'application_id'   => $row['application_id'],
            'patient_id'       => $row['patient_id'],
            'prescribed_by_id' => $row['prescribed_by'],
            'performed_by_id'  => $row['performed_by'],
            'performed_on'     => $row['performed_on'],     
            'status'           => $row['status'],
            'remarks'          => $row['remarks'],                        
            'org_id'           => $row['org_id'],
            'items'            => [$row['single_item']]
        ];
        echo json_encode($output);
        exit;

    case 'investigations':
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
            ii.test_name            AS single_item
        FROM inp_investigations i
        JOIN  tests ii ON ii.test_id= i.test_name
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
            'performed_on'     => $row['performed_on'],    
            'status'           => $row['status'],
            'remarks'          => $row['remarks'],
            'org_id'           => $row['org_id'],
            'items'            => $row['single_item']
        ];
        echo json_encode($output);
        exit;

    case 'procedures':
        $sql = "
        SELECT
            p.patient_procedure_id    AS item_id,
            p.application_id          AS application_id,
            p.patient_id              AS patient_id,
            p.prescribed_by           AS prescribed_by,
            p.performed_by            AS performed_by,
            p.performed_from          AS performed_from,
            p.performed_to            AS performed_to,
            p.treatment_status        AS status,
            p.observations            AS remarks,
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
            'status'           => $row['status'],                      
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
