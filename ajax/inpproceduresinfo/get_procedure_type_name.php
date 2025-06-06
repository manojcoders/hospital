<?php
require_once("../../config/functions.php");

$procedure_type_id = $_POST['procedure_type_id'];
$org_id = $_POST['org_id'];

$response = ['procedure_type_name' => ''];

if (!empty($procedure_type_id) && !empty($org_id)) {
    $query = mysqli_query($conn, "SELECT procedure_type_name FROM inp_procedure_type 
                                   WHERE procedure_type_id = '$procedure_type_id' 
                                   AND org_id = '$org_id' AND status = '1'")
              or die(mysqli_error($conn));

    if ($row = mysqli_fetch_assoc($query)) {
        $response['procedure_type_name'] = $row['procedure_type_name'];
    }
}

echo json_encode($response);
?>
