<?php
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];

$orgId = $_POST['orgId'];
if($orgId == "") {
    $orgId = $SessionOrgId;
}

$patientRegId = $_POST['patientRegId'];
$patId = $_POST['patId'];
$applicationId = $_POST['applicationId'];
$appointVal = $_POST['appointVal'];
$fullName = $_POST['fullName'];
$mobileNumber = $_POST['mobileNumber'];
$age = $_POST['age'];
$gender = $_POST['gender'];
$aadharNumber = $_POST['aadharNumber'];
$occupation = $_POST['occupation'];
$maritalStatus = $_POST['maritalStatus'];    
$nationality = $_POST['nationality'];
$email = $_POST['email'];
$bloodGroup = $_POST['bloodGroup'];
$address = $_POST['address'];
$allergies = $_POST['allergies'];
$medicalHistory = $_POST['medicalHistory'];
$registeredOn = $_POST['registeredOn'];
$referredBy = $_POST['referredBy'];
$packageId = $_POST['packageId'];
$emergencyContactName = $_POST['emergencyContactName'];
$emergencyContact = $_POST['emergencyContact'];
$emergencyContactRelation = $_POST['emergencyContactRelation'];
$consentStatus = $_POST['consentStatus'];
$insuranceSchemeType = $_POST['insuranceSchemeType'];
$admissionDate = $_POST['admissionDate'];
$department = $_POST['department'];
$doctorInCharge = $_POST['doctorInCharge'];
$reason = $_POST['reason'];

$fileNameToSave = null;

if (isset($_FILES['insuranceDoc']) && $_FILES['insuranceDoc']['error'] == 0) {
    $fileTmpPath = $_FILES['insuranceDoc']['tmp_name'];
    $fileName = $_FILES['insuranceDoc']['name'];
    $fileSize = $_FILES['insuranceDoc']['size'];
    $fileType = $_FILES['insuranceDoc']['type'];
            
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

if ($patientRegId == "") {
    $insuranceDocValue = $fileNameToSave ? "'$fileNameToSave'" : "NULL";

    $insertQry = mysqli_query($conn, "INSERT INTO inp_patient_registration(
        patient_id, appointment_id, appoint_id_val, org_id, full_name, age, gender, mobile_number, aadhar_number, occupation, marital_status, nationality, email, blood_group, address, allergies, medical_history, referred_by, emergency_contact_name, emergency_contact_relation, emergency_contact, consent_status, Insurance_scheme_type, admission_date, registered_on, department, doctor_in_charge, reason_for_admission, insurance_document_url
    ) VALUES (
        '$patId', '$applicationId', '$appointVal', '$orgId', '$fullName', '$age', '$gender', '$mobileNumber', '$aadharNumber', '$occupation', '$maritalStatus', '$nationality', '$email', '$bloodGroup', '$address', '$allergies', '$medicalHistory', '$referredBy', '$emergencyContactName', '$emergencyContactRelation', '$emergencyContact', '$consentStatus', '$insuranceSchemeType', '$admissionDate', '$registeredOn', '$department', '$doctorInCharge', '$reason', $insuranceDocValue
    )");

    if ($insertQry) {
        echo json_encode(['status' => 'success', 'message' => 'Patient registered successfully.']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Error while saving data to the database.']);
    }

} else {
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

    $updateQry = mysqli_query($conn, "UPDATE inp_patient_registration SET $updateFields WHERE patient_registration_id = '$patientRegId'");
    
    if ($updateQry) {
        echo json_encode(['status' => 'success', 'message' => 'Patient details updated successfully.']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Error while updating data.']);
    }
}
?>
