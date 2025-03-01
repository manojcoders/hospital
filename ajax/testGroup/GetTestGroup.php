<?php
require_once("../../config/functions.php");

    $SessionUserId = $_SESSION['security_id'];
    $SessionRoleId = $_SESSION['role_id'];
    $SessionOrgId = $_SESSION['org_id'];
?>
<table class="table" id="tableExport1" style="width:100%;">
    <thead class="text-center">
        <tr>
            <th> S.No </th>
            <?php
                if($SessionUserId=="1"){
            ?>
            <th> Organization Name </th>
            <?php
                }
            ?>
            <th> Package Name </th>
            <th> Test Name </th>
            <th> Price </th>
            <th> Action </th>
        </tr>
    </thead>
    <tbody class="text-center">
        <?php
        if($SessionUserId == "1" && $SessionRoleId=="1"){
            $getAdminTestGroup = mysqli_query($conn, "SELECT * FROM test_group WHERE status='1' ORDER BY test_group_id  DESC") or die(mysqli_error($conn));
        } else{
            $getAdminTestGroup = mysqli_query($conn, "SELECT * FROM test_group WHERE status='1' AND org_id='$SessionOrgId' ORDER BY test_group_id  DESC") or die(mysqli_error($conn));
        }

        $i = 1;
        while($resAdminTestGroup = mysqli_fetch_object($getAdminTestGroup)){
            $test_name = $resAdminTestGroup->test_id;
            $ids = explode(',', $test_name);
            $test_id = array_map(function($id) use ($conn) {
                return mysqli_real_escape_string($conn, trim($id));
            }, $ids);
            $ids_str = implode(',', $test_id);
            $sql = "SELECT test_name FROM tests WHERE test_id IN ($ids_str)";
            $testData = mysqli_query($conn, $sql) or die(mysqli_error($conn));
            $GetTest = array();
            while ($res1 = mysqli_fetch_object($testData)) {
                $test_name = $res1->test_name;
                $GetTest[] = $test_name;
            }
            $all_test_names = implode(', ', $GetTest);
        ?>
        <tr>
            <td> <?=$i++;?> </td>
            <?php
                if($SessionUserId=="1"){
            ?>
            <td> <?=getUserNameByOrgId($conn, $resAdminTestGroup->org_id)?> </td>
            <?php
                }
            ?>
            <td> <?=$resAdminTestGroup->test_group_name?> </td>
            <td><?php echo $all_test_names;?></td>
            <td><?php echo $resAdminTestGroup->test_group_price?></td>
            <td class="text-center">
                <ul class="navbar-nav">
                    <li class="dropdown">
                        <a href="#" data-bs-toggle="dropdown" class="nav-link" style="color:black">
                            <i class="fa fa-ellipsis-v"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-left">
                            <a href="#" class="dropdown-item has-icon" onclick='editTestGroup(`<?=$resAdminTestGroup->test_group_id?>`, `<?=$resAdminTestGroup->test_group_name ?>`, `<?=$resAdminTestGroup->test_id?>`, `<?=$resAdminTestGroup->test_group_price ?>`, `<?=$resAdminTestGroup->org_id?>`)'> <i class="fa fa-edit"></i> Update</a>
                            <a class="dropdown-item has-icon" style="cursor:pointer;" onclick="deleteTestGroup('<?=$resAdminTestGroup->test_group_id?>', '<?=$resAdminTestGroup->test_group_name ?>')"> <i class="fa fa-trash"></i> Delete</a>
                        </div>
                    </li>
                </ul>
            </td>
        </tr>
        <?php } ?>
    </tbody>                            
</table>





