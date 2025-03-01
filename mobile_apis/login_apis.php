<?php
require_once "../config/functions.php";

$result = [];

// $json = file_get_contents('php://input');

$email = $_POST['email'];
$password = md5($_POST['password']);

if ($email != "" && $password != "") {
    $qry = mysqli_query($conn, "SELECT * FROM security WHERE email='$email' AND security_password='$password'") or die(mysqli_error($conn));
    $GetData = mysqli_fetch_object($qry);
    $count = mysqli_num_rows($qry);

    $menus = mysqli_query($conn, "SELECT role_id,menu_id FROM role_menus WHERE role_id='$GetData->role_id'") or die(mysqli_error($conn));
    while($GetRole_menusData = mysqli_fetch_object($menus)){
    
        $role_menus[] = array(
            'menu' => getMenuNameById($conn, $GetRole_menusData->menu_id)
        );

    }

    $data[] = array(
        'security_id' => $GetData->security_id,
        'user_name' => $GetData->admin_name,
        'email' => $GetData->email,
        'contact' => $GetData->contact,
        'security_password' => $GetData->security_password,
        'created_by' => $GetData->created_by,
        'modified_by' => $GetData->modified_by,
        'status' => $GetData->status,
        'role_id' =>  $GetData->role_id,
        'org_id' => $GetData->org_id,
        'menus' => $role_menus
    );

    if ($count > 0) {
        $result = array(
            'status' => "success",
            'message' => "Your Login Successfully",
            'data' => $data
        );
    } else {
        $result = array(
            'status' => "failed",
            'message' => "Your Login Failed",
            'data' => []
        );
    }
} else{
    $result = array(
        'status' => "failed",
        'message' => "please enter mandatory fields",
        'data' => []
    );
}

echo json_encode($result);

?>
