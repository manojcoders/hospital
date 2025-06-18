<?php
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];

$orgId = $_POST['organizations'];
if ($orgId == "") {
    $orgId = $SessionOrgId;
}

$id = $_POST['id'];
$application_id = $_POST['application_id'];
$patient_id = $_POST['patient_id'];
$scheme_name = $_POST['scheme_name'];
$scheme_type = $_POST['scheme_type'];
$policy_number = $_POST['policy_no'];
$valid_from = $_POST['valid_from'];
$valid_to = $_POST['valid_to'];
$scheme_status = $_POST['scheme_status'];
$approved_status = $_POST['approved_status'];
$remarks = $_POST['remarks'];

if ($id == "") {    
    $checkQry = "SELECT id FROM inp_schemes WHERE patient_id='$patient_id' AND application_id='$application_id' AND scheme_name='$scheme_name' AND status1 ='1'";
    $checkResult = mysqli_query($conn, $checkQry) or die(mysqli_error($conn));

    if (mysqli_num_rows($checkResult) > 0) {
        $message = "Scheme already exists for that patient ID.";
    } else {
        $qry = "INSERT INTO inp_schemes 
            (patient_id, application_id, scheme_name, scheme_type, policy_number, valid_from, valid_to, scheme_status, approved_status, remarks, created_by, org_id) 
            VALUES 
            ('$patient_id', '$application_id', '$scheme_name', '$scheme_type', '$policy_number', '$valid_from', '$valid_to', '$scheme_status', '$approved_status', '$remarks', '$SessionUserId', '$orgId')";

        $insertSchemes = mysqli_query($conn, $qry) or die(mysqli_error($conn));
        $message = "Scheme created successfully.";
    }
} else {
    // Skip duplicate check during update
    $qry = "UPDATE inp_schemes SET patient_id='$patient_id', application_id='$application_id', scheme_name='$scheme_name', scheme_type='$scheme_type', policy_number='$policy_number', valid_from='$valid_from', valid_to='$valid_to', scheme_status='$scheme_status', approved_status='$approved_status', remarks='$remarks', org_id='$orgId', updated_by='$SessionUserId' WHERE id='$id'";

    $updateSchemes = mysqli_query($conn, $qry) or die(mysqli_error($conn));
    $message = "Scheme updated successfully.";
}

echo json_encode([
    'msg' => $message,
    'qry' => isset($qry) ? $qry : null,
]);
?>
