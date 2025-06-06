<?php
require_once ("../../config/functions.php");
session_start();

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId  = $_SESSION['org_id'];

$addorgid = " AND p.org_id='".mysqli_real_escape_string($conn, $SessionOrgId)."'";
if($SessionUserId == "1") {
    $addorgid = " ";
}

// SQL Query
$query = 
    "SELECT p.*, d.departmentName, o.organization_name,pa.package_type_name
     FROM inp_package p
     LEFT JOIN department d ON p.department = d.dept_id
     LEFT JOIN organization o ON p.org_id = o.org_id
          LEFT JOIN inp_package_type pa ON p.package_type = pa.package_type_id
     WHERE status1 = '1' $addorgid
     ORDER BY p.package_id DESC";
// $query = 
//     "SELECT * FROM inp_package, inp_package_type, department,organization WHERE inp_package.package_type = inp_package_type.package_type_id AND inp_package.department = department.dept_id AND inp_package.org_id=organization.org_id AND inp_package.status1='1'";

$result = mysqli_query($conn, $query);

if (!$result) {
    die("Database error: " . mysqli_error($conn));
}

$sn = 1;
$html = '';

while ($row = mysqli_fetch_assoc($result)) {
    
    $medicines = '';
    if (!empty($row['medicines'])) {
        $medArray = json_decode($row['medicines'], true);
        if (is_array($medArray)) {
            $medicines = implode(', ', array_column($medArray, 'name'));
        }
    }

    $tests = '';
    if (!empty($row['tests'])) {
        $testArray = json_decode($row['tests'], true);
        if (is_array($testArray)) {
            $tests = implode(', ', array_column($testArray, 'test_name'));
        }
    }

    
    $dataAttributes = htmlspecialchars(json_encode($row), ENT_QUOTES, 'UTF-8');

    $html .= "<tr>
        <td>{$sn}</td>
        <td>{$row['package_id']}</td>
        <td>{$row['organization_name']}</td>
        <td>{$row['departmentName']}</td>
        <td>{$row['package_name']}</td>
        <td>{$row['package_type_name']}</td>
        
        <td>{$row['description']}</td>
        <td>{$medicines}</td>
        <td>{$tests}</td>
        <td>{$row['treatment']}</td>
        <td>₹{$row['final_price']}</td>
       
        <td>
            <button class='btn btn-sm btn-primary edit-package' data-package='{$dataAttributes}'>
                <i class='fas fa-edit'></i>
            </button>
            <button class='btn btn-sm btn-danger delete-package' data-id='{$row['package_id']}'>
                <i class='fas fa-trash'></i>
            </button>
        </td>
    </tr>";
    $sn++;
}

echo $html;
?>
