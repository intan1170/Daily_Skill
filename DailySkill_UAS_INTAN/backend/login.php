<?php

header("Content-Type: application/json");
include "config.php";

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    echo json_encode([
        "status" => false,
        "message" => "Gunakan metode POST"
    ]);
    exit;
}

$email = $_POST['email'] ?? "";
$password = $_POST['password'];

$sql = mysqli_query($conn, "SELECT * FROM users WHERE email='$email' AND password='$password'");

if (mysqli_num_rows($sql) > 0) {

    $user = mysqli_fetch_assoc($sql);

    echo json_encode([
        "status" => true,
        "message" => "Login berhasil",
        "user" => [
            "id" => $user['id'],
            "fullname" => $user['fullname'],
            "email" => $user['email']
        ]
    ]);

} else {

    echo json_encode([
        "status" => false,
        "message" => "Email atau password salah"
    ]);

}

?>