<?php
require_once("../../config/functions.php");

$orgId = isset($_POST['organizations']) && !empty($_POST['organizations']) ? $_POST['organizations'] : $SessionOrgId;
$created_by = $SessionUserId;
$modified_by = $SessionUserId;
$is_upgraded = 0;

$room_allocation_id = $_POST['room_allocation_id'] ?? '';
$patient_id         = $_POST['patient_id'] ?? '';
$application_id     = $_POST['application_id'] ?? '';
$floor_number       = $_POST['floor_num'] ?? '';
$room_type          = $_POST['room_type'] ?? '';
$room_number        = $_POST['room_name'] ?? '';
$bed_number         = $_POST['bed_number'] ?? '';
$bed_type           = $_POST['bed_type'] ?? '';
$bed_id             = $_POST['bed_id'] ?? ''; 
$allocation_start   = $_POST['start_date'] ?? '';
$allocation_end     = $_POST['end_date'] ?? '';
$ward_name          = $_POST['ward_name'] ?? '';
$note               = escape($_POST['note'] ?? '');
$prevcharge         = $_POST['previous_charge'];

$extra_charge  = isset($_POST['extra_charge']) && trim($_POST['extra_charge']) !== '' ? trim($_POST['extra_charge']) : 0;
$final_charge  = isset($_POST['amount']) && trim($_POST['amount']) !== '' ? trim($_POST['amount']) : 0;
$amount        = $final_charge; 
$estimated_end_date = null;

$wardTypeQuery = mysqli_query($conn, "SELECT ward_type FROM inp_wards WHERE ward_id = '$ward_name' AND org_id = '$orgId' AND status = '1' LIMIT 1");
$wardTypeRow = mysqli_fetch_assoc($wardTypeQuery);
$currentWardType = $wardTypeRow['ward_type'] ?? '';
// Check for duplicate allocation
$is_upgraded = (!empty($prevcharge)) ? 1 : 0;


if (empty($room_allocation_id)) {
    $bed_check_query = "SELECT 	allocation_end, allocation_start 
        FROM inp_room_allocation 
        WHERE bed_id = '$bed_id' 
        AND org_id = '$orgId' 
        AND status1 = '1' 
        ORDER BY room_allocation_id DESC 
        LIMIT 1";

    $bed_check_result = mysqli_query($conn, $bed_check_query);

    if (mysqli_num_rows($bed_check_result) > 0) {
        $row = mysqli_fetch_assoc($bed_check_result);
        $last_end_date = $row['allocation_end'];
        $last_start_date = $row['allocation_start'];

        if (empty($last_end_date) || $last_end_date === '0000-00-00' || $last_end_date === '0000-00-00 00:00:00') {
            echo 'error: Bed is already allocated to someone.';
            mysqli_close($conn);
            exit;
        }

        // Compare dates only (exclude time)
        $allocation_start_date = date('Y-m-d', strtotime($allocation_start));
        $last_end_date_only = date('Y-m-d', strtotime($last_end_date));

        if ($allocation_start_date <= $last_end_date_only) {
            echo "error: Bed is allocated to someone until $last_end_date_only.";
            mysqli_close($conn);
            exit;
        }
    }

    // $bed_check_result = mysqli_query($conn, $bed_check_query);
    // if (mysqli_num_rows($bed_check_result) > 0) {
    //     echo 'error: Bed is already allocated. Please select another bed.';
    //     mysqli_close($conn);
    //     exit;
    // }
}

