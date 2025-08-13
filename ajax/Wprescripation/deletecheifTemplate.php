<?php
require_once("../../config/functions.php");

$id = intval($_POST['id']);

$qry = mysqli_query($conn, "UPDATE cheifcomplaint_template SET status = 0 WHERE cc_id = '$id'");

echo json_encode(['success' => $qry ? true : false]);
