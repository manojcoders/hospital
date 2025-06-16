<?php
require_once("../../config/functions.php");
session_start();
$SessionUserId = $_SESSION['security_id'];
$SessionOrgId  = $_SESSION['org_id'];
$SessionRoleId = $_SESSION['role_id'];
$showOrgColumn = ($SessionRoleId == "1"); // Show column only for Superadmin

// Only apply org filter if NOT Superadmin
$addorgid = ($SessionRoleId == "1") ? "" : " AND o.org_id='" . mysqli_real_escape_string($conn, $SessionOrgId) . "'";

if ($SessionUserId == "1") {
    $addorgid = " ";
}

$query = "
    SELECT 
        s.*, 
        o.organization_name, 
        d.departmentName,
        st.scheme_type_name,
        rt.room_type_name

    FROM inp_scheme_management s 
    LEFT JOIN organization o ON o.org_id = s.org_id 
    LEFT JOIN department d ON d.dept_id = s.department_id
    LEFT JOIN inp_scheme_type st ON st.scheme_type_id = s.scheme_type 
    LEFT JOIN inp_room_types rt ON rt.room_type_id = s.room_type

    WHERE s.status1 = '1' $addorgid
    ORDER BY s.scheme_management_id DESC
";

$result = mysqli_query($conn, $query);

$i = 1;
while ($row = mysqli_fetch_assoc($result)) {
?>
<tr>
    <td><?= $i++; ?></td>

    <td>


    <button 
    onclick="updateScheme(
        '<?= $row['scheme_management_id']; ?>',
        '<?= $row['org_id']; ?>',
        `<?= htmlspecialchars($row['scheme_name'], ENT_QUOTES); ?>`,
        `<?= htmlspecialchars($row['scheme_type'], ENT_QUOTES); ?>`,
        `<?= htmlspecialchars($row['room_type'], ENT_QUOTES); ?>`,  
        '<?= $row['department_id']; ?>',
        `<?= htmlspecialchars($row['description'], ENT_QUOTES); ?>`,
        '<?= $row['is_department_eligible']; ?>',
        '<?= $row['approved_amount']; ?>',
        '<?= $row['issue_date']; ?>'
    )"
           
            
    
   class="btn btn-sm" 
    title="Edit" 
    style="background: none; border: none; padding: 0; color: #4F46E5;">
    <i class="fa fa-edit fa-lg"></i>
</button>

        <button 
            onclick="deleteScheme('<?= $row['scheme_management_id']; ?>')" 
    class="btn btn-sm" 
    title="Delete" 
    style="background: none; border: none; padding: 0;">
    <i class="fa fa-trash fa-lg" style="color: #EF4444;"></i>
    
    


    
        </button>

        
    </td>
   <?php if ($showOrgColumn) { ?>
        <td><?= htmlspecialchars($row['organization_name']); ?></td>
    <?php } ?>
    <td><?= htmlspecialchars($row['scheme_name']); ?></td>
    <td><?= htmlspecialchars($row['scheme_type_name']); ?></td>
    <td><?= htmlspecialchars($row['departmentName']); ?></td>
    <td><?= nl2br(htmlspecialchars($row['description'])); ?></td>
    <td><?= ($row['is_department_eligible'] === 'Yes') ? 'Yes' : 'No'; ?></td>
    <td><?= htmlspecialchars($row['room_type_name']); ?></td> <!-- New column -->
    <td>₹<?= number_format((float)$row['approved_amount']); ?></td>
    <td><?= htmlspecialchars($row['issue_date']); ?></td>
    
</tr>
<?php
}
?>