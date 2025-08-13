<?php
require_once("../../config/functions.php");
session_start();


$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId  = $_SESSION['org_id'];

$orgFilter = " AND s.org_id='" . mysqli_real_escape_string($conn, $SessionOrgId) . "'";
if ($SessionUserId == "1") {
    $orgFilter = ""; 
}


$sql = "SELECT s.*, o.organization_name, d.departmentName, r.roles_name 
        FROM inp_staff_details s
        LEFT JOIN organization o ON s.org_id = o.org_id
        LEFT JOIN department d ON s.dept_id = d.dept_id
        LEFT JOIN inp_roles r ON s.role = r.roles_id
        WHERE s.status = '1' $orgFilter
        ORDER BY s.staff_id DESC";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Database error: " . mysqli_error($conn));
}

$sn = 1;
$html = "";

while ($row = mysqli_fetch_assoc($result)) {
    $dataAttributes = htmlspecialchars(json_encode($row), ENT_QUOTES, 'UTF-8');

    $html .= "<tr>
        <td>{$sn}</td>
        <td>{$row['organization_name']}</td>
        <td>{$row['fullname']}</td>
        <td>{$row['roles_name']}</td>
        <td>{$row['departmentName']}</td>
        <td>{$row['qualification']}</td>
        <td>{$row['joining_date']}</td>
        <td>{$row['note']}</td>
        <td>
            <a class='has-icon  edit-staff me-3' style='cursor:pointer;' data-staff='{$dataAttributes}'>
                <i class='fas fa-edit'></i>
            </a>
            <a class='has-icon  delete-staff' style='cursor:pointer;' data-id='{$row['staff_id']}'>
                <i class='fas fa-trash'></i>
            </a>
        </td>
    </tr>";

    $sn++;
}

echo $html;
?>
