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


$sql = "SELECT s.*, o.organization_name, d.departmentName 
        FROM inp_shift_details s
        LEFT JOIN organization o ON s.org_id = o.org_id
        LEFT JOIN department d ON s.dept_id = d.dept_id
        WHERE s.status = '1' $orgFilter
        ORDER BY s.shift_id DESC";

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
        <td>{$row['shift_name']}</td>
        <td>{$row['shift_type']}</td>
        <td>{$row['departmentName']}</td>
        <td>{$row['start_time']}</td>
        <td>{$row['end_time']}</td>
        <td>{$row['shift_days']}</td>
        <td>
            <a class='has-icon edit-shift me-3' data-shift='{$dataAttributes}'>
                <i class='fas fa-edit'></i>
            </a>
            <a class='has-icon delete-shift' data-id='{$row['shift_id']}'>
                <i class='fas fa-trash'></i>
            </a>
        </td>
    </tr>";

    $sn++;
}

echo $html;
?>
