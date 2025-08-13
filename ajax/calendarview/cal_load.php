<?php

//load.php

$connect = new PDO('mysql:host=localhost;dbname=health', 'root', '');

$data = array();

$query = "SELECT * FROM events ORDER BY event_id";

$statement = $connect->prepare($query);

$statement->execute();

$result = $statement->fetchAll();

foreach($result as $row)
{
 $data[] = array(
  'event_id'   => $row["event_id"],
  'title'   => $row["title"],
  'start'   => $row["start_event"],
  'end'   => $row["end_event"]
 );
}

echo json_encode($data);

?>