<?php

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

include "config.php";

$user_id = $_GET['user_id'] ?? "";

$result = mysqli_query($conn,
"SELECT * FROM favorites WHERE user_id='$user_id' ORDER BY id DESC");

$data = [];

while($row = mysqli_fetch_assoc($result)){
    $data[] = $row;
}

echo json_encode($data);

?>