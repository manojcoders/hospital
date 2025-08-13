<?php
require_once("../../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
    $SessionRoleId = $_SESSION['role_id'];
    $SessionOrgId = $_SESSION['org_id'];

$role_id = $_POST['role_id'];
$menus_ids = $_POST['menu_id'];
$role_name = $_POST['role_name'];

$msg = 0; // Set default value for $msg

if ($role_name != '' && is_array($menus_ids) && count($menus_ids) > 0) {
    if ($role_id != '') {
        // Check for duplicate role names excluding the current role
        $getrole = mysqli_query($conn, "SELECT role_name FROM roles WHERE status='1' AND role_name='$role_name' AND role_id!='$role_id' AND org_id='$SessionOrgId'") or die(mysqli_error($conn));
        $result = mysqli_num_rows($getrole);
        if ($result > 0) {     
            $msg = 3; 
        } else { 
            $existing_role_query = mysqli_query($conn, "SELECT * FROM roles WHERE role_id='$role_id'");
            $existing_role_data = mysqli_fetch_assoc($existing_role_query);

            $updateRole = mysqli_query($conn, "UPDATE roles SET role_name='$role_name', modified_by='$SessionUserId' WHERE role_id='$role_id' AND org_id='$SessionOrgId'") or die(mysqli_error($conn));
            $msg = 2;
        }
    } else {
        // Check for duplicate role names when creating a new role
        $getrole = mysqli_query($conn, "SELECT role_name FROM roles WHERE status='1' AND role_name LIKE '$role_name'") or die(mysqli_error($conn));
        $result = mysqli_num_rows($getrole);
        if ($result > 0) {     
            $msg = 3; 
        } else {   
            $insertRole = mysqli_query($conn, "INSERT INTO roles (role_name, created_by, modified_by, created_date_time, status, org_id) VALUES ('$role_name', '$SessionUserId', '$SessionUserId', '$datetime', '1', '$SessionOrgId')") or die(mysqli_error($conn));
            $role_id = mysqli_insert_id($conn);
            $msg = 1;
        }
    }

    // Insert or update role_menus
    if ($msg == 1 || $msg == 2) {
        // If a new role is created or an existing role is updated, insert/update the role_menus data
        $deletePrevRoles = mysqli_query($conn, "DELETE FROM role_menus WHERE role_id='$role_id' ") or die(mysqli_error($conn));
        for ($i = 0; $i < count($menus_ids); $i++) {
            $addRoleMenus = mysqli_query($conn, "INSERT INTO role_menus(menu_id, role_id, org_id, created_by) VALUES ('$menus_ids[$i]', '$role_id', '$SessionOrgId', '$SessionUserId')") or die(mysqli_error($conn));
        }
    }
}

// Return the value of $msg
echo $msg;
?>
