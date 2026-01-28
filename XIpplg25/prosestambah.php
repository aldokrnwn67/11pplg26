<?php
$connect = mysqli_connect("localhost", "root", "", "11pplg25");


$NISN = $_POST["NISN"];
$NAMA = $_POST["NAMA"];
$JURUSAN = $_POST["JURUSAN"];
$EMAIL = $_POST["EMAIL"];


$gambar = $_FILES["gambar"]["name"];
$tmp = $_FILES["gambar"]["tmp_name"];


$folder = "uploads/";


if (move_uploaded_file($tmp, $folder . $gambar)) {

    $query = $connect->query("INSERT INTO siswa2 VALUES (NULL, '$NISN', '$NAMA', '$EMAIL', '$JURUSAN', '$gambar')");

    if ($query) {
        header("Location: inde.php");
        exit(); 
    } else {
        echo "Gagal menyimpan ke database: " . mysqli_error($connect);
    }
} else {
    echo "Gagal mengupload gambar.";
}
?>
