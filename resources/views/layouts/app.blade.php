<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sistem Pendaftaran Ekstrakurikuler')</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    @stack('styles')
</head>
<body class="bg-gradient-to-br from-purple-50 via-white to-purple-100 min-h-screen">
    <!-- Navbar -->
    @auth
    <nav class="bg-gradient-to-r from-purple-600 via-purple-500 to-indigo-500 shadow-xl">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <h1 class="text-xl font-bold text-white tracking-wide">
                        <i class="fas fa-school mr-2 text-purple-200"></i>
                        Sistem Pendaftaran Ekstrakurikuler
                    </h1>
                </div>
                
                <div class="flex items-center space-x-4">
                    <div class="text-sm text-purple-100">
                        <i class="fas fa-user mr-1"></i>
                        <span class="font-semibold text-white">{{ auth()->user()->name }}</span>
                        <span class="ml-2 px-2 py-1 rounded-full text-xs {{ auth()->user()->role === 'guru' ? 'bg-white/20 text-white' : 'bg-purple-200 text-purple-900' }}">
                            {{ ucfirst(auth()->user()->role) }}
                        </span>
                    </div>
                    
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="bg-white/20 hover:bg-white/30 text-white px-4 py-2 rounded-lg backdrop-blur transition duration-200 border border-white/30">
                            <i class="fas fa-sign-out-alt mr-1"></i> Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>
    @endauth

    <!-- Content -->
    <main class="py-8">
        @yield('content')
    </main>

    @stack('scripts')
</body>
</html>
