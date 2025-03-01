<?php

require_once('../../config/functions.php');

$SessionUserId = $_SESSION['security_id'];
    $SessionRoleId = $_SESSION['role_id'];
    $SessionOrgId = $_SESSION['org_id'];

$test_group_id=$_POST['test_group_id'];

if($SessionUserId ==='1'){
    $gettestgroup=mysqli_query($conn,"SELECT * FROM  test_group WHERE test_group_id='$test_group_id'" );

}else{
//  if($test_group_id == ""){
        $gettestgroup=mysqli_query($conn,"SELECT * FROM  test_group WHERE test_group_id='$test_group_id' AND org_id='$SessionOrgId'" ) or die(mysqli_error($conn));
    // }
}
while($restestgroup=mysqli_fetch_object($gettestgroup)){

    // $doctor_name=$restestgroup->test_id;

    $gettest=mysqli_query($conn,"SELECT * FROM tests WHERE test_id='$restestgroup->test_id'");
    $restest=mysqli_fetch_object($gettest);

    
    $test_ids = $restestgroup->test_id; 

    $test_id_array = array_map('intval', explode(',', $test_ids));

    $test_id_string = "'" . implode("','", $test_id_array) . "'";

    $query = "SELECT * FROM tests WHERE test_id IN ($test_id_string)";

    $gettests = mysqli_query($conn, $query) or die(mysqli_error($conn));

    if (mysqli_num_rows($gettests) > 0) {
        $total = 0;
        while ($res6 = mysqli_fetch_object($gettests)) {
            $test = $res6->test_name;

            ?>

            <tr>
            <td><?php echo $test ?></td>
            </tr>

            <?php
        }
    }
}
?>