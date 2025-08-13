<?php

require_once("../../config/functions.php");
?>
<table class="table" id="tabledoctordateslot1" style="width:100%;">
<thead class="text-center">
    <tr>
        <th>S No</th>
        <th>Doctor Name</th>
        <th>From Date</th>
        <th>To Date</th>
        <th class="action">Action</th>
    </tr>
</thead>
<tbody class="text-center">
    <?php

$getdoctordateslot = mysqli_query($conn, "SELECT * FROM doctor_date_slot WHERE status='1' ORDER BY id DESC") or die(mysqli_error($conn));
$i = 1;



while($resdoctordateslot = mysqli_fetch_object($getdoctordateslot)){
?>

    <tr>
        <td> <?=$i++;?> </td>
        <td> <?=$resdoctordateslot->doctorname?> </td>
        <td> <?=$resdoctordateslot->fromdate?> </td>
        <td> <?=$resdoctordateslot->todate?> </td>
        
    
        
        <td class="text-center">
            <ul class="navbar-nav">
                <li class="dropdown">
                    <a href="#" data-bs-toggle="dropdown" class="nav-link" style="color:black">
                        <i class="fa fa-ellipsis-v"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-left">
                        <a href="#" class="dropdown-item has-icon" style="cursor:pointer;" onclick='editdoctordateslot(`<?=$resdoctordateslot->id?>`,`<?=$resdoctordateslot->doctorname?>`,`<?=$resdoctordateslot->fromdate?>`,`<?=$resdoctordateslot->todate?>`)'> 
                        <i class="fa fa-edit"></i> Update</a>
                        <a class="dropdown-item has-icon" style="cursor:pointer;" onclick="deletedoctordateslot('<?=$resdoctordateslot->id?>', '<?=$resdoctordateslot->doctorname?>')"> <i class="fa fa-trash"></i> Delete</a>
                    </div>
                </li>
            </ul>
        </td>
    </tr>
    <?php } ?>

</tbody>
</table>














