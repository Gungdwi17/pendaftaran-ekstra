<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selamat Datang - Sistem Pendaftaran Ekstrakurikuler</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gradient-to-br from-purple-900 via-purple-700 to-indigo-700 min-h-screen flex items-center justify-center">
    <div class="max-w-4xl w-full mx-4">
        <div class="text-center mb-8">
            <h1 class="text-5xl font-bold text-white mb-4 drop-shadow-lg">
                <i class="fas fa-school mb-2 text-purple-200"></i><br>
                Sistem Pendaftaran Ekstrakurikuler
            </h1>
            <p class="text-xl text-purple-100 opacity-90">Silakan pilih jenis login Anda</p>
        </div>

        <div class="grid md:grid-cols-2 gap-6">
            <!-- Login Guru -->
            <div class="bg-white/90 backdrop-blur rounded-2xl shadow-2xl p-8 border border-purple-100 transform hover:-translate-y-1 transition duration-300">
                <div class="text-center mb-6">
                    <div class="w-20 h-20 bg-gradient-to-br from-purple-500 to-indigo-500 rounded-full flex items-center justify-center mx-auto mb-4 shadow-lg">
                        <i class="fas fa-chalkboard-teacher text-4xl text-purple-50"></i>
                    </div>
                    <h2 class="text-2xl font-bold text-purple-800 mb-2">Login Guru</h2>
                    <p class="text-purple-600">Kelola dan verifikasi pendaftaran siswa</p>
                </div>
                
                <a href="{{ route('login.guru') }}" class="block w-full bg-gradient-to-r from-purple-600 to-indigo-500 hover:from-purple-500 hover:to-indigo-400 text-white font-semibold py-3 px-6 rounded-xl text-center shadow-lg transition duration-200">
                    <i class="fas fa-arrow-right mr-2"></i> Masuk sebagai Guru
                </a>
            </div>

            <!-- Login Siswa -->
            <div class="bg-white/90 backdrop-blur rounded-2xl shadow-2xl p-8 border border-purple-100 transform hover:-translate-y-1 transition duration-300">
                <div class="text-center mb-6">
                    <div class="w-20 h-20 bg-gradient-to-br from-purple-500 to-indigo-500 rounded-full flex items-center justify-center mx-auto mb-4 shadow-lg">
                        <i class="fas fa-user-graduate text-4xl text-purple-50"></i>
                    </div>
                    <h2 class="text-2xl font-bold text-purple-800 mb-2">Login Siswa</h2>
                    <p class="text-purple-600">Daftar ekstrakurikuler favoritmu</p>
                </div>
                
                <a href="{{ route('login.siswa') }}" class="block w-full bg-gradient-to-r from-purple-600 to-indigo-500 hover:from-purple-500 hover:to-indigo-400 text-white font-semibold py-3 px-6 rounded-xl text-center shadow-lg transition duration-200">
                    <i class="fas fa-arrow-right mr-2"></i> Masuk sebagai Siswa
                </a>
            </div>
        </div>
    </div>
</body>
</html>

