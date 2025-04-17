<?php
require_once("../../config/functions.php");

$result = mysqli_query($conn, "SELECT * FROM final_diagnosis_templatedata WHERE status = '1'");

$templates = array();
while ($row = mysqli_fetch_assoc($result)) {
    $templates[] = $row;
}

echo json_encode($templates);
