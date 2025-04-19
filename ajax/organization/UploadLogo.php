<?php
require_once("../../config/functions.php");
header('Content-Type: text/plain');

// Get org_id or lastorg_id
$id = 0;
if (!empty($_POST['org_id'])) {
    $id = intval($_POST['org_id']);
} elseif (!empty($_POST['lastorg_id'])) {
    $id = intval($_POST['lastorg_id']);
}

// Validate and process logo upload
if ($id > 0 && isset($_FILES["logo"]["name"])) {
    $imageName = $_FILES["logo"]["name"];
    $imageSize = $_FILES["logo"]["size"];
    $tmpName   = $_FILES["logo"]["tmp_name"];
    $validExts = ['jpg', 'jpeg', 'png'];
    $ext       = strtolower(pathinfo($imageName, PATHINFO_EXTENSION));
    $maxSize   = 1500000;

    // Validate file extension
    if (!in_array($ext, $validExts)) {
        echo "Invalid Image Extension";
        exit;
    }

    // Validate file size
    if ($imageSize > $maxSize) {
        echo "Image Size Is Too Large";
        exit;
    }

    // Image name format: $id.$ext (e.g., 123.jpg)
    $newImageName = $id . '.' . $ext;

    // Prepare the upload directory
    $uploadDir = __DIR__ . '/../../organisation_images/';

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    // Load the image based on its type
    if ($ext == 'jpg' || $ext == 'jpeg') {
        $image = imagecreatefromjpeg($tmpName);
    } elseif ($ext == 'png') {
        $image = imagecreatefrompng($tmpName);
    }

    // Define the target dimensions (125x76.83)
    $targetWidth = 125;
    $targetHeight = 77; // Rounded value of 76.83

    // Create a new image with the target dimensions
    $resizedImage = imagecreatetruecolor($targetWidth, $targetHeight);

    // Resize the image to fit the target dimensions (125x77)
    imagecopyresampled($resizedImage, $image, 0, 0, 0, 0, $targetWidth, $targetHeight, imagesx($image), imagesy($image));

    // Save the resized image to the upload folder
    if ($ext == 'jpg' || $ext == 'jpeg') {
        imagejpeg($resizedImage, $uploadDir . $newImageName);
    } elseif ($ext == 'png') {
        imagepng($resizedImage, $uploadDir . $newImageName);
    }

    // Free memory
    imagedestroy($image);
    imagedestroy($resizedImage);

    // Update database with the new image name
    $stmt = $conn->prepare("UPDATE organization SET logo = ? WHERE org_id = ?");
    $stmt->bind_param("si", $newImageName, $id);

    if ($stmt->execute()) {
        echo $newImageName; // Return the uploaded logo name
    } else {
        echo "db_error";
    }
} else {
    echo "no_id_or_file";
}
?>
