<?php
require_once("../../config/functions.php");
session_start();

header('Content-Type: application/json');

$SessionUserId = $_SESSION['security_id'] ?? null;
$SessionRoleId = $_SESSION['role_id'] ?? null;
$SessionOrgId  = $_SESSION['org_id'] ?? null;

// Initialize response
$response = ['success' => false, 'message' => ''];

try {
    // Determine organization ID
    $orgId = $_POST['orgId'] ?? $SessionOrgId;
    if (empty($orgId)) {
        throw new Exception('Organization ID is required.');
    }

    // Handle file upload
    $profile = '';
    if (!empty($_FILES['profileFile']['name'])) {
        $uploadDir = '../../uploads/staff/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        
        $fileName = time() . '_' . basename($_FILES['profileFile']['name']);
        $targetPath = $uploadDir . $fileName;
        
        if (!move_uploaded_file($_FILES['profileFile']['tmp_name'], $targetPath)) {
            throw new Exception('Failed to upload profile picture.');
        }
        $profile = $fileName;
    }

    // Sanitize inputs
    $staffId       = mysqli_real_escape_string($conn, $_POST['staff_id'] ?? '');
    $fullName      = mysqli_real_escape_string($conn, $_POST['fullName'] ?? '');
    $gender        = mysqli_real_escape_string($conn, $_POST['gender'] ?? '');
    $contact       = mysqli_real_escape_string($conn, $_POST['contact'] ?? '');
    $email         = mysqli_real_escape_string($conn, $_POST['email'] ?? '');
    $role          = mysqli_real_escape_string($conn, $_POST['role'] ?? '');
    $department    = mysqli_real_escape_string($conn, $_POST['department'] ?? '');
    $qualification = mysqli_real_escape_string($conn, $_POST['qualification'] ?? '');
    $joiningDate   = mysqli_real_escape_string($conn, $_POST['joiningDate'] ?? '');
    $notes         = mysqli_real_escape_string($conn, $_POST['notes'] ?? '');

    // Validate required fields
    $required = [
        'fullName' => 'Full name',
        'gender' => 'Gender',
        'contact' => 'Contact',
        'email' => 'Email',
        'role' => 'Role',
        'department' => 'Department',
        'joiningDate' => 'Joining date'
    ];
    
    foreach ($required as $field => $name) {
        if (empty($$field)) {
            throw new Exception("$name is required.");
        }
    }

    // Email validation
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new Exception("Invalid email format.");
    }

    // Build query
    if (!empty($staffId)) {
        // UPDATE
        $query = "UPDATE inp_staff_details SET
            org_id = '$orgId',
            fullname = '$fullName',
            gender = '$gender',
            contact = '$contact',
            email = '$email',
            role = '$role',
            dept_id = '$department',
            qualification = '$qualification',
            joining_date = '$joiningDate',
            note = '$notes',
            modified_at = NOW()";
        
        if (!empty($profile)) {
            $query .= ", profile = '$profile'";
        }
        
        $query .= " WHERE staff_id = '$staffId'";
        $action = "updated";
    } else {
        // INSERT
        $query = "INSERT INTO inp_staff_details (
            org_id, fullname, gender, contact, email, role, dept_id,
            qualification, joining_date, profile, note, created_at
        ) VALUES (
            '$orgId', '$fullName', '$gender', '$contact', '$email', '$role', '$department',
            '$qualification', '$joiningDate', '$profile', '$notes', NOW()
        )";
        $action = "added";
    }

    if (mysqli_query($conn, $query)) {
        $response = [
            'success' => true,
            'message' => "Staff $action successfully."
        ];
    } else {
        throw new Exception('Database error: ' . mysqli_error($conn));
    }
} catch (Exception $e) {
    $response['message'] = $e->getMessage();
}

echo json_encode($response);
?>