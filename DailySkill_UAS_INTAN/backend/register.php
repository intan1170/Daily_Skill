<?php

header("Content-Type: application/json");
include "config.php";

$fullname = $_POST['fullname'];
$email = $_POST['email'];
$password = $_POST['password'];

$cek = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");

if(mysqli_num_rows($cek) > 0){

    echo json_encode([
        "status"=>false,
        "message"=>"Email sudah digunakan"
    ]);

}else{

    mysqli_query($conn,"INSERT INTO users(fullname,email,password)
    VALUES('$fullname','$email','$password')");

    echo json_encode([
        "status"=>true,
        "message"=>"Registrasi berhasil"
    ]);

}

?>