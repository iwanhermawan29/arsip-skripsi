{{-- resources/views/welcome.blade.php --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Arsip App</title>

    <!-- Tailwind / Vite -->
    @if (file_exists(public_path('build/manifest.json')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <link href="https://cdn.jsdelivr.net/npm/tailwindcss@3.4.17/dist/tailwind.min.css" rel="stylesheet">
    @endif

    <style>
        /* subtle fade-in */
        .fade-in {
            animation: fadeIn 1s ease-out both;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body class="font-sans antialiased bg-gray-100">

    <!-- Hero Section -->
    <section class="relative h-screen bg-cover bg-center"
       style="background-image:url('{{ asset('images/bg.jpeg') }}')">
        <div class="absolute inset-0 bg-black/50"></div>
        <div class="relative z-10 flex flex-col items-center justify-center h-full text-center px-4">
            <h1 class="text-5xl md:text-6xl font-extrabold text-white mb-4 fade-in">
                Selamat Datang di <span class="text-yellow-400">Arsip App</span>
            </h1>
            <p class="text-lg md:text-xl text-gray-200 mb-8 max-w-2xl fade-in" style="animation-delay:.3s">
                Kelola dan arsipkan surat masuk dan keluar dengan mudah, cepat, dan terstruktur.
            </p>
            <div class="space-x-4 fade-in" style="animation-delay:.6s">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}"
                            class="px-6 py-3 bg-yellow-400 hover:bg-yellow-500 text-gray-900 font-semibold rounded-lg transition">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                            class="px-6 py-3 bg-green-500 hover:bg-green-600 text-white font-semibold rounded-lg transition">
                            Login
                        </a>
                    @endauth
                @endif
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-3xl font-bold mb-6 fade-in">Fitur Unggulan</h2>
            <div class="grid gap-8 md:grid-cols-3">
                <div class="p-6 bg-gray-50 rounded-lg shadow-sm fade-in" style="animation-delay:.2s">
                    <div class="text-yellow-400 mb-4">
                        <svg class="w-12 h-12 mx-auto" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M8 2a2 2 0 00-2 2v12l6-3 6 3V4a2 2 0 00-2-2H8z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">Surat Masuk</h3>
                    <p class="text-gray-600">Catat, kelola, dan telusuri semua surat masuk selama masa arsip.</p>
                </div>
                <div class="p-6 bg-gray-50 rounded-lg shadow-sm fade-in" style="animation-delay:.4s">
                    <div class="text-green-500 mb-4">
                        <svg class="w-12 h-12 mx-auto" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M3 3v14l7-5 7 5V3H3z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">Surat Keluar</h3>
                    <p class="text-gray-600">Buat dan arsipkan surat keluar dengan template yang mudah.</p>
                </div>
                <div class="p-6 bg-gray-50 rounded-lg shadow-sm fade-in" style="animation-delay:.6s">
                    <div class="text-blue-500 mb-4">
                        <svg class="w-12 h-12 mx-auto" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M8 5a2 2 0 00-2 2v8h10V7a2 2 0 00-2-2H8z" />
                            <path d="M8 3a4 4 0 00-4 4v8a1 1 0 001 1h10a1 1 0 001-1V7a4 4 0 00-4-4H8z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">Cari Cepat</h3>
                    <p class="text-gray-600">Fitur pencarian yang canggih memudahkan Anda menemukan arsip.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-800 text-gray-300 py-6">
        <div class="container mx-auto px-4 text-center">
            <p>&copy; {{ date('Y') }} Arsip App. All rights reserved.</p>
        </div>
    </footer>

</body>

</html>
