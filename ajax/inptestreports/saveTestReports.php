<?php
require_once("../../config/functions.php");

$SessionUserId = $_SESSION["security_id"];
$SessionRoleId = $_SESSION["role_id"];
$SessionOrgId = $_SESSION["org_id"];

$callType = $_POST['callType'];

$id = $_POST['id'] ?? '';    
$organization_id = $_POST['organizations'] ?? '';
$application_id = $_POST['application_id'] ?? '';
$appoint_unicode = $_POST['appoint_unicode'] ?? '';
$tests = $_POST['tests'] ?? '';
$test_date = $_POST['test_date'] ?? '';
$lab_technician = $_POST['lab_technician'] ?? '';
$remarks       = escape($_POST['remarks'] ?? '');
$result        = escape($_POST['result'] ?? '');
$normal_range  = escape($_POST['normal_range'] ?? '');
$inv_num = $_POST['inv_num'] ?? '';
$role_id = $_POST['role_id'] ?? '';

$uploaded_files = [];
$file_names = '';

// ✅ Soft Delete
if ($callType == 'del' && !empty($id)) {
    $delete_sql = "UPDATE inp_testreports SET status1 = '0' WHERE testreport_id = '$id'";

    if (mysqli_query($conn, $delete_sql)) {
        echo json_encode(['status' => 'success', 'message' => 'Test report deleted successfully.']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to delete test report.']);
    }

    mysqli_close($conn);
    exit;
}


// ✅ Update or Insert
if (!empty($id)) {
    // ✅ File Upload
    if (!empty($_FILES['file_upload']['name'][0])) {
        $upload_dir = __DIR__ . "/iptestreports/";
        $web_dir = "/iptestreports/";

        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        foreach ($_FILES['file_upload']['name'] as $key => $original_name) {
            $tmp_name = $_FILES['file_upload']['tmp_name'][$key];
            $extension = strtolower(pathinfo($original_name, PATHINFO_EXTENSION));

            $unique_id = uniqid($key . '_');
            $new_filename = $appoint_unicode . '_' . $unique_id . '.' . $extension;
            $target_file = $upload_dir . $new_filename;

            if (move_uploaded_file($tmp_name, $target_file)) {
                $uploaded_files[] = $web_dir . $new_filename;
            }
        }

        $file_names = implode(',', $uploaded_files);
    }

    $update_sql = "
        UPDATE inp_testreports SET 
            org_id = '$organization_id', 
            application_id = '$application_id', 
            patient_id = '$appoint_unicode', 
            test_name = '$tests', 
            test_date = '$test_date', 
            result = '$result', 
            normal_range = '$normal_range', 
            lab_technician = '$lab_technician', 
            remarks = '$remarks', 
            investigation_number = '$inv_num', 
            unit = '$role_id', 
            created_by = '$SessionRoleId'
            " . (!empty($file_names) ? ", file_url = '$file_names'" : "") . " 
        WHERE testreport_id = '$id'
    ";

    if (mysqli_query($conn, $update_sql)) {
        echo json_encode(['status' => 'success', 'message' => 'Test report updated successfully.']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to update test report.']);
    }

} else {

    $check_sql = "
        SELECT 1 FROM inp_testreports 
        WHERE patient_id = '$appoint_unicode' 
        AND application_id = '$application_id' 
        AND org_id = '$organization_id' 
        AND test_name = '$tests'
        AND investigation_number = '$inv_num'
        AND status1 = '1'
        LIMIT 1
    ";

    $check_result = mysqli_query($conn, $check_sql);

    if (mysqli_num_rows($check_result) > 0) {
        echo json_encode([
            'status' => 'error',
            'message' => 'A report with the same test already exists for this patient.'
        ]);
    } else {
        // ✅ File Upload
        if (!empty($_FILES['file_upload']['name'][0])) {
            $upload_dir = __DIR__ . "/iptestreports/";
            $web_dir = "/iptestreports/";

            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }

            foreach ($_FILES['file_upload']['name'] as $key => $original_name) {
                $tmp_name = $_FILES['file_upload']['tmp_name'][$key];
                $extension = strtolower(pathinfo($original_name, PATHINFO_EXTENSION));

                $unique_id = uniqid($key . '_');
                $new_filename = $appoint_unicode . '_' . $unique_id . '.' . $extension;
                $target_file = $upload_dir . $new_filename;

                if (move_uploaded_file($tmp_name, $target_file)) {
                    $uploaded_files[] = $web_dir . $new_filename;
                }
            }

            $file_names = implode(',', $uploaded_files);
        }


        $insert_sql = "
            INSERT INTO inp_testreports 
            (org_id, application_id, patient_id, test_name, test_date, result, normal_range, lab_technician, remarks, file_url, investigation_number, unit, created_by)
            VALUES (
                '$organization_id',
                '$application_id',
                '$appoint_unicode',
                '$tests',
                '$test_date',
                '$result',
                '$normal_range',
                '$lab_technician',
                '$remarks',
                '$file_names',
                '$inv_num',
                '$role_id',
                '$SessionRoleId'
            )
        ";

        if (mysqli_query($conn, $insert_sql)) {
            echo json_encode(['status' => 'success', 'message' => 'Test report saved successfully.']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to save test report.']);
        }
    }
}

mysqli_close($conn);
?>
