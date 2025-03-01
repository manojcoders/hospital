
<?php
require_once("../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];

$data = [];


$getFrequency=mysqli_query($conn,"SELECT * FROM frequency WHERE  status='1'");
    while($resFrequency=mysqli_fetch_object($getFrequency)){
        $freq_id = $resFrequency->freq_id;
        $frequency = $resFrequency->freq_name;

        $freq[]=array(
            'freq_id'=> $freq_id,
            'frequency'=> $frequency
        );
}


$getUnits=mysqli_query($conn,"SELECT * FROM units WHERE  status='1'");
    while($resUnits=mysqli_fetch_object($getUnits)){
        $unit_id = $resUnits->unit_id;
        $units = $resUnits->unit_name;

        $unit[]=array(
            'unit_id'=> $unit_id,
            'unit'=> $units
        );
}


$getTimes=mysqli_query($conn,"SELECT * FROM times WHERE  status='1'");
    while($resTimes=mysqli_fetch_object($getTimes)){
        $time_id = $resTimes->time_id;
        $times= $resTimes->time;

        $time[]=array(
            'time_id'=> $time_id,
            'times'=> $times
        );
}

$getIn_take_period=mysqli_query($conn,"SELECT * FROM in_take_period WHERE  status='1'");
    while($resin_take_period=mysqli_fetch_object($getIn_take_period)){
        $intake_id = $resin_take_period->intake_id;
        $in_take_period = $resin_take_period->intake_name;

        $in_take[]=array(
            'intake_id'=> $intake_id,
            'in_take_period'=>$in_take_period
        );

}

$getMedicineType=mysqli_query($conn,"SELECT * FROM madicine_type WHERE  status='1'");
    while($resMedicineType=mysqli_fetch_object($getMedicineType)){
        $type_id = $resMedicineType->type_id;
        $medicine_type = $resMedicineType->type_name;

        $medicine_types[]=array(
            'type_id'=> $type_id,
            'medicine_type'=>$medicine_type
        );

}

$getMedicineName=mysqli_query($conn,"SELECT * FROM medicines WHERE  status='1'");
    while($resMedicineName=mysqli_fetch_object($getMedicineName)){
        $medicine_id = $resMedicineName->medicine_id;
        $medicine_name = $resMedicineName->medicine_name;

        $medicine_names[]=array(
            'medicine_id'=> $medicine_id,
            'medicine_name'=>$medicine_name
        );

}

$getDosage=mysqli_query($conn,"SELECT * FROM dosage WHERE  status='1'");
    while($resDosage=mysqli_fetch_object($getDosage)){
        $dosage_id = $resDosage->dosage_id;
        $dosages = $resDosage->dosages;

        $dosage_name[]=array(
            'dosage_id'=> $dosage_id,
            'dosage'=>$dosages
        );

}

    $data[] = array(
        'medicine_names' => $medicine_names,
        'medicine_types' => $medicine_types,
        'frequency' => $freq,
        'units' => $unit,
        'times' =>$time,
        'in_take_period' =>$in_take,
        'dosages' =>$dosage_name
    );

    $result = array(
        'status' => "success",
        'message' => "Retrieving data for Medicines.",
        'data' =>$data
    );


echo json_encode($result);

?>