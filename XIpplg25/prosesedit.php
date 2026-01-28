<?php
$koneksi = mysqli_connect("localhost", "root", "", "11pplg25");

// Pastikan parameter NISN dikirim melalui URL
if (isset($_GET['NISN'])) {
    $NISN = $_GET['NISN']; // gunakan nama variabel yang sama
    $query = mysqli_query($koneksi, "SELECT * FROM siswa2 WHERE NISN = '$NISN'");

    if (mysqli_num_rows($query) > 0) {
        $data = mysqli_fetch_assoc($query);
    } else {
        echo "<script>alert('Data tidak ditemukan'); window.location.href='inde.php';</script>";
        exit;
    }
} else {
    echo "<script>alert('ID tidak ditemukan'); window.location.href='inde.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Edit Siswa</title>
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
        <h2>Edit Data Siswa</h2>
        <form action="" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?= $data['id'] ?>">

            <label>NISN</label>
            <input type="number" name="NISN" value="<?= $data['NISN'] ?>" readonly>

            <label>NAMA</label>
            <input type="text" name="NAMA" value="<?= $data['NAMA'] ?>">

            <label>EMAIL</label>
            <input type="text" name="EMAIL" value="<?= $data['EMAIL'] ?>">

            <label>JURUSAN</label>
            <input type="text" name="JURUSAN" value="<?= $data['JURUSAN'] ?>">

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
    $NISN = $_POST["NISN"];
    $NAMA = $_POST["NAMA"];
    $EMAIL = $_POST["EMAIL"];
    $JURUSAN = $_POST["JURUSAN"];

    // Jika user upload gambar baru
    if (!empty($_FILES['GAMBAR']['name'])) {
        // Ambil gambar lama
        $getOld = mysqli_query($koneksi, "SELECT GAMBAR FROM siswa2 WHERE NISN = '$NISN'");
        $old = mysqli_fetch_assoc($getOld)['GAMBAR'];

        // Hapus gambar lama
        if (file_exists("uploads/" . $old)) {
            unlink("uploads/" . $old);
        }

        // Validasi upload gambar baru
        $namaFile = $_FILES['GAMBAR']['name'];
        $ukuranFile = $_FILES['GAMBAR']['size'];
        $tmp = $_FILES['GAMBAR']['tmp_name'];
        $ekstensiValid = ['jpg', 'jpeg', 'png', 'webp'];
        $ekstensiFile = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));

        if (!in_array($ekstensiFile, $ekstensiValid)) {
            echo "<script>alert('File yang diupload bukan gambar!');</script>";
            exit;
        }

        if ($ukuranFile > 2097152) {
            echo "<script>alert('Ukuran gambar maksimal 2MB');</script>";
            exit;
        }

        $namaBaru = uniqid() . '.' . $ekstensiFile;
        move_uploaded_file($tmp, 'uploads/' . $namaBaru);

        // Update data termasuk gambar baru
        $update = mysqli_query($koneksi, "UPDATE siswa2 SET 
            NAMA='$NAMA', 
            EMAIL='$EMAIL', 
            JURUSAN='$JURUSAN',  
            GAMBAR='$namaBaru' 
            WHERE NISN = '$NISN'");
    } else {
        // Update tanpa ubah gambar
        $update = mysqli_query($koneksi, "UPDATE siswa2 SET 
            NAMA='$NAMA', 
            EMAIL='$EMAIL', 
            JURUSAN='$JURUSAN'
            WHERE NISN = '$NISN'");
    }

    if ($update) {
        echo "<script>alert('Data berhasil diperbarui'); window.location.href='inde.php';</script>";
    } else {
        echo "<script>alert('Gagal memperbarui data');</script>";
    }
}
?>