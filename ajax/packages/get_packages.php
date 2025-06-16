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
  
$medicines = 'No medicines';
if (!empty($row['medicines'])) {

    $cleanedJson = trim(preg_replace('/\s+/', ' ', $row['medicines']));
    $cleanedJson = str_replace(["\r", "\n", "\t"], '', $cleanedJson);
 
    
    $medArray = json_decode($cleanedJson, true);
    
    if (json_last_error() === JSON_ERROR_NONE && is_array($medArray)) {
        $medicineNames = array();
        foreach ($medArray as $medicine) {
          
            if (is_array($medicine)) {
                $name = $medicine['name'] ?? 
                        $medicine['medicine_name'] ?? 
                        (is_string($medicine) ? $medicine : 'Unknown Medicine');
                $medicineNames[] = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
            } elseif (is_string($medicine)) {
                $medicineNames[] = htmlspecialchars($medicine, ENT_QUOTES, 'UTF-8');
            }
        }
        $medicines = !empty($medicineNames) ? implode(', ', $medicineNames) : 'No medicines listed';
    } else {
      
        $medicines = 'Invalid format: ' . htmlspecialchars(substr($row['medicines'], 0, 50), ENT_QUOTES, 'UTF-8');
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



    $dataAttributes = htmlspecialchars(json_encode($row), ENT_QUOTES, 'UTF-8');

    if ($SessionRoleId == '1') { // Show organization only to superadmin
        $html .= "<tr>
            <td>{$sn}</td>
             <td>
                <button class='btn btn-sm  edit-package me-3' style='background: none; border: none; padding: 0; color: #4F46E5;' data-package='{$dataAttributes}'>
                    <i class='fa fa-edit fa-lg'></i>
                </button>
                <button class='btn btn-sm  delete-package'style='background: none; border: none; padding: 0; color: #EF4444;' data-id='{$row['package_id']}'>
                    <i class='fa fa-trash fa-lg'></i>
                </button>
            </td>
            <td>{$row['organization_name']}</td>
            <td>{$row['departmentName']}</td>
            <td>{$row['package_name']}</td>
            <td>{$row['package_type_name']}</td>
            <td>{$medicines}</td>
            <td>{$procedures}</td>
            <td>{$tests}</td>
            <td>₹{$row['final_price']}</td>
            
        </tr>";
    } else {
        $html .= "<tr>
            <td>{$sn}</td>
             <td>
                <button class='btn btn-sm  edit-package me-3' style='background: none; border: none; padding: 0; color: #4F46E5;' data-package='{$dataAttributes}'>
                    <i class='fa fa-edit fa-lg'></i>
                </button>
                <button class='btn btn-sm  delete-package'style='background: none; border: none; padding: 0; color: #EF4444;' data-id='{$row['package_id']}'>
                    <i class='fa fa-trash fa-lg'></i>
                </button>
            </td>
            <td>{$row['departmentName']}</td>
            <td>{$row['package_name']}</td>
            <td>{$row['package_type_name']}</td>
            <td>{$medicines}</td>
            <td>{$procedures}</td>
            <td>{$tests}</td>
            <td>₹{$row['final_price']}</td>
           
        </tr>";
    }

    $sn++;
}

echo $html;
?>
