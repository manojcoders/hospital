<?php
require_once("../../config/functions.php");


$scheme_id = isset($_POST['scheme_id']) ? $_POST['scheme_id'] : '';
$scheme_name = isset($_POST['scheme_name']) ? $_POST['scheme_name'] : '';
$scheme_type = isset($_POST['scheme_type']) ? $_POST['scheme_type'] : '';

$description = isset($_POST['description']) ? $_POST['description'] : '';
$approved_amount = isset($_POST['approved_amount']) ? $_POST['approved_amount'] : '';
$issue_date = isset($_POST['issue_date']) ? $_POST['issue_date'] : '';

$organization = isset($_POST['org_id']) ? $_POST['org_id'] : '';
$department = isset($_POST['dept_id']) ? $_POST['dept_id'] : '';
$is_department_eligible = isset($_POST['is_department_eligible']) ? $_POST['is_department_eligible'] : 'No';
$room_type = isset($_POST['room_type']) ? $_POST['room_type'] : '';



if (!empty($scheme_id)) {
 
    $query = "UPDATE inp_scheme_management SET 
        org_id = '$organization',
        scheme_name = '$scheme_name', 
        scheme_type = '$scheme_type', 
        department_id = '$department',
        description = '$description',
        is_department_eligible = '$is_department_eligible',
         room_type = '$room_type', 
        approved_amount = '$approved_amount', 
        issue_date = '$issue_date',
        updated_by = '$updated_by',
        updated_at = NOW()
        WHERE scheme_management_id = '$scheme_id'";
} else {

    $status1 = 1;
    $query = "INSERT INTO inp_scheme_management (
        org_id, scheme_name, scheme_type, department_id, 
        description, is_department_eligible,room_type, approved_amount, 
        issue_date, created_at, created_by, status1
    ) VALUES (
        '$organization', '$scheme_name', '$scheme_type', '$department',
        '$description', '$is_department_eligible','$room_type', '$approved_amount',
        '$issue_date', NOW(), '$created_by', '$status1'
    )";
}

if (mysqli_query($conn, $query)) {
    echo "success";
} else {
    echo "error: " . mysqli_error($conn);
}
?>
