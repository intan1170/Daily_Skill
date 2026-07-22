<?php

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

include "config.php";

$id = $_POST['id'] ?? "";

$sql = mysqli_query($conn,
"DELETE FROM favorites WHERE id='$id'");

if($sql){

    echo json_encode([
        "status"=>true,
        "message"=>"Favorite berhasil dihapus"
    ]);

}else{

    echo json_encode([
        "status"=>false,
        "message"=>"Gagal menghapus"
    ]);

}

?>