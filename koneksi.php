<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "review_film";

$conn = mysqli_connect($host, $user, $pass, $db);

if(!$conn){
    //jika koneksi gagal
    die("koneksi gagal!: ". mysqli_connect_error());
}
?>