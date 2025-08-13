<?php
require_once("../../config/functions.php");

header('Content-Type: application/json');

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];
$orgId = $_POST['orgId'] ?? $SessionOrgId;

$datetime = date('Y-m-d H:i:s');

try {
    // Basic validations
    if ($SessionUserId == "1" && $SessionRoleId == "1" && empty($orgId)) {
        throw new Exception("Organization is required.");
    }

    $patId = escape($_POST['patId'] ?? '');
    $aadharNumber = escape($_POST['aadharNumber'] ?? '');

    // Check if Aadhar already exists
    $aadharCheck = mysqli_query($conn, "SELECT patient_registration_id FROM inp_patient_registration WHERE aadhar_number = '$aadharNumber' AND org_id = '$orgId' AND patient_id != '$patId' AND status1 = '1'");
    if (mysqli_num_rows($aadharCheck) > 0) {
        echo json_encode(['status' => 'error', 'message' => 'Aadhar number already exists for another patient.']);
        exit;
    }

    // Upload insurance doc (optional)
    $fileNameToSave = null;
    if (isset($_FILES['insuranceDoc']) && $_FILES['insuranceDoc']['error'] === 0) {
        $fileTmpPath = $_FILES['insuranceDoc']['tmp_name'];
        $fileName = $_FILES['insuranceDoc']['name'];
        $uploadDir = '../../insurance_docs/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

        $fileExtension = pathinfo($fileName, PATHINFO_EXTENSION);
        $fileNameToSave = "INSURANCE_{$patId}.{$fileExtension}";
        $destination = $uploadDir . $fileNameToSave;

        if (!move_uploaded_file($fileTmpPath, $destination)) {
            throw new Exception("Error uploading insurance document.");
        }
    }

    $conn->begin_transaction();

    // Capture all POST fields here (use your existing variable list)...
    $patientRegId = escape($_POST['patientRegId'] ?? '');
    $applicationId = escape($_POST['applicationId'] ?? '');
    $appointVal = escape($_POST['appointVal'] ?? '');
    $fullName = escape($_POST['fullName'] ?? '');
    $mobileNumber = escape($_POST['mobileNumber'] ?? '');
    $age = escape($_POST['age'] ?? '');
    $gender = escape($_POST['gender'] ?? '');
    $occupation = escape($_POST['occupation'] ?? '');
    $maritalStatus = escape($_POST['maritalStatus'] ?? '');
    $nationality = escape($_POST['nationality'] ?? '');
    $email = escape($_POST['email'] ?? '');
    $bloodGroup = escape($_POST['bloodGroup'] ?? '');
    $address = escape($_POST['address'] ?? '');
    $allergies = escape($_POST['allergies'] ?? '');
    $medicalHistory = escape($_POST['medicalHistory'] ?? '');
    $registeredOn = escape($_POST['registeredOn'] ?? '');
    $referredBy = escape($_POST['referredBy'] ?? '');
    $packageId = escape($_POST['packageId'] ?? '');
    $emergencyContactName = escape($_POST['emergencyContactName'] ?? '');
    $emergencyContact = escape($_POST['emergencyContact'] ?? '');
    $emergencyContactRelation = escape($_POST['emergencyContactRelation'] ?? '');
    $consentStatus = escape($_POST['consentStatus'] ?? '');
    $insuranceSchemeType = escape($_POST['insuranceSchemeType'] ?? '');
    $admissionDate = escape($_POST['admissionDate'] ?? '');
    $department = escape($_POST['department'] ?? '');
    $doctorInCharge = escape($_POST['doctorInCharge'] ?? '');
    $reason = escape($_POST['reason'] ?? '');

    $getDoc = mysqli_query($conn, "SELECT doctor_charge FROM doctors WHERE doc_id = '$doctorInCharge'");
    $docData = mysqli_fetch_assoc($getDoc);
    $doctorCharge = $docData['doctor_charge'] ?? 0;

    if ($patientRegId == "") {

        $alreadyAdmittedQuery = mysqli_query($conn, "
            SELECT patient_registration_id 
            FROM inp_patient_registration 
            WHERE aadhar_number = '$aadharNumber' 
            AND org_id = '$orgId' 
            AND admission_status = 'Admitted' 
            AND status1 = '1'
        ") or throw new Exception("DB Error: Already admitted check failed.");

        if (mysqli_num_rows($alreadyAdmittedQuery) > 0) {
            throw new Exception("This patient is already admitted.");
        }

        // Insert case
        $patIdExists = mysqli_query($conn, "SELECT 1 FROM inp_patient_registration WHERE patient_id = '$patId' AND aadhar_number = '$aadharNumber' AND status1 = '1' AND org_id = '$orgId'");
        if (mysqli_num_rows($patIdExists) === 0) {
            $patId = generateNewPatientId($conn, $orgId);
        }

        $appIdExists = mysqli_query($conn, "SELECT 1 FROM inp_patient_registration WHERE appointment_id = '$applicationId' AND status1 = '1' AND org_id = '$orgId'");
        if (mysqli_num_rows($appIdExists) > 0) {
            $appData = generateNewAppointmentId($conn, $orgId);
            $applicationId = $appData['appointmentId'];
            $appointVal = $appData['appointVal'];
        }

        $insuranceDocValue = $fileNameToSave ? "'$fileNameToSave'" : "NULL";

        $insertQuery = "INSERT INTO inp_patient_registration (
            patient_id, appointment_id, appoint_id_val, org_id, full_name, age, gender, mobile_number, aadhar_number,
            occupation, marital_status, nationality, email, blood_group, address, allergies, medical_history,
            referred_by, emergency_contact_name, emergency_contact_relation, emergency_contact, consent_status,
            Insurance_scheme_type, admission_date, registered_on, department, doctor_in_charge, reason_for_admission,
            insurance_document_url, package_id
        ) VALUES (
            '$patId', '$applicationId', '$appointVal', '$orgId', '$fullName', '$age', '$gender', '$mobileNumber',
            '$aadharNumber', '$occupation', '$maritalStatus', '$nationality', '$email', '$bloodGroup', '$address',
            '$allergies', '$medicalHistory', '$referredBy', '$emergencyContactName', '$emergencyContactRelation',
            '$emergencyContact', '$consentStatus', '$insuranceSchemeType', '$admissionDate', '$registeredOn',
            '$department', '$doctorInCharge', '$reason', $insuranceDocValue, '$packageId'
        )";

        if (!mysqli_query($conn, $insertQuery)) {
            throw new Exception("Failed to register patient: " . mysqli_error($conn));
        }

        $chargeInsert = mysqli_query($conn, "INSERT INTO inp_charges (
            patient_id, application_id, total_amount, charge_type, charge_name, created_by, org_id, created_at
        ) VALUES (
            '$patId', '$applicationId', '$doctorCharge', 'initail_doctor_charge', '$doctorInCharge',
            '$SessionUserId', '$orgId', '$datetime'
        )");

        if (!$chargeInsert) {
            throw new Exception("Failed to insert doctor charge.");
        }

        $conn->commit();
        echo json_encode(['status' => 'success', 'message' => 'Patient registered and charge added.']);

    } else {
        $checkRecordQuery = mysqli_query($conn, "
            SELECT patient_registration_id 
            FROM inp_patient_registration 
            WHERE patient_registration_id = '$patientRegId' AND status1 = '1'
        ") or throw new Exception("DB Error: Record check failed.");

        if (mysqli_num_rows($checkRecordQuery) == 0) {
            throw new Exception("No record found to perform the action.");
        }

        // Update case
        $updateFields = "
            patient_id = '$patId', appointment_id = '$applicationId', appoint_id_val = '$appointVal',
            org_id = '$orgId', full_name = '$fullName', age = '$age', gender = '$gender', mobile_number = '$mobileNumber',
            aadhar_number = '$aadharNumber', occupation = '$occupation', marital_status = '$maritalStatus',
            nationality = '$nationality', email = '$email', blood_group = '$bloodGroup', address = '$address',
            allergies = '$allergies', medical_history = '$medicalHistory', referred_by = '$referredBy',
            emergency_contact_name = '$emergencyContactName', emergency_contact_relation = '$emergencyContactRelation',
            emergency_contact = '$emergencyContact', consent_status = '$consentStatus',
            Insurance_scheme_type = '$insuranceSchemeType', admission_date = '$admissionDate',
            registered_on = '$registeredOn', department = '$department', doctor_in_charge = '$doctorInCharge',
            reason_for_admission = '$reason', package_id = '$packageId'
        ";

        if ($fileNameToSave) {
            $updateFields .= ", insurance_document_url = '$fileNameToSave'";
        }

        $updateQuery = mysqli_query($conn, "UPDATE inp_patient_registration SET $updateFields WHERE patient_registration_id = '$patientRegId'");
        if (!$updateQuery) {
            throw new Exception("Failed to update patient record.");
        }

        $checkCharge = mysqli_query($conn, "SELECT charge_id FROM inp_charges WHERE patient_id = '$patId' AND application_id = '$applicationId' AND charge_type = 'initail_doctor_charge'");
        if (mysqli_num_rows($checkCharge) > 0) {
            mysqli_query($conn, "UPDATE inp_charges SET total_amount = '$doctorCharge', charge_name = '$doctorInCharge', modified_by = '$SessionUserId', created_at = '$datetime' WHERE patient_id = '$patId' AND application_id = '$applicationId'");
        } else {
            mysqli_query($conn, "INSERT INTO inp_charges (patient_id, application_id, total_amount, charge_type, charge_name, created_by, org_id, created_at) VALUES ('$patId', '$applicationId', '$doctorCharge', 'initail_doctor_charge', '$doctorInCharge', '$SessionUserId', '$orgId', '$datetime')");
        }

        $conn->commit();
        echo json_encode(['status' => 'success', 'message' => 'Patient updated and charge saved.']);
    }

} catch (Exception $e) {
    $conn->rollback();
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>
