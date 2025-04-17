<?php
require_once("../../config/functions.php");

$id = intval($_POST['id']);

$qry = mysqli_query($conn, "DELETE FROM final_diagnosis_templatedata WHERE fd_id = '$id'");

echo json_encode(['success' => $qry ? true : false]);
