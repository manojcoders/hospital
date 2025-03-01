<?php
    require_once "../../config/config.php";


    $msg = 0;

    $ImgArr = [];

    $appoint_register_id =  $_POST['appoint_register_id1'];

    $GetData=mysqli_query($conn, "SELECT images,test_id FROM prescripition WHERE status='1' AND appoint_register_id='$appoint_register_id'") or die(mysqli_error($conn));
    $resData=mysqli_fetch_object($GetData);

    $images = [];

    if($resData->images) {
        $images = explode(",", $resData->images);
    }

    $file_names = $_FILES["uploadfile"]["name"];

    $name = json_encode($file_names);

    $absolute_destination = "../../TestReportsFiles/";

    $i = count($images) + 1;

    for ($img = 0; $img < count($file_names); $img++) {
        $ext = explode('.', $file_names[$img]);
        $file_name = $appoint_register_id . "_" . $i++ . "." . $ext[1];
        $extension = end(explode(".", $file_name));
        if($extension){
            $file_url = $file_name ;
        }else{
            $file_url = ''; 
        }
        
        move_uploaded_file($_FILES["uploadfile"]["tmp_name"][$img], $absolute_destination . $file_url);
        array_push($images, $file_name);
    }

    $file_data_str = implode(',', $images);

    $imgudtqry = mysqli_query($conn, "UPDATE prescripition SET images = '$file_data_str' WHERE status='1' AND appoint_register_id='$appoint_register_id'") or die(mysqli_error($conn));
    if($imgudtqry) {
        $msg = 2;
    }

    echo $msg;

return;

if (!$images) {
    $file_names = $file_names;
}else{
    for($f = 0; $f < count($test); $f++){

        if ($images[$f]) {
            if ($file_names[$f]) {
                $images[$f] = $file_names[$f];
            }else{
                $images[$f] = $images[$f];
            }
        }else{
            if ($file_names[$f]) {
                $images[$f] = $file_names[$f];
            }
        }
    }
}

    $file_names = implode(",", $images);

    $isFirstArrayNotEmpty = false;
    foreach ($images1 as $item) {
        if ($item !== "") {
            $isFirstArrayNotEmpty = true;
            break;
        }
    }
    $isSecondArrayEmpty = true;
    foreach ($ImgArr as $item) {
        if ($item !== "") {
            $isSecondArrayEmpty = false;
            break;
        }
    }
    if ($isFirstArrayNotEmpty && $isSecondArrayEmpty) {
        $msg = 3;
        }else{
            $imgudtqry = mysqli_query($conn, "UPDATE prescripition SET images = '$file_names' WHERE status='1' AND appoint_register_id='$appoint_register_id'") or die(mysqli_error($conn));
            if($imgudtqry) {
                $msg = 2;
            }
        }

echo $msg;
return;

?>

