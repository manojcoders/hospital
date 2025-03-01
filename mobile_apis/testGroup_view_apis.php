<?php
require_once "../config/functions.php";

$SessionUserId = $_POST['security_id'];
$SessionRoleId = $_POST['role_id'];
$SessionOrgId = $_POST['org_id'];

$result = [];

$getAdminTestGroup = mysqli_query($conn, "SELECT * FROM test_group WHERE status='1' AND org_id='$SessionOrgId' ORDER BY test_group_id  DESC") or die(mysqli_error($conn));

$count = mysqli_num_rows($getAdminTestGroup);

while($resAdminTestGroup = mysqli_fetch_object($getAdminTestGroup)){
    

    $test_name = $resAdminTestGroup->test_id;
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

    $data[] = array(
        'test_group_id' => $resAdminTestGroup->test_group_id,
        'test_group_name' => $resAdminTestGroup->test_group_name,
        'test_id' => $all_test_ids,
        'test_name' => $all_test_names,
        'status' => $resAdminTestGroup->status,
        'created_by' => $resAdminTestGroup->created_by,
        'modified_by' => $resAdminTestGroup->modified_by,
        'create_date_time' => $resAdminTestGroup->create_date_time,
        'org_id' => $resAdminTestGroup->org_id
    );

    if ($count > 0) {
        $result = array(
            'status' => "success",
            'message' => "Retrieving data for Test Groups.",
            'data' => $data
        );
    } else {
        $result = array(
            'status' => "failed",
            'message' => "test groups data not found",
            'data' => []
        );
    }
}

echo json_encode($result);

?>