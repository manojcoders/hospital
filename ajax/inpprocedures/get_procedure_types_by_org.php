<?php
require_once("../../config/functions.php");

$SessionOrgId  = $_SESSION['org_id'];
$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];

$organizations = $_POST['org_id'] ?? '0';
$org_id = ($SessionUserId == "1" && $SessionRoleId == "1") ? $organizations : $SessionOrgId;

if (!is_numeric($org_id)) {
    echo '<option value="">Invalid Organization</option>';
    exit;
}

$sql = "SELECT procedure_type_id, procedure_type_name 
        FROM inp_procedure_type 
        WHERE status = 1 AND org_id = '$org_id' 
        ORDER BY procedure_type_name ASC";

$result = mysqli_query($conn, $sql);

if ($result && mysqli_num_rows($result) > 0) {
    echo '<option value="">Select Type</option>';
    while ($row = mysqli_fetch_assoc($result)) {
        $id = htmlspecialchars($row['procedure_type_id']);
        $name = htmlspecialchars($row['procedure_type_name']);
        echo "<option value='$id'>$name</option>";
    }
} else {
    echo '<option value="">Select Type</option>';
}
