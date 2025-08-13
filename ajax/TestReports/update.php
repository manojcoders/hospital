<?php
require_once "../../config/config.php";

$msg = 0;
$ImgArr = [];

$appoint_register_id = $_POST['appoint_register_id1'] ?? '';
$org_id = $_POST['org_id1'] ?? '';

// Prepare dynamic WHERE condition
$where = "status='1'";
if (!empty($appoint_register_id)) {
    $where .= " AND appoint_register_id='$appoint_register_id'";
}
if (!empty($org_id)) {
    $where .= " AND org_id='$org_id'";
}

// Fetch existing images
$GetData = mysqli_query($conn, "SELECT images FROM prescripition WHERE $where") or die(mysqli_error($conn));
$resData = mysqli_fetch_object($GetData);

$images = [];
if (!empty($resData->images)) {
    $images = explode(",", $resData->images);
}

$file_names = $_FILES["uploadfile"]["name"];
$absolute_destination = __DIR__ . "/../Testimages/";

$i = count($images) + 1;

for ($img = 0; $img < count($file_names); $img++) {
    $ext = pathinfo($file_names[$img], PATHINFO_EXTENSION);
    $id_prefix = !empty($appoint_register_id) ? $appoint_register_id : $org_id;
    $file_name = $id_prefix . "_" . $i++ . "." . $ext;

    if (!empty($ext)) {
        move_uploaded_file($_FILES["uploadfile"]["tmp_name"][$img], $absolute_destination . $file_name);
        array_push($images, $file_name);
    }
}

$file_data_str = implode(',', $images);

// Only update if there are new images
if (!empty($images)) {
    $update_qry = mysqli_query($conn, "UPDATE prescripition SET images='$file_data_str' WHERE $where") or die(mysqli_error($conn));
    if ($update_qry) {
        $msg = 2; // Success
    }
} else {
    $msg = 3; // No file uploaded
}

echo $msg;
?>
