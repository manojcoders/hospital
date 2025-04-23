<?php
require_once "../../config/config.php";

$msg = 0;
$ImgArr = [];

$appoint_register_id = $_POST['appoint_register_id1'];

$GetData = mysqli_query($conn, "SELECT images, test_id FROM prescripition WHERE status='1' AND appoint_register_id='$appoint_register_id'") or die(mysqli_error($conn));
$resData = mysqli_fetch_object($GetData);

$images = [];

if (!empty($resData->images)) {
    $images = explode(",", $resData->images);
}

$file_names = $_FILES["uploadfile"]["name"];
$absolute_destination = __DIR__ . "/../Testimages/";

$i = count($images) + 1;

for ($img = 0; $img < count($file_names); $img++) {
    $ext = pathinfo($file_names[$img], PATHINFO_EXTENSION); // Safer than explode
    $file_name = $appoint_register_id . "_" . $i++ . "." . $ext;

    if (!empty($ext)) {
        move_uploaded_file($_FILES["uploadfile"]["tmp_name"][$img], $absolute_destination . $file_name);
        array_push($images, $file_name);
    }
}

$file_data_str = implode(',', $images);

// Only update if there are new images
if (!empty($images)) {
    $imgudtqry = mysqli_query($conn, "UPDATE prescripition SET images = '$file_data_str' WHERE status='1' AND appoint_register_id='$appoint_register_id'") or die(mysqli_error($conn));
    if ($imgudtqry) {
        $msg = 2; // Success
    }
} else {
    $msg = 3; // No file uploaded
}

echo $msg;
?>
