
<?php

//delete.php

if(isset($_POST["event_id"]))
{
 $connect = new PDO('mysql:host=localhost;dbname=health', 'root', '');
 $query = "
 DELETE from events WHERE event_id=:event_id
 ";
 $statement = $connect->prepare($query);
 $statement->execute(
  array(
   ':event_id' => $_POST['event_id']
  )
 );
}

?>