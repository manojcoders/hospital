<?php
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];

$orgId = $_POST['orgId'];
if ($orgId == "") {
    $orgId = $SessionOrgId;
}

$patientRegId              = escape($_POST['patientRegId'] ?? '');
$patId                     = escape($_POST['patId'] ?? '');
$applicationId             = escape($_POST['applicationId'] ?? '');
$appointVal                = escape($_POST['appointVal'] ?? '');
$fullName                  = escape($_POST['fullName'] ?? '');
$mobileNumber              = escape($_POST['mobileNumber'] ?? '');
$age                       = escape($_POST['age'] ?? '');
$gender                    = escape($_POST['gender'] ?? '');
$aadharNumber              = escape($_POST['aadharNumber'] ?? '');
$occupation                = escape($_POST['occupation'] ?? '');
$maritalStatus             = escape($_POST['maritalStatus'] ?? '');
$nationality               = escape($_POST['nationality'] ?? '');
$email                     = escape($_POST['email'] ?? '');
$bloodGroup                = escape($_POST['bloodGroup'] ?? '');
$address                   = escape($_POST['address'] ?? '');
$allergies                 = escape($_POST['allergies'] ?? '');
$medicalHistory            = escape($_POST['medicalHistory'] ?? '');
$registeredOn              = escape($_POST['registeredOn'] ?? '');
$referredBy                = escape($_POST['referredBy'] ?? '');
$packageId                 = escape($_POST['packageId'] ?? '');
$emergencyContactName      = escape($_POST['emergencyContactName'] ?? '');
$emergencyContact          = escape($_POST['emergencyContact'] ?? '');
$emergencyContactRelation  = escape($_POST['emergencyContactRelation'] ?? '');
$consentStatus             = escape($_POST['consentStatus'] ?? '');
$insuranceSchemeType       = escape($_POST['insuranceSchemeType'] ?? '');
$admissionDate             = escape($_POST['admissionDate'] ?? '');
$department                = escape($_POST['department'] ?? '');
$doctorInCharge            = escape($_POST['doctorInCharge'] ?? '');
$reason                    = escape($_POST['reason'] ?? '');

$fileNameToSave = null;

$aadharCheckQuery = mysqli_query($conn, "
    SELECT patient_registration_id 
    FROM inp_patient_registration 
    WHERE aadhar_number = '$aadharNumber' AND org_id = '$orgId' AND patient_id != '$patId' AND status1 = '1'
") or die(mysqli_error($conn));

if (mysqli_num_rows($aadharCheckQuery) > 0) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Aadhar number already exists for another patient.'
    ]);
    exit;
}

if (isset($_FILES['insuranceDoc']) && $_FILES['insuranceDoc']['error'] == 0) {
    $fileTmpPath = $_FILES['insuranceDoc']['tmp_name'];
    $fileName = $_FILES['insuranceDoc']['name'];
    $uploadDir = '../../insurance_docs/';

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $fileExtension = pathinfo($fileName, PATHINFO_EXTENSION);
    $newFileName = "INSURANCE_{$patId}.{$fileExtension}";
    $destination = $uploadDir . $newFileName;

    if (move_uploaded_file($fileTmpPath, $destination)) {
        $fileNameToSave = $newFileName;
    } else {
        echo json_encode(['status' => 'error', 'message' => 'There was an error uploading the file.']);
        exit;
    }
}

