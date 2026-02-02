<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ParkEase - Parkir Jadi Mudah</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap');
        
        * {
            font-family: 'Inter', sans-serif;
        }

        .card-hover {
            transition: all 0.3s ease;
        }

        .card-hover:hover {
            transform: translateY(-8px) scale(1.02);
        }

        .animate-bounce-slow {
            animation: bounce 3s infinite;
        }

        @keyframes bounce {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-20px);
            }
        }

        .gradient-text {
            background: linear-gradient(135deg, #ec4899 0%, #8b5cf6 50%, #3b82f6 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-purple-50 via-pink-50 to-blue-50">
    
    <!-- Navbar Colorful -->
    <nav class="fixed w-full bg-white/90 backdrop-blur-lg z-50 shadow-lg border-b-4 border-gradient-to-r from-pink-500 via-purple-500 to-blue-500">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex justify-between items-center h-20">
                <div class="flex items-center gap-3">
                    <div class="relative">
                        <div class="w-12 h-12 bg-gradient-to-br from-pink-500 via-purple-500 to-blue-500 rounded-2xl flex items-center justify-center shadow-lg transform rotate-6 hover:rotate-12 transition-transform">
                            <span class="text-white font-black text-2xl transform -rotate-6">P</span>
                        </div>
                        <div class="absolute -top-1 -right-1 w-4 h-4 bg-yellow-400 rounded-full animate-pulse"></div>
                    </div>
                    <span class="text-2xl font-black gradient-text">ParkEase</span>
                </div>
                <div class="flex items-center gap-6">
                    <a href="#fitur" class="text-gray-700 hover:text-purple-600 font-semibold hidden md:block transition-colors">Fitur</a>
                    <a href="#ha ` rga" class="text-gray-700 hover:text-pink-600 font-semibold hidden md:block transition-colors">Harga</a>
                    <a href="/login" class="inline-block bg-gradient-to-r from-pink-500 via-purple-500 to-blue-500 text-white px-8 py-3 rounded-full font-bold hover:shadow-2xl hover:scale-105 transition-all text-center">
                        Login 🚀
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Colorful -->
    <section class="pt-32 pb-20 px-6 relative overflow-hidden">
        <!-- Decorative Elements -->
        <div class="absolute top-20 left-10 w-72 h-72 bg-pink-300 rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-blob"></div>
        <div class="absolute top-40 right-10 w-72 h-72 bg-purple-300 rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-blob animation-delay-2000"></div>
        <div class="absolute -bottom-8 left-20 w-72 h-72 bg-blue-300 rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-blob animation-delay-4000"></div>
        
        <div class="max-w-7xl mx-auto relative z-10">
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <div class="space-y-8">
                    <div class="inline-flex items-center gap-2 bg-gradient-to-r from-pink-100 to-purple-100 border-2 border-pink-300 px-5 py-2.5 rounded-full">
                        <span class="text-2xl">🎉</span>
                        <span class="text-pink-700 font-bold text-sm">Solusi Parkir #1 di Indonesia</span>
                    </div>
                    
                    <h1 class="text-6xl md:text-7xl font-black text-gray-900 leading-tight">
                        Parkir Jadi
                        <span class="block gradient-text animate-pulse">Super Mudah!</span>
                    </h1>
                    
                    <p class="text-2xl text-gray-700 leading-relaxed font-medium">
                        Kelola area parkir dengan sistem pintar 🎯 Monitoring real-time, pembayaran cashless, dan laporan lengkap!
                    </p>
                    
                    <div class="flex flex-col sm:flex-row gap-4">
                        <button class="group bg-gradient-to-r from-pink-500 via-purple-500 to-blue-500 text-white px-10 py-5 rounded-2xl font-bold text-lg hover:shadow-2xl hover:scale-105 transition-all flex items-center justify-center gap-3">
                            <span>Coba Gratis 30 Hari</span>
                            <svg class="w-6 h-6 group-hover:translate-x-2 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                            </svg>
                        </button>
                        <button class="bg-white text-gray-800 px-10 py-5 rounded-2xl font-bold text-lg border-4 border-gray-200 hover:border-purple-300 hover:shadow-xl transition-all flex items-center justify-center gap-3">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z"/>
                            </svg>
                            <span>Lihat Demo</span>
                        </button>
                    </div>
                    
                    <div class="flex items-center gap-8 pt-4">
                        <div class="flex items-center gap-2">
                            <div class="flex -space-x-3">
                                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-pink-400 to-pink-600 border-2 border-white"></div>
                                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-purple-400 to-purple-600 border-2 border-white"></div>
                                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 border-2 border-white"></div>
                            </div>
                            <div>
                                <p class="text-sm font-bold text-gray-900">12,000+ Pengguna</p>
                                <p class="text-xs text-gray-600">di seluruh Indonesia</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-1">
                            <span class="text-3xl">⭐</span>
                            <div>
                                <p class="text-sm font-bold text-gray-900">4.9/5.0</p>
                                <p class="text-xs text-gray-600">Rating pengguna</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Dashboard Preview Colorful -->
                <div class="relative animate-bounce-slow">
                    <div class="absolute inset-0 bg-gradient-to-br from-pink-400 via-purple-400 to-blue-400 rounded-3xl blur-2xl opacity-50"></div>
                    <div class="relative bg-white rounded-3xl p-8 shadow-2xl border-4 border-white">
                        <div class="flex justify-between items-center mb-6">
                            <h3 class="text-xl font-black text-gray-900">Dashboard Parkir</h3>
                            <span class="bg-gradient-to-r from-green-400 to-emerald-500 text-white px-4 py-1.5 rounded-full text-sm font-bold flex items-center gap-2">
                                <span class="w-2 h-2 bg-white rounded-full animate-pulse"></span>
                                LIVE
                            </span>
                        </div>
                        
                        <!-- Stats Cards -->
                        <div class="grid grid-cols-2 gap-4 mb-6">
                            <div class="bg-gradient-to-br from-pink-100 to-pink-200 p-5 rounded-2xl border-2 border-pink-300">
                                <div class="text-4xl font-black text-pink-600 mb-1">124</div>
                                <div class="text-sm font-bold text-pink-700">Slot Tersedia</div>
                            </div>
                            <div class="bg-gradient-to-br from-purple-100 to-purple-200 p-5 rounded-2xl border-2 border-purple-300">
                                <div class="text-4xl font-black text-purple-600 mb-1">76</div>
                                <div class="text-sm font-bold text-purple-700">Kendaraan Aktif</div>
                            </div>
                        </div>

                        <!-- Parking Slots Visualization -->
                        <div class="bg-gradient-to-br from-blue-50 to-purple-50 p-4 rounded-2xl border-2 border-blue-200">
                            <div class="grid grid-cols-4 gap-3 mb-4">
                                <div class="bg-gradient-to-br from-green-400 to-emerald-500 rounded-xl h-14 flex items-center justify-center shadow-lg">
                                    <svg class="w-7 h-7 text-white" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M8 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM15 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z"/>
                                        <path d="M3 4a1 1 0 00-1 1v10a1 1 0 001 1h1.05a2.5 2.5 0 014.9 0H10a1 1 0 001-1V5a1 1 0 00-1-1H3z"/>
                                    </svg>
                                </div>
                                <div class="bg-white border-2 border-dashed border-gray-300 rounded-xl h-14"></div>
                                <div class="bg-gradient-to-br from-green-400 to-emerald-500 rounded-xl h-14 flex items-center justify-center shadow-lg">
                                    <svg class="w-7 h-7 text-white" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M8 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM15 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z"/>
                                        <path d="M3 4a1 1 0 00-1 1v10a1 1 0 001 1h1.05a2.5 2.5 0 014.9 0H10a1 1 0 001-1V5a1 1 0 00-1-1H3z"/>
                                    </svg>
                                </div>
                                <div class="bg-white border-2 border-dashed border-gray-300 rounded-xl h-14"></div>
                            </div>
                            <div class="bg-gradient-to-r from-blue-500 to-purple-500 text-white px-4 py-2 rounded-xl text-center text-sm font-bold">
                                🚗 B 1234 XYZ masuk 2 menit lalu
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Colorful -->
    <section id="fitur" class="py-20 px-6 bg-white">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-16">
                <span class="bg-gradient-to-r from-pink-500 to-purple-500 text-white px-6 py-2 rounded-full text-sm font-bold uppercase tracking-wider inline-block mb-4">
                    ✨ Fitur Unggulan
                </span>
                <h2 class="text-5xl md:text-6xl font-black text-gray-900 mb-6">
                    Fitur yang Bikin
                    <span class="gradient-text block">Parkir Makin Gampang!</span>
                </h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    Semua tools yang kamu butuhkan untuk kelola parkir dengan efisien 🎯
                </p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Feature 1 - Pink -->
                <div class="card-hover group bg-gradient-to-br from-pink-50 to-pink-100 p-8 rounded-3xl border-4 border-pink-200 hover:border-pink-400">
                    <div class="w-16 h-16 bg-gradient-to-br from-pink-500 to-rose-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform shadow-xl">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-black text-gray-900 mb-3">Monitor Real-Time</h3>
                    <p class="text-gray-700 leading-relaxed font-medium">
                        Lihat status parkir secara langsung setiap detik! Update otomatis tanpa refresh.
                    </p>
                </div>

                <!-- Feature 2 - Purple -->
                <div class="card-hover group bg-gradient-to-br from-purple-50 to-purple-100 p-8 rounded-3xl border-4 border-purple-200 hover:border-purple-400">
                    <div class="w-16 h-16 bg-gradient-to-br from-purple-500 to-violet-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform shadow-xl">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-black text-gray-900 mb-3">Bayar Digital</h3>
                    <p class="text-gray-700 leading-relaxed font-medium">
                        E-wallet, QRIS, kartu kredit. Cashless & praktis untuk semua!
                    </p>
                </div>

                <!-- Feature 3 - Blue -->
                <div class="card-hover group bg-gradient-to-br from-blue-50 to-blue-100 p-8 rounded-3xl border-4 border-blue-200 hover:border-blue-400">
                    <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-cyan-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform shadow-xl">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-black text-gray-900 mb-3">Laporan Lengkap</h3>
                    <p class="text-gray-700 leading-relaxed font-medium">
                        Analitik detail untuk keputusan bisnis yang lebih baik!
                    </p>
                </div>

                <!-- Feature 4 - Green -->
                <div class="card-hover group bg-gradient-to-br from-green-50 to-emerald-100 p-8 rounded-3xl border-4 border-green-200 hover:border-green-400">
                    <div class="w-16 h-16 bg-gradient-to-br from-green-500 to-emerald-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform shadow-xl">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-black text-gray-900 mb-3">Aman Terpercaya</h3>
                    <p class="text-gray-700 leading-relaxed font-medium">
                        CCTV terintegrasi dan keamanan berlapis untuk kendaraan Anda.
                    </p>
                </div>

                <!-- Feature 5 - Orange -->
                <div class="card-hover group bg-gradient-to-br from-orange-50 to-orange-100 p-8 rounded-3xl border-4 border-orange-200 hover:border-orange-400">
                    <div class="w-16 h-16 bg-gradient-to-br from-orange-500 to-amber-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform shadow-xl">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-black text-gray-900 mb-3">Aplikasi Mobile</h3>
                    <p class="text-gray-700 leading-relaxed font-medium">
                        Kelola parkir dari smartphone. iOS & Android ready!
                    </p>
                </div>

                <!-- Feature 6 - Indigo -->
                <div class="card-hover group bg-gradient-to-br from-indigo-50 to-indigo-100 p-8 rounded-3xl border-4 border-indigo-200 hover:border-indigo-400">
                    <div class="w-16 h-16 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform shadow-xl">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-black text-gray-900 mb-3">Support 24/7</h3>
                    <p class="text-gray-700 leading-relaxed font-medium">
                        Tim kami siap bantu kapan saja. Chat, email, atau telepon!
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Pricing Colorful -->
    <section id="harga" class="py-20 px-6 bg-gradient-to-br from-purple-50 via-pink-50 to-blue-50">
        <div class="max-w-6xl mx-auto">
            <div class="text-center mb-16">
                <span class="bg-gradient-to-r from-blue-500 to-purple-500 text-white px-6 py-2 rounded-full text-sm font-bold uppercase tracking-wider inline-block mb-4">
                    💎 Harga Spesial
                </span>
                <h2 class="text-5xl md:text-6xl font-black text-gray-900 mb-6">
                    Pilih Paket
                    <span class="gradient-text block">Terbaik untuk Anda!</span>
                </h2>
                <p class="text-xl text-gray-600">
                    Harga transparan tanpa biaya tersembunyi 🎉
                </p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <!-- Basic Plan - Blue -->
                <div class="card-hover bg-white rounded-3xl p-8 border-4 border-blue-200 hover:border-blue-400">
                    <div class="bg-gradient-to-br from-blue-100 to-cyan-100 rounded-2xl p-4 mb-6">
                        <h3 class="text-2xl font-black text-blue-900">Basic</h3>
                        <p class="text-blue-700 font-semibold">Untuk pemula</p>
                    </div>
                    <div class="mb-8">
                        <span class="text-5xl font-black text-gray-900">2,5jt</span>
                        <span class="text-gray-600 text-xl font-bold">/bulan</span>
                    </div>
                    <ul class="space-y-4 mb-8">
                        <li class="flex items-start gap-3">
                            <div class="w-6 h-6 bg-gradient-to-br from-blue-500 to-cyan-500 rounded-lg flex items-center justify-center flex-shrink-0 mt-0.5">
                                <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"/>
                                </svg>
                            </div>
                            <span class="text-gray-700 font-semibold">50 slot parkir</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <div class="w-6 h-6 bg-gradient-to-br from-blue-500 to-cyan-500 rounded-lg flex items-center justify-center flex-shrink-0 mt-0.5">
                                <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"/>
                                </svg>
                            </div>
                            <span class="text-gray-700 font-semibold">Dashboard monitoring</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <div class="w-6 h-6 bg-gradient-to-br from-blue-500 to-cyan-500 rounded-lg flex items-center justify-center flex-shrink-0 mt-0.5">
                                <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"/>
                                </svg>
                            </div>
                            <span class="text-gray-700 font-semibold">Pembayaran digital</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <div class="w-6 h-6 bg-gradient-to-br from-blue-500 to-cyan-500 rounded-lg flex items-center justify-center flex-shrink-0 mt-0.5">
                                <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"/>
                                </svg>
                            </div>
                            <span class="text-gray-700 font-semibold">Laporan bulanan</span>
                        </li>
                    </ul>
                    <button class="w-full bg-gradient-to-r from-blue-500 to-cyan-500 text-white py-4 rounded-2xl font-black text-lg hover:shadow-2xl hover:scale-105 transition-all">
                        Pilih Basic
                    </button>
                </div>

                <!-- Pro Plan - Purple (Featured) -->
                <div class="card-hover bg-gradient-to-br from-purple-600 via-pink-500 to-red-500 rounded-3xl p-8 transform scale-105 shadow-2xl relative">
                    <div class="absolute -top-4 left-1/2 transform -translate-x-1/2">
                        <span class="bg-yellow-400 text-gray-900 px-6 py-2 rounded-full text-sm font-black uppercase shadow-lg flex items-center gap-2">
                            <span>🔥</span> Terpopuler
                        </span>
                    </div>
                    <div class="bg-white/20 backdrop-blur-sm rounded-2xl p-4 mb-6 border-2 border-white/30">
                        <h3 class="text-2xl font-black text-white">Professional</h3>
                        <p class="text-white/90 font-semibold">Paling diminati!</p>
                    </div>
                    <div class="mb-8">
                        <span class="text-5xl font-black text-white">5jt</span>
                        <span class="text-white/90 text-xl font-bold">/bulan</span>
                    </div>
                    <ul class="space-y-4 mb-8">
                        <li class="flex items-start gap-3">
                            <div class="w-6 h-6 bg-white rounded-lg flex items-center justify-center flex-shrink-0 mt-0.5">
                                <svg class="w-4 h-4 text-purple-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"/>
                                </svg>
                            </div>
                            <span class="text-white font-semibold">200 slot parkir</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <div class="w-6 h-6 bg-white rounded-lg flex items-center justify-center flex-shrink-0 mt-0.5">
                                <svg class="w-4 h-4 text-purple-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"/>
                                </svg>
                            </div>
                            <span class="text-white font-semibold">Semua fitur Basic</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <div class="w-6 h-6 bg-white rounded-lg flex items-center justify-center flex-shrink-0 mt-0.5">
                                <svg class="w-4 h-4 text-purple-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"/>
                                </svg>
                            </div>
                            <span class="text-white font-semibold">CCTV integration</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <div class="w-6 h-6 bg-white rounded-lg flex items-center justify-center flex-shrink-0 mt-0.5">
                                <svg class="w-4 h-4 text-purple-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"/>
                                </svg>
                            </div>
                            <span class="text-white font-semibold">Plat recognition AI</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <div class="w-6 h-6 bg-white rounded-lg flex items-center justify-center flex-shrink-0 mt-0.5">
                                <svg class="w-4 h-4 text-purple-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"/>
                                </svg>
                            </div>
                            <span class="text-white font-semibold">Priority support 24/7</span>
                        </li>
                    </ul>
                    <button class="w-full bg-white text-purple-600 py-4 rounded-2xl font-black text-lg hover:shadow-2xl hover:scale-105 transition-all">
                        Pilih Professional
                    </button>
                </div>

                <!-- Enterprise Plan - Green -->
                <div class="card-hover bg-white rounded-3xl p-8 border-4 border-green-200 hover:border-green-400">
                    <div class="bg-gradient-to-br from-green-100 to-emerald-100 rounded-2xl p-4 mb-6">
                        <h3 class="text-2xl font-black text-green-900">Enterprise</h3>
                        <p class="text-green-700 font-semibold">Untuk bisnis besar</p>
                    </div>
                    <div class="mb-8">
                        <span class="text-5xl font-black text-gray-900">Custom</span>
                    </div>
                    <ul class="space-y-4 mb-8">
                        <li class="flex items-start gap-3">
                            <div class="w-6 h-6 bg-gradient-to-br from-green-500 to-emerald-500 rounded-lg flex items-center justify-center flex-shrink-0 mt-0.5">
                                <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"/>
                                </svg>
                            </div>
                            <span class="text-gray-700 font-semibold">Unlimited slot parkir</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <div class="w-6 h-6 bg-gradient-to-br from-green-500 to-emerald-500 rounded-lg flex items-center justify-center flex-shrink-0 mt-0.5">
                                <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"/>
                                </svg>
                            </div>
                            <span class="text-gray-700 font-semibold">Semua fitur Pro</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <div class="w-6 h-6 bg-gradient-to-br from-green-500 to-emerald-500 rounded-lg flex items-center justify-center flex-shrink-0 mt-0.5">
                                <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"/>
                                </svg>
                            </div>
                            <span class="text-gray-700 font-semibold">Multi-lokasi</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <div class="w-6 h-6 bg-gradient-to-br from-green-500 to-emerald-500 rounded-lg flex items-center justify-center flex-shrink-0 mt-0.5">
                                <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"/>
                                </svg>
                            </div>
                            <span class="text-gray-700 font-semibold">API access penuh</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <div class="w-6 h-6 bg-gradient-to-br from-green-500 to-emerald-500 rounded-lg flex items-center justify-center flex-shrink-0 mt-0.5">
                                <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"/>
                                </svg>
                            </div>
                            <span class="text-gray-700 font-semibold">Dedicated manager</span>
                        </li>
                    </ul>
                    <button class="w-full bg-gradient-to-r from-green-500 to-emerald-500 text-white py-4 rounded-2xl font-black text-lg hover:shadow-2xl hover:scale-105 transition-all">
                        Hubungi Sales
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Colorful -->
    <section class="py-20 px-6 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-r from-pink-500 via-purple-500 to-blue-500"></div>
        <div class="absolute inset-0 opacity-20">
            <div class="absolute top-10 left-10 w-64 h-64 bg-white rounded-full blur-3xl"></div>
            <div class="absolute bottom-10 right-10 w-96 h-96 bg-yellow-300 rounded-full blur-3xl"></div>
        </div>
        
        <div class="max-w-4xl mx-auto text-center relative z-10">
            <div class="inline-block mb-6">
                <span class="text-6xl">🚀</span>
            </div>
            <h2 class="text-5xl md:text-6xl font-black text-white mb-6">
                Yuk, Mulai Sekarang!
            </h2>
            <p class="text-2xl text-white/90 mb-10 font-semibold">
                Trial gratis 30 hari. Tanpa kartu kredit. Setup cuma 24 jam!
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <button class="group bg-white text-purple-600 px-12 py-5 rounded-2xl font-black text-xl hover:scale-105 transition-all shadow-2xl flex items-center justify-center gap-3">
                    <span>Mulai Gratis</span>
                    <svg class="w-6 h-6 group-hover:translate-x-2 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                    </svg>
                </button>
                <button class="bg-purple-900/50 backdrop-blur-sm text-white px-12 py-5 rounded-2xl font-black text-xl border-4 border-white/30 hover:bg-purple-900/70 transition-all flex items-center justify-center gap-3">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"/>
                    </svg>
                    <span>Hubungi Kami</span>
                </button>
            </div>
            <div class="mt-8 flex items-center justify-center gap-8 text-white font-semibold">
                <div class="flex items-center gap-2">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/>
                    </svg>
                    <span>Setup 24 jam</span>
                </div>
                <div class="flex items-center gap-2">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/>
                    </svg>
                    <span>Training lengkap</span>
                </div>
                <div class="flex items-center gap-2">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/>
                    </svg>
                    <span>Support 24/7</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer Colorful -->
    <footer class="bg-gray-900 text-gray-300 py-12 px-6">
        <div class="max-w-7xl mx-auto">
            <div class="grid md:grid-cols-4 gap-8 mb-8">
                <div>
                    <div class="flex items-center gap-2 mb-4">
                        <div class="w-10 h-10 bg-gradient-to-br from-pink-500 via-purple-500 to-blue-500 rounded-xl flex items-center justify-center shadow-lg">
                            <span class="text-white font-black text-xl">P</span>
                        </div>
                        <span class="text-2xl font-black text-white">ParkEase</span>
                    </div>
                    <p class="text-sm mb-4">
                        Solusi parkir pintar untuk masa depan yang lebih baik! 🚀
                    </p>
                    <div class="flex gap-3">
                        <a href="#" class="w-10 h-10 bg-gradient-to-br from-pink-500 to-rose-500 rounded-lg flex items-center justify-center hover:scale-110 transition-transform">
                            <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                            </svg>
                        </a>
                        <a href="#" class="w-10 h-10 bg-gradient-to-br from-blue-500 to-cyan-500 rounded-lg flex items-center justify-center hover:scale-110 transition-transform">
                            <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/>
                            </svg>
                        </a>
                        <a href="#" class="w-10 h-10 bg-gradient-to-br from-purple-500 to-pink-500 rounded-lg flex items-center justify-center hover:scale-110 transition-transform">
                            <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                            </svg>
                        </a>
                    </div>
                </div>
                <div>
                    <h4 class="font-black text-white mb-4 text-lg">Produk</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#" class="hover:text-pink-400 transition-colors">Fitur</a></li>
                        <li><a href="#" class="hover:text-purple-400 transition-colors">Harga</a></li>
                        <li><a href="#" class="hover:text-blue-400 transition-colors">Demo</a></li>
                        <li><a href="#" class="hover:text-green-400 transition-colors">Integrasi</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-black text-white mb-4 text-lg">Perusahaan</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#" class="hover:text-pink-400 transition-colors">Tentang Kami</a></li>
                        <li><a href="#" class="hover:text-purple-400 transition-colors">Blog</a></li>
                        <li><a href="#" class="hover:text-blue-400 transition-colors">Karir</a></li>
                        <li><a href="#" class="hover:text-green-400 transition-colors">Kontak</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-black text-white mb-4 text-lg">Dukungan</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#" class="hover:text-pink-400 transition-colors">Help Center</a></li>
                        <li><a href="#" class="hover:text-purple-400 transition-colors">FAQ</a></li>
                        <li><a href="#" class="hover:text-blue-400 transition-colors">Dokumentasi</a></li>
                        <li><a href="#" class="hover:text-green-400 transition-colors">Status</a></li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-800 pt-8 flex flex-col md:flex-row justify-between items-center text-sm">
                <p>© 2026 ParkEase. Made with 💜 in Indonesia</p>
                <div class="flex gap-6 mt-4 md:mt-0">
                    <a href="#" class="hover:text-pink-400 transition-colors">Privacy</a>
                    <a href="#" class="hover:text-purple-400 transition-colors">Terms</a>
                    <a href="#" class="hover:text-blue-400 transition-colors">Security</a>
                </div>
            </div>
        </div>
    </footer>

    <style>
        @keyframes blob {
            0% {
                transform: translate(0px, 0px) scale(1);
            }
            33% {
                transform: translate(30px, -50px) scale(1.1);
            }
            66% {
                transform: translate(-20px, 20px) scale(0.9);
            }
            100% {
                transform: translate(0px, 0px) scale(1);
            }
        }
        .animate-blob {
            animation: blob 7s infinite;
        }
        .animation-delay-2000 {
            animation-delay: 2s;
        }
        .animation-delay-4000 {
            animation-delay: 4s;
        }
    </style>

</body>
</html>