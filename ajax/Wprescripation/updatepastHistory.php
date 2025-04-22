<?php
require_once("../../config/functions.php");

$id = intval($_POST['ph_id']);
$template_name = $_POST['template_name'];
$template_data = $_POST['diagnosis_data'];

$qry = mysqli_query($conn, "UPDATE pasthistory_template SET template_name = '$template_name', template_data = '$template_data' WHERE ph_id = '$id'
");

echo json_encode(['success' => $qry ? true : false]);
 