<?php

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

include "config.php";

$user_id = $_POST['user_id'] ?? "";
$word = $_POST['word'] ?? "";
$meaning = $_POST['meaning'] ?? "";
$example = $_POST['example'] ?? "";

if($user_id == "" || $word == ""){
    echo json_encode([
        "status"=>false,
        "message"=>"Data tidak lengkap"
    ]);
    exit;
}

$sql = mysqli_query($conn,
"INSERT INTO favorites(user_id,word,meaning,example)
VALUES('$user_id','$word','$meaning','$example')");

if($sql){

    echo json_encode([
        "status"=>true,
        "message"=>"Favorite berhasil disimpan"
    ]);

}else{

    echo json_encode([
        "status"=>false,
        "message"=>"Gagal menyimpan favorite"
    ]);

}

?>