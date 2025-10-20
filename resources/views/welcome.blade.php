<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RuangRapat</title>
    <!-- Asumsi menggunakan Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f7f7f7;
            scroll-behavior: smooth; 
            scroll-padding-top: 5.5rem; 
        }
        .transition-ease {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
    </style>
</head>
<body class="antialiased">
    <header class="fixed top-0 left-0 w-full z-10 p-4 sm:p-6 bg-indigo-600 shadow-lg" id="main-header">
        <div class="flex items-center justify-between max-w-7xl mx-auto">
            <a href="{{ route('login') }}" class="text-xl font-bold text-white hover:text-indigo-200 transition-ease">
                RuangRapat
            </a>
            <div class="inline-flex items-center space-x-6">
                <a href="{{ route('home') }}" class="text-base font-medium text-white hover:text-indigo-200 transition-ease">
                    Home
                </a>
                <a href="#jadwal-hari-ini" id="schedule-link" class="text-base font-medium text-white hover:text-indigo-200 transition-ease">
                    Jadwal Hari Ini
                </a>
            </div>
            <a href="###" 
                class="inline-flex items-center justify-center px-4 py-2 border border-transparent text-sm font-medium rounded-lg shadow-sm text-indigo-600 bg-white hover:bg-gray-200 hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-white transition-ease">
                Book Now
            </a>
        </div>
    </header>

    <!-- CONTENT UTAMA (Hero Section) -->
    <div class="min-h-screen pt-24 flex flex-col items-center justify-center bg-gray-100">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center py-16">
            <h1 class="text-5xl font-extrabold text-gray-900 tracking-tight sm:text-6xl">
                Peminjaman Ruang Meeting
            </h1>
            <p class="mt-4 text-xl text-gray-600">
                Kelola semua jadwal dan reservasi rapat Anda dengan mudah.
            </p>
            
        </div>

        <!-- FITUR UTAMA (Konten Panjang 1) -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 bg-white w-full shadow-inner">
            <h2 class="text-4xl font-extrabold text-gray-900 mb-8 text-center">
                3 Keunggulan Utama Kami
            </h2>
            <div class="grid md:grid-cols-3 gap-8 text-left">
                <!-- Kartu 1 -->
                <div class="p-6 bg-indigo-50 rounded-xl shadow-md transition-ease hover:shadow-xl">
                    <svg class="h-8 w-8 text-indigo-600 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Pemesanan Instan</h3>
                    <p class="text-gray-600">Pesan ruangan meeting hanya dalam 3 kali klik. Konfirmasi langsung via email atau notifikasi aplikasi.</p>
                </div>
                <!-- Kartu 2 -->
                <div class="p-6 bg-indigo-50 rounded-xl shadow-md transition-ease hover:shadow-xl">
                    <svg class="h-8 w-8 text-indigo-600 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2m-9 0a2 2 0 002 2h0a2 2 0 002-2a2 2 0 00-2-2h0a2 2 0 00-2 2zM9 20h6" /></svg>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Tampilan Visual</h3>
                    <p class="text-gray-600">Lihat tata letak ruangan, kapasitas, dan fasilitas (proyektor, WiFi) sebelum Anda memesan.</p>
                </div>
                <!-- Kartu 3 -->
                <div class="p-6 bg-indigo-50 rounded-xl shadow-md transition-ease hover:shadow-xl">
                    <svg class="h-8 w-8 text-indigo-600 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Notifikasi Cerdas</h3>
                    <p class="text-gray-600">Dapatkan peringatan sebelum rapat dimulai dan ketika ada perubahan jadwal mendadak.</p>
                </div>
            </div>
        </div>

        <!-- BAGIAN JADWAL HARI INI (TARGET SCROLL: id="jadwal-hari-ini") -->
        <div class="w-full bg-gray-100 py-20">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center" id="jadwal-hari-ini">
                <h2 class="text-4xl font-extrabold text-indigo-700 mb-4">
                    JADWAL HARI INI
                </h2>
                <p class="text-xl text-gray-600 mb-8">
                    Cek ketersediaan semua ruang meeting tanpa perlu login.
                </p>

                <!-- Contoh Daftar Jadwal Tiruan -->
                <div class="space-y-4 text-left">
                    <div class="p-4 bg-white rounded-lg shadow-md border-l-4 border-green-500">
                        <p class="text-lg font-semibold text-gray-900">Ruang Seroja (Kapasitas 10)</p>
                        <p class="text-sm text-gray-600">09:00 - 11:00 | Project Kick-off | <span class="text-green-600">Tersedia</span></p>
                    </div>
                    <div class="p-4 bg-white rounded-lg shadow-md border-l-4 border-red-500">
                        <p class="text-lg font-semibold text-gray-900">Ruang Dahlia (Kapasitas 20)</p>
                        <p class="text-sm text-gray-600">11:00 - 13:00 | Rapat Manajemen | <span class="text-red-600">Dipesan</span></p>
                    </div>
                    <div class="p-4 bg-white rounded-lg shadow-md border-l-4 border-green-500">
                        <p class="text-lg font-semibold text-gray-900">Ruang Anggrek (Kapasitas 5)</p>
                        <p class="text-sm text-gray-600">13:30 - 14:30 | Review Desain | <span class="text-green-600">Tersedia</span></p>
                    </div>
                </div>

                <div class="mt-8 flex justify-center">
                    <a href="###" class="inline-flex items-center px-8 py-3 border border-transparent text-base font-medium rounded-lg shadow-lg text-white bg-indigo-600 hover:bg-indigo-700 transition-ease">
                        Pesan Ruangan Sekarang →
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- FOOTER -->
    <footer class="bg-white-800 text-white p-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Hak Cipta -->
            <div class="text-center text-sm text-gray-500 mt-4">
                &copy; {{ date('Y') }} Ikaslvynptr Project. All rights reserved.
            </div>
        </div>
    </footer>

    <!-- SOLUSI JAVASCRIPT UNTUK SMOOTH SCROLL YANG PASTI BERHASIL -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Ambil link dengan href="#jadwal-hari-ini"
            const link = document.querySelector('a[href="#jadwal-hari-ini"]');
            
            if (link) {
                link.addEventListener('click', function(e) {
                    // 1. Mencegah perilaku default (lompatan kasar)
                    e.preventDefault();
                    
                    // 2. Tentukan target ID dan header
                    const targetId = this.getAttribute('href');
                    const targetElement = document.querySelector(targetId);
                    const header = document.getElementById('main-header'); // Header diberi ID: main-header
                    
                    if (targetElement && header) {
                        // 3. Hitung offset (tinggi header)
                        const headerHeight = header.offsetHeight;
                        
                        // 4. Hitung posisi scroll yang baru (posisi target - tinggi header)
                        const targetPosition = targetElement.getBoundingClientRect().top + window.scrollY;
                        const finalPosition = targetPosition - headerHeight;

                        // 5. Jalankan smooth scroll menggunakan JS
                        window.scrollTo({
                            top: finalPosition,
                            behavior: 'smooth'
                        });
                    }
                });
            }
        });
    </script>
</body>
</html>