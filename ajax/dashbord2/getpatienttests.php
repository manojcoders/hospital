<?php

require_once('../../config/functions.php');

$SessionUserId = $_SESSION['security_id'];
    $SessionRoleId = $_SESSION['role_id'];
    $SessionOrgId = $_SESSION['org_id'];

// echo $date;

$getappointment=mysqli_query($conn,"SELECT * FROM appointment_online  WHERE org_id='$SessionOrgId'");
while($resappointment=mysqli_fetch_object($getappointment)){
  $appintunicid=$resappointment->appoint_unicode;

  $getprestription=mysqli_query($conn,"SELECT * FROM prescripition WHERE patient_uid='$resappointment->appoint_unicode' AND org_id='$SessionOrgId'");
  $respres=mysqli_fetch_object($getprestription);

//   echo $respres->prescription_id;

  $getpriscriptionmedicines=mysqli_query($conn,"SELECT * FROM prescripition WHERE prescription_id='$respres->prescription_id' AND org_id='$SessionOrgId'");
  $respresmedic=mysqli_fetch_object($getpriscriptionmedicines);

//  echo "SELECT * FROM prescripition WHERE prescription_id='$respres->prescription_id'";

$test_ids = $respresmedic->test_id; 

// Convert the comma-separated string to an array of integers
$test_id_array = array_map('intval', explode(',', $test_ids));

// Convert the array back to a comma-separated string with single quotes for the IN clause
$test_id_string = "'" . implode("','", $test_id_array) . "'";

// Construct the query using the IN clause
$query = "SELECT * FROM tests WHERE test_id IN ($test_id_string)";

$gettests = mysqli_query($conn, $query) or die(mysqli_error($conn));

if (mysqli_num_rows($gettests) > 0) {
  $total = 0;
    while ($res6 = mysqli_fetch_object($gettests)) {
        $test = $res6->test_name;




$test_group_ids = $respresmedic->test_group_id;

// Convert the comma-separated string to an array of integers
$test_group_id_array = array_map('intval', explode(',', $test_group_ids));

// Convert the array back to a comma-separated string with single quotes for the IN clause
$test_group_id_string = "'" . implode("','", $test_group_id_array) . "'";

// Construct the query using the IN clause
$query = "SELECT * FROM test_group WHERE test_group_id IN ($test_group_id_string)";

$gettestgroups = mysqli_query($conn, $query) or die(mysqli_error($conn));

if (mysqli_num_rows($gettests) > 0) {
  $total = 0;
    while ($resgroup = mysqli_fetch_object($gettestgroups)) {
        $testgroup = $resgroup->test_group_name;
?>

<tr>
<td><?php echo  $testgroup;?></td>
<td><?php  echo $test;?></td>
</tr>

<?php
      }
    }
?>

<?php $i++;

    }
  }
}
?>



