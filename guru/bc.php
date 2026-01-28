<?php
$connect = mysqli_connect("localhost", "root", "", "11pplg25");


$NIP = $_POST["NIP"];
$NAMA = $_POST["NAMA"];
$MAPEL = $_POST["MAPEL"];
$EMAIL = $_POST["EMAIL"];
$NO_HP = $_POST["NO_HP"];
$GAMBAR = $_FILES["GAMBAR"];

$GAMBAR = $GAMBAR["name"];
$tmp = $_FILES["GAMBAR"]["tmp_name"];

$folder = "uploads/";

if (move_uploaded_file($tmp, $folder . $GAMBAR)) {

    $query = $connect->query("INSERT INTO guru VALUES (NULL, '$NIP', '$NAMA', '$MAPEL', '$EMAIL', '$NO_HP', '$GAMBAR')");

    if ($query) {
        header("Location: guru.php");
        exit();
    } else {
        echo "Gagal menyimpan ke database: " . mysqli_error($connect);
    }
} else {
    echo "Gagal mengupload.";
}
