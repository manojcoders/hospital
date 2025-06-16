<?php
require_once("../../config/functions.php");
session_start();

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId  = $_SESSION['org_id'];

$addorgid = " AND p.org_id='" . mysqli_real_escape_string($conn, $SessionOrgId) . "'";
if ($SessionUserId == "1") {
    $addorgid = " ";
}

$query = "
    SELECT p.*, d.departmentName, o.organization_name, pa.package_type_name
    FROM inp_package p
    LEFT JOIN department d ON p.department = d.dept_id
    LEFT JOIN organization o ON p.org_id = o.org_id
    LEFT JOIN inp_package_type pa ON p.package_type = pa.package_type_id
    WHERE status1 = '1' $addorgid
    ORDER BY p.package_id DESC";

$result = mysqli_query($conn, $query);

if (!$result) {
    die("Database error: " . mysqli_error($conn));
}

$sn = 1;
$html = '';

while ($row = mysqli_fetch_assoc($result)) {
    // Decode and format medicines
    $medicines = '';
    if (!empty($row['medicines'])) {
        $medArray = json_decode($row['medicines'], true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($medArray)) {
            $medicines = implode(', ', array_column($medArray, 'name'));
        }
    }

    // Decode and format tests
    $tests = '';
    if (!empty($row['tests'])) {
        $testArray = json_decode($row['tests'], true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($testArray)) {
            $tests = implode(', ', array_column($testArray, 'test_name'));
        }
    }

    // Decode and format procedures ✅
   // Decode and format procedures
   $procedures = '';
   if (!empty($row['procedures'])) {
       $procArray = json_decode($row['procedures'], true);
       if (json_last_error() === JSON_ERROR_NONE && is_array($procArray)) {
           $procedureNames = array();
           foreach ($procArray as $procedure) {
               // Handle both possible formats
               $name = $procedure['name'] ?? $procedure['procedure_name'] ?? 'Unknown Procedure';
               $procedureNames[] = $name;
           }
           $procedures = implode(', ', $procedureNames);
       }
   }

   $doctors = '';
   if (!empty($row['doctors'])) {
       $doctorArray = json_decode($row['doctors'], true);
       if (json_last_error() === JSON_ERROR_NONE && is_array($doctorArray)) {
           $doctors = implode(', ', array_column($doctorArray, 'name'));
       }
   }

   $visitingDoctors = '';
   if (!empty($row['visiting_doctors'])) {
       $visitDoctorArray = json_decode($row['visiting_doctors'], true);
       if (json_last_error() === JSON_ERROR_NONE && is_array($visitDoctorArray)) {
           $visitingDoctors = implode(', ', array_column($visitDoctorArray, 'name'));
       }
   }

    $dataAttributes = htmlspecialchars(json_encode($row), ENT_QUOTES, 'UTF-8');

    if ($SessionRoleId == '1') { // Show organization only to superadmin
        $html .= "<tr>
            <td>{$sn}</td>

            <td>{$row['organization_name']}</td>
            <td>{$row['departmentName']}</td>
            <td>{$row['package_name']}</td>
            <td>{$row['package_type_name']}</td>
            <td>{$medicines}</td>
            <td>{$procedures}</td>
            <td>{$tests}</td>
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
    } else {
        $html .= "<tr>
            <td>{$sn}</td>
            <td>{$row['departmentName']}</td>
            <td>{$row['package_name']}</td>
            <td>{$row['package_type_name']}</td>
            <td>{$medicines}</td>
            <td>{$procedures}</td>
            <td>{$tests}</td>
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
    }

    $sn++;
}

echo $html;
?>
