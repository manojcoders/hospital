<?php
session_start();
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'] ?? 0;
if (!$SessionUserId) {
    echo "User session invalid!";
    exit;
}

$query = mysqli_query($conn, "SELECT signature_url FROM security WHERE security_id = $SessionUserId");
if (!$query || mysqli_num_rows($query) == 0) {
    echo "User not found!";
    exit;
}

$row = mysqli_fetch_assoc($query);
$currentFile = $row['signature_url'] ?? '';

if (!empty($currentFile)) {
    $filePath = "../../signature/" . $currentFile;
    if (file_exists($filePath)) {
        unlink($filePath);
    }
}

$update = mysqli_query($conn, "UPDATE security SET signature_url = '' WHERE security_id = $SessionUserId");

if ($update) {
    echo "success";
} else {
    echo "Database update failed!";
}
?>
