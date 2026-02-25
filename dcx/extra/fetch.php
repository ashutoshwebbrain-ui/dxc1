<?php
require "db.php";

$query= "select i.name, s.month,s.revenue from industry_stats s join industry i  on i.id = s.industry_id order by s.month";

$result = $conn->query($query);
// we make emprty array
$data =[];
while ($row= $result->fetch(PDO::FETCH_ASSOC)){
    $data[]=$row;
}
echo json_encode($data);