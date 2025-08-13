
<?php
	require_once "../../config/functions.php";	
	$org_id=$_POST['org_id'];
    $results = [];
	$sql = mysqli_query($conn,"SELECT role_id, role_name,org_id FROM roles WHERE org_id") or die(mysqli_error($conn));
	while($row = mysqli_fetch_object($sql)){
		$results[] = $row;
	}
    echo json_encode($results);
	// echo $org_id;
?>



