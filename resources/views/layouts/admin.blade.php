<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') | RuangRapat</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f3f4f6; /* Latar belakang abu-abu muda */
        }
        /* Style untuk sidebar item yang aktif */
        .sidebar-active {
            background-color: #4f46e5; /* indigo-600 */
            color: white;
            border-radius: 0.5rem; /* rounded-lg */
        }
    </style>
</head>
<body class="flex min-h-screen">

    <!-- SIDEBAR (NAVIGASI KIRI - FIXED) -->
    <aside class="w-64 bg-gray-900 text-white flex flex-col fixed h-full shadow-2xl">
        
        <!-- Logo dan Nama Aplikasi -->
        <div class="p-6 border-b border-gray-800 flex items-center">
            <svg class="h-6 w-6 mr-2 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.42-.814 1.1-.814 1.52 0l3.05 5.918a1 1 0 00.9.55h6.143a.5.5 0 01.385.875l-4.982 4.29a1 1 0 00-.332 1.127l1.49 6.402c.1.43.003.896-.285 1.185a.5.5 0 01-.822-.19l-5.694-3.692a1 1 0 00-1.01 0l-5.694 3.692a.5.5 0 01-.822.19c-.288-.289-.385-.755-.285-1.185l1.49-6.402a1 1 0 00-.332-1.127l-4.982-4.29a.5.5 0 01.385-.875h6.143a1 1 0 00.9-.55l3.05-5.918z" />
            </svg>
            <span class="text-xl font-semibold">RuangRapat Admin</span>
        </div>

        <!-- Navigasi Menu -->
        <nav class="flex-1 p-4 space-y-2">
            <!-- Dashboard -->
            <a href="{{ route('admin.dashboard') }}" 
               class="flex items-center p-3 transition duration-150 ease-in-out @yield('dashboard_active') rounded-lg hover:bg-gray-800">
                <svg class="h-5 w-5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3" /></svg>
                Dashboard
            </a>
            
            <!-- Manajemen Ruangan -->
            <a href="#" class="flex items-center p-3 rounded-lg hover:bg-gray-800 transition duration-150 ease-in-out">
                <svg class="h-5 w-5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 12a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1v-2zM4 19a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1v-2z" /></svg>
                Manajemen Ruangan
            </a>
            
            <!-- Jadwal & Reservasi -->
            <a href="#" class="flex items-center p-3 rounded-lg hover:bg-gray-800 transition duration-150 ease-in-out">
                <svg class="h-5 w-5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                Jadwal & Reservasi
            </a>

            <!-- Pengguna -->
            <a href="#" class="flex items-center p-3 rounded-lg hover:bg-gray-800 transition duration-150 ease-in-out">
                <svg class="h-5 w-5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                Manajemen Pengguna
            </a>
            
            <!-- Laporan -->
            <a href="#" class="flex items-center p-3 rounded-lg hover:bg-gray-800 transition duration-150 ease-in-out">
                <svg class="h-5 w-5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-6a2 2 0 10-4 0v6m4-2h6m-6 0v2a2 2 0 104 0v-2m-8 0v2m8-2v2m-2-12l2 2m-2-2v6a2 2 0 104 0v-6m-2 6l2-2" /></svg>
                Laporan & Statistik
            </a>
        </nav>

        <!-- Tombol Logout -->
        <div class="p-4 border-t border-gray-800">
            <a href="{{ route('logout') }}" 
               class="flex items-center justify-center p-3 bg-red-600 rounded-lg hover:bg-red-700 transition duration-150 ease-in-out font-medium">
                <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>
                Logout
            </a>
        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="flex-1 ml-64 p-8">
        
        <!-- Header Utama Konten -->
        <header class="mb-8 flex justify-between items-center">
            <h1 class="text-3xl font-bold text-gray-900">@yield('title')</h1>
            <div class="text-gray-600">
                Halo, Admin! ({{ Auth::user()->name ?? 'Administrator' }})
            </div>
        </header>

        <!-- AREA KONTEN UNIK DARI SETIAP HALAMAN -->
        @yield('content')

    </main>

    @yield('scripts')

</body>
</html>