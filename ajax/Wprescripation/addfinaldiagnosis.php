<?php
require_once("../../config/functions.php");


$template_name = $_POST['template_name'];
$template_data = $_POST['diagnosis_data'];

$qry = mysqli_query($conn,"INSERT INTO final_diagnosis_templatedata (template_name,template_data,status) VALUES ('$template_name','$template_data','1')") or die(mysql_error($conn));

if ($qry) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'error' => mysqli_error($conn)]);
}

?>
