<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - RuangRapat</title>
    <!-- Asumsi menggunakan Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f7f7f7;
        }
    </style>
</head>
<body class="antialiased flex items-center justify-center min-h-screen bg-gray-100">

    <div class="w-full max-w-md">
        <!-- Kartu Login -->
        <div class="bg-white p-8 md:p-10 rounded-xl shadow-2xl border border-gray-200">
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-gray-900">Login</h1>
                <p class="text-gray-600 mt-2">Gunakan akun admin anda.</p>
            </div>

            <form method="POST" action="{{ url('/login') }}" class="space-y-6">
                @csrf
                
                <!-- Notifikasi Error Umum -->
                @error('email')
                    <div class="p-3 bg-red-100 border border-red-400 text-red-700 rounded-lg" role="alert">
                        <span class="font-medium">Error!</span> {{ $message }}
                    </div>
                @enderror
                
                <!-- Bidang Email -->
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Alamat Email</label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        value="{{ old('email') }}" 
                        required 
                        autofocus 
                        autocomplete="email"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 @error('email') border-red-500 @enderror"
                        placeholder="contoh@ruangrapat.test"
                    >
                </div>

                <!-- Bidang Password -->
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Kata Sandi</label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        required 
                        autocomplete="current-password"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 @error('password') border-red-500 @enderror"
                        placeholder="••••••••"
                    >
                    <!-- Catatan: Error untuk password biasanya tidak ditampilkan untuk keamanan. -->
                </div>
                
                <!-- Checkbox Remember Me (Opsional) -->
                <div class="flex items-center">
                    <input id="remember" name="remember" type="checkbox" class="h-4 w-4 text-indigo-600 border-gray-300 rounded">
                    <label for="remember" class="ml-2 block text-sm text-gray-900">
                        Ingat Saya
                    </label>
                </div>

                <!-- Tombol Submit -->
                <div>
                    <button type="submit" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-lg shadow-sm text-base font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-150">
                        Masuk
                    </button>
                </div>
            </form>
        </div>
        
        <!-- Kembali ke Home -->
        <div class="mt-6 text-center">
            <a href="{{ route('home') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-500">
                ← Kembali ke Halaman Utama
            </a>
        </div>
    </div>

</body>
</html>