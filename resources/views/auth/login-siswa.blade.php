<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Siswa - Sistem Pendaftaran Ekstrakurikuler</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gradient-to-br from-purple-800 via-purple-600 to-indigo-600 min-h-screen flex items-center justify-center">
    <div class="max-w-md w-full mx-4">
        <div class="text-center mb-8">
            <div class="w-20 h-20 bg-white/20 backdrop-blur rounded-full flex items-center justify-center mx-auto mb-4 border border-white/40">
                <i class="fas fa-user-graduate text-4xl text-purple-100"></i>
            </div>
            <h1 class="text-3xl font-bold text-white mb-2">Login Siswa</h1>
            <p class="text-white opacity-90">Masuk untuk mendaftar ekstrakurikuler</p>
        </div>

        <div class="bg-white/90 backdrop-blur rounded-2xl shadow-2xl p-8 border border-purple-100">
            @if ($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Akun Testing (Quick Login) -->
            <div class="mb-4 p-4 bg-purple-50 rounded-lg border border-purple-200">
                <div class="text-sm font-semibold text-purple-800 mb-2">
                    <i class="fas fa-bolt mr-1"></i> Quick Login (Testing)
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                    <button type="button" onclick="fillLogin('refadiva@siswa.com', 'password123')"
                            class="px-3 py-2 bg-gradient-to-r from-purple-600 to-purple-500 hover:from-purple-500 hover:to-purple-400 text-white text-xs rounded-lg shadow-sm transition duration-200">
                        <i class="fas fa-user-graduate mr-1"></i>
                        <div class="font-semibold">Refadiva</div>
                        <div class="text-[10px] opacity-90">X-A | 2024001</div>
                    </button>
                    <button type="button" onclick="fillLogin('parwati@siswa.com', 'password123')"
                            class="px-3 py-2 bg-gradient-to-r from-purple-600 to-purple-500 hover:from-purple-500 hover:to-purple-400 text-white text-xs rounded-lg shadow-sm transition duration-200">
                        <i class="fas fa-user-graduate mr-1"></i>
                        <div class="font-semibold">Parwati</div>
                        <div class="text-[10px] opacity-90">XI-B | 2024002</div>
                    </button>
                    <button type="button" onclick="fillLogin('galuh@siswa.com', 'password123')"
                            class="px-3 py-2 bg-gradient-to-r from-purple-600 to-purple-500 hover:from-purple-500 hover:to-purple-400 text-white text-xs rounded-lg shadow-sm transition duration-200">
                        <i class="fas fa-user-graduate mr-1"></i>
                        <div class="font-semibold">Galuh</div>
                        <div class="text-[10px] opacity-90">XII-C | 2024003</div>
                    </button>
                </div>
                <p class="text-xs text-purple-600 mt-2">
                    <i class="fas fa-info-circle mr-1"></i>Klik untuk auto-fill (email atau NIS)
                </p>
            </div>

            <form method="POST" action="{{ route('login.siswa.post') }}">
                @csrf
                
                <div class="mb-4">
                    <label for="login" class="block text-gray-700 font-semibold mb-2">
                        <i class="fas fa-user mr-2"></i>Email atau NIS
                    </label>
                    <input type="text" id="login" name="login" value="{{ old('login') }}" required
                           class="w-full px-4 py-3 border border-purple-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 transition duration-200"
                           placeholder="email@siswa.com atau NIS">
                </div>

                <div class="mb-6">
                    <label for="password" class="block text-gray-700 font-semibold mb-2">
                        <i class="fas fa-lock mr-2"></i>Password
                    </label>
                    <input type="password" id="password" name="password" required
                           class="w-full px-4 py-3 border border-purple-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 transition duration-200"
                           placeholder="••••••••">
                </div>

                <button type="submit" 
                        class="w-full bg-gradient-to-r from-purple-600 to-purple-500 hover:from-purple-500 hover:to-purple-400 text-white font-semibold py-3 px-6 rounded-xl shadow-lg transition duration-200">
                    <i class="fas fa-sign-in-alt mr-2"></i>Masuk
                </button>
            </form>

            <div class="mt-6 text-center">
                <a href="{{ route('home') }}" class="text-purple-600 hover:text-purple-700">
                    <i class="fas fa-arrow-left mr-1"></i> Kembali ke Halaman Utama
                </a>
            </div>
        </div>
    </div>

    <script>
        function fillLogin(loginValue, password) {
            document.getElementById('login').value = loginValue;
            document.getElementById('password').value = password;
            
            // Add animation effect
            const loginInput = document.getElementById('login');
            const passwordInput = document.getElementById('password');
            
            loginInput.classList.add('ring-2', 'ring-purple-500');
            passwordInput.classList.add('ring-2', 'ring-purple-500');
            
            setTimeout(() => {
                loginInput.classList.remove('ring-2', 'ring-purple-500');
                passwordInput.classList.remove('ring-2', 'ring-purple-500');
            }, 1000);
        }
    </script>
</body>
</html>
