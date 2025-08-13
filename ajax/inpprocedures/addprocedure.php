<?php
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId  = $_SESSION['org_id'];

$procedure_id        = escape($_POST['procedure_id'] ?? '');
$procedure_name      = escape($_POST['procedure_name'] ?? '');
$procedure_type      = escape($_POST['procedure_type'] ?? '');
$procedure_duration  = escape($_POST['procedure_duration'] ?? '');
$procedure_cost      = !empty($_POST['procedure_cost']) ? escape($_POST['procedure_cost']) : 0;
$procedure_description = !empty($_POST['description']) ? escape($_POST['description']) : '';
$org_id              = escape($_POST['organization_id'] ?? '');
$current_time       = date("Y-m-d H:i:s");

if (empty($procedure_id) || $procedure_id == "0") {
    // Check for duplicate
    $check = mysqli_query($conn, "SELECT * FROM inp_procedures WHERE procedure_name='$procedure_name' AND org_id='$org_id' AND status1='1'");
    if (mysqli_num_rows($check) > 0) {
        echo 3; // duplicate
        exit;
    }

    // Insert new procedure (without created_at)
    $insert = mysqli_query($conn, "INSERT INTO inp_procedures (
        procedure_name, procedure_type, procedure_duration, procedure_cost, procedure_description,
        org_id, created_by, status1
    ) VALUES (
        '$procedure_name', '$procedure_type', '$procedure_duration', '$procedure_cost', '$procedure_description',
        '$org_id', '$SessionUserId', '1'
    )");

    echo ($insert) ? 1 : "Insert Error: " . mysqli_error($conn);

} else {
    // Check for duplicate name on update
    $check = mysqli_query($conn, "SELECT * FROM inp_procedures WHERE procedure_name='$procedure_name' AND org_id='$org_id' AND procedure_id != '$procedure_id' AND status1='1'");
    if (mysqli_num_rows($check) > 0) {
        echo 3; // duplicate
        exit;
    }

    // Update existing procedure
    $update = mysqli_query($conn, "UPDATE inp_procedures SET 
        procedure_name = '$procedure_name',
        procedure_type = '$procedure_type',
        procedure_duration = '$procedure_duration',
        procedure_cost = '$procedure_cost',
        procedure_description = '$procedure_description',
        org_id = '$org_id',
        modified_by = '$SessionUserId'
    WHERE procedure_id = '$procedure_id'");

    echo ($update) ? 2 : "Update Error: " . mysqli_error($conn);
}
?>