$createdAt = date('Y-m-d H:i:s');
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
    ") or die(mysqli_error($conn));

    if (mysqli_num_rows($alreadyAdmittedQuery) > 0) {
        echo json_encode([
            'status' => 'error',
            'message' => 'This patient is already admitted.'
        ]);
        exit;
    }

    
    // Generate patient ID only if it doesn't already exist
    $patIdExists = mysqli_query($conn, "SELECT 1 FROM inp_patient_registration WHERE patient_id = '$patId' AND aadhar_number = '$aadharNumber' AND status1 = '1' AND org_id = '$orgId'") or die(mysqli_error($conn));

    if (mysqli_num_rows($patIdExists) === 0) {
        $patId = generateNewPatientId($conn, $orgId);
    }

    // Generate appointment ID only if it already exists (collision case)
    $appIdExists = mysqli_query($conn, "SELECT 1 FROM inp_patient_registration WHERE appointment_id = '$applicationId' AND status1 = '1' AND org_id = '$orgId'") or die(mysqli_error($conn));

    if (mysqli_num_rows($appIdExists) > 0) {
        $appData = generateNewAppointmentId($conn, $orgId);
        $applicationId = $appData['appointmentId'];
        $appointVal = $appData['appointVal'];
    }

    $insuranceDocValue = $fileNameToSave ? "'$fileNameToSave'" : "NULL";

    $insertQry = mysqli_query($conn, "INSERT INTO inp_patient_registration(
        patient_id, appointment_id, appoint_id_val, org_id, full_name, age, gender, mobile_number, aadhar_number, occupation, marital_status, nationality, email, blood_group, address, allergies, medical_history, referred_by, emergency_contact_name, emergency_contact_relation, emergency_contact, consent_status, Insurance_scheme_type, admission_date, registered_on, department, doctor_in_charge, reason_for_admission, insurance_document_url, package_id
    ) VALUES (
        '$patId', '$applicationId', '$appointVal', '$orgId', '$fullName', '$age', '$gender', '$mobileNumber', '$aadharNumber', '$occupation', '$maritalStatus', '$nationality', '$email', '$bloodGroup', '$address', '$allergies', '$medicalHistory', '$referredBy', '$emergencyContactName', '$emergencyContactRelation', '$emergencyContact', '$consentStatus', '$insuranceSchemeType', '$admissionDate', '$registeredOn', '$department', '$doctorInCharge', '$reason', $insuranceDocValue, '$packageId'
    )");

    if ($insertQry) {
        $chargeInsert = mysqli_query($conn, "INSERT INTO inp_charges (
            patient_id, application_id, total_amount, charge_type, charge_name,
            created_by, org_id, created_at
        ) VALUES (
            '$patId', '$applicationId', '$doctorCharge',
            'initail_doctor_charge', '$doctorInCharge',
            '$SessionUserId', '$orgId', '$createdAt'
        )");

        if (!$chargeInsert) {
            echo json_encode(['status' => 'error', 'message' => 'Patient saved, but failed to insert doctor charge.']);
            exit;
        }

        echo json_encode(['status' => 'success', 'message' => 'Patient registered and charge added.']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Error while saving data to the database.']);
    }
} else {
    $checkRecordQuery = mysqli_query($conn, "
        SELECT patient_registration_id 
        FROM inp_patient_registration 
        WHERE patient_registration_id = '$patientRegId' AND status1 = '1'
    ") or die("Pre-check Error: " . mysqli_error($conn));

    if (mysqli_num_rows($checkRecordQuery) == 0) {
        echo json_encode([
            'status' => 'error',
            'message' => 'No record found to perform the action.'
        ]);
        exit;
    }

    $updateFields = "
        patient_id = '$patId',
        appointment_id = '$applicationId',
        appoint_id_val = '$appointVal',
        org_id = '$orgId',
        full_name = '$fullName',
        age = '$age',
        gender = '$gender',
        mobile_number = '$mobileNumber',
        aadhar_number = '$aadharNumber',
        occupation = '$occupation',
        marital_status = '$maritalStatus',
        nationality = '$nationality',
        email = '$email',
        blood_group = '$bloodGroup',
        address = '$address',
        allergies = '$allergies',
        medical_history = '$medicalHistory',
        referred_by = '$referredBy',
        emergency_contact_name = '$emergencyContactName',
        emergency_contact_relation = '$emergencyContactRelation',
        emergency_contact = '$emergencyContact',
        consent_status = '$consentStatus',
        Insurance_scheme_type = '$insuranceSchemeType',
        admission_date = '$admissionDate',
        registered_on = '$registeredOn',
        department = '$department',
        doctor_in_charge = '$doctorInCharge',
        reason_for_admission = '$reason',
        package_id = '$packageId'
    ";

    if ($fileNameToSave) {
        $updateFields .= ", insurance_document_url = '$fileNameToSave'";
    }
    

    $updateQry = mysqli_query($conn, "UPDATE inp_patient_registration SET $updateFields WHERE patient_registration_id = '$patientRegId'") 
    or die("Update Error: " . mysqli_error($conn));
    
    if ($updateQry) {
    $checkExisting = mysqli_query($conn, "
        SELECT charge_id 
        FROM inp_charges 
        WHERE patient_id = '$patId' 
          AND application_id = '$applicationId' 
          AND charge_type = 'initail_doctor_charge'
    ");

    if (mysqli_num_rows($checkExisting) > 0) {
        $row = mysqli_fetch_assoc($checkExisting);
        $chargeId = $row['charge_id'];

        $chargeUpdate = mysqli_query($conn, "
            UPDATE inp_charges SET 
                total_amount = '$doctorCharge',
                charge_type = 'initail_doctor_charge',
                charge_name = '$doctorInCharge',
                modified_by = '$SessionUserId',
                created_at = '$createdAt'
            WHERE 
                patient_id = '$patId' 
                AND application_id = '$applicationId' 
                AND charge_id = '$chargeId'
        ") or die("Charge Update Error: " . mysqli_error($conn));

        } else {
            $chargeInsert = mysqli_query($conn, "INSERT INTO inp_charges (
                patient_id, application_id, total_amount, charge_type, charge_name,
                created_by, org_id, created_at
            ) VALUES (
                '$patId', '$applicationId', '$doctorCharge',
                'initail_doctor_charge', '$doctorInCharge',
                '$SessionUserId', '$orgId', '$createdAt'
            )");
        }

        echo json_encode(['status' => 'success', 'message' => 'Patient updated and charge saved.']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Error while updating data.']);
    }
}
?>