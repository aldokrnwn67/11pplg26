<?php
session_start();
if ($_SESSION["login"] == false) {
    header("Location: login.php");
}
$koneksi = mysqli_connect("localhost", "root", "", "11pplg25");
$no = 1;
$query = mysqli_query($koneksi, "SELECT * FROM guru");

if (isset($_POST["keyword"])) {
    $keyword = $_POST["keyword"];
    $query = mysqli_query($koneksi, "SELECT * FROM guru WHERE NAMA LIKE '%$keyword%'");
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Guru | Sistem Data Guru</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

    <style>
        @media print {
            .hilang {
                display:none;
            }
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #667eea, #764ba2);
            min-height: 100vh;
        }

        .fade-in {
            animation: fadeIn 0.8s ease-in-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .glass {
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(14px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        /* ✨ Animasi tambahan untuk teks sambutan */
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

        /* ✨ Efek glow lembut untuk teks “Sistem Data Guru” */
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


<body class="text-gray-900">
    <!-- 🌟 Sapaan Selamat Datang -->
    <div class="text-center mt-8 mb-10 animate-fadeUp">
        <h2 class= "text-3xl md:text-4xl font-semibold text-white drop-shadow-xl tracking-wide hilang">
            Selamat Datang,
            <span
                class="bg-clip-text text-transparent bg-gradient-to-r from-yellow-300 via-pink-300 to-purple-400 font-extrabold animate-glow">
                <?= htmlspecialchars($_SESSION["username"]); ?>
            </span>
            👋
        </h2>
        <div
            class="w-28 h-[3px] bg-gradient-to-r from-indigo-400 via-purple-400 to-pink-400 mx-auto mt-3 rounded-full shadow-lg">
        </div>
        <p
            class="mt-4 text-base md:text-lg font-medium bg-clip-text text-transparent bg-gradient-to-r from-indigo-200 via-pink-200 to-purple-300 italic animate-fadeInSlow drop-shadow-sm hilang">
            ✨ Senang bertemu denganmu di
            <span
                class="font-semibold text-transparent bg-clip-text bg-gradient-to-r from-indigo-300 to-purple-400 animate-softGlow hilang">
                Sistem Data Guru
            </span>
            💫
        </p>
    </div>

    <div class="min-h-screen flex flex-col items-center p-6 fade-in">

        <!-- Header -->
        <div class="text-center mb-8">
            <h1 class="text-4xl font-semibold text-white drop-shadow-lg mb-3 hilang">📋 Daftar Guru</h1>
            <p class="text-white/80 text-sm hilang">Sistem Informasi Data Guru Sekolah</p>
        </div>

        <!-- Navigasi -->
        <div class="flex gap-3 mb-6">
            <a href="../XIpplg25/inde.php"
                class="bg-white/20 hover:bg-white/30 text-white px-4 py-2 rounded-lg shadow-md transition-all duration-300 hilang">
                📚 Data Siswa
            </a>
            <a href="tambah.php"
                class="bg-gradient-to-r from-indigo-500 to-purple-500 text-white px-4 py-2 rounded-lg shadow-md hover:scale-105 transition-all duration-300 hilang">
                ➕ Tambah Guru
            </a>
        </div>

        <!-- Form Pencarian -->
        <form action="" method="POST" class="flex flex-wrap justify-center gap-3 mb-6">
            <input type="text" name="keyword" placeholder="Cari nama guru..."
                class="w-64 md:w-80 px-4 py-2 rounded-lg border-none focus:ring-2 focus:ring-indigo-400 text-gray-700 placeholder-gray-400 hilang">
            <button type="submit" name="cari"
                class="bg-gradient-to-r from-indigo-500 to-purple-500 text-white px-5 py-2 rounded-lg shadow hover:scale-105 transition hilang">
                🔍 Cari
            </button>
        </form>

        <!-- Tabel -->
        <div class="w-full max-w-6xl glass p-5 rounded-2xl shadow-xl overflow-x-auto">
            <table
                class="w-full text-sm text-center text-gray-800 bg-white/30 rounded-lg overflow-hidden backdrop-blur-md">
                <thead class="bg-gradient-to-r from-indigo-500 to-purple-500 text-white text-sm uppercase">
                    <tr>
                        <th class="px-4 py-3">No</th>
                        <th class="px-4 py-3">NIP</th>
                        <th class="px-4 py-3">Nama</th>
                        <th class="px-4 py-3">Mapel</th>
                        <th class="px-4 py-3">Email</th>
                        <th class="px-4 py-3">No HP</th>
                        <th class="px-4 py-3">Gambar</th>
                        <th class="px-4 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($data = mysqli_fetch_assoc($query)) { ?>
                        <tr class="border-b border-white/40 hover:bg-white/50 transition">
                            <td class="py-3"><?= $no++ ?></td>
                            <td><?= $data["NIP"] ?></td>
                            <td class="font-semibold text-gray-900"><?= $data["NAMA"] ?></td>
                            <td><?= $data["MAPEL"] ?></td>
                            <td><?= $data["EMAIL"] ?></td>
                            <td><?= $data["NO_HP"] ?></td>
                            <td>
                                <img src="uploads/<?= $data["GAMBAR"] ?>" alt="Foto Guru"
                                    class="w-16 h-16 object-cover rounded-lg border border-white/60 shadow">
                            </td>
                            <td class="space-x-2">
                                <a href="edit.php?id=<?= $data["id"] ?>"
                                    class="inline-block bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded-md text-sm shadow transition hilang">✏️
                                    Edit</a>
                                <a href="hapus.php?id=<?= $data["id"] ?>"
                                    onclick="return confirm('Yakin ingin menghapus data ini?')"
                                    class="inline-block bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded-md text-sm shadow transition hilang">🗑️
                                    Hapus</a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

        <!-- Footer -->
        <footer class="mt-10 text-white/80 text-sm hilang">
            &copy; 2025 Sistem Data Guru — <span class="text-white font-semibold hilang">SMK Muhammadiyah 1 Weleri</span>
        </footer>
    </div>
</body>

</html>