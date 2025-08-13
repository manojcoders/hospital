<?php
require_once("../../config/functions.php");
session_start();

// Get session values
$SessionUserId = $_SESSION['security_id'];
$SessionOrgId  = $_SESSION['org_id'];

// Receive POST data
$scheme_id             = escape($_POST['scheme_id'] ?? '');
$scheme_name           = escape($_POST['scheme_name'] ?? '');
$scheme_type           = escape($_POST['scheme_type'] ?? '');
$description           = escape($_POST['description'] ?? '');
$approved_amount       = escape($_POST['approved_amount'] ?? '');
$issue_date            = escape($_POST['issue_date'] ?? '');
$department_id         = escape($_POST['dept_id'] ?? '');
$is_department_eligible = escape($_POST['is_department_eligible'] ?? 'No');
$room_type             = escape($_POST['room_type'] ?? '');

// Use session org_id
$organization = $SessionOrgId;
$created_by = $SessionUserId;
$updated_by = $SessionUserId;

if ($_SESSION['security_id'] == "1") {
    $organization = $_POST['org_id']; // Superadmin selects
}

if ($scheme_id == "") {
    // Insert
    $insert = mysqli_query($conn, "INSERT INTO inp_scheme_management (
        org_id, scheme_name, scheme_type, department_id, description,
        is_department_eligible, room_type, approved_amount, issue_date,
        created_by, created_at, status1
    ) VALUES (
        '$organization', '$scheme_name', '$scheme_type', '$department_id', '$description',
        '$is_department_eligible', '$room_type', '$approved_amount', '$issue_date',
        '$created_by', NOW(), '1'
    )");

    echo ($insert) ? "success" : "Insert Error: " . mysqli_error($conn);
} else {
    // Update
    $update = mysqli_query($conn, "UPDATE inp_scheme_management SET
        org_id = '$organization',
        scheme_name = '$scheme_name',
        scheme_type = '$scheme_type',
        department_id = '$department_id',
        description = '$description',
        is_department_eligible = '$is_department_eligible',
        room_type = '$room_type',
        approved_amount = '$approved_amount',
        issue_date = '$issue_date',
        updated_by = '$updated_by',
        updated_at = NOW()
        WHERE scheme_management_id = '$scheme_id'
    ");

    echo ($update) ? "success" : "Update Error: " . mysqli_error($conn);
}
?>
