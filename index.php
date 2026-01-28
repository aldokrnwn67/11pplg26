<?php
$koneksi = mysqli_connect("localhost", "root", "", "11pplg25");

session_start();

if (@$_SESSION["login"] == true) {
    header("Location: guru/guru.php");
}

if (isset($_POST['register'])) {
    $username = $_POST['Username'];
    $password = $_POST['Password'];
    $password2 = $_POST['Password2'];

    $result = mysqli_query($koneksi, "SELECT username FROM user WHERE username = '$username'");
    if (mysqli_fetch_assoc($result)) {
        echo "<script>alert('Username sudah ada, silakan ganti yang lain!');</script>";
        return false;
    }

    if ($password !== $password2) {
        echo "<script>alert('Konfirmasi password tidak sesuai!');</script>";
        return false;
    }

    $password_hash = password_hash($password, PASSWORD_DEFAULT);
    $sql = "INSERT INTO user (username, password) VALUES ('$username', '$password_hash')";
    $simpan = mysqli_query($koneksi, $sql);

    if ($simpan) {
        echo "<script>alert('Berhasil disimpan!');</script>";
        header("Location: login.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Register | Sistem Data Guru</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #667eea, #764ba2);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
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

        /* Glass effect */
        .glass {
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(14px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        /* Hover icon eye */
        .show-password:hover {
            opacity: 0.9;
        }
    </style>
</head>

<body>
    <div class="glass w-[360px] md:w-[400px] rounded-2xl shadow-2xl p-8 fade-in text-center">
        <h1 class="text-3xl font-semibold text-white mb-6 tracking-wide">Daftar Akun</h1>

        <form action="" method="POST" id="registerForm" class="space-y-5">
            <div class="text-left">
                <label for="Username" class="block text-white text-sm mb-1">Username</label>
                <input type="text" name="Username" id="Username" required
                    class="w-full px-4 py-2 rounded-lg border border-transparent focus:outline-none focus:ring-2 focus:ring-indigo-300 text-gray-800" placeholder="Masukkan Username" />
            </div>

          

            <div class="text-left relative">
                <label for="password" class="block text-white text-sm mb-1">Password</label>
                <input type="password" name="Password" id="password" required
                    class="w-full px-4 py-2 rounded-lg border border-transparent focus:outline-none focus:ring-2 focus:ring-indigo-300 text-gray-800" placeholder="Masukkan Password" />
                <svg onclick="togglePassword('password', this)" xmlns="http://www.w3.org/2000/svg"
                    class="w-5 h-5 absolute top-9 right-3 cursor-pointer text-gray-600 opacity-60 show-password"
                    fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    <circle cx="12" cy="12" r="3" />
                </svg>
            </div>

            <div class="text-left relative">
                <label for="password2" class="block text-white text-sm mb-1">Konfirmasi Password</label>
                <input type="password" name="Password2" id="password2" required
                    class="w-full px-4 py-2 rounded-lg border border-transparent focus:outline-none focus:ring-2 focus:ring-indigo-300 text-gray-800" placeholder="Ulangi Password" />
                <svg onclick="togglePassword('password2', this)" xmlns="http://www.w3.org/2000/svg"
                    class="w-5 h-5 absolute top-9 right-3 cursor-pointer text-gray-600 opacity-60 show-password"
                    fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    <circle cx="12" cy="12" r="3" />
                </svg>
            </div>

            <button type="submit" name="register"
                class="w-full bg-gradient-to-r from-indigo-500 to-purple-500 text-white py-2 rounded-lg font-semibold shadow-md hover:shadow-lg hover:scale-[1.02] transition-all duration-300 cursor-pointer">
                Daftar Sekarang
            </button>
        </form>

        <a href="login.php" class="block mt-5 text-indigo-100 text-sm hover:text-white transition">
            Sudah punya akun? <b>Login</b>
        </a>

        <p class="text-white/70 text-xs mt-6">&copy; 2025 Sistem Data Guru</p>
    </div>

    <script>
        // ===== JS: Toggle Show/Hide Password =====
        function togglePassword(id, icon) {
            const input = document.getElementById(id);
            const isHidden = input.type === "password";
            input.type = isHidden ? "text" : "password";

            icon.innerHTML = isHidden ?
                `<path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A9.969 9.969 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.961 9.961 0 013.012-4.486m3.905-2.05A9.963 9.963 0 0112 5c4.478 0 8.268 2.943 9.542 7a9.973 9.973 0 01-4.476 5.318M3 3l18 18"/>` :
                `<path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/><circle cx="12" cy="12" r="3"/>`;
        }

        // ===== Validasi sederhana sebelum submit =====
        document.getElementById("registerForm").addEventListener("submit", function(e) {
            const pw = document.getElementById("password").value;
            const pw2 = document.getElementById("password2").value;

            if (pw.length < 6) {
                alert("Password minimal 6 karakter!");
                e.preventDefault();
            } else if (pw !== pw2) {
                alert("Konfirmasi password tidak sama!");
                e.preventDefault();
            }
        });
    </script>
</body>

</html>