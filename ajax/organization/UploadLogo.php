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

    
    $existingLogoPattern = $uploadDir . $id . '.*';
    foreach (glob($existingLogoPattern) as $oldFile) {
        unlink($oldFile);
    }

    
    if ($ext == 'jpg' || $ext == 'jpeg') {
        $image = imagecreatefromjpeg($tmpName);
    } elseif ($ext == 'png') {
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

    
    if ($ext == 'jpg' || $ext == 'jpeg') {
        imagejpeg($resizedImage, $uploadDir . $newImageName);
    } elseif ($ext == 'png') {
        imagepng($resizedImage, $uploadDir . $newImageName);
    }

    
    imagedestroy($image);
    imagedestroy($resizedImage);

    
    $stmt = $conn->prepare("UPDATE organization SET logo = ? WHERE org_id = ?");
    $stmt->bind_param("si", $newImageName, $id);

    if ($stmt->execute()) {
        echo $newImageName; 
    } else {
        echo "db_error";
    }
} else {
    echo "no_id_or_file";
}
?>
