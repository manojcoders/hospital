<?php
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];


$medicine_id = $_POST['medicine_id'];
$org_id = $_post['org_id'];
$type = $_POST['type'];
$medicienename = $_POST['medicienename'];
$scientificname = $_POST['scientificname'];
$dosage = $_POST['dosage'];
$notes = $_POST['notes'];
$organizations = $_POST['organizations'];

$addorgid= "AND org_id='$SessionOrgId'";

if($SessionUserId == "1"){
$addorgid="AND org_id='$organizations'";
}

for($i=0 ;$i< count($medicine_id);$i++){
        if($medicine_id[$i] != "") {
                $getmedicine = mysqli_query($conn,"SELECT scientific_name FROM medicines WHERE status='1' AND scientific_name='$scientificname[$i]' AND medicine_id!='$medicine_id[$i]' $addorgid") or die(mysqli_error($conn));
                $result=mysqli_num_rows($getmedicine);
                if ($result > 0) {     
                        $msg = 3; 
                }else{            
                        if($SessionUserId == "1"){
                                $Updatemedic = mysqli_query($conn, "UPDATE medicines SET medicine_type='$type[$i]',medicine_name='$medicienename[$i]',scientific_name='$scientificname[$i]', dosage='$dosage[$i]', notes='$notes[$i]',modifeid_by='$SessionUserId', org_id='$organizations'  WHERE medicine_id='$medicine_id[$i]'") or die(mysqli_error($conn));
                                if($Updatemedic){
                                        $msg=2;
                                }
                        } else{
                                $Updatemedic = mysqli_query($conn, "UPDATE medicines SET medicine_type='$type[$i]',medicine_name='$medicienename[$i]',scientific_name='$scientificname[$i]', dosage='$dosage[$i]', notes='$notes[$i]',modifeid_by='$SessionUserId',org_id='$SessionOrgId'  WHERE medicine_id='$medicine_id[$i]'") or die(mysqli_error($conn));
                                if($Updatemedic){
                                        $msg=2;
                                }
                        }
                }
        } else{

                        $getmedicine = mysqli_query($conn,"SELECT scientific_name FROM medicines WHERE status='1' AND scientific_name='$scientificname[$i]' AND medicine_id!='$medicine_id[$i]' $addorgid") or die(mysqli_error($conn));

                $result=mysqli_num_rows($getmedicine);  
                if ($result > 0) {
                        $msg = 3; 
                }else{
                        if($SessionUserId == "1"){
                             if($organizations != ""){
                                $Insertmedic = mysqli_query($conn, "INSERT INTO medicines(org_id,medicine_type,medicine_name,scientific_name, dosage,notes,status,created_by,modifeid_by) VALUES ('$organizations','$type[$i]','$medicienename[$i]','$scientificname[$i]', '$dosage[$i]','$notes[$i]', '1', '$SessionUserId', '$SessionUserId')") or die(mysqli_error($conn));
                                if($Insertmedic){
                                $msg=1;
                                }
                             } 
                        } else{
                            if($SessionOrgId != ""){   
                                $Insertmedic = mysqli_query($conn, "INSERT INTO medicines(org_id,medicine_type,medicine_name,scientific_name, dosage,notes,status,created_by,modifeid_by) VALUES ('$SessionOrgId','$type[$i]','$medicienename[$i]','$scientificname[$i]', '$dosage[$i]','$notes[$i]', '1', '$SessionUserId', '$SessionUserId')") or die(mysqli_error($conn));
                                if($Insertmedic){
                                $msg=1;
                                }
                             }
                        }
                }
        }
}

echo $msg;
?>