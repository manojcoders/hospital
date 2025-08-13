<?php

require_once('../../config/functions.php');

$SessionUserId = $_SESSION['security_id'];
    $SessionRoleId = $_SESSION['role_id'];
    $SessionOrgId = $_SESSION['org_id'];

// echo $date;

$getappointment=mysqli_query($conn,"SELECT * FROM appointment_online  WHERE org_id='$SessionOrgId'");
while($resappointment=mysqli_fetch_object($getappointment)){
  $appintunicid=$resappointment->appoint_unicode;

  $getprestription=mysqli_query($conn,"SELECT * FROM prescripition WHERE patient_uid='$resappointment->appoint_unicode' AND org_id='$SessionOrgId'");
  $respres=mysqli_fetch_object($getprestription);

//   echo $respres->prescription_id;
  
  $getpriscriptionmedicines=mysqli_query($conn,"SELECT * FROM prescription_medicines WHERE prescription_id='$respres->prescription_id' AND org_id='$SessionOrgId'");
  while($respresmedic=mysqli_fetch_object($getpriscriptionmedicines)){
      $medicine_name1=$respresmedic->medicine_id;
  }
    $getmedicines=mysqli_query($conn,"SELECT * FROM medicines WHERE medicine_id='$medicine_name1' AND org_id='$SessionOrgId'");

    echo "SELECT * FROM medicines WHERE medicine_id='$respresmedic->medicine_id' AND org_id='$SessionOrgId'";

    while($respresmedic1=mysqli_fetch_object($getmedicines)){
    
      $medicine_name=$respresmedic1->medicine_name;
      $medicine_type=$respresmedic1->medicine_type;
      $dosage=$respresmedic1->dosage;
  
      
  
    }
  // }


  echo $dosage;



?>

<tr>
<td><?php  echo $medicine_name;?></td>
<td><?php echo $medicine_type; ?></td>
<td><?php echo  $dosage ?></td>


</tr>

 <?php $i++;
} 
?>



