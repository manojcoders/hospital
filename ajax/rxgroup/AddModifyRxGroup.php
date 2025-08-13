<?php
require_once("../../config/functions.php");

$msg = 0;

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId  = $_SESSION['org_id'];
$datetime      = date("Y-m-d H:i:s");

// Fetch POST data
$rx_group_id   = $_POST['rx_group_id'];
$rx_group_name = $_POST['rx_group_name'];
$medicine      = $_POST['medicine'];
$type          = $_POST['type'];
$dosage        = $_POST['dosage'];
$unit          = $_POST['unit'];
$time          = $_POST['time'];
$when          = $_POST['when'];
$duration      = $_POST['duration'];
$notes         = $_POST['notes'];
$organizations = $_POST['organizations'];

// Use org_id filter only for non-superadmin
$addorgid = ($SessionUserId != "1") ? "AND org_id='$SessionOrgId'" : "";

if (
    $rx_group_name != "" &&
    count($medicine) > 0 &&
    count($type) > 0 &&
    count($dosage) > 0 &&
    count($unit) > 0 &&
    count($duration) > 0 &&
    count($notes) > 0
) {
    // Update flow
    if ($rx_group_id != "") {
        $checkExist = mysqli_query($conn, "SELECT rx_group_name FROM rx_groups_names WHERE status='1' AND rx_group_name='$rx_group_name' AND rx_group_id!='$rx_group_id' $addorgid") or die(mysqli_error($conn));
        $result = mysqli_num_rows($checkExist);

        if ($result == 0) {
            // Update rx_groups_names table
            if ($SessionUserId == "1") {
                mysqli_query($conn, "UPDATE rx_groups_names SET rx_group_name='$rx_group_name', modify_by='$SessionUserId', org_id='$organizations' WHERE rx_group_id='$rx_group_id'") or die(mysqli_error($conn));
            } else {
                mysqli_query($conn, "UPDATE rx_groups_names SET rx_group_name='$rx_group_name', modify_by='$SessionUserId' WHERE rx_group_id='$rx_group_id'") or die(mysqli_error($conn));
            }

            // Delete old medicines
            mysqli_query($conn, "DELETE FROM rx_groups WHERE rx_group_id='$rx_group_id'") or die(mysqli_error($conn));

            // Insert updated medicines
            for ($i = 0; $i < count($duration); $i++) {
                $org_id = ($SessionUserId == "1") ? $organizations : $SessionOrgId;

                mysqli_query($conn, "
                    INSERT INTO rx_groups (
                        rx_group_id, rx_group_name, medicine_name, medicine_type, dosage, unit, timing, in_time_period, duration, notes, 
                        status, created_by, modify_by, org_id, create_date_time
                    ) VALUES (
                        '$rx_group_id', '$rx_group_name', '{$medicine[$i]}', '{$type[$i]}', '{$dosage[$i]}', '{$unit[$i]}',
                        '{$time[$i]}','{$when[$i]}', '{$duration[$i]}', '{$notes[$i]}', '1', '$SessionUserId', '$SessionUserId', '$org_id', '$datetime'
                    )
                ") or die(mysqli_error($conn));
            }

            $msg = 2;
        } else {
            $msg = 3; // Duplicate group name
        }

    } else {
        // Insert flow
        $checkExist = mysqli_query($conn, "SELECT rx_group_name FROM rx_groups_names WHERE status='1' AND rx_group_name='$rx_group_name' $addorgid") or die(mysqli_error($conn));
        $result = mysqli_num_rows($checkExist);

        if ($result > 0) {
            $msg = 3; // Duplicate group name
        } else {
            $org_id = ($SessionUserId == "1") ? $organizations : $SessionOrgId;

            // Insert new group name
            mysqli_query($conn, "
                INSERT INTO rx_groups_names (rx_group_name, status, create_by, modify_by, create_date_time, org_id)
                VALUES ('$rx_group_name', '1', '$SessionUserId', '$SessionUserId', '$datetime', '$org_id')
            ") or die(mysqli_error($conn));

            $rx_group_id = mysqli_insert_id($conn);

            // Insert medicines
            for ($i = 0; $i < count($duration); $i++) {
                mysqli_query($conn, "
                    INSERT INTO rx_groups (
                        rx_group_id, rx_group_name, medicine_name, medicine_type, dosage, unit, timing,in_time_period, duration, notes, 
                        status, created_by, modify_by, org_id, create_date_time
                    ) VALUES (
                        '$rx_group_id', '$rx_group_name', '{$medicine[$i]}', '{$type[$i]}', '{$dosage[$i]}', '{$unit[$i]}',
                        '{$time[$i]}','{$when[$i]}', '{$duration[$i]}', '{$notes[$i]}', '1', '$SessionUserId', '$SessionUserId', '$org_id', '$datetime'
                    )
                ") or die(mysqli_error($conn));
            }

            $msg = 1;
        }
    }
}

echo $msg;
?>
