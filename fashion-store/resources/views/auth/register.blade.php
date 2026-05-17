<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - FashionStore</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900">
    <div class="min-h-screen flex items-center justify-center px-4">
        <div class="max-w-md w-full bg-gray-800 rounded-lg shadow-lg p-8">
            
            <!-- Header -->
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-white">FashionStore</h1>
                <p class="text-gray-400 mt-2">Buat akun baru</p>
            </div>
            
            <!-- Form -->
            <form method="POST" action="{{ route('register') }}">
                @csrf
                
                <!-- Nama -->
                <div class="mb-4">
                    <label class="block text-gray-300 mb-2">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                           class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded text-white focus:outline-none focus:border-gray-400">
                    @error('name')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <!-- Email -->
                <div class="mb-4">
                    <label class="block text-gray-300 mb-2">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                           class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded text-white focus:outline-none focus:border-gray-400">
                    @error('email')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <!-- Password -->
                <div class="mb-4">
                    <label class="block text-gray-300 mb-2">Password</label>
                    <input type="password" name="password" required
                           class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded text-white focus:outline-none focus:border-gray-400">
                    @error('password')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <!-- Konfirmasi Password -->
                <div class="mb-6">
                    <label class="block text-gray-300 mb-2">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" required
                           class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded text-white focus:outline-none focus:border-gray-400">
                </div>
                
                <!-- Tombol -->
                <button type="submit" 
                        class="w-full bg-white text-gray-900 py-2 rounded font-semibold hover:bg-gray-200 transition">
                    Daftar
                </button>
                
                <!-- Link Login -->
                <div class="text-center mt-4">
                    <a href="{{ route('login') }}" class="text-gray-400 hover:text-white text-sm">
                        Sudah punya akun? Login
                    </a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>