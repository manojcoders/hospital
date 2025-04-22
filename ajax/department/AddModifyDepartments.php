<?php
require_once("../../config/functions.php");


$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];

$msg = 0;

$dept_id = $_POST['dept_id'];
$organizations = $_POST['organizations'];
$departmentName = $_POST['departmentName'];
$description = $_POST['description'];
// $departmentStatus = $_POST['departmentStatus'];
$type = $_POST['type'];

$addorgid= " AND org_id='$SessionOrgId'";

if($SessionUserId == "1"){
    $addorgid=" AND org_id='$organizations'";
}

// if($SessionUserId == ""){
//     $msg = 4;
//     return;
// }

if($departmentName != "" && $description != "" && $type != "" ) {
    if($dept_id != "") {
        // —— UPDATED DUPLICATE CHECK —— 
        // changed dept_id match to dept_id != to exclude the current row
        $getAdminDepartment = mysqli_query($conn, "SELECT departmentName FROM department WHERE status='1' AND departmentName='$departmentName' AND modified_by='$SessionUserId' AND dept_id!='$dept_id' $addorgid") or die(mysqli_error($conn));
        $result = mysqli_num_rows($getAdminDepartment);
        if ($result > 0) {
            $msg = 3;
        } else{
            if($SessionUserId == "1"){
                if($organizations != ""){
                    $UpdateDepartment = mysqli_query($conn, "UPDATE department SET departmentName='$departmentName', description='$description', type='$type', org_id='$organizations', modified_by='$SessionUserId' WHERE dept_id='$dept_id'") or die(mysqli_error($conn));
                    if($UpdateDepartment) {
                        $msg = 2;
                    }
                }
            } else{
                $UpdateDepartment = mysqli_query($conn, "UPDATE department SET departmentName='$departmentName', description='$description', type='$type', org_id='$SessionOrgId', modified_by='$SessionUserId' WHERE dept_id='$dept_id'") or die(mysqli_error($conn));
                if($UpdateDepartment) {
                    $msg = 2;
                }
            }
        }
    } else {
        $getAdminDepartment = mysqli_query($conn, "SELECT departmentName FROM department WHERE status='1' AND departmentName LIKE '$departmentName' $addorgid") or die(mysqli_error($conn));
        $result=mysqli_num_rows($getAdminDepartment);
        
        if ($result > 0) {
            $msg = 3;
        } else{
            if($SessionUserId == "1"){
                if($organizations != ""){
                    $InsertDepartment = mysqli_query($conn, "INSERT INTO department(departmentName, description, status, type, created_by, modified_by, org_id) VALUES ('$departmentName', '$description', '1', '$type','$SessionUserId', '$SessionUserId','$organizations')") or die(mysqli_error($conn));
                    if($InsertDepartment) {
                        $msg = 1;
                    }
                }
            } else{
                $InsertDepartment = mysqli_query($conn, "INSERT INTO department(departmentName, description, status, type, created_by, modified_by, org_id) VALUES ('$departmentName', '$description', '1', '$type','$SessionUserId', '$SessionUserId','$SessionOrgId')") or die(mysqli_error($conn));
                if($InsertDepartment) {
                    $msg = 1;
                }
            }
        }
    }
}

echo $msg;

?>