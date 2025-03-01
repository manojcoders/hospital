<?php
require_once("../../config/functions.php");
?>

<table class="table" id="tableExport1" style="width:100%;">
    <thead class="text-center">
        <tr>
            <th> S.No </th>
            <th> User Name </th>
            <th> Feedback</th>
            <th> Orgnization </th>
            <th> Action </th>
        </tr>
    </thead>
    <tbody class="text-center">
        <?php
            $i = 1;
            $getfeedback=mysqli_query($conn, "SELECT * FROM support WHERE status='1' ORDER BY support_id DESC") or die(mysqli_error($conn));
            while($resfeedback=mysqli_fetch_object($getfeedback)){
            
        ?>
        <tr>            
            <td> <?= $i++ ;?> </td>
            <td><?=getUserNameById($conn,$resfeedback->created_by)?></td>
            <td><?=$resfeedback->feedback?></td>
            <td><?=getUserNameByOrgId($conn,$resfeedback->org_id)?></td>
            <td class="text-center">
                <ul class="navbar-nav">
                    <li class="dropdown">
                        <a href="#" data-bs-toggle="dropdown" class="nav-link" style="color:black">
                            <i class="fa fa-ellipsis-v"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-left">
                            <a class="dropdown-item has-icon" style="cursor:pointer;" onclick="deletefeedback('<?=$resfeedback->support_id?>', '<?=$resfeedback->feedback ?>')"> <i class="fa fa-trash"></i> Delete</a>
                        </div>
                    </li>
                </ul>
            </td>
        </tr>
            <?php 
            } 
            ?>

    </tbody>                            
</table>





