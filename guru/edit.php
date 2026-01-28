<?php
$koneksi = mysqli_connect("localhost", "root", "", "11pplg25");

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = mysqli_query($koneksi, "SELECT * FROM guru WHERE id = $id");
    $data = mysqli_fetch_assoc($query);
} else {
    echo "<script>alert('ID tidak ditemukan'); window.location.href='guru.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Edit Guru</title>
    <style>
        body {
            background-color: #f4f6f9;
            font-family: Arial, sans-serif;
            padding: 20px;
        }

        .form-box {
            background: white;
            padding: 25px;
            border-radius: 8px;
            width: 350px;
            margin: auto;
            box-shadow: 0px 0px 15px rgba(0, 0, 0, 0.1);
        }

        input,
        label,
        button {
            display: block;
            width: 100%;
            margin-bottom: 10px;
        }

        input[type="submit"] {
            background-color: #4e54c8;
            color: white;
            border: none;
            padding: 10px;
            border-radius: 6px;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            background-color: #3b3fc4;
        }
    </style>
</head>

<body>
    <div class="form-box">
        <h2>Edit Data Guru</h2>
        <form action="" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?= $data['id'] ?>">

            <label>NIP</label>
            <input type="number" name="NIP" value="<?= $data['NIP'] ?>">

            <label>Nama</label>
            <input type="text" name="NAMA" value="<?= $data['NAMA'] ?>">

            <label>Mapel</label>
            <input type="text" name="MAPEL" value="<?= $data['MAPEL'] ?>">

            <label>Email</label>
            <input type="email" name="EMAIL" value="<?= $data['EMAIL'] ?>">

            <label>No HP</label>
            <input type="number" name="NO_HP" value="<?= $data['NO_HP'] ?>">

            <label>Gambar Lama</label>
            <img src="uploads/<?= $data['GAMBAR'] ?>" width="100" alt=""><br>

            <label>Ganti Gambar (opsional)</label>
            <input type="file" name="GAMBAR">

            <input type="submit" name="submit" value="Update">
        </form>
    </div>
</body>

</html>

<?php
// Proses update
if (isset($_POST["submit"])) {
    $id = $_POST["id"];
    $NIP = $_POST["NIP"];
    $NAMA = $_POST["NAMA"];
    $MAPEL = $_POST["MAPEL"];
    $EMAIL = $_POST["EMAIL"];
    $NO_HP = $_POST["NO_HP"];

    // Cek apakah user upload gambar baru
    if ($_FILES['GAMBAR']['name'] != "") {
        // Ambil gambar lama
        $getOld = mysqli_query($koneksi, "SELECT GAMBAR FROM guru WHERE id = $id");
        $old = mysqli_fetch_assoc($getOld)['GAMBAR'];

        // Hapus gambar lama
        if (file_exists("uploads/" . $old)) {
            unlink("uploads/" . $old);
        }

        // Upload gambar baru
        $gambarBaru = $_FILES['GAMBAR']['name'];
        $tmp = $_FILES['GAMBAR']['tmp_name'];
        move_uploaded_file($tmp, "uploads/" . $gambarBaru);

        $update = mysqli_query($koneksi, "UPDATE guru SET 
            NIP='$NIP', 
            NAMA='$NAMA', 
            MAPEL='$MAPEL', 
            EMAIL='$EMAIL', 
            NO_HP='$NO_HP', 
            GAMBAR='$gambarBaru' 
            WHERE id = $id");
    } else {
        // Tanpa ubah gambar
        $update = mysqli_query($koneksi, "UPDATE guru SET 
            NIP='$NIP', 
            NAMA='$NAMA', 
            MAPEL='$MAPEL', 
            EMAIL='$EMAIL', 
            NO_HP='$NO_HP' 
            WHERE id = $id");
    }

    if ($update) {
        echo "<script>alert('Data berhasil diperbarui'); window.location.href='guru.php';</script>";
    } else {
        echo "<script>alert('Gagal memperbarui data');</script>";
    }
}
?>