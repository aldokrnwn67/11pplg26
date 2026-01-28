<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "11pplg25";

$conn = mysqli_connect ($host, $user, $pass, $db);

if (!$conn) {
    echo "Maaf, koneksi gagal.";
}


?>