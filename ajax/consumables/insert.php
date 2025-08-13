<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionOrgId  = $_SESSION['org_id'];

$msg = 0;

$item_type_id = $_POST['item_type_id'] ?? '';
$item_type    = escape($_POST['item_type']);
$org_id       = $_POST['org_id'] ?? '';

// Required fields check
if ($item_type == '' || $org_id == '') {
    echo 0;
    exit;
}

// Organization filter based on user role
$addorgid = "AND org_id = '$SessionOrgId'";
if ($SessionUserId == "1") {
    $addorgid = "AND org_id = '$org_id'";
}

// Check for duplicates
$checkQuery = "SELECT item_type_id FROM consumables_item_types WHERE item_type = '$item_type' AND status = '1' $addorgid";
if ($item_type_id != '') {
    $checkQuery .= " AND item_type_id != '$item_type_id'";
}
$checkResult = mysqli_query($conn, $checkQuery) or die(mysqli_error($conn));

if (mysqli_num_rows($checkResult) > 0) {
    echo 3; // Already exists
    exit;
}

$currentTime = date("Y-m-d H:i:s");

if ($item_type_id == '') {
    // INSERT
    $created_by  = $_SESSION['security_id'];
    $created_on  = $currentTime;
    $status      = '1';

    $insertQuery = "
        INSERT INTO consumables_item_types (item_type, status, created_on, created_by, org_id)
        VALUES ('$item_type', '$status', '$created_on', '$created_by', '$org_id')
    ";
    $insertResult = mysqli_query($conn, $insertQuery);
    echo $insertResult ? 1 : 0;

} else {
    // UPDATE
    $modified_by = $_SESSION['security_id'];

    $updateQuery = "
        UPDATE consumables_item_types 
        SET item_type = '$item_type', 
            org_id = '$org_id', 
            modified_by = '$modified_by'
        WHERE item_type_id = '$item_type_id'
    ";

    $updateResult = mysqli_query($conn, $updateQuery);

    if ($updateResult) {
        echo 2;
    } else {
        echo "Update Error: " . mysqli_error($conn);
        echo "<br>SQL: " . $updateQuery;
    }
}

?>
