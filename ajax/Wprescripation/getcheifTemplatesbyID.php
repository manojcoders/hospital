<?php
require_once("../../config/functions.php");

$cc_id = $_POST['id'];

    $qry = mysqli_query($conn, "SELECT * FROM cheifcomplaint_template WHERE status = '1' AND cc_id='$cc_id'") or die(mysqli_error($conn));

    $qryExists = mysqli_num_rows($qry);
    if ($qryExists > 0) {
        $res = mysqli_fetch_object($qry);

        $result = array(
            "success" => true,
            "template_name" => $res->template_name,
            "template_data" => $res->template_data
        );
    } else {
        $result = array("success" => false, "message" => "Template not found.");
    }

echo json_encode($result);