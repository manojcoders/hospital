<?php
require_once("../../config/functions.php");

$id = intval($_POST['cc_id']);
$template_name = $_POST['template_name'];
$template_data = $_POST['diagnosis_data'];

$qry = mysqli_query($conn, "UPDATE cheifcomplaint_template SET template_name = '$template_name', template_data = '$template_data' WHERE cc_id = '$id'
");

echo json_encode(['success' => $qry ? true : false]);
 