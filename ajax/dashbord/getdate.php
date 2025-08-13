<?php 

require_once('../../config/functions.php');

$SessionUserId = $_SESSION['security_id'];
    $SessionRoleId = $_SESSION['role_id'];
    $SessionOrgId = $_SESSION['org_id'];

$date=$_POST["appoint_date"];
// echo $date;

// $getdate=mysqli_query($conn,"SELECT * FROM appointment_online  WHERE appoint_date='$date' ORDER BY appoint_id ASC");

// $query= "";

$adminQry = " AND org_id='$SessionOrgId'";
if ($SessionUserId == "1") {
  $adminQry = "";
}

$FinalData = [];

$qryOnline = mysqli_query($conn, "SELECT patient_name, appoint_unicode, visitor_status, appoint_register_id, doctor_name, org_id,appoint_id FROM appointment_online WHERE appoint_status='1' AND appoint_date='$date' $adminQry") or die(mysqli_error($conn));
while ($resOnline = mysqli_fetch_object($qryOnline)) {
  $FinalData[] = $resOnline;
}

$qryExisting = mysqli_query($conn, "SELECT patient_name, appoint_unicode, visitor_status, appoint_register_id, doctor_name, org_id ,appoint_id FROM appointment_existing WHERE appoint_status='1' AND appoint_date='$date' $adminQry") or die(mysqli_error($conn));
while ($resExisting = mysqli_fetch_object($qryExisting)) {
  $FinalData[] = $resExisting;
}

$statusOrder = [
  1 => 0,   
  2 => 1,   
  0 => 2    
];

usort($FinalData, function($a, $b) use ($statusOrder) {
  return $statusOrder[$a->visitor_status] - $statusOrder[$b->visitor_status];
});

echo json_encode($FinalData);

if(count($FinalData) == 0){

// echo' <div>No Appointments found </div>';
echo '<tr>
<td></td> 
<td>No Appointments found </td>
<td></td>
</tr>';
 
}else{

// $getappointment=mysqli_query($conn,$query);
for ($i=0; $i < count($FinalData); $i++) { 
  $resappointment = $FinalData[$i];
  $appointment_name = $resappointment->patient_name;
  $appintunicid = $resappointment->appoint_unicode;
  $status = $resappointment->visitor_status;
  $visitor_status = $resappointment->visitor_status;
  $appointRegisterId = $resappointment->appoint_register_id;
  $orgid=$resappointment->org_id;
  $appointid= $resappointment->appoint_id;

  $getdoctime = mysqli_query($conn, "SELECT * FROM doctors_time_slot WHERE status='1' AND doctors_time_id='$resappointment->doctor_name' $adminQry");
  $restime=mysqli_fetch_object($getdoctime);

  $getdoc = mysqli_query($conn, "SELECT * FROM doctors WHERE status='1' AND doc_id='$resappointment->doctor_name' $adminQry");
  $resdoc1=mysqli_fetch_object($getdoc);
  $doctor_name=$resdoc1->doctor_name;
  

  $bgColor = "";
  $textColor = "";

  if ($visitor_status == 1) {
  $bgColor = "orange";
  $textColor = "white";
  $visitor_status = "Pending";

  } elseif ($visitor_status == 2) {
  $bgColor = "#6777EF";
  $textColor = "white";
  $visitor_status = "Active";
  } elseif ($visitor_status == 0) {
  $bgColor = "green"; // Replace with the actual color value
  $textColor = "#ffff"; // Replace with the actual color value
  $visitor_status = "Completed";
  }
  // Apply the style to the row based on the visitor status
  $style = "background-color: $bgColor; color: $textColor;";

?>

  <tr class="clickable-row" data-appoint-register-id="<?php echo $appointRegisterId;?>" data-org-id="<?php echo $orgid;?>" data-appoint-id="<?php echo $appointid;?>">
    <td>
      <h6 class="mb-0 font-13"><?php echo $appointment_name; ?></h6>
      <p class="m-0 font-12"> Assigned to<span class="col-green font-weight-bold"> <?php echo $doctor_name?></span> </p>
    </td>
    <td><?php  echo $appintunicid;?></td>
    <td class="align-middle" style="padding-top: 15px">
      <p class="text-center" style="<?= $style ?>;border-radius: 30px;cursor: pointer"><?php echo "$visitor_status"?></p>
    </td>
  </tr>

 <?php
  } 
}
?>
