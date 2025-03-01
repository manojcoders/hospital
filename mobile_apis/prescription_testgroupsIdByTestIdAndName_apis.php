
<?php
require_once("../config/functions.php");

$SessionUserId = $_POST['security_id'];
$SessionRoleId = $_POST['role_id'];
$SessionOrgId = $_POST['org_id'];


$test_group=$_POST['test_group_id'];

$result = [];

if($SessionOrgId != "" && $test_group != ""){
    $getTestGroup=mysqli_query($conn,"SELECT * FROM test_group WHERE status='1'AND org_id='$SessionOrgId' AND test_group_id='$test_group' ORDER BY  test_group_id DESC");
    
    $count = mysqli_num_rows($getTestGroup);
    
     while($ResTestGroup=mysqli_fetch_object($getTestGroup)){

        
    $test_name = $ResTestGroup->test_id;
    $ids = explode(',', $test_name);
    $test_id = array_map(function($id) use ($conn) {
        return mysqli_real_escape_string($conn, trim($id));
    }, $ids);
    $ids_str = implode(',', $test_id);
    $sql = "SELECT test_name,test_id FROM tests WHERE test_id IN ($ids_str)";
    $testData = mysqli_query($conn, $sql) or die(mysqli_error($conn));
    $GetTest = array();
    while ($res1 = mysqli_fetch_object($testData)) {
        $test_name = $res1->test_name;
        $test_id = $res1->test_id;
        $GetTest[] = $test_name;
        $GetTestId[] = $test_id;
    }
    
    $all_test_names = $GetTest;
    $all_test_ids = $GetTestId;
    
        $TestGroupByTests = array();

        for ($i = 0; $i < count($all_test_ids); $i++) {
            $TestGroupByTests[] = array(
                'test_id' => $all_test_ids[$i],
                'test_name' => $all_test_names[$i]
            );
        }

        $data = array(
            'test_group_id' => $ResTestGroup->test_group_id,
            'test_group_name' => $ResTestGroup->test_group_name,
            'tests' => $TestGroupByTests
        );

     }
    
     if($count > 0){
        $result = array(
            'status' => "success",
            'message' => "Retrieving data for tests.",
            'data' =>$data
        );
    } else{
        $result = array(
            'status' => "failed",
            'message' => "No Data Found",
            'data' => []
        );
    }
    
    } else{
        $result = array(
            'status' => "warning",
            'message' => "Please provide mandatory fields !!!",
            'data' => []
        );
    }
     
    
     echo json_encode($result);
    
     ?>
    