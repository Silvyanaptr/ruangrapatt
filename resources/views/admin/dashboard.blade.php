@extends('layouts.admin')

@section('title', 'Dashboard Administrator')

@section('dashboard_active', 'sidebar-active text-white')

@section('content')

    <!-- Kartu Statistik (Key Performance Indicators/KPI) -->
    <section class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-10">
        
        <!-- KPI 1: Total Ruangan -->
        <div class="bg-white p-6 rounded-xl shadow-lg border-l-4 border-indigo-500">
            <p class="text-sm font-medium text-gray-500 uppercase">Total Ruangan</p>
            <div class="flex items-center mt-1">
                <span class="text-3xl font-extrabold text-gray-900">12</span>
                <span class="ml-2 text-sm text-gray-400">unit</span>
            </div>
        </div>

        <!-- KPI 2: Total Reservasi Hari Ini -->
        <div class="bg-white p-6 rounded-xl shadow-lg border-l-4 border-yellow-500">
            <p class="text-sm font-medium text-gray-500 uppercase">Reservasi Hari Ini</p>
            <div class="flex items-center mt-1">
                <span class="text-3xl font-extrabold text-gray-900">5</span>
                <span class="ml-2 text-sm text-yellow-600">rapat aktif</span>
            </div>
        </div>
        
        <!-- KPI 3: Ruangan Tersedia -->
        <div class="bg-white p-6 rounded-xl shadow-lg border-l-4 border-green-500">
            <p class="text-sm font-medium text-gray-500 uppercase">Ruangan Tersedia Saat Ini</p>
            <div class="flex items-center mt-1">
                <span class="text-3xl font-extrabold text-gray-900">7</span>
                <span class="ml-2 text-sm text-green-600">siap digunakan</span>
            </div>
        </div>

        <!-- KPI 4: Total Pengguna -->
        <div class="bg-white p-6 rounded-xl shadow-lg border-l-4 border-red-500">
            <p class="text-sm font-medium text-gray-500 uppercase">Selesai Dipakai</p>
            <div class="flex items-center mt-1">
                <span class="text-3xl font-extrabold text-gray-900">45</span>
                <span class="ml-2 text-sm text-red-600">Telah Selesai</span>
            </div>
        </div>
    </section>
    
    <!-- Bagian Utama Konten: Jadwal dan Statistik -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Kolom Kiri (Jadwal Terbaru) -->
        <div class="lg:col-span-2 bg-white p-6 rounded-xl shadow-lg">
            <h2 class="text-xl font-semibold text-gray-900 mb-4 border-b pb-2">Reservasi Terbaru (7 Hari)</h2>
            
            <!-- Tabel Dummy Reservasi -->
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ruangan</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Waktu</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Oleh</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">Ruang Dahlia</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Besok, 10:00 - 12:00</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Budi Santoso</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-yellow-600 font-semibold">Menunggu</td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">Ruang Seroja</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Hari ini, 13:00 - 15:00</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Dewi Kurnia</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-green-600 font-semibold">Disetujui</td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">Ruang Anggrek</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Kemarin, 14:00 - 16:00</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Rizky Aditama</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-red-600 font-semibold">Selesai</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            
            <div class="mt-4 text-center">
                <a href="#" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">Lihat Semua Reservasi →</a>
            </div>
        </div>
        
        <!-- Kolom Kanan (Aktivitas Cepat) -->
        <div class="lg:col-span-1 space-y-6">
            
            <!-- Blok Aktivitas Cepat -->
            <div class="bg-white p-6 rounded-xl shadow-lg">
                <h2 class="text-xl font-semibold text-gray-900 mb-4 border-b pb-2">Aksi Cepat</h2>
                <ul class="space-y-3">
                    <li>
                        <a href="#" class="block p-3 bg-indigo-50 rounded-lg hover:bg-indigo-100 transition duration-150 ease-in-out font-medium text-indigo-700">
                            + Tambah Ruangan Baru
                        </a>
                    </li>
                    <li>
                        <a href="#" class="block p-3 bg-indigo-50 rounded-lg hover:bg-indigo-100 transition duration-150 ease-in-out font-medium text-indigo-700">
                            🔄 Review Permintaan Baru (2)
                        </a>
                    </li>
                    <li>
                        <a href="#" class="block p-3 bg-indigo-50 rounded-lg hover:bg-indigo-100 transition duration-150 ease-in-out font-medium text-indigo-700">
                            👥 Kelola Akun Staf
                        </a>
                    </li>
                </ul>
            </div>
            
            <!-- Blok Pengumuman -->
            <div class="bg-white p-6 rounded-xl shadow-lg">
                <h2 class="text-xl font-semibold text-gray-900 mb-4 border-b pb-2">Pengumuman Sistem</h2>
                <p class="text-sm text-gray-700">
                    <span class="font-bold text-red-500">Maintenance:</span> Pembaruan sistem dijadwalkan pada hari Jumat, 25 Oktober 2025, pukul 00:00 WIB. Pemesanan akan dinonaktifkan sementara.
                </p>
            </div>
        </div>
    </div>

@endsection