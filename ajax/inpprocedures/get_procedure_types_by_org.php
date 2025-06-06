<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
require_once("../../config/functions.php");
$org_id = isset($_POST['org_id']) ? (int)$_POST['org_id'] : 0;
if ($org_id > 0) {
    $sql = "SELECT procedure_type_id, procedure_type_name 
            FROM inp_procedure_type 
            WHERE status = 1 AND org_id = '$org_id' 
            ORDER BY procedure_type_name ASC";
    $result = mysqli_query($conn, $sql);
    if (mysqli_num_rows($result) > 0) {
        echo '<option value="">Select Type</option>';
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<option value='{$row['procedure_type_id']}'>{$row['procedure_type_name']}</option>";
        }
    } else {
        echo '<option value="">No Procedure Types Found</option>';
    }
} else {
    echo '<option value="">Invalid Organization</option>';
}