<?php
session_start();

if(@$_SESSION["login"] == true) {
    header("Location: guru/guru.php");
}

$connect = mysqli_connect("localhost", "root", "", "11pplg25");

$error = false;

if (isset($_POST["lgn"])) {
    $username = $_POST["username"];
    $password = $_POST["password"];

    $result = mysqli_query($connect, "SELECT * FROM user WHERE username = '$username'");

    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);

        if (password_verify($password, $row["password"])) {
            $_SESSION["login"] = true;
            $_SESSION["username"] = $row["username"];
            header("Location: guru/guru.php");
            exit;
        }
    }
    $error = true;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login | Sistem Data Guru</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font & Style -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #667eea, #764ba2);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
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

        /* glass effect */
        .glass {
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(14px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
    </style>
</head>

<body>
    <div class="glass w-[360px] md:w-[400px] rounded-2xl shadow-2xl p-8 fade-in text-center">
        <h1 class="text-3xl font-semibold text-white mb-6 tracking-wide">Login Guru</h1>

        <?php if ($error): ?>
            <div class="bg-red-100 border border-red-300 text-red-700 text-sm rounded-md py-2 px-3 mb-4">
                ⚠️ Username atau password salah!
            </div>
        <?php endif; ?>

        <form action="" method="POST" class="space-y-5">
            <div class="text-left">
                <label for="username" class="block text-white text-sm mb-1">Username</label>
                <input type="text" id="username" name="username" required
                    class="w-full px-4 py-2 rounded-lg border border-transparent focus:outline-none focus:ring-2 focus:ring-indigo-300 text-gray-800" placeholder="Masukkan Username" />
            </div>

            <div class="text-left">
                <label for="password" class="block text-white text-sm mb-1">Password</label>
                <input type="password" id="password" name="password" required
                    class="w-full px-4 py-2 rounded-lg border border-transparent focus:outline-none focus:ring-2 focus:ring-indigo-300 text-gray-800" placeholder="Masukkan Password" />
            </div>

            <input type="submit" name="lgn" value="Masuk"
                class="w-full bg-gradient-to-r from-indigo-500 to-purple-500 text-white py-2 rounded-lg font-semibold shadow-md hover:shadow-lg hover:scale-[1.02] transition-all duration-300 cursor-pointer" />
        </form>

        <a href="index.php" class="block mt-5 text-indigo-100 text-sm hover:text-white transition">
            Belum punya akun? <b>Daftar di sini</b>
        </a>

        <p class="text-white/70 text-xs mt-6">&copy; 2025 Sistem Data Guru</p>
    </div>

    <!-- JS untuk animasi lembut -->
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const box = document.querySelector(".glass");
            box.classList.add("fade-in");
        });
    </script>
</body>

</html>