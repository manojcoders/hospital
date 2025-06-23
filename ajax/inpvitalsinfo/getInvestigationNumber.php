<?php
require_once("../../config/functions.php");

// header('Content-Type: application/json');

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];

$response = [];

if (!empty($_POST['patId'])) {    
    $patId =$_POST['patId'];

    $qry = "SELECT DISTINCT inv_id FROM inp_investigations WHERE patient_id='$patId' AND status1='1'";
    $getInvNum = mysqli_query($conn, $qry);

    if ($getInvNum) {
        while ($invNum = mysqli_fetch_object($getInvNum)) {
            $response[] = [
                // 'id' => $invNum->investigation_id,
                'number' => $invNum->inv_id,
            ];
        }
    } else {
        $response = ['error' => 'Failed to fetch investigation IDs'];
    }
} elseif (!empty($_POST['investigationNum'])) {
    $invNum = $_POST['investigationNum'];

    $qry = "SELECT test_name FROM inp_investigations WHERE inv_id='$invNum' AND status1='1'";
    $getTests = mysqli_query($conn, $qry);

    if ($getTests) {
    while ($test = mysqli_fetch_object($getTests)) {
        
        $testNames = explode(',', $test->test_name);

        foreach ($testNames as $testId) {
            $testId = trim($testId); // Clean spaces
            
            $testQry = "SELECT * FROM tests WHERE test_id='$testId'";
            $testResult = mysqli_query($conn, $testQry);

            if ($testResult && mysqli_num_rows($testResult) > 0) {
                while ($row = mysqli_fetch_assoc($testResult)) {
                    $response[] = $row;
                }
            } else {
                $response[] = ['error' => "No details found for test ID $testId"];
            }
        }
    }

    } else {
        $response = ['error' => 'Failed to fetch test names'];
    }
} else {
    $response = ['error' => 'No valid input provided'];
}

echo json_encode($response);
