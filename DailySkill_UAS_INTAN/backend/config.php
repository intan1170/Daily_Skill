<?php

$host = "sql201.infinityfree.com";
$user = "if0_41674144";
$pass = "intansistem123";
$db   = "if0_41674144_daily_skill";

$conn = mysqli_connect($host,$user,$pass,$db);

if(!$conn){
    die("Koneksi database gagal");
}

?>