if (!empty($room_allocation_id)) {
    
    $existing_allocation_query = "SELECT * FROM inp_room_allocation 
        WHERE room_allocation_id != '$room_allocation_id' 
        AND bed_id = '$bed_id' 
        AND allocation_status = '1'
        AND org_id = '$orgId'";
    $existing_allocation_result = mysqli_query($conn, $existing_allocation_query);
    if (mysqli_num_rows($existing_allocation_result) > 0) {
        echo 'error: This bed is already allocated to another patient.';
        mysqli_close($conn);
        exit;
    }

    // UPDATE
    $sql = "UPDATE inp_room_allocation SET
            patient_id = '$patient_id',
            application_id = '$application_id',
            floor_number = '$floor_number',
            room_number = '$room_number',
            room_type = '$room_type',
            bed_number = '$bed_number',
            bed_type = '$bed_type',
            bed_id = '$bed_id',
            amount = '$amount',
            extra_charge = '$extra_charge',
            allocation_start = '$allocation_start',
            estimated_end_date = " . ($estimated_end_date ? "'$estimated_end_date'" : "NULL") . ",
            allocation_end = '$allocation_end',
            allocation_status = '1',
            ward_type = '$currentWardType',
            ward_name = '$ward_name',
            note = '$note',
            status1 = '1',
            org_id = '$orgId',
            modified_by = '$modified_by',
            updated_at = NOW()
            WHERE room_allocation_id = '$room_allocation_id'";

    if (mysqli_query($conn, $sql)) {
        $bedsQuery = "UPDATE inp_beds 
                    SET occupancy_status = '1' 
                    WHERE bed_id = '$bed_id' 
                        AND org_id = '$orgId' 
                        AND status = '1'";
        
        if (mysqli_query($conn, $bedsQuery)) {
            echo 2;
        } else {
            echo 'error: Bed update failed - ' . mysqli_error($conn);
        }
    } else {
        echo 'error: Update failed - ' . mysqli_error($conn);
    }
} else {
    // INSERT
    if (strtolower($currentWardType) !== 'emergency') {
        $latest_allocation_query = "SELECT room_allocation_id, allocation_end 
                                    FROM inp_room_allocation 
                                    WHERE patient_id = '$patient_id' 
                                    AND application_id = '$application_id'
                                    AND allocation_status = '1' 
                                    AND org_id = '$orgId'
                                    AND LOWER(ward_type) != 'emergency'
                                    AND status1='1'
                                    ORDER BY room_allocation_id DESC 
                                    LIMIT 1";

        $latest_result = mysqli_query($conn, $latest_allocation_query);
        if ($latest_result && mysqli_num_rows($latest_result) > 0) {
            $latest_row = mysqli_fetch_assoc($latest_result);
            $enddate = trim($latest_row['allocation_end'] ?? '');
            $latest_allocation_id = $latest_row['room_allocation_id'];

           // Check if estimated_end_date is empty or invalid
            if (empty($enddate) || $enddate === '0000-00-00' || $enddate === '0000-00-00 00:00:00') {
                echo 10;
                mysqli_close($conn);
                exit;
            } 
            // Check if estimated_end_date is earlier than or equal to allocation_start
            else if (strtotime(date('Y-m-d', strtotime($enddate))) >= strtotime(date('Y-m-d', strtotime($allocation_start)))) {
                echo 11;
                mysqli_close($conn);
                exit;
            }


            // Proceed to deactivate
            $deactivate_query = "UPDATE inp_room_allocation 
                                SET allocation_status = '2' 
                                WHERE room_allocation_id = '$latest_allocation_id'";
            mysqli_query($conn, $deactivate_query);
        }
    }

    $check_duplicate_query = "SELECT * FROM inp_room_allocation 
    WHERE allocation_start = '$allocation_start'
      AND allocation_end = '$allocation_end'
      AND patient_id = '$patient_id'
      AND application_id = '$application_id'
      AND room_number = '$room_number'
      AND bed_id = '$bed_id'
      AND org_id = '$orgId'
      AND allocation_status = '1'
      AND modified_by = '$modified_by'";

    $check_result = mysqli_query($conn, $check_duplicate_query);
    if (mysqli_num_rows($check_result) > 0) {
        echo 'duplicate'; 
        mysqli_close($conn);
        exit;
    }
    $sql = "INSERT INTO inp_room_allocation 
        (patient_id, application_id, floor_number, room_type, room_number, bed_number, bed_type, bed_id, is_upgraded, amount, extra_charge, allocation_start, estimated_end_date, allocation_end, allocation_status, ward_name,ward_type, note, status1, org_id, created_by, created_at)
        VALUES
        ('$patient_id', '$application_id', '$floor_number','$room_type', '$room_number', '$bed_number', '$bed_type', '$bed_id', '$is_upgraded', '$amount', '$extra_charge', '$allocation_start', " . 
        ($estimated_end_date ? "'$estimated_end_date'" : "NULL") . ", 
        '$allocation_end', '1', '$ward_name','$currentWardType', '$note', '1', '$orgId', '$created_by', NOW())";

    if (mysqli_query($conn, $sql)) {
        $bedsQuery = "UPDATE inp_beds 
                    SET occupancy_status = '1' 
                    WHERE bed_id = '$bed_id' 
                        AND org_id = '$orgId' 
                        AND status = '1'";
        
        if (mysqli_query($conn, $bedsQuery)) {
            echo 1;
        } else {
            echo 'error: Bed update failed - ' . mysqli_error($conn);
        }
    } else {
        echo 'error: Insert failed - ' . mysqli_error($conn);
    }
}
?>
