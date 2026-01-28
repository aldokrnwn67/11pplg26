<?php
session_start();
if ($_SESSION["login"] == false) {
    header("Location: index.php");
}
$koneksi = mysqli_connect("localhost", "root", "", "11pplg25");
$no = 1;
$query = mysqli_query($koneksi, "SELECT * FROM siswa2");

if (isset($_POST["keyword"])) {
    $keyword = $_POST["keyword"];
    $query = mysqli_query($koneksi, "SELECT * FROM siswa2 WHERE NAMA LIKE '%$keyword%'");
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Siswa | Sistem Sekolah</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #667eea, #764ba2);
            min-height: 100vh;
        }

        .glass {
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(14px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        @keyframes fadeUp {
            0% {
                opacity: 0;
                transform: translateY(20px);
            }

            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fadeUp {
            animation: fadeUp 0.8s ease-in-out forwards;
        }

        @keyframes glow {

            0%,
            100% {
                text-shadow: 0 0 8px rgba(255, 255, 255, 0.4),
                    0 0 16px rgba(255, 200, 255, 0.2);
            }

            50% {
                text-shadow: 0 0 12px rgba(255, 255, 255, 0.7),
                    0 0 25px rgba(255, 160, 255, 0.4);
            }
        }

        .animate-glow {
            animation: glow 2s ease-in-out infinite alternate;
        }

        @keyframes fadeInSlow {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        .animate-fadeInSlow {
            animation: fadeInSlow 2s ease-in forwards;
        }

        @keyframes softGlow {

            0%,
            100% {
                text-shadow: 0 0 6px rgba(255, 255, 255, 0.3),
                    0 0 12px rgba(186, 145, 255, 0.2);
            }

            50% {
                text-shadow: 0 0 10px rgba(255, 255, 255, 0.6),
                    0 0 18px rgba(206, 165, 255, 0.4);
            }
        }

        .animate-softGlow {
            animation: softGlow 2.5s ease-in-out infinite alternate;
        }
    </style>
</head>

<body class="flex flex-col items-center py-10">

    <!-- 🌟 Sapaan Selamat Datang -->
    <div class="text-center mt-6 mb-8 animate-fadeUp">
        <h2 class="text-3xl md:text-4xl font-semibold text-white drop-shadow-xl tracking-wide">
            Selamat Datang,
            <span class="bg-clip-text text-transparent bg-gradient-to-r from-yellow-300 via-pink-300 to-purple-400 font-extrabold animate-glow">
                <?= htmlspecialchars($_SESSION["username"]); ?>
            </span>
            👋
        </h2>
        <div class="w-28 h-[3px] bg-gradient-to-r from-indigo-400 via-purple-400 to-pink-400 mx-auto mt-3 rounded-full shadow-lg"></div>
        <p class="mt-4 text-base md:text-lg font-medium bg-clip-text text-transparent bg-gradient-to-r from-indigo-200 via-pink-200 to-purple-300 italic animate-fadeInSlow drop-shadow-sm">
            ✨ Senang bertemu denganmu di
            <span class="font-semibold text-transparent bg-clip-text bg-gradient-to-r from-indigo-300 to-purple-400 animate-softGlow">
                Sistem Data Siswa
            </span>
            💫
        </p>
    </div>

    <!-- Header -->
    <h1 class="text-4xl text-white font-semibold mb-6 drop-shadow-lg">📚 Daftar Siswa</h1>

    <!-- Navigasi -->
    <div class="flex gap-4 mb-6 animate-fadeUp">
        <a href="../guru/guru.php"
            class="px-5 py-2 bg-gradient-to-r from-indigo-500 to-purple-500 text-white rounded-lg shadow hover:scale-105 transition-transform">
            Data Guru
        </a>
        <a href="cetak.php"
            class="px-5 py-2 bg-gradient-to-r from-indigo-500 to-purple-500 text-white rounded-lg shadow hover:scale-105 transition-transform">
            Print
        </a>

        <a href="tambahsiswa.php"
            class="px-5 py-2 bg-gradient-to-r from-green-500 to-teal-500 text-white rounded-lg shadow hover:scale-105 transition-transform">
            ➕ Tambah Siswa
        </a>
    </div>

    <!-- Form Pencarian -->
    <form action="" method="POST" class="mb-6 animate-fadeUp">
        <input type="text" name="keyword" placeholder="Masukkan keyword pencarian"
            class="px-4 py-2 rounded-lg w-64 focus:outline-none focus:ring-2 focus:ring-indigo-300 text-gray-800 placeholder-gray-500" />
        <button type="submit" name="cari"
            class="px-4 py-2 bg-indigo-500 text-white rounded-lg hover:bg-indigo-600 transition-colors">
            🔍 Cari
        </button>
    </form>

    <!-- Table -->
    <div class="overflow-x-auto w-full px-4">
        <table class="min-w-full glass rounded-lg overflow-hidden shadow-lg animate-fadeUp">
            <thead class="bg-indigo-500 text-white">
                <tr>
                    <th class="px-4 py-2">NO</th>
                    <th class="px-4 py-2">NISN</th>
                    <th class="px-4 py-2">Nama</th>
                    <th class="px-4 py-2">Email</th>
                    <th class="px-4 py-2">Jurusan</th>
                    <th class="px-4 py-2">Gambar</th>
                    <th class="px-4 py-2">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white/60 text-gray-800 backdrop-blur-md">
                <?php while ($data = mysqli_fetch_assoc($query)) { ?>
                    <tr class="border-b border-white/40 hover:bg-white/50 transition">
                        <td class="px-4 py-2 text-center"><?= $no++ ?></td>
                        <td class="px-4 py-2"><?= $data["NISN"] ?></td>
                        <td class="px-4 py-2 font-semibold text-gray-900"><?= $data["NAMA"] ?></td>
                        <td class="px-4 py-2"><?= $data["EMAIL"] ?></td>
                        <td class="px-4 py-2"><?= $data["JURUSAN"] ?></td>
                        <td class="px-4 py-2">
                            <img src="uploads/<?= $data["GAMBAR"] ?>" alt="Foto Siswa"
                                class="w-16 h-16 object-cover rounded-lg border border-white/60 shadow">
                        </td>
                        <td class="px-4 py-2 flex flex-col gap-1">
                            <a href="prosesedit.php?NISN=<?= $data["NISN"] ?>"
                                class="bg-green-500 text-white px-2 py-1 rounded hover:bg-green-600 transition text-sm text-center shadow">
                                ✏️ Edit
                            </a>
                            <a href="proseshapus.php?NISN=<?= $data["NISN"] ?>"
                                onclick="return confirm('Yakin ingin menghapus data ini?')"
                                class="bg-red-500 text-white px-2 py-1 rounded hover:bg-red-600 transition text-sm text-center shadow">
                                🗑️ Hapus
                            </a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
    <a href="../logut.php" class="btn btn-danger">log out</a>

    <!-- Footer -->
    <footer class="mt-10 text-white/80 text-sm">
        &copy; 2025 Sistem Data Siswa — <span class="text-white font-semibold">Sekolah Pintar</span>
    </footer>

</body>

</html>