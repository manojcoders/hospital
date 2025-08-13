<!-- <?php
require_once("../../config/functions.php");

$result=[];
$gettype=mysqli_query($conn, "
select s1_s2,
count(s1_s2) as res,
(select sum(res) as sum from (
  select s1_s2, count(s1_s2) as res from city_user group by s1_s2) city_user) as Sum_RES from city_user  group by s1_s2 WHERE status='1' ") or die(mysqli_error($conn));
while($restype=mysqli_fetch_object($gettype)){
    $result[]=$restype;  
}

echo json_encode($result);
?>


select s1_s2,
count(s1_s2) as res,
(select sum(res) as sum from (
  select s1_s2, count(s1_s2) as res from city_user group by s1_s2) city_user) as Sum_RES from city_user  group by s1_s2 -->