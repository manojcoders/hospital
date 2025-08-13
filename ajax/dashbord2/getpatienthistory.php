<?php

require_once('../../config/functions.php');


$SessionUserId = $_SESSION['security_id'];
    $SessionRoleId = $_SESSION['role_id'];
    $SessionOrgId = $_SESSION['org_id'];


$getAppointment=mysqli_query($conn,"SELECT * FROM appointment_online  WHERE appoint_status='1' AND  org_id='$SessionOrgId' ORDER BY appoint_date DESC");
while($resAppointment=mysqli_fetch_object($getAppointment)){
  $appointment_name=$resAppointment->patient_name;
  $AppointUId=$resAppointment->appoint_unicode;
  $AppointDate=$resAppointment->appoint_date;
 
  $getDoctor=mysqli_query($conn,"SELECT * FROM doctors WHERE status='1' AND doc_id='$resAppointment->doctor_name' AND org_id='$SessionOrgId'");
  $resDoctor=mysqli_fetch_object($getDoctor);
  $doctor_name=$resDoctor->doctor_name;


$special_ids = $resDoctor->doctor_specialization;

$special_id_array = array_map('intval', explode(',', $special_ids));

$special_id_string = "'" . implode("','", $special_id_array) . "'";


$query = "SELECT * FROM specialtis WHERE specialtis_id IN ($special_id_string)";
$getSpecials = mysqli_query($conn, $query) or die(mysqli_error($conn));

$specialtiesNames = array(); 

if (mysqli_num_rows($getSpecials) > 0) {
    while ($res6 = mysqli_fetch_object($getSpecials)) {
        $specialtiesNames[] = $res6->specialtisname; 
    }

    $specialtiesNames_string = implode(', ', $specialtiesNames);

    echo $specialtiesNames_string;
} else {
    echo "No specialties found."; 
}
?>
<?php
if($doctor_name !=""){

?>
    <tr>
    <td><?php  echo $AppointUId;?></td>
    <td><?php echo $doctor_name; ?></td>
    <td><?php echo  $specialtiesNames_string; ?></td>
    <td><?php echo  $AppointDate ?></td>

    </tr>

 <?php $i++;
} else{
?>
    <tr>
    <td></td>
    <td></td>
    <td></td>
    <td></td>

    </tr>

<?php
      }
} 
?>



