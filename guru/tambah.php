    <!DOCTYPE html>
    <html lang="id">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Tambah Guru | Sistem Sekolah</title>

        <!-- Tailwind CSS -->
        <script src="https://cdn.tailwindcss.com"></script>

        <!-- Google Fonts -->
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

        <!-- Font Awesome -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

        <!-- SweetAlert2 -->
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        <style>
            body {
                font-family: 'Poppins', sans-serif;
                background: linear-gradient(135deg, #667eea, #764ba2);
                background-size: 400% 400%;
                animation: gradientBG 15s ease infinite;
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
            }

            @keyframes gradientBG {
                0% { background-position: 0% 50%; }
                50% { background-position: 100% 50%; }
                100% { background-position: 0% 50%; }
            }

            .glass {
                background: rgba(255, 255, 255, 0.2);
                backdrop-filter: blur(12px);
                border: 1px solid rgba(255, 255, 255, 0.3);
                padding: 2rem;
                border-radius: 2rem;
                max-width: 400px;
                width: 100%;
                animation: slideUpFade 1s ease forwards;
                opacity: 0;
                transform: translateY(30px);
                color: white;
            }

            @keyframes slideUpFade {
                to { opacity: 1; transform: translateY(0); }
            }

            h1 {
                text-shadow: 0px 2px 5px rgba(0, 0, 0, 0.2);
            }

            input:focus,
            select:focus {
                outline: none;
                border-color: #667eea;
                box-shadow: 0 0 10px rgba(102, 126, 234, 0.5);
                transition: box-shadow 0.3s ease, border-color 0.3s ease;
            }

            input[type="submit"],
            .btn-back {
                transition: all 0.3s ease;
            }

            input[type="submit"]:hover,
            .btn-back:hover {
                transform: translateY(-2px);
                box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            }

            input[type="text"],
            input[type="number"],
            input[type="email"],
            input[type="file"] {
                transition: all 0.3s ease;
            }

            input[type="text"]:hover,
            input[type="number"]:hover,
            input[type="email"]:hover,
            input[type="file"]:hover {
                box-shadow: 0 0 8px rgba(102, 126, 234, 0.4);
            }

            #preview {
                display: none;
                max-width: 100%;
                margin-top: 10px;
                border-radius: 0.75rem;
                transition: opacity 0.5s ease, transform 0.3s ease;
            }

            #preview.show { opacity: 1; transform: scale(1); }
            #preview.hide { opacity: 0; transform: scale(0.95); }
        </style>
    </head>

    <body>

        <div class="glass">
            <h1 class="text-3xl font-semibold text-center mb-6 flex items-center justify-center gap-3">
                <i class="fa-solid fa-user-plus text-4xl"></i> Tambah Guru
            </h1>

            <form action="bc.php" method="post" id="formGuru" enctype="multipart/form-data" class="flex flex-col gap-4 text-gray-800">

                <label class="flex flex-col">
                    <i class="fa-solid fa-id-card mr-2"></i> NIP
                    <input type="number" name="NIP" required class="px-3 py-2 rounded-lg mt-1 border border-gray-300 focus:ring-2 focus:ring-indigo-300">
                </label>

                <label class="flex flex-col">
                    <i class="fa-solid fa-user-tie mr-2"></i> Nama
                    <input type="text" name="NAMA" required class="px-3 py-2 rounded-lg mt-1 border border-gray-300 focus:ring-2 focus:ring-indigo-300">
                </label>

                <label class="flex flex-col">
                    <i class="fa-solid fa-book mr-2"></i> Mata Pelajaran
                    <input type="text" name="MAPEL" required class="px-3 py-2 rounded-lg mt-1 border border-gray-300 focus:ring-2 focus:ring-indigo-300">
                </label>

                <label class="flex flex-col">
                    <i class="fa-solid fa-envelope mr-2"></i> Email
                    <input type="email" name="EMAIL" required class="px-3 py-2 rounded-lg mt-1 border border-gray-300 focus:ring-2 focus:ring-indigo-300">
                </label>

                <label class="flex flex-col">
                    <i class="fa-solid fa-phone mr-2"></i> No HP
                    <input type="number" name="NO_HP" required class="px-3 py-2 rounded-lg mt-1 border border-gray-300 focus:ring-2 focus:ring-indigo-300">
                </label>

                <label class="flex flex-col">
                    <i class="fa-solid fa-image mr-2"></i> Foto / Gambar
                    <input type="file" id="gambarInput" name="GAMBAR" accept="image/*" class="px-3 py-2 rounded-lg mt-1 border border-gray-300 focus:ring-2 focus:ring-indigo-300">
                    <img id="preview" alt="Preview Gambar">
                </label>

                <input type="submit" value="Simpan" class="mt-4 px-4 py-2 bg-indigo-500 text-white rounded-lg cursor-pointer hover:bg-indigo-600">

            </form>
        </div>

    </body>
    </html>
