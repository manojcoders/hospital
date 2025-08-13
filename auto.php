<?php

require_once('config/config.php');
 
// Get search term 
$searchTerm = $_GET['term']; 
 
// Fetch matched data from the database 
$query = mysqli_query($conn,"SELECT * FROM menus WHERE menu_name LIKE '%".$searchTerm."%' AND status='1' ORDER BY menu_name ASC") or die(mysqli_error($conn)); 
 
// Generate array with skills data 
$skillData = array(); 
if($query->num_rows > 0){ 
    while($row = $query->fetch_assoc()){ 
        $data['id'] = $row['menu_id']; 
        $data['value'] = $row['menu_name']; 
        array_push($skillData, $data); 
    } 
} 
 
// Return results as json encoded array 
echo json_encode($skillData);
?>