<?php
$koneksi = mysqli_connect("localhost", "root", "", "11pplg25");

if (isset($_GET["id"])) {
    $id = $_GET["id"];

    // Ambil nama file gambar untuk menghapus dari folder
    $getGambar = mysqli_query($koneksi, "SELECT GAMBAR FROM guru WHERE id = $id");
    $data = mysqli_fetch_assoc($getGambar);
    $gambar = $data['GAMBAR'];

    // Hapus file gambar dari folder
    if (file_exists("uploads/" . $gambar)) {
        unlink("uploads/" . $gambar);
    }

    // Hapus data dari database
    $hapus = mysqli_query($koneksi, "DELETE FROM guru WHERE id = $id");

    if ($hapus) {
        echo "<script>alert('Data berhasil dihapus'); window.location.href='guru.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus data'); window.location.href='guru.php';</script>";
    }
} else {
    echo "<script>alert('ID tidak ditemukan'); window.location.href='guru.php';</script>";
}
