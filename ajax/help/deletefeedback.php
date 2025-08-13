<?php
require_once("../../config/functions.php");
$langDeleted = 0;

$delete_id = $_POST['support_id'];
$feedback = $_post['feedback'];

$qryDelete = mysqli_query($conn,"UPDATE support SET status='0' WHERE support_id ='$delete_id'") or die(mysqli_error($conn));
if($qryDelete) {
    $langDeleted = 1;
}

echo $langDeleted;
?>