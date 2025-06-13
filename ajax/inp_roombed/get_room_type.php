<?php
require_once("../../config/functions.php");

file_put_contents('debug_org_id.txt', print_r($_POST, true));

if (!empty($_POST['org_id'])) {
    $org_id = mysqli_real_escape_string($conn, $_POST['org_id']);
    $query = mysqli_query($conn, "
        SELECT room_type_id, room_type_name 
        FROM inp_room_types
        WHERE status = '1' AND org_id = '$org_id'
        ORDER BY room_type_name ASC
    ") or die(mysqli_error($conn));

    echo '<option value="">Select Room Type</option>';
    while ($row = mysqli_fetch_assoc($query)) {
        echo '<option value="' . $row['room_type_id'] . '">' . htmlspecialchars($row['room_type_name']) . '</option>';
    }
} else {
    echo '<option value="">Select Room Type</option>';
}
?>