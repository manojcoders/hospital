<?php
require_once("../../config/functions.php");
header('Content-Type: text/plain');

$id = 0;
if (!empty($_POST['org_id'])) {
    $id = intval($_POST['org_id']);
} elseif (!empty($_POST['lastorg_id'])) {
    $id = intval($_POST['lastorg_id']);
}

if ($id > 0 && isset($_FILES["logo"]["name"])) {
    $imageName = $_FILES["logo"]["name"];
    $imageSize = $_FILES["logo"]["size"];
    $tmpName   = $_FILES["logo"]["tmp_name"];
    $validExts = ['jpg', 'jpeg', 'png'];
    $ext       = strtolower(pathinfo($imageName, PATHINFO_EXTENSION));
    $maxSize   = 1500000;

    if (!in_array($ext, $validExts)) {
        echo "Invalid Image Extension";
        exit;
    }

    if ($imageSize > $maxSize) {
        echo "Image Size Is Too Large";
        exit;
    }

    $newImageName = $id . '.' . $ext;
    $uploadDir = __DIR__ . '/../../organisation_images/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    // Remove any old image with the same org ID
    foreach (glob($uploadDir . $id . '.*') as $oldFile) {
        unlink($oldFile);
    }

    // Resize image
    if ($ext === 'jpg' || $ext === 'jpeg') {
        $image = imagecreatefromjpeg($tmpName);
    } elseif ($ext === 'png') {
        $image = imagecreatefrompng($tmpName);
    }

    $targetWidth = 125;
    $targetHeight = 77;

    $resizedImage = imagecreatetruecolor($targetWidth, $targetHeight);
    imagecopyresampled(
        $resizedImage,
        $image,
        0, 0, 0, 0,
        $targetWidth,
        $targetHeight,
        imagesx($image),
        imagesy($image)
    );

    // Save resized image
    if ($ext === 'jpg' || $ext === 'jpeg') {
        imagejpeg($resizedImage, $uploadDir . $newImageName);
    } elseif ($ext === 'png') {
        imagepng($resizedImage, $uploadDir . $newImageName);
    }

    imagedestroy($image);
    imagedestroy($resizedImage);

    // Escape file name
    $escapedImageName = escape($newImageName);

    // Directly use escaped value in query (no bind_param)
    $update = "
        UPDATE organization 
        SET logo = '$escapedImageName' 
        WHERE org_id = '$id'
    ";
    $updateResult = mysqli_query($conn, $update);

    if ($updateResult) {
        echo $newImageName;
    } else {
        echo "db_error";
    }

} else {
    echo "no_id_or_file";
}
