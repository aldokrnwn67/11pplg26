<?php
include 'koneksi2.php';
$id = $_GET['id'];
$hapus = "DELETE FROM siswa2 WHERE NISN = $NISN";
$query = mysqli_query($conn,$hapus);
if ($query) {
    echo 'data berhasil di hapus';
} else {
    echo 'maaf data gagal di hapus';
}


?>