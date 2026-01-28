<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "11pplg25";

$conn = new mysqli($host, $user, $pass, $db);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Jika form dikirim
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nisn     = $conn->real_escape_string($_POST["NISN"]);
    $nama     = $conn->real_escape_string($_POST["NAMA"]);
    $email    = $conn->real_escape_string($_POST["EMAIL"]);
    $jurusan  = $conn->real_escape_string($_POST["JURUSAN"]);

    // Upload gambar (jika ada)
    $gambar = null;
    if (!empty($_FILES["GAMBAR"]["name"])) {
        $targetDir = "uploads/";
        if (!is_dir($targetDir)) mkdir($targetDir);

        $fileName = time() . "_" . basename($_FILES["GAMBAR"]["name"]);
        $targetFile = $targetDir . $fileName;

        if (move_uploaded_file($_FILES["GAMBAR"]["tmp_name"], $targetFile)) {
            $gambar = $fileName;
        }
    }

    // Simpan ke database langsung tanpa bind_param
    $sql = "INSERT INTO siswa2 (NISN, NAMA, EMAIL, JURUSAN, GAMBAR) 
            VALUES ('$nisn', '$nama', '$email', '$jurusan', '$gambar')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Data siswa berhasil ditambahkan!'); window.location.href='inde.php';</script>";
    } else {
        echo "Gagal menambah data: " . $conn->error;
    }
}
?>


<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Siswa</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #eef1f7;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .container {
            background-color: white;
            padding: 20px 25px;
            border-radius: 10px;
            box-shadow: 0 0 8px rgba(0, 0, 0, 0.2);
            width: 400px;
        }

        h1 {
            text-align: center;
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-top: 10px;
            font-weight: bold;
        }

        input[type="text"],
        input[type="email"],
        input[type="file"] {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            border-radius: 6px;
            border: 1px solid #ccc;
            box-sizing: border-box;
        }

        input[type="submit"] {
            margin-top: 15px;
            width: 100%;
            padding: 10px;
            border: none;
            background-color: #4f46e5;
            color: white;
            font-weight: bold;
            border-radius: 6px;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            background-color: #4338ca;
        }

        #preview {
            display: none;
            width: 100%;
            margin-top: 10px;
            border-radius: 6px;
        }
    </style>
</head>

<body>

    <div class="container">
        <h1>Tambah Siswa</h1>

        <form method="POST" enctype="multipart/form-data">
            <label for="nisn">NISN</label>
            <input type="text" id="nisn" name="NISN" required>

            <label for="nama">Nama</label>
            <input type="text" id="nama" name="NAMA" required>

            <label for="email">Email</label>
            <input type="email" id="email" name="EMAIL" required>

            <label for="jurusan">Jurusan</label>
            <input type="text" id="jurusan" name="JURUSAN" required>

            <label for="gambar">Gambar</label>
            <input type="file" id="gambar" name="GAMBAR" accept="image/*">
            <img id="preview" alt="Preview Gambar">

            <input type="submit" value="Simpan">
        </form>
    </div>

    <script>
        const gambar = document.getElementById('gambar');
        const preview = document.getElementById('preview');

        gambar.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                }
                reader.readAsDataURL(file);
            } else {
                preview.style.display = 'none';
            }
        });
    </script>
</body>

</html>