<?php
$koneksi = mysqli_connect("localhost", "root", "", "11pplg25");

if (isset($_GET["NISN"])) {
    $NISN = $_GET["NISN"];

    // Ambil nama file gambar untuk menghapus dari folder
    $getGambar = mysqli_query($koneksi, "SELECT GAMBAR FROM siswa2 WHERE NISN = $NISN");
    $data = mysqli_fetch_assoc($getGambar);
    $gambar = $data['GAMBAR'];

    // Hapus file gambar dari folder
    if (file_exists("uploads/" . $gambar)) {
        unlink("uploads/" . $gambar);
    }

    // Hapus data dari database
    $hapus = mysqli_query($koneksi, "DELETE FROM siswa2 WHERE NISN = $NISN");

    if ($hapus) {
        echo "<script>alert('Data berhasil dihapus'); window.location.href='inde.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus data'); window.location.href='inde.php';</script>";
    }
} else {
    echo "<script>alert('NISN tidak ditemukan'); window.location.href='inde.php';</script>";
}
