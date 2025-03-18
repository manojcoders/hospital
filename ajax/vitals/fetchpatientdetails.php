<?php
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];

if (isset($_POST['appointID'])) {
    $appointID = $_POST['appointID'];

    $query = "SELECT 
                a.appoint_id, a.appoint_register_id, a.patient_name, a.gender, a.age, a.mobile_number, 
                a.appoint_date, a.start_time, a.end_time, a.amount_method, a.amount,
                a.doctor_fee, d.doctor_name, a.patient_email,
                a.temperature, a.diastolic, a.systolic, a.glucose_level
            FROM appointment_online a 
            JOIN doctors d ON a.doctor_name = d.doc_id 
            WHERE a.appoint_id = ? AND a.appoint_status = '1'

            UNION 

            SELECT 
                a.appoint_id, a.appoint_register_id, a.patient_name, a.gender, a.age, a.mobile_number, 
                a.appoint_date, a.start_time, a.end_time, a.amount_method, a.amount,
                a.doctor_fee, d.doctor_name, a.patient_email,
                a.temperature, a.diastolic, a.systolic, a.glucose_level
            FROM appointment_existing a 
            JOIN doctors d ON a.doctor_name = d.doc_id 
            WHERE a.appoint_id = ? AND a.appoint_status = '1'";

    $stmt = $conn->prepare($query);
    $stmt->bind_param("ii", $appointID, $appointID);
    $stmt->execute();
    $result = $stmt->get_result();
    

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
       
        $vitalsQuery = "SELECT * FROM vitals WHERE appointment_id = ?";
        $vitalsStmt = $conn->prepare($vitalsQuery);
        $vitalsStmt->bind_param("s", $row['appoint_register_id']);
        $vitalsStmt->execute();
        $vitalsResult = $vitalsStmt->get_result();
        $hasVitals = $vitalsResult->num_rows > 0;
        $vitalsData = $vitalsResult->fetch_assoc();
        ?>
        <div class="card">
            <div class="card-header">
                <h4>Patient Details:</h4>
            </div>
            <div class="card-body table-responsive" >
                <table class="table table-borderless" >
                    <tbody>
                        <tr>
                            <th>Name</th><td>:</td><td><?php echo htmlspecialchars($row['patient_name']); ?></td>
                            <th>Doctor Name</th><td>:</td><td><?php echo htmlspecialchars($row['doctor_name']); ?></td>
                            <th>Appointment Date</th><td>:</td><td><?php echo htmlspecialchars($row['appoint_date']); ?></td>
                        </tr>
                        <tr>
                            <th>Gender</th><td>:</td><td><?php echo htmlspecialchars($row['gender']); ?></td>
                            <th>Temperature</th><td>:</td><td><?php echo htmlspecialchars($row['temperature']); ?></td>
                            <th>Time</th><td>:</td><td><?php echo htmlspecialchars($row['start_time']); ?> - <?php echo htmlspecialchars($row['end_time']); ?></td>
                        </tr>
                        <tr>
                            <th>Age</th><td>:</td><td><?php echo htmlspecialchars($row['age']); ?></td>
                            <th>Diastolic</th><td>:</td><td><?php echo htmlspecialchars($row['diastolic']); ?></td>
                            <th>Payment Method</th><td>:</td><td><?php echo htmlspecialchars($row['amount_method']); ?></td>                            
                        </tr>
                        <tr>
                            <th>Mobile</th><td>:</td><td><?php echo htmlspecialchars($row['mobile_number']); ?></td>
                            <th>Systolic</th><td>:</td><td><?php echo htmlspecialchars($row['systolic']); ?></td>
                            <th>Fee</th><td>:</td><td><?php echo htmlspecialchars($row['doctor_fee']); ?></td>                            
                        </tr>
                        <tr>
                            <th>Email</th><td>:</td><td><?php echo htmlspecialchars($row['patient_email']); ?></td>
                            <th>Glucose Level</th><td>:</td><td><?php echo htmlspecialchars($row['glucose_level']); ?></td>                            
                            <th>Amount</th><td>:</td><td><?php echo htmlspecialchars($row['amount']); ?></td>
                        </tr>
                    </tbody>
                </table>

                <?php if ($hasVitals){ 
                    $overview = htmlspecialchars($vitalsData['Overviewofpatient']);
                ?>
                    <div class="card-header ">
                        <h4>Vitals:</h4>
                    </div>
                    <div class="card-body py-0 shadow-none">
                        <table class="table table-borderless" >
                            <tbody>
                                <tr>
                                    <th>BP // (mmHg)</th><td>:</td><td><?php echo htmlspecialchars($vitalsData['BPsit']); ?></td>
                                    <th>GRBS (mg/dL)</th><td>:</td><td><?php echo htmlspecialchars($vitalsData['GRBS']); ?></td>
                                    <th>Blood Group</th><td>:</td><td><?php echo htmlspecialchars($vitalsData['bloodgroup']); ?></td>
                                </tr>
                                <tr>
                                    <th>BP (Pediatric) (mmHg)</th><td>:</td><td><?php echo htmlspecialchars($vitalsData['BPstand']); ?></td>
                                    <th>Heart Rate (min)</th><td>:</td><td><?php echo htmlspecialchars($vitalsData['heartrate']); ?></td>
                                    <th>CPAP</th><td>:</td><td><?php echo htmlspecialchars($vitalsData['CPAP']); ?> - <?php echo htmlspecialchars($vitalsData['end_time']); ?></td>
                                </tr>
                                <tr>
                                    <th>Weight (Kg)</th><td>:</td><td><?php echo htmlspecialchars($vitalsData['weight']); ?></td>
                                    <th>Temp (°F)</th><td>:</td><td><?php echo htmlspecialchars($vitalsData['temperature']); ?></td>
                                    <th>HFNC</th><td>:</td><td><?php echo htmlspecialchars($vitalsData['HFNC']); ?></td>                            
                                </tr>
                                <tr>
                                    <th>Height (cm)</th><td>:</td><td><?php echo htmlspecialchars($vitalsData['height']); ?></td>
                                    <th>Resp (min)</th><td>:</td><td><?php echo htmlspecialchars($vitalsData['resp']); ?></td>
                                    <th>VO2</th><td>:</td><td><?php echo htmlspecialchars($vitalsData['VO2']); ?></td>                            
                                </tr>
                                <tr>
                                    <th>SP02 (%) (on Room Air)</th><td>:</td><td><?php echo htmlspecialchars($vitalsData['sp02percent']); ?></td>                            
                                    <th>BMI Value</th><td>:</td><td><?php echo htmlspecialchars($vitalsData['BMIvalue']); ?></td>
                                    <th>Over-View of Patient</th><td>:</td><td><?php echo strlen($overview) > 5 ? substr($overview, 0, 5) . '...' : $overview; ?></td>
                                </tr>
                                
                            </tbody>
                        </table>
                    </div>
                <?php } ?>
            </div>

            <div class="card-footer text-end">
            <?php if ($hasVitals){ ?>
                <button type="button" class="btn btn-primary edit-vital" 
                    data-vital='<?= json_encode($vitalsData) ?>'>
                    Update Vitals
                </button>
            <?php }else{ ?>
                <button type="button" class="btn btn-primary add-vitals-btn" 
                    data-bs-toggle="modal"
                    data-appointId="<?php echo $row['appoint_register_id']; ?>"
                    data-bs-target="#addVitalsModal">
                    Add Vitals
                </button>
            <?php } ?>
                
            </div>
            
        </div>        
        <?php
        $vitalsStmt->close();
    } else {
        echo "<p class='text-danger'>No patient details found.</p>";
    }

    $stmt->close();
} else {
    echo "<p class='text-danger'>Invalid request.</p>";
}
?>
