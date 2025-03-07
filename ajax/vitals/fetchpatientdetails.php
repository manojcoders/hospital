<?php
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];

if (isset($_POST['appointID'])) {
    $appointID = $_POST['appointID'];

    $query = "SELECT 
                a.*, 
                d.doctor_name
              FROM appointment_online a 
              JOIN doctors d ON a.doctor_name = d.doc_id 
              WHERE a.appoint_id = ? AND a.appoint_status = '1'
              
              UNION 
              
              SELECT 
                a.*, 
                d.doctor_name
              FROM appointment_existing a 
              JOIN doctors d ON a.doctor_name = d.doc_id 
              WHERE a.appoint_id = ? AND a.appoint_status = '1'";

    $stmt = $conn->prepare($query);
    $stmt->bind_param("ii", $appointID, $appointID);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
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
            </div>

            <div class="card-footer text-end">
                <button type="button" class="btn btn-primary add-vitals-btn" 
                    data-bs-toggle="modal"
                    data-appointId="<?php echo $row['appoint_register_id']; ?>"
                    data-bs-target="#addVitalsModal">
                    Add Vitals
                </button>
            </div>
            
        </div>        
        <?php
    } else {
        echo "<p class='text-danger'>No patient details found.</p>";
    }

    $stmt->close();
} else {
    echo "<p class='text-danger'>Invalid request.</p>";
}
?>